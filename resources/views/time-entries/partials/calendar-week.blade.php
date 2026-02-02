@php
    $startOfWeek = $date->copy()->startOfWeek(Carbon\Carbon::MONDAY);
    $endOfWeek = $date->copy()->endOfWeek(Carbon\Carbon::SUNDAY);
    $today = Carbon\Carbon::today();
    $hours = range(8, 18); // De 8h à 18h
    $totalHours = count($hours);
    $hourHeight = 60; // Hauteur en pixels par heure
    $dayHeight = $totalHours * $hourHeight; // Hauteur totale d'une colonne jour
@endphp

<!-- Vue Desktop : Tableau hebdomadaire -->
<div class="calendar-week-view d-none d-md-block">
    <div class="table-responsive">
        <table class="table table-bordered mb-0" style="table-layout: fixed;">
            <thead>
                <tr>
                    <th style="width: 80px; background: #f8fafc;" class="text-center fw-bold">Heure</th>
                    @php $currentDay = $startOfWeek->copy(); @endphp
                    @while($currentDay->lte($endOfWeek))
                        @php $isToday = $currentDay->isSameDay($today); @endphp
                        <th class="text-center fw-bold {{ $isToday ? 'bg-primary text-white' : '' }}" style="background: {{ $isToday ? '#00AE9E' : '#f8fafc' }};">
                            <div>{{ $currentDay->translatedFormat('l') }}</div>
                            <div style="font-size: 0.85rem;">{{ $currentDay->format('d/m') }}</div>
                        </th>
                        @php $currentDay->addDay(); @endphp
                    @endwhile
                </tr>
            </thead>
            <tbody>
                @foreach($hours as $hour)
                <tr style="height: {{ $hourHeight }}px;">
                    <td class="text-center fw-bold" style="background: #f8fafc; vertical-align: middle;">
                        {{ str_pad($hour, 2, '0', STR_PAD_LEFT) }}:00
                    </td>
                    @php $currentDay = $startOfWeek->copy(); @endphp
                    @while($currentDay->lte($endOfWeek))
                        @php
                            $dayKey = $currentDay->format('Y-m-d');
                            $dayEntries = $entries[$dayKey] ?? collect();
                        @endphp
                        @if($hour == $hours[0])
                            {{-- Première ligne : créer le conteneur pour toutes les activités du jour --}}
                            <td data-date="{{ $currentDay->format('Y-m-d') }}" 
                                data-hour="{{ str_pad($hour, 2, '0', STR_PAD_LEFT) }}:00"
                                style="position: relative; padding: 0; height: {{ $dayHeight }}px; vertical-align: top;" 
                                rowspan="{{ $totalHours }}" 
                                onclick="if (!event.target.closest('.timeline-entry')) openCreateModal('{{ $currentDay->format('Y-m-d') }}', '{{ str_pad($hour, 2, '0', STR_PAD_LEFT) }}:00')"
                                ondrop="handleDropInCell(this, event)"
                                ondragover="event.preventDefault(); event.dataTransfer.dropEffect = 'move';"
                                role="gridcell"
                                aria-label="Créer une activité le {{ $currentDay->format('d/m/Y') }} à {{ str_pad($hour, 2, '0', STR_PAD_LEFT) }}:00"
                                tabindex="0">
                                {{-- Afficher toutes les activités du jour avec positionnement absolu --}}
                                @foreach($dayEntries as $entry)
                                @php
                                    if (!$entry->heure_debut || !$entry->heure_fin) continue;
                                    
                                    $heureDebut = is_string($entry->heure_debut) ? $entry->heure_debut : $entry->heure_debut->format('H:i:s');
                                    $heureFin = is_string($entry->heure_fin) ? $entry->heure_fin : $entry->heure_fin->format('H:i:s');
                                    
                                    $startHour = (int)substr($heureDebut, 0, 2);
                                    $startMin = (int)substr($heureDebut, 3, 2);
                                    $endHour = (int)substr($heureFin, 0, 2);
                                    $endMin = (int)substr($heureFin, 3, 2);
                                    
                                    // Calculer la position depuis le début de la journée (8h = 0)
                                    $startMinutes = ($startHour * 60 + $startMin) - (8 * 60); // Soustraction de 8h pour commencer à 0
                                    $endMinutes = ($endHour * 60 + $endMin) - (8 * 60);
                                    
                                    // Position en pixels (chaque minute = hourHeight/60 pixels)
                                    $topPixels = ($startMinutes / 60) * $hourHeight;
                                    $heightPixels = (($endMinutes - $startMinutes) / 60) * $hourHeight;
                                    
                                    // S'assurer que la hauteur minimale est de 20px
                                    $heightPixels = max($heightPixels, 20);
                                    
                                    // Ne pas dépasser les limites du conteneur
                                    if ($topPixels < 0) {
                                        $heightPixels += $topPixels;
                                        $topPixels = 0;
                                    }
                                    if ($topPixels + $heightPixels > $dayHeight) {
                                        $heightPixels = $dayHeight - $topPixels;
                                    }
                                @endphp
                                <div class="timeline-entry rounded"
                                     data-entry-id="{{ $entry->id }}"
                                     data-entry-date="{{ $entry->date->format('Y-m-d') }}"
                                     data-entry-heure-debut="{{ $entry->heure_debut_formatted }}"
                                     data-entry-heure-fin="{{ $entry->heure_fin_formatted }}"
                                     draggable="true" 
                                     style="position: absolute;
                                            top: {{ $topPixels }}px;
                                            left: 2px;
                                            right: 2px;
                                            height: {{ $heightPixels }}px;
                                            background: {{ $entry->is_recurring ? '#F3E5F5' : '#E3F2FD' }};
                                            border-left: 4px solid {{ $entry->is_recurring ? '#9C27B0' : '#2196F3' }};
                                            cursor: pointer;
                                            font-size: 0.7rem;
                                            overflow: hidden;
                                            z-index: 10;
                                            display: flex;
                                            flex-direction: column;
                                            justify-content: center;
                                            padding: 4px 6px;
                                            min-height: 20px;"
                                     onclick="event.stopPropagation(); window.location.href='{{ route('time-entries.edit', ['time_entry' => $entry, 'redirect_to' => route('time-entries.calendar')]) }}'"
                                     title="{{ $entry->description }} (Glisser pour déplacer, Ctrl+Glisser pour copier)"
                                     role="button"
                                     tabindex="0"
                                     aria-label="Activité : {{ $entry->description }} de {{ $entry->heure_debut_formatted }} à {{ $entry->heure_fin_formatted }}"
                                     onkeypress="if(event.key === 'Enter' || event.key === ' ') { event.preventDefault(); window.location.href='{{ route('time-entries.edit', ['time_entry' => $entry, 'redirect_to' => route('time-entries.calendar')]) }}'; }">
                                    <div class="fw-bold" style="line-height: 1.1; white-space: nowrap;">{{ $entry->heure_debut_formatted }} - {{ $entry->heure_fin_formatted }}</div>
                                    <div class="text-truncate" style="line-height: 1.1; font-size: 0.65rem;">{{ Str::limit($entry->description, 20) }}</div>
                                </div>
                                @endforeach
                            </td>
                        @endif
                        @php $currentDay->addDay(); @endphp
                    @endwhile
                </tr>
                @endforeach
            </tbody>
            <tfoot>
                <tr>
                    <td class="text-center fw-bold" style="background: #f8fafc;">Total</td>
                    @php $currentDay = $startOfWeek->copy(); @endphp
                    @while($currentDay->lte($endOfWeek))
                        @php
                            $dayEntries = $entries[$currentDay->format('Y-m-d')] ?? collect();
                            $totalHours = $dayEntries->sum(function($entry) { return $entry->getDurationInHours(); });
                        @endphp
                        <td class="text-center fw-bold" style="background: #f8fafc;">
                            @if($totalHours > 0)
                                @php
                                    $hours = floor($totalHours);
                                    $minutes = round(($totalHours - $hours) * 60);
                                @endphp
                                <span class="badge {{ $totalHours > 7 ? 'bg-success' : ($totalHours < 4 ? 'bg-warning' : 'bg-primary') }}">
                                    {{ $hours }}h{{ $minutes > 0 ? ' ' . $minutes . 'min' : '' }}
                                </span>
                            @else
                                <span class="text-muted">-</span>
                            @endif
                        </td>
                        @php $currentDay->addDay(); @endphp
                    @endwhile
                </tr>
            </tfoot>
        </table>
    </div>
</div>

<!-- Vue Mobile : Timeline verticale -->
<div class="calendar-week-timeline d-block d-md-none">
    @php $currentDay = $startOfWeek->copy(); @endphp
    @while($currentDay->lte($endOfWeek))
        @php
            $dayKey = $currentDay->format('Y-m-d');
            $dayEntries = $entries[$dayKey] ?? collect();
            $isToday = $currentDay->isSameDay($today);
            $totalHours = $dayEntries->sum(function($entry) { return $entry->getDurationInHours(); });
        @endphp
        
        <div class="day-timeline-card mb-4 rounded-4 shadow-sm border-0" 
             style="background: white; overflow: hidden; {{ $isToday ? 'border: 2px solid #00AE9E !important;' : '' }}">
            <!-- Header du jour -->
            <div class="day-header p-3 d-flex justify-content-between align-items-center"
                 style="background: {{ $isToday ? 'linear-gradient(135deg, #E8F5E9 0%, #C8E6C9 100%)' : 'linear-gradient(135deg, #f8fafc 0%, #e2e8f0 100%)' }}; border-bottom: 2px solid #e2e8f0;">
                <div>
                    <div class="fw-bold" style="font-size: 1.1rem;">
                        {{ $currentDay->translatedFormat('l d F') }}
                    </div>
                    @if($totalHours > 0)
                    <div class="small mt-1">
                        <span class="badge bg-primary rounded-pill px-3 py-1">
                            <i class="fas fa-clock me-1"></i>{{ number_format($totalHours, 1) }}h
                        </span>
                    </div>
                    @endif
                </div>
                <button class="btn btn-sm btn-primary rounded-pill" 
                        onclick="openCreateModal('{{ $currentDay->format('Y-m-d') }}')"
                        aria-label="Ajouter une activité">
                    <i class="fas fa-plus"></i>
                </button>
            </div>
            
            <!-- Timeline des activités -->
            <div class="day-timeline-body p-3">
                @if($dayEntries->count() > 0)
                    @php
                        // Trier les activités par heure de début
                        $sortedEntries = $dayEntries->sortBy(function($entry) {
                            return $entry->heure_debut ?? '00:00:00';
                        });
                    @endphp
                    
                    @foreach($sortedEntries as $entry)
                    @php
                        if (!$entry->heure_debut || !$entry->heure_fin) continue;
                        $heureDebut = is_string($entry->heure_debut) ? $entry->heure_debut : $entry->heure_debut->format('H:i:s');
                        $heureFin = is_string($entry->heure_fin) ? $entry->heure_fin : $entry->heure_fin->format('H:i:s');
                    @endphp
                    <a href="{{ route('time-entries.edit', ['time_entry' => $entry, 'redirect_to' => route('time-entries.calendar')]) }}" class="timeline-activity-item mb-3 p-3 rounded-3 position-relative d-block text-decoration-none"
                         style="background: {{ $entry->is_recurring ? '#F3E5F5' : '#E3F2FD' }}; border-left: 4px solid {{ $entry->is_recurring ? '#9C27B0' : '#2196F3' }}; cursor: pointer; min-height: 70px; color: inherit;"
                         data-entry-id="{{ $entry->id }}"
                         data-date="{{ $currentDay->format('Y-m-d') }}">
                        <div class="d-flex justify-content-between align-items-start mb-2">
                            <div class="fw-bold" style="font-size: 1rem;">
                                <i class="fas fa-clock me-2 text-primary"></i>
                                {{ $entry->heure_debut_formatted }} - {{ $entry->heure_fin_formatted }}
                            </div>
                            @if($entry->element)
                            <span class="badge rounded-pill px-2 py-1" style="background: #F3E5F5; color: #7B1FA2; font-size: 0.75rem;">
                                {{ $entry->element->code ?? '' }}
                            </span>
                            @endif
                        </div>
                        <div class="description" style="font-size: 0.9rem; line-height: 1.4;">
                            {{ $entry->description }}
                        </div>
                        @if($entry->is_recurring)
                        <div class="mt-2">
                            <span class="badge bg-purple rounded-pill px-2 py-1" style="font-size: 0.7rem; background: #9C27B0;">
                                <i class="fas fa-sync-alt me-1"></i>Récurrent
                            </span>
                        </div>
                        @endif
                        
                        <!-- Indicateur de temps -->
                        <div class="time-indicator position-absolute" style="left: 0; top: 0; bottom: 0; width: 4px; background: {{ $entry->is_recurring ? '#9C27B0' : '#2196F3' }};"></div>
                    </a>
                    @endforeach
                @else
                <div class="text-center py-4 text-muted">
                    <i class="fas fa-calendar-times fa-2x mb-2"></i>
                    <p class="mb-0">Aucune activité</p>
                    <button class="btn btn-sm btn-outline-primary rounded-pill mt-2" 
                            onclick="openCreateModal('{{ $currentDay->format('Y-m-d') }}')">
                        <i class="fas fa-plus me-1"></i>Ajouter
                    </button>
                </div>
                @endif
            </div>
        </div>
        
        @php $currentDay->addDay(); @endphp
    @endwhile
</div>

<style>
.timeline-entry:hover {
    transform: scale(1.02);
    box-shadow: 0 2px 8px rgba(0,0,0,0.15);
    transition: all 0.2s ease;
    z-index: 20 !important;
}
</style>

<script>
// Les fonctions openCreateModal et openEditModal sont définies dans calendar-month.blade.php
// Elles sont globales et utilisables ici aussi
</script>
