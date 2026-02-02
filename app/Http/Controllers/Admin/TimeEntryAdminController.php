<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use App\Models\TimeEntry;
use App\Models\User;
use App\Services\TimeEntryService;
use App\Services\TimeEntryAdminStatsService;
use App\Services\TimeEntryBatchExportService;
use Illuminate\Support\Facades\Auth;
use Carbon\Carbon;

class TimeEntryAdminController extends Controller
{
    protected $timeEntryService;
    protected $adminStatsService;

    public function __construct(TimeEntryService $timeEntryService, TimeEntryAdminStatsService $adminStatsService)
    {
        $this->middleware('auth');
        $this->middleware(function ($request, $next) {
            if (!Auth::user()->isAdminGeneral()) {
                abort(403, 'Accès réservé aux administrateurs généraux');
            }
            return $next($request);
        });
        $this->timeEntryService = $timeEntryService;
        $this->adminStatsService = $adminStatsService;
    }

    /**
     * Afficher toutes les feuilles de temps
     */
    public function index(Request $request)
    {
        $query = TimeEntry::with(['user', 'element'])
            ->where('is_recurring', false)
            ->orderBy('date', 'desc')
            ->orderBy('heure_debut', 'asc');

        // Filtre par utilisateur
        if ($request->filled('user_id')) {
            $query->where('user_id', $request->user_id);
        }

        // Filtre par période
        if ($request->filled('date_start') && $request->filled('date_end')) {
            $query->whereBetween('date', [$request->date_start, $request->date_end]);
        }

        $entries = $query->paginate(50);
        $users = User::orderBy('name')->get();

        // Statistiques globales
        $stats = [
            'total_entries' => TimeEntry::where('is_recurring', false)->count(),
            'total_users' => User::whereHas('timeEntries')->count(),
            'today_entries' => TimeEntry::where('is_recurring', false)
                ->where('date', Carbon::today())
                ->count(),
        ];

        return view('admin.time-entries.index', compact('entries', 'users', 'stats'));
    }

    /**
     * Afficher la feuille de temps d'un utilisateur spécifique
     */
    public function byUser(User $user, Request $request)
    {
        $query = TimeEntry::where('user_id', $user->id)
            ->where('is_recurring', false)
            ->with('element')
            ->orderBy('date', 'desc')
            ->orderBy('heure_debut', 'asc');

        // Filtre par période
        if ($request->filled('date_start') && $request->filled('date_end')) {
            $query->whereBetween('date', [$request->date_start, $request->date_end]);
        }

        $entries = $query->paginate(30);

        // Calculer les totaux
        $totalsToday = $this->timeEntryService->calculateTotalsForDate($user, Carbon::today());
        $totalsWeek = $this->timeEntryService->calculateTotalsForWeek($user, Carbon::today());
        $totalsMonth = $this->timeEntryService->calculateTotalsForMonth($user, Carbon::today());

        return view('admin.time-entries.user', compact('user', 'entries', 'totalsToday', 'totalsWeek', 'totalsMonth'));
    }

    /**
     * Statistiques globales
     */
    public function stats(Request $request)
    {
        $startDate = $request->filled('start') ? Carbon::parse($request->start) : Carbon::today()->startOfMonth();
        $endDate = $request->filled('end') ? Carbon::parse($request->end) : Carbon::today()->endOfMonth();

        $users = User::all();
        $stats = [];

        foreach ($users as $user) {
            $totals = $this->timeEntryService->calculateTotals($user, $startDate, $endDate);
            $missingDays = $this->timeEntryService->getMissingDays($user, $startDate, $endDate);

            $stats[] = [
                'user' => $user,
                'total_hours' => $totals['total_hours'],
                'entries_count' => $totals['entries_count'],
                'missing_days' => count($missingDays),
                'missing_days_list' => $missingDays,
            ];
        }

        // Trier par total d'heures décroissant
        usort($stats, function ($a, $b) {
            return $b['total_hours'] <=> $a['total_hours'];
        });

        return view('admin.time-entries.stats', compact('stats', 'startDate', 'endDate'));
    }

    /**
     * Dashboard admin avec métriques en temps réel
     */
    public function dashboard(Request $request)
    {
        $startDate = $request->filled('start') ? Carbon::parse($request->start) : Carbon::today()->startOfMonth();
        $endDate = $request->filled('end') ? Carbon::parse($request->end) : Carbon::today()->endOfMonth();

        // Statistiques globales
        $globalStats = $this->adminStatsService->getGlobalStats($startDate, $endDate);
        
        // Statistiques par utilisateur
        $userStats = $this->adminStatsService->getUserStats($startDate, $endDate);
        
        // Statistiques de conformité
        $complianceStats = $this->adminStatsService->getComplianceStats($startDate, $endDate);
        
        // Répartition des activités
        $activityDistribution = $this->adminStatsService->getActivityDistribution($startDate, $endDate);
        
        // Utilisateurs inactifs
        $inactiveUsers = $this->adminStatsService->getInactiveUsers(7);

        return view('admin.time-entries.dashboard', compact(
            'globalStats',
            'userStats',
            'complianceStats',
            'activityDistribution',
            'inactiveUsers',
            'startDate',
            'endDate'
        ));
    }

    /**
     * Interface pour l'export en masse
     */
    public function batchExport(Request $request)
    {
        $users = User::orderBy('name')->get();
        $startDate = $request->filled('start') ? Carbon::parse($request->start) : Carbon::today()->startOfMonth();
        $endDate = $request->filled('end') ? Carbon::parse($request->end) : Carbon::today()->endOfMonth();

        return view('admin.time-entries.batch-export', compact('users', 'startDate', 'endDate'));
    }

    /**
     * Traiter l'export en masse
     */
    public function processBatchExport(Request $request)
    {
        $validated = $request->validate([
            'user_ids' => 'required|array|min:1',
            'user_ids.*' => 'exists:users,id',
            'start' => 'required|date',
            'end' => 'required|date|after_or_equal:start',
            'format' => 'required|in:zip,excel_consolidated',
        ], [
            'user_ids.required' => 'Vous devez sélectionner au moins un utilisateur.',
            'user_ids.array' => 'Les utilisateurs doivent être une liste.',
            'user_ids.min' => 'Vous devez sélectionner au moins un utilisateur.',
            'start.required' => 'La date de début est obligatoire.',
            'start.date' => 'La date de début doit être une date valide.',
            'end.required' => 'La date de fin est obligatoire.',
            'end.date' => 'La date de fin doit être une date valide.',
            'end.after_or_equal' => 'La date de fin doit être postérieure ou égale à la date de début.',
            'format.required' => 'Le format d\'export est obligatoire.',
            'format.in' => 'Le format sélectionné n\'est pas valide.',
        ]);

        try {
            $startDate = Carbon::parse($validated['start']);
            $endDate = Carbon::parse($validated['end']);

            return $this->batchExportService->exportMultipleUsers(
                $validated['user_ids'],
                $startDate,
                $endDate,
                $validated['format']
            );
        } catch (\Exception $e) {
            \Log::error('Erreur export en masse', [
                'error' => $e->getMessage(),
            ]);

            return back()->withErrors(['error' => 'Une erreur est survenue lors de l\'export : ' . $e->getMessage()]);
        }
    }
}
