<?php

namespace App\Http\Controllers;

use App\Models\Sale;
use App\Models\SaleItem;
use App\Models\Product;
use App\Models\Client;
use App\Models\InventoryMovement;
use Illuminate\Http\Request;
use Barryvdh\DomPDF\Facade\Pdf;
use Illuminate\Support\Facades\DB;

class SaleController extends Controller
{
    public function index(Request $request)
    {
        $query = Sale::with(['client', 'user'])->latest();
        
        // Vendeur can only see their sales usually, but let's say they can see all or just theirs
        if (auth()->user()->role === 'vendeur') {
            $query->where('user_id', auth()->id());
        }

        if ($request->filled('date')) {
            $query->whereDate('created_at', $request->date);
        }

        $sales = $query->paginate(15);
        return view('sales.index', compact('sales'));
    }

    public function create()
    {
        $clients = Client::all();
        // Products will be heavily loaded in POS, but we can pass them or fetch via API. Let's pass all for simple JS.
        $products = Product::where('stock', '>', 0)->get();
        return view('sales.create', compact('clients', 'products'));
    }

    public function store(Request $request)
    {
        $request->validate([
            'client_id' => 'required|exists:clients,id',
            'items' => 'required|string', // JSON array
            'discount' => 'required|numeric|min:0',
        ]);

        $items = json_decode($request->items, true);
        if (empty($items)) {
            return back()->with('error', 'Le panier est vide.');
        }

        DB::beginTransaction();
        try {
            $amount = 0;
            
            // Calculate total amount from items first to ensure database consistency
            foreach ($items as $item) {
                $product = Product::findOrFail($item['product_id']);
                if ($product->stock < $item['quantity']) {
                    throw new \Exception("Stock insuffisant pour {$product->name}");
                }
                $amount += $product->price * $item['quantity'];
            }

            $discount = $request->discount;
            $tax_rate = 0; // Taxe désactivée car les prix sont TTC
            
            // Subtotal - Discount
            $subtotal_after_discount = max(0, $amount - $discount);
            // Total reste tel quel car pas de TVA ajoutée
            $total_amount = $subtotal_after_discount;

            $sale = Sale::create([
                'user_id' => auth()->id(),
                'client_id' => $request->client_id,
                'amount' => $amount,
                'tax_rate' => $tax_rate,
                'discount' => $discount,
                'total_amount' => $total_amount,
                'invoice_number' => 'INV-' . strtoupper(uniqid())
            ]);

            foreach ($items as $item) {
                $product = Product::findOrFail($item['product_id']);
                
                SaleItem::create([
                    'sale_id' => $sale->id,
                    'product_id' => $product->id,
                    'quantity' => $item['quantity'],
                    'unit_price' => $product->price,
                    'subtotal' => $product->price * $item['quantity']
                ]);

                // Decrease stock
                $product->decrement('stock', $item['quantity']);

                // Record Movement
                InventoryMovement::create([
                    'product_id' => $product->id,
                    'user_id' => auth()->id(),
                    'type' => 'out',
                    'quantity' => $item['quantity'],
                    'reason' => 'Vente ' . $sale->invoice_number
                ]);
            }

            DB::commit();
            return redirect()->route('sales.index')->with('success', 'Vente enregistrée avec succès ✅');

        } catch (\Exception $e) {
            DB::rollBack();
            return back()->with('error', $e->getMessage());
        }
    }

    public function show(Sale $sale)
    {
        return view('sales.show', compact('sale'));
    }
    
    // Deleting a sale should ideally restore stock. Let's implement it for completeness.
    public function destroy(Sale $sale)
    {
        DB::beginTransaction();
        try {
            foreach($sale->items as $item) {
                $item->product->increment('stock', $item->quantity);
                InventoryMovement::create([
                    'product_id' => $item->product_id,
                    'user_id' => auth()->id(),
                    'type' => 'in',
                    'quantity' => $item->quantity,
                    'reason' => 'Annulation vente ' . $sale->invoice_number
                ]);
            }
            $sale->delete();
            DB::commit();
            return redirect()->route('sales.index')->with('success', 'Vente annulée et stock restauré.');
        } catch (\Exception $e) {
            DB::rollBack();
            return back()->with('error', 'Erreur lors de l\'annulation.');
        }
    }

    public function downloadInvoice(Sale $sale)
    {
        $sale->load('items.product', 'client', 'user');
        $pdf = Pdf::loadView('invoices.pdf', compact('sale'));
        return $pdf->download($sale->invoice_number . '.pdf');
    }
}