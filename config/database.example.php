<?php
/**
 * Configuration de la base de données - Exemple
 * Copiez ce fichier vers database.php et modifiez les paramètres
 */

return [
    'host' => 'localhost',
    'port' => '3306',
    'database' => 'stratelia_db', // Remplacez par le nom de votre base de données
    'username' => 'root', // Remplacez par votre nom d'utilisateur
    'password' => '', // Remplacez par votre mot de passe
    'charset' => 'utf8mb4',
    'options' => [
        PDO::ATTR_ERRMODE => PDO::ERRMODE_EXCEPTION,
        PDO::ATTR_DEFAULT_FETCH_MODE => PDO::FETCH_ASSOC,
        PDO::ATTR_EMULATE_PREPARES => false,
    ]
];
