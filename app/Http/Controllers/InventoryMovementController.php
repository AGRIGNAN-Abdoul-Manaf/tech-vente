<?php

namespace App\Http\Controllers;

use App\Models\InventoryMovement;
use App\Models\Product;
use Illuminate\Http\Request;

class InventoryMovementController extends Controller
{
    public function index()
    {
        $movements = InventoryMovement::with(['product', 'user'])->latest()->paginate(20);
        return view('inventory.index', compact('movements'));
    }

    public function create()
    {
        $products = Product::all();
        return view('inventory.create', compact('products'));
    }

    public function store(Request $request)
    {
        $data = $request->validate([
            'product_id' => 'required|exists:products,id',
            'type' => 'required|in:in,out',
            'quantity' => 'required|integer|min:1',
            'reason' => 'nullable|string|max:255',
        ]);

        $data['user_id'] = auth()->id();
        
        $product = Product::findOrFail($data['product_id']);
        
        if ($data['type'] === 'out' && $product->stock < $data['quantity']) {
            return back()->with('error', 'Stock insuffisant pour cette sortie manuelle.');
        }

        InventoryMovement::create($data);
        
        if ($data['type'] === 'in') {
            $product->increment('stock', $data['quantity']);
        } else {
            $product->decrement('stock', $data['quantity']);
        }

        return redirect()->route('inventory.index')->with('success', 'Mouvement de stock enregistré ✅');
    }
}
