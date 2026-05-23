<?php
require_once __DIR__ . '/../config.php';
$token = $_GET['token'] ?? '';
?>
<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Désinscription - FF MEA FRENCH</title>
    <link rel="stylesheet" href="../style.css">
    <style>
        body {
            background-color: #08080f;
            color: #fff;
            font-family: 'Exo 2', sans-serif;
            display: flex;
            align-items: center;
            justify-content: center;
            height: 100vh;
            margin: 0;
            position: relative;
        }
        .unsubscribe-card {
            max-width: 450px;
            width: 90%;
            padding: 40px 30px;
            background: var(--bg-card);
            border: 1px solid var(--border);
            border-radius: 12px;
            text-align: center;
            box-shadow: 0 10px 30px rgba(0,0,0,0.5);
            transition: all 0.3s ease;
        }
        .glow-title {
            font-family: 'Rajdhani', sans-serif;
            font-size: 26px;
            font-weight: 700;
            color: var(--ff-orange);
            text-shadow: var(--glow-orange);
            margin-bottom: 20px;
            text-transform: uppercase;
        }
        .status-box {
            background: rgba(255,255,255,0.02);
            border: 0.5px solid var(--border);
            padding: 20px;
            border-radius: 8px;
            margin: 25px 0;
            font-size: 14px;
            line-height: 1.6;
            color: var(--text-muted);
        }
        .spinner {
            display: inline-block;
            width: 30px;
            height: 30px;
            border: 3px solid rgba(255, 69, 0, 0.1);
            border-radius: 50%;
            border-top-color: var(--ff-orange);
            animation: spin 1s ease-in-out infinite;
            margin-bottom: 15px;
        }
        @keyframes spin {
            to { transform: rotate(360deg); }
        }
    </style>
</head>
<body>

    <div class="unsubscribe-card">
        <h2 class="glow-title">FF MEA FRENCH</h2>
        
        <div id="unsub-status" class="status-box">
            <div class="spinner" id="status-spinner"></div>
            <p id="status-text">Traitement de votre demande de désinscription en cours...</p>
        </div>

        <a href="../index.php" class="btn btn-ghost" style="padding: 10px 20px; font-size: 13px; text-decoration: none;">Retour au site communautaire</a>
    </div>

    <!-- LIBRARIES FIREBASE COMPAT WEB -->
    <script src="https://www.gstatic.com/firebasejs/10.8.0/firebase-app-compat.js"></script>
    <script src="https://www.gstatic.com/firebasejs/10.8.0/firebase-firestore-compat.js"></script>
    
    <script>
        const firebaseConfig = <?php echo json_encode($firebase_config); ?>;
        const token = "<?php echo htmlspecialchars($token); ?>";
        
        try {
            firebase.initializeApp(firebaseConfig);
            const db = firebase.firestore();
            const statusText = document.getElementById('status-text');
            const statusSpinner = document.getElementById('status-spinner');
            const statusBox = document.getElementById('unsub-status');

            if (!token) {
                statusSpinner.style.display = 'none';
                statusText.innerHTML = "❌ Token de désabonnement manquant ou invalide.";
                statusText.style.color = "#ef4444";
                statusBox.style.borderColor = "rgba(239, 68, 68, 0.3)";
            } else {
                // Mettre à jour Firestore
                db.collection('users').doc(token).update({
                    emailNotifs: false
                }).then(() => {
                    statusSpinner.style.display = 'none';
                    statusText.innerHTML = "🔕 Vous avez été désabonné avec succès des emails communautaires.<br>Vous ne recevrez plus d'alertes de tournois ou d'actualités par email.";
                    statusText.style.color = "var(--accent-cyan)";
                    statusBox.style.borderColor = "rgba(0, 229, 255, 0.3)";
                }).catch(err => {
                    console.error("Unsubscribe error: ", err);
                    // Fallback par email direct si token est une adresse email
                    if (token.includes('@')) {
                        db.collection('users').where('email', '==', token).get().then(snap => {
                            if (!snap.empty) {
                                snap.docs[0].ref.update({ emailNotifs: false }).then(() => {
                                    statusSpinner.style.display = 'none';
                                    statusText.innerHTML = "🔕 Désabonnement réussi pour l'adresse email.";
                                    statusText.style.color = "var(--accent-cyan)";
                                });
                            } else {
                                statusSpinner.style.display = 'none';
                                statusText.innerHTML = "❌ Impossible de trouver un compte lié à cette adresse.";
                                statusText.style.color = "#ef4444";
                            }
                        });
                    } else {
                        statusSpinner.style.display = 'none';
                        statusText.innerHTML = "❌ Une erreur s'est produite lors de la désinscription. Veuillez réessayer ultérieurement.";
                        statusText.style.color = "#ef4444";
                    }
                });
            }
        } catch (e) {
            console.error("Firebase init unsub failed: ", e);
        }
    </script>

</body>
</html>
