<?php
require_once __DIR__ . '/../config.php';

// Configurer les en-têtes pour le Server-Sent Events (SSE)
header('Content-Type: text/event-stream');
header('Cache-Control: no-cache');
header('Connection: keep-alive');
header('X-Accel-Buffering: no'); // Désactiver le buffering Vercel / Nginx

// Récupérer le message envoyé par l'utilisateur
$message = $_GET['msg'] ?? '';

if (empty($message)) {
    echo "data: [ERROR: Message vide]\n\n";
    exit;
}

if (empty($anthropic_api_key)) {
    // Si la clé d'API n'est pas encore configurée, proposer une réponse de secours réaliste de Laura
    $fallback_responses = [
        "Salut ! Ravi de te voir ici. Je suis Laura, ton assistante communautaire Free Fire MEA. Pour t'inscrire à un tournoi, rends-toi vite sur la page [Tournois](tournois.php), clique sur 'S'inscrire' et entre ton pseudo ainsi que ton ID Free Fire. C'est super simple et entièrement gratuit !",
        "Yo gamer ! Si tu cherches des diamants pas chers ou des comptes certifiés, vérifie notre onglet [Marketplace](marketplace.php). Attention, n'achète jamais en dehors des vendeurs certifiés marqués GOLD ou CERTIFIÉ, la sécurité avant tout !",
        "Hello ! Si tu as croisé un arnaqueur en jeu ou lors d'une transaction, s'il te plaît, signale-le directement via notre formulaire officiel sur la page [Arnaqueurs](arnaqueurs.php). Envoie des captures d'écran comme preuve pour que les modérateurs puissent l'ajouter à la liste noire et protéger le reste de la communauté."
    ];
    $response = $fallback_responses[array_rand($fallback_responses)];
    
    // Simuler le streaming pour l'esthétique premium
    $words = explode(' ', $response);
    foreach ($words as $word) {
        $json = json_encode(['type' => 'content_block_delta', 'delta' => ['text' => $word . ' ']]);
        echo "data: {$json}\n\n";
        ob_flush();
        flush();
        usleep(80000); // 80ms de délai par mot pour simuler l'IA
    }
    echo "data: [DONE]\n\n";
    exit;
}

// Configurer le corps de la requête pour Anthropic
$post_data = [
    'model' => 'claude-3-5-haiku-20241022', // Utiliser claude-3-5-haiku
    'max_tokens' => 500,
    'system' => "Tu es Laura, l'assistante officielle de la communauté FF MEA FRENCH. Tu parles uniquement en français. Tu aides les joueurs Free Fire francophones d'Afrique et du Moyen-Orient. Tu connais : les règles de la communauté, comment s'inscrire aux tournois, comment trouver un vendeur certifié, comment signaler un arnaqueur, comment rejoindre une guilde, comment devenir streamer partenaire. Tu es chaleureuse, directe et tu utilises le vocabulaire gaming. Tu ne donnes jamais d'informations sur des sujets hors de la communauté FF MEA FRENCH. Si quelqu'un te demande quelque chose que tu ne sais pas, tu dis de contacter le support sur WhatsApp.",
    'messages' => [
        ['role' => 'user', 'content' => $message]
    ],
    'stream' => true
];

$ch = curl_init('https://api.anthropic.com/v1/messages');

curl_setopt($ch, CURLOPT_RETURNTRANSFER, false); // Nous allons streamer directement la sortie
curl_setopt($ch, CURLOPT_POST, true);
curl_setopt($ch, CURLOPT_POSTFIELDS, json_encode($post_data));
curl_setopt($ch, CURLOPT_HTTPHEADER, [
    'x-api-key: ' . $anthropic_api_key,
    'anthropic-version: 2023-06-01',
    'content-type: application/json'
]);

// Configurer la fonction de callback pour streamer en temps réel
curl_setopt($ch, CURLOPT_WRITEFUNCTION, function($curl, $data) {
    // Parcourir les lignes renvoyées par Anthropic
    $lines = explode("\n", $data);
    foreach ($lines as $line) {
        if (strpos($line, 'data: ') === 0) {
            $jsonData = substr($line, 6);
            $decoded = json_decode($jsonData, true);
            
            if ($decoded && isset($decoded['type'])) {
                if ($decoded['type'] === 'content_block_delta' && isset($decoded['delta']['text'])) {
                    // Renvoyer le texte en SSE au frontend
                    $text = $decoded['delta']['text'];
                    echo "data: " . json_encode(['type' => 'content_block_delta', 'delta' => ['text' => $text]]) . "\n\n";
                    ob_flush();
                    flush();
                } elseif ($decoded['type'] === 'message_stop') {
                    echo "data: [DONE]\n\n";
                    ob_flush();
                    flush();
                }
            }
        }
    }
    return strlen($data);
});

curl_exec($ch);
curl_close($ch);
?>
