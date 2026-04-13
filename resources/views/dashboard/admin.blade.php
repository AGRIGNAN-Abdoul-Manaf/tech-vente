@extends('layouts.app')

@section('content')
<h2 class="mb-4">Dashboard Admin </h2>

@foreach($notifications as $notif)
    <div class="alert alert-warning alert-dismissible fade show" role="alert">
        <i class="bi bi-exclamation-triangle"></i> {{ $notif }}
        <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Close"></button>
    </div>
@endforeach

<div class="row mb-4">
    <div class="col-md-3">
        <div class="card bg-primary text-white p-3">
            <h5>Total Ventes</h5>
            <h2>{{ $totalSales }}</h2>
        </div>
    </div>
    <div class="col-md-3">
        <div class="card bg-success text-white p-3">
            <h5>C.A Global</h5>
            <h2>{{ number_format($totalAmount, 2) }} €</h2>
        </div>
    </div>
    <div class="col-md-3">
        <div class="card bg-info text-white p-3">
            <h5>C.A du Mois</h5>
            <h2>{{ number_format($monthAmount, 2) }} €</h2>
        </div>
    </div>
    <div class="col-md-3">
        <div class="card bg-warning text-dark p-3">
            <h5>C.A du Jour</h5>
            <h2>{{ number_format($todayAmount, 2) }} €</h2>
        </div>
    </div>
</div>

<div class="row">
    <div class="col-md-7">
        <div class="card p-3">
            <h4>Aperçu des Ventes</h4>
            <canvas id="salesChart" height="150"></canvas>
        </div>
    </div>
    <div class="col-md-5">
        <div class="card p-3">
            <h4>Produits en Rupture </h4>
            <ul class="list-group list-group-flush mt-2">
                @forelse($lowStockProducts as $p)
                    <li class="list-group-item d-flex justify-content-between align-items-center">
                        {{ $p->name }}
                        <span class="badge bg-danger rounded-pill">{{ $p->stock }}</span>
                    </li>
                @empty
                    <li class="list-group-item text-success">Aucun produit en rupture !</li>
                @endforelse
            </ul>
        </div>
    </div>
</div>
    <audio id="alertSound" src="https://www.soundjay.com/buttons/beep-01a.mp3"></audio>
@endsection

@section('scripts')
<script src="https://cdn.jsdelivr.net/npm/chart.js"></script>
<script>
    const ctx = document.getElementById('salesChart');
    new Chart(ctx, {
        type: 'bar',
        data: {
            labels: ['Lun', 'Mar', 'Mer', 'Jeu', 'Ven', 'Sam', 'Dim'],
            datasets: [{
                label: 'Ventes cette semaine',
                data: [12, 19, 3, 5, 2, 3, 7],
                backgroundColor: '#38bdf8'
            }]
        }
    });

    @if($lowStockProducts->count() > 0)
        document.addEventListener("DOMContentLoaded", function () {
            let message = " Stock critique pour :\n";

            @foreach($lowStockProducts as $product)
                message += "- {{ addslashes($product->name) }} ({{ $product->stock }} restants)\n";
            @endforeach

            // Jouer le son
            let audio = document.getElementById('alertSound');
            if (audio) {
                // Certains navigateurs bloquent l'autoplay, on l'attache donc
                audio.play().catch(e => console.log("Audio autoplay blocked by browser"));
            }

            Swal.fire({
                title: "Alerte Stock ",
                text: message,
                icon: "warning",
                confirmButtonText: "Compris",
                background: '#152744',
                color: '#fff'
            });
        });
    @endif
</script>
@endsection