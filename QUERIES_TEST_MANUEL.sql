-- ============================================
-- REQUÊTES SQL POUR LES TESTS MANUELS
-- ============================================

-- ============================================
-- 1. TROUVER UN OBJECTIF SPÉCIFIQUE POUR TEST
-- ============================================

-- Trouver un OSP avec taux < 100% (pour test progression)
SELECT 
    osp.id AS osp_id,
    osp.code AS osp_code,
    osp.libelle AS osp_libelle,
    osp.taux_avancement AS taux_actuel,
    osp.owner_id AS osp_owner_id,
    u_osp.name AS osp_owner_name,
    u_osp.email AS osp_owner_email,
    os.id AS os_parent_id,
    os.code AS os_code,
    os.owner_id AS os_owner_id,
    u_os.name AS os_owner_name,
    u_os.email AS os_owner_email,
    p.id AS pilier_id,
    p.code AS pilier_code,
    p.owner_id AS pilier_owner_id,
    u_p.name AS pilier_owner_name,
    u_p.email AS pilier_owner_email
FROM objectif_specifiques osp
LEFT JOIN users u_osp ON u_osp.id = osp.owner_id
LEFT JOIN objectif_strategiques os ON os.id = osp.objectif_strategique_id
LEFT JOIN users u_os ON u_os.id = os.owner_id
LEFT JOIN piliers p ON p.id = os.pilier_id
LEFT JOIN users u_p ON u_p.id = p.owner_id
WHERE osp.taux_avancement < 100
LIMIT 5;

-- ============================================
-- 2. TROUVER UN OSP À 100% POUR VALIDATION
-- ============================================

-- Trouver un OSP à 100% sans validation en cours
SELECT 
    osp.id AS osp_id,
    osp.code AS osp_code,
    osp.libelle AS osp_libelle,
    osp.taux_avancement,
    osp.owner_id AS osp_owner_id,
    u_osp.name AS osp_owner_name,
    u_osp.email AS osp_owner_email,
    os.id AS os_parent_id,
    os.code AS os_code,
    os.owner_id AS os_owner_id,
    u_os.name AS os_owner_name,
    u_os.email AS os_owner_email,
    CASE 
        WHEN EXISTS (
            SELECT 1 FROM validations v 
            WHERE v.element_type = 'objectif_specifique' 
            AND v.element_id = osp.id 
            AND v.status = 'pending'
        ) THEN 'VALIDATION_EN_COURS'
        ELSE 'PAS_DE_VALIDATION'
    END AS statut_validation
FROM objectif_specifiques osp
LEFT JOIN users u_osp ON u_osp.id = osp.owner_id
LEFT JOIN objectif_strategiques os ON os.id = osp.objectif_strategique_id
LEFT JOIN users u_os ON u_os.id = os.owner_id
WHERE osp.taux_avancement = 100
LIMIT 5;

-- ============================================
-- 3. VOIR LES VALIDATIONS EN COURS
-- ============================================

SELECT 
    v.id AS validation_id,
    v.element_type,
    v.element_id,
    v.status,
    v.requested_at,
    v.expires_at,
    v.requested_by,
    u_req.name AS demandeur_name,
    u_req.email AS demandeur_email,
    v.validated_by,
    u_val.name AS validateur_name,
    u_val.email AS validateur_email,
    CASE v.element_type
        WHEN 'objectif_specifique' THEN (
            SELECT CONCAT(osp.code, ' - ', osp.libelle)
            FROM objectif_specifiques osp
            WHERE osp.id = v.element_id
        )
        WHEN 'objectif_strategique' THEN (
            SELECT CONCAT(os.code, ' - ', os.libelle)
            FROM objectif_strategiques os
            WHERE os.id = v.element_id
        )
        WHEN 'pilier' THEN (
            SELECT CONCAT(p.code, ' - ', p.libelle)
            FROM piliers p
            WHERE p.id = v.element_id
        )
    END AS element_label
FROM validations v
LEFT JOIN users u_req ON u_req.id = v.requested_by
LEFT JOIN users u_val ON u_val.id = v.validated_by
WHERE v.status = 'pending'
ORDER BY v.created_at DESC;

-- ============================================
-- 4. TROUVER LES VALIDATEURS POUR UN OSP
-- ============================================

-- Pour un OSP donné (remplacer X par l'ID de l'OSP)
SET @osp_id = 1; -- ⚠️ REMPLACER PAR L'ID RÉEL

SELECT 
    'Owner OS Parent' AS role,
    u.id AS user_id,
    u.name AS user_name,
    u.email AS user_email
FROM users u
JOIN objectif_strategiques os ON os.owner_id = u.id
JOIN objectif_specifiques osp ON osp.objectif_strategique_id = os.id
WHERE osp.id = @osp_id

UNION ALL

SELECT 
    'Owner Pilier Parent' AS role,
    u.id AS user_id,
    u.name AS user_name,
    u.email AS user_email
FROM users u
JOIN piliers p ON p.owner_id = u.id
JOIN objectif_strategiques os ON os.pilier_id = p.id
JOIN objectif_specifiques osp ON osp.objectif_strategique_id = os.id
WHERE osp.id = @osp_id;

-- ============================================
-- 5. VOIR LES UTILISATEURS ET LEURS PRÉFÉRENCES
-- ============================================

SELECT 
    id,
    name,
    email,
    email_progression_notifications AS prog_notif,
    email_validation_requests AS valid_requests,
    email_validation_results AS valid_results,
    email_weekly_reporting_reminders AS reporting_reminders,
    CASE 
        WHEN email IS NULL OR email = '' THEN '❌ PAS D\'EMAIL'
        ELSE '✅ EMAIL OK'
    END AS statut_email
FROM users
ORDER BY name;

-- ============================================
-- 6. TROUVER LES UTILISATEURS AVEC REPORTINGS MANQUANTS
-- ============================================

-- Cette requête nécessite de connaître la semaine en cours
-- Utiliser plutôt l'interface ou la commande artisan

SELECT 
    u.id,
    u.name,
    u.email,
    COUNT(r.id) AS nb_reportings_existants
FROM users u
LEFT JOIN reportings r ON r.user_id = u.id
WHERE u.email IS NOT NULL 
  AND u.email != ''
GROUP BY u.id, u.name, u.email
ORDER BY nb_reportings_existants ASC
LIMIT 10;

-- ============================================
-- 7. VÉRIFIER LA HIÉRARCHIE COMPLÈTE D'UN OSP
-- ============================================

-- Pour un OSP donné (remplacer X par l'ID de l'OSP)
SET @osp_id = 1; -- ⚠️ REMPLACER PAR L'ID RÉEL

SELECT 
    'OSP' AS niveau,
    osp.id AS element_id,
    osp.code AS code,
    osp.libelle AS libelle,
    osp.taux_avancement AS taux,
    u_osp.name AS owner_name,
    u_osp.email AS owner_email
FROM objectif_specifiques osp
LEFT JOIN users u_osp ON u_osp.id = osp.owner_id
WHERE osp.id = @osp_id

UNION ALL

SELECT 
    'OS Parent' AS niveau,
    os.id AS element_id,
    os.code AS code,
    os.libelle AS libelle,
    NULL AS taux,
    u_os.name AS owner_name,
    u_os.email AS owner_email
FROM objectif_specifiques osp
JOIN objectif_strategiques os ON os.id = osp.objectif_strategique_id
LEFT JOIN users u_os ON u_os.id = os.owner_id
WHERE osp.id = @osp_id

UNION ALL

SELECT 
    'Pilier Parent' AS niveau,
    p.id AS element_id,
    p.code AS code,
    p.libelle AS libelle,
    NULL AS taux,
    u_p.name AS owner_name,
    u_p.email AS owner_email
FROM objectif_specifiques osp
JOIN objectif_strategiques os ON os.id = osp.objectif_strategique_id
JOIN piliers p ON p.id = os.pilier_id
LEFT JOIN users u_p ON u_p.id = p.owner_id
WHERE osp.id = @osp_id;

-- ============================================
-- 8. NETTOYER LES VALIDATIONS DE TEST
-- ============================================

-- ⚠️ ATTENTION : Supprime les validations en cours
-- Utiliser uniquement pour nettoyer après les tests

-- Voir d'abord ce qui sera supprimé
SELECT * FROM validations WHERE status = 'pending';

-- Puis supprimer (décommenter pour exécuter)
-- DELETE FROM validations WHERE status = 'pending' AND created_at < DATE_SUB(NOW(), INTERVAL 1 DAY);

-- ============================================
-- 9. COMPTER LES EMAILS PAR TYPE (si table logs)
-- ============================================

-- Si tu as une table de logs d'emails
-- SELECT 
--     DATE(created_at) AS date,
--     type,
--     COUNT(*) AS nb_emails
-- FROM email_logs
-- WHERE created_at >= DATE_SUB(NOW(), INTERVAL 7 DAY)
-- GROUP BY DATE(created_at), type
-- ORDER BY date DESC;

-- ============================================
-- 10. TROUVER LES ADMINS GÉNÉRAUX
-- ============================================

SELECT 
    u.id,
    u.name,
    u.email
FROM users u
JOIN role_user ru ON ru.user_id = u.id
JOIN roles r ON r.id = ru.role_id
WHERE r.nom = 'admin_general';

-- ============================================
-- FIN DES REQUÊTES
-- ============================================
