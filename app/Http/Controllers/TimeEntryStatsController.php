<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Services\TimeEntryStatsService;
use Illuminate\Support\Facades\Auth;
use Carbon\Carbon;

class TimeEntryStatsController extends Controller
{
    protected $statsService;

    public function __construct(TimeEntryStatsService $statsService)
    {
        $this->middleware('auth');
        $this->statsService = $statsService;
    }

    /**
     * Afficher la page des statistiques
     */
    public function index(Request $request)
    {
        $user = Auth::user();
        
        // Période par défaut : ce mois
        $period = $request->get('period', 'month'); // day, week, month
        $startDate = $request->filled('start') ? Carbon::parse($request->start) : Carbon::today()->startOfMonth();
        $endDate = $request->filled('end') ? Carbon::parse($request->end) : Carbon::today()->endOfMonth();

        // Ajuster selon la période
        if ($period === 'week') {
            $startDate = Carbon::today()->startOfWeek(Carbon::MONDAY);
            $endDate = Carbon::today()->endOfWeek(Carbon::SUNDAY);
        } elseif ($period === 'day') {
            $startDate = Carbon::today()->subDays(29);
            $endDate = Carbon::today();
        }

        // Récupérer les statistiques
        $summary = $this->statsService->getSummary($user, $startDate, $endDate);
        $dailyStats = $this->statsService->getDailyStats($user, $startDate, $endDate);
        $weeklyStats = $this->statsService->getWeeklyStats($user, $startDate, $endDate);
        $monthlyStats = $this->statsService->getMonthlyStats($user, $startDate, $endDate);
        $elementStats = $this->statsService->getElementStats($user, $startDate, $endDate);
        $trends = $this->statsService->getTrends($user, $period);

        return view('time-entries.stats', compact(
            'summary',
            'dailyStats',
            'weeklyStats',
            'monthlyStats',
            'elementStats',
            'trends',
            'period',
            'startDate',
            'endDate'
        ));
    }

    /**
     * API pour récupérer les données des graphiques
     */
    public function api(Request $request)
    {
        $user = Auth::user();
        
        $period = $request->get('period', 'month');
        $startDate = $request->filled('start') ? Carbon::parse($request->start) : Carbon::today()->startOfMonth();
        $endDate = $request->filled('end') ? Carbon::parse($request->end) : Carbon::today()->endOfMonth();

        // Ajuster selon la période
        if ($period === 'week') {
            $startDate = Carbon::today()->startOfWeek(Carbon::MONDAY);
            $endDate = Carbon::today()->endOfWeek(Carbon::SUNDAY);
        } elseif ($period === 'day') {
            $startDate = Carbon::today()->subDays(29);
            $endDate = Carbon::today();
        }

        $data = [
            'summary' => $this->statsService->getSummary($user, $startDate, $endDate),
            'daily' => $this->statsService->getDailyStats($user, $startDate, $endDate),
            'weekly' => $this->statsService->getWeeklyStats($user, $startDate, $endDate),
            'monthly' => $this->statsService->getMonthlyStats($user, $startDate, $endDate),
            'elements' => $this->statsService->getElementStats($user, $startDate, $endDate),
            'trends' => $this->statsService->getTrends($user, $period),
        ];

        return response()->json($data);
    }
}
