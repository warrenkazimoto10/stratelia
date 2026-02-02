<?php

namespace App\Services;

use App\Models\Pilier;
use App\Models\ObjectifStrategique;
use App\Models\ObjectifSpecifique;
use Illuminate\Support\Facades\DB;
use Carbon\Carbon;

class AdvancedAnalyticsService
{
    /**
     * Calcule les KPI avancés pour le reporting
     */
    public function getAdvancedKPIs()
    {
        return [
            'global_health_score' => $this->calculateGlobalHealthScore(),
            'velocity_trend' => $this->calculateVelocityTrend(),
            'completion_prediction' => $this->predictCompletionDate(),
            'critical_alerts' => $this->getCriticalAlerts(),
            'performance_by_pilier' => $this->getPerformanceByPilier(),
            'bottlenecks' => $this->identifyBottlenecks(),
            'team_performance' => $this->getTeamPerformance(),
            'milestone_tracking' => $this->getMilestoneTracking()
        ];
    }

    /**
     * Score de santé global (0-100)
     */
    public function calculateGlobalHealthScore()
    {
        $totalOSP = ObjectifSpecifique::count();
        if ($totalOSP === 0) return 0;

        // Facteurs de calcul
        $progressionMoyenne = ObjectifSpecifique::avg('taux_avancement') ?? 0;
        $respectEcheances = $this->calculateDeadlineRespectRate();
        $activiteRecente = $this->calculateRecentActivityRate();
        $qualiteCommentaires = $this->calculateCommentQuality();

        // Pondération
        $score = (
            $progressionMoyenne * 0.4 +           // 40% progression
            $respectEcheances * 0.3 +             // 30% respect échéances
            $activiteRecente * 0.2 +              // 20% activité récente
            $qualiteCommentaires * 0.1            // 10% qualité suivi
        );

        return round($score, 1);
    }

    /**
     * Tendance de vélocité (progression par semaine)
     */
    public function calculateVelocityTrend()
    {
        $weeks = [];
        for ($i = 4; $i >= 0; $i--) {
            $startDate = Carbon::now()->subWeeks($i + 1)->startOfWeek();
            $endDate = Carbon::now()->subWeeks($i)->endOfWeek();
            
            // Simulation - dans un vrai système, on aurait un historique
            $avgProgress = ObjectifSpecifique::whereBetween('updated_at', [$startDate, $endDate])
                ->avg('taux_avancement') ?? 0;
                
            $weeks[] = [
                'week' => $startDate->format('W/Y'),
                'date' => $startDate->format('d/m'),
                'progress' => round($avgProgress, 1),
                'velocity' => $i > 0 ? round($avgProgress - ($weeks[$i-1]['progress'] ?? 0), 1) : 0
            ];
        }

        return $weeks;
    }

    /**
     * Prédiction de date d'achèvement
     */
    public function predictCompletionDate()
    {
        $ospEnCours = ObjectifSpecifique::where('taux_avancement', '<', 100)->get();
        $predictions = [];

        foreach ($ospEnCours as $osp) {
            $progressionRestante = 100 - $osp->taux_avancement;
            $velociteMoyenne = $this->calculateVelocityForOSP($osp->id);
            
            if ($velociteMoyenne > 0) {
                $joursRestants = $progressionRestante / $velociteMoyenne;
                $dateFinPrevue = Carbon::now()->addDays($joursRestants);
                
                $predictions[] = [
                    'osp_id' => $osp->id,
                    'code' => $osp->code_complet,
                    'libelle' => $osp->libelle,
                    'progression_actuelle' => $osp->taux_avancement,
                    'date_echeance' => $osp->date_echeance,
                    'date_fin_prevue' => $dateFinPrevue,
                    'jours_restants' => round($joursRestants),
                    'risque' => $this->calculateRiskLevel($osp, $dateFinPrevue)
                ];
            }
        }

        return collect($predictions)->sortBy('risque')->reverse()->take(10)->values();
    }

    /**
     * Alertes critiques
     */
    public function getCriticalAlerts()
    {
        $alerts = [];

        // OSP en retard
        $ospRetard = ObjectifSpecifique::where('date_echeance', '<', Carbon::now())
            ->where('taux_avancement', '<', 100)
            ->get();

        foreach ($ospRetard as $osp) {
            $alerts[] = [
                'type' => 'retard',
                'severity' => 'critical',
                'title' => 'Objectif spécifique en retard',
                'message' => $osp->code_complet . ' - ' . $osp->libelle,
                'days_overdue' => Carbon::now()->diffInDays($osp->date_echeance),
                'progress' => $osp->taux_avancement
            ];
        }

        // Échéances approchantes (7 jours)
        $echeancesProches = ObjectifSpecifique::whereBetween('date_echeance', [
            Carbon::now(),
            Carbon::now()->addDays(7)
        ])->where('taux_avancement', '<', 90)->get();

        foreach ($echeancesProches as $osp) {
            $alerts[] = [
                'type' => 'echeance_proche',
                'severity' => 'warning',
                'title' => 'Échéance approchante',
                'message' => $osp->code_complet . ' - ' . $osp->libelle,
                'days_remaining' => Carbon::now()->diffInDays($osp->date_echeance, false),
                'progress' => $osp->taux_avancement
            ];
        }

        // OSP sans progression (30 jours)
        $ospSansProgression = ObjectifSpecifique::where('updated_at', '<', Carbon::now()->subDays(30))
            ->where('taux_avancement', '<', 100)
            ->get();

        foreach ($ospSansProgression as $osp) {
            $alerts[] = [
                'type' => 'sans_progression',
                'severity' => 'info',
                'title' => 'Aucune progression récente',
                'message' => $osp->code_complet . ' - ' . $osp->libelle,
                'days_inactive' => Carbon::now()->diffInDays($osp->updated_at),
                'progress' => $osp->taux_avancement
            ];
        }

        return collect($alerts)->sortBy([
            ['severity', 'desc'],
            ['days_overdue', 'desc']
        ])->take(15)->values();
    }

    /**
     * Performance par pilier
     */
    public function getPerformanceByPilier()
    {
        return Pilier::with(['objectifsStrategiques.objectifsSpecifiques'])
            ->get()
            ->map(function ($pilier) {
                $objectifsSpecifiques = $pilier->objectifsStrategiques
                    ->flatMap->objectifsSpecifiques;

                return [
                    'pilier_id' => $pilier->id,
                    'code' => $pilier->code,
                    'libelle' => $pilier->libelle,
                    'color' => $pilier->couleur,
                    'progression_moyenne' => round($objectifsSpecifiques->avg('taux_avancement') ?? 0, 1),
                    'total_objectifs_specifiques' => $objectifsSpecifiques->count(),
                    'terminees' => $objectifsSpecifiques->where('taux_avancement', 100)->count(),
                    'en_retard' => $objectifsSpecifiques->where('date_echeance', '<', Carbon::now())
                        ->where('taux_avancement', '<', 100)->count(),
                    'score_sante' => $this->calculatePilierHealthScore($pilier),
                    'tendance' => $this->calculatePilierTrend($pilier)
                ];
            });
    }

    /**
     * Identification des goulots d'étranglement
     */
    public function identifyBottlenecks()
    {
        $bottlenecks = [];

        // OS avec le plus d'OSP en retard
        $objectifsStrategiques = ObjectifStrategique::with(['objectifsSpecifiques' => function($query) {
            $query->where('date_echeance', '<', Carbon::now())
                  ->where('taux_avancement', '<', 100);
        }])->get();

        foreach ($objectifsStrategiques as $os) {
            if ($os->objectifsSpecifiques->count() >= 2) {
                $bottlenecks[] = [
                    'type' => 'objectif_strategique',
                    'entity_id' => $os->id,
                    'code' => $os->pilier ? $os->pilier->code . '.' . $os->code : $os->code,
                    'libelle' => $os->libelle,
                    'problemes' => $os->objectifsSpecifiques->count(),
                    'impact_score' => $os->objectifsSpecifiques->count() * 10
                ];
            }
        }

        // Responsables avec le plus de retards (au niveau OSP)
        $responsables = DB::table('objectif_specifiques')
            ->join('users', 'objectif_specifiques.owner_id', '=', 'users.id')
            ->where('objectif_specifiques.date_echeance', '<', Carbon::now())
            ->where('objectif_specifiques.taux_avancement', '<', 100)
            ->groupBy('users.id', 'users.name')
            ->selectRaw('users.id, users.name, COUNT(*) as retards')
            ->having('retards', '>=', 2)
            ->get();

        foreach ($responsables as $responsable) {
            $bottlenecks[] = [
                'type' => 'responsable',
                'entity_id' => $responsable->id,
                'nom' => $responsable->name,
                'problemes' => $responsable->retards,
                'impact_score' => $responsable->retards * 5
            ];
        }

        return collect($bottlenecks)->sortByDesc('impact_score')->take(10)->values();
    }

    /**
     * Performance des équipes
     */
    public function getTeamPerformance()
    {
        return DB::table('objectif_specifiques')
            ->join('users', 'objectif_specifiques.owner_id', '=', 'users.id')
            ->groupBy('users.id', 'users.name')
            ->selectRaw('
                users.id,
                users.name,
                COUNT(*) as total_objectifs_specifiques,
                AVG(objectif_specifiques.taux_avancement) as progression_moyenne,
                SUM(CASE WHEN objectif_specifiques.taux_avancement = 100 THEN 1 ELSE 0 END) as terminees,
                SUM(CASE WHEN objectif_specifiques.date_echeance < NOW() AND objectif_specifiques.taux_avancement < 100 THEN 1 ELSE 0 END) as en_retard
            ')
            ->get()
            ->map(function ($user) {
                return [
                    'user_id' => $user->id,
                    'nom' => $user->name,
                    'total_objectifs_specifiques' => $user->total_objectifs_specifiques,
                    'progression_moyenne' => round($user->progression_moyenne, 1),
                    'taux_completion' => round($user->total_objectifs_specifiques > 0 ? ($user->terminees / $user->total_objectifs_specifiques) * 100 : 0, 1),
                    'taux_retard' => round($user->total_objectifs_specifiques > 0 ? ($user->en_retard / $user->total_objectifs_specifiques) * 100 : 0, 1),
                    'score_performance' => $this->calculateUserPerformanceScore($user)
                ];
            })
            ->sortByDesc('score_performance')
            ->values();
    }

    /**
     * Suivi des jalons
     */
    public function getMilestoneTracking()
    {
        // Jalons = OSP avec échéances importantes
        $milestones = ObjectifSpecifique::whereNotNull('date_echeance')
            ->where('taux_avancement', '<', 100)
            ->orderBy('date_echeance')
            ->take(20)
            ->get()
            ->map(function ($osp) {
                return [
                    'id' => $osp->id,
                    'code' => $osp->code_complet,
                    'libelle' => $osp->libelle,
                    'date_echeance' => $osp->date_echeance,
                    'progression' => $osp->taux_avancement,
                    'jours_restants' => Carbon::now()->diffInDays($osp->date_echeance, false),
                    'statut' => $this->getMilestoneStatus($osp),
                    'priorite' => $this->calculateMilestonePriority($osp)
                ];
            });

        return $milestones->sortByDesc('priorite')->values();
    }

    // ===== MÉTHODES UTILITAIRES =====

    private function calculateDeadlineRespectRate()
    {
        $totalAvecEcheance = ObjectifSpecifique::whereNotNull('date_echeance')->count();
        if ($totalAvecEcheance === 0) return 100;

        $respectees = ObjectifSpecifique::whereNotNull('date_echeance')
            ->where(function($query) {
                $query->where('taux_avancement', 100)
                      ->orWhere('date_echeance', '>=', Carbon::now());
            })->count();

        return round(($respectees / $totalAvecEcheance) * 100, 1);
    }

    private function calculateRecentActivityRate()
    {
        $total = ObjectifSpecifique::count();
        if ($total === 0) return 0;

        $activesRecemment = ObjectifSpecifique::where('updated_at', '>=', Carbon::now()->subDays(7))->count();
        return round(($activesRecemment / $total) * 100, 1);
    }

    private function calculateCommentQuality()
    {
        // Simulation - dans un vrai système, analyser les commentaires
        return 75; // Score fixe pour l'instant
    }

    private function calculateVelocityForOSP($ospId)
    {
        // Simulation - calculer la vélocité basée sur l'historique
        return 2.5; // Progression moyenne par jour
    }

    private function calculateRiskLevel($osp, $dateFinPrevue)
    {
        if (!$osp->date_echeance) return 'low';
        
        $daysDiff = $dateFinPrevue->diffInDays($osp->date_echeance, false);
        
        if ($daysDiff < -7) return 'critical';
        if ($daysDiff < 0) return 'high';
        if ($daysDiff < 7) return 'medium';
        return 'low';
    }

    private function calculatePilierHealthScore($pilier)
    {
        // Simulation du calcul de santé du pilier
        return rand(60, 95);
    }

    private function calculatePilierTrend($pilier)
    {
        // Simulation de la tendance
        return ['up', 'down', 'stable'][rand(0, 2)];
    }

    private function calculateUserPerformanceScore($user)
    {
        if ($user->total_objectifs_specifiques == 0) return 0;
        
        $completionScore = ($user->terminees / $user->total_objectifs_specifiques) * 50;
        $progressScore = ($user->progression_moyenne / 100) * 30;
        $timelinessScore = (1 - ($user->en_retard / $user->total_objectifs_specifiques)) * 20;
        
        return round($completionScore + $progressScore + $timelinessScore, 1);
    }

    private function getMilestoneStatus($osp)
    {
        if ($osp->taux_avancement >= 100) return 'complete';
        if ($osp->date_echeance < Carbon::now()) return 'overdue';
        if ($osp->date_echeance <= Carbon::now()->addDays(7)) return 'urgent';
        return 'on_track';
    }

    private function calculateMilestonePriority($osp)
    {
        $score = 0;
        
        // Plus l'échéance est proche, plus la priorité est haute
        if ($osp->date_echeance) {
            $daysToDeadline = Carbon::now()->diffInDays($osp->date_echeance, false);
            $score += max(0, 30 - $daysToDeadline);
            
            // Bonus si déjà en retard
            if ($osp->date_echeance < Carbon::now()) {
                $score += 50;
            }
        }
        
        // Moins il y a de progression, plus la priorité est haute
        $score += (100 - $osp->taux_avancement) / 10;
        
        return round($score, 1);
    }
}

