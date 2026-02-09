<?php

namespace App\Http\Controllers;

use App\Models\Hoodie;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Gate;

class InventoryController extends Controller
{
    public function index()
    {
        if (!Gate::allows('admin')) {
            abort(403);
        }

        $hoodies = Hoodie::orderBy('stock_quantity', 'asc')->get();
        return view('inventory.index', compact('hoodies'));
    }

    public function create()
    {
        if (!Gate::allows('admin')) {
            abort(403);
        }
        return view('inventory.create');
    }

    public function store(Request $request)
    {
        if (!Gate::allows('admin')) {
            abort(403);
        }

        $request->validate([
            'color' => 'required|string',
            'size' => 'required|string',
            'stock_quantity' => 'required|integer|min:0',
        ]);

        Hoodie::updateOrCreate(
            ['color' => $request->color, 'size' => $request->size],
            ['stock_quantity' => $request->stock_quantity]
        );

        return redirect()->route('inventory.index')->with('success', 'Inventory updated successfully!');
    }

    public function edit(Hoodie $hoodie)
    {
        if (!Gate::allows('admin')) {
            abort(403);
        }
        return view('inventory.edit', compact('hoodie'));
    }

    public function update(Request $request, Hoodie $hoodie)
    {
        if (!Gate::allows('admin')) {
            abort(403);
        }

        $request->validate([
            'stock_quantity' => 'required|integer|min:0',
        ]);

        $hoodie->update([
            'stock_quantity' => $request->stock_quantity,
        ]);

        return redirect()->route('inventory.index')->with('success', 'Stock updated successfully!');
    }
}
