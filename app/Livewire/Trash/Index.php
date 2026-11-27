<?php

namespace App\Livewire\Trash;

use App\Models\Ingredient;
use App\Models\Product;
use Illuminate\Support\Facades\Storage;
use Illuminate\View\View;
use Livewire\Attributes\Layout;
use Livewire\Attributes\Title;
use Livewire\Attributes\Url;
use Livewire\Component;

#[Layout('layouts::app')]
#[Title('Data Terhapus (Trash)')]
class Index extends Component
{
    #[Url(except: 'products')]
    public string $tab = 'products';

    public string $search = '';

    public function restoreProduct(int $id): void
    {
        $product = Product::onlyTrashed()->findOrFail($id);
        $product->restore();

        $this->dispatch('toast', [
            'type' => 'success',
            'message' => "Menu \"{$product->name}\" berhasil dipulihkan.",
        ]);
    }

    public function forceDeleteProduct(int $id): void
    {
        $product = Product::onlyTrashed()->findOrFail($id);
        $name = $product->name;

        if ($product->image && Storage::disk('public')->exists($product->image)) {
            Storage::disk('public')->delete($product->image);
        }

        $product->forceDelete();

        $this->dispatch('toast', [
            'type' => 'info',
            'message' => "Menu \"{$name}\" dihapus permanen.",
        ]);
    }

    public function restoreIngredient(int $id): void
    {
        $ingredient = Ingredient::onlyTrashed()->findOrFail($id);
        $ingredient->restore();

        $this->dispatch('toast', [
            'type' => 'success',
            'message' => "Bahan baku \"{$ingredient->name}\" berhasil dipulihkan.",
        ]);
    }

    public function forceDeleteIngredient(int $id): void
    {
        $ingredient = Ingredient::onlyTrashed()->findOrFail($id);
        $name = $ingredient->name;
        $ingredient->forceDelete();

        $this->dispatch('toast', [
            'type' => 'info',
            'message' => "Bahan baku \"{$name}\" dihapus permanen.",
        ]);
    }

    public function render(): View
    {
        $trashedProducts = Product::onlyTrashed()
            ->with('category')
            ->when($this->search !== '', fn ($q) => $q->where('name', 'like', '%'.$this->search.'%'))
            ->latest('deleted_at')
            ->get();

        $trashedIngredients = Ingredient::onlyTrashed()
            ->when($this->search !== '', fn ($q) => $q->where('name', 'like', '%'.$this->search.'%'))
            ->latest('deleted_at')
            ->get();

        return view('livewire.trash.index', [
            'trashedProducts' => $trashedProducts,
            'trashedIngredients' => $trashedIngredients,
        ])->layoutData([
            'heading' => 'Data Terhapus (Trash)',
            'subheading' => 'Pulihkan data menu atau bahan baku yang terhapus sementara, atau hapus secara permanen.',
        ]);
    }
}
