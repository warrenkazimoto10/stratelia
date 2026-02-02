<?php

namespace App\Services;

use App\Models\AuditLog;
use App\Models\Pilier;
use App\Models\ObjectifStrategique;
use App\Models\ObjectifSpecifique;
use Carbon\Carbon;

class ActivityLogFormatterService
{
    /**
     * Templates pour augmentation de progression (10-15 variantes)
     */
    private static array $progressionIncreaseTemplates = [
        "Le {date} j'ai modifié la progression de l'objectif {code} {libelle} de {old_value}% à {new_value}%",
        "Le {date} j'ai ajusté le taux d'avancement de {code} {libelle} de {old_value}% à {new_value}%",
        "Le {date} j'ai fait passer la progression de l'OSP {code} de {old_value}% à {new_value}%",
        "Le {date} j'ai mis à jour l'avancement de {code} {libelle} de {old_value}% à {new_value}%",
        "Le {date} j'ai augmenté le pourcentage de progression de {code} de {old_value}% à {new_value}%",
        "Le {date} j'ai porté la progression de l'objectif {code} {libelle} de {old_value}% à {new_value}%",
        "Le {date} j'ai fait progresser {code} {libelle} de {old_value}% à {new_value}%",
        "Le {date} j'ai relevé le niveau d'avancement de {code} de {old_value}% à {new_value}%",
        "Le {date} j'ai fait évoluer la progression de l'OSP {code} {libelle} de {old_value}% à {new_value}%",
        "Le {date} j'ai amélioré le taux d'avancement de {code} de {old_value}% à {new_value}%",
        "Le {date} j'ai poussé la progression de l'objectif {code} {libelle} de {old_value}% à {new_value}%",
        "Le {date} j'ai fait monter l'avancement de {code} de {old_value}% à {new_value}%",
        "Le {date} j'ai augmenté la progression de l'OSP {code} {libelle} de {old_value}% à {new_value}%",
        "Le {date} j'ai haussé le pourcentage de {code} de {old_value}% à {new_value}%",
        "Le {date} j'ai fait grimper la progression de l'objectif {code} {libelle} de {old_value}% à {new_value}%",
    ];

    /**
     * Templates pour diminution de progression (10-15 variantes)
     */
    private static array $progressionDecreaseTemplates = [
        "Le {date} j'ai diminué la progression de l'OSP {code} {libelle} de {old_value}% à {new_value}%. La raison était que {raison}",
        "Le {date} j'ai réduit le taux d'avancement de {code} {libelle} de {old_value}% à {new_value}% car {raison}",
        "Le {date} j'ai fait baisser la progression de l'objectif {code} de {old_value}% à {new_value}% pour la raison suivante : {raison}",
        "Le {date} j'ai rétrogradé la progression de l'OSP {code} {libelle} de {old_value}% à {new_value}%. En effet, {raison}",
        "Le {date} j'ai abaissé le pourcentage de progression de {code} de {old_value}% à {new_value}% puisque {raison}",
        "Le {date} j'ai réduit l'avancement de l'objectif {code} {libelle} de {old_value}% à {new_value}% car la raison suivante m'a poussé à le faire : {raison}",
        "Le {date} j'ai fait reculer la progression de {code} de {old_value}% à {new_value}% étant donné que {raison}",
        "Le {date} j'ai diminué le niveau d'avancement de l'OSP {code} {libelle} de {old_value}% à {new_value}% car {raison}",
        "Le {date} j'ai rétrogradé le taux de progression de {code} de {old_value}% à {new_value}% pour la raison suivante : {raison}",
        "Le {date} j'ai abaissé l'avancement de l'objectif {code} {libelle} de {old_value}% à {new_value}% en raison de : {raison}",
        "Le {date} j'ai réduit la progression de l'OSP {code} de {old_value}% à {new_value}% parce que {raison}",
        "Le {date} j'ai fait descendre le pourcentage de {code} {libelle} de {old_value}% à {new_value}% car {raison}",
        "Le {date} j'ai diminué l'avancement de l'objectif {code} de {old_value}% à {new_value}% étant donné que {raison}",
        "Le {date} j'ai baissé la progression de l'OSP {code} {libelle} de {old_value}% à {new_value}% pour cette raison : {raison}",
        "Le {date} j'ai fait rétrograder le taux d'avancement de {code} de {old_value}% à {new_value}% car {raison}",
    ];

    /**
     * Templates pour validation à 100% (10-15 variantes)
     */
    private static array $validation100Templates = [
        "Le {date} j'ai mis la progression de l'OSP {code} {libelle} à 100% et je suis en attente de validation",
        "Le {date} j'ai porté l'avancement de {code} à 100% et une validation est requise",
        "Le {date} j'ai atteint 100% de progression sur {code} {libelle} et je dois attendre la validation",
        "Le {date} j'ai complété à 100% la progression de l'OSP {code} et je suis en attente de validation",
        "Le {date} j'ai fait passer l'objectif {code} {libelle} à 100% et une validation est nécessaire",
        "Le {date} j'ai atteint 100% d'avancement sur {code} et je suis en cours de validation",
        "Le {date} j'ai finalisé la progression de l'OSP {code} {libelle} à 100% et j'attends la validation",
        "Le {date} j'ai porté le taux d'avancement de {code} à 100% et une validation est requise",
        "Le {date} j'ai complété l'avancement de l'objectif {code} {libelle} à 100% et je suis en attente de validation",
        "Le {date} j'ai terminé la progression de l'OSP {code} à 100% et une validation est nécessaire",
        "Le {date} j'ai poussé l'avancement de {code} {libelle} à 100% et je dois attendre la validation",
        "Le {date} j'ai finalisé à 100% la progression de l'OSP {code} et je suis en cours de validation",
        "Le {date} j'ai achevé l'avancement de l'objectif {code} {libelle} à 100% et une validation est requise",
        "Le {date} j'ai porté la progression de l'OSP {code} à 100% et je suis en attente de validation",
        "Le {date} j'ai complété le taux d'avancement de {code} {libelle} à 100% et une validation est nécessaire",
    ];

    /**
     * Templates pour création d'élément (10-15 variantes)
     */
    private static array $createTemplates = [
        "Le {date} j'ai créé l'objectif stratégique {code} {libelle}",
        "Le {date} j'ai ajouté l'objectif {code} {libelle}",
        "Le {date} j'ai mis en place l'objectif stratégique {code} {libelle}",
        "Le {date} j'ai instauré l'objectif {code} {libelle}",
        "Le {date} j'ai établi l'objectif stratégique {code} {libelle}",
        "Le {date} j'ai introduit l'objectif {code} {libelle}",
        "Le {date} j'ai fondé l'objectif stratégique {code} {libelle}",
        "Le {date} j'ai créé l'OSP {code} {libelle}",
        "Le {date} j'ai ajouté l'objectif spécifique {code} {libelle}",
        "Le {date} j'ai mis en place l'OSP {code} {libelle}",
        "Le {date} j'ai instauré l'objectif spécifique {code} {libelle}",
        "Le {date} j'ai établi l'OSP {code} {libelle}",
        "Le {date} j'ai introduit l'objectif spécifique {code} {libelle}",
        "Le {date} j'ai fondé l'OSP {code} {libelle}",
        "Le {date} j'ai créé le pilier {code} {libelle}",
    ];

    /**
     * Formater un log d'audit en français naturel
     */
    public static function formatLogDescription(AuditLog $log): string
    {
        Carbon::setLocale('fr');
        $carbonDate = Carbon::parse($log->created_at);
        $date = $carbonDate->translatedFormat('d F Y'); // Utiliser translatedFormat pour avoir les mois en français
        $element = self::getElement($log);
        $code = $element['code'] ?? '';
        $libelle = $element['libelle'] ?? '';
        $elementType = $element['type'] ?? '';

        // Si l'élément n'existe pas, essayer de créer une description plus précise avec les données disponibles
        if (empty($code)) {
            // Analyser les old_values/new_values pour extraire des informations
            if ($log->old_values && $log->new_values) {
                $oldValues = is_array($log->old_values) ? $log->old_values : json_decode($log->old_values, true);
                $newValues = is_array($log->new_values) ? $log->new_values : json_decode($log->new_values, true);
                
                // Modification de progression
                if (isset($oldValues['taux_avancement']) && isset($newValues['taux_avancement'])) {
                    $oldProgress = number_format((float)$oldValues['taux_avancement'], 0);
                    $newProgress = number_format((float)$newValues['taux_avancement'], 0);
                    
                    // Déterminer le type d'élément depuis model_type
                    $elementTypeLabel = self::getElementTypeLabel($log->model_type);
                    
                    if ((float)$newProgress < (float)$oldProgress) {
                        $raison = $log->raison ?? 'non spécifiée';
                        return "Le {$date} j'ai diminué la progression de {$elementTypeLabel} de {$oldProgress}% à {$newProgress}%. La raison était que {$raison}";
                    } elseif ($newProgress == 100 && isset($newValues['statut_validation']) && $newValues['statut_validation'] === 'en_attente') {
                        return "Le {$date} j'ai porté la progression de {$elementTypeLabel} à 100% et je suis en attente de validation";
                    } else {
                        return "Le {$date} j'ai modifié la progression de {$elementTypeLabel} de {$oldProgress}% à {$newProgress}%";
                    }
                }
                
                // Modification de libellé
                if (isset($oldValues['libelle']) && isset($newValues['libelle']) && $oldValues['libelle'] !== $newValues['libelle']) {
                    $elementTypeLabel = self::getElementTypeLabel($log->model_type);
                    return "Le {$date} j'ai modifié le libellé de {$elementTypeLabel} de \"{$oldValues['libelle']}\" à \"{$newValues['libelle']}\"";
                }
                
                // Modification de code
                if (isset($oldValues['code']) && isset($newValues['code']) && $oldValues['code'] !== $newValues['code']) {
                    $elementTypeLabel = self::getElementTypeLabel($log->model_type);
                    return "Le {$date} j'ai modifié le code de {$elementTypeLabel} de \"{$oldValues['code']}\" à \"{$newValues['code']}\"";
                }
            }
            
            // Analyser l'URL pour déterminer le type d'action
            if ($log->url) {
                $elementTypeLabel = self::getElementTypeLabel($log->model_type);
                
                if (strpos($log->url, 'update-taux-avancement') !== false || strpos($log->url, 'progression') !== false) {
                    return "Le {$date} j'ai modifié la progression de {$elementTypeLabel}";
                }
                
                if (strpos($log->url, 'create') !== false || $log->action === 'create') {
                    return "Le {$date} j'ai créé {$elementTypeLabel}";
                }
                
                if ($log->action === 'update') {
                    return "Le {$date} j'ai modifié {$elementTypeLabel}";
                }
            }
            
            // Analyser la description du log si elle contient des informations
            $description = $log->description ?? '';
            if (!empty($description) && $description !== 'action effectuée sur un élément') {
                // Extraire des informations de la description
                if (preg_match('/progression.*?(\d+(?:\.\d+)?).*?(\d+(?:\.\d+)?)/i', $description, $matches)) {
                    $oldProgress = number_format((float)$matches[1], 0);
                    $newProgress = number_format((float)$matches[2], 0);
                    $elementTypeLabel = self::getElementTypeLabel($log->model_type);
                    
                    if ((float)$newProgress < (float)$oldProgress) {
                        $raison = $log->raison ?? 'non spécifiée';
                        return "Le {$date} j'ai diminué la progression de {$elementTypeLabel} de {$oldProgress}% à {$newProgress}%. La raison était que {$raison}";
                    } else {
                        return "Le {$date} j'ai modifié la progression de {$elementTypeLabel} de {$oldProgress}% à {$newProgress}%";
                    }
                }
                
                // Si la description contient déjà des informations utiles, l'utiliser
                if (strlen($description) > 30 && !str_contains($description, 'action effectuée sur un élément')) {
                    return "Le {$date} {$description}";
                }
            }
            
            // En dernier recours, utiliser le type d'élément depuis model_type
            $elementTypeLabel = self::getElementTypeLabel($log->model_type);
            $actionLabel = $log->action === 'create' ? 'créé' : ($log->action === 'update' ? 'modifié' : 'effectué une action sur');
            
            return "Le {$date} j'ai {$actionLabel} {$elementTypeLabel}";
        }

        // Traitement selon le type d'action
        if ($log->action === 'create') {
            return self::formatCreate($date, $code, $libelle, $elementType);
        }

        // Analyser la description pour détecter les modifications de progression
        $description = $log->description ?? '';
        
        // Vérifier si la description contient des informations sur la progression
        if (preg_match('/progression.*?(\d+(?:\.\d+)?).*?(\d+(?:\.\d+)?)/i', $description, $matches)) {
            $oldProgress = number_format((float)$matches[1], 0);
            $newProgress = number_format((float)$matches[2], 0);
            
            // Validation à 100%
            if ($newProgress == 100 && (strpos(strtolower($description), 'validation') !== false || strpos(strtolower($description), 'en attente') !== false)) {
                return self::formatValidation100($date, $code, $libelle);
            }
            
            // Diminution
            if ((float)$newProgress < (float)$oldProgress) {
                $raison = $log->raison ?? 'non spécifiée';
                return self::formatProgressionDecrease($date, $code, $libelle, $oldProgress, $newProgress, $raison);
            }
            
            // Augmentation
            return self::formatProgressionIncrease($date, $code, $libelle, $oldProgress, $newProgress);
        }

        // Analyser old_values et new_values si présents
        if ($log->action === 'update' && $log->old_values && $log->new_values) {
            $oldValues = $log->old_values;
            $newValues = $log->new_values;

            // Modification de progression
            if (isset($oldValues['taux_avancement']) && isset($newValues['taux_avancement'])) {
                $oldProgress = number_format((float)$oldValues['taux_avancement'], 0);
                $newProgress = number_format((float)$newValues['taux_avancement'], 0);
                
                // Validation à 100% - vérifier plusieurs cas
                // Cas 1: nouvelle progression à 99% avec statut en_attente (passage à 100% en attente)
                if ($newProgress == 99 && isset($newValues['statut_validation']) && $newValues['statut_validation'] === 'en_attente') {
                    // L'ancienne progression était probablement 100% ou proche, mais on veut afficher le passage à 100%
                    return str_replace(['{code}', '{libelle}'], [$code, $libelle], "Le {$date} j'ai modifié la progression de l'objectif {code} {libelle} de {$oldProgress}% à 100% et je suis en attente de validation");
                }
                
                // Cas 2: nouvelle progression à 100% avec statut en_attente
                if ($newProgress == 100 && isset($newValues['statut_validation']) && $newValues['statut_validation'] === 'en_attente') {
                    return self::formatValidation100($date, $code, $libelle);
                }
                
                // Diminution
                if ((float)$newProgress < (float)$oldProgress) {
                    $raison = $log->raison ?? 'non spécifiée';
                    return self::formatProgressionDecrease($date, $code, $libelle, $oldProgress, $newProgress, $raison);
                }
                
                // Augmentation
                return self::formatProgressionIncrease($date, $code, $libelle, $oldProgress, $newProgress);
            }
            
            // Vérifier si c'est une modification de statut de validation
            if (isset($oldValues['statut_validation']) && isset($newValues['statut_validation'])) {
                if ($newValues['statut_validation'] === 'valide') {
                    return str_replace(['{code}', '{libelle}'], [$code, $libelle], "Le {$date} j'ai validé l'objectif {code} {libelle} à 100%");
                } elseif ($newValues['statut_validation'] === 'en_attente') {
                    return self::formatValidation100($date, $code, $libelle);
                }
            }
            
            // Autre modification - analyser l'URL pour comprendre le type
            if ($log->url) {
                if (strpos($log->url, 'update-taux-avancement') !== false || strpos($log->url, 'progression') !== false) {
                    // C'est une modification de progression mais sans les valeurs dans old/new
                    // Essayer d'extraire depuis la description
                    if (preg_match('/(\d+(?:\.\d+)?).*?(\d+(?:\.\d+)?)/', $description, $matches)) {
                        $oldProgress = number_format((float)$matches[1], 0);
                        $newProgress = number_format((float)$matches[2], 0);
                        if ((float)$newProgress < (float)$oldProgress) {
                            $raison = $log->raison ?? 'non spécifiée';
                            return self::formatProgressionDecrease($date, $code, $libelle, $oldProgress, $newProgress, $raison);
                        }
                        return self::formatProgressionIncrease($date, $code, $libelle, $oldProgress, $newProgress);
                    }
                    // Si pas de valeurs trouvées, vérifier dans new_values directement
                    if (isset($newValues['taux_avancement'])) {
                        $newProgress = number_format((float)$newValues['taux_avancement'], 0);
                        $oldProgress = isset($oldValues['taux_avancement']) ? number_format((float)$oldValues['taux_avancement'], 0) : '0';
                        if ((float)$newProgress < (float)$oldProgress) {
                            $raison = $log->raison ?? 'non spécifiée';
                            return self::formatProgressionDecrease($date, $code, $libelle, $oldProgress, $newProgress, $raison);
                        }
                        return self::formatProgressionIncrease($date, $code, $libelle, $oldProgress, $newProgress);
                    }
                    // Même si on n'a pas les valeurs, dire que c'est la progression qui a été modifiée
                    return str_replace(['{code}', '{libelle}'], [$code, $libelle], "Le {$date} j'ai modifié la progression de l'objectif {code} {libelle}");
                }
            }
        }
        
        // Vérifier aussi si l'URL contient des indices sur le type de modification (hors de la condition old_values/new_values)
        if ($log->url && $log->action === 'update') {
            if (strpos($log->url, 'update-taux-avancement') !== false || strpos($log->url, 'progression') !== false) {
                return str_replace(['{code}', '{libelle}'], [$code, $libelle], "Le {$date} j'ai modifié la progression de l'objectif {code} {libelle}");
            }
        }

        // Formatage générique pour les modifications
        if ($log->action === 'update') {
            return str_replace(['{code}', '{libelle}'], [$code, $libelle], "Le {$date} j'ai modifié l'objectif {code} {libelle}");
        }

        // Par défaut, retourner un message simple
        return str_replace(['{code}', '{libelle}'], [$code, $libelle], "Le {$date} action effectuée sur {code} {libelle}");
    }

    /**
     * Obtenir le label du type d'élément à partir du model_type
     */
    private static function getElementTypeLabel(?string $modelType): string
    {
        if (!$modelType) {
            return "un élément";
        }
        
        if ($modelType === Pilier::class || $modelType === 'App\Models\Pilier') {
            return "le pilier";
        } elseif ($modelType === ObjectifStrategique::class || $modelType === 'App\Models\ObjectifStrategique') {
            return "l'objectif stratégique";
        } elseif ($modelType === ObjectifSpecifique::class || $modelType === 'App\Models\ObjectifSpecifique') {
            return "l'objectif spécifique";
        }
        
        return "l'élément";
    }

    /**
     * Récupérer l'élément concerné par le log
     */
    private static function getElement(AuditLog $log): array
    {
        if ($log->model_type === Pilier::class) {
            $element = Pilier::find($log->model_id);
            if ($element) {
                return [
                    'type' => 'Pilier',
                    'code' => $element->code,
                    'libelle' => $element->libelle
                ];
            }
        } elseif ($log->model_type === ObjectifStrategique::class) {
            $element = ObjectifStrategique::with('pilier')->find($log->model_id);
            if ($element) {
                return [
                    'type' => 'Objectif Stratégique',
                    'code' => ($element->pilier ? $element->pilier->code . '.' : '') . $element->code,
                    'libelle' => $element->libelle
                ];
            }
        } elseif ($log->model_type === ObjectifSpecifique::class) {
            $element = ObjectifSpecifique::with('objectifStrategique.pilier')->find($log->model_id);
            if ($element) {
                return [
                    'type' => 'OSP',
                    'code' => $element->code_complet ?? $element->code,
                    'libelle' => $element->libelle
                ];
            }
        }

        return [];
    }

    /**
     * Formater une augmentation de progression
     */
    private static function formatProgressionIncrease(string $date, string $code, string $libelle, string $oldValue, string $newValue): string
    {
        $template = self::$progressionIncreaseTemplates[array_rand(self::$progressionIncreaseTemplates)];
        return str_replace(
            ['{date}', '{code}', '{libelle}', '{old_value}', '{new_value}'],
            [$date, $code, $libelle, $oldValue, $newValue],
            $template
        );
    }

    /**
     * Formater une diminution de progression
     */
    private static function formatProgressionDecrease(string $date, string $code, string $libelle, string $oldValue, string $newValue, string $raison): string
    {
        $template = self::$progressionDecreaseTemplates[array_rand(self::$progressionDecreaseTemplates)];
        return str_replace(
            ['{date}', '{code}', '{libelle}', '{old_value}', '{new_value}', '{raison}'],
            [$date, $code, $libelle, $oldValue, $newValue, $raison],
            $template
        );
    }

    /**
     * Formater une validation à 100%
     */
    private static function formatValidation100(string $date, string $code, string $libelle): string
    {
        $template = self::$validation100Templates[array_rand(self::$validation100Templates)];
        return str_replace(
            ['{date}', '{code}', '{libelle}'],
            [$date, $code, $libelle],
            $template
        );
    }

    /**
     * Formater une création
     */
    private static function formatCreate(string $date, string $code, string $libelle, string $elementType): string
    {
        $template = self::$createTemplates[array_rand(self::$createTemplates)];
        
        // Adapter le template selon le type d'élément
        if ($elementType === 'Pilier') {
            $template = str_replace('l\'objectif stratégique', 'le pilier', $template);
        } elseif ($elementType === 'OSP') {
            $template = str_replace('l\'objectif stratégique', 'l\'OSP', $template);
            $template = str_replace('l\'objectif', 'l\'OSP', $template);
        }
        
        return str_replace(
            ['{date}', '{code}', '{libelle}'],
            [$date, $code, $libelle],
            $template
        );
    }
}
