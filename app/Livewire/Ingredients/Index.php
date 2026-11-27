<?php

namespace App\Livewire\Ingredients;

use App\Jobs\LowStockAlertJob;
use App\Models\Ingredient;
use App\Models\StockLog;
use Illuminate\Validation\Rule;
use Illuminate\View\View;
use Livewire\Attributes\Layout;
use Livewire\Attributes\Title;
use Livewire\Attributes\Url;
use Livewire\Component;
use Livewire\WithPagination;

#[Layout('layouts::app')]
#[Title('Bahan Baku & Persediaan')]
class Index extends Component
{
    use WithPagination;

    #[Url(except: '')]
    public string $search = '';

    #[Url(except: '')]
    public string $categoryFilter = '';

    #[Url(except: '')]
    public string $statusFilter = '';

    #[Url(except: false)]
    public bool $lowStock = false;

    public bool $showFormModal = false;

    public bool $showStockModal = false;

    public ?int $editingId = null;

    public string $name = '';

    public string $category = 'Coffee & Beans';

    public string $stock = '0';

    public string $unit = 'kilogram';

    public string $price = '0';

    public string $description = '';

    public string $status = 'available';

    // Stock adjustment fields
    public ?int $adjustIngredientId = null;

    public string $adjustIngredientName = '';

    public string $adjustType = 'in';

    public string $adjustQuantity = '';

    public string $adjustDescription = '';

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

    public function updatedLowStock(): void
    {
        $this->resetPage();
    }

    public function resetFilters(): void
    {
        $this->reset(['search', 'categoryFilter', 'statusFilter', 'lowStock']);
        $this->resetPage();
    }

    public function openCreate(): void
    {
        $this->resetValidation();
        $this->editingId = null;
        $this->name = '';
        $this->category = Ingredient::CATEGORIES[0];
        $this->stock = '0';
        $this->unit = Ingredient::UNITS[0];
        $this->price = '0';
        $this->description = '';
        $this->status = 'available';
        $this->showFormModal = true;
    }

    public function openEdit(int $id): void
    {
        $this->resetValidation();
        $ingredient = Ingredient::findOrFail($id);

        $this->editingId = $ingredient->id;
        $this->name = $ingredient->name;
        $this->category = $ingredient->category;
        $this->stock = (string) (float) $ingredient->stock;
        $this->unit = $ingredient->unit;
        $this->price = (string) (float) $ingredient->price;
        $this->description = (string) ($ingredient->description ?? '');
        $this->status = $ingredient->status;
        $this->showFormModal = true;
    }

    public function save(): void
    {
        $validated = $this->validate(
            [
                'name' => ['required', 'string', 'max:120'],
                'category' => ['required', 'string', 'max:80'],
                'stock' => ['required', 'numeric', 'min:0'],
                'unit' => ['required', Rule::in(Ingredient::UNITS)],
                'price' => ['required', 'numeric', 'min:0'],
                'description' => ['nullable', 'string', 'max:1000'],
                'status' => ['required', 'in:available,unavailable'],
            ],
            [
                'name.required' => 'Nama bahan baku wajib diisi.',
                'name.max' => 'Nama bahan baku maksimal 120 karakter.',
                'category.required' => 'Kategori bahan baku wajib dipilih.',
                'stock.required' => 'Jumlah stok wajib diisi.',
                'stock.numeric' => 'Stok harus berupa angka.',
                'stock.min' => 'Stok tidak boleh bernilai negatif.',
                'unit.required' => 'Satuan bahan baku wajib dipilih.',
                'unit.in' => 'Satuan harus berupa gram, kilogram, ml, liter, atau pcs.',
                'price.required' => 'Harga per satuan wajib diisi.',
                'price.numeric' => 'Harga harus berupa angka.',
                'price.min' => 'Harga tidak boleh bernilai negatif.',
                'description.max' => 'Deskripsi maksimal 1000 karakter.',
                'status.required' => 'Status bahan wajib dipilih.',
                'status.in' => 'Status harus bernilai available atau unavailable.',
            ]
        );

        if ($this->editingId) {
            $ingredient = Ingredient::findOrFail($this->editingId);
            $previousStock = (float) $ingredient->stock;
            $newStock = (float) $validated['stock'];

            $ingredient->update($validated);

            if ($newStock !== $previousStock) {
                $diff = abs($newStock - $previousStock);
                StockLog::create([
                    'ingredient_id' => $ingredient->id,
                    'type' => $newStock >= $previousStock ? 'in' : 'out',
                    'quantity' => $diff,
                    'description' => 'Pembaruan stok manual melalui edit bahan baku',
                ]);
            }

            $message = 'Data bahan baku berhasil diperbarui.';
        } else {
            $ingredient = Ingredient::create($validated);

            if ((float) $ingredient->stock > 0) {
                StockLog::create([
                    'ingredient_id' => $ingredient->id,
                    'type' => 'in',
                    'quantity' => $ingredient->stock,
                    'description' => 'Penambahan stok awal bahan baku baru',
                ]);
            }

            $message = 'Bahan baku baru berhasil ditambahkan.';
        }

        if ($ingredient->isLowStock()) {
            LowStockAlertJob::dispatch($ingredient);
        }

        $this->showFormModal = false;
        $this->reset(['editingId', 'name', 'category', 'stock', 'unit', 'price', 'description', 'status']);

        $this->dispatch('toast', [
            'type' => 'success',
            'message' => $message,
        ]);
    }

    public function openStockAdjust(int $id): void
    {
        $this->resetValidation();
        $ingredient = Ingredient::findOrFail($id);

        $this->adjustIngredientId = $ingredient->id;
        $this->adjustIngredientName = $ingredient->name;
        $this->adjustType = 'in';
        $this->adjustQuantity = '';
        $this->adjustDescription = '';
        $this->showStockModal = true;
    }

    public function saveStockAdjust(): void
    {
        $validated = $this->validate(
            [
                'adjustType' => ['required', 'in:in,out'],
                'adjustQuantity' => ['required', 'numeric', 'gt:0'],
                'adjustDescription' => ['nullable', 'string', 'max:255'],
            ],
            [
                'adjustType.required' => 'Jenis mutasi stok wajib dipilih.',
                'adjustQuantity.required' => 'Jumlah mutasi stok wajib diisi.',
                'adjustQuantity.numeric' => 'Jumlah harus berupa angka.',
                'adjustQuantity.gt' => 'Jumlah mutasi stok harus lebih besar dari 0.',
                'adjustDescription.max' => 'Keterangan maksimal 255 karakter.',
            ]
        );

        $ingredient = Ingredient::findOrFail($this->adjustIngredientId);
        $qty = (float) $validated['adjustQuantity'];
        $current = (float) $ingredient->stock;

        if ($validated['adjustType'] === 'out' && $qty > $current) {
            $this->addError('adjustQuantity', 'Jumlah pengurangan melebihi stok tersedia saat ini.');

            return;
        }

        $updatedStock = $validated['adjustType'] === 'in' ? $current + $qty : $current - $qty;

        $ingredient->update([
            'stock' => $updatedStock,
            'status' => $updatedStock > 0 ? 'available' : 'unavailable',
        ]);

        StockLog::create([
            'ingredient_id' => $ingredient->id,
            'type' => $validated['adjustType'],
            'quantity' => $qty,
            'description' => $validated['adjustDescription'] ?: ($validated['adjustType'] === 'in' ? 'Restock bahan baku' : 'Pemakaian operasional kedai'),
        ]);

        if ($ingredient->isLowStock()) {
            LowStockAlertJob::dispatch($ingredient);
        }

        $this->showStockModal = false;
        $this->reset(['adjustIngredientId', 'adjustIngredientName', 'adjustType', 'adjustQuantity', 'adjustDescription']);

        $this->dispatch('toast', [
            'type' => 'success',
            'message' => "Stok \"{$ingredient->name}\" berhasil disesuaikan.",
        ]);
    }

    public function softDelete(int $id): void
    {
        $ingredient = Ingredient::findOrFail($id);
        $name = $ingredient->name;
        $ingredient->delete();

        $this->dispatch('toast', [
            'type' => 'success',
            'message' => "Bahan baku \"{$name}\" dipindahkan ke Trash.",
        ]);
    }

    public function render(): View
    {
        $ingredients = Ingredient::query()
            ->when($this->search !== '', function ($query) {
                $query->where('name', 'like', '%'.$this->search.'%');
            })
            ->when($this->categoryFilter !== '', function ($query) {
                $query->where('category', $this->categoryFilter);
            })
            ->when($this->statusFilter !== '', function ($query) {
                $query->where('status', $this->statusFilter);
            })
            ->when($this->lowStock, function ($query) {
                $query->where('stock', '<=', Ingredient::LOW_STOCK_THRESHOLD);
            })
            ->orderBy('stock')
            ->paginate(8);

        return view('livewire.ingredients.index', [
            'ingredients' => $ingredients,
            'categories' => Ingredient::CATEGORIES,
            'units' => Ingredient::UNITS,
        ])->layoutData([
            'heading' => 'Manajemen Bahan Baku',
            'subheading' => 'Pantau biji kopi, susu, sirup, bubuk minuman, serta peringatan stok menipis (<= 10).',
        ]);
    }
}
