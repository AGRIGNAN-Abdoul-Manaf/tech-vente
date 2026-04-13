@extends('layouts.app')

@section('content')
<div class="d-flex justify-content-between align-items-center mb-4">
    <h2 class="fw-bold mb-0">Paramètres</h2>
</div>

<div class="card shadow-sm border-0 mb-4 overflow-hidden rounded-3">
    <div class="card-body p-0">
        <div class="row g-0">
            
            <!-- Colonne Profil Visuel (Gauche) -->
            <div class="col-md-4 bg-light d-flex flex-column align-items-center justify-content-center p-5 border-end">
                <div class="rounded-circle bg-primary text-white d-flex align-items-center justify-content-center mb-3 shadow-sm" style="width: 120px; height: 120px; font-size: 3rem; font-weight: bold;">
                    {{ strtoupper(substr(auth()->user()->name, 0, 1)) }}
                </div>
                <h4 class="fw-bold mb-1">{{ auth()->user()->name }}</h4>
                <p class="text-muted mb-0"><span class="badge bg-secondary px-3 py-2 mt-1">{{ strtoupper(auth()->user()->role) }}</span></p>
                
                <hr class="w-100 my-4 text-muted">
                
                <div class="text-center text-muted small">
                    <i class="bi bi-shield-check display-4 text-success mb-2 d-block"></i>
                    <p class="mb-0">Votre compte est sécurisé.<br>Modifiez vos accès ci-contre uniquement si nécessaire.</p>
                </div>
            </div>

            <!-- Colonne Formulaire (Droite) -->
            <div class="col-md-8 p-5">
                <form action="{{ route('settings.profile') }}" method="POST">
                    @csrf
                    
                    <!-- Section Informations -->
                    <div class="d-flex align-items-center mb-4">
                        <div class="bg-primary bg-opacity-10 text-primary rounded p-2 me-3">
                            <i class="bi bi-person-fill fs-5"></i>
                        </div>
                        <h5 class="fw-bold mb-0">Informations Personnelles</h5>
                    </div>
                    
                    <div class="row g-4 mb-5">
                        <div class="col-md-6">
                            <label class="form-label text-muted small text-uppercase fw-bold">Nom complet</label>
                            <input type="text" name="name" class="form-control form-control-lg bg-light border-0 shadow-none" value="{{ old('name', auth()->user()->name) }}" required>
                        </div>
                        <div class="col-md-6">
                            <label class="form-label text-muted small text-uppercase fw-bold">Adresse E-mail</label>
                            <input type="email" name="email" class="form-control form-control-lg bg-light border-0 shadow-none" value="{{ old('email', auth()->user()->email) }}" required>
                        </div>
                    </div>

                    <hr class="border-light my-5">

                    <!-- Section Sécurité -->
                    <div class="d-flex align-items-center mb-4 mt-2">
                        <div class="bg-danger bg-opacity-10 text-danger rounded p-2 me-3">
                            <i class="bi bi-shield-lock-fill fs-5"></i>
                        </div>
                        <h5 class="fw-bold mb-0">Sécurité & Mot de passe</h5>
                    </div>
                    
                    <div class="row g-4 mb-5">
                        <div class="col-md-6">
                            <label class="form-label text-muted small text-uppercase fw-bold">Nouveau mot de passe</label>
                            <input type="password" name="password" class="form-control form-control-lg bg-light border-0 shadow-none" placeholder="Laissez vide pour conserver l'actuel">
                        </div>
                        <div class="col-md-6">
                            <label class="form-label text-muted small text-uppercase fw-bold">Confirmer le mot de passe</label>
                            <input type="password" name="password_confirmation" class="form-control form-control-lg bg-light border-0 shadow-none" placeholder="••••••••">
                        </div>
                    </div>

                    <div class="text-end mt-4">
                        <button type="submit" class="btn btn-primary btn-lg px-5 fw-bold shadow-sm rounded-pill">
                            <i class="bi bi-check2-circle me-2"></i> Enregistrer les modifications
                        </button>
                    </div>
                </form>
            </div>
            
        </div>
    </div>
</div>
@endsection
