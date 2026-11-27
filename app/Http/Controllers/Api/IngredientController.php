<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Http\Requests\Api\StoreIngredientRequest;
use App\Http\Requests\Api\UpdateIngredientRequest;
use App\Http\Resources\IngredientResource;
use App\Jobs\LowStockAlertJob;
use App\Models\Ingredient;
use App\Models\StockLog;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;

class IngredientController extends Controller
{
    public function index(Request $request): JsonResponse
    {
        $ingredients = Ingredient::query()
            ->when($request->filled('search'), fn ($q) => $q->where('name', 'like', '%'.$request->string('search').'%'))
            ->when($request->filled('category'), fn ($q) => $q->where('category', $request->string('category')))
            ->when($request->filled('status'), fn ($q) => $q->where('status', $request->string('status')))
            ->when($request->boolean('low_stock'), fn ($q) => $q->where('stock', '<=', Ingredient::LOW_STOCK_THRESHOLD))
            ->orderBy('stock')
            ->paginate($request->integer('per_page', 15));

        return response()->json([
            'success' => true,
            'message' => 'Daftar bahan baku berhasil diambil.',
            'data' => IngredientResource::collection($ingredients),
            'meta' => [
                'current_page' => $ingredients->currentPage(),
                'last_page' => $ingredients->lastPage(),
                'per_page' => $ingredients->perPage(),
                'total' => $ingredients->total(),
            ],
        ]);
    }

    public function show(int $id): JsonResponse
    {
        $ingredient = Ingredient::find($id);

        if (! $ingredient) {
            return response()->json([
                'success' => false,
                'message' => 'Bahan baku tidak ditemukan.',
            ], 404);
        }

        return response()->json([
            'success' => true,
            'message' => 'Detail bahan baku berhasil diambil.',
            'data' => new IngredientResource($ingredient),
        ]);
    }

    public function store(StoreIngredientRequest $request): JsonResponse
    {
        $ingredient = Ingredient::create($request->validated());

        if ((float) $ingredient->stock > 0) {
            StockLog::create([
                'ingredient_id' => $ingredient->id,
                'type' => 'in',
                'quantity' => $ingredient->stock,
                'description' => 'Penambahan bahan baku via REST API',
            ]);
        }

        if ($ingredient->isLowStock()) {
            LowStockAlertJob::dispatch($ingredient);
        }

        return response()->json([
            'success' => true,
            'message' => 'Bahan baku berhasil dibuat.',
            'data' => new IngredientResource($ingredient),
        ], 201);
    }

    public function update(UpdateIngredientRequest $request, int $id): JsonResponse
    {
        $ingredient = Ingredient::find($id);

        if (! $ingredient) {
            return response()->json([
                'success' => false,
                'message' => 'Bahan baku tidak ditemukan.',
            ], 404);
        }

        $previousStock = (float) $ingredient->stock;
        $ingredient->update($request->validated());
        $newStock = (float) $ingredient->stock;

        if ($newStock !== $previousStock) {
            StockLog::create([
                'ingredient_id' => $ingredient->id,
                'type' => $newStock >= $previousStock ? 'in' : 'out',
                'quantity' => abs($newStock - $previousStock),
                'description' => 'Pembaruan stok via REST API',
            ]);
        }

        if ($ingredient->isLowStock()) {
            LowStockAlertJob::dispatch($ingredient);
        }

        return response()->json([
            'success' => true,
            'message' => 'Bahan baku berhasil diperbarui.',
            'data' => new IngredientResource($ingredient),
        ]);
    }

    public function destroy(int $id): JsonResponse
    {
        $ingredient = Ingredient::find($id);

        if (! $ingredient) {
            return response()->json([
                'success' => false,
                'message' => 'Bahan baku tidak ditemukan.',
            ], 404);
        }

        $ingredient->delete();

        return response()->json([
            'success' => true,
            'message' => 'Bahan baku berhasil dihapus (Soft Delete).',
        ]);
    }
}
