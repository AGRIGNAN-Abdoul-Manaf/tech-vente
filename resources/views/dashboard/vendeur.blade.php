@extends('layouts.app')

@section('content')
<h2 class="mb-4">Vos Performances </h2>

@foreach($notifications as $notif)
    <div class="alert alert-info alert-dismissible fade show" role="alert">
        <i class="bi bi-info-circle"></i> {{ $notif }}
        <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Close"></button>
    </div>
@endforeach

<div class="row mb-4">
    <div class="col-md-3">
        <div class="card bg-primary text-white p-3">
            <h5>Vos Ventes Globales</h5>
            <h2>{{ $totalSales }}</h2>
        </div>
    </div>
    <div class="col-md-3">
        <div class="card bg-success text-white p-3">
            <h5>Votre C.A Global</h5>
            <h2>{{ number_format($totalAmount, 2) }} €</h2>
        </div>
    </div>
    <div class="col-md-3">
        <div class="card bg-info text-white p-3">
            <h5>Votre C.A du Mois</h5>
            <h2>{{ number_format($monthAmount, 2) }} €</h2>
        </div>
    </div>
    <div class="col-md-3">
        <div class="card bg-warning text-dark p-3">
            <h5>Votre C.A du Jour</h5>
            <h2>{{ number_format($todayAmount, 2) }} €</h2>
        </div>
    </div>
</div>

<div class="card p-3 text-center">
    <h3>Prêt à vendre ?</h3>
    <p class="text-muted">Accédez rapidement à l'interface de Point de Vente.</p>
    <div>
        <a href="{{ route('sales.create') }}" class="btn btn-lg btn-primary"><i class="bi bi-cart"></i> Nouvelle Vente</a>
    </div>
</div>
@endsection