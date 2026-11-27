<?php

namespace App\Livewire\Categories;

use App\Models\Category;
use App\Support\BreworaCache;
use Illuminate\Pagination\LengthAwarePaginator;
use Illuminate\Support\Facades\Cache;
use Illuminate\Validation\Rule;
use Illuminate\View\View;
use Livewire\Attributes\Layout;
use Livewire\Attributes\Title;
use Livewire\Attributes\Url;
use Livewire\Component;
use Livewire\WithPagination;

#[Layout('layouts::app')]
#[Title('Kategori Menu')]
class Index extends Component
{
    use WithPagination;

    #[Url(except: '')]
    public string $search = '';

    public bool $showFormModal = false;

    public ?int $editingId = null;

    public string $name = '';

    public string $description = '';

    public function updatedSearch(): void
    {
        $this->resetPage();
    }

    public function openCreate(): void
    {
        $this->resetValidation();
        $this->editingId = null;
        $this->name = '';
        $this->description = '';
        $this->showFormModal = true;
    }

    public function openEdit(int $id): void
    {
        $this->resetValidation();
        $category = Category::findOrFail($id);

        $this->editingId = $category->id;
        $this->name = $category->name;
        $this->description = (string) ($category->description ?? '');
        $this->showFormModal = true;
    }

    public function save(): void
    {
        $validated = $this->validate(
            [
                'name' => [
                    'required',
                    'string',
                    'max:100',
                    Rule::unique('categories', 'name')->ignore($this->editingId),
                ],
                'description' => ['nullable', 'string', 'max:500'],
            ],
            [
                'name.required' => 'Nama kategori wajib diisi.',
                'name.max' => 'Nama kategori maksimal 100 karakter.',
                'name.unique' => 'Nama kategori sudah digunakan.',
                'description.max' => 'Deskripsi kategori maksimal 500 karakter.',
            ]
        );

        if ($this->editingId) {
            Category::findOrFail($this->editingId)->update($validated);
            $message = 'Kategori berhasil diperbarui.';
        } else {
            Category::create($validated);
            $message = 'Kategori baru berhasil ditambahkan.';
        }

        $this->showFormModal = false;
        $this->reset(['editingId', 'name', 'description']);

        $this->dispatch('toast', [
            'type' => 'success',
            'message' => $message,
        ]);
    }

    public function delete(int $id): void
    {
        $category = Category::findOrFail($id);

        if ($category->products()->withTrashed()->exists()) {
            $this->dispatch('toast', [
                'type' => 'error',
                'message' => "Kategori \"{$category->name}\" tidak dapat dihapus karena masih memiliki data menu (aktif atau di Trash).",
            ]);

            return;
        }

        $category->delete();

        $this->dispatch('toast', [
            'type' => 'success',
            'message' => "Kategori \"{$category->name}\" berhasil dihapus.",
        ]);
    }

    public function render(): View
    {
        $allCategories = collect(Cache::remember(BreworaCache::CATEGORIES_KEY, BreworaCache::TTL_SECONDS, function (): array {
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
        }));

        $filtered = $allCategories->when($this->search !== '', function ($collection) {
            $needle = mb_strtolower($this->search);

            return $collection->filter(function (array $category) use ($needle) {
                return str_contains(mb_strtolower($category['name']), $needle)
                    || str_contains(mb_strtolower((string) ($category['description'] ?? '')), $needle);
            });
        })->values();

        $perPage = 8;
        $currentPage = $this->getPage();
        $paginated = new LengthAwarePaginator(
            $filtered->forPage($currentPage, $perPage)->values(),
            $filtered->count(),
            $perPage,
            $currentPage,
            ['path' => request()->url(), 'query' => request()->query()]
        );

        return view('livewire.categories.index', [
            'categories' => $paginated,
            'totalCached' => $allCategories->count(),
        ])->layoutData([
            'heading' => 'Kategori Menu',
            'subheading' => 'Kelola pengelompokan menu kopi, minuman non-kopi, teh, makanan, dan dessert.',
        ]);
    }
}
