<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Models\ObjectifSpecifique;
use Illuminate\Http\Request;
use Illuminate\Http\JsonResponse;
use Illuminate\Support\Facades\Cache;

/**
 * @OA\Tag(
 *     name="Objectifs Spécifiques",
 *     description="Endpoints pour les objectifs spécifiques"
 * )
 */
class PowerBiObjectifsSpecifiquesController extends Controller
{
    /**
     * @OA\Get(
     *     path="/api/powerbi/objectifs-specifiques",
     *     summary="Liste des objectifs spécifiques",
     *     description="Retourne la liste de tous les objectifs spécifiques",
     *     tags={"Objectifs Spécifiques"},
     *     security={{"apiKey": {}}},
     *     @OA\Parameter(
     *         name="objectif_strategique_id",
     *         in="query",
     *         description="Filtrer par objectif stratégique",
     *         required=false,
     *         @OA\Schema(type="integer")
     *     ),
     *     @OA\Parameter(
     *         name="owner_id",
     *         in="query",
     *         description="Filtrer par propriétaire",
     *         required=false,
     *         @OA\Schema(type="integer")
     *     ),
     *     @OA\Response(
     *         response=200,
     *         description="Liste des objectifs spécifiques",
     *         @OA\JsonContent(
     *             @OA\Property(property="success", type="boolean", example=true),
     *             @OA\Property(property="data", type="array",
     *                 @OA\Items(ref="#/components/schemas/ObjectifSpecifique")
     *             ),
     *             @OA\Property(property="metadata", type="object",
     *                 @OA\Property(property="total", type="integer", example=45),
     *                 @OA\Property(property="generated_at", type="string", format="date-time"),
     *                 @OA\Property(property="cache_ttl", type="integer", example=300)
     *             )
     *         )
     *     )
     * )
     */
    public function index(Request $request): JsonResponse
    {
        try {
            $cacheKey = 'powerbi_objectifs_specifiques_' . md5(serialize($request->all()));
            
            $data = Cache::remember($cacheKey, 300, function () use ($request) {
                $query = ObjectifSpecifique::with([
                    'objectifStrategique.pilier', 
                    'owner', 
                    'actions'
                ])->select([
                    'id', 'code', 'libelle', 'description', 'objectif_strategique_id', 'owner_id',
                    'created_at', 'updated_at'
                ]);

                if ($request->has('objectif_strategique_id')) {
                    $query->where('objectif_strategique_id', $request->objectif_strategique_id);
                }

                if ($request->has('owner_id')) {
                    $query->where('owner_id', $request->owner_id);
                }

                $objectifs = $query->get()->map(function ($objectif) {
                    return [
                        'id' => $objectif->id,
                        'code' => $objectif->code,
                        'libelle' => $objectif->libelle,
                        'description' => $objectif->description,
                        'taux_avancement' => $objectif->taux_avancement,
                        'objectif_strategique_id' => $objectif->objectif_strategique_id,
                        'objectif_strategique_code' => $objectif->objectifStrategique?->code,
                        'objectif_strategique_libelle' => $objectif->objectifStrategique?->libelle,
                        'pilier_id' => $objectif->objectifStrategique?->pilier_id,
                        'pilier_code' => $objectif->objectifStrategique?->pilier?->code,
                        'pilier_libelle' => $objectif->objectifStrategique?->pilier?->libelle,
                        'owner_id' => $objectif->owner_id,
                        'owner_name' => $objectif->owner?->name ?? 'Non assigné',
                        'actions_count' => $objectif->actions->count(),
                        'created_at' => $objectif->created_at?->toISOString(),
                        'updated_at' => $objectif->updated_at?->toISOString()
                    ];
                });

                return $objectifs;
            });

            return response()->json([
                'success' => true,
                'data' => $data,
                'metadata' => [
                    'total' => $data->count(),
                    'generated_at' => now()->toISOString(),
                    'cache_ttl' => 300
                ]
            ]);
        } catch (\Exception $e) {
            return response()->json([
                'success' => false,
                'error' => 'Erreur lors de la récupération des objectifs spécifiques',
                'message' => $e->getMessage(),
                'code' => 'OBJECTIFS_SPECIFIQUES_FETCH_ERROR'
            ], 500);
        }
    }

    /**
     * @OA\Get(
     *     path="/api/powerbi/objectifs-specifiques/{code}",
     *     summary="Détails d'un objectif spécifique",
     *     description="Retourne les détails complets d'un objectif spécifique",
     *     tags={"Objectifs Spécifiques"},
     *     security={{"apiKey": {}}},
     *     @OA\Parameter(
     *         name="code",
     *         in="path",
     *         description="Code de l'objectif spécifique",
     *         required=true,
     *         @OA\Schema(type="string", example="P1.OSP1")
     *     ),
     *     @OA\Response(
     *         response=200,
     *         description="Détails de l'objectif spécifique",
     *         @OA\JsonContent(
     *             @OA\Property(property="success", type="boolean", example=true),
     *             @OA\Property(property="data", ref="#/components/schemas/ObjectifSpecifique")
     *         )
     *     ),
     *     @OA\Response(
     *         response=404,
     *         description="Objectif spécifique non trouvé",
     *         @OA\JsonContent(
     *             @OA\Property(property="success", type="boolean", example=false),
     *             @OA\Property(property="error", type="string", example="Objectif spécifique non trouvé"),
     *             @OA\Property(property="code", type="string", example="OBJECTIF_SPECIFIQUE_NOT_FOUND")
     *         )
     *     )
     * )
     */
    public function show(string $code): JsonResponse
    {
        try {
            $objectif = ObjectifSpecifique::with([
                'objectifStrategique.pilier', 
                'owner', 
                'actions'
            ])->where('code', $code)->first();

            if (!$objectif) {
                return response()->json([
                    'success' => false,
                    'error' => 'Objectif spécifique non trouvé',
                    'code' => 'OBJECTIF_SPECIFIQUE_NOT_FOUND'
                ], 404);
            }

            $data = [
                'id' => $objectif->id,
                'code' => $objectif->code,
                'libelle' => $objectif->libelle,
                'description' => $objectif->description,
                'taux_avancement' => $objectif->taux_avancement,
                'objectif_strategique_id' => $objectif->objectif_strategique_id,
                'objectif_strategique_code' => $objectif->objectifStrategique?->code,
                'objectif_strategique_libelle' => $objectif->objectifStrategique?->libelle,
                'pilier_id' => $objectif->objectifStrategique?->pilier_id,
                'pilier_code' => $objectif->objectifStrategique?->pilier?->code,
                'pilier_libelle' => $objectif->objectifStrategique?->pilier?->libelle,
                'owner_id' => $objectif->owner_id,
                'owner_name' => $objectif->owner?->name ?? 'Non assigné',
                'actions_count' => $objectif->actions->count(),
                'created_at' => $objectif->created_at?->toISOString(),
                'updated_at' => $objectif->updated_at?->toISOString()
            ];

            return response()->json([
                'success' => true,
                'data' => $data
            ]);
        } catch (\Exception $e) {
            return response()->json([
                'success' => false,
                'error' => 'Erreur lors de la récupération de l\'objectif spécifique',
                'message' => $e->getMessage(),
                'code' => 'OBJECTIF_SPECIFIQUE_FETCH_ERROR'
            ], 500);
        }
    }

    /**
     * @OA\Get(
     *     path="/api/powerbi/objectifs-specifiques/{code}/hierarchy",
     *     summary="Hiérarchie d'un objectif spécifique",
     *     description="Retourne la hiérarchie complète d'un objectif spécifique",
     *     tags={"Objectifs Spécifiques"},
     *     security={{"apiKey": {}}},
     *     @OA\Parameter(
     *         name="code",
     *         in="path",
     *         description="Code de l'objectif spécifique",
     *         required=true,
     *         @OA\Schema(type="string", example="P1.OSP1")
     *     ),
     *     @OA\Response(
     *         response=200,
     *         description="Hiérarchie de l'objectif spécifique",
     *         @OA\JsonContent(
     *             @OA\Property(property="success", type="boolean", example=true),
     *             @OA\Property(property="data", type="object",
     *                 @OA\Property(property="objectif_specifique", ref="#/components/schemas/ObjectifSpecifique"),
     *                 @OA\Property(property="actions", type="array",
     *                     @OA\Items(ref="#/components/schemas/Action")
     *                 )
     *             )
     *         )
     *     )
     * )
     */
    public function hierarchy(string $code): JsonResponse
    {
        try {
            $objectif = ObjectifSpecifique::with([
                'objectifStrategique.pilier',
                'owner',
                'actions.sousActions'
            ])->where('code', $code)->first();

            if (!$objectif) {
                return response()->json([
                    'success' => false,
                    'error' => 'Objectif spécifique non trouvé',
                    'code' => 'OBJECTIF_SPECIFIQUE_NOT_FOUND'
                ], 404);
            }

            $hierarchy = [
                'objectif_specifique' => [
                    'id' => $objectif->id,
                    'code' => $objectif->code,
                    'libelle' => $objectif->libelle,
                    'taux_avancement' => $objectif->taux_avancement,
                    'objectif_strategique_code' => $objectif->objectifStrategique?->code,
                    'objectif_strategique_libelle' => $objectif->objectifStrategique?->libelle,
                    'pilier_code' => $objectif->objectifStrategique?->pilier?->code,
                    'pilier_libelle' => $objectif->objectifStrategique?->pilier?->libelle,
                    'owner_name' => $objectif->owner?->name ?? 'Non assigné'
                ],
                'actions' => $objectif->actions->map(function ($action) {
                    return [
                        'id' => $action->id,
                        'code' => $action->code,
                        'libelle' => $action->libelle,
                        'taux_avancement' => $action->taux_avancement,
                        'owner_name' => $action->owner?->name ?? 'Non assigné',
                        'sous_actions' => $action->sousActions->map(function ($sa) {
                            return [
                                'id' => $sa->id,
                                'code' => $sa->code,
                                'libelle' => $sa->libelle,
                                'type' => $sa->type,
                                'taux_avancement' => $sa->taux_avancement,
                                'statut' => $sa->statut ?? 'en_cours',
                                'date_echeance' => $sa->date_echeance?->format('Y-m-d'),
                                'owner_name' => $sa->owner?->name ?? 'Non assigné'
                            ];
                        })
                    ];
                })
            ];

            return response()->json([
                'success' => true,
                'data' => $hierarchy
            ]);
        } catch (\Exception $e) {
            return response()->json([
                'success' => false,
                'error' => 'Erreur lors de la récupération de la hiérarchie',
                'message' => $e->getMessage(),
                'code' => 'HIERARCHY_FETCH_ERROR'
            ], 500);
        }
    }
}

