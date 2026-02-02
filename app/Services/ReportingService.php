<?php

namespace App\Services;

use App\Models\User;
use App\Models\Pilier;
use App\Models\ObjectifStrategique;
use App\Models\ObjectifSpecifique;
use App\Models\Reporting;
use Carbon\Carbon;

class ReportingService
{
    /**
     * Récupérer tous les éléments assignés à un utilisateur (Piliers, OS, OSP)
     */
    public function getUserAssignments(User $user): array
    {
        $assignments = [];

        // Si admin général, voir tous les éléments
        if ($user->isAdminGeneral()) {
            // Piliers
            $piliers = Pilier::all();
            foreach ($piliers as $pilier) {
                $assignments[] = [
                    'type' => 'pilier',
                    'id' => $pilier->id,
                    'code' => $pilier->code,
                    'libelle' => $pilier->libelle,
                    'taux_avancement' => $pilier->taux_avancement ?? 0,
                ];
            }

            // Objectifs Stratégiques
            $objectifsStrategiques = ObjectifStrategique::all();
            foreach ($objectifsStrategiques as $os) {
                $assignments[] = [
                    'type' => 'objectif_strategique',
                    'id' => $os->id,
                    'code' => $os->code,
                    'libelle' => $os->libelle,
                    'pilier_code' => $os->pilier->code ?? null,
                    'taux_avancement' => $os->taux_avancement ?? 0,
                ];
            }

            // Objectifs Spécifiques
            $objectifsSpecifiques = ObjectifSpecifique::all();
            foreach ($objectifsSpecifiques as $osp) {
                $assignments[] = [
                    'type' => 'objectif_specifique',
                    'id' => $osp->id,
                    'code' => $osp->code,
                    'libelle' => $osp->libelle,
                    'objectif_strategique_code' => $osp->objectifStrategique->code ?? null,
                    'pilier_code' => $osp->objectifStrategique->pilier->code ?? null,
                    'taux_avancement' => $osp->getCalculatedTauxAvancement() ?? 0,
                ];
            }
        } else {
            // Utilisateur normal : uniquement ses éléments assignés
            // Piliers assignés
            $piliers = Pilier::where('owner_id', $user->id)->get();
            foreach ($piliers as $pilier) {
                $assignments[] = [
                    'type' => 'pilier',
                    'id' => $pilier->id,
                    'code' => $pilier->code,
                    'libelle' => $pilier->libelle,
                    'taux_avancement' => $pilier->taux_avancement ?? 0,
                ];
            }

            // Objectifs Stratégiques assignés
            $objectifsStrategiques = ObjectifStrategique::where('owner_id', $user->id)->get();
            foreach ($objectifsStrategiques as $os) {
                $assignments[] = [
                    'type' => 'objectif_strategique',
                    'id' => $os->id,
                    'code' => $os->code,
                    'libelle' => $os->libelle,
                    'pilier_code' => $os->pilier->code ?? null,
                    'taux_avancement' => $os->taux_avancement ?? 0,
                ];
            }

            // Objectifs Spécifiques : ceux dont l'utilisateur est propriétaire OU ceux liés aux OS dont il est propriétaire
            $objectifsSpecifiques = ObjectifSpecifique::where(function($query) use ($user) {
                $query->where('owner_id', $user->id)
                      ->orWhereHas('objectifStrategique', function($q) use ($user) {
                          $q->where('owner_id', $user->id);
                      });
            })->get();
            
            foreach ($objectifsSpecifiques as $osp) {
                $assignments[] = [
                    'type' => 'objectif_specifique',
                    'id' => $osp->id,
                    'code' => $osp->code,
                    'libelle' => $osp->libelle,
                    'objectif_strategique_code' => $osp->objectifStrategique->code ?? null,
                    'pilier_code' => $osp->objectifStrategique->pilier->code ?? null,
                    'taux_avancement' => $osp->getCalculatedTauxAvancement() ?? 0,
                ];
            }
        }

        return $assignments;
    }

    /**
     * Calculer la période de la semaine actuelle (Lundi-Dimanche)
     */
    public function getCurrentSemaine(): array
    {
        $now = Carbon::now();
        
        // Ajuster au lundi de la semaine (ISO week, lundi = début)
        $semaineStart = $now->copy()->startOfWeek(Carbon::MONDAY);
        $semaineEnd = $semaineStart->copy()->endOfWeek(Carbon::SUNDAY);
        
        return [
            'semaine_start' => $semaineStart->format('Y-m-d'),
            'semaine_end' => $semaineEnd->format('Y-m-d'),
            'annee' => (int) $semaineStart->year,
            'numero_semaine' => (int) $semaineStart->isoWeek(),
        ];
    }

    /**
     * Calculer la semaine pour une date donnée
     */
    public function getSemaineForDate($date): array
    {
        $carbon = Carbon::parse($date);
        $semaineStart = $carbon->copy()->startOfWeek(Carbon::MONDAY);
        $semaineEnd = $semaineStart->copy()->endOfWeek(Carbon::SUNDAY);
        
        return [
            'semaine_start' => $semaineStart->format('Y-m-d'),
            'semaine_end' => $semaineEnd->format('Y-m-d'),
            'annee' => (int) $semaineStart->year,
            'numero_semaine' => (int) $semaineStart->isoWeek(),
        ];
    }

    /**
     * Vérifier si un utilisateur a déjà un reporting pour une semaine donnée
     */
    public function hasReportingForSemaine(User $user, string $semaineStart, string $type = 'global', ?string $elementType = null, ?int $elementId = null): bool
    {
        $query = Reporting::where('user_id', $user->id)
            ->where('semaine_start', $semaineStart)
            ->where('type', $type);

        if ($type === 'element' && $elementType && $elementId) {
            $query->where('element_type', $elementType)
                  ->where('element_id', $elementId);
        }

        return $query->exists();
    }

    /**
     * Récupérer les reportings non faits pour un utilisateur (pour rappel)
     */
    public function getPendingReportings(User $user): array
    {
        $currentSemaine = $this->getCurrentSemaine();
        $assignments = $this->getUserAssignments($user);
        
        $pending = [];

        // Vérifier reporting global
        if (!$this->hasReportingForSemaine($user, $currentSemaine['semaine_start'], 'global')) {
            $pending[] = [
                'type' => 'global',
                'element_type' => null,
                'element_id' => null,
                'label' => 'Reporting global',
            ];
        }

        // Vérifier reportings par élément
        foreach ($assignments as $assignment) {
            if (!$this->hasReportingForSemaine($user, $currentSemaine['semaine_start'], 'element', $assignment['type'], $assignment['id'])) {
                $pending[] = [
                    'type' => 'element',
                    'element_type' => $assignment['type'],
                    'element_id' => $assignment['id'],
                    'label' => $assignment['code'] . ' - ' . $assignment['libelle'],
                ];
            }
        }

        return $pending;
    }

    /**
     * Obtenir les utilisateurs avec éléments assignés qui n'ont pas fait leur reporting
     */
    public function getUsersWithoutReporting(): array
    {
        $users = User::whereHas('role')->get();
        $usersWithoutReporting = [];

        foreach ($users as $user) {
            $assignments = $this->getUserAssignments($user);
            
            // Seulement si l'utilisateur a des éléments assignés
            if (!empty($assignments)) {
                $pending = $this->getPendingReportings($user);
                
                if (!empty($pending)) {
                    $usersWithoutReporting[] = [
                        'user' => $user,
                        'assignments' => $assignments,
                        'pending_reportings' => $pending,
                    ];
                }
            }
        }

        return $usersWithoutReporting;
    }

    /**
     * Obtenir les reportings en retard pour un utilisateur
     */
    public function getLateReportings(User $user): array
    {
        $now = Carbon::now();
        $reportings = Reporting::where('user_id', $user->id)
            ->brouillon()
            ->get();
        
        $late = [];
        foreach ($reportings as $reporting) {
            $deadline = Carbon::parse($reporting->semaine_end)->endOfDay();
            if ($now->isAfter($deadline)) {
                $late[] = $reporting;
            }
        }
        
        return $late;
    }

    /**
     * Récupérer les logs d'activité de la semaine pour les éléments assignés à l'utilisateur
     */
    public function getWeeklyActivityLogs(User $user, Carbon $semaineStart, Carbon $semaineEnd): array
    {
        // Récupérer les IDs des éléments assignés à l'utilisateur
        $piliersIds = Pilier::where('owner_id', $user->id)->pluck('id')->toArray();
        $osIds = ObjectifStrategique::where('owner_id', $user->id)->pluck('id')->toArray();
        $ospIds = ObjectifSpecifique::where('owner_id', $user->id)->pluck('id')->toArray();
        
        // Récupérer les logs d'audit pour ces éléments dans la période
        // IMPORTANT: Filtrer uniquement les logs créés par l'utilisateur lui-même
        $logs = \App\Models\AuditLog::whereBetween('created_at', [
            $semaineStart->startOfDay(),
            $semaineEnd->endOfDay()
        ])
        ->where('user_id', $user->id) // Seulement les logs de l'utilisateur connecté
        ->where(function($query) use ($piliersIds, $osIds, $ospIds) {
            // Logs pour les piliers assignés
            if (!empty($piliersIds)) {
                $query->where(function($q) use ($piliersIds) {
                    $q->where('model_type', Pilier::class)
                      ->whereIn('model_id', $piliersIds);
                });
            }
            
            // Logs pour les OS assignés
            if (!empty($osIds)) {
                $query->orWhere(function($q) use ($osIds) {
                    $q->where('model_type', ObjectifStrategique::class)
                      ->whereIn('model_id', $osIds);
                });
            }
            
            // Logs pour les OSP assignés
            if (!empty($ospIds)) {
                $query->orWhere(function($q) use ($ospIds) {
                    $q->where('model_type', ObjectifSpecifique::class)
                      ->whereIn('model_id', $ospIds);
                });
            }
        })
        ->whereIn('action', ['create', 'update', 'progression_decrease', 'completion_validation_approved']) // Actions pertinentes
        ->with('user')
        ->orderBy('created_at', 'desc')
        ->get();
        
        // Formater les logs en français naturel
        $formattedLogs = [];
        foreach ($logs as $log) {
            $description = \App\Services\ActivityLogFormatterService::formatLogDescription($log);
            
            $formattedLogs[] = [
                'id' => $log->id,
                'action' => $log->action,
                'description' => $description,
                'created_at' => $log->created_at->format('d/m/Y à H:i'),
                'created_at_full' => $log->created_at->toDateTimeString(),
                'raison' => $log->raison,
            ];
        }
        
        return $formattedLogs;
    }
}
