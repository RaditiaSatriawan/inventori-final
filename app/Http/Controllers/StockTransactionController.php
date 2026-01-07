<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\StockTransaction;
use App\Models\Item;
use App\Models\ActivityLog;

class StockTransactionController extends Controller
{
    public function store(Request $request)
    {
        $data = $request->validate([
            'item_id' => 'required|exists:items,id',
            'type' => 'required|in:in,out',
            'quantity' => 'required|integer|min:1',
            'description' => 'nullable|string',
        ]);

        $item = Item::findOrFail($data['item_id']);

        // VALIDASI STOK KELUAR
        if ($data['type'] === 'out' && $item->stock < $data['quantity']) {
            return back()->withErrors([
                'quantity' => 'Stok tidak mencukupi'
            ]);
        }

        StockTransaction::create([
            'item_id' => $item->id,
            'type' => $data['type'],
            'quantity' => $data['quantity'],
            'description' => $data['description'],
            'user_id' => auth()->id(),
        ]);

        ActivityLog::create([
            'user_id' => auth()->id(),
            'action' => 'STOCK ' . strtoupper($data['type']),
            'description' => "Item {$item->name}, qty {$data['quantity']}",
        ]);

        return back()->with('success', 'Transaksi stok berhasil');
    }
}
