<?php
/**
 * API Sous-Actions - Stratelia
 * API PHP pure pour récupérer les informations hiérarchiques des sous-actions
 */

// Configuration des headers
header('Content-Type: application/json; charset=utf-8');
header('Access-Control-Allow-Origin: *');
header('Access-Control-Allow-Methods: GET, POST, OPTIONS');
header('Access-Control-Allow-Headers: Content-Type');

// Gestion des requêtes OPTIONS (CORS)
if ($_SERVER['REQUEST_METHOD'] === 'OPTIONS') {
    http_response_code(200);
    exit();
}

// Inclusion des dépendances
require_once __DIR__ . '/../includes/Database.php';

// Classe principale de l'API
class SousActionAPI
{
    private $db;
    
    public function __construct()
    {
        try {
            $this->db = Database::getInstance();
        } catch (Exception $e) {
            $this->sendError('Erreur de connexion à la base de données', 500, $e->getMessage());
        }
    }
    
    /**
     * Point d'entrée principal de l'API
     */
    public function handleRequest()
    {
        $method = $_SERVER['REQUEST_METHOD'];
        $path = parse_url($_SERVER['REQUEST_URI'], PHP_URL_PATH);
        
        // Router simple
        if ($method === 'GET') {
            if (strpos($path, '/hierarchy') !== false) {
                $this->getHierarchy();
            } elseif (strpos($path, '/sous-actions') !== false) {
                $this->getList();
            } else {
                $this->sendError('Endpoint non trouvé', 404);
            }
        } else {
            $this->sendError('Méthode non autorisée', 405);
        }
    }
    
    /**
     * Récupère la hiérarchie d'une sous-action
     */
    private function getHierarchy()
    {
        $code = $_GET['code'] ?? null;
        $id = $_GET['id'] ?? null;
        
        if (!$code && !$id) {
            $this->sendError('Veuillez fournir soit le code soit l\'ID de la sous-action', 400);
            return;
        }
        
        try {
            // Construire la requête pour récupérer la sous-action avec toute la hiérarchie
            $whereClause = $code ? 'sa.code = :search' : 'sa.id = :search';
            $searchValue = $code ?: $id;
            
            $sql = "
                SELECT 
                    -- Sous-action
                    sa.id as sous_action_id,
                    sa.code as sous_action_code,
                    sa.libelle as sous_action_libelle,
                    sa.description as sous_action_description,
                    sa.type as sous_action_type,
                    sa.taux_avancement as sous_action_taux,
                    sa.date_echeance as sous_action_date_echeance,
                    sa.date_realisation as sous_action_date_realisation,
                    sa.owner_id as sous_action_owner_id,
                    sa.created_at as sous_action_created_at,
                    sa.updated_at as sous_action_updated_at,
                    sa_owner.name as sous_action_owner_name,
                    
                    -- Action parente
                    a.id as action_id,
                    a.code as action_code,
                    a.libelle as action_libelle,
                    a.description as action_description,
                    a.owner_id as action_owner_id,
                    a_owner.name as action_owner_name,
                    
                    -- Objectif spécifique parent
                    ospec.id as objectif_specifique_id,
                    ospec.code as objectif_specifique_code,
                    ospec.libelle as objectif_specifique_libelle,
                    ospec.description as objectif_specifique_description,
                    ospec.owner_id as objectif_specifique_owner_id,
                    ospec_owner.name as objectif_specifique_owner_name,
                    
                    -- Objectif stratégique parent
                    ostrat.id as objectif_strategique_id,
                    ostrat.code as objectif_strategique_code,
                    ostrat.libelle as objectif_strategique_libelle,
                    ostrat.description as objectif_strategique_description,
                    ostrat.owner_id as objectif_strategique_owner_id,
                    ostrat_owner.name as objectif_strategique_owner_name,
                    
                    -- Pilier parent
                    p.id as pilier_id,
                    p.code as pilier_code,
                    p.libelle as pilier_libelle,
                    p.description as pilier_description,
                    p.owner_id as pilier_owner_id,
                    p.color as pilier_color,
                    p_owner.name as pilier_owner_name
                    
                FROM sous_actions sa
                LEFT JOIN users sa_owner ON sa.owner_id = sa_owner.id
                LEFT JOIN actions a ON sa.action_id = a.id
                LEFT JOIN users a_owner ON a.owner_id = a_owner.id
                LEFT JOIN objectif_specifiques ospec ON a.objectif_specifique_id = ospec.id
                LEFT JOIN users ospec_owner ON ospec.owner_id = ospec_owner.id
                LEFT JOIN objectif_strategiques ostrat ON ospec.objectif_strategique_id = ostrat.id
                LEFT JOIN users ostrat_owner ON ostrat.owner_id = ostrat_owner.id
                LEFT JOIN piliers p ON ostrat.pilier_id = p.id
                LEFT JOIN users p_owner ON p.owner_id = p_owner.id
                WHERE {$whereClause}
            ";
            
            $result = $this->db->fetchOne($sql, ['search' => $searchValue]);
            
            if (!$result) {
                $this->sendError('Sous-action non trouvée', 404);
                return;
            }
            
            // Construire la réponse
            $response = [
                'success' => true,
                'data' => [
                    'sous_action' => [
                        'id' => $result['sous_action_id'],
                        'code' => $result['sous_action_code'],
                        'libelle' => $result['sous_action_libelle'],
                        'description' => $result['sous_action_description'],
                        'type' => $result['sous_action_type'],
                        'taux_avancement' => $result['sous_action_taux'],
                        'date_echeance' => $result['sous_action_date_echeance'],
                        'date_realisation' => $result['sous_action_date_realisation'],
                        'owner_id' => $result['sous_action_owner_id'],
                        'owner_name' => $result['sous_action_owner_name'],
                        'created_at' => $result['sous_action_created_at'],
                        'updated_at' => $result['sous_action_updated_at']
                    ],
                    'action_parente' => $result['action_id'] ? [
                        'id' => $result['action_id'],
                        'code' => $result['action_code'],
                        'libelle' => $result['action_libelle'],
                        'description' => $result['action_description'],
                        'owner_id' => $result['action_owner_id'],
                        'owner_name' => $result['action_owner_name']
                    ] : null,
                    'objectif_specifique_parent' => $result['objectif_specifique_id'] ? [
                        'id' => $result['objectif_specifique_id'],
                        'code' => $result['objectif_specifique_code'],
                        'libelle' => $result['objectif_specifique_libelle'],
                        'description' => $result['objectif_specifique_description'],
                        'owner_id' => $result['objectif_specifique_owner_id'],
                        'owner_name' => $result['objectif_specifique_owner_name']
                    ] : null,
                    'objectif_strategique_parent' => $result['objectif_strategique_id'] ? [
                        'id' => $result['objectif_strategique_id'],
                        'code' => $result['objectif_strategique_code'],
                        'libelle' => $result['objectif_strategique_libelle'],
                        'description' => $result['objectif_strategique_description'],
                        'owner_id' => $result['objectif_strategique_owner_id'],
                        'owner_name' => $result['objectif_strategique_owner_name']
                    ] : null,
                    'pilier_parent' => $result['pilier_id'] ? [
                        'id' => $result['pilier_id'],
                        'code' => $result['pilier_code'],
                        'libelle' => $result['pilier_libelle'],
                        'description' => $result['pilier_description'],
                        'owner_id' => $result['pilier_owner_id'],
                        'owner_name' => $result['pilier_owner_name'],
                        'color' => $result['pilier_color']
                    ] : null
                ]
            ];
            
            $this->sendResponse($response);
            
        } catch (Exception $e) {
            $this->sendError('Erreur lors de la récupération des données', 500, $e->getMessage());
        }
    }
    
    /**
     * Récupère la liste des sous-actions avec pagination
     */
    private function getList()
    {
        $perPage = (int)($_GET['per_page'] ?? 15);
        $page = (int)($_GET['page'] ?? 1);
        
        // Limiter la pagination
        $perPage = max(1, min(100, $perPage));
        $page = max(1, $page);
        $offset = ($page - 1) * $perPage;
        
        try {
            // Compter le total
            $countSql = "SELECT COUNT(*) as total FROM sous_actions";
            $totalResult = $this->db->fetchOne($countSql);
            $total = $totalResult['total'];
            
            // Récupérer les données
            $sql = "
                SELECT 
                    sa.id,
                    sa.code,
                    sa.libelle,
                    sa.description,
                    sa.type,
                    sa.taux_avancement,
                    sa.date_echeance,
                    sa.date_realisation,
                    sa.action_id,
                    sa.owner_id,
                    sa.created_at,
                    sa.updated_at,
                    u.name as owner_name,
                    a.code as action_code,
                    a.libelle as action_libelle
                FROM sous_actions sa
                LEFT JOIN users u ON sa.owner_id = u.id
                LEFT JOIN actions a ON sa.action_id = a.id
                ORDER BY sa.created_at DESC
                LIMIT :limit OFFSET :offset
            ";
            
            $results = $this->db->fetchAll($sql, [
                'limit' => $perPage,
                'offset' => $offset
            ]);
            
            $response = [
                'success' => true,
                'data' => $results,
                'pagination' => [
                    'current_page' => $page,
                    'last_page' => ceil($total / $perPage),
                    'per_page' => $perPage,
                    'total' => $total
                ]
            ];
            
            $this->sendResponse($response);
            
        } catch (Exception $e) {
            $this->sendError('Erreur lors de la récupération des sous-actions', 500, $e->getMessage());
        }
    }
    
    /**
     * Envoie une réponse de succès
     */
    private function sendResponse($data)
    {
        http_response_code(200);
        echo json_encode($data, JSON_UNESCAPED_UNICODE | JSON_PRETTY_PRINT);
        exit();
    }
    
    /**
     * Envoie une réponse d'erreur
     */
    private function sendError($message, $code = 400, $details = null)
    {
        http_response_code($code);
        $response = [
            'success' => false,
            'message' => $message
        ];
        
        if ($details && $_ENV['APP_DEBUG'] ?? false) {
            $response['error'] = $details;
        }
        
        echo json_encode($response, JSON_UNESCAPED_UNICODE | JSON_PRETTY_PRINT);
        exit();
    }
}

// Exécution de l'API
try {
    $api = new SousActionAPI();
    $api->handleRequest();
} catch (Exception $e) {
    http_response_code(500);
    echo json_encode([
        'success' => false,
        'message' => 'Erreur interne du serveur',
        'error' => $e->getMessage()
    ], JSON_UNESCAPED_UNICODE | JSON_PRETTY_PRINT);
}
