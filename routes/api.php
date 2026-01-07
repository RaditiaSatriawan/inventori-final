<?php

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Route;

// CONTROLLERS
use App\Http\Controllers\Api\AuthController;
use App\Http\Controllers\Api\ItemApiController;

// MODELS
use App\Models\Item;
use App\Models\StockTransaction;

/*
|--------------------------------------------------------------------------
| AUTH API
|--------------------------------------------------------------------------
*/

// LOGIN → dapat token
Route::post('/login', [AuthController::class, 'login']);

// LOGOUT
Route::middleware('auth:sanctum')->post('/logout', [AuthController::class, 'logout']);


/*
|--------------------------------------------------------------------------
| PROTECTED API (WAJIB TOKEN)
|--------------------------------------------------------------------------
*/
Route::middleware('auth:sanctum')->group(function () {

    // =====================
    // ITEMS API
    // =====================
    Route::get('/items', [ItemApiController::class, 'index']);
    Route::post('/items', [ItemApiController::class, 'store']);
    Route::get('/items/{id}', [ItemApiController::class, 'show']);
    Route::delete('/items/{id}', [ItemApiController::class, 'destroy']);

    // =====================
    // STOCK TRANSACTIONS API
    // =====================
    Route::post('/transactions', function (Request $request) {

        $data = $request->validate([
            'item_id' => 'required|exists:items,id',
            'type' => 'required|in:in,out',
            'quantity' => 'required|integer|min:1',
        ]);

        $item = Item::findOrFail($data['item_id']);

        if ($data['type'] === 'out' && $item->stock < $data['quantity']) {
            return response()->json([
                'message' => 'Stok tidak cukup'
            ], 422);
        }

        $trx = StockTransaction::create([
            'item_id' => $data['item_id'],
            'type' => $data['type'],
            'quantity' => $data['quantity'],
            'user_id' => auth()->id(),
        ]);

        return response()->json($trx, 201);
    });

    // =====================
    // REPORTS API
    // =====================
    Route::get('/reports', function () {
        return response()->json([
            'total_items' => Item::count(),
            'total_stock' => Item::all()->sum->stock,
            'total_asset_value' => Item::all()->sum->asset_value,
        ]);
    });

});
