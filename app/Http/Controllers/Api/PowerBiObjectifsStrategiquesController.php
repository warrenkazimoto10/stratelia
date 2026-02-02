<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Models\ObjectifStrategique;
use Illuminate\Http\Request;
use Illuminate\Http\JsonResponse;
use Illuminate\Support\Facades\Cache;

/**
 * @OA\Tag(
 *     name="Objectifs Stratégiques",
 *     description="Endpoints pour les objectifs stratégiques"
 * )
 */
class PowerBiObjectifsStrategiquesController extends Controller
{
    /**
     * @OA\Get(
     *     path="/api/powerbi/objectifs-strategiques",
     *     summary="Liste des objectifs stratégiques",
     *     description="Retourne la liste de tous les objectifs stratégiques",
     *     tags={"Objectifs Stratégiques"},
     *     security={{"apiKey": {}}},
     *     @OA\Parameter(
     *         name="pilier_id",
     *         in="query",
     *         description="Filtrer par pilier",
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
     *         description="Liste des objectifs stratégiques",
     *         @OA\JsonContent(
     *             @OA\Property(property="success", type="boolean", example=true),
     *             @OA\Property(property="data", type="array",
     *                 @OA\Items(ref="#/components/schemas/ObjectifStrategique")
     *             ),
     *             @OA\Property(property="metadata", type="object",
     *                 @OA\Property(property="total", type="integer", example=15),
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
            $cacheKey = 'powerbi_objectifs_strategiques_' . md5(serialize($request->all()));
            
            $data = Cache::remember($cacheKey, 300, function () use ($request) {
                $query = ObjectifStrategique::with(['pilier', 'owner', 'objectifsSpecifiques'])
                    ->select([
                        'id', 'code', 'libelle', 'description', 'pilier_id', 'owner_id',
                        'created_at', 'updated_at'
                    ]);

                if ($request->has('pilier_id')) {
                    $query->where('pilier_id', $request->pilier_id);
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
                        'pilier_id' => $objectif->pilier_id,
                        'pilier_code' => $objectif->pilier?->code,
                        'pilier_libelle' => $objectif->pilier?->libelle,
                        'owner_id' => $objectif->owner_id,
                        'owner_name' => $objectif->owner?->name ?? 'Non assigné',
                        'objectifs_specifiques_count' => $objectif->objectifsSpecifiques->count(),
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
                'error' => 'Erreur lors de la récupération des objectifs stratégiques',
                'message' => $e->getMessage(),
                'code' => 'OBJECTIFS_STRATEGIQUES_FETCH_ERROR'
            ], 500);
        }
    }

    /**
     * @OA\Get(
     *     path="/api/powerbi/objectifs-strategiques/{code}",
     *     summary="Détails d'un objectif stratégique",
     *     description="Retourne les détails complets d'un objectif stratégique",
     *     tags={"Objectifs Stratégiques"},
     *     security={{"apiKey": {}}},
     *     @OA\Parameter(
     *         name="code",
     *         in="path",
     *         description="Code de l'objectif stratégique",
     *         required=true,
     *         @OA\Schema(type="string", example="P1.OS1")
     *     ),
     *     @OA\Response(
     *         response=200,
     *         description="Détails de l'objectif stratégique",
     *         @OA\JsonContent(
     *             @OA\Property(property="success", type="boolean", example=true),
     *             @OA\Property(property="data", ref="#/components/schemas/ObjectifStrategique")
     *         )
     *     ),
     *     @OA\Response(
     *         response=404,
     *         description="Objectif stratégique non trouvé",
     *         @OA\JsonContent(
     *             @OA\Property(property="success", type="boolean", example=false),
     *             @OA\Property(property="error", type="string", example="Objectif stratégique non trouvé"),
     *             @OA\Property(property="code", type="string", example="OBJECTIF_STRATEGIQUE_NOT_FOUND")
     *         )
     *     )
     * )
     */
    public function show(string $code): JsonResponse
    {
        try {
            $objectif = ObjectifStrategique::with(['pilier', 'owner', 'objectifsSpecifiques'])
                ->where('code', $code)
                ->first();

            if (!$objectif) {
                return response()->json([
                    'success' => false,
                    'error' => 'Objectif stratégique non trouvé',
                    'code' => 'OBJECTIF_STRATEGIQUE_NOT_FOUND'
                ], 404);
            }

            $data = [
                'id' => $objectif->id,
                'code' => $objectif->code,
                'libelle' => $objectif->libelle,
                'description' => $objectif->description,
                'taux_avancement' => $objectif->taux_avancement,
                'pilier_id' => $objectif->pilier_id,
                'pilier_code' => $objectif->pilier?->code,
                'pilier_libelle' => $objectif->pilier?->libelle,
                'owner_id' => $objectif->owner_id,
                'owner_name' => $objectif->owner?->name ?? 'Non assigné',
                'objectifs_specifiques_count' => $objectif->objectifsSpecifiques->count(),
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
                'error' => 'Erreur lors de la récupération de l\'objectif stratégique',
                'message' => $e->getMessage(),
                'code' => 'OBJECTIF_STRATEGIQUE_FETCH_ERROR'
            ], 500);
        }
    }

    /**
     * @OA\Get(
     *     path="/api/powerbi/objectifs-strategiques/{code}/hierarchy",
     *     summary="Hiérarchie d'un objectif stratégique",
     *     description="Retourne la hiérarchie complète d'un objectif stratégique",
     *     tags={"Objectifs Stratégiques"},
     *     security={{"apiKey": {}}},
     *     @OA\Parameter(
     *         name="code",
     *         in="path",
     *         description="Code de l'objectif stratégique",
     *         required=true,
     *         @OA\Schema(type="string", example="P1.OS1")
     *     ),
     *     @OA\Response(
     *         response=200,
     *         description="Hiérarchie de l'objectif stratégique",
     *         @OA\JsonContent(
     *             @OA\Property(property="success", type="boolean", example=true),
     *             @OA\Property(property="data", type="object",
     *                 @OA\Property(property="objectif_strategique", ref="#/components/schemas/ObjectifStrategique"),
     *                 @OA\Property(property="objectifs_specifiques", type="array",
     *                     @OA\Items(ref="#/components/schemas/ObjectifSpecifique")
     *                 )
     *             )
     *         )
     *     )
     * )
     */
    public function hierarchy(string $code): JsonResponse
    {
        try {
            $objectif = ObjectifStrategique::with([
                'pilier',
                'owner',
                'objectifsSpecifiques.actions.sousActions'
            ])->where('code', $code)->first();

            if (!$objectif) {
                return response()->json([
                    'success' => false,
                    'error' => 'Objectif stratégique non trouvé',
                    'code' => 'OBJECTIF_STRATEGIQUE_NOT_FOUND'
                ], 404);
            }

            $hierarchy = [
                'objectif_strategique' => [
                    'id' => $objectif->id,
                    'code' => $objectif->code,
                    'libelle' => $objectif->libelle,
                    'taux_avancement' => $objectif->taux_avancement,
                    'pilier_code' => $objectif->pilier?->code,
                    'pilier_libelle' => $objectif->pilier?->libelle,
                    'owner_name' => $objectif->owner?->name ?? 'Non assigné'
                ],
                'objectifs_specifiques' => $objectif->objectifsSpecifiques->map(function ($osp) {
                    return [
                        'id' => $osp->id,
                        'code' => $osp->code,
                        'libelle' => $osp->libelle,
                        'taux_avancement' => $osp->taux_avancement,
                        'owner_name' => $osp->owner?->name ?? 'Non assigné',
                        'actions' => $osp->actions->map(function ($action) {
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

