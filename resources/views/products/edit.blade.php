@extends('layouts.app')

@section('content')
<div class="d-flex justify-content-between align-items-center mb-4">
    <h2>Modifier Produit </h2>
    <a href="{{ route('products.index') }}" class="btn btn-outline-secondary">
        <i class="bi bi-arrow-left"></i> Retour
    </a>
</div>

<div class="card p-4 mx-auto" style="max-width: 600px;">
    <form action="{{ route('products.update', $product->id) }}" method="POST" enctype="multipart/form-data">
        @csrf
        @method('PUT')
        
        <div class="mb-3 text-center">
            @if($product->image)
                <img src="{{ asset('storage/' . $product->image) }}" alt="Image" class="img-thumbnail" style="height: 150px; object-fit: cover;">
            @else
                <div class="bg-secondary text-white d-flex align-items-center justify-content-center mx-auto rounded" style="width: 150px; height: 150px;">
                    <i class="bi bi-image" style="font-size: 3rem;"></i>
                </div>
            @endif
        </div>

        <div class="mb-3">
            <label class="form-label">Nom du produit <span class="text-danger">*</span></label>
            <input type="text" name="name" class="form-control" value="{{ $product->name }}" required>
        </div>

        <div class="mb-3">
            <label class="form-label">Catégorie <span class="text-danger">*</span></label>
            <select name="category" class="form-select" required>
                <option value="Téléphone" {{ $product->category == 'Téléphone' ? 'selected' : '' }}>Téléphone</option>
                <option value="Accessoire" {{ $product->category == 'Accessoire' ? 'selected' : '' }}>Accessoire (Coque, Câble...)</option>
                <option value="PC/Tablette" {{ $product->category == 'PC/Tablette' ? 'selected' : '' }}>PC / Tablette</option>
                <option value="Audio" {{ $product->category == 'Audio' ? 'selected' : '' }}>Audio (Écouteurs, Enceintes)</option>
                <option value="Autre" {{ $product->category == 'Autre' ? 'selected' : '' }}>Autre</option>
            </select>
        </div>

        <div class="row">
            <div class="col-md-6 mb-3">
                <label class="form-label">Prix (€) <span class="text-danger">*</span></label>
                <input type="number" step="0.01" name="price" class="form-control" value="{{ $product->price }}" required>
            </div>
            <div class="col-md-6 mb-3">
                <label class="form-label">Quantité en stock <span class="text-danger">*</span></label>
                <input type="number" name="stock" class="form-control" value="{{ $product->stock }}" required>
                <small class="text-muted">Combien de produits tu as actuellement</small>
            </div>
        </div>

        <div class="mb-3">
            <label class="form-label">Alerte de stock faible <span class="text-danger">*</span></label>
            <select name="min_stock_alert" class="form-select" required>
                <option value="1" {{ $product->min_stock_alert == 1 ? 'selected' : '' }}>Très urgent (alerte à 1 restant)</option>
                <option value="3" {{ $product->min_stock_alert == 3 ? 'selected' : '' }}>Faible (alerte à 3 restants)</option>
                <option value="5" {{ (!in_array($product->min_stock_alert, [1,3,10])) ? 'selected' : '' }}>Normal (alerte à {{ (!in_array($product->min_stock_alert, [1,3,10])) ? $product->min_stock_alert : 5 }} restants)</option>
                <option value="10" {{ $product->min_stock_alert == 10 ? 'selected' : '' }}>Sécurité (alerte à 10 restants)</option>
            </select>
            <small class="text-muted">Tu seras alerté automatiquement quand le stock atteindra ce nombre.</small>
        </div>

        <div class="mb-4">
            <label class="form-label">Nouvelle Image (laisser vide pour garder l'actuelle)</label>
            <input type="file" name="image" class="form-control" accept="image/*">
        </div>

        <button type="submit" class="btn btn-warning w-100">Mettre à jour le produit</button>
    </form>
</div>
@endsection