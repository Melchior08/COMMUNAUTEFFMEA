<?php
// FF MEA FRENCH - Configuration globale du site

// Démarrer la session PHP si elle n'est pas déjà démarrée
if (session_status() === PHP_SESSION_NONE) {
    session_start();
}

// Détection du protocole et de l'hôte pour l'URL du site
$protocol = (!empty($_SERVER['HTTPS']) && $_SERVER['HTTPS'] !== 'off' || $_SERVER['SERVER_PORT'] == 443) ? "https://" : "http://";
$host = $_SERVER['HTTP_HOST'] ?? 'localhost';
$site_url = $protocol . $host . "/MENA%20FF";

// Chargement des variables d'environnement à partir d'un fichier .env s'il existe
$env_vars = [];
if (file_exists(__DIR__ . '/.env')) {
    $lines = file(__DIR__ . '/.env', FILE_IGNORE_NEW_LINES | FILE_SKIP_EMPTY_LINES);
    foreach ($lines as $line) {
        if (strpos(trim($line), '#') === 0) continue;
        list($name, $value) = explode('=', $line, 2);
        $env_vars[trim($name)] = trim($value);
    }
} elseif (file_exists(__DIR__ . '/.env.local')) {
    $lines = file(__DIR__ . '/.env.local', FILE_IGNORE_NEW_LINES | FILE_SKIP_EMPTY_LINES);
    foreach ($lines as $line) {
        if (strpos(trim($line), '#') === 0) continue;
        list($name, $value) = explode('=', $line, 2);
        $env_vars[trim($name)] = trim($value);
    }
}

// Helper pour récupérer une config (avec fallback sur les constantes ou variables d'environnement)
function get_config($key, $default = '') {
    global $env_vars;
    if (isset($env_vars[$key])) {
        return $env_vars[$key];
    }
    if (getenv($key) !== false) {
        return getenv($key);
    }
    return $default;
}

// Configuration de Firebase
$firebase_config = [
    'apiKey' => get_config('NEXT_PUBLIC_FIREBASE_API_KEY', 'AIzaSyB_DNJP6sG1175d_l5zZb9cBxCn8TJRLlU'),
    'authDomain' => get_config('NEXT_PUBLIC_FIREBASE_AUTH_DOMAIN', 'ffmena.firebaseapp.com'),
    'projectId' => get_config('NEXT_PUBLIC_FIREBASE_PROJECT_ID', 'ffmena'),
    'storageBucket' => get_config('NEXT_PUBLIC_FIREBASE_STORAGE_BUCKET', 'ffmena.firebasestorage.app'),
    'messagingSenderId' => get_config('NEXT_PUBLIC_FIREBASE_MESSAGING_SENDER_ID', '997121393381'),
    'appId' => get_config('NEXT_PUBLIC_FIREBASE_APP_ID', '1:997121393381:web:4bd673c32333e5559e0a0c'),
    'measurementId' => get_config('NEXT_PUBLIC_FIREBASE_MEASUREMENT_ID', 'G-90P2MHBLX6')
];

// Configuration Cloudinary
$cloudinary_cloud_name = get_config('NEXT_PUBLIC_CLOUDINARY_CLOUD_NAME', 'YOUR_CLOUDINARY_CLOUD_NAME');

// Clés secrètes serveur (Anthropic & Resend)
$anthropic_api_key = get_config('ANTHROPIC_API_KEY', '');
$resend_api_key = get_config('RESEND_API_KEY', '');

// Options du site par défaut (peuvent être écrasées en BDD via Firestore)
$site_settings = [
    'maintenance' => false, // Passer à true pour activer le mode maintenance
    'title' => 'FF MEA FRENCH - Communauté Officielle Free Fire',
    'stats_hero' => [
        'membres' => '40K+',
        'guildes' => '60+',
        'tournois' => '120+',
        'pays' => '15+',
    ],
    'socials' => [
        'discord' => 'https://discord.gg/ffmeafrench',
        'facebook' => 'https://facebook.com/ffmeafrench',
        'whatsapp' => 'https://chat.whatsapp.com/ffmeafrench',
        'tiktok' => 'https://tiktok.com/@ffmeafrench'
    ]
];
?>
