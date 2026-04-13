@extends('layouts.app')

@section('content')
<div class="d-flex justify-content-between align-items-center mb-4">
    <h2>Créer un Produit </h2>
    <a href="{{ route('products.index') }}" class="btn btn-outline-secondary">
        <i class="bi bi-arrow-left"></i> Retour
    </a>
</div>

<div class="card p-4 mx-auto" style="max-width: 600px;">
    <form action="{{ route('products.store') }}" method="POST" enctype="multipart/form-data">
        @csrf
        
        <div class="mb-3">
            <label class="form-label">Nom du produit <span class="text-danger">*</span></label>
            <input type="text" name="name" class="form-control" required placeholder="Ex: iPhone 15 Pro">
        </div>

        <div class="mb-3">
            <label class="form-label">Catégorie <span class="text-danger">*</span></label>
            <select name="category" class="form-select" required>
                <option value="">Sélectionnez une catégorie</option>
                <option value="Téléphone">Téléphone</option>
                <option value="Accessoire">Accessoire (Coque, Câble...)</option>
                <option value="PC/Tablette">PC / Tablette</option>
                <option value="Audio">Audio (Écouteurs, Enceintes)</option>
                <option value="Autre">Autre</option>
            </select>
        </div>

        <div class="row">
            <div class="col-md-6 mb-3">
                <label class="form-label">Prix (€) <span class="text-danger">*</span></label>
                <input type="number" step="0.01" name="price" class="form-control" required placeholder="0.00">
            </div>
            <div class="col-md-6 mb-3">
                <label class="form-label">Quantité en stock <span class="text-danger">*</span></label>
                <input type="number" name="stock" class="form-control" required value="0">
                <small class="text-muted">Combien de produits tu as actuellement</small>
            </div>
        </div>

        <div class="mb-3">
            <label class="form-label">Alerte de stock faible <span class="text-danger">*</span></label>
            <select name="min_stock_alert" class="form-select" required>
                <option value="1">Très urgent (alerte à 1 restant)</option>
                <option value="3">Faible (alerte à 3 restants)</option>
                <option value="5" selected>Normal (alerte à 5 restants)</option>
                <option value="10">Sécurité (alerte à 10 restants)</option>
            </select>
            <small class="text-muted">Tu seras alerté automatiquement quand le stock atteindra ce nombre.</small>
        </div>

        <div class="mb-4">
            <label class="form-label">Image du produit</label>
            <input type="file" name="image" class="form-control" accept="image/*">
        </div>

        <button type="submit" class="btn btn-primary w-100">Ajouter le produit</button>
    </form>
</div>
@endsection