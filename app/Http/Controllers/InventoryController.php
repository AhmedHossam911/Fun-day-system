<?php

namespace App\Http\Controllers;

use App\Models\Hoodie;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Gate;

class InventoryController extends Controller
{
    public function index(Request $request)
    {
        if (!Gate::allows('admin')) {
            abort(403);
        }

        $query = Hoodie::query();

        // Search (Size or Color text)
        if ($request->filled('search')) {
            $search = $request->search;
            $query->where(function ($q) use ($search) {
                $q->where('size', 'like', "%{$search}%")
                    ->orWhere('color', 'like', "%{$search}%");
            });
        }

        // Size Filter
        if ($request->filled('size')) {
            $query->where('size', $request->size);
        }

        // Color Filter
        if ($request->filled('color')) {
            $query->where('color', $request->color);
        }

        $hoodies = $query->orderBy('stock_quantity', 'asc')->paginate(20)->withQueryString();

        $sizes = Hoodie::select('size')->distinct()->whereNotNull('size')->orderBy('size')->pluck('size');
        $colors = Hoodie::select('color')->distinct()->whereNotNull('color')->orderBy('color')->pluck('color');

        return view('inventory.index', compact('hoodies', 'sizes', 'colors'));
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
