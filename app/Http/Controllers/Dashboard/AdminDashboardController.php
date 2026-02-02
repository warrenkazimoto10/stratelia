<?php

namespace App\Http\Controllers\Dashboard;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use App\Models\Pilier;
use App\Models\ObjectifStrategique;
use App\Models\ObjectifSpecifique;
use App\Models\Reporting;
use App\Models\User;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Cache;
use Carbon\Carbon;

class AdminDashboardController extends Controller
{
    public function __construct()
    {
        $this->middleware('auth');
        $this->middleware(function ($request, $next) {
            if (!Auth::user()->isAdminGeneral()) {
                abort(403, 'Accès réservé aux administrateurs généraux');
            }
            return $next($request);
        });
    }

    public function index()
    {
        // Cache key pour le dashboard admin (TTL 5 minutes)
        $cacheKey = "dashboard_admin_global";
        
        // Récupérer les données depuis le cache
        $stats = Cache::remember($cacheKey, now()->addMinutes(5), function () {
            return $this->calculateGlobalStats();
        });

        return view('dashboard.admin.index', compact('stats'));
    }

    private function calculateGlobalStats()
    {
        // 1. Statistiques globales de base
        $totalPiliers = Pilier::count();
        $totalOS = ObjectifStrategique::count();
        $totalOSP = ObjectifSpecifique::count();

        // 2. Progression moyenne globale (basée uniquement sur les OSP)
        $avgProgress = ObjectifSpecifique::avg('taux_avancement') ?? 0;
        $avgProgress = round($avgProgress, 1);

        // Déterminer le statut de progression
        $progressStatus = 'low';
        if ($avgProgress >= 75) {
            $progressStatus = 'high';
        } elseif ($avgProgress >= 50) {
            $progressStatus = 'medium';
        } elseif ($avgProgress >= 25) {
            $progressStatus = 'low-medium';
        }

        // 3. Statistiques de complétion OSP
        $completedOSP = ObjectifSpecifique::where('taux_avancement', '>=', 100)->count();
        $inProgressOSP = ObjectifSpecifique::where('taux_avancement', '>', 0)
            ->where('taux_avancement', '<', 100)
            ->count();
        $notStartedOSP = ObjectifSpecifique::where(function($query) {
            $query->where('taux_avancement', '=', 0)
                  ->orWhereNull('taux_avancement');
        })->count();

        // 4. OSP en retard (échéance passée + progression < 100%)
        $overdueOSP = ObjectifSpecifique::whereNotNull('date_echeance')
            ->where('date_echeance', '<', now())
            ->where('taux_avancement', '<', 100)
            ->with(['owner', 'objectifStrategique.pilier'])
            ->orderBy('date_echeance', 'asc')
            ->get();

        // 5. OSP à risque (échéance dans les 7 prochains jours + progression < 50%)
        $atRiskOSP = ObjectifSpecifique::whereNotNull('date_echeance')
            ->where('date_echeance', '>=', now())
            ->where('date_echeance', '<=', now()->addDays(7))
            ->where('taux_avancement', '<', 50)
            ->with(['owner', 'objectifStrategique.pilier'])
            ->orderBy('date_echeance', 'asc')
            ->get();

        // 6. Statistiques de reporting
        $currentSemaine = Carbon::now()->startOfWeek();
        
        // Utilisateurs actifs (ayant au moins un OSP assigné)
        $activeUsers = User::whereHas('objectifsSpecifiques')->count();
        
        // Reportings soumis cette semaine
        $reportingsThisWeek = Reporting::where('semaine_start', $currentSemaine->format('Y-m-d'))
            ->where('statut', 'soumis')
            ->count();
        
        // Taux de complétion des reportings
        $reportingCompletionRate = $activeUsers > 0 ? round(($reportingsThisWeek / $activeUsers) * 100, 1) : 0;
        
        // Reportings en retard
        $lateReportings = Reporting::where('statut', 'brouillon')
            ->where('semaine_end', '<', Carbon::now())
            ->with('user')
            ->orderBy('semaine_end', 'asc')
            ->get();

        // Top 5 utilisateurs avec le plus de reportings soumis
        $topReportingUsers = User::withCount(['reportings' => function ($query) {
            $query->where('statut', 'soumis');
        }])
        ->orderBy('reportings_count', 'desc')
        ->take(5)
        ->get();

        // 7. Statistiques de validation
        $pendingValidationOSP = ObjectifSpecifique::where('statut_validation', 'en_attente')
            ->with(['owner', 'objectifStrategique.pilier'])
            ->get();

        // Répartition par pilier
        $validationByPilier = [];
        foreach ($pendingValidationOSP as $osp) {
            $pilierId = $osp->objectifStrategique?->pilier?->id ?? 0;
            $pilierName = $osp->objectifStrategique?->pilier?->libelle ?? 'Non assigné';
            
            if (!isset($validationByPilier[$pilierId])) {
                $validationByPilier[$pilierId] = [
                    'pilier_name' => $pilierName,
                    'count' => 0,
                    'osp' => []
                ];
            }
            $validationByPilier[$pilierId]['count']++;
            $validationByPilier[$pilierId]['osp'][] = $osp;
        }

        // 8. Statistiques par utilisateur
        $totalUsers = User::count();
        
        // Répartition par rôle
        $usersByRole = User::with('role')
            ->get()
            ->groupBy('role.nom')
            ->map(function ($users) {
                return $users->count();
            })
            ->toArray();

        // Top 5 utilisateurs les plus actifs (par nombre d'OSP assignés)
        $topActiveUsers = User::withCount('objectifsSpecifiques')
            ->orderBy('objectifs_specifiques_count', 'desc')
            ->take(5)
            ->get();

        return [
            // Statistiques globales
            'total_piliers' => $totalPiliers,
            'total_os' => $totalOS,
            'total_osp' => $totalOSP,
            'avg_progress' => $avgProgress,
            'progress_status' => $progressStatus,
            
            // Complétion OSP
            'completed_osp' => $completedOSP,
            'in_progress_osp' => $inProgressOSP,
            'not_started_osp' => $notStartedOSP,
            
            // Retards et risques
            'overdue_osp' => $overdueOSP,
            'at_risk_osp' => $atRiskOSP,
            
            // Reporting
            'active_users' => $activeUsers,
            'reportings_this_week' => $reportingsThisWeek,
            'reporting_completion_rate' => $reportingCompletionRate,
            'late_reportings' => $lateReportings,
            'top_reporting_users' => $topReportingUsers,
            
            // Validation
            'pending_validation_count' => $pendingValidationOSP->count(),
            'validation_by_pilier' => $validationByPilier,
            
            // Utilisateurs
            'total_users' => $totalUsers,
            'users_by_role' => $usersByRole,
            'top_active_users' => $topActiveUsers,
        ];
    }
}
