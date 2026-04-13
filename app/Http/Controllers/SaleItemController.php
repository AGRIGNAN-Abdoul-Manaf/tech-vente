<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\SaleItem;

class SaleItemController extends Controller
{
    public function index()
    {
        $items = SaleItem::with('product', 'sale')->get();
        return view('sale_items.index', compact('items'));
    }

    public function destroy(SaleItem $saleItem)
    {
        $saleItem->delete();
        return back()->with('success', 'Item supprimé ✅');
    }
}