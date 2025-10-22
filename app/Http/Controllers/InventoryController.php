<?php

namespace App\Http\Controllers;

use App\Models\Category;
use App\Models\Inventory;
use Illuminate\Http\Request;

class InventoryController extends Controller
{
    public function index()
    {
        $inventories = Inventory::with('category')->get();
        return view('Inventory.index', compact('inventories'));
    }

    public function create()
    {
        $categories = Category::all();
        return view('Inventory.create', compact('categories'));
    }

    public function store(Request $request)
    {
        $validated = $request->validate([
            'nama_barang' => 'required|string|max:255',
            'kode_barang' => 'required|string|unique:inventories,kode_barang',
            'category_id' => 'nullable|exists:categories,id',
            'quantity' => 'required|integer|min:1',
            'location' => 'nullable|string|max:255',
            'status' => 'required|in:available,unavailable',
            'description' => 'nullable|string',
        ]);

        Inventory::create([
            'item_name' => $validated['nama_barang'],
            'kode_barang' => $validated['kode_barang'],
            'category_id' => $validated['category_id'] ?? null,
            'quantity' => $validated['quantity'],
            'location' => $validated['location'],
            'status' => $validated['status'],
            'description' => $validated['description'] ?? null,
        ]);

        return redirect()->route('Inventory.index')->with('success', 'Inventory berhasil ditambahkan!');
    }

    public function show(Inventory $inventory)
    {
        return view('Inventory.show', compact('inventory'));
    }

    public function edit(Inventory $inventory)
    {
        $categories = Category::all();
        return view('Inventory.edit', compact('inventory', 'categories'));
    }

    public function update(Request $request, Inventory $inventory)
    {
        $validated = $request->validate([
            'nama_barang' => 'required|string|max:255',
            'kode_barang' => 'required|string|unique:inventories,kode_barang,' . $inventory->id,
            'category_id' => 'nullable|exists:categories,id',
            'quantity' => 'required|integer|min:1',
            'location' => 'nullable|string|max:255',
            'status' => 'required|in:available,unavailable',
            'description' => 'nullable|string',
        ]);

        $inventory->update([
            'item_name' => $validated['nama_barang'],
            'kode_barang' => $validated['kode_barang'],
            'category_id' => $validated['category_id'] ?? null,
            'quantity' => $validated['quantity'],
            'location' => $validated['location'],
            'status' => $validated['status'],
            'description' => $validated['description'] ?? null,
        ]);

        return redirect()->route('Inventory.index')->with('success', 'Inventory berhasil diperbarui!');
    }

    public function destroy(Inventory $inventory)
    {
        $inventory->delete();
        return redirect()->route('Inventory.index')->with('success', 'Inventory berhasil dihapus!');
    }
}