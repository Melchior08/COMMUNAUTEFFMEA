<?php
$page_title = "Mes Paramètres - FF MEA FRENCH";
require_once __DIR__ . '/header.php';
?>

<main style="max-width: 800px; margin: 0 auto; padding: 120px 20px 80px; font-family: 'Exo 2';">

    <!-- Écran de chargement initial de session -->
    <div id="settings-loading" style="text-align: center; padding: 80px 0;">
        <h3 class="logo-font" style="font-size: 22px; color: var(--accent-cyan); margin-bottom: 20px;">Chargement de vos paramètres sécurisés...</h3>
        <div class="laura-writing-dot" style="display:inline-block; margin: 0 4px;"></div>
        <div class="laura-writing-dot" style="display:inline-block; margin: 0 4px;"></div>
        <div class="laura-writing-dot" style="display:inline-block; margin: 0 4px;"></div>
    </div>

    <!-- Contenu Principal Paramètres (Masqué par défaut) -->
    <div id="settings-content" style="display: none;">
        
        <div style="margin-bottom: 30px;">
            <h1 class="logo-font" style="font-size: 36px; color: #fff; text-transform: uppercase; margin: 0;">⚙️ Mes Paramètres</h1>
            <p style="color: var(--text-muted); font-size: 14px; margin-top: 5px;">Gérez vos préférences de notifications et la confidentialité de votre compte.</p>
        </div>

        <div style="display: flex; flex-direction: column; gap: 25px;">
            
            <!-- Notifications Preferences Card -->
            <div class="card">
                <h3 class="logo-font" style="font-size: 20px; color: var(--ff-orange); margin-bottom: 20px; border-bottom: 0.5px solid var(--border); padding-bottom: 8px;">📢 ALERTES & COMMUNICATIONS</h3>
                
                <div style="display: flex; flex-direction: column; gap: 20px;">
                    
                    <!-- Email Notifications Toggle -->
                    <div class="settings-toggle-row" style="display: flex; justify-content: space-between; align-items: center; border-bottom: 0.5px solid rgba(255,255,255,0.03); padding-bottom: 15px;">
                        <div style="max-width: 80%;">
                            <h4 style="font-size: 15px; color: #fff; margin: 0 0 5px;">Recevoir les emails communautaires</h4>
                            <p style="color: var(--text-muted); font-size: 12px; margin: 0; line-height: 1.4;">
                                Vous recevrez des alertes de début de tournoi, des messages des administrateurs et des notifications automatiques (badges débloqués, approbation de demandes).
                            </p>
                        </div>
                        <div>
                            <label class="switch-toggle">
                                <input type="checkbox" id="email-notif-toggle" onchange="toggleEmailNotifs(this.checked)">
                                <span class="slider-toggle"></span>
                            </label>
                        </div>
                    </div>

                    <!-- Push PWA Notifications Toggle -->
                    <div class="settings-toggle-row" style="display: flex; justify-content: space-between; align-items: center; padding-bottom: 5px;">
                        <div style="max-width: 80%;">
                            <h4 style="font-size: 15px; color: #fff; margin: 0 0 5px;">Notifications Push (Navigateur & Mobile)</h4>
                            <p style="color: var(--text-muted); font-size: 12px; margin: 0; line-height: 1.4;">
                                Permet à la PWA FF MEA de vous envoyer des alertes système instantanées en arrière-plan, même si le site est fermé.
                            </p>
                        </div>
                        <div>
                            <label class="switch-toggle">
                                <input type="checkbox" id="push-notif-toggle" onchange="togglePushNotifs(this.checked)">
                                <span class="slider-toggle"></span>
                            </label>
                        </div>
                    </div>

                </div>
            </div>

            <!-- Confidentialité Card -->
            <div class="card">
                <h3 class="logo-font" style="font-size: 20px; color: var(--accent-cyan); margin-bottom: 20px; border-bottom: 0.5px solid var(--border); padding-bottom: 8px;">🔒 SÉCURITÉ & CONFIDENTIALITÉ</h3>
                <div style="font-size: 13px; color: var(--text-muted); line-height: 1.6;">
                    <p>Votre compte communautaire est sécurisé via <strong>Firebase Authentication</strong>. Pour modifier votre mot de passe ou mettre à jour vos coordonnées principales de jeu, veuillez vous rendre directement sur votre <a href="profil.php" style="color: var(--accent-cyan); text-decoration: none; font-weight: 600;">Mon Profil</a>.</p>
                </div>
            </div>

        </div>

    </div>

</main>

<!-- CSS pour le commutateur toggle switch gaming -->
<style>
.switch-toggle {
  position: relative;
  display: inline-block;
  width: 50px;
  height: 26px;
}

.switch-toggle input { 
  opacity: 0;
  width: 0;
  height: 0;
}

.slider-toggle {
  position: absolute;
  cursor: pointer;
  top: 0;
  left: 0;
  right: 0;
  bottom: 0;
  background-color: rgba(255,255,255,0.08);
  border: 1px solid var(--border);
  transition: .3s;
  border-radius: 34px;
}

.slider-toggle:before {
  position: absolute;
  content: "";
  height: 18px;
  width: 18px;
  left: 3px;
  bottom: 3px;
  background-color: var(--text-muted);
  transition: .3s;
  border-radius: 50%;
}

input:checked + .slider-toggle {
  background-color: rgba(255, 69, 0, 0.15);
  border-color: var(--ff-orange);
}

input:checked + .slider-toggle:before {
  transform: translateX(24px);
  background-color: var(--ff-orange);
  box-shadow: var(--glow-orange);
}

@media (max-width: 560px) {
  .settings-toggle-row {
    flex-direction: column !important;
    align-items: flex-start !important;
    gap: 15px !important;
  }
  .settings-toggle-row > div:last-child {
    align-self: flex-end !important;
  }
}
</style>

<script>
document.addEventListener("DOMContentLoaded", function() {
    setTimeout(() => {
        if (!auth) return;
        
        auth.onAuthStateChanged(user => {
            if (user) {
                loadUserSettings(user.uid);
            } else {
                alert("🔒 Espace réservé aux membres connectés. Redirection vers l'accueil...");
                window.location.href = 'index.php';
            }
        });
    }, 1000);
});

function loadUserSettings(uid) {
    db.collection('users').doc(uid).get().then(doc => {
        if (doc.exists) {
            const data = doc.data();
            
            // Masquer chargement, afficher contenu
            document.getElementById('settings-loading').style.display = 'none';
            document.getElementById('settings-content').style.display = 'block';

            // Initialiser les états des commutateurs
            document.getElementById('email-notif-toggle').checked = data.emailNotifs !== false;
            document.getElementById('push-notif-toggle').checked = data.pushEnabled === true;
        }
    });
}

function toggleEmailNotifs(checked) {
    if (!currentUser) return;
    
    db.collection('users').doc(currentUser.uid).update({
        emailNotifs: checked
    }).then(() => {
        console.log("Préférence email mise à jour : ", checked);
    });
}

function togglePushNotifs(checked) {
    if (!currentUser) return;

    if (checked) {
        // Déclencher la modale ou la demande de permission push standard
        if (!messaging) {
            alert("⚠️ Votre navigateur ne supporte pas les notifications push FCM.");
            document.getElementById('push-notif-toggle').checked = false;
            return;
        }
        
        Notification.requestPermission().then(permission => {
            if (permission === 'granted') {
                messaging.getToken({
                    vapidKey: 'BIugAVxJ-LEsRkEL7GlKjzNJXTkFh7wu435yzKnCYeoIw72RKSWcp8cq_0t3Heuck8TX-SjbL08nAbM29K9k3Ng'
                }).then(currentToken => {
                    if (currentToken) {
                        db.collection('users').doc(currentUser.uid).update({
                            fcmToken: currentToken,
                            pushEnabled: true
                        });
                        alert("🟢 Notifications push activées avec succès !");
                    }
                });
            } else {
                alert("❌ Permission refusée par le navigateur.");
                document.getElementById('push-notif-toggle').checked = false;
            }
        });
    } else {
        // Désactiver FCM token
        db.collection('users').doc(currentUser.uid).update({
            pushEnabled: false
        }).then(() => {
            alert("🔕 Notifications push désactivées.");
        });
    }
}
</script>

<?php require_once __DIR__ . '/footer.php'; ?>
