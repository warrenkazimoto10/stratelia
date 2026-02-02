@extends('layouts.app')

@section('title', 'Modifier Mon Profil - ' . $user->name)

@section('content')
<div class="container-fluid">
    <div class="row justify-content-center">
        <div class="col-lg-8">
            <!-- En-tête -->
            <div class="d-flex justify-content-between align-items-center mb-4">
                <div>
                    <h1 class="h3 mb-0">
                        <i class="fas fa-user-edit text-warning me-2"></i>
                        Modifier Mon Profil
                    </h1>
                    <p class="text-muted mb-0">Mettez à jour vos informations personnelles</p>
                </div>
                <div>
                    <a href="{{ route('profile.show') }}" class="btn btn-outline-secondary">
                        <i class="fas fa-arrow-left me-2"></i>
                        Retour au Profil
                    </a>
                </div>
            </div>

            <!-- Messages d'erreur -->
            @if($errors->any())
                <div class="alert alert-danger alert-dismissible fade show" role="alert">
                    <i class="fas fa-exclamation-triangle me-2"></i>
                    <strong>Erreurs de validation :</strong>
                    <ul class="mb-0 mt-2">
                        @foreach($errors->all() as $error)
                            <li>{{ $error }}</li>
                        @endforeach
                    </ul>
                    <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
                </div>
            @endif

            <!-- Formulaire d'édition -->
            <div class="card">
                <div class="card-header">
                    <h5 class="mb-0">
                        <i class="fas fa-edit text-primary me-2"></i>
                        Informations Personnelles
                    </h5>
                </div>
                <div class="card-body">
                    <form action="{{ route('profile.update') }}" method="POST">
                        @csrf
                        @method('PUT')
                        
                        <div class="row">
                            <div class="col-md-6 mb-3">
                                <label for="name" class="form-label">
                                    <i class="fas fa-user me-1"></i>
                                    Nom complet <span class="text-danger">*</span>
                                </label>
                                <input type="text" 
                                       class="form-control @error('name') is-invalid @enderror" 
                                       id="name" 
                                       name="name" 
                                       value="{{ old('name', $user->name) }}" 
                                       required>
                                @error('name')
                                    <div class="invalid-feedback">{{ $message }}</div>
                                @enderror
                            </div>
                            
                            <div class="col-md-6 mb-3">
                                <label for="email" class="form-label">
                                    <i class="fas fa-envelope me-1"></i>
                                    Adresse email <span class="text-danger">*</span>
                                </label>
                                <input type="email" 
                                       class="form-control @error('email') is-invalid @enderror" 
                                       id="email" 
                                       name="email" 
                                       value="{{ old('email', $user->email) }}" 
                                       required>
                                @error('email')
                                    <div class="invalid-feedback">{{ $message }}</div>
                                @enderror
                            </div>
                        </div>

                        <hr class="my-4">

                        <!-- Préférences d'emails -->
                        <div class="mb-4">
                            <h5 class="mb-2">
                                <i class="fas fa-envelope-open-text text-primary me-2"></i>
                                Préférences d'emails
                            </h5>
                            <p class="text-muted mb-3" style="font-size: 0.9rem;">
                                Choisissez les emails que vous souhaitez recevoir. Ces préférences n'affectent pas les notifications internes dans l'application. Décocher = ne plus recevoir ce type d'email.
                            </p>
                            <div class="row">
                                <div class="col-md-6">
                                    <div class="form-check mb-2">
                                        <input class="form-check-input"
                                               type="checkbox"
                                               id="email_progression_notifications"
                                               name="email_progression_notifications"
                                               value="1"
                                               {{ filter_var(old('email_progression_notifications', $user->email_progression_notifications ?? true), FILTER_VALIDATE_BOOLEAN) ? 'checked' : '' }}>
                                        <label class="form-check-label" for="email_progression_notifications">
                                            <strong>Mises à jour de progression</strong><br>
                                            <small class="text-muted">Recevoir un email quand la progression de vos piliers / objectifs est modifiée.</small>
                                        </label>
                                    </div>

                                    <div class="form-check mb-2">
                                        <input class="form-check-input"
                                               type="checkbox"
                                               id="email_weekly_reporting_reminders"
                                               name="email_weekly_reporting_reminders"
                                               value="1"
                                               {{ filter_var(old('email_weekly_reporting_reminders', $user->email_weekly_reporting_reminders ?? true), FILTER_VALIDATE_BOOLEAN) ? 'checked' : '' }}>
                                        <label class="form-check-label" for="email_weekly_reporting_reminders">
                                            <strong>Rappels de reporting hebdomadaire</strong><br>
                                            <small class="text-muted">Recevoir un rappel par email pour compléter votre reporting de la semaine.</small>
                                        </label>
                                    </div>
                                </div>
                                <div class="col-md-6">
                                    <div class="form-check mb-2">
                                        <input class="form-check-input"
                                               type="checkbox"
                                               id="email_validation_requests"
                                               name="email_validation_requests"
                                               value="1"
                                               {{ filter_var(old('email_validation_requests', $user->email_validation_requests ?? true), FILTER_VALIDATE_BOOLEAN) ? 'checked' : '' }}>
                                        <label class="form-check-label" for="email_validation_requests">
                                            <strong>Demandes de validation</strong><br>
                                            <small class="text-muted">Recevoir un email quand une nouvelle demande de validation vous est assignée.</small>
                                        </label>
                                    </div>

                                    <div class="form-check mb-2">
                                        <input class="form-check-input"
                                               type="checkbox"
                                               id="email_validation_results"
                                               name="email_validation_results"
                                               value="1"
                                               {{ filter_var(old('email_validation_results', $user->email_validation_results ?? true), FILTER_VALIDATE_BOOLEAN) ? 'checked' : '' }}>
                                        <label class="form-check-label" for="email_validation_results">
                                            <strong>Résultats de validation</strong><br>
                                            <small class="text-muted">Recevoir un email quand une de vos demandes de validation est approuvée, refusée ou expirée.</small>
                                        </label>
                                    </div>
                                </div>
                            </div>
                        </div>

                        <div class="row">
                            <div class="col-md-6 mb-3">
                                <label for="current_password" class="form-label">
                                    <i class="fas fa-lock me-1"></i>
                                    Mot de passe actuel
                                </label>
                                <input type="password" 
                                       class="form-control @error('current_password') is-invalid @enderror" 
                                       id="current_password" 
                                       name="current_password">
                                <small class="form-text text-muted">
                                    Requis uniquement si vous souhaitez changer votre mot de passe
                                </small>
                                @error('current_password')
                                    <div class="invalid-feedback">{{ $message }}</div>
                                @enderror
                            </div>
                            
                            <div class="col-md-6 mb-3">
                                <label for="new_password" class="form-label">
                                    <i class="fas fa-key me-1"></i>
                                    Nouveau mot de passe
                                </label>
                                <input type="password" 
                                       class="form-control @error('new_password') is-invalid @enderror" 
                                       id="new_password" 
                                       name="new_password">
                                <small class="form-text text-muted">
                                    Minimum 8 caractères
                                </small>
                                @error('new_password')
                                    <div class="invalid-feedback">{{ $message }}</div>
                                @enderror
                            </div>
                        </div>

                        <div class="row">
                            <div class="col-md-6 mb-3">
                                <label for="new_password_confirmation" class="form-label">
                                    <i class="fas fa-check-circle me-1"></i>
                                    Confirmer le nouveau mot de passe
                                </label>
                                <input type="password" 
                                       class="form-control" 
                                       id="new_password_confirmation" 
                                       name="new_password_confirmation">
                                <small class="form-text text-muted">
                                    Retapez le nouveau mot de passe
                                </small>
                            </div>
                        </div>

                        <hr class="my-4">

                        <!-- Informations en lecture seule -->
                        <div class="row">
                            <div class="col-md-6 mb-3">
                                <label class="form-label" for="role_id">
                                    <i class="fas fa-user-tag me-1"></i>
                                    Rôle
                                </label>

                                @if(auth()->user() && auth()->user()->isAdminGeneral())
                                    <select 
                                        name="role_id" 
                                        id="role_id" 
                                        class="form-select @error('role_id') is-invalid @enderror">
                                        <option value="">-- Sélectionner un rôle --</option>
                                        @foreach($roles as $role)
                                            <option value="{{ $role->id }}" 
                                                {{ (string) old('role_id', $user->role_id) === (string) $role->id ? 'selected' : '' }}>
                                                {{ $role->libelle }} ({{ $role->nom }})
                                            </option>
                                        @endforeach
                                    </select>
                                    <small class="form-text text-muted">
                                        En tant qu'administrateur, vous pouvez modifier votre rôle.
                                    </small>
                                    @error('role_id')
                                        <div class="invalid-feedback">{{ $message }}</div>
                                    @enderror
                                @else
                                    <input type="text" 
                                           class="form-control-plaintext" 
                                           value="{{ $user->role->nom ?? 'Non défini' }}" 
                                           readonly>
                                    <small class="form-text text-muted">
                                        Le rôle ne peut être modifié que par un administrateur
                                    </small>
                                @endif
                            </div>
                            
                            <div class="col-md-6 mb-3">
                                <label class="form-label">
                                    <i class="fas fa-calendar me-1"></i>
                                    Membre depuis
                                </label>
                                <input type="text" 
                                       class="form-control-plaintext" 
                                       value="{{ $user->created_at->format('d/m/Y') }}" 
                                       readonly>
                            </div>
                        </div>

                        <!-- Boutons d'action -->
                        <div class="d-flex justify-content-between mt-4">
                            <a href="{{ route('profile.show') }}" class="btn btn-outline-secondary">
                                <i class="fas fa-times me-2"></i>
                                Annuler
                            </a>
                            <button type="submit" class="btn btn-primary">
                                <i class="fas fa-save me-2"></i>
                                Sauvegarder les Modifications
                            </button>
                        </div>
                    </form>
                </div>
            </div>

            <!-- Conseils de sécurité -->
            <div class="card mt-4">
                <div class="card-header bg-light">
                    <h6 class="mb-0">
                        <i class="fas fa-shield-alt text-info me-2"></i>
                        Conseils de Sécurité
                    </h6>
                </div>
                <div class="card-body">
                    <div class="row">
                        <div class="col-md-6">
                            <ul class="list-unstyled mb-0">
                                <li class="mb-2">
                                    <i class="fas fa-check text-success me-2"></i>
                                    Utilisez un mot de passe fort (8+ caractères)
                                </li>
                                <li class="mb-2">
                                    <i class="fas fa-check text-success me-2"></i>
                                    Évitez les informations personnelles dans le mot de passe
                                </li>
                            </ul>
                        </div>
                        <div class="col-md-6">
                            <ul class="list-unstyled mb-0">
                                <li class="mb-2">
                                    <i class="fas fa-check text-success me-2"></i>
                                    Ne partagez jamais vos identifiants
                                </li>
                                <li class="mb-2">
                                    <i class="fas fa-check text-success me-2"></i>
                                    Changez régulièrement votre mot de passe
                                </li>
                            </ul>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>
@endsection

