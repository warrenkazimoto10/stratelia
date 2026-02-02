<?php

namespace App\Http\Controllers\Dashboard;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use App\Models\Pilier;
use App\Models\ObjectifStrategique;
use App\Models\ObjectifSpecifique;
use App\Models\Comment;
use App\Models\Reporting;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Cache;
use Carbon\Carbon;

class PersonalDashboardController extends Controller
{
    public function index()
    {
        $user = Auth::user();
        
        // Cache key unique par utilisateur
        $cacheKey = "dashboard_stats_user_{$user->id}";
        
        // Récupérer les données depuis le cache (5 minutes TTL)
        $cachedData = Cache::remember($cacheKey, now()->addMinutes(5), function () use ($user) {
            // 1. Fetch User Responsibilities (Ownership)
            $piliers = Pilier::where('owner_id', $user->id)->get();
            $objectifsStrategiques = ObjectifStrategique::where('owner_id', $user->id)->with('pilier')->get();
            $objectifsSpecifiques = ObjectifSpecifique::where('owner_id', $user->id)->with('objectifStrategique.pilier')->get();

            // 2. Calculate Statistics
            $stats = $this->calculateStats($user, $piliers, $objectifsStrategiques, $objectifsSpecifiques);
            
            return [
                'piliers' => $piliers,
                'objectifsStrategiques' => $objectifsStrategiques,
                'objectifsSpecifiques' => $objectifsSpecifiques,
                'stats' => $stats,
            ];
        });
        
        $piliers = $cachedData['piliers'];
        $objectifsStrategiques = $cachedData['objectifsStrategiques'];
        $objectifsSpecifiques = $cachedData['objectifsSpecifiques'];
        $stats = $cachedData['stats'];

        // 3. Get Upcoming Deadlines (Strictly OSP)
        $upcomingDeadlines = ObjectifSpecifique::where('owner_id', $user->id)
            ->whereNotNull('date_echeance')
            ->where('date_echeance', '>=', now())
            ->where('taux_avancement', '<', 100)
            ->orderBy('date_echeance', 'asc')
            ->take(5)
            ->get();

        // 4. Get Overdue Items (Strictly OSP)
        $overdueItems = ObjectifSpecifique::where('owner_id', $user->id)
            ->whereNotNull('date_echeance')
            ->where('date_echeance', '<', now())
            ->where('taux_avancement', '<', 100)
            ->get();

        // 5. Recent Comments related to user's OSPs
        $recentComments = Comment::whereIn('commentable_id', $objectifsSpecifiques->pluck('id'))
            ->where('commentable_type', ObjectifSpecifique::class)
            ->with(['user', 'commentable'])
            ->latest()
            ->take(5)
            ->get();

        // 6. Reportings de l'utilisateur
        // Filtrer les reportings avec des types valides dans le morph map
        $morphMap = \Illuminate\Database\Eloquent\Relations\Relation::morphMap();
        $validTypes = array_keys($morphMap);
        
        $recentReportings = Reporting::where('user_id', $user->id)
            ->where(function($query) use ($validTypes) {
                $query->whereNull('element_type')
                      ->orWhereIn('element_type', $validTypes);
            })
            ->with(['attachments'])
            ->latest()
            ->take(5)
            ->get();
        
        // Charger les éléments manuellement pour éviter les erreurs de morph map
        foreach ($recentReportings as $reporting) {
            if ($reporting->element_type && $reporting->element_id && isset($morphMap[$reporting->element_type])) {
                try {
                    // Charger l'élément directement via le modèle
                    $elementClass = $morphMap[$reporting->element_type];
                    $element = $elementClass::find($reporting->element_id);
                    $reporting->setRelation('element', $element);
                } catch (\Exception $e) {
                    // Ignorer les erreurs
                    $reporting->setRelation('element', null);
                }
            } else {
                $reporting->setRelation('element', null);
            }
        }

        // 7. Statistiques de reporting
        $currentSemaine = Carbon::now()->startOfWeek();
        $reportingsThisWeek = Reporting::where('user_id', $user->id)
            ->where('semaine_start', $currentSemaine->format('Y-m-d'))
            ->where('statut', 'soumis')
            ->count();
        
        $totalReportings = Reporting::where('user_id', $user->id)
            ->where('statut', 'soumis')
            ->count();
        
        $lateReportings = Reporting::where('user_id', $user->id)
            ->where('statut', 'brouillon')
            ->where('semaine_end', '<', Carbon::now())
            ->count();
        
        $reportingStats = [
            'total' => $totalReportings,
            'this_week' => $reportingsThisWeek,
            'late' => $lateReportings,
        ];

        return view('dashboard.personal.index', compact(
            'user',
            'piliers',
            'objectifsStrategiques',
            'objectifsSpecifiques',
            'stats',
            'upcomingDeadlines',
            'overdueItems',
            'recentComments',
            'recentReportings',
            'reportingStats'
        ));
    }

    private function calculateStats($user, $piliers, $os, $osp)
    {
        // Calcul amélioré : utiliser uniquement les OSP comme base (évite la double comptabilisation)
        // Les OSP sont les éléments de base, les OS et Piliers sont des agrégations
        $ospCount = $osp->count();
        $ospTotalProgress = $osp->sum('taux_avancement');
        $avgProgress = $ospCount > 0 ? round($ospTotalProgress / $ospCount, 1) : 0;
        
        // Si pas d'OSP, calculer sur les OS
        if ($ospCount === 0 && $os->count() > 0) {
            $osTotalProgress = $os->sum('taux_avancement');
            $avgProgress = round($osTotalProgress / $os->count(), 1);
        }
        
        // Si pas d'OS non plus, calculer sur les Piliers
        if ($ospCount === 0 && $os->count() === 0 && $piliers->count() > 0) {
            $piliersTotalProgress = $piliers->sum('taux_avancement');
            $avgProgress = round($piliersTotalProgress / $piliers->count(), 1);
        }
        
        // Statistiques de complétion basées sur les OSP uniquement
        $completedOSP = $osp->where('taux_avancement', '>=', 100)->count();
        $inProgressOSP = $osp->filter(function($item) {
            $progress = $item->taux_avancement ?? 0;
            return $progress > 0 && $progress < 100;
        })->count();
        $notStartedOSP = $osp->filter(function($item) {
            $progress = $item->taux_avancement ?? 0;
            return $progress == 0;
        })->count();
        
        // Taux de complétion basé sur les OSP
        $completionRate = $ospCount > 0 ? round(($completedOSP / $ospCount) * 100, 1) : 0;
        
        // Déterminer le statut de progression (pour le design)
        $progressStatus = 'low';
        if ($avgProgress >= 75) {
            $progressStatus = 'high';
        } elseif ($avgProgress >= 50) {
            $progressStatus = 'medium';
        } elseif ($avgProgress >= 25) {
            $progressStatus = 'low-medium';
        }

        return [
            'total_count' => $piliers->count() + $os->count() + $ospCount,
            'avg_progress' => $avgProgress,
            'progress_status' => $progressStatus,
            'completed_count' => $completedOSP,
            'in_progress_count' => $inProgressOSP,
            'not_started_count' => $notStartedOSP,
            'completion_rate' => $completionRate,
            'piliers_count' => $piliers->count(),
            'os_count' => $os->count(),
            'osp_count' => $ospCount,
        ];
    }
}
