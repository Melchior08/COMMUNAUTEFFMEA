<?php
require_once __DIR__ . '/../config.php';

// Accepter uniquement les requêtes POST
if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
    http_response_code(405);
    echo json_encode(['error' => 'Method not allowed']);
    exit;
}

$email = $_POST['email'] ?? '';
$pseudo = $_POST['pseudo'] ?? '';
$type = $_POST['type'] ?? 'welcome';
$tournament_name = $_POST['tournament'] ?? '';
$title = $_POST['title'] ?? '';
$message = $_POST['message'] ?? '';
$link = $_POST['link'] ?? '';
$uid = $_POST['uid'] ?? '';
$badge_name = $_POST['badge'] ?? '';
$verdict = $_POST['verdict'] ?? ''; // approved or rejected

if (empty($email)) {
    http_response_code(400);
    echo json_encode(['error' => 'Email obligatoire']);
    exit;
}

// 1. Vérification automatique de l'état de désabonnement via Firestore REST API (si UID fourni)
if (!empty($uid)) {
    $project_id = $firebase_config['projectId'] ?? 'ffmena';
    $url = "https://firestore.googleapis.com/v1/projects/{$project_id}/databases/(default)/documents/users/{$uid}";
    
    $ch = curl_init($url);
    curl_setopt($ch, CURLOPT_RETURNTRANSFER, true);
    curl_setopt($ch, CURLOPT_TIMEOUT, 3);
    $res = curl_exec($ch);
    $status = curl_getinfo($ch, CURLINFO_HTTP_CODE);
    curl_close($ch);
    
    if ($status === 200) {
        $json = json_decode($res, true);
        if (isset($json['fields']['emailNotifs']['booleanValue'])) {
            $emailNotifs = $json['fields']['emailNotifs']['booleanValue'];
            if ($emailNotifs === false) {
                echo json_encode(['success' => false, 'error' => 'Utilisateur désabonné des emails communautaires']);
                exit;
            }
        }
    }
}

// 2. Définir le sujet de l'email et le titre principal
$subject = "";
$main_title = "";
$body_text = "";
$cta_text = "";
$cta_url = "";

switch ($type) {
    case 'welcome':
        $subject = "👋 Bienvenue sur FF MEA FRENCH, " . htmlspecialchars($pseudo) . " !";
        $main_title = "BIENVENUE SUR FF MEA FRENCH";
        $body_text = "Salut <strong>" . htmlspecialchars($pseudo) . "</strong>,<br><br>
                      Bienvenue au sein de la plus grande plateforme communautaire Free Fire francophone d'Afrique et du Moyen-Orient ! Ton compte a été créé avec succès.<br><br>
                      Profite dès maintenant des tournois gratuits à prize pools, rejoins des guildes compétitives, échange avec des vendeurs certifiés et discute en temps réel avec notre intelligence artificielle Laura IA !";
        $cta_text = "Accéder à mon Profil";
        $cta_url = $site_url . "/profil.php";
        break;

    case 'tournament_reg':
        $subject = "🎮 Inscription Validée - " . htmlspecialchars($tournament_name);
        $main_title = "INSCRIPTION CONFIRMÉE";
        $body_text = "Salut <strong>" . htmlspecialchars($pseudo) . "</strong>,<br><br>
                      Bonne nouvelle ! Ton inscription au tournoi <strong>" . htmlspecialchars($tournament_name) . "</strong> a été enregistrée et validée avec succès par notre staff administratif.<br><br>
                      Reste attentif aux notifications pour connaître le calendrier des matchs et l'arbre de tournoi (bracket). Prépare ton équipement et rejoins le champ de bataille !";
        $cta_text = "Voir le Tournoi";
        $cta_url = $site_url . "/tournois.php?id=" . urlencode($tournament_name);
        break;

    case 'tournament_reminder':
        $subject = "⏰ Rappel de Combat - Ton tournoi commence dans 24h !";
        $main_title = "LE COMBAT COMMENCE DANS 24H";
        $body_text = "Survivant <strong>" . htmlspecialchars($pseudo) . "</strong>,<br><br>
                      Ceci est une alerte de combat majeure ! Le tournoi <strong>" . htmlspecialchars($tournament_name) . "</strong> débute exactement dans 24 heures.<br><br>
                      Vérifie que tes identifiants de jeu sont corrects, préviens ton équipe si tu joues en escouade, et sois présent à l'heure du check-in réglementaire pour éviter toute disqualification.";
        $cta_text = "Accéder aux Tournois";
        $cta_url = $site_url . "/tournois.php";
        break;

    case 'tournament_results':
        $subject = "🏆 Résultats Publiés - " . htmlspecialchars($tournament_name);
        $main_title = "RÉSULTATS DE TOURNOI DISPONIBLES";
        $body_text = "Félicitations aux compétiteurs !<br><br>
                      Les résultats officiels et les scores finals du tournoi <strong>" . htmlspecialchars($tournament_name) . "</strong> viennent d'être validés et publiés par nos organisateurs.<br><br>
                      Rends-toi sur la plateforme pour voir le classement définitif des survivants et voir si ta guilde a remporté des points de communauté !";
        $cta_text = "Découvrir le Bracket";
        $cta_url = $site_url . "/tournois.php";
        break;

    case 'scam_report':
        $verdict_text = ($verdict === 'approved') ? "CONFIRMÉ et ajouté à notre liste noire officielle" : "REJETÉ faute de preuves tangibles ou de screenshots authentiques";
        $subject = "🚫 Suivi de votre signalement de fraude";
        $main_title = "VERDICT DE SIGNALEMENT FRAUDE";
        $body_text = "Bonjour <strong>" . htmlspecialchars($pseudo) . "</strong>,<br><br>
                      Notre équipe de modérateurs a examiné en détail le signalement d'arnaqueur que vous avez partagé.<br><br>
                      Le signalement a été déclaré : <strong>" . $verdict_text . "</strong>. Nous vous remercions pour votre contribution à faire de notre communauté MEA un espace plus sûr.";
        $cta_text = "Consulter la Blacklist";
        $cta_url = $site_url . "/arnaqueurs.php";
        break;

    case 'seller_approved':
        $verdict_title = ($verdict === 'approved') ? "CANDIDATURE VENDEUR APPROUVÉE !" : "CANDIDATURE VENDEUR REJETÉE";
        $verdict_body = ($verdict === 'approved') 
            ? "Félicitations ! Votre demande pour devenir vendeur agréé sur notre Marketplace a été officiellement approuvée. Votre badge de vendeur certifié est désormais actif."
            : "Malheureusement, votre demande pour devenir un vendeur n'a pas été retenue par notre staff pour le moment. Veillez à ce que vos informations de contact et votre historique soient corrects.";
        $subject = "💎 Statut Vendeur Marketplace - FF MEA";
        $main_title = $verdict_title;
        $body_text = "Bonjour <strong>" . htmlspecialchars($pseudo) . "</strong>,<br><br>" . $verdict_body;
        $cta_text = "Aller à la Marketplace";
        $cta_url = $site_url . "/marketplace.php";
        break;

    case 'badge_unlocked':
        $subject = "🎖️ Nouveau Badge Débloqué !";
        $main_title = "BADGE LÉGENDAIRE OBTENU";
        $body_text = "Incroyable, <strong>" . htmlspecialchars($pseudo) . "</strong> !<br><br>
                      Vos exploits au sein de la communauté vous ont permis de débloquer le badge exclusif : <strong>" . htmlspecialchars($badge_name) . "</strong> !<br><br>
                      Ce badge est fièrement arboré sur votre profil public. Continuez à interagir pour obtenir tous les accomplissements légendaires !";
        $cta_text = "Voir mes Badges";
        $cta_url = $site_url . "/profil.php";
        break;

    case 'admin_broadcast':
    default:
        $subject = htmlspecialchars($title);
        $main_title = htmlspecialchars($title);
        $body_text = nl2br(htmlspecialchars($message));
        if (!empty($link)) {
            $cta_text = "En savoir plus";
            $cta_url = (strpos($link, 'http') === 0) ? $link : $site_url . '/' . ltrim($link, '/');
        }
        break;
}

// 3. Construction du template HTML premium responsive
$unsubscribe_token = !empty($uid) ? $uid : urlencode($email);
$unsubscribe_url = $site_url . "/api/unsubscribe.php?token=" . $unsubscribe_token;

$html_content = "
<!DOCTYPE html>
<html>
<head>
    <meta charset='UTF-8'>
    <meta name='viewport' content='width=device-width, initial-scale=1.0'>
    <style>
        @import url('https://fonts.googleapis.com/css2?family=Exo+2:wght@400;600;700&family=Rajdhani:wght@700&display=swap');
        body { margin: 0; padding: 0; background-color: #08080f; color: #f0f0f8; font-family: 'Exo 2', Helvetica, Arial, sans-serif; -webkit-font-smoothing: antialiased; }
        .wrapper { width: 100%; table-layout: fixed; background-color: #08080f; padding: 40px 0; }
        .main-table { width: 100%; max-width: 600px; margin: 0 auto; background-color: #0f0f18; border: 1px solid #ff4500; border-radius: 12px; overflow: hidden; border-spacing: 0; }
        .header { background: linear-gradient(135deg, #ff4500, #ff6a00); padding: 30px; text-align: center; }
        .logo-text { font-family: 'Rajdhani', sans-serif; font-size: 28px; font-weight: 800; color: #ffffff; letter-spacing: 2px; text-shadow: 0 0 10px rgba(255,255,255,0.4); margin: 0; }
        .content { padding: 40px 30px; }
        .title-h1 { font-family: 'Rajdhani', sans-serif; font-size: 24px; font-weight: 700; color: #ff4500; letter-spacing: 1px; margin-top: 0; margin-bottom: 20px; border-left: 4px solid #ff4500; padding-left: 12px; text-transform: uppercase; }
        .body-p { font-size: 15px; line-height: 1.6; color: #a0a0b0; margin-bottom: 30px; }
        .cta-container { text-align: center; margin: 30px 0; }
        .cta-btn { font-family: 'Exo 2', sans-serif; font-weight: 700; background: linear-gradient(135deg, #ff4500, #ff6a00); color: #ffffff !important; text-decoration: none; padding: 12px 35px; border-radius: 8px; display: inline-block; box-shadow: 0 4px 15px rgba(255, 69, 0, 0.4); font-size: 14px; text-transform: uppercase; letter-spacing: 1px; }
        .footer { background-color: #05050a; padding: 25px 30px; text-align: center; border-top: 1px solid rgba(255,255,255,0.05); }
        .footer-text { font-size: 11px; color: #555566; line-height: 1.5; margin: 0 0 10px; }
        .footer-link { color: #ff4500; text-decoration: none; font-weight: 600; }
        .footer-link:hover { text-decoration: underline; }
    </style>
</head>
<body>
    <table class='wrapper' width='100%' cellpadding='0' cellspacing='0'>
        <tr>
            <td>
                <table class='main-table' cellpadding='0' cellspacing='0'>
                    <!-- Header -->
                    <tr>
                        <td class='header'>
                            <h1 class='logo-text'>FF MEA FRENCH</h1>
                        </td>
                    </tr>
                    <!-- Content -->
                    <tr>
                        <td class='content'>
                            <h2 class='title-h1'>{$main_title}</h2>
                            <p class='body-p'>{$body_text}</p>
                            " . (!empty($cta_url) ? "
                            <div class='cta-container'>
                                <a href='{$cta_url}' class='cta-btn'>{$cta_text}</a>
                            </div>
                            " : "") . "
                        </td>
                    </tr>
                    <!-- Footer -->
                    <tr>
                        <td class='footer'>
                            <p class='footer-text'>Tu reçois cet email car tu es membre officiel de la communauté FF MEA FRENCH.</p>
                            <p class='footer-text'>
                                <a href='{$unsubscribe_url}' class='footer-link'>Se désabonner des emails communautaires</a>
                            </p>
                        </td>
                    </tr>
                </table>
            </td>
        </tr>
    </table>
</body>
</html>
";

// 4. Log local si pas de clé d'API (fallback de développement)
if (empty($resend_api_key)) {
    $log_dir = __DIR__ . '/../logs';
    if (!file_exists($log_dir)) {
        mkdir($log_dir, 0777, true);
    }
    
    $log_message = date('Y-m-d H:i:s') . " - [EMAIL SIMULATION] Envoyé à: {$email} (Type: {$type}, Sujet: {$subject})\n";
    file_put_contents($log_dir . '/emails.log', $log_message, FILE_APPEND);
    
    echo json_encode(['success' => true, 'simulated' => true]);
    exit;
}

// 5. Envoyer via Resend API
$post_body = [
    'from' => 'FF MEA Community <onboarding@resend.dev>', // sandbox adresse
    'to' => [$email],
    'subject' => $subject,
    'html' => $html_content
];

$ch = curl_init('https://api.resend.com/emails');
curl_setopt($ch, CURLOPT_RETURNTRANSFER, true);
curl_setopt($ch, CURLOPT_POST, true);
curl_setopt($ch, CURLOPT_POSTFIELDS, json_encode($post_body));
curl_setopt($ch, CURLOPT_HTTPHEADER, [
    'Authorization: Bearer ' . $resend_api_key,
    'Content-Type: application/json'
]);

$response = curl_exec($ch);
$status = curl_getinfo($ch, CURLINFO_HTTP_CODE);
curl_close($ch);

if ($status === 200 || $status === 201) {
    echo json_encode(['success' => true]);
} else {
    http_response_code(500);
    echo json_encode(['error' => 'Échec de l\'envoi de l\'email', 'details' => $response]);
}
?>
