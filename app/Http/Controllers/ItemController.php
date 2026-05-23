<?php

namespace App\Http\Controllers;

use App\Models\Item;
use App\Models\Category;
use App\Models\AuditLog;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Storage;

class ItemController extends Controller
{
    public function index(Request $request)
    {
        $query = Item::with('category')->where('is_active', true);

        if ($request->filled('search')) {
            $query->where(function ($q) use ($request) {
                $q->where('name', 'like', '%' . $request->search . '%')
                  ->orWhere('sku', 'like', '%' . $request->search . '%');
            });
        }
        if ($request->filled('category')) {
            $query->where('category_id', $request->category);
        }
        if ($request->filled('stock')) {
            if ($request->stock === 'low') {
                $query->whereColumn('stock_qty', '<=', 'min_stock');
            } elseif ($request->stock === 'empty') {
                $query->where('stock_qty', 0);
            }
        }

        $items      = $query->orderBy('name')->paginate(15)->withQueryString();
        $categories = Category::orderBy('name')->get();
        return view('items.index', compact('items', 'categories'));
    }

    public function create()
    {
        $categories = Category::orderBy('name')->get();
        $sku        = Item::generateSku();
        return view('items.create', compact('categories', 'sku'));
    }

    public function store(Request $request)
    {
        $data = $request->validate([
            'name'           => 'required|string|max:255',
            'sku'            => 'required|unique:items,sku',
            'category_id'    => 'nullable|exists:categories,id',
            'stock_qty'      => 'required|integer|min:0',
            'min_stock'      => 'required|integer|min:0',
            'buying_price'   => 'required|numeric|min:0',
            'selling_price'  => 'required|numeric|min:0',
            'rack_location'  => 'nullable|string|max:50',
            'unit'           => 'required|string|max:20',
            'description'    => 'nullable|string',
            'photo'          => 'nullable|image|max:2048',
        ]);

        if ($request->hasFile('photo')) {
            $data['photo'] = $request->file('photo')->store('items', 'public');
        }

        $item = Item::create($data);
        AuditLog::record('create', $item, [], $item->toArray());

        return redirect()->route('items.index')->with('success', 'Item berhasil ditambahkan.');
    }

    public function show(Item $item)
    {
        $item->load(['category', 'stockMovements' => fn($q) => $q->with('user')->latest()->take(10)]);
        return view('items.show', compact('item'));
    }

    public function edit(Item $item)
    {
        $categories = Category::orderBy('name')->get();
        return view('items.edit', compact('item', 'categories'));
    }

    public function update(Request $request, Item $item)
    {
        $data = $request->validate([
            'name'           => 'required|string|max:255',
            'sku'            => 'required|unique:items,sku,' . $item->id,
            'category_id'    => 'nullable|exists:categories,id',
            'min_stock'      => 'required|integer|min:0',
            'buying_price'   => 'required|numeric|min:0',
            'selling_price'  => 'required|numeric|min:0',
            'rack_location'  => 'nullable|string|max:50',
            'unit'           => 'required|string|max:20',
            'description'    => 'nullable|string',
            'photo'          => 'nullable|image|max:2048',
        ]);

        if ($request->hasFile('photo')) {
            if ($item->photo) Storage::disk('public')->delete($item->photo);
            $data['photo'] = $request->file('photo')->store('items', 'public');
        }

        $old = $item->toArray();
        $item->update($data);
        AuditLog::record('update', $item, $old, $item->fresh()->toArray());

        return redirect()->route('items.index')->with('success', 'Item berhasil diperbarui.');
    }

    public function destroy(Item $item)
    {
        AuditLog::record('delete', $item, $item->toArray(), []);
        $item->update(['is_active' => false]);
        return redirect()->route('items.index')->with('success', 'Item berhasil dihapus.');
    }
}