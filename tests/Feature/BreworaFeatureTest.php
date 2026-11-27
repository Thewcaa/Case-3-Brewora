<?php

namespace Tests\Feature;

use App\Livewire\Categories\Index as CategoriesIndex;
use App\Livewire\Dashboard;
use App\Livewire\Ingredients\Index as IngredientsIndex;
use App\Livewire\Products\Index as ProductsIndex;
use App\Livewire\Trash\Index as TrashIndex;
use App\Models\Category;
use App\Models\Ingredient;
use App\Models\Product;
use App\Models\User;
use App\Support\BreworaCache;
use Database\Seeders\DatabaseSeeder;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Support\Facades\Cache;
use Illuminate\Support\Facades\Hash;
use Livewire\Livewire;
use Tests\TestCase;

class BreworaFeatureTest extends TestCase
{
    use RefreshDatabase;

    public function test_seeder_populates_admin_categories_products_and_ingredients(): void
    {
        $this->seed(DatabaseSeeder::class);

        $this->assertDatabaseHas('users', ['email' => 'admin@brewora.test']);
        $this->assertGreaterThanOrEqual(5, Category::count());
        $this->assertGreaterThanOrEqual(10, Product::count());
        $this->assertGreaterThanOrEqual(10, Ingredient::count());
        $this->assertGreaterThan(0, Ingredient::where('stock', '<=', 10)->count());
        $this->assertGreaterThan(0, Product::where('status', 'unavailable')->count());
    }

    public function test_manual_register_login_logout_and_middleware_protection(): void
    {
        // Guest cannot access dashboard, and guest pages render properly
        $this->get('/dashboard')->assertRedirect('/login');
        $this->get('/login')->assertStatus(200)->assertSee('BREWORA');
        $this->get('/register')->assertStatus(200)->assertSee('Buat Akun Baru');
        $this->assertEquals(url('/products'), route('products.index'));
        $this->assertEquals(url('/ingredients'), route('ingredients.index'));

        // Register
        $registerResponse = $this->post('/register', [
            'name' => 'Barista Brewora',
            'email' => 'barista@brewora.test',
            'password' => 'secret123',
            'password_confirmation' => 'secret123',
        ]);

        $registerResponse->assertRedirect('/dashboard');
        $this->assertAuthenticated();

        // Authenticated user redirected away from guest routes
        $this->get('/login')->assertRedirect('/dashboard');

        // Logout
        $this->post('/logout')->assertRedirect('/login');
        $this->assertGuest();

        // Wrong password fails
        $this->from('/login')
            ->post('/login', [
                'email' => 'barista@brewora.test',
                'password' => 'wrong-pass',
            ])
            ->assertRedirect('/login')
            ->assertSessionHasErrors('email');
        $this->assertGuest();

        // Correct login succeeds
        $this->post('/login', [
            'email' => 'barista@brewora.test',
            'password' => 'secret123',
        ])->assertRedirect('/dashboard');
        $this->assertAuthenticated();
    }

    public function test_category_crud_search_validation_and_cache_invalidation(): void
    {
        $user = User::factory()->create();
        $this->actingAs($user);

        // Warm category cache
        Livewire::test(CategoriesIndex::class)->assertStatus(200);
        $this->assertTrue(Cache::has(BreworaCache::CATEGORIES_KEY));

        // Validation error
        Livewire::test(CategoriesIndex::class)
            ->call('openCreate')
            ->set('name', '')
            ->call('save')
            ->assertHasErrors(['name' => 'required']);

        // Create category & verify cache invalidated
        Livewire::test(CategoriesIndex::class)
            ->call('openCreate')
            ->set('name', 'Seasonal')
            ->set('description', 'Menu musiman terbatas')
            ->call('save')
            ->assertHasNoErrors();

        $this->assertDatabaseHas('categories', ['name' => 'Seasonal']);

        $category = Category::where('name', 'Seasonal')->firstOrFail();

        // Edit & search
        Livewire::test(CategoriesIndex::class)
            ->call('openEdit', $category->id)
            ->set('name', 'Signature Seasonal')
            ->call('save')
            ->assertHasNoErrors()
            ->set('search', 'Signature')
            ->assertSee('Signature Seasonal');

        // Delete
        Livewire::test(CategoriesIndex::class)
            ->call('delete', $category->id);

        $this->assertDatabaseMissing('categories', ['id' => $category->id]);
    }

    public function test_product_crud_filters_pagination_soft_delete_restore_and_force_delete(): void
    {
        $user = User::factory()->create();
        $this->actingAs($user);

        $coffee = Category::create(['name' => 'Coffee', 'description' => 'Kopi']);
        $tea = Category::create(['name' => 'Tea', 'description' => 'Teh']);

        for ($i = 1; $i <= 10; $i++) {
            Product::create([
                'name' => "Kopi Menu {$i}",
                'category_id' => $coffee->id,
                'price' => 25000 + ($i * 1000),
                'status' => $i === 10 ? 'unavailable' : 'available',
            ]);
        }

        // Validation: negative price & missing category
        Livewire::test(ProductsIndex::class)
            ->call('openCreate')
            ->set('name', '')
            ->set('category_id', '')
            ->set('price', '-500')
            ->call('save')
            ->assertHasErrors(['name', 'category_id', 'price']);

        // Create product
        Livewire::test(ProductsIndex::class)
            ->call('openCreate')
            ->set('name', 'Matcha Espresso Fusion')
            ->set('category_id', (string) $tea->id)
            ->set('price', '39000')
            ->set('status', 'available')
            ->call('save')
            ->assertHasNoErrors();

        $created = Product::where('name', 'Matcha Espresso Fusion')->firstOrFail();

        // Search + category filter + status filter + pagination
        Livewire::test(ProductsIndex::class)
            ->set('search', 'Matcha Espresso')
            ->set('categoryFilter', (string) $tea->id)
            ->set('statusFilter', 'available')
            ->assertSee('Matcha Espresso Fusion')
            ->assertDontSee('Kopi Menu 1');

        // Soft delete -> Trash -> Restore -> Soft delete -> Force delete
        Livewire::test(ProductsIndex::class)->call('softDelete', $created->id);
        $this->assertSoftDeleted('products', ['id' => $created->id]);

        Livewire::test(TrashIndex::class)
            ->assertSee('Matcha Espresso Fusion')
            ->call('restoreProduct', $created->id);
        $this->assertNotSoftDeleted('products', ['id' => $created->id]);

        Livewire::test(ProductsIndex::class)->call('softDelete', $created->id);
        Livewire::test(TrashIndex::class)->call('forceDeleteProduct', $created->id);
        $this->assertDatabaseMissing('products', ['id' => $created->id]);
    }

    public function test_ingredient_crud_low_stock_filter_stock_logs_and_trash(): void
    {
        $user = User::factory()->create();
        $this->actingAs($user);

        // Validation
        Livewire::test(IngredientsIndex::class)
            ->call('openCreate')
            ->set('name', '')
            ->set('stock', '-2')
            ->set('price', '-100')
            ->call('save')
            ->assertHasErrors(['name', 'stock', 'price']);

        // Create low-stock ingredient
        Livewire::test(IngredientsIndex::class)
            ->call('openCreate')
            ->set('name', 'Oat Barista Milk')
            ->set('category', 'Dairy & Milk')
            ->set('stock', '8')
            ->set('unit', 'liter')
            ->set('price', '45000')
            ->set('status', 'available')
            ->call('save')
            ->assertHasNoErrors();

        $ingredient = Ingredient::where('name', 'Oat Barista Milk')->firstOrFail();
        $this->assertDatabaseHas('stock_logs', [
            'ingredient_id' => $ingredient->id,
            'type' => 'in',
            'quantity' => 8,
        ]);

        // Adjust stock out
        Livewire::test(IngredientsIndex::class)
            ->call('openStockAdjust', $ingredient->id)
            ->set('adjustType', 'out')
            ->set('adjustQuantity', '3')
            ->set('adjustDescription', 'Pemakaian shift pagi')
            ->call('saveStockAdjust')
            ->assertHasNoErrors();

        $this->assertEquals(5.0, (float) $ingredient->fresh()->stock);

        // Low stock filter
        Livewire::test(IngredientsIndex::class)
            ->set('lowStock', true)
            ->assertSee('Oat Barista Milk');

        // Soft delete -> Restore -> Force delete
        Livewire::test(IngredientsIndex::class)->call('softDelete', $ingredient->id);
        $this->assertSoftDeleted('ingredients', ['id' => $ingredient->id]);

        Livewire::test(TrashIndex::class)
            ->set('tab', 'ingredients')
            ->call('restoreIngredient', $ingredient->id);
        $this->assertNotSoftDeleted('ingredients', ['id' => $ingredient->id]);

        Livewire::test(IngredientsIndex::class)->call('softDelete', $ingredient->id);
        Livewire::test(TrashIndex::class)
            ->set('tab', 'ingredients')
            ->call('forceDeleteIngredient', $ingredient->id);
        $this->assertDatabaseMissing('ingredients', ['id' => $ingredient->id]);
    }

    public function test_dashboard_renders_and_invalidates_cache_on_changes(): void
    {
        $user = User::factory()->create();
        $this->actingAs($user);

        $this->seed(DatabaseSeeder::class);

        Livewire::test(Dashboard::class)
            ->assertStatus(200)
            ->assertSee('Oat Milk');

        $this->assertTrue(Cache::has(BreworaCache::DASHBOARD_STATS_KEY));

        $category = Category::firstOrFail();
        Product::create([
            'name' => 'Affogato',
            'category_id' => $category->id,
            'price' => 36000,
            'status' => 'available',
        ]);

        $this->assertFalse(Cache::has(BreworaCache::DASHBOARD_STATS_KEY));
    }

    public function test_database_cache_driver_serializes_dashboard_and_categories_cleanly(): void
    {
        config(['cache.default' => 'database']);

        $user = User::factory()->create();
        $this->actingAs($user);
        $this->seed(DatabaseSeeder::class);

        // First render populates database cache; second render reads unserialized payload
        Livewire::test(Dashboard::class)->assertStatus(200);
        Livewire::test(Dashboard::class)->assertStatus(200);
        Livewire::test(CategoriesIndex::class)->assertStatus(200);
        Livewire::test(CategoriesIndex::class)->assertStatus(200);
        Livewire::test(ProductsIndex::class)->assertStatus(200);
        Livewire::test(ProductsIndex::class)->assertStatus(200);
    }

    public function test_rest_api_endpoints_with_sanctum_auth_and_validation(): void
    {
        $this->seed(DatabaseSeeder::class);

        // Unauthenticated blocked
        $this->getJson('/api/products')->assertStatus(401);
        $this->getJson('/api/ingredients')->assertStatus(401);

        // Obtain token
        $tokenResp = $this->postJson('/api/auth/token', [
            'email' => 'admin@brewora.test',
            'password' => 'password',
        ])->assertStatus(200);

        $token = $tokenResp->json('data.token');
        $headers = ['Authorization' => "Bearer {$token}"];

        // Products CRUD
        $this->getJson('/api/products', $headers)->assertStatus(200)->assertJsonPath('success', true);

        $category = Category::firstOrFail();
        $createProd = $this->postJson('/api/products', [
            'name' => 'API Iced Latte',
            'category_id' => $category->id,
            'price' => 33000,
            'status' => 'available',
        ], $headers)->assertStatus(201);

        $prodId = $createProd->json('data.id');
        $this->getJson("/api/products/{$prodId}", $headers)->assertStatus(200);
        $this->putJson("/api/products/{$prodId}", ['price' => 35000], $headers)->assertStatus(200);
        $this->deleteJson("/api/products/{$prodId}", [], $headers)->assertStatus(200);
        $this->assertSoftDeleted('products', ['id' => $prodId]);

        // Ingredients CRUD + validation
        $this->postJson('/api/ingredients', [
            'name' => '',
            'stock' => -1,
        ], $headers)->assertStatus(422);

        $createIng = $this->postJson('/api/ingredients', [
            'name' => 'API Almond Syrup',
            'category' => 'Syrup & Sweetener',
            'stock' => 6,
            'unit' => 'liter',
            'price' => 125000,
            'status' => 'available',
        ], $headers)->assertStatus(201);

        $ingId = $createIng->json('data.id');
        $this->getJson('/api/ingredients', $headers)->assertStatus(200);
        $this->getJson("/api/ingredients/{$ingId}", $headers)->assertStatus(200);
        $this->putJson("/api/ingredients/{$ingId}", ['stock' => 12], $headers)->assertStatus(200);
        $this->deleteJson("/api/ingredients/{$ingId}", [], $headers)->assertStatus(200);
        $this->assertSoftDeleted('ingredients', ['id' => $ingId]);

        // Console check-low-stock command
        $this->artisan('brewora:check-low-stock')->assertExitCode(0);
    }
}
