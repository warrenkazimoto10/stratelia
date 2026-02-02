<?php

namespace App\Services;

use App\Models\Notification;
use App\Models\User;
use App\Models\Pilier;
use App\Models\ObjectifStrategique;
use App\Models\ObjectifSpecifique;
use Illuminate\Support\Facades\Log;
use Illuminate\Support\Facades\Mail;
use Carbon\Carbon;
use App\Mail\ProgressionUpdatedMail;

class NotificationService
{
    /**
     * Créer une notification de changement d'avancement
     */
    public function notifyAvancementChange($elementType, $elementId, $oldValue, $newValue, $element = null)
    {
        try {
            // Récupérer les utilisateurs concernés selon le type d'élément
            $users = $this->getUsersForElement($elementType, $elementId, $element);
            $element = $element ?: $this->getElement($elementType, $elementId);
            $elementName = $this->getElementLabel($elementType, $element);
            
            // ✅ NOUVEAU : Envoyer un email UNIQUEMENT si l'objectif passe à 100%
            $shouldSendEmail = ($newValue >= 100.0 && $oldValue < 100.0);
            
            foreach ($users as $user) {
                Notification::createAvancementChange(
                    $user->id,
                    $elementType,
                    $elementId,
                    $oldValue,
                    $newValue,
                    $elementName
                );

                // Envoyer un email UNIQUEMENT si l'objectif passe à 100%
                if ($shouldSendEmail && !empty($user->email) && ($user->email_progression_notifications ?? true)) {
                    try {
                        Mail::to($user->email)
                            ->queue(new ProgressionUpdatedMail(
                                $elementType,
                                $element,
                                (float) $oldValue,
                                (float) $newValue,
                                $user
                            ));
                    } catch (\Exception $mailException) {
                        Log::warning('Erreur lors de l\'envoi de l\'email de progression', [
                            'user_id' => $user->id,
                            'element_type' => $elementType,
                            'element_id' => $elementId,
                            'error' => $mailException->getMessage(),
                        ]);
                    }
                }
            }
            
            Log::info("Notification d'avancement créée pour {$elementType} #{$elementId}" . ($shouldSendEmail ? " - Email envoyé (100%)" : " - Pas d'email (<100%)"));
        } catch (\Exception $e) {
            Log::error("Erreur lors de la création de notification d'avancement: " . $e->getMessage());
        }
    }

    /**
     * Créer une notification d'échéance approchante
     */
    public function notifyEcheanceApproche($elementType, $elementId, $daysLeft, $element = null)
    {
        try {
            $users = $this->getUsersForElement($elementType, $elementId, $element);
            $element = $element ?: $this->getElement($elementType, $elementId);
            $elementName = $this->getElementLabel($elementType, $element);
            
            foreach ($users as $user) {
                Notification::createEcheanceApproche(
                    $user->id,
                    $elementType,
                    $elementId,
                    $daysLeft,
                    $elementName
                );
            }
            
            Log::info("Notification d'échéance approchante créée pour {$elementType} #{$elementId}");
        } catch (\Exception $e) {
            Log::error("Erreur lors de la création de notification d'échéance: " . $e->getMessage());
        }
    }

    /**
     * Créer une notification de délai dépassé
     */
    public function notifyDelaiDepasse($elementType, $elementId, $daysLate, $element = null)
    {
        try {
            $users = $this->getUsersForElement($elementType, $elementId, $element);
            $element = $element ?: $this->getElement($elementType, $elementId);
            $elementName = $this->getElementLabel($elementType, $element);
            
            foreach ($users as $user) {
                Notification::createDelaiDepasse(
                    $user->id,
                    $elementType,
                    $elementId,
                    $daysLate,
                    $elementName
                );
            }
            
            Log::info("Notification de délai dépassé créée pour {$elementType} #{$elementId}");
        } catch (\Exception $e) {
            Log::error("Erreur lors de la création de notification de délai: " . $e->getMessage());
        }
    }

    /**
     * Créer une notification de nouveau commentaire
     */
    public function notifyCommentNew($elementType, $elementId, $commentAuthor, $element = null)
    {
        try {
            $users = $this->getUsersForElement($elementType, $elementId, $element);
            $element = $element ?: $this->getElement($elementType, $elementId);
            $elementName = $this->getElementLabel($elementType, $element);
            
            foreach ($users as $user) {
                // Ne pas notifier l'auteur du commentaire
                if ($user->id !== $commentAuthor) {
                    Notification::createCommentNew(
                        $user->id,
                        $elementType,
                        $elementId,
                        $commentAuthor,
                        $elementName
                    );
                }
            }
            
            Log::info("Notification de commentaire créée pour {$elementType} #{$elementId}");
        } catch (\Exception $e) {
            Log::error("Erreur lors de la création de notification de commentaire: " . $e->getMessage());
        }
    }

    /**
     * Créer une notification de validation requise
     */
    public function notifyValidationRequired($elementType, $elementId, $requestedBy, $element = null)
    {
        try {
            $users = $this->getUsersForValidation($elementType, $elementId, $element);
            $element = $element ?: $this->getElement($elementType, $elementId);
            $elementName = $this->getElementLabel($elementType, $element);
            
            foreach ($users as $user) {
                Notification::createValidationRequired(
                    $user->id,
                    $elementType,
                    $elementId,
                    $requestedBy,
                    $elementName
                );
            }
            
            Log::info("Notification de validation requise créée pour {$elementType} #{$elementId}");
        } catch (\Exception $e) {
            Log::error("Erreur lors de la création de notification de validation: " . $e->getMessage());
        }
    }

    /**
     * Récupérer les utilisateurs concernés par un élément
     */
    private function getUsersForElement($elementType, $elementId, $element = null)
    {
        $users = collect();
        
        if (!$element) {
            $element = $this->getElement($elementType, $elementId);
        }
        
        if (!$element) {
            return $users;
        }

        switch ($elementType) {
            case 'pilier':
                // Owner du pilier + admin général
                if ($element->owner) {
                    $users->push($element->owner);
                }
                // Récupérer les admins généraux via la méthode isAdminGeneral
                $allUsers = User::all();
                $adminUsers = $allUsers->filter(function($user) {
                    return method_exists($user, 'isAdminGeneral') && $user->isAdminGeneral();
                });
                $users = $users->merge($adminUsers);
                break;
                
            case 'objectif_strategique':
                // Owner de l'OS + owner du pilier + admin général
                if ($element->owner) {
                    $users->push($element->owner);
                }
                if ($element->pilier && $element->pilier->owner) {
                    $users->push($element->pilier->owner);
                }
                // Récupérer les admins généraux via la méthode isAdminGeneral
                $allUsers = User::all();
                $adminUsers = $allUsers->filter(function($user) {
                    return method_exists($user, 'isAdminGeneral') && $user->isAdminGeneral();
                });
                $users = $users->merge($adminUsers);
                break;
                
            case 'objectif_specifique':
                // Owner de l'OSpec + owner de l'OS + owner du pilier + admin général
                if ($element->owner) {
                    $users->push($element->owner);
                }
                if ($element->objectifStrategique && $element->objectifStrategique->owner) {
                    $users->push($element->objectifStrategique->owner);
                }
                if ($element->objectifStrategique && $element->objectifStrategique->pilier && $element->objectifStrategique->pilier->owner) {
                    $users->push($element->objectifStrategique->pilier->owner);
                }
                // Récupérer les admins généraux via la méthode isAdminGeneral
                $allUsers = User::all();
                $adminUsers = $allUsers->filter(function($user) {
                    return method_exists($user, 'isAdminGeneral') && $user->isAdminGeneral();
                });
                $users = $users->merge($adminUsers);
                break;
                
        }
        
        return $users->unique('id');
    }

    /**
     * Récupérer les utilisateurs pour validation
     */
    private function getUsersForValidation($elementType, $elementId, $element = null)
    {
        // Pour la validation, on notifie les niveaux supérieurs
        return $this->getUsersForElement($elementType, $elementId, $element);
    }

    /**
     * Récupérer un élément par type et ID
     */
    private function getElement($elementType, $elementId)
    {
        return match($elementType) {
            'pilier' => Pilier::find($elementId),
            'objectif_strategique' => ObjectifStrategique::with(['pilier.owner'])->find($elementId),
            'objectif_specifique' => ObjectifSpecifique::with(['objectifStrategique.pilier.owner', 'objectifStrategique.owner'])->find($elementId),
            default => null
        };
    }

    /**
     * Obtenir un libellé lisible pour un élément
     */
    private function getElementLabel(string $elementType, $element = null): ?string
    {
        if (!$element) {
            return null;
        }

        if ($element instanceof Pilier) {
            return trim(($element->code ?? '') . ' ' . ($element->libelle ?? 'Pilier'));
        }

        if ($element instanceof ObjectifStrategique) {
            return trim(($element->code_complet ?? $element->code ?? '') . ' ' . ($element->libelle ?? 'Objectif stratégique'));
        }

        if ($element instanceof ObjectifSpecifique) {
            // Pour un OSP, on veut voir le code complet + libellé
            $code = method_exists($element, 'getCodeCompletAttribute')
                ? $element->code_complet
                : ($element->code ?? '');
            return trim($code . ' ' . ($element->libelle ?? 'Objectif spécifique'));
        }

        return null;
    }

    /**
     * Marquer une notification comme lue
     */
    public function markAsRead($notificationId, $userId)
    {
        $notification = Notification::where('id', $notificationId)
            ->where('user_id', $userId)
            ->first();
            
        if ($notification) {
            $notification->markAsRead();
            return true;
        }
        
        return false;
    }

    /**
     * Marquer toutes les notifications comme lues
     */
    public function markAllAsRead($userId)
    {
        return Notification::where('user_id', $userId)
            ->whereNull('read_at')
            ->update(['read_at' => Carbon::now()]);
    }

    /**
     * Supprimer une notification
     */
    public function deleteNotification($notificationId, $userId)
    {
        return Notification::where('id', $notificationId)
            ->where('user_id', $userId)
            ->delete();
    }

    /**
     * Récupérer les notifications d'un utilisateur
     */
    public function getUserNotifications($userId, $limit = 50, $unreadOnly = false)
    {
        $query = Notification::where('user_id', $userId)
            ->orderBy('created_at', 'desc');
            
        if ($unreadOnly) {
            $query->unread();
        }
        
        return $query->limit($limit)->get();
    }

    /**
     * Compter les notifications non lues d'un utilisateur
     */
    public function getUnreadCount($userId)
    {
        return Notification::where('user_id', $userId)
            ->whereNull('read_at')
            ->count();
    }

    /**
     * Vérifier les échéances approchantes (à exécuter via une tâche cron)
     */
    public function checkEcheancesApprochantes()
    {
        // Vérifier les objectifs spécifiques avec échéance dans les 7 prochains jours
        $objectifsSpecifiques = ObjectifSpecifique::whereNotNull('date_echeance')
            ->where('date_echeance', '>=', Carbon::now())
            ->where('date_echeance', '<=', Carbon::now()->addDays(7))
            ->whereNull('date_realisation')
            ->get();

        foreach ($objectifsSpecifiques as $objectifSpecifique) {
            $daysLeft = Carbon::now()->diffInDays($objectifSpecifique->date_echeance, false);
            
            if ($daysLeft >= 0 && $daysLeft <= 7) {
                $this->notifyEcheanceApproche('objectif_specifique', $objectifSpecifique->id, $daysLeft, $objectifSpecifique);
            }
        }
    }

    /**
     * Vérifier les délais dépassés (à exécuter via une tâche cron)
     */
    public function checkDelaisDepasses()
    {
        // Vérifier les objectifs spécifiques avec échéance dépassée
        $objectifsSpecifiques = ObjectifSpecifique::whereNotNull('date_echeance')
            ->where('date_echeance', '<', Carbon::now())
            ->whereNull('date_realisation')
            ->get();

        foreach ($objectifsSpecifiques as $objectifSpecifique) {
            $daysLate = Carbon::now()->diffInDays($objectifSpecifique->date_echeance, false);
            
            if ($daysLate > 0) {
                $this->notifyDelaiDepasse('objectif_specifique', $objectifSpecifique->id, abs($daysLate), $objectifSpecifique);
            }
        }
    }
    
    /**
     * Méthode générique pour envoyer des notifications
     */
    public function sendNotification($userId, $type, $title, $message, $data = [])
    {
        try {
            Notification::create([
                'user_id' => $userId,
                'type' => $type,
                'title' => $title,
                'message' => $message,
                'data' => $data,
                'read_at' => null,
                'created_at' => now()
            ]);
            
            Log::info("Notification envoyée avec succès", [
                'user_id' => $userId,
                'type' => $type,
                'title' => $title
            ]);
            
            return true;
        } catch (\Exception $e) {
            Log::error("Erreur lors de l'envoi de la notification", [
                'error' => $e->getMessage(),
                'user_id' => $userId,
                'type' => $type
            ]);
            
            return false;
        }
    }
}
