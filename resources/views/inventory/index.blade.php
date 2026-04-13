@extends('layouts.app')

@section('content')
<div class="d-flex justify-content-between align-items-center mb-4">
    <h2>Historique des Mouvements de Stock </h2>
</div>

<div class="card p-3">
    <div class="table-responsive">
        <table class="table table-hover align-middle">
            <thead class="table-light">
                <tr>
                    <th>Date</th>
                    <th>Produit</th>
                    <th>Type</th>
                    <th>Quantité</th>
                    <th>Utilisateur</th>
                    <th>Motif</th>
                </tr>
            </thead>
            <tbody>
                @foreach($movements as $m)
                <tr>
                    <td>{{ $m->created_at->format('d/m/Y H:i') }}</td>
                    <td class="fw-bold">{{ $m->product->name }}</td>
                    <td>
                        @if($m->type === 'in')
                            <span class="badge bg-success"><i class="bi bi-arrow-down-circle"></i> Entrée</span>
                        @else
                            <span class="badge bg-danger"><i class="bi bi-arrow-up-circle"></i> Sortie</span>
                        @endif
                    </td>
                    <td>{{ $m->quantity }}</td>
                    <td>{{ $m->user->name ?? 'Système' }}</td>
                    <td class="text-muted">{{ $m->reason }}</td>
                </tr>
                @endforeach
            </tbody>
        </table>
    </div>
    <div class="mt-3">
        {{ $movements->links('pagination::bootstrap-5') }}
    </div>
</div>
@endsection
