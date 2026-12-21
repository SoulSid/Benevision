<?php
/**
 * Configuration — copiez ce fichier en "config.php" et renseignez vos identifiants.
 * (config.php est ignoré par git et protégé par .htaccess)
 */

// --- Base de données (fournie par votre hébergeur) ---
define('DB_HOST', 'localhost');
define('DB_NAME', 'benevision');
define('DB_USER', 'root');
define('DB_PASS', '');
define('DB_CHARSET', 'utf8mb4');

// --- URL de base du site ---
// Laissez '' si le site est à la racine du domaine (https://benevision.sn/).
// Mettez '/sous-dossier' si installé dans un sous-dossier.
define('BASE_PATH', '');

// --- Identité du site (valeurs par défaut, surchargées par les Réglages en admin) ---
define('SITE_NAME', 'Bene Vision');
define('SITE_TAGLINE', 'Photographe & studio créatif — Dakar');

// --- Sécurité ---
// Changez cette chaîne par une valeur aléatoire longue lors de l'installation.
define('APP_SECRET', 'changez-moi-avec-une-chaine-aleatoire-longue');

// --- Fuseau horaire ---
date_default_timezone_set('Africa/Dakar');

// --- Environnement : 'prod' masque les erreurs, 'dev' les affiche ---
define('APP_ENV', 'prod');
