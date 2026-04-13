@extends('layouts.app')

@section('content')
<div class="d-flex justify-content-between align-items-center mb-3">
    <h2>Annuaire Clients </h2>
    <a href="{{ route('clients.create') }}" class="btn btn-primary">
        <i class="bi bi-plus-circle"></i> Ajouter un client
    </a>
</div>

<table class="table table-striped">
    <thead>
        <tr>
            <th>Nom du Client</th>
            <th>Téléphone</th>
            <th>Email</th>
            <th>Date d'ajout</th>
        </tr>
    </thead>
    <tbody>
        @foreach($clients as $c)
        <tr>
            <td>{{ $c->name }}</td>
            <td>{{ $c->phone }}</td>
            <td>{{ $c->email }}</td>
            <td>{{ $c->created_at->format('d/m/Y') }}</td>
        </tr>
        @endforeach
    </tbody>
</table>
@endsection