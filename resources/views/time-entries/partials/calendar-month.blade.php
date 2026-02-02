@php
    $startOfMonth = $date->copy()->startOfMonth();
    $endOfMonth = $date->copy()->endOfMonth();
    $firstDay = $startOfMonth->copy()->startOfWeek(Carbon\Carbon::SUNDAY);
    $lastDay = $endOfMonth->copy()->endOfWeek(Carbon\Carbon::SATURDAY);
    $today = Carbon\Carbon::today();
@endphp

<div class="calendar-month-view">
    <!-- Vue Desktop : Grille calendrier -->
    <div class="calendar-month-grid d-none d-md-block">
        <!-- En-têtes des jours -->
        <div class="calendar-header d-grid" style="grid-template-columns: repeat(7, 1fr); gap: 1px; background: #DEE2E6; margin-bottom: 1px;">
            @foreach(['Dim', 'Lun', 'Mar', 'Mer', 'Jeu', 'Ven', 'Sam'] as $dayName)
            <div class="calendar-day-header p-3 text-center fw-bold" style="background: #f8fafc; color: #343A40;">
                {{ $dayName }}
            </div>
            @endforeach
        </div>

        <!-- Grille du calendrier -->
        <div class="calendar-grid d-grid" style="grid-template-columns: repeat(7, 1fr); gap: 1px; background: #DEE2E6;">
        @php
            $currentDay = $firstDay->copy();
        @endphp
        @while($currentDay->lte($lastDay))
            @php
                $dayEntries = $entries[$currentDay->format('Y-m-d')] ?? collect();
                $isToday = $currentDay->isSameDay($today);
                $isCurrentMonth = $currentDay->month == $date->month;
                $totalHours = $dayEntries->sum(function($entry) { return $entry->getDurationInHours(); });
            @endphp
            <div class="calendar-day {{ $isToday ? 'today' : '' }} {{ !$isCurrentMonth ? 'other-month' : '' }}" 
                 style="background: {{ $isToday ? '#E8F5E9' : ($currentDay->isWeekend() ? '#F8F9FA' : 'white') }}; min-height: 120px; padding: 8px; cursor: pointer;"
                 onclick="openCreateModal('{{ $currentDay->format('Y-m-d') }}')"
                 role="button"
                 tabindex="0"
                 aria-label="Créer une activité le {{ $currentDay->format('d/m/Y') }}"
                 onkeypress="if(event.key === 'Enter' || event.key === ' ') { event.preventDefault(); openCreateModal('{{ $currentDay->format('Y-m-d') }}'); }">
                <!-- Numéro du jour -->
                <div class="d-flex justify-content-between align-items-start mb-2">
                    <span class="badge rounded-pill px-2 py-1 {{ $isToday ? 'bg-success' : 'bg-secondary' }}" style="font-size: 0.85rem;">
                        {{ $currentDay->day }}
                    </span>
                    @if($totalHours > 0)
                    <span class="badge bg-primary rounded-pill px-2 py-1" style="font-size: 0.75rem;">
                        {{ number_format($totalHours, 1) }}h
                    </span>
                    @endif
                </div>

                <!-- Entrées du jour -->
                <div class="entries-list" style="max-height: 80px; overflow-y: auto;">
                    @foreach($dayEntries->take(3) as $entry)
                    <a href="{{ route('time-entries.edit', ['time_entry' => $entry, 'redirect_to' => route('time-entries.calendar')]) }}" class="entry-item mb-1 p-1 rounded d-block text-decoration-none" 
                         style="background: {{ $entry->is_recurring ? '#F3E5F5' : '#E3F2FD' }}; border-left: 3px solid {{ $entry->is_recurring ? '#9C27B0' : '#2196F3' }}; font-size: 0.75rem; cursor: pointer; color: inherit;"
                         onclick="event.stopPropagation();"
                         title="{{ $entry->description }}">
                        <div class="fw-bold">{{ $entry->heure_debut_formatted }} - {{ $entry->heure_fin_formatted }}</div>
                        <div class="text-truncate">{{ Str::limit($entry->description, 25) }}</div>
                        @if($entry->element)
                        <span class="badge bg-info" style="font-size: 0.65rem;">{{ $entry->element->code ?? '' }}</span>
                        @endif
                    </a>
                    @endforeach
                    @if($dayEntries->count() > 3)
                    <div class="text-center text-muted small">
                        +{{ $dayEntries->count() - 3 }} autre(s)
                    </div>
                    @endif
                </div>
            </div>
            @php
                $currentDay->addDay();
            @endphp
        @endwhile
        </div>
    </div>

    <!-- Vue Mobile : Liste chronologique -->
    <div class="calendar-month-list d-block d-md-none">
        @php
            $currentDay = $startOfMonth->copy();
            $daysWithEntries = [];
        @endphp
        @while($currentDay->lte($endOfMonth))
            @php
                $dayKey = $currentDay->format('Y-m-d');
                $dayEntries = $entries[$dayKey] ?? collect();
                $isToday = $currentDay->isSameDay($today);
                $isCurrentMonth = $currentDay->month == $date->month;
                $totalHours = $dayEntries->sum(function($entry) { return $entry->getDurationInHours(); });
                
                if ($isCurrentMonth && ($dayEntries->count() > 0 || $isToday)) {
                    $daysWithEntries[] = [
                        'date' => $currentDay->copy(),
                        'entries' => $dayEntries,
                        'totalHours' => $totalHours,
                        'isToday' => $isToday,
                    ];
                }
                $currentDay->addDay();
            @endphp
        @endwhile

        @if(count($daysWithEntries) > 0)
            @foreach($daysWithEntries as $dayData)
            <div class="calendar-day-card mb-3 rounded-4 shadow-sm border-0" 
                 style="background: white; overflow: hidden; {{ $dayData['isToday'] ? 'border: 2px solid #00AE9E !important;' : '' }}">
                <div class="card-header p-3 d-flex justify-content-between align-items-center" 
                     style="background: {{ $dayData['isToday'] ? 'linear-gradient(135deg, #E8F5E9 0%, #C8E6C9 100%)' : 'linear-gradient(135deg, #f8fafc 0%, #e2e8f0 100%)' }}; border-bottom: 2px solid #e2e8f0; gap: 0.75rem;">
                    <div class="d-flex align-items-center gap-3 flex-grow-1" style="min-width: 0;">
                        <div class="date-badge text-center flex-shrink-0" style="min-width: 50px;">
                            <div class="fw-bold" style="font-size: 1.5rem; line-height: 1;">{{ $dayData['date']->day }}</div>
                            <div class="small text-muted" style="font-size: 0.75rem; text-transform: uppercase;">{{ $dayData['date']->translatedFormat('D') }}</div>
                        </div>
                        <div class="flex-grow-1" style="min-width: 0;">
                            <div class="fw-bold text-dark" style="font-size: 0.95rem; color: #212529 !important; line-height: 1.4; word-wrap: break-word;">
                                {{ $dayData['date']->translatedFormat('l d F Y') }}
                            </div>
                            @if($dayData['totalHours'] > 0)
                            <div class="small mt-1">
                                <span class="badge bg-primary rounded-pill px-3 py-1">
                                    <i class="fas fa-clock me-1"></i>{{ number_format($dayData['totalHours'], 1) }}h
                                </span>
                            </div>
                            @else
                            <div class="small text-muted mt-1">Aucune activité</div>
                            @endif
                        </div>
                    </div>
                    <button class="btn btn-sm btn-primary rounded-pill flex-shrink-0" 
                            onclick="openCreateModal('{{ $dayData['date']->format('Y-m-d') }}')"
                            aria-label="Ajouter une activité"
                            style="min-width: 40px; height: 40px; display: flex; align-items: center; justify-content: center;">
                        <i class="fas fa-plus"></i>
                    </button>
                </div>
                
                @if($dayData['entries']->count() > 0)
                <div class="card-body p-3">
                    @foreach($dayData['entries'] as $entry)
                    <a href="{{ route('time-entries.edit', ['time_entry' => $entry, 'redirect_to' => route('time-entries.calendar')]) }}" class="activity-item mb-2 p-3 rounded-3 d-block text-decoration-none" 
                         style="background: {{ $entry->is_recurring ? '#F3E5F5' : '#E3F2FD' }}; border-left: 4px solid {{ $entry->is_recurring ? '#9C27B0' : '#2196F3' }}; cursor: pointer; color: inherit;"
                         data-entry-id="{{ $entry->id }}">
                        <div class="d-flex justify-content-between align-items-start mb-2">
                            <div class="fw-bold">
                                <i class="fas fa-clock me-2 text-primary"></i>
                                {{ $entry->heure_debut_formatted }} - {{ $entry->heure_fin_formatted }}
                            </div>
                            @if($entry->element)
                            <span class="badge rounded-pill px-2 py-1" style="background: #F3E5F5; color: #7B1FA2; font-size: 0.75rem;">
                                {{ $entry->element->code ?? '' }}
                            </span>
                            @endif
                        </div>
                        <div class="description">{{ $entry->description }}</div>
                        @if($entry->is_recurring)
                        <div class="mt-2">
                            <span class="badge bg-purple rounded-pill px-2 py-1" style="font-size: 0.7rem;">
                                <i class="fas fa-sync-alt me-1"></i>Récurrent
                            </span>
                        </div>
                        @endif
                    </a>
                    @endforeach
                </div>
                        @endif
                    </a>
                    @endforeach
        @else
        <div class="text-center py-5">
            <i class="fas fa-calendar-times fa-3x text-muted mb-3"></i>
            <p class="text-muted">Aucune activité ce mois-ci</p>
            <button class="btn btn-primary rounded-pill" onclick="openCreateModal('{{ $date->format('Y-m-d') }}')">
                <i class="fas fa-plus me-2"></i>Créer une activité
            </button>
        </div>
        @endif
    </div>
</div>

<style>
.calendar-day:hover {
    background-color: #f0f0f0 !important;
    transform: scale(1.02);
    transition: all 0.2s ease;
}
.calendar-day.today {
    border: 2px solid #00AE9E !important;
}
.calendar-day.other-month {
    opacity: 0.4;
}
</style>

<script>
// Fonction pour rediriger vers la page de création avec paramètres
window.openCreateModal = function(date, time = null) {
    // Construire l'URL avec les paramètres
    let url = '{{ route("time-entries.create") }}';
    const params = new URLSearchParams();
    
    // Ajouter redirect_to vers le calendrier
    params.append('redirect_to', '{{ route("time-entries.calendar") }}');
    
    if (date) {
        params.append('date', date);
    }
    
    if (time) {
        // Si time est au format "HH:00", l'utiliser comme heure_debut
        params.append('heure_debut', time);
        // Calculer heure_fin (ajouter 1h par défaut)
        const [hours, minutes] = time.split(':').map(Number);
        const endHour = hours + 1;
        params.append('heure_fin', String(endHour).padStart(2, '0') + ':' + String(minutes || 0).padStart(2, '0'));
    } else {
        // Valeurs par défaut si pas d'heure
        params.append('heure_debut', '09:00');
        params.append('heure_fin', '10:00');
    }
    
    if (params.toString()) {
        url += '?' + params.toString();
    }
    
    // Redirection immédiate
    window.location.href = url;
};

</script>
