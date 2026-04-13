<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="UTF-8">
    <title>TechVente </title>
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.10.5/font/bootstrap-icons.css">
    
    <style>
        body { 
            display: flex; 
            background-color: #f8f9fa;
            font-family: 'Segoe UI', Tahoma, Geneva, Verdana, sans-serif;
            overflow-x: hidden;
        }
        .sidebar {
            width: 250px;
            min-height: 100vh;
            background: #1e293b;
            color: #f8fafc;
            padding: 20px;
            box-shadow: 2px 0 5px rgba(0,0,0,0.1);
        }
        .sidebar-brand {
            font-size: 1.5rem;
            font-weight: 700;
            margin-bottom: 2rem;
            text-align: center;
            color: #38bdf8;
        }
        .sidebar a {
            display: block;
            color: #cbd5e1;
            padding: 12px 15px;
            text-decoration: none;
            border-radius: 8px;
            margin-bottom: 8px;
            transition: all 0.3s;
        }
        .sidebar a:hover, .sidebar a.active {
            background: #334155;
            color: #fff;
        }
        .sidebar i {
            margin-right: 10px;
        }
        .content {
            flex: 1;
            padding: 30px;
            height: 100vh;
            overflow-y: auto;
            background-color: var(--bs-body-bg);
            color: var(--bs-body-color);
        }
        .card {
            border: none;
            border-radius: 12px;
            box-shadow: 0 4px 6px -1px rgba(0,0,0,0.05);
            transition: transform 0.2s;
            background-color: var(--bs-body-bg);
        }
        html[data-bs-theme="dark"] .card {
            background-color: #2b3035 !important;
            border: 1px solid #444;
            color: #f8f9fa;
        }
        html[data-bs-theme="dark"] table {
            color: #f8f9fa;
        }
        .card:hover {
            transform: translateY(-2px);
        }
    </style>
</head>
<script src="https://cdn.jsdelivr.net/npm/sweetalert2@11"></script>
<script src="https://cdnjs.cloudflare.com/ajax/libs/quagga/0.12.1/quagga.min.js"></script>
<body>

<div class="sidebar">
    <div class="sidebar-brand">
        <i class="bi bi-cpu"></i> TechVente
    </div>

    @if(auth()->user()->role === 'admin')
        <a href="{{ route('admin.dashboard') }}"><i class="bi bi-speedometer2"></i> Dashboard Admin</a>
        <a href="{{ route('users.index') }}"><i class="bi bi-people-fill"></i> Utilisateurs</a>
        <a href="{{ route('inventory.index') }}"><i class="bi bi-box-seam"></i> Stocks</a>
    @else
        <a href="{{ route('vendeur.dashboard') }}"><i class="bi bi-speedometer2"></i> Dashboard Vendeur</a>
    @endif

    <a href="{{ route('sales.index') }}"><i class="bi bi-cart-check"></i> Ventes</a>
    <a href="{{ route('sales.create') }}"><i class="bi bi-plus-circle"></i> Nouvelle Vente</a>
    <a href="{{ route('products.index') }}"><i class="bi bi-phone"></i> Produits</a>
    <a href="{{ route('clients.index') }}"><i class="bi bi-person-lines-fill"></i> Clients</a>

    <hr class="border-secondary">
    
    <!-- Paramètres et Mode Sombre -->
    <a href="{{ route('settings.index') }}"><i class="bi bi-gear"></i> Paramètres</a>
    <a href="#" id="darkModeToggle"><i class="bi bi-moon-stars"></i> Mode Sombre</a>

    <div class="text-center mt-3 text-muted small">
        Connecté: {{ auth()->user()->name }}
    </div>

    <form method="POST" action="{{ route('logout') }}">
        @csrf
        <button class="btn btn-outline-danger mt-3 w-100"><i class="bi bi-box-arrow-right"></i> Déconnexion</button>
    </form>
</div>

<div class="content">
    @yield('content')
</div>

<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>
<script src="https://cdn.jsdelivr.net/npm/sweetalert2@11"></script>
<script>
    // System de Mode Sombre Bootstrap 5.3
    const toggleBtn = document.getElementById('darkModeToggle');
    const htmlElement = document.documentElement;
    const currentTheme = localStorage.getItem('theme') || 'light';

    htmlElement.setAttribute('data-bs-theme', currentTheme);
    updateIcon(currentTheme);

    toggleBtn.addEventListener('click', (e) => {
        e.preventDefault();
        const newTheme = htmlElement.getAttribute('data-bs-theme') === 'dark' ? 'light' : 'dark';
        htmlElement.setAttribute('data-bs-theme', newTheme);
        localStorage.setItem('theme', newTheme);
        updateIcon(newTheme);
    });

    function updateIcon(theme) {
        if (theme === 'dark') {
            toggleBtn.innerHTML = '<i class="bi bi-sun"></i> Mode Clair';
        } else {
            toggleBtn.innerHTML = '<i class="bi bi-moon-stars"></i> Mode Sombre';
        }
    }

    const Toast = Swal.mixin({
        toast: true,
        position: 'top-end',
        showConfirmButton: false,
        timer: 3000,
        timerProgressBar: true,
    });

    @if(session('success'))
        Toast.fire({ icon: 'success', title: '{{ session("success") }}' })
    @endif

    @if(session('error'))
        Toast.fire({ icon: 'error', title: "{!! addslashes(session('error')) !!}" })
    @endif

    @if ($errors->any())
        let errorHtml = '<ul class="text-start">';
        @foreach ($errors->all() as $error)
            errorHtml += '<li>{{ addslashes($error) }}</li>';
        @endforeach
        errorHtml += '</ul>';

        Swal.fire({
            icon: 'error',
            title: 'Erreurs de validation',
            html: errorHtml,
            confirmButtonText: 'Compris'
        });
    @endif
</script>
@yield('scripts')
</body>
</html>