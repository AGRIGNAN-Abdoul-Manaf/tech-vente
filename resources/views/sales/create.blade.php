@extends('layouts.app')

@section('content')
<h2 class="mb-4">Point de Vente (POS) </h2>

<div class="row">
    <!-- Colonne de gauche: Sélection des produits -->
    <div class="col-md-7">
        <div class="card p-3 mb-3">
            <h4>Produits Disponibles</h4>
            <div class="row">
                @foreach($products as $p)
                <div class="col-md-6 mb-3">
                    <div class="card h-100 border-primary cursor-pointer product-card" onclick="addToCart({{ $p->id }}, '{{ addslashes($p->name) }}', {{ $p->price }}, {{ $p->stock }})">
                        <div class="row g-0 h-100">
                            <div class="col-4 p-2 d-flex align-items-center justify-content-center border-end">
                                @if($p->image)
                                    <img src="{{ asset('storage/' . $p->image) }}" class="img-fluid rounded" alt="{{ $p->name }}" style="max-height: 60px; object-fit: contain;">
                                @else
                                    <i class="bi bi-image text-muted" style="font-size: 2rem;"></i>
                                @endif
                            </div>
                            <div class="col-8">
                                <div class="card-body py-2 px-3">
                                    <h6 class="card-title fw-bold m-0 text-truncate" title="{{ $p->name }}">{{ $p->name }}</h6>
                                    <p class="card-text text-muted small m-0">{{ $p->category }}</p>
                                    <div class="d-flex justify-content-between align-items-center mt-2">
                                        <span class="badge bg-info">{{ number_format($p->price, 2) }} €</span>
                                        <span class="badge {{ $p->stock <= $p->min_stock_alert ? 'bg-danger' : 'bg-success' }}">Stock: {{ $p->stock }}</span>
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
                @endforeach
            </div>
        </div>
    </div>

    <!-- Colonne de droite: Panier et Facturation -->
    <div class="col-md-5">
        <div class="card p-3 shadow-sm">
            <h4 class="mb-3">Détails de la Vente</h4>
            <form action="{{ route('sales.store') }}" method="POST" id="saleForm">
                @csrf
                <input type="hidden" name="items" id="itemsInput">

                <div class="mb-3">
                    <label>Client <span class="text-danger">*</span></label>
                    <select name="client_id" class="form-select border-primary" required>
                        <option value="">-- Choisir un client --</option>
                        @foreach($clients as $c)
                            <option value="{{ $c->id }}">{{ $c->name }} ({{ $c->phone }})</option>
                        @endforeach
                    </select>
                </div>

                <div class="border rounded p-2 mb-3 bg-light" style="min-height: 150px; max-height: 250px; overflow-y: auto;" id="cartContainer">
                    <p class="text-muted text-center mt-4 cart-empty-text">Le panier est vide.</p>
                </div>

                <div class="mb-4">
                    <label class="form-label fw-bold text-dark"> Réduction (facultatif)</label>
                    <div class="input-group">
                        <input type="number" step="0.01" min="0" class="form-control text-end fw-bold text-danger" name="discount" id="discountInput" value="0" onkeyup="updateCart()" onchange="updateCart()">
                        <span class="input-group-text bg-light">€</span>
                    </div>
                    <small class="text-muted mt-1 d-block">Montant à déduire du prix total</small>
                </div>

                <!-- La TVA a été retirée pour éviter d'augmenter le prix client 
                car les prix boutique sont censés être TTC (Tout Compris) -->

                <hr class="my-4">

                <div class="d-flex justify-content-between align-items-center fs-3 fw-bold mb-4 text-success bg-success bg-opacity-10 rounded p-3 border border-success border-opacity-25 shadow-sm">
                    <span> Total à payer</span>
                    <span id="grandTotalDisplay">0.00 €</span>
                </div>

                <button type="submit" class="btn btn-success w-100 btn-lg" id="submitBtn" disabled>
                    <i class="bi bi-check-circle"></i> Valider la Vente
                </button>
            </form>
        </div>
    </div>
</div>

<style>
    .cursor-pointer { cursor: pointer; }
    .product-card:hover { background-color: #f0f9ff; border-color: #38bdf8 !important; }
</style>
@endsection

@section('scripts')
<script>
    let cart = [];

    function addToCart(id, name, price, maxStock) {
        let existing = cart.find(i => i.product_id === id);
        if (existing) {
            if (existing.quantity >= maxStock) {
                Toast.fire({ icon: 'error', title: 'Stock maximum atteint !' });
                return;
            }
            existing.quantity++;
        } else {
            if (maxStock <= 0) {
                Toast.fire({ icon: 'error', title: 'Rupture de stock !' });
                return;
            }
            cart.push({ product_id: id, name: name, price: price, quantity: 1, max: maxStock });
        }
        updateCart();
    }

    function remove(id) {
        cart = cart.filter(i => i.product_id !== id);
        updateCart();
    }

    function updateCart() {
        let container = document.getElementById('cartContainer');
        let html = '';
        let subtotal = 0;

        cart.forEach(item => {
            let itemTotal = item.price * item.quantity;
            subtotal += itemTotal;
            html += `
                <div class="d-flex justify-content-between align-items-center mb-2 border-bottom pb-1">
                    <div>
                        <span class="fw-bold">${item.name}</span><br>
                        <small class="text-muted">${item.quantity} x ${item.price.toFixed(2)} €</small>
                    </div>
                    <div class="d-flex align-items-center">
                        <span class="fw-bold me-3">${itemTotal.toFixed(2)} €</span>
                        <button type="button" class="btn btn-sm btn-outline-danger" onclick="remove(${item.product_id})">
                            <i class="bi bi-trash"></i>
                        </button>
                    </div>
                </div>
            `;
        });

        if (cart.length === 0) {
            container.innerHTML = '<p class="text-muted text-center mt-4">Le panier est vide.</p>';
        } else {
            container.innerHTML = html;
        }

        let discount = parseFloat(document.getElementById('discountInput').value) || 0;
        
        let subtotalAfterDiscount = Math.max(0, subtotal - discount);
        let finalTotal = subtotalAfterDiscount;

        document.getElementById('grandTotalDisplay').innerText = finalTotal.toFixed(2) + ' €';
        document.getElementById('itemsInput').value = JSON.stringify(cart);
        
        document.getElementById('submitBtn').disabled = cart.length === 0;
    }
</script>
@endsection