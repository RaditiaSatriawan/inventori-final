<?php

namespace App\Http\Controllers;

use App\Models\Item;
use App\Models\Supplier;
use Illuminate\Http\Request;
use Illuminate\Support\Str;
use Illuminate\Support\Facades\Storage;
use Barryvdh\DomPDF\Facade\Pdf;
use App\Models\ActivityLog;
use App\Models\StockTransaction;

class ItemController extends Controller
{
    public function __construct()
    {
        $this->middleware('auth'); // semua harus login
        // hanya admin boleh delete/manage user-level controls in routes
    }

    public function index(Request $request)
    {
        $q = $request->query('q');
        $category = $request->query('category');
        $minPrice = $request->query('min_price');
        $maxPrice = $request->query('max_price');

        // Query utama dengan filter
        $items = Item::query()
            ->when($q, fn($qbuilder) =>
                $qbuilder->where('name', 'like', "%{$q}%")
                        ->orWhere('code', 'like', "%{$q}%"))
            ->when($category, fn($qbuilder) =>
                $qbuilder->where('category', $category))
            ->when($minPrice, fn($qbuilder) =>
                $qbuilder->where('price', '>=', $minPrice))
            ->when($maxPrice, fn($qbuilder) =>
                $qbuilder->where('price', '<=', $maxPrice))
            ->orderBy('created_at', 'desc')
            ->paginate(12)
            ->withQueryString();

        // Ambil semua kategori unik dari tabel items
        $categories = Item::select('category')
            ->distinct()
            ->whereNotNull('category')
            ->pluck('category');

        // Kirim semua variabel ke view
        return view('items.index', compact('items', 'q', 'category', 'categories', 'minPrice', 'maxPrice'));
    }

    public function create()
    {
        $suppliers = Supplier::all();
        return view('items.create', compact('suppliers'));
    }

    public function store(Request $request)
    {
        $data = $request->validate([
            'code' => 'required|unique:items,code|max:50',
            'name' => 'required|max:191',
            'description' => 'nullable',
            'category' => 'nullable|max:100',
            'quantity' => 'required|integer|min:0',
            'price' => 'required|numeric|min:0',
            'suppliers' => 'array',
            'suppliers.*' => 'exists:suppliers,id',
            'image' => 'nullable|image|mimes:jpeg,png,jpg,gif|max:2048',
        ]);

        $data['created_by'] = auth()->id();

        // Handle upload image
        if ($request->hasFile('image')) {
            $path = $request->file('image')->store('items', 'public'); 
            $data['image'] = $path; // simpan path di DB
        }

        $item = Item::create($data);

        // SET STOK AWAL DARI quantity
        if ($item->quantity > 0) {
            StockTransaction::create([
                'item_id' => $item->id,
                'type' => 'in',
                'quantity' => $item->quantity,
                'description' => 'Stok awal',
                'user_id' => auth()->id(),
            ]);
        }

        // Simpan relasi supplier
        if ($request->filled('suppliers')) {
            $item->suppliers()->sync($request->suppliers);
        }

        ActivityLog::create([
            'user_id' => auth()->id(),
            'action' => 'CREATE ITEM',
            'description' => 'Menambahkan item: '.$item->name,
        ]);

        return redirect()->route('items.index')->with('success', 'Barang berhasil ditambahkan.');
    }

    public function show(Item $item)
    {
        return view('items.show', compact('item'));
    }

    public function edit(Item $item)
    {
        $suppliers = Supplier::all();
        return view('items.edit', compact('item', 'suppliers'));
    }

    public function update(Request $request, Item $item)
    {
        $data = $request->validate([
            'code' => 'required|unique:items,code,'.$item->id.'|max:50',
            'name' => 'required|max:191',
            'description' => 'nullable',
            'category' => 'nullable|max:100',
            'quantity' => 'required|integer|min:0',
            'price' => 'required|numeric|min:0',
            'suppliers' => 'array',
            'suppliers.*' => 'exists:suppliers,id',
            'image' => 'nullable|image|mimes:jpeg,png,jpg,gif|max:2048',
        ]);

        if ($request->hasFile('image')) {
            // hapus gambar lama
            if ($item->image) {
                Storage::disk('public')->delete($item->image);
            }
            $path = $request->file('image')->store('items', 'public');
            $data['image'] = $path;
        }

        $item->update($data);

        // update pivot supplier
        $item->suppliers()->sync($request->suppliers ?? []);

        ActivityLog::create([
            'user_id' => auth()->id(),
            'action' => 'UPDATE ITEM',
            'description' => 'Mengubah item: '.$item->name,
        ]);

        return redirect()->route('items.index')->with('success', 'Barang berhasil diperbarui.');
    }

    public function destroy(Item $item)
    {
        $this->authorize('delete', $item);

        if ($item->image) {
            Storage::disk('public')->delete($item->image);
        }

        $item->delete();
        ActivityLog::create([
            'user_id' => auth()->id(),
            'action' => 'DELETE ITEM',
            'description' => 'Menghapus item: '.$item->name,
        ]);
        return redirect()->route('items.index')->with('success','Item berhasil dihapus.');
    }

    public function exportPdf(Request $request)
    {
        $items = Item::orderBy('name')->get();

        $pdf = Pdf::loadView('items.pdf', compact('items'))
                ->setPaper('a4', 'portrait');

        return $pdf->download('data-barang.pdf');
    }
}
