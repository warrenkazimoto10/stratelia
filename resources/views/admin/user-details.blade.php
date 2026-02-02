@extends('layouts.app')

@section('title', 'Détails Utilisateur - ' . $user->name)

@section('content')
<div class="container-fluid">
    <div class="row">
        <div class="col-12">
            <!-- En-tête -->
            <div class="d-flex justify-content-between align-items-center mb-4">
                <div>
                    <h1 class="h3 mb-0">
                        <i class="fas fa-user-circle text-info me-2"></i>
                        Détails de l'Utilisateur
                    </h1>
                    <p class="text-muted mb-0">{{ $user->name }} - {{ $user->email }}</p>
                </div>
                <div>
                    <a href="{{ route('admin.users') }}" class="btn btn-outline-secondary me-2">
                        <i class="fas fa-arrow-left me-2"></i>
                        Retour à la Liste
                    </a>
                    <a href="{{ route('admin.user.edit', $user) }}" class="btn btn-warning">
                        <i class="fas fa-edit me-2"></i>
                        Modifier
                    </a>
                </div>
            </div>

            <div class="row">
                <!-- Informations principales -->
                <div class="col-lg-8">
                    <!-- Informations de base -->
                    <div class="card mb-4">
                        <div class="card-header">
                            <h5 class="mb-0">
                                <i class="fas fa-info-circle text-primary me-2"></i>
                                Informations de Base
                            </h5>
                        </div>
                        <div class="card-body">
                            <div class="row">
                                <div class="col-md-6 mb-3">
                                    <label class="form-label fw-bold text-muted">Nom complet</label>
                                    <p class="form-control-plaintext">{{ $user->name }}</p>
                                </div>
                                <div class="col-md-6 mb-3">
                                    <label class="form-label fw-bold text-muted">Adresse email</label>
                                    <p class="form-control-plaintext">{{ $user->email }}</p>
                                </div>
                                <div class="col-md-6 mb-3">
                                    <label class="form-label fw-bold text-muted">Rôle</label>
                                    <p class="form-control-plaintext">
                                        <span class="badge bg-{{ $user->role->nom === 'admin_general' ? 'danger' : 'primary' }}">
                                            {{ ucfirst(str_replace('_', ' ', $user->role->nom ?? 'Non défini')) }}
                                        </span>
                                    </p>
                                </div>
                                <div class="col-md-6 mb-3">
                                    <label class="form-label fw-bold text-muted">Statut du compte</label>
                                    <p class="form-control-plaintext">
                                        @if($user->is_active)
                                            <span class="badge bg-success">
                                                <i class="fas fa-check me-1"></i>
                                                Actif
                                            </span>
                                        @else
                                            <span class="badge bg-secondary">
                                                <i class="fas fa-times me-1"></i>
                                                Inactif
                                            </span>
                                        @endif
                                    </p>
                                </div>
                                <div class="col-md-6 mb-3">
                                    <label class="form-label fw-bold text-muted">Membre depuis</label>
                                    <p class="form-control-plaintext">{{ $user->created_at->format('d/m/Y à H:i') }}</p>
                                </div>
                                <div class="col-md-6 mb-3">
                                    <label class="form-label fw-bold text-muted">Dernière connexion</label>
                                    <p class="form-control-plaintext">
                                        {{ $user->last_login_at ? \Carbon\Carbon::parse($user->last_login_at)->diffForHumans() : 'Jamais' }}
                                    </p>
                                </div>
                            </div>
                        </div>
                    </div>

                    <!-- Éléments associés -->
                    <div class="card">
                        <div class="card-header">
                            <h5 class="mb-0">
                                <i class="fas fa-link text-success me-2"></i>
                                Éléments Associés
                            </h5>
                        </div>
                        <div class="card-body">
                            <div class="row text-center">
                                <div class="col-md-3 col-6 mb-3">
                                    <div class="border rounded p-3">
                                        <i class="fas fa-cubes fa-2x text-primary mb-2"></i>
                                        <h4 class="mb-1">{{ $user->piliers->count() }}</h4>
                                        <small class="text-muted">Piliers</small>
                                    </div>
                                </div>
                                <div class="col-md-3 col-6 mb-3">
                                    <div class="border rounded p-3">
                                        <i class="fas fa-bullseye fa-2x text-success mb-2"></i>
                                        <h4 class="mb-1">{{ $user->objectifsStrategiques->count() }}</h4>
                                        <small class="text-muted">Obj. Stratégiques</small>
                                    </div>
                                </div>
                                <div class="col-md-3 col-6 mb-3">
                                    <div class="border rounded p-3">
                                        <i class="fas fa-crosshairs fa-2x text-info mb-2"></i>
                                        <h4 class="mb-1">{{ $user->objectifsSpecifiques->count() }}</h4>
                                        <small class="text-muted">Obj. Spécifiques</small>
                                    </div>
                                </div>
                                
                                </div>
                            </div>
                        </div>
                    </div>
                </div>

                <!-- Actions et informations -->
                <div class="col-lg-4">
                    <!-- Actions rapides -->
                    <div class="card mb-4">
                        <div class="card-header">
                            <h5 class="mb-0">
                                <i class="fas fa-bolt text-warning me-2"></i>
                                Actions Rapides
                            </h5>
                        </div>
                        <div class="card-body">
                            <div class="d-grid gap-2">
                                @if($user->id !== Auth::id())
                                    <form action="{{ route('admin.user.toggle-status', $user) }}" method="POST">
                                        @csrf
                                        @method('PATCH')
                                        <button type="submit" 
                                                class="btn btn-{{ $user->is_active ? 'warning' : 'success' }} w-100"
                                                onclick="return confirm('{{ $user->is_active ? 'Désactiver' : 'Activer' }} cet utilisateur ?')">
                                            <i class="fas fa-{{ $user->is_active ? 'pause' : 'play' }} me-2"></i>
                                            {{ $user->is_active ? 'Désactiver' : 'Activer' }}
                                        </button>
                                    </form>
                                    
                                    <form action="{{ route('admin.user.delete', $user) }}" method="POST">
                                        @csrf
                                        @method('DELETE')
                                        <button type="submit" 
                                                class="btn btn-danger w-100"
                                                onclick="return confirm('Êtes-vous sûr de vouloir supprimer cet utilisateur ? Cette action est irréversible.')">
                                            <i class="fas fa-trash me-2"></i>
                                            Supprimer
                                        </button>
                                    </form>
                                @else
                                    <div class="alert alert-info text-center mb-0">
                                        <i class="fas fa-info-circle me-2"></i>
                                        Vous ne pouvez pas modifier votre propre compte
                                    </div>
                                @endif
                            </div>
                        </div>
                    </div>

                    <!-- Informations de sécurité -->
                    <div class="card">
                        <div class="card-header">
                            <h5 class="mb-0">
                                <i class="fas fa-shield-alt text-success me-2"></i>
                                Sécurité
                            </h5>
                        </div>
                        <div class="card-body">
                            <div class="mb-3">
                                <label class="form-label fw-bold text-muted">Dernière modification</label>
                                <p class="form-control-plaintext">
                                    {{ $user->updated_at->format('d/m/Y à H:i') }}
                                </p>
                            </div>
                            <div class="mb-3">
                                <label class="form-label fw-bold text-muted">ID utilisateur</label>
                                <p class="form-control-plaintext">
                                    <code>{{ $user->id }}</code>
                                </p>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>
@endsection

