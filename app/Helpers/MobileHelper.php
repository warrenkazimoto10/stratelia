<?php

namespace App\Helpers;

class MobileHelper
{
    /**
     * Détecter si la requête vient d'un appareil mobile
     */
    public static function isMobile(): bool
    {
        $userAgent = request()->header('User-Agent', '');
        
        if (empty($userAgent)) {
            return false;
        }
        
        return preg_match('/Mobile|Android|iPhone|iPad|iPod|BlackBerry|IEMobile|Opera Mini/i', $userAgent) === 1;
    }
    
    /**
     * Détecter si c'est une tablette
     */
    public static function isTablet(): bool
    {
        $userAgent = request()->header('User-Agent', '');
        
        if (empty($userAgent)) {
            return false;
        }
        
        return preg_match('/iPad|Android(?!.*Mobile)|Tablet/i', $userAgent) === 1;
    }
    
    /**
     * Détecter si c'est un petit écran mobile (< 576px)
     */
    public static function isSmallMobile(): bool
    {
        // On ne peut pas détecter la taille d'écran côté serveur
        // Cette méthode sera utilisée côté client avec JavaScript
        return self::isMobile() && !self::isTablet();
    }
}
