@extends('layouts.app')

@section('title', 'Calendrier - Feuille de temps')

@section('content')
<div class="container-fluid p-0" style="background: linear-gradient(to bottom, #f0f9ff 0%, #f8fafc 100%); min-height: 100vh;">
    <!-- Header -->
    <div class="header-premium-modern shadow-lg mb-4 mb-md-5" style="background: linear-gradient(135deg, #00AE9E 0%, #33C2B5 100%); color: white; padding: 4rem 2rem; position: relative; overflow: hidden;">
        <div class="container-fluid position-relative" style="z-index: 2;">
            <div class="row align-items-center">
                <div class="col-12 col-lg-8">
                    <div class="d-flex align-items-center mb-2 mb-md-3">
                        <div class="icon-wrapper me-2 me-md-3 d-none d-sm-flex" style="width: 50px; height: 50px; background: rgba(255,255,255,0.2); border-radius: 20px; display: flex; align-items: center; justify-content: center; backdrop-filter: blur(10px);">
                            <i class="fas fa-calendar fs-2"></i>
                        </div>
                        <div>
                            <h1 class="display-4 fw-bold mb-1 mb-md-2" style="color: white; text-shadow: 0 2px 10px rgba(0,0,0,0.2);">
                                <span class="d-none d-md-inline">Calendrier</span>
                                <span class="d-inline d-md-none">Calendrier</span>
                                @if($isAdmin && $user->id != $currentUser->id)
                                    <span class="fs-5 d-block mt-2 d-none d-md-block" style="color: rgba(255,255,255,0.9); font-weight: 400;">
                                        <i class="fas fa-user me-2"></i>{{ $user->name }}
                                    </span>
                                @endif
                            </h1>
                            <p class="lead mb-0 d-none d-md-block" style="color: rgba(255,255,255,0.95); font-weight: 300;">
                                @if($isAdmin && $user->id != $currentUser->id)
                                    Visualisez les activités de {{ $user->name }} sur le calendrier
                                @else
                                    Visualisez vos activités sur le calendrier
                                @endif
                            </p>
                        </div>
                    </div>
                </div>
                <div class="col-12 col-lg-4 mt-3 mt-lg-0 text-lg-end">
                    <div class="d-flex gap-2 justify-content-lg-end flex-wrap">
                        <a href="{{ route('time-entries.create', ['redirect_to' => route('time-entries.calendar')]) }}" class="btn btn-light btn-lg rounded-pill px-2 px-md-4 py-2 py-md-3 fw-bold shadow-lg hover-lift transition-all flex-grow-1 flex-md-grow-0 d-none d-md-inline-flex" style="font-size: 0.875rem; text-decoration: none;">
                            <i class="fas fa-plus-circle me-1 me-md-2"></i><span class="d-none d-sm-inline">Nouvelle activité</span>
                        </a>
                        <div class="btn-group d-none d-md-flex">
                            <button type="button" class="btn btn-light btn-lg rounded-pill px-2 px-md-4 py-2 py-md-3 fw-bold shadow-lg dropdown-toggle" data-bs-toggle="dropdown" style="font-size: 0.875rem;">
                                <i class="fas fa-download me-1 me-md-2"></i><span class="d-none d-sm-inline">Exporter</span>
                            </button>
                            <ul class="dropdown-menu">
                                <li><a class="dropdown-item" href="{{ route('time-entries.export.pdf', ['start' => $startDate->format('Y-m-d'), 'end' => $endDate->format('Y-m-d')]) }}"><i class="fas fa-file-pdf me-2"></i>PDF</a></li>
                                <li><a class="dropdown-item" href="{{ route('time-entries.export.excel', ['start' => $startDate->format('Y-m-d'), 'end' => $endDate->format('Y-m-d')]) }}"><i class="fas fa-file-excel me-2"></i>Excel</a></li>
                            </ul>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>

    <div class="container-fluid px-4 pb-5">
        <!-- Contrôles du calendrier -->
        <div class="card border-0 shadow-sm rounded-4 mb-4" style="background: white; overflow: hidden;">
            <div class="card-body p-4">
                <div class="row align-items-center">
                    <div class="col-12 col-md-6 mb-3 mb-md-0">
                        <div class="d-flex align-items-center gap-3 flex-wrap">
                            <button class="btn btn-outline-primary rounded-pill" onclick="changeMonth(-1)" id="prevBtn">
                                <i class="fas fa-chevron-left"></i>
                            </button>
                    <h3 class="mb-0 fw-bold" id="currentMonthDisplay" data-date="{{ $date->format('Y-m-d') }}">
                        {{ $date->translatedFormat('F Y') }}
                    </h3>
                            <button class="btn btn-outline-primary rounded-pill" onclick="changeMonth(1)" id="nextBtn">
                                <i class="fas fa-chevron-right"></i>
                            </button>
                            <button class="btn btn-outline-secondary rounded-pill ms-2" onclick="goToToday()">
                                <i class="fas fa-calendar-day me-1"></i>Aujourd'hui
                            </button>
                        </div>
                    </div>
                    <div class="col-12 col-md-6">
                        <div class="d-flex align-items-center gap-3 justify-content-md-end flex-wrap">
                            @if($isAdmin && $users->count() > 0)
                            <div class="mb-2 mb-md-0">
                                <label for="userSelect" class="form-label mb-1 fw-bold small">Utilisateur :</label>
                                <select class="form-select form-select-sm rounded-pill" id="userSelect" onchange="changeUser()" style="min-width: 200px;">
                                    <option value="{{ $currentUser->id }}" {{ !$selectedUserId || $selectedUserId == $currentUser->id ? 'selected' : '' }}>
                                        {{ $currentUser->name }} (Moi)
                                    </option>
                                    @foreach($users as $u)
                                        @if($u->id != $currentUser->id)
                                        <option value="{{ $u->id }}" {{ $selectedUserId == $u->id ? 'selected' : '' }}>
                                            {{ $u->name }}
                                        </option>
                                        @endif
                                    @endforeach
                                </select>
                            </div>
                            @endif
                            <div class="form-check form-switch d-inline-block">
                                <input class="form-check-input" type="checkbox" id="viewToggle" {{ $view == 'week' ? 'checked' : '' }} onchange="toggleView()">
                                <label class="form-check-label fw-bold" for="viewToggle">
                                    <span id="viewLabel">Mensuel</span> / <span id="viewLabel2">Hebdomadaire</span>
                                </label>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>

        <!-- Calendrier -->
        <div class="card border-0 shadow-sm rounded-4" style="background: white; overflow: hidden;">
            <div class="card-body p-4">
                <div id="calendar-container">
                    @if($view == 'month')
                        @include('time-entries.partials.calendar-month', ['date' => $date, 'user' => $user])
                    @else
                        @include('time-entries.partials.calendar-week', ['date' => $date, 'user' => $user])
                    @endif
                </div>
            </div>
        </div>


        <!-- Légende -->
        <div class="card border-0 shadow-sm rounded-4 mt-4" style="background: white; overflow: hidden;">
            <div class="card-body p-4">
                <h6 class="fw-bold mb-3">Légende</h6>
                <div class="d-flex flex-wrap gap-4">
                    <div class="d-flex align-items-center gap-2">
                        <div style="width: 20px; height: 20px; background: #E3F2FD; border: 2px solid #2196F3; border-radius: 4px;"></div>
                        <span>Activité normale</span>
                    </div>
                    <div class="d-flex align-items-center gap-2">
                        <div style="width: 20px; height: 20px; background: #F3E5F5; border: 2px solid #9C27B0; border-radius: 4px;"></div>
                        <span>Activité récurrente</span>
                    </div>
                    <div class="d-flex align-items-center gap-2">
                        <div style="width: 20px; height: 20px; background: #FFF3E0; border: 2px solid #FF9800; border-radius: 4px;"></div>
                        <span>Chevauchement détecté</span>
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>

@push('scripts')
<script src="{{ asset('js/timesheet.js') }}"></script>
<script src="{{ asset('js/calendar-drag-drop.js') }}"></script>
<script src="{{ asset('js/mobile-swipe-navigation.js') }}"></script>
<script>
document.addEventListener('DOMContentLoaded', function() {
    // Navigation mois
    // Fonction pour construire l'URL avec tous les paramètres
    function buildCalendarUrl(params = {}) {
        const urlParams = new URLSearchParams();
        if (params.date) urlParams.set('date', params.date);
        if (params.view) urlParams.set('view', params.view);
        @if($isAdmin)
        const userSelect = document.getElementById('userSelect');
        if (userSelect && params.user_id !== undefined) {
            urlParams.set('user_id', params.user_id);
        } else if (userSelect && userSelect.value && userSelect.value != '{{ $currentUser->id }}') {
            urlParams.set('user_id', userSelect.value);
        }
        @endif
        return '{{ route('time-entries.calendar') }}?' + urlParams.toString();
    }
    
    window.changeMonth = function(direction) {
        const currentDate = new Date('{{ $date->format('Y-m-d') }}');
        currentDate.setMonth(currentDate.getMonth() + direction);
        const dateStr = currentDate.toISOString().split('T')[0];
        const view = document.getElementById('viewToggle')?.checked ? 'week' : 'month';
        window.location.href = buildCalendarUrl({ date: dateStr, view: view });
    };
    
    window.goToToday = function() {
        const today = new Date().toISOString().split('T')[0];
        const view = document.getElementById('viewToggle')?.checked ? 'week' : 'month';
        window.location.href = buildCalendarUrl({ date: today, view: view });
    };
    
    window.toggleView = function() {
        const view = document.getElementById('viewToggle')?.checked ? 'week' : 'month';
        const currentDate = new Date('{{ $date->format('Y-m-d') }}');
        const dateStr = currentDate.toISOString().split('T')[0];
        window.location.href = buildCalendarUrl({ date: dateStr, view: view });
    };
    
    @if($isAdmin)
    window.changeUser = function() {
        const userSelect = document.getElementById('userSelect');
        if (userSelect) {
            const userId = userSelect.value;
            const currentDate = new Date('{{ $date->format('Y-m-d') }}');
            const dateStr = currentDate.toISOString().split('T')[0];
            const view = document.getElementById('viewToggle')?.checked ? 'week' : 'month';
            window.location.href = buildCalendarUrl({ date: dateStr, view: view, user_id: userId });
        }
    };
    @endif
});

// Fonction pour rediriger vers la page de création avec paramètres (remplace openQuickAddModal)
window.openCreateModal = function(date, time = null) {
    let url = '{{ route("time-entries.create") }}';
    const params = new URLSearchParams();
    
    if (date) {
        params.append('date', date);
    }
    
    if (time) {
        params.append('heure_debut', time);
        const [hours, minutes] = time.split(':');
        const endHour = parseInt(hours) + 1;
        params.append('heure_fin', String(endHour).padStart(2, '0') + ':' + (minutes || '00'));
    }
    
    params.append('redirect_to', '{{ route("time-entries.calendar") }}');
    
    window.location.href = url + '?' + params.toString();
};

// Alias pour compatibilité avec quick-add.js (si encore utilisé)
window.openQuickAddModal = window.openCreateModal;
</script>
@endpush


@endsection
