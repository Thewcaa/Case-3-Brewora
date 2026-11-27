<?php

namespace App\Livewire\Products;

use App\Models\Category;
use App\Models\Product;
use App\Support\BreworaCache;
use Illuminate\Support\Facades\Cache;
use Illuminate\Support\Facades\Storage;
use Illuminate\View\View;
use Livewire\Attributes\Layout;
use Livewire\Attributes\Title;
use Livewire\Attributes\Url;
use Livewire\Component;
use Livewire\WithFileUploads;
use Livewire\WithPagination;

#[Layout('layouts::app')]
#[Title('Daftar Menu')]
class Index extends Component
{
    use WithFileUploads, WithPagination;

    #[Url(except: '')]
    public string $search = '';

    #[Url(except: '')]
    public string $categoryFilter = '';

    #[Url(except: '')]
    public string $statusFilter = '';

    public bool $showFormModal = false;

    public ?int $editingId = null;

    public string $name = '';

    public string $category_id = '';

    public string $price = '';

    public string $description = '';

    public string $status = 'available';

    public $image = null;

    public ?string $existingImage = null;

    public function updatedSearch(): void
    {
        $this->resetPage();
    }

    public function updatedCategoryFilter(): void
    {
        $this->resetPage();
    }

    public function updatedStatusFilter(): void
    {
        $this->resetPage();
    }

    public function resetFilters(): void
    {
        $this->reset(['search', 'categoryFilter', 'statusFilter']);
        $this->resetPage();
    }

    public function openCreate(): void
    {
        $this->resetValidation();
        $this->editingId = null;
        $this->name = '';
        $this->category_id = '';
        $this->price = '';
        $this->description = '';
        $this->status = 'available';
        $this->image = null;
        $this->existingImage = null;
        $this->showFormModal = true;
    }

    public function openEdit(int $id): void
    {
        $this->resetValidation();
        $product = Product::findOrFail($id);

        $this->editingId = $product->id;
        $this->name = $product->name;
        $this->category_id = (string) $product->category_id;
        $this->price = (string) (float) $product->price;
        $this->description = (string) ($product->description ?? '');
        $this->status = $product->status;
        $this->image = null;
        $this->existingImage = $product->image;
        $this->showFormModal = true;
    }

    public function save(): void
    {
        $validated = $this->validate(
            [
                'name' => ['required', 'string', 'max:120'],
                'category_id' => ['required', 'exists:categories,id'],
                'price' => ['required', 'numeric', 'min:0'],
                'description' => ['nullable', 'string', 'max:1000'],
                'status' => ['required', 'in:available,unavailable'],
                'image' => ['nullable', 'image', 'max:2048'],
            ],
            [
                'name.required' => 'Nama menu wajib diisi.',
                'name.max' => 'Nama menu maksimal 120 karakter.',
                'category_id.required' => 'Kategori menu wajib dipilih.',
                'category_id.exists' => 'Kategori yang dipilih tidak valid.',
                'price.required' => 'Harga menu wajib diisi.',
                'price.numeric' => 'Harga menu harus berupa angka.',
                'price.min' => 'Harga menu tidak boleh negatif.',
                'description.max' => 'Deskripsi menu maksimal 1000 karakter.',
                'status.required' => 'Status menu wajib dipilih.',
                'status.in' => 'Status harus bernilai available atau unavailable.',
                'image.image' => 'File yang diunggah harus berupa gambar.',
                'image.max' => 'Ukuran gambar maksimal 2 MB.',
            ]
        );

        $imagePath = $this->existingImage;

        if ($this->image) {
            if ($this->existingImage && Storage::disk('public')->exists($this->existingImage)) {
                Storage::disk('public')->delete($this->existingImage);
            }
            $imagePath = $this->image->store('products', 'public');
        }

        $payload = [
            'name' => $validated['name'],
            'category_id' => $validated['category_id'],
            'price' => $validated['price'],
            'description' => $validated['description'],
            'status' => $validated['status'],
            'image' => $imagePath,
        ];

        if ($this->editingId) {
            Product::findOrFail($this->editingId)->update($payload);
            $message = 'Menu berhasil diperbarui.';
        } else {
            Product::create($payload);
            $message = 'Menu baru berhasil ditambahkan.';
        }

        $this->showFormModal = false;
        $this->reset(['editingId', 'name', 'category_id', 'price', 'description', 'status', 'image', 'existingImage']);

        $this->dispatch('toast', [
            'type' => 'success',
            'message' => $message,
        ]);
    }

    public function toggleStatus(int $id): void
    {
        $product = Product::findOrFail($id);
        $nextStatus = $product->status === 'available' ? 'unavailable' : 'available';
        $product->update(['status' => $nextStatus]);

        $this->dispatch('toast', [
            'type' => 'info',
            'message' => "Status \"{$product->name}\" diubah menjadi {$nextStatus}.",
        ]);
    }

    public function softDelete(int $id): void
    {
        $product = Product::findOrFail($id);
        $name = $product->name;
        $product->delete();

        $this->dispatch('toast', [
            'type' => 'success',
            'message' => "Menu \"{$name}\" dipindahkan ke Trash.",
        ]);
    }

    public function render(): View
    {
        $categories = Cache::remember(BreworaCache::CATEGORIES_KEY, BreworaCache::TTL_SECONDS, function (): array {
            return Category::query()
                ->withCount('products')
                ->orderBy('name')
                ->get()
                ->map(fn (Category $category): array => [
                    'id' => $category->id,
                    'name' => $category->name,
                    'description' => $category->description,
                    'products_count' => (int) $category->products_count,
                ])
                ->all();
        });

        $products = Product::query()
            ->with('category')
            ->when($this->search !== '', function ($query) {
                $query->where('name', 'like', '%'.$this->search.'%');
            })
            ->when($this->categoryFilter !== '', function ($query) {
                $query->where('category_id', $this->categoryFilter);
            })
            ->when($this->statusFilter !== '', function ($query) {
                $query->where('status', $this->statusFilter);
            })
            ->latest()
            ->paginate(8);

        return view('livewire.products.index', [
            'products' => $products,
            'categories' => $categories,
        ])->layoutData([
            'heading' => 'Daftar Menu Brewora',
            'subheading' => 'Kelola katalog kopi, minuman non-kopi, teh, pastry, dan status ketersediaannya.',
        ]);
    }
}
