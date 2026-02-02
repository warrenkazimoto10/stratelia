<?php

namespace App\Services;

use App\Models\TimeEntry;
use App\Models\RecurringTimeEntry;
use App\Models\User;
use Carbon\Carbon;
use Illuminate\Support\Facades\Log;

class TimeEntryService
{
    /**
     * Créer une entrée de temps avec validation
     */
    public function createTimeEntry(array $data, User $user): TimeEntry
    {
        // Normaliser les heures au format H:i:s pour la base de données
        if (isset($data['heure_debut']) && strlen($data['heure_debut']) == 5) {
            $data['heure_debut'] = $data['heure_debut'] . ':00';
        }
        if (isset($data['heure_fin']) && strlen($data['heure_fin']) == 5) {
            $data['heure_fin'] = $data['heure_fin'] . ':00';
        }

        // Calculer la durée si plage horaire fournie
        if (isset($data['heure_debut']) && isset($data['heure_fin']) && !isset($data['duree_heures'])) {
            $start = Carbon::parse($data['date'] . ' ' . $data['heure_debut']);
            $end = Carbon::parse($data['date'] . ' ' . $data['heure_fin']);
            $data['duree_heures'] = $start->diffInHours($end, true);
        }

        // Si durée fournie mais pas d'heure de fin
        if (isset($data['duree_heures']) && !isset($data['heure_fin']) && isset($data['heure_debut'])) {
            $start = Carbon::parse($data['date'] . ' ' . $data['heure_debut']);
            $end = $start->copy()->addHours($data['duree_heures']);
            $data['heure_fin'] = $end->format('H:i:s');
        }

        $timeEntry = TimeEntry::create([
            'user_id' => $user->id,
            'date' => $data['date'],
            'heure_debut' => $data['heure_debut'] ?? null,
            'heure_fin' => $data['heure_fin'] ?? null,
            'duree_heures' => $data['duree_heures'] ?? null,
            'description' => $data['description'],
            'element_type' => $data['element_type'] ?? null,
            'element_id' => $data['element_id'] ?? null,
            'activity_kind' => $data['activity_kind'] ?? null,
            'is_recurring' => $data['is_recurring'] ?? false,
            'recurring_pattern' => $data['recurring_pattern'] ?? null,
            'recurring_end_date' => $data['recurring_end_date'] ?? null,
        ]);

        return $timeEntry;
    }

    /**
     * Vérifier les chevauchements d'heures
     */
    public function checkTimeOverlap(TimeEntry $timeEntry, ?User $user = null): array
    {
        $user = $user ?? $timeEntry->user;
        $overlapping = $timeEntry->getOverlappingEntries($user->id);

        return [
            'has_overlap' => $overlapping->count() > 0,
            'overlapping_entries' => $overlapping,
            'count' => $overlapping->count(),
        ];
    }

    /**
     * Calculer les totaux d'heures
     */
    public function calculateTotals(User $user, ?Carbon $startDate = null, ?Carbon $endDate = null): array
    {
        $query = TimeEntry::where('user_id', $user->id)
            ->where('is_recurring', false); // Exclure les templates récurrents

        if ($startDate && $endDate) {
            $query->whereBetween('date', [$startDate->format('Y-m-d'), $endDate->format('Y-m-d')]);
        }

        $entries = $query->get();
        
        $totalHours = 0;
        foreach ($entries as $entry) {
            $totalHours += $entry->getDurationInHours();
        }

        return [
            'total_hours' => round($totalHours, 2),
            'total_minutes' => round($totalHours * 60, 0),
            'entries_count' => $entries->count(),
        ];
    }

    /**
     * Calculer les totaux pour une date spécifique
     */
    public function calculateTotalsForDate(User $user, Carbon $date): array
    {
        return $this->calculateTotals($user, $date, $date);
    }

    /**
     * Calculer les totaux pour une semaine
     */
    public function calculateTotalsForWeek(User $user, Carbon $date): array
    {
        $startOfWeek = $date->copy()->startOfWeek(Carbon::MONDAY);
        $endOfWeek = $date->copy()->endOfWeek(Carbon::SUNDAY);
        
        return $this->calculateTotals($user, $startOfWeek, $endOfWeek);
    }

    /**
     * Calculer les totaux pour un mois
     */
    public function calculateTotalsForMonth(User $user, Carbon $date): array
    {
        $startOfMonth = $date->copy()->startOfMonth();
        $endOfMonth = $date->copy()->endOfMonth();
        
        return $this->calculateTotals($user, $startOfMonth, $endOfMonth);
    }

    /**
     * Générer les entrées récurrentes
     */
    public function generateRecurringEntries(): int
    {
        $count = 0;
        $today = Carbon::today();

        // Récupérer tous les templates récurrents actifs
        $recurringTemplates = TimeEntry::where('is_recurring', true)
            ->where(function ($query) use ($today) {
                $query->whereNull('recurring_end_date')
                    ->orWhere('recurring_end_date', '>=', $today);
            })
            ->get();

        foreach ($recurringTemplates as $template) {
            $pattern = $template->recurring_pattern ?? [];
            $frequency = $pattern['frequency'] ?? 'daily';
            $days = $pattern['days'] ?? [];

            // Générer les entrées selon le pattern
            if ($frequency === 'daily') {
                $generated = $this->generateDailyRecurring($template, $today);
                $count += $generated;
            } elseif ($frequency === 'weekly') {
                $generated = $this->generateWeeklyRecurring($template, $today, $days);
                $count += $generated;
            } elseif ($frequency === 'monthly') {
                $generated = $this->generateMonthlyRecurring($template, $today);
                $count += $generated;
            }
        }

        return $count;
    }

    /**
     * Générer entrées récurrentes quotidiennes
     */
    private function generateDailyRecurring(TimeEntry $template, Carbon $today): int
    {
        // Vérifier si une entrée existe déjà pour aujourd'hui
        $exists = TimeEntry::where('user_id', $template->user_id)
            ->where('date', $today)
            ->where('is_recurring', false)
            ->where(function ($query) use ($template) {
                $query->where('heure_debut', $template->heure_debut)
                    ->where('description', $template->description);
            })
            ->exists();

        if ($exists) {
            return 0;
        }

        // Vérifier la date de fin
        if ($template->recurring_end_date && $today->gt($template->recurring_end_date)) {
            return 0;
        }

        // Créer l'entrée pour aujourd'hui
        TimeEntry::create([
            'user_id' => $template->user_id,
            'date' => $today,
            'heure_debut' => $template->heure_debut,
            'heure_fin' => $template->heure_fin,
            'duree_heures' => $template->duree_heures,
            'description' => $template->description,
            'element_type' => $template->element_type,
            'element_id' => $template->element_id,
            'activity_kind' => $template->activity_kind,
            'is_recurring' => false,
        ]);

        return 1;
    }

    /**
     * Générer entrées récurrentes hebdomadaires
     */
    private function generateWeeklyRecurring(TimeEntry $template, Carbon $today, array $days): int
    {
        $dayOfWeek = $today->dayOfWeek; // 0 = Dimanche, 1 = Lundi, etc.
        $dayMap = ['sunday' => 0, 'monday' => 1, 'tuesday' => 2, 'wednesday' => 3, 'thursday' => 4, 'friday' => 5, 'saturday' => 6];
        
        // Convertir les jours en numéros
        $dayNumbers = [];
        foreach ($days as $day) {
            if (isset($dayMap[strtolower($day)])) {
                $dayNumbers[] = $dayMap[strtolower($day)];
            }
        }

        // Vérifier si aujourd'hui est un jour sélectionné
        if (!in_array($dayOfWeek, $dayNumbers)) {
            return 0;
        }

        // Vérifier si une entrée existe déjà
        $exists = TimeEntry::where('user_id', $template->user_id)
            ->where('date', $today)
            ->where('is_recurring', false)
            ->where(function ($query) use ($template) {
                $query->where('heure_debut', $template->heure_debut)
                    ->where('description', $template->description);
            })
            ->exists();

        if ($exists) {
            return 0;
        }

        // Vérifier la date de fin
        if ($template->recurring_end_date && $today->gt($template->recurring_end_date)) {
            return 0;
        }

        // Créer l'entrée
        TimeEntry::create([
            'user_id' => $template->user_id,
            'date' => $today,
            'heure_debut' => $template->heure_debut,
            'heure_fin' => $template->heure_fin,
            'duree_heures' => $template->duree_heures,
            'description' => $template->description,
            'element_type' => $template->element_type,
            'element_id' => $template->element_id,
            'activity_kind' => $template->activity_kind,
            'is_recurring' => false,
        ]);

        return 1;
    }

    /**
     * Générer entrées récurrentes mensuelles
     */
    private function generateMonthlyRecurring(TimeEntry $template, Carbon $today): int
    {
        // Pour mensuel, on génère le même jour du mois
        $templateDate = Carbon::parse($template->date);
        
        // Vérifier si c'est le même jour du mois
        if ($today->day !== $templateDate->day) {
            return 0;
        }

        // Vérifier si une entrée existe déjà
        $exists = TimeEntry::where('user_id', $template->user_id)
            ->where('date', $today)
            ->where('is_recurring', false)
            ->where(function ($query) use ($template) {
                $query->where('heure_debut', $template->heure_debut)
                    ->where('description', $template->description);
            })
            ->exists();

        if ($exists) {
            return 0;
        }

        // Vérifier la date de fin
        if ($template->recurring_end_date && $today->gt($template->recurring_end_date)) {
            return 0;
        }

        // Créer l'entrée
        TimeEntry::create([
            'user_id' => $template->user_id,
            'date' => $today,
            'heure_debut' => $template->heure_debut,
            'heure_fin' => $template->heure_fin,
            'duree_heures' => $template->duree_heures,
            'description' => $template->description,
            'element_type' => $template->element_type,
            'element_id' => $template->element_id,
            'activity_kind' => $template->activity_kind,
            'is_recurring' => false,
        ]);

        return 1;
    }

    /**
     * Vérifier si une entrée peut être modifiée
     */
    public function canEditEntry(TimeEntry $entry): bool
    {
        return $entry->canEdit();
    }

    /**
     * Vérifier si une entrée peut être supprimée
     */
    public function canDeleteEntry(TimeEntry $entry): bool
    {
        return $entry->canDelete();
    }

    /**
     * Obtenir les jours non remplis pour un utilisateur
     */
    public function getMissingDays(User $user, Carbon $startDate, Carbon $endDate): array
    {
        $missingDays = [];
        $current = $startDate->copy();

        while ($current->lte($endDate)) {
            // Ignorer les weekends si nécessaire (peut être configuré)
            $hasEntry = TimeEntry::where('user_id', $user->id)
                ->where('date', $current->format('Y-m-d'))
                ->where('is_recurring', false)
                ->exists();

            if (!$hasEntry) {
                $missingDays[] = $current->format('Y-m-d');
            }

            $current->addDay();
        }

        return $missingDays;
    }
}
