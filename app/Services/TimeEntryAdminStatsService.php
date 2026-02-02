<?php

namespace App\Services;

use App\Models\TimeEntry;
use App\Models\User;
use App\Services\TimeEntryService;
use Carbon\Carbon;
use Illuminate\Support\Facades\DB;

class TimeEntryAdminStatsService
{
    protected $timeEntryService;

    public function __construct(TimeEntryService $timeEntryService)
    {
        $this->timeEntryService = $timeEntryService;
    }

    /**
     * Obtenir les statistiques globales
     */
    public function getGlobalStats(?Carbon $startDate = null, ?Carbon $endDate = null): array
    {
        $query = TimeEntry::where('is_recurring', false);

        if ($startDate && $endDate) {
            $query->whereBetween('date', [$startDate->format('Y-m-d'), $endDate->format('Y-m-d')]);
        }

        $totalEntries = $query->count();
        $totalUsers = User::whereHas('timeEntries', function($q) use ($startDate, $endDate) {
            if ($startDate && $endDate) {
                $q->whereBetween('date', [$startDate->format('Y-m-d'), $endDate->format('Y-m-d')]);
            }
        })->count();

        // Calculer le total d'heures
        $entries = $query->get();
        $totalHours = $entries->sum(function($entry) {
            return $entry->getDurationInHours();
        });

        // Activités aujourd'hui
        $todayEntries = TimeEntry::where('is_recurring', false)
            ->where('date', Carbon::today())
            ->count();

        // Utilisateurs actifs aujourd'hui
        $activeUsersToday = User::whereHas('timeEntries', function($q) {
            $q->where('date', Carbon::today());
        })->count();

        return [
            'total_entries' => $totalEntries,
            'total_users' => $totalUsers,
            'total_hours' => round($totalHours, 2),
            'today_entries' => $todayEntries,
            'active_users_today' => $activeUsersToday,
            'avg_hours_per_user' => $totalUsers > 0 ? round($totalHours / $totalUsers, 2) : 0,
        ];
    }

    /**
     * Obtenir les statistiques par utilisateur
     */
    public function getUserStats(?Carbon $startDate = null, ?Carbon $endDate = null): array
    {
        $users = User::all();
        $stats = [];

        foreach ($users as $user) {
            $totals = $this->timeEntryService->calculateTotals($user, $startDate, $endDate);
            $missingDays = $this->timeEntryService->getMissingDays($user, $startDate ?? Carbon::today()->startOfMonth(), $endDate ?? Carbon::today()->endOfMonth());

            $stats[] = [
                'user' => $user,
                'total_hours' => $totals['total_hours'],
                'entries_count' => $totals['entries_count'],
                'missing_days' => count($missingDays),
                'missing_days_list' => $missingDays,
                'completion_rate' => $startDate && $endDate 
                    ? round((($startDate->diffInDays($endDate) + 1 - count($missingDays)) / ($startDate->diffInDays($endDate) + 1)) * 100, 1)
                    : 0,
            ];
        }

        // Trier par total d'heures décroissant
        usort($stats, function($a, $b) {
            return $b['total_hours'] <=> $a['total_hours'];
        });

        return $stats;
    }

    /**
     * Obtenir les statistiques de conformité
     */
    public function getComplianceStats(?Carbon $startDate = null, ?Carbon $endDate = null): array
    {
        $startDate = $startDate ?? Carbon::today()->startOfMonth();
        $endDate = $endDate ?? Carbon::today()->endOfMonth();

        $users = User::all();
        $compliance = [];

        foreach ($users as $user) {
            $missingDays = $this->timeEntryService->getMissingDays($user, $startDate, $endDate);
            $totalDays = $startDate->diffInDays($endDate) + 1;
            $filledDays = $totalDays - count($missingDays);

            $compliance[] = [
                'user' => $user,
                'total_days' => $totalDays,
                'filled_days' => $filledDays,
                'missing_days' => count($missingDays),
                'missing_days_list' => $missingDays,
                'completion_rate' => $totalDays > 0 ? round(($filledDays / $totalDays) * 100, 1) : 0,
            ];
        }

        // Trier par taux de complétion croissant (les moins conformes en premier)
        usort($compliance, function($a, $b) {
            return $a['completion_rate'] <=> $b['completion_rate'];
        });

        return $compliance;
    }

    /**
     * Obtenir la répartition des activités par type/élément
     */
    public function getActivityDistribution(?Carbon $startDate = null, ?Carbon $endDate = null): array
    {
        $query = TimeEntry::where('is_recurring', false);

        if ($startDate && $endDate) {
            $query->whereBetween('date', [$startDate->format('Y-m-d'), $endDate->format('Y-m-d')]);
        }

        $entries = $query->get();

        // Répartition par type d'élément
        $byElementType = [
            'pilier' => 0,
            'objectif_strategique' => 0,
            'objectif_specifique' => 0,
            'none' => 0,
        ];

        foreach ($entries as $entry) {
            if ($entry->element_type) {
                $byElementType[$entry->element_type]++;
            } else {
                $byElementType['none']++;
            }
        }

        // Répartition par durée (courtes < 2h, moyennes 2-4h, longues > 4h)
        $byDuration = [
            'short' => 0, // < 2h
            'medium' => 0, // 2-4h
            'long' => 0, // > 4h
        ];

        foreach ($entries as $entry) {
            $duration = $entry->getDurationInHours();
            if ($duration < 2) {
                $byDuration['short']++;
            } elseif ($duration <= 4) {
                $byDuration['medium']++;
            } else {
                $byDuration['long']++;
            }
        }

        return [
            'by_element_type' => $byElementType,
            'by_duration' => $byDuration,
            'total_entries' => $entries->count(),
        ];
    }

    /**
     * Obtenir les utilisateurs inactifs (pas d'activité depuis X jours)
     */
    public function getInactiveUsers(int $days = 7): array
    {
        $threshold = Carbon::today()->subDays($days);
        
        $users = User::all();
        $inactive = [];

        foreach ($users as $user) {
            $lastEntry = TimeEntry::where('user_id', $user->id)
                ->where('is_recurring', false)
                ->orderBy('date', 'desc')
                ->first();

            if (!$lastEntry || $lastEntry->date->lt($threshold)) {
                $inactive[] = [
                    'user' => $user,
                    'last_entry_date' => $lastEntry ? $lastEntry->date->format('Y-m-d') : null,
                    'days_inactive' => $lastEntry ? $lastEntry->date->diffInDays(Carbon::today()) : null,
                ];
            }
        }

        return $inactive;
    }
}
