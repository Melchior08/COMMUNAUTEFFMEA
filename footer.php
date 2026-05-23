<?php
require_once __DIR__ . '/config.php';
?>
<!-- Footer -->
<footer style="background: var(--bg-card); border-top: 0.5px solid var(--border); padding: 50px 20px 20px; font-family: 'Exo 2';">
    <div style="max-width: 1200px; margin: 0 auto; display: grid; grid-template-columns: repeat(auto-fit, minmax(220px, 1fr)); gap: 40px; margin-bottom: 40px;">
        
        <!-- Colonne 1: Présentation -->
        <div>
            <div style="display: flex; align-items: center; gap: 6px; margin-bottom: 15px;">
                <span class="logo-font" style="font-size: 24px; font-weight: 800; color: var(--ff-orange); text-shadow: var(--glow-orange);">FF</span>
                <span class="logo-font" style="font-size: 24px; font-weight: 700; color: #fff;">MEA FRENCH</span>
            </div>
            <p style="color: var(--text-muted); font-size: 13px; margin-bottom: 20px; line-height: 1.6;">
                La plus grande communauté Free Fire francophone d'Afrique et du Moyen-Orient. Rejoins-nous pour participer aux tournois officiels, grimper au classement et interagir en toute sécurité.
            </p>
            <!-- Réseaux -->
            <div style="display: flex; align-items: center; gap: 12px;">
                <a href="<?php echo $site_settings['socials']['discord']; ?>" target="_blank" style="color: #5865f2; display: flex; align-items: center; justify-content: center; width: 34px; height: 34px; border-radius: 50%; background: rgba(88,101,242,0.1); border: 1px solid rgba(88,101,242,0.2);" title="Discord">
                    <svg width="18" height="18" fill="currentColor" viewBox="0 0 24 24"><path d="M20.317 4.37a19.791 19.791 0 0 0-4.885-1.515.074.074 0 0 0-.079.037c-.21.375-.444.864-.608 1.25a18.27 18.27 0 0 0-5.487 0 12.64 12.64 0 0 0-.617-1.25.077.077 0 0 0-.079-.037A19.736 19.736 0 0 0 3.5 4.37a.07.07 0 0 0-.032.027C.533 9.046-.32 13.58.099 18.057a.082.082 0 0 0 .031.057 19.9 19.9 0 0 0 5.993 3.03.078.078 0 0 0 .084-.028c.462-.63.874-1.295 1.226-1.994.021-.041.001-.09-.041-.106a13.094 13.094 0 0 1-1.873-.894.077.077 0 0 1-.008-.128c.126-.093.252-.19.372-.287a.075.075 0 0 1 .077-.011c3.92 1.793 8.18 1.793 12.061 0a.073.073 0 0 1 .078.009c.12.099.246.195.373.289a.077.077 0 0 1-.006.127 12.299 12.299 0 0 1-1.873.894.077.077 0 0 0-.041.107c.36.698.772 1.362 1.225 1.993a.076.076 0 0 0 .084.028 19.839 19.839 0 0 0 6.002-3.03.077.077 0 0 0 .032-.054c.5-5.177-.838-9.674-3.549-13.66a.061.061 0 0 0-.031-.03zM8.02 15.33c-1.183 0-2.157-1.085-2.157-2.419 0-1.333.956-2.419 2.156-2.419 1.21 0 2.176 1.096 2.157 2.42 0 1.333-.956 2.418-2.156 2.418zm7.975 0c-1.183 0-2.157-1.085-2.157-2.419 0-1.333.955-2.419 2.156-2.419 1.21 0 2.176 1.096 2.157 2.42 0 1.333-.946 2.418-2.156 2.418z"/></svg>
                </a>
                <a href="<?php echo $site_settings['socials']['whatsapp']; ?>" target="_blank" style="color: #25d366; display: flex; align-items: center; justify-content: center; width: 34px; height: 34px; border-radius: 50%; background: rgba(37,211,102,0.1); border: 1px solid rgba(37,211,102,0.2);" title="WhatsApp Group">
                    <svg width="18" height="18" fill="currentColor" viewBox="0 0 24 24"><path d="M.057 24l1.687-6.163c-1.041-1.804-1.588-3.849-1.587-5.946C.06 5.348 5.397.01 12.008.01c3.202.001 6.212 1.246 8.477 3.513 2.266 2.268 3.507 5.28 3.505 8.484-.004 6.657-5.34 11.997-11.953 11.997-2.005-.001-3.973-.502-5.725-1.455L0 24zm6.59-4.846c1.6.95 3.197 1.487 4.85 1.488 5.25.003 9.522-4.264 9.525-9.519.002-2.546-.988-4.94-2.79-6.745C16.326 2.57 13.934 1.58 11.4 1.58 6.148 1.58 1.877 5.85 1.874 11.103c-.001 1.764.464 3.486 1.348 5.011l-1.02 3.723 3.845-.983zm13.153-7.534c-.29-.145-1.713-.846-1.977-.942-.265-.096-.457-.145-.65.145-.19.29-.738.942-.906 1.135-.167.19-.335.216-.625.072-.29-.145-1.223-.45-2.33-1.439-.86-.768-1.442-1.716-1.61-2.006-.168-.29-.018-.447.127-.59.13-.13.29-.338.435-.507.145-.17.193-.29.29-.483.097-.193.048-.362-.024-.507-.072-.145-.65-1.57-.892-2.148-.236-.569-.475-.49-.65-.499-.17-.008-.36-.008-.553-.008-.193 0-.507.072-.772.362-.265.29-1.013.99-1.013 2.415 0 1.425 1.037 2.802 1.182 2.995.145.193 2.04 3.115 4.94 4.373.69.298 1.23.477 1.65.61.693.22 1.325.19 1.825.115.557-.084 1.713-.7 1.953-1.376.24-.677.24-1.256.17-1.376-.07-.12-.26-.192-.55-.337z"/></svg>
                </a>
                <a href="<?php echo $site_settings['socials']['facebook']; ?>" target="_blank" style="color: #1877f2; display: flex; align-items: center; justify-content: center; width: 34px; height: 34px; border-radius: 50%; background: rgba(24,119,242,0.1); border: 1px solid rgba(24,119,242,0.2);" title="Facebook">
                    <svg width="18" height="18" fill="currentColor" viewBox="0 0 24 24"><path d="M24 12.073c0-6.627-5.373-12-12-12s-12 5.373-12 12c0 5.99 4.388 10.954 10.125 11.854v-8.385H7.078v-3.47h3.047V9.43c0-3.007 1.792-4.669 4.533-4.669 1.312 0 2.686.235 2.686.235v2.953H15.83c-1.491 0-1.956.925-1.956 1.874v2.25h3.328l-.532 3.47h-2.796v8.385C19.612 23.027 24 18.062 24 12.073z"/></svg>
                </a>
                <a href="<?php echo $site_settings['socials']['tiktok']; ?>" target="_blank" style="color: #fff; display: flex; align-items: center; justify-content: center; width: 34px; height: 34px; border-radius: 50%; background: rgba(255,255,255,0.05); border: 1px solid rgba(255,255,255,0.1);" title="TikTok">
                    <svg width="18" height="18" fill="currentColor" viewBox="0 0 24 24"><path d="M12.53.07C13.82.02 15.11.01 16.4.01c.08 1.63.7 3.2 1.87 4.31 1.09.96 2.51 1.48 3.97 1.54v3.31c-1.78-.05-3.52-.72-4.88-1.93-.02 2.92.01 5.84-.02 8.76-.08 2.37-1.34 4.67-3.48 5.75-2.07 1.09-4.67 1.05-6.69-.12-2.12-1.21-3.37-3.66-3.19-6.09.11-2.06 1.25-4.04 3.12-4.96 1.26-.64 2.7-.8 4.09-.47V13.8c-.88-.28-1.85-.2-2.65.29-.98.58-1.57 1.68-1.52 2.8.04 1.15.72 2.22 1.76 2.69 1.15.54 2.58.37 3.54-.46.75-.62 1.15-1.62 1.12-2.59V.07z"/></svg>
                </a>
            </div>
        </div>

        <!-- Colonne 2: Communauté -->
        <div>
            <h4 style="color: #fff; margin-bottom: 20px; font-size: 16px; border-left: 2px solid var(--ff-orange); padding-left: 10px;">COMMUNAUTÉ</h4>
            <ul style="list-style: none; display: flex; flex-direction: column; gap: 10px; font-size: 13px;">
                <li><a href="tournois.php" style="color: var(--text-muted); text-decoration: none;">📅 Tournois Free Fire</a></li>
                <li><a href="classements.php" style="color: var(--text-muted); text-decoration: none;">🏆 Leaderboards / Tops</a></li>
                <li><a href="streamers.php" style="color: var(--text-muted); text-decoration: none;">🎥 Streamers Partenaires</a></li>
                <li><a href="guildes.php" style="color: var(--text-muted); text-decoration: none;">🛡️ Guildes Recruteuses</a></li>
            </ul>
        </div>

        <!-- Colonne 3: Marketplace -->
        <div>
            <h4 style="color: #fff; margin-bottom: 20px; font-size: 16px; border-left: 2px solid var(--accent-cyan); padding-left: 10px;">MARKETPLACE</h4>
            <ul style="list-style: none; display: flex; flex-direction: column; gap: 10px; font-size: 13px;">
                <li><a href="marketplace.php" style="color: var(--text-muted); text-decoration: none;">💎 Diamants Free Fire</a></li>
                <li><a href="marketplace.php?tab=comptes" style="color: var(--text-muted); text-decoration: none;">🎮 Comptes Certifiés</a></li>
                <li><a href="marketplace.php?action=vendeur" style="color: var(--text-muted); text-decoration: none;">⭐ Devenir Vendeur</a></li>
                <li><a href="marketplace.php#faq" style="color: var(--text-muted); text-decoration: none;">❓ FAQ Transactions</a></li>
            </ul>
        </div>

        <!-- Colonne 4: Support & Légal -->
        <div>
            <h4 style="color: #fff; margin-bottom: 20px; font-size: 16px; border-left: 2px solid var(--accent-gold); padding-left: 10px;">SUPPORT & AIDE</h4>
            <ul style="list-style: none; display: flex; flex-direction: column; gap: 10px; font-size: 13px;">
                <li><a href="laura.php" style="color: var(--accent-cyan); text-decoration: none;">🤖 Parler à Laura IA</a></li>
                <li><a href="arnaqueurs.php" style="color: var(--text-muted); text-decoration: none;">🚫 Liste Noire / Blacklist</a></li>
                <li><a href="telechargement.php" style="color: var(--text-muted); text-decoration: none;">📲 Télécharger l'App PWA</a></li>
                <li><a href="tournois.php#rules" style="color: var(--text-muted); text-decoration: none;">⚖️ Règles Officielles</a></li>
            </ul>
        </div>

    </div>

    <!-- Mentions de Bas de Page -->
    <div style="max-width: 1200px; margin: 0 auto; border-top: 0.5px solid var(--border); padding-top: 20px; display: flex; flex-direction: column; md-flex-direction: row; align-items: center; justify-content: space-between; gap: 15px; font-size: 12px; color: var(--text-muted);">
        <p>&copy; <?php echo date('Y'); ?> FF MEA FRENCH. Tous droits réservés.</p>
        <p style="text-align: center;">Free Fire est une marque déposée de Garena. Ce site est une plateforme communautaire non officielle.</p>
    </div>
</footer>

<!-- Modal Authentification Unique (Connexion / Inscription) -->
<div id="auth-modal" class="modal">
    <div class="modal-content" style="max-width: 420px; padding: 25px;">
        <button onclick="closeAuthModal()" class="modal-close">&times;</button>
        
        <!-- Tabs Modal -->
        <div style="display: flex; border-bottom: 1px solid var(--border); margin-bottom: 20px; gap: 15px;">
            <button id="tab-login-btn" onclick="toggleAuthTab('login')" class="logo-font" style="background: transparent; border: none; font-size: 18px; color: #fff; padding-bottom: 8px; border-bottom: 2px solid var(--ff-orange); cursor: pointer; flex: 1;">Connexion</button>
            <button id="tab-signup-btn" onclick="toggleAuthTab('signup')" class="logo-font" style="background: transparent; border: none; font-size: 18px; color: var(--text-muted); padding-bottom: 8px; border-bottom: 2px solid transparent; cursor: pointer; flex: 1;">S'inscrire</button>
        </div>

        <div id="auth-error" style="background: rgba(239, 68, 68, 0.1); border: 0.5px solid rgba(239, 68, 68, 0.3); color: #ef4444; border-radius: 6px; padding: 10px; font-size: 12px; margin-bottom: 15px; display: none;"></div>

        <!-- Formulaire Connexion -->
        <form id="login-form" onsubmit="handleLoginSubmit(event)">
            <div class="form-group">
                <label class="form-label">Adresse Email</label>
                <input type="email" id="login-email" class="form-control" placeholder="nom@exemple.com" required>
            </div>
            <div class="form-group">
                <label class="form-label">Mot de Passe</label>
                <input type="password" id="login-password" class="form-control" placeholder="••••••••" required>
            </div>
            <button type="submit" class="btn btn-primary" style="width: 100%; margin-top: 10px;">Se Connecter</button>
        </form>

        <!-- Formulaire Inscription -->
        <form id="signup-form" onsubmit="handleSignupSubmit(event)" style="display: none;">
            <div class="form-group">
                <label class="form-label">Pseudo Free Fire</label>
                <input type="text" id="signup-pseudo" class="form-control" placeholder="ex: FF_VIPER_FR" required>
            </div>
            <div class="form-group">
                <label class="form-label">ID Joueur Free Fire (optionnel)</label>
                <input type="text" id="signup-idff" class="form-control" placeholder="ex: 1234567890">
            </div>
            <div class="form-group">
                <label class="form-label">Pays</label>
                <select id="signup-pays" class="form-control" style="background: var(--bg-card2);" required>
                    <option value="" disabled selected>Sélectionne ton pays</option>
                    <option value="Algérie">🇩🇿 Algérie</option>
                    <option value="Cameroun">🇨🇲 Cameroun</option>
                    <option value="Côte d'Ivoire">🇨🇮 Côte d'Ivoire</option>
                    <option value="Égypte">🇪🇬 Égypte</option>
                    <option value="Gabon">🇬🇦 Gabon</option>
                    <option value="Mali">🇲🇱 Mali</option>
                    <option value="Maroc">🇲🇦 Maroc</option>
                    <option value="Sénégal">🇸🇳 Sénégal</option>
                    <option value="Tunisie">🇹🇳 Tunisie</option>
                    <option value="Autre">🌍 Autre / MEA Francophone</option>
                </select>
            </div>
            <div class="form-group">
                <label class="form-label">Adresse Email</label>
                <input type="email" id="signup-email" class="form-control" placeholder="nom@exemple.com" required>
            </div>
            <div class="form-group">
                <label class="form-label">Mot de Passe (6 chars min)</label>
                <input type="password" id="signup-password" class="form-control" placeholder="••••••••" minlength="6" required>
            </div>
            <button type="submit" class="btn btn-primary" style="width: 100%; margin-top: 10px;">Créer mon Compte</button>
        </form>

        <!-- Séparateur -->
        <div style="display: flex; align-items: center; text-align: center; margin: 20px 0; color: var(--text-muted); font-size: 12px;">
            <div style="flex-grow: 1; height: 0.5px; background: var(--border);"></div>
            <span style="padding: 0 10px;">OU</span>
            <div style="flex-grow: 1; height: 0.5px; background: var(--border);"></div>
        </div>

        <!-- Google Login -->
        <button onclick="handleGoogleSignIn()" class="btn btn-ghost" style="width: 100%; border-color: rgba(255,255,255,0.2); color: #fff; background: rgba(255,255,255,0.02);">
            <svg width="16" height="16" viewBox="0 0 24 24" fill="currentColor" style="margin-right: 8px;"><path d="M12.24 10.285V14.4h6.887c-.648 2.41-2.519 4.113-5.136 4.113-3.44 0-6.228-2.77-6.228-6.19 0-3.42 2.788-6.19 6.228-6.19 1.583 0 3.027.59 4.135 1.55l3.03-3.03C19.348 2.767 16.035 1.5 12.24 1.5a10.5 10.5 0 0 0-10.5 10.5 10.5 10.5 0 0 0 10.5 10.5c5.772 0 10.32-4.062 10.32-10.5 0-.7-.06-1.383-.17-2.015H12.24Z"/></svg>
            Continuer avec Google
        </button>

        </div>
</div>

<!-- Modal Étape Intermédiaire Google Sign-In -->
<div id="google-setup-modal" class="modal">
    <div class="modal-content" style="max-width: 400px; padding: 25px;">
        <h3 class="logo-font" style="font-size: 24px; color: var(--ff-orange); margin-bottom: 12px; display:flex; align-items:center; gap:8px;">
            <svg width="22" height="22" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><path d="M12.24 10.285V14.4h6.887c-.648 2.41-2.519 4.113-5.136 4.113-3.44 0-6.228-2.77-6.228-6.19 0-3.42 2.788-6.19 6.228-6.19 1.583 0 3.027.59 4.135 1.55l3.03-3.03C19.348 2.767 16.035 1.5 12.24 1.5a10.5 10.5 0 0 0-10.5 10.5 10.5 10.5 0 0 0 10.5 10.5c5.772 0 10.32-4.062 10.32-10.5 0-.7-.06-1.383-.17-2.015H12.24Z"/></svg>
            Étape Finale Google
        </h3>
        <p style="color: var(--text-muted); font-size: 12px; margin-bottom: 20px; line-height: 1.5;">Pour valider votre compte communautaire, veuillez choisir votre pseudo Free Fire officiel et votre ID joueur.</p>
        
        <div id="google-setup-error" style="background:rgba(239,68,68,0.1); border:0.5px solid rgba(239,68,68,0.3); color:#ef4444; border-radius:6px; padding:10px; font-size:12px; margin-bottom:15px; display:none;"></div>
        
        <form id="google-setup-form" onsubmit="handleGoogleSetupSubmit(event)">
            <div class="form-group">
                <label class="form-label">Pseudo Free Fire Unique (Obligatoire)</label>
                <input type="text" id="google-setup-pseudo" class="form-control" required placeholder="ex: FF_VIPER_YT">
            </div>
            <div class="form-group">
                <label class="form-label">ID Joueur Free Fire (Optionnel)</label>
                <input type="text" id="google-setup-idff" class="form-control" placeholder="ex: 123456789">
            </div>
            <div class="form-group">
                <label class="form-label">Pays</label>
                <select id="google-setup-pays" class="form-control" required style="background:var(--bg-card2)">
                    <option value="" disabled selected>Sélectionne ton pays</option>
                    <option value="Algérie">Algérie</option>
                    <option value="Cameroun">Cameroun</option>
                    <option value="Côte d'Ivoire">Côte d'Ivoire</option>
                    <option value="Maroc">Maroc</option>
                    <option value="Sénégal">Sénégal</option>
                    <option value="Tunisie">Tunisie</option>
                </select>
            </div>
            
            <div class="form-group" style="display:flex; align-items:center; gap:10px; margin-top: 15px;">
                <input type="checkbox" id="google-rules-accept" required style="width:16px; height:16px; accent-color:var(--ff-orange);">
                <label for="google-rules-accept" style="font-size:11px; color:var(--text-muted); cursor:pointer;">J'accepte le règlement et les CGU de la communauté</label>
            </div>

            <button type="submit" class="btn btn-primary" style="width: 100%; margin-top: 15px;">Créer mon Compte</button>
        </form>
    </div>
</div>
<!-- Modal Permission Push FCM -->
<div id="push-permission-modal" class="modal">
    <div class="modal-content" style="max-width: 400px; text-align: center; padding: 30px;">
        <div style="font-size: 50px; margin-bottom: 15px;">📢</div>
        <h3 class="logo-font" style="font-size: 22px; color: var(--ff-orange); margin-bottom: 10px;">NOTIFICATIONS TOURNOIS</h3>
        <p style="color: var(--text-muted); font-size: 13px; line-height: 1.6; margin-bottom: 25px;">
            Activer les notifications pour les tournois ? Reçois en temps réel les alertes de début de match, les GvG et les actualités importantes.
        </p>
        <div style="display: flex; gap: 15px; justify-content: center;">
            <button onclick="requestPushPermission(true)" class="btn btn-primary" style="flex: 1; padding: 10px;">Oui, Activer</button>
            <button onclick="requestPushPermission(false)" class="btn btn-ghost" style="flex: 1; padding: 10px; border-color: rgba(255,255,255,0.1); color: var(--text-muted);">Non, plus tard</button>
        </div>
    </div>
</div>

<!-- LIBRARIES FIREBASE COMPAT WEB DIRECTES -->
<script src="https://www.gstatic.com/firebasejs/10.8.0/firebase-app-compat.js"></script>
<script src="https://www.gstatic.com/firebasejs/10.8.0/firebase-auth-compat.js"></script>
<script src="https://www.gstatic.com/firebasejs/10.8.0/firebase-firestore-compat.js"></script>
<script src="https://www.gstatic.com/firebasejs/10.8.0/firebase-analytics-compat.js"></script>
<script src="https://www.gstatic.com/firebasejs/10.8.0/firebase-messaging-compat.js"></script>

<script>
// Initialisation Firebase avec la config serveur PHP
const firebaseConfig = <?php echo json_encode($firebase_config); ?>;

let auth, db, messaging, currentUser = null;
let googleTempUser = null; // Stockage temporaire du user Google pour l'étape finale

try {
    firebase.initializeApp(firebaseConfig);
    auth = firebase.auth();
    db = firebase.firestore();
    if (firebase.messaging.isSupported()) {
        messaging = firebase.messaging();
    }
    if (firebaseConfig.measurementId) {
        firebase.analytics();
    }
} catch (error) {
    console.error("Firebase init failed:", error);
}

// Session Auth listener globale
if (auth) {
    auth.onAuthStateChanged(function(user) {
        if (user) {
            currentUser = user;
            document.getElementById('auth-guest').style.display = 'none';
            document.getElementById('auth-logged').style.display = 'flex';
            document.getElementById('notif-wrapper').style.display = 'block';

            // Requête du document Firestore /users/{uid}
            db.collection('users').doc(user.uid).onSnapshot(function(doc) {
                if (doc.exists) {
                    const userData = doc.data();
                    
                    // Vérification de bannissement
                    if (userData.banned === true) {
                        alert("🚨 Votre compte a été suspendu par l'équipe administrative de FF MEA FRENCH. Contactez le support.");
                        auth.signOut();
                        window.location.href = 'index.php';
                        return;
                    }

                    // Mettre à jour les initiales avatar et points dropdown
                    const initial = userData.pseudo ? userData.pseudo.charAt(0).toUpperCase() : 'U';
                    const avatarNode = document.getElementById('nav-profile-avatar');
                    avatarNode.innerText = initial;
                    
                    document.getElementById('nav-user-points').innerText = "🪙 Points : " + (userData.points || 0);

                    // Si l'utilisateur possède un avatar personnalisé
                    if (userData.avatar) {
                        avatarNode.style.backgroundImage = `url('${userData.avatar}')`;
                        avatarNode.style.backgroundSize = 'cover';
                        avatarNode.innerText = '';
                    }

                    // Menu Admin par rôle
                    const role = userData.role;
                    if (['superadmin', 'moderateur', 'organisateur'].includes(role)) {
                        document.getElementById('nav-admin-link').style.display = 'inline-flex';
                    } else {
                        document.getElementById('nav-admin-link').style.display = 'none';
                    }

                    // Synchroniser la section Auth mobile du Drawer
                    const mobileAuth = document.getElementById('mobile-auth-section');
                    mobileAuth.innerHTML = `
                        <div style="display:flex; align-items:center; gap:12px; padding: 10px 0;">
                            <div style="width:40px; height:40px; border-radius:50%; background:linear-gradient(135deg, var(--ff-orange), var(--accent-cyan)); color:#fff; display:flex; align-items:center; justify-content:center; font-weight:700; font-size:16px;">${initial}</div>
                            <div>
                                <strong style="color:#fff; font-size:15px; display:block;">${userData.pseudo}</strong>
                                <span style="font-size:11px; color:var(--accent-gold); font-weight:700;">🪙 ${userData.points || 0} Points</span>
                            </div>
                        </div>
                        <a href="profil.php" onclick="toggleMobileMenu(false)" class="btn btn-ghost" style="width:100%; font-size:12px; padding:8px 0; display:flex;">Mon profil</a>
                        <button onclick="handleLogout(); toggleMobileMenu(false);" class="btn btn-danger" style="width:100%; font-size:12px; padding:8px 0; margin-top:5px;">Déconnexion</button>
                    `;

                    // Demander permission push si pas encore configuré
                    if (userData.pushEnabled === undefined) {
                        setTimeout(() => {
                            const modal = document.getElementById('push-permission-modal');
                            if (modal) modal.classList.add('open');
                        }, 2000);
                    }
                } else {
                    // C'est un nouvel utilisateur connecté via Google ! On déclenche l'étape intermédiaire
                    googleTempUser = user;
                    closeAuthModal();
                    document.getElementById('google-setup-modal').classList.add('open');
                }
            });

            // Écouter les notifications temps réel
            listenNotifications(user.uid);
        } else {
            currentUser = null;
            document.getElementById('auth-guest').style.display = 'flex';
            document.getElementById('auth-logged').style.display = 'none';
            document.getElementById('notif-wrapper').style.display = 'none';
            
            // Réinitialiser la section Auth mobile
            const mobileAuth = document.getElementById('mobile-auth-section');
            if (mobileAuth) {
                mobileAuth.innerHTML = `
                    <button onclick="openAuthModal('login'); toggleMobileMenu(false);" class="btn btn-ghost">Connexion</button>
                    <button onclick="openAuthModal('signup'); toggleMobileMenu(false);" class="btn btn-primary">S'inscrire</button>
                `;
            }
        }
    });
}

// Validation de l'étape finale Google
function handleGoogleSetupSubmit(e) {
    e.preventDefault();
    if (!googleTempUser) return;

    const pseudo = document.getElementById('google-setup-pseudo').value.trim();
    const idFF = document.getElementById('google-setup-idff').value.trim();
    const pays = document.getElementById('google-setup-pays').value;
    const errorNode = document.getElementById('google-setup-error');

    errorNode.style.display = 'none';

    // 1. Vérifier si le pseudo est unique dans Firestore
    db.collection('users').where('pseudo', '==', pseudo).get().then(snapshot => {
        if (!snapshot.empty) {
            errorNode.innerText = "❌ Ce pseudo Free Fire est déjà utilisé par un autre joueur.";
            errorNode.style.display = 'block';
            return;
        }

        // 2. Écrire le document utilisateur final dans Firestore
        db.collection('users').doc(googleTempUser.uid).set({
            pseudo: pseudo,
            email: googleTempUser.email,
            pays: pays,
            idFF: idFF || null,
            guilde: null,
            role: "membre",
            points: 10, // points de bienvenue !
            badges: ["premiere_inscription"],
            createdAt: firebase.firestore.FieldValue.serverTimestamp(),
            banned: false,
            avatar: googleTempUser.photoURL || ""
        }).then(() => {
            // Notification de bienvenue
            db.collection('notifications').add({
                userId: googleTempUser.uid,
                title: "👋 Bienvenue !",
                message: "Bienvenue sur FF MEA FRENCH ! Complète ton profil pour débloquer de nouveaux badges.",
                read: false,
                createdAt: firebase.firestore.FieldValue.serverTimestamp()
            });

            // Envoi de l'email via Resend proxy
            fetch('api/send-email.php', {
                method: 'POST',
                headers: { 'Content-Type': 'application/x-www-form-urlencoded' },
                body: `email=${encodeURIComponent(googleTempUser.email)}&pseudo=${encodeURIComponent(pseudo)}&type=welcome`
            });

            document.getElementById('google-setup-modal').classList.remove('open');
            window.location.href = 'profil.php';
        });
    });
}
// Demander permission de push FCM
function requestPushPermission(accept) {
    document.getElementById('push-permission-modal').classList.remove('open');
    if (!currentUser) return;

    if (accept) {
        if (!messaging) {
            console.warn("FCM messaging is not supported in this browser.");
            db.collection('users').doc(currentUser.uid).update({
                pushEnabled: false
            });
            return;
        }

        Notification.requestPermission().then(permission => {
            if (permission === 'granted') {
                messaging.getToken({
                    vapidKey: 'BIugAVxJ-LEsRkEL7GlKjzNJXTkFh7wu435yzKnCYeoIw72RKSWcp8cq_0t3Heuck8TX-SjbL08nAbM29K9k3Ng' // Clé VAPID configurée
                }).then(currentToken => {
                    if (currentToken) {
                        db.collection('users').doc(currentUser.uid).update({
                            fcmToken: currentToken,
                            pushEnabled: true
                        });
                        console.log("FCM Token saved successfully.");
                    } else {
                        console.warn("No FCM registration token available.");
                        db.collection('users').doc(currentUser.uid).update({
                            pushEnabled: false
                        });
                    }
                }).catch(err => {
                    console.error("An error occurred while retrieving token:", err);
                    db.collection('users').doc(currentUser.uid).update({
                        pushEnabled: false
                    });
                });
            } else {
                db.collection('users').doc(currentUser.uid).update({
                    pushEnabled: false
                });
            }
        });
    } else {
        db.collection('users').doc(currentUser.uid).update({
            pushEnabled: false
        });
    }
}

// Système de notifications
let notifUnsubscribe = null;
function listenNotifications(uid) {
    if (notifUnsubscribe) notifUnsubscribe();
    notifUnsubscribe = db.collection('notifications')
        .where('userId', '==', uid)
        .orderBy('createdAt', 'desc')
        .limit(10)
        .onSnapshot(function(snapshot) {
            const listContainer = document.getElementById('notif-list');
            const badge = document.getElementById('notif-badge');
            listContainer.innerHTML = '';
            
            let unreadCount = 0;
            if (snapshot.empty) {
                listContainer.innerHTML = '<div style="color: var(--text-muted); font-size: 12px; text-align: center; padding: 15px 0;">Aucune notification</div>';
                badge.style.display = 'none';
                return;
            }

            snapshot.forEach(function(doc) {
                const notif = doc.data();
                if (!notif.read) unreadCount++;

                let iconHtml = 'ℹ️';
                let typeColor = 'var(--accent-cyan)';
                if (notif.type === 'TOURNOI') {
                    iconHtml = '🎮';
                    typeColor = 'var(--ff-orange)';
                } else if (notif.type === 'ALERTE') {
                    iconHtml = '🚨';
                    typeColor = '#ef4444';
                } else if (notif.type === 'ANNONCE') {
                    iconHtml = '📢';
                    typeColor = 'var(--accent-gold)';
                }

                const item = document.createElement('div');
                item.style.padding = '8px';
                item.style.borderRadius = '6px';
                item.style.background = notif.read ? 'transparent' : 'rgba(255, 69, 0, 0.05)';
                item.style.border = '0.5px solid ' + (notif.read ? 'transparent' : 'rgba(255, 69, 0, 0.15)');
                item.style.fontSize = '12px';
                item.style.cursor = 'pointer';
                item.style.display = 'flex';
                item.style.gap = '8px';
                item.style.alignItems = 'flex-start';
                item.innerHTML = `
                    <div style="font-size: 16px; margin-top: 2px;">${iconHtml}</div>
                    <div style="flex-grow: 1;">
                        <div style="display:flex; justify-content:space-between; margin-bottom: 2px; gap: 10px;">
                            <span style="font-weight:700; color:${notif.read ? '#fff' : typeColor};">${notif.title || 'Notification'}</span>
                            <span style="font-size:9px; color:var(--text-muted); white-space: nowrap;">${formatTimeAgo(notif.createdAt)}</span>
                        </div>
                        <p style="color:var(--text-muted); margin: 0; line-height: 1.3;">${notif.message}</p>
                    </div>
                `;
                item.onclick = function() {
                    db.collection('notifications').doc(doc.id).update({ read: true }).then(() => {
                        if (notif.link) {
                            window.location.href = notif.link;
                        }
                    });
                };
                listContainer.appendChild(item);
            });

            if (unreadCount > 0) {
                badge.innerText = unreadCount;
                badge.style.display = 'flex';
            } else {
                badge.style.display = 'none';
            }
        });
}

function clearAllNotifications() {
    if (!currentUser) return;
    db.collection('notifications')
        .where('userId', '==', currentUser.uid)
        .where('read', '==', false)
        .get()
        .then(function(snapshot) {
            const batch = db.batch();
            snapshot.forEach(function(doc) {
                batch.update(doc.ref, { read: true });
            });
            return batch.commit();
        });
}

function formatTimeAgo(timestamp) {
    if (!timestamp) return 'Instant';
    const date = timestamp.toDate();
    const now = new Date();
    const diff = Math.floor((now - date) / 1000);
    if (diff < 60) return 'À l\'instant';
    if (diff < 3600) return 'Il y a ' + Math.floor(diff / 60) + ' min';
    if (diff < 86400) return 'Il y a ' + Math.floor(diff / 3600) + ' h';
    return date.toLocaleDateString();
}

function toggleNotifDropdown() {
    const dropdown = document.getElementById('notif-dropdown');
    dropdown.style.display = dropdown.style.display === 'none' ? 'block' : 'none';
}

// Fonctions d'interaction Navbar & Mobile Drawer
function toggleMobileMenu(open) {
    const drawer = document.getElementById('mobile-drawer');
    const overlay = document.getElementById('drawer-overlay');
    if (open) {
        drawer.style.right = '0';
        overlay.style.opacity = '1';
        overlay.style.pointerEvents = 'all';
        document.body.style.overflow = 'hidden'; // Bloquer le défilement de la page arrière-plan
    } else {
        drawer.style.right = '-280px';
        overlay.style.opacity = '0';
        overlay.style.pointerEvents = 'none';
        document.body.style.overflow = ''; // Restaurer le défilement
    }
}

// Modals Auth
function openAuthModal(tab) {
    document.getElementById('auth-modal').classList.add('open');
    toggleAuthTab(tab);
}
function closeAuthModal() {
    document.getElementById('auth-modal').classList.remove('open');
    document.getElementById('auth-error').style.display = 'none';
}
function toggleAuthTab(tab) {
    const loginForm = document.getElementById('login-form');
    const signupForm = document.getElementById('signup-form');
    const tabLogin = document.getElementById('tab-login-btn');
    const tabSignup = document.getElementById('tab-signup-btn');
    
    if (tab === 'login') {
        loginForm.style.display = 'block';
        signupForm.style.display = 'none';
        tabLogin.style.color = '#fff';
        tabLogin.style.borderBottomColor = 'var(--ff-orange)';
        tabSignup.style.color = 'var(--text-muted)';
        tabSignup.style.borderBottomColor = 'transparent';
    } else {
        loginForm.style.display = 'none';
        signupForm.style.display = 'block';
        tabLogin.style.color = 'var(--text-muted)';
        tabLogin.style.borderBottomColor = 'transparent';
        tabSignup.style.color = '#fff';
        tabSignup.style.borderBottomColor = 'var(--ff-orange)';
    }
}

// Soumission de formulaires d'authentification
function handleLoginSubmit(e) {
    e.preventDefault();
    const email = document.getElementById('login-email').value;
    const pass = document.getElementById('login-password').value;
    const errorNode = document.getElementById('auth-error');
    
    errorNode.style.display = 'none';
    auth.signInWithEmailAndPassword(email, pass)
        .then(() => {
            closeAuthModal();
            window.location.href = 'profil.php';
        })
        .catch(err => {
            errorNode.innerText = "❌ Connexion échouée : " + translateAuthError(err.code);
            errorNode.style.display = 'block';
        });
}

function handleSignupSubmit(e) {
    e.preventDefault();
    const pseudo = document.getElementById('signup-pseudo').value.trim();
    const idFF = document.getElementById('signup-idff').value.trim();
    const pays = document.getElementById('signup-pays').value;
    const email = document.getElementById('signup-email').value.trim();
    const pass = document.getElementById('signup-password').value;
    const errorNode = document.getElementById('auth-error');
    
    errorNode.style.display = 'none';

    // 1. Vérifier si le pseudo choisi est déjà utilisé dans Firestore
    db.collection('users').where('pseudo', '==', pseudo).get().then(snapshot => {
        if (!snapshot.empty) {
            errorNode.innerText = "❌ Ce pseudo Free Fire est déjà utilisé par un autre joueur.";
            errorNode.style.display = 'block';
            return;
        }

        // 2. Créer l'utilisateur dans Firebase Auth
        auth.createUserWithEmailAndPassword(email, pass)
            .then(cred => {
                // Créer le document utilisateur dans Firestore
                return db.collection('users').doc(cred.user.uid).set({
                    pseudo: pseudo,
                    email: email,
                    pays: pays,
                    idFF: idFF || null,
                    guilde: null,
                    role: "membre",
                    points: 10, // Bonus de bienvenue
                    badges: ["premiere_inscription"],
                    createdAt: firebase.firestore.FieldValue.serverTimestamp(),
                    banned: false,
                    avatar: ""
                }).then(() => {
                    // Envoyer la notification de bienvenue
                    db.collection('notifications').add({
                        userId: cred.user.uid,
                        title: "👋 Bienvenue !",
                        message: "Bienvenue sur FF MEA FRENCH ! Complète ton profil pour débloquer de nouveaux badges.",
                        read: false,
                        createdAt: firebase.firestore.FieldValue.serverTimestamp()
                    });
                    
                    // Envoyer l'email de bienvenue via notre proxy Resend PHP
                    fetch('api/send-email.php', {
                        method: 'POST',
                        headers: { 'Content-Type': 'application/x-www-form-urlencoded' },
                        body: `email=${encodeURIComponent(email)}&pseudo=${encodeURIComponent(pseudo)}&type=welcome`
                    });

                    // Si parrainé (présence de ref dans localStorage)
                    const refCode = localStorage.getItem('referralCode');
                    if (refCode) {
                        db.collection('users')
                            .where('referralCode', '==', refCode)
                            .limit(1)
                            .get()
                            .then(snapshot => {
                                if (!snapshot.empty) {
                                    const parrainDoc = snapshot.docs[0];
                                    // Ajouter +20 points au parrain
                                    parrainDoc.ref.update({
                                        points: firebase.firestore.FieldValue.increment(20)
                                    });
                                    // Notification au parrain
                                    db.collection('notifications').add({
                                        userId: parrainDoc.id,
                                        title: "💰 Bonus Parrainage",
                                        message: `Votre filleul ${pseudo} vient de s'inscrire ! +20 Points ajoutés.`,
                                        read: false,
                                        createdAt: firebase.firestore.FieldValue.serverTimestamp()
                                    });
                                }
                            });
                    }

                    closeAuthModal();
                    window.location.href = 'profil.php';
                });
            })
            .catch(err => {
                errorNode.innerText = "❌ Inscription échouée : " + translateAuthError(err.code);
                errorNode.style.display = 'block';
            });
    });
}


function handleGoogleSignIn() {
    const provider = new firebase.auth.GoogleAuthProvider();
    const errorNode = document.getElementById('auth-error');
    auth.signInWithPopup(provider)
        .then(() => {
            closeAuthModal();
            window.location.href = 'profil.php';
        })
        .catch(err => {
            errorNode.innerText = "❌ Connexion Google échouée : " + translateAuthError(err.code);
            errorNode.style.display = 'block';
        });
}

function handleLogout() {
    if (confirm("Voulez-vous vous déconnecter ?")) {
        auth.signOut().then(() => {
            window.location.href = 'index.php';
        });
    }
}

function translateAuthError(code) {
    switch(code) {
        case 'auth/invalid-email': return 'Adresse email invalide.';
        case 'auth/user-disabled': return 'Ce compte a été suspendu.';
        case 'auth/user-not-found': return 'Aucun utilisateur trouvé avec cet email.';
        case 'auth/wrong-password': return 'Mot de passe incorrect.';
        case 'auth/email-already-in-use': return 'Cet email est déjà lié à un compte.';
        case 'auth/weak-password': return 'Le mot de passe doit comporter au moins 6 caractères.';
        case 'auth/popup-closed-by-user': return 'La fenêtre Google s\'est refermée avant authentification.';
        default: return 'Une erreur inconnue s\'est produite. Veuillez réessayer.';
    }
}

// Recherche Globale Modale
function toggleSearchModal(open) {
    const modal = document.getElementById('search-modal');
    modal.classList.toggle('open', open);
    if (open) {
        document.getElementById('global-search-input').focus();
    }
}

function handleGlobalSearch(query) {
    const resultsContainer = document.getElementById('search-results');
    if (query.trim().length < 2) {
        resultsContainer.innerHTML = '<div style="color: var(--text-muted); font-size: 13px; text-align: center; padding: 20px 0;">Saisissez au moins 2 caractères pour lancer la recherche...</div>';
        return;
    }

    resultsContainer.innerHTML = '<div style="text-align:center; padding: 20px;"><div class="laura-writing-dot" style="display:inline-block; margin: 0 2px;"></div><div class="laura-writing-dot" style="display:inline-block; margin: 0 2px;"></div><div class="laura-writing-dot" style="display:inline-block; margin: 0 2px;"></div></div>';

    // Recherche parallèle sur les collections principales
    const searchTasks = [
        db.collection('users').where('pseudo', '>=', query).where('pseudo', '<=', query + '\uf8ff').limit(3).get(),
        db.collection('guildes').where('nom', '>=', query).where('nom', '<=', query + '\uf8ff').limit(3).get(),
        db.collection('tournaments').where('titre', '>=', query).where('titre', '<=', query + '\uf8ff').limit(3).get(),
        db.collection('vendeurs').where('nom', '>=', query).where('nom', '<=', query + '\uf8ff').limit(3).get(),
        db.collection('articles').where('titre', '>=', query).where('titre', '<=', query + '\uf8ff').limit(3).get()
    ];

    Promise.all(searchTasks).then(results => {
        resultsContainer.innerHTML = '';
        let found = false;

        const categories = [
            { name: '👥 JOUEURS', docs: results[0], link: 'profil.php?id=', labelKey: 'pseudo' },
            { name: '🛡️ GUILDES', docs: results[1], link: 'guildes.php?id=', labelKey: 'nom' },
            { name: '📅 TOURNOIS', docs: results[2], link: 'tournois.php?id=', labelKey: 'titre' },
            { name: '💎 VENDEURS', docs: results[3], link: 'marketplace.php?vendeur=', labelKey: 'nom' },
            { name: '📰 ACTUALITÉS', docs: results[4], link: 'actualites.php?slug=', labelKey: 'slug' }
        ];

        categories.forEach(cat => {
            if (!cat.docs.empty) {
                found = true;
                const section = document.createElement('div');
                section.innerHTML = `<h5 style="color:var(--accent-cyan); font-size:12px; font-weight:700; border-bottom:0.5px solid var(--border); padding-bottom:4px; margin-bottom:6px;">${cat.name}</h5>`;
                
                const list = document.createElement('div');
                list.style.display = 'flex';
                list.style.flexDirection = 'column';
                list.style.gap = '6px';
                
                cat.docs.forEach(doc => {
                    const data = doc.data();
                    const item = document.createElement('a');
                    item.href = cat.link + (cat.labelKey === 'slug' ? data.slug : doc.id);
                    item.style.color = '#fff';
                    item.style.textDecoration = 'none';
                    item.style.padding = '8px';
                    item.style.background = 'var(--bg-card2)';
                    item.style.borderRadius = '6px';
                    item.style.fontSize = '13px';
                    item.style.display = 'block';
                    item.innerText = data[cat.labelKey === 'slug' ? 'titre' : cat.labelKey] + (data.pays ? ` (${data.pays})` : '');
                    list.appendChild(item);
                });
                
                section.appendChild(list);
                resultsContainer.appendChild(section);
            }
        });

        if (!found) {
            resultsContainer.innerHTML = '<div style="color: var(--text-muted); font-size: 13px; text-align: center; padding: 20px 0;">Aucun résultat correspondant dans notre base.</div>';
        }
    });
}

// Fermer les dropdowns sur click extérieur
window.addEventListener('click', function(e) {
    const notifWrapper = document.getElementById('notif-wrapper');
    const notifDropdown = document.getElementById('notif-dropdown');
    if (notifWrapper && !notifWrapper.contains(e.target) && notifDropdown) {
        notifDropdown.style.display = 'none';
    }
});

// Animations d'apparition (Scroll Reveal)
const observer = new IntersectionObserver((entries) => {
    entries.forEach(entry => {
        if (entry.isIntersecting) {
            entry.target.classList.add('active');
        }
    });
}, { threshold: 0.1 });

document.addEventListener("DOMContentLoaded", function() {
    document.querySelectorAll('.fade-in').forEach(el => observer.observe(el));
});
</script>
</body>
</html>
