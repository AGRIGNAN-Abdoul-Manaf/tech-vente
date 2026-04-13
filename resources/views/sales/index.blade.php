@extends('layouts.app')

@section('content')
<div class="d-flex justify-content-between align-items-center mb-4">
    <h2>Historique des Ventes </h2>
    <a href="{{ route('sales.create') }}" class="btn btn-primary"><i class="bi bi-plus-circle"></i> Nouvelle Vente</a>
</div>

<div class="card p-3">
    <!-- Filtre simplifié -->
    <form method="GET" action="{{ route('sales.index') }}" class="row g-3 mb-4">
        <div class="col-md-4">
            <input type="date" class="form-control" name="date" value="{{ request('date') }}">
        </div>
        <div class="col-md-2">
            <button class="btn btn-outline-secondary w-100" type="submit"><i class="bi bi-search"></i> Filtrer</button>
        </div>
        @if(request('date'))
        <div class="col-md-2">
            <a href="{{ route('sales.index') }}" class="btn btn-outline-danger w-100"><i class="bi bi-x"></i> Effacer</a>
        </div>
        @endif
    </form>

    <div class="table-responsive">
        <table class="table table-hover align-middle">
            <thead class="table-light">
                <tr>
                    <th>N° Facture</th>
                    <th>Date</th>
                    <th>Client</th>
                    <th>Vendeur</th>
                    <th>Montant TTC</th>
                    <th>Action</th>
                </tr>
            </thead>
            <tbody>
                @forelse($sales as $sale)
                <tr>
                    <td><span class="badge bg-secondary">{{ $sale->invoice_number }}</span></td>
                    <td>{{ $sale->created_at->format('d/m/Y H:i') }}</td>
                    <td>{{ $sale->client->name }}</td>
                    <td>{{ $sale->user->name }}</td>
                    <td class="fw-bold text-success">{{ number_format($sale->total_amount, 2) }} €</td>
                    <td>
                        <a href="{{ route('sales.invoice', $sale->id) }}" class="btn btn-sm btn-danger" target="_blank" title="PDF Facture">
                            <i class="bi bi-file-earmark-pdf"></i>
                        </a>
                        @if(auth()->user()->role === 'admin')
                            <form action="{{ route('sales.destroy', $sale->id) }}" method="POST" class="d-inline" onsubmit="return confirm('Attention: L\'annulation de cette vente va effacer la facture et restaurer les stocks. Continuer ?');">
                                @csrf
                                @method('DELETE')
                                <button type="submit" class="btn btn-sm btn-outline-danger" title="Annuler la vente">
                                    <i class="bi bi-trash"></i>
                                </button>
                            </form>
                        @endif
                    </td>
                </tr>
                @empty
                <tr>
                    <td colspan="6" class="text-center text-muted">Aucune vente trouvée.</td>
                </tr>
                @endforelse
            </tbody>
        </table>
    </div>
    
    <div class="mt-3">
        {{ $sales->links('pagination::bootstrap-5') }}
    </div>
</div>
@endsection
