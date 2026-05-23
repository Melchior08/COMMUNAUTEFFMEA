<?php
// FF MEA FRENCH - Exemple de configuration globale
// Renommez ce fichier en 'config.php' et complétez avec vos clés réelles

if (session_status() === PHP_SESSION_NONE) {
    session_start();
}

$site_url = "http://localhost/MENA%20FF";

// Configuration de Firebase (Copier depuis la console Firebase)
$firebase_config = [
    'apiKey' => 'VOTRE_API_KEY_FIREBASE',
    'authDomain' => 'votre-projet.firebaseapp.com',
    'projectId' => 'votre-projet-id',
    'storageBucket' => 'votre-projet.appspot.com',
    'messagingSenderId' => 'votre_sender_id',
    'appId' => 'votre_app_id'
];

// Configuration Cloudinary Public Cloud Name
$cloudinary_cloud_name = 'votre_cloud_name_cloudinary';

// Clés secrètes serveur (Anthropic & Resend)
$anthropic_api_key = 'votre_cle_api_anthropic';
$resend_api_key = 'votre_cle_api_resend';

// Paramètres par défaut
$site_settings = [
    'maintenance' => false,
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
