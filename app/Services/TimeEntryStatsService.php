<?php

namespace App\Services;

use App\Models\TimeEntry;
use App\Models\User;
use Carbon\Carbon;
use Illuminate\Support\Facades\DB;

class TimeEntryStatsService
{
    /**
     * Obtenir les statistiques quotidiennes
     */
    public function getDailyStats(User $user, Carbon $startDate, Carbon $endDate): array
    {
        $entries = TimeEntry::where('user_id', $user->id)
            ->where('is_recurring', false)
            ->whereBetween('date', [$startDate->format('Y-m-d'), $endDate->format('Y-m-d')])
            ->get();

        $stats = [];
        $current = $startDate->copy();

        while ($current->lte($endDate)) {
            $dayEntries = $entries->filter(function($entry) use ($current) {
                return $entry->date->isSameDay($current);
            });

            $totalHours = $dayEntries->sum(function($entry) {
                return $entry->getDurationInHours();
            });

            $stats[] = [
                'date' => $current->format('Y-m-d'),
                'date_formatted' => $current->format('d/m'),
                'total_hours' => round($totalHours, 2),
                'entries_count' => $dayEntries->count(),
            ];

            $current->addDay();
        }

        return $stats;
    }

    /**
     * Obtenir les statistiques hebdomadaires
     */
    public function getWeeklyStats(User $user, Carbon $startDate, Carbon $endDate): array
    {
        $entries = TimeEntry::where('user_id', $user->id)
            ->where('is_recurring', false)
            ->whereBetween('date', [$startDate->format('Y-m-d'), $endDate->format('Y-m-d')])
            ->get();

        $stats = [];
        $current = $startDate->copy()->startOfWeek(Carbon::MONDAY);

        while ($current->lte($endDate)) {
            $weekEnd = $current->copy()->endOfWeek(Carbon::SUNDAY);
            if ($weekEnd->gt($endDate)) {
                $weekEnd = $endDate->copy();
            }

            $weekEntries = $entries->filter(function($entry) use ($current, $weekEnd) {
                return $entry->date->gte($current) && $entry->date->lte($weekEnd);
            });

            $totalHours = $weekEntries->sum(function($entry) {
                return $entry->getDurationInHours();
            });

            $stats[] = [
                'week_start' => $current->format('Y-m-d'),
                'week_end' => $weekEnd->format('Y-m-d'),
                'week_label' => $current->format('d/m') . ' - ' . $weekEnd->format('d/m'),
                'total_hours' => round($totalHours, 2),
                'entries_count' => $weekEntries->count(),
            ];

            $current->addWeek()->startOfWeek(Carbon::MONDAY);
        }

        return $stats;
    }

    /**
     * Obtenir les statistiques mensuelles
     */
    public function getMonthlyStats(User $user, Carbon $startDate, Carbon $endDate): array
    {
        $entries = TimeEntry::where('user_id', $user->id)
            ->where('is_recurring', false)
            ->whereBetween('date', [$startDate->format('Y-m-d'), $endDate->format('Y-m-d')])
            ->get();

        $stats = [];
        $current = $startDate->copy()->startOfMonth();

        while ($current->lte($endDate)) {
            $monthEnd = $current->copy()->endOfMonth();
            if ($monthEnd->gt($endDate)) {
                $monthEnd = $endDate->copy();
            }

            $monthEntries = $entries->filter(function($entry) use ($current, $monthEnd) {
                return $entry->date->gte($current) && $entry->date->lte($monthEnd);
            });

            $totalHours = $monthEntries->sum(function($entry) {
                return $entry->getDurationInHours();
            });

            $stats[] = [
                'month' => $current->format('Y-m'),
                'month_label' => $current->translatedFormat('F Y'),
                'total_hours' => round($totalHours, 2),
                'entries_count' => $monthEntries->count(),
            ];

            $current->addMonth()->startOfMonth();
        }

        return $stats;
    }

    /**
     * Obtenir la répartition par élément / type d'activité
     */
    public function getElementStats(User $user, Carbon $startDate, Carbon $endDate): array
    {
        $entries = TimeEntry::where('user_id', $user->id)
            ->where('is_recurring', false)
            ->whereBetween('date', [$startDate->format('Y-m-d'), $endDate->format('Y-m-d')])
            ->with('element')
            ->get();

        $stats = [];
        $grouped = $entries->groupBy(function($entry) {
            // Regrouper :
            // - par élément stratégique si présent
            // - sinon par type d'activité (administrative / support_filiale)
            // - sinon dans une catégorie "Autres"
            if ($entry->element_type && $entry->element_id) {
                return 'element:' . $entry->element_type . '_' . $entry->element_id;
            }
            if ($entry->activity_kind) {
                return 'activity:' . $entry->activity_kind;
            }
            return 'autres';
        });

        foreach ($grouped as $key => $group) {
            $entry = $group->first();
            $totalHours = $group->sum(function($entry) {
                return $entry->getDurationInHours();
            });

            // Déterminer le libellé à afficher
            $elementName = 'Autres';
            $elementType = $entry->element_type;
            $elementId = $entry->element_id;

            if ($entry->element_type && $entry->element_id && $entry->element) {
                $code = $entry->element->code ?? '';
                $libelle = $entry->element->libelle ?? '';
                $elementName = trim($code . ' - ' . $libelle, ' -');
            } elseif ($entry->activity_kind === 'administrative') {
                $elementName = 'Activité administrative';
            } elseif ($entry->activity_kind === 'support_filiale') {
                $elementName = 'Support à une autre filiale';
            }

            $stats[] = [
                'element_type' => $elementType,
                'element_id' => $elementId,
                'activity_kind' => $entry->activity_kind,
                'element_name' => $elementName,
                'total_hours' => round($totalHours, 2),
                'entries_count' => $group->count(),
            ];
        }

        // Trier par total d'heures décroissant
        usort($stats, function($a, $b) {
            return $b['total_hours'] <=> $a['total_hours'];
        });

        return $stats;
    }

    /**
     * Obtenir les tendances (augmentation/diminution)
     */
    public function getTrends(User $user, string $period = 'month'): array
    {
        $endDate = Carbon::today();
        
        if ($period === 'week') {
            $startDate = $endDate->copy()->subWeeks(11)->startOfWeek(Carbon::MONDAY);
            $stats = $this->getWeeklyStats($user, $startDate, $endDate);
        } elseif ($period === 'month') {
            $startDate = $endDate->copy()->subMonths(11)->startOfMonth();
            $stats = $this->getMonthlyStats($user, $startDate, $endDate);
        } else {
            $startDate = $endDate->copy()->subDays(29);
            $stats = $this->getDailyStats($user, $startDate, $endDate);
        }

        // Calculer les tendances
        $trends = [];
        for ($i = 1; $i < count($stats); $i++) {
            $current = $stats[$i]['total_hours'];
            $previous = $stats[$i - 1]['total_hours'];
            
            $change = $current - $previous;
            $changePercent = $previous > 0 ? ($change / $previous) * 100 : 0;

            $trends[] = [
                'period' => $stats[$i]['date'] ?? $stats[$i]['week_start'] ?? $stats[$i]['month'] ?? '',
                'period_label' => $stats[$i]['date_formatted'] ?? $stats[$i]['week_label'] ?? $stats[$i]['month_label'] ?? '',
                'total_hours' => $current,
                'change' => round($change, 2),
                'change_percent' => round($changePercent, 1),
                'trend' => $change > 0 ? 'up' : ($change < 0 ? 'down' : 'stable'),
            ];
        }

        return $trends;
    }

    /**
     * Obtenir un résumé des statistiques
     */
    public function getSummary(User $user, Carbon $startDate, Carbon $endDate): array
    {
        $entries = TimeEntry::where('user_id', $user->id)
            ->where('is_recurring', false)
            ->whereBetween('date', [$startDate->format('Y-m-d'), $endDate->format('Y-m-d')])
            ->get();

        $totalHours = $entries->sum(function($entry) {
            return $entry->getDurationInHours();
        });

        $avgHoursPerDay = 0;
        $daysWithEntries = $entries->groupBy('date')->count();
        $totalDays = $startDate->diffInDays($endDate) + 1;
        
        if ($daysWithEntries > 0) {
            $avgHoursPerDay = $totalHours / $daysWithEntries;
        }

        $avgHoursPerEntry = $entries->count() > 0 ? $totalHours / $entries->count() : 0;

        return [
            'total_hours' => round($totalHours, 2),
            'total_entries' => $entries->count(),
            'days_with_entries' => $daysWithEntries,
            'total_days' => $totalDays,
            'avg_hours_per_day' => round($avgHoursPerDay, 2),
            'avg_hours_per_entry' => round($avgHoursPerEntry, 2),
            'completion_rate' => $totalDays > 0 ? round(($daysWithEntries / $totalDays) * 100, 1) : 0,
        ];
    }
}
