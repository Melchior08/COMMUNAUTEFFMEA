<?php
$page_title = "Mon Profil - Espace Joueur FF";
require_once __DIR__ . '/header.php';
?>

<main style="max-width: 1000px; margin: 0 auto; padding: 120px 20px 80px; font-family: 'Exo 2';">

    <!-- Écran de chargement initial de session -->
    <div id="profile-loading" style="text-align: center; padding: 100px 0;">
        <h3 class="logo-font" style="font-size: 24px; color: var(--accent-cyan); margin-bottom: 20px;">Chargement de votre profil sécurisé...</h3>
        <div class="laura-writing-dot" style="display:inline-block; margin: 0 4px;"></div>
        <div class="laura-writing-dot" style="display:inline-block; margin: 0 4px;"></div>
        <div class="laura-writing-dot" style="display:inline-block; margin: 0 4px;"></div>
    </div>

    <!-- Contenu Principal Profil (Masqué par défaut) -->
    <div id="profile-content" style="display: none;">
        
        <!-- Carte de profil / Header -->
        <style>
        /* Responsivité Espace Profil */
        @media (max-width: 599px) {
          .profile-header-container {
            flex-direction: column !important;
            align-items: center !important;
            text-align: center !important;
            margin-left: 0 !important;
            padding-top: 60px !important;
          }
          #profile-avatar {
            left: 50% !important;
            transform: translateX(-50%) !important;
          }
          .profile-split-layout {
            grid-template-columns: 1fr !important;
            gap: 20px !important;
          }
        }
        </style>

        <div class="card" style="padding: 0; overflow: hidden; margin-bottom: 40px;">
            <!-- Bannière Dégradée -->
            <div style="height: 140px; background: linear-gradient(135deg, var(--ff-orange), var(--accent-cyan));"></div>
            
            <div style="padding: 0 30px 30px; position: relative;">
                <!-- Avatar flottant -->
                <div id="profile-avatar" style="width: 100px; height: 100px; border-radius: 50%; background: linear-gradient(135deg, var(--bg-card2), var(--bg-card)); border: 3px solid var(--bg-primary); position: absolute; top: -50px; left: 30px; display: flex; align-items: center; justify-content: center; font-size: 36px; font-weight: 700; color: var(--ff-orange); font-family: 'Rajdhani'; box-shadow: var(--glow-orange);">
                    J
                </div>

                <div class="profile-header-container" style="margin-left: 120px; padding-top: 15px; display: flex; flex-wrap: wrap; justify-content: space-between; align-items: center; gap: 15px;">
                    <div>
                        <h1 id="profile-pseudo" class="logo-font" style="font-size: 32px; color: #fff; margin:0; line-height: 1;">Joueur</h1>
                        <p style="color: var(--text-muted); font-size: 13px; margin-top: 5px;" id="profile-sub-meta">Membre depuis le 10/02/2026 · Maroc</p>
                    </div>
                    <button onclick="openEditProfileModal()" class="btn btn-ghost" style="padding: 8px 16px; font-size: 12px; border-color: rgba(255,255,255,0.15); color: #fff;">✏️ Modifier le profil</button>
                </div>
            </div>
        </div>

        <!-- STATS GRILLE (4 Colonnes) -->
        <div style="display: grid; grid-template-columns: repeat(auto-fit, minmax(200px, 1fr)); gap: 20px; margin-bottom: 40px;">
            
            <div class="card2" style="text-align: center; border-left: 3px solid var(--ff-orange);">
                <span style="color: var(--text-muted); font-size: 11px; display: block; text-transform: uppercase;">Tournois Joués</span>
                <strong class="numbers-font" id="stat-tournaments-played" style="font-size: 26px; color: #fff; display: block; margin-top: 4px;">0</strong>
            </div>

            <div class="card2" style="text-align: center; border-left: 3px solid var(--accent-green);">
                <span style="color: var(--text-muted); font-size: 11px; display: block; text-transform: uppercase;">Victoires / Tops 1</span>
                <strong class="numbers-font" id="stat-victories" style="font-size: 26px; color: var(--accent-green); display: block; margin-top: 4px;">0</strong>
            </div>

            <div class="card2" style="text-align: center; border-left: 3px solid var(--accent-cyan);">
                <span style="color: var(--text-muted); font-size: 11px; display: block; text-transform: uppercase;">Kills Déclarés</span>
                <strong class="numbers-font" id="stat-kills" style="font-size: 26px; color: var(--accent-cyan); display: block; margin-top: 4px;">0</strong>
            </div>

            <div class="card2" style="text-align: center; border-left: 3px solid var(--accent-gold);">
                <span style="color: var(--text-muted); font-size: 11px; display: block; text-transform: uppercase;">Points de Communauté</span>
                <strong class="numbers-font" id="stat-community-points" style="font-size: 26px; color: var(--accent-gold); display: block; margin-top: 4px;">0</strong>
            </div>

        </div>

        <!-- Layout Deux Colonnes -->
        <div class="profile-split-layout" style="display: grid; grid-template-columns: 2fr 1fr; gap: 30px; align-items: start;">
            
            <!-- Colonne Gauche : Badges & Historique -->
            <div style="display: flex; flex-direction: column; gap: 30px;">
                <!-- Badges -->
                <div class="card">
                    <h3 class="logo-font" style="font-size: 22px; color: #fff; margin-bottom: 20px; border-bottom: 0.5px solid var(--border); padding-bottom: 10px;">🛡️ BADGES DÉBLOQUÉS</h3>
                    <div id="badges-grid" style="display: grid; grid-template-columns: repeat(auto-fit, minmax(130px, 1fr)); gap: 15px;">
                        <!-- Inséré par JS -->
                    </div>
                </div>

                <!-- Timeline Historique -->
                <div class="card">
                    <h3 class="logo-font" style="font-size: 22px; color: #fff; margin-bottom: 20px; border-bottom: 0.5px solid var(--border); padding-bottom: 10px;">📜 HISTORIQUE D'ACTIVITÉ</h3>
                    <div id="timeline-container" style="display: flex; flex-direction: column; gap: 15px;">
                        <!-- Inséré par JS -->
                    </div>
                </div>
            </div>

            <!-- Colonne Droite : Parrainage & Liens -->
            <div style="display: flex; flex-direction: column; gap: 30px;">
                <!-- Parrainage -->
                <div class="card" style="border-color: rgba(255, 215, 0, 0.3); background: rgba(255, 215, 0, 0.02);">
                    <h3 class="logo-font" style="font-size: 20px; color: var(--accent-gold); margin-bottom: 12px; display: flex; align-items: center; gap: 6px;">
                        🤝 PARRAINAGE
                    </h3>
                    <p style="color: var(--text-muted); font-size: 12px; line-height: 1.5; margin-bottom: 15px;">Partagez votre code unique. Gagnez <strong>+20 points</strong> pour chaque filleul actif s'inscrivant via votre lien !</p>
                    
                    <div style="background: var(--bg-card2); border: 0.5px solid var(--border); border-radius: 8px; padding: 12px; text-align: center; margin-bottom: 15px;">
                        <span style="font-size: 10px; color: var(--text-muted); text-transform: uppercase; display: block; margin-bottom: 4px;">Votre Code Unique</span>
                        <strong class="numbers-font" id="referral-code-text" style="font-size: 18px; color: #fff; letter-spacing: 1px;">FF-XXXX</strong>
                    </div>

                    <button onclick="copyReferralLink()" class="btn btn-primary" style="width: 100%; font-size: 12px;">Copier le lien d'invitation</button>
                </div>
            </div>

        </div>

    </div>

</main>

<!-- Modal Édition Profil -->
<div id="edit-profile-modal" class="modal">
    <div class="modal-content" style="max-width: 420px;">
        <button onclick="toggleEditProfileModal(false)" class="modal-close">&times;</button>
        <h3 class="logo-font" style="font-size: 24px; color: var(--accent-cyan); margin-bottom: 20px;">✏️ Modifier mon Profil</h3>
        
        <form id="edit-profile-form" onsubmit="handleProfileUpdate(event)">
            <div class="form-group">
                <label class="form-label">Pseudo Free Fire</label>
                <input type="text" id="edit-pseudo" class="form-control" required>
            </div>
            <div class="form-group">
                <label class="form-label">ID Joueur Free Fire</label>
                <input type="text" id="edit-idff" class="form-control" required>
            </div>
            <div class="form-group">
                <label class="form-label">Pays</label>
                <select id="edit-pays" class="form-control" style="background: var(--bg-card2);" required>
                    <option value="Algérie">Algérie</option>
                    <option value="Cameroun">Cameroun</option>
                    <option value="Côte d'Ivoire">Côte d'Ivoire</option>
                    <option value="Maroc">Maroc</option>
                    <option value="Sénégal">Sénégal</option>
                    <option value="Tunisie">Tunisie</option>
                </select>
            </div>
            <div class="form-group">
                <label class="form-label">Avatar personnalisé URL (Cloudinary / Lien image)</label>
                <input type="url" id="edit-avatar" class="form-control" placeholder="https://res.cloudinary.com/...">
            </div>
            <button type="submit" class="btn btn-primary" style="width: 100%; margin-top: 15px;">Enregistrer les modifications</button>
        </form>
    </div>
</div>

<script>
let referralCode = '';

document.addEventListener("DOMContentLoaded", function() {
    // Vérifier l'état de connexion après un court délai
    setTimeout(() => {
        if (!auth) return;
        
        auth.onAuthStateChanged(user => {
            if (user) {
                loadUserProfile(user.uid);
            } else {
                // Si pas connecté, rediriger vers l'accueil et ouvrir le login modal
                alert("🔒 Espace réservé aux membres connectés. Redirection vers l'accueil...");
                window.location.href = 'index.php';
                // Stocker une commande d'ouverture de modal dans localStorage
                localStorage.setItem('trigger_auth_login', 'true');
            }
        });
    }, 1000);
});

// Charger le profil depuis Firestore
function loadUserProfile(uid) {
    db.collection('users').doc(uid).onSnapshot(doc => {
        if (!doc.exists) return;
        
        const u = doc.data();

        // Cacher chargement et afficher contenu
        document.getElementById('profile-loading').style.display = 'none';
        document.getElementById('profile-content').style.display = 'block';

        // Infos de base
        document.getElementById('profile-pseudo').innerText = u.pseudo;
        
        const createdDate = u.createdAt ? u.createdAt.toDate().toLocaleDateString() : 'N/A';
        document.getElementById('profile-sub-meta').innerText = `Membre depuis le ${createdDate} · ${u.pays} · ID: ${u.idFF || 'Non renseigné'}`;

        // Avatar
        const avatarNode = document.getElementById('profile-avatar');
        if (u.avatar) {
            avatarNode.style.backgroundImage = `url('${u.avatar}')`;
            avatarNode.style.backgroundSize = 'cover';
            avatarNode.innerText = '';
        } else {
            avatarNode.style.backgroundImage = 'none';
            avatarNode.innerText = u.pseudo.charAt(0).toUpperCase();
        }

        // Stats
        document.getElementById('stat-community-points').innerText = u.points || 0;
        
        // Générer le code de parrainage s'il n'existe pas
        if (!u.referralCode) {
            const code = 'FF-' + Math.floor(1000 + Math.random() * 9000);
            db.collection('users').doc(uid).update({ referralCode: code });
        } else {
            referralCode = u.referralCode;
            document.getElementById('referral-code-text').innerText = u.referralCode;
        }

        // Requêtes secondaires : Tournois, Kills, Victoires
        db.collection('players').where('pseudo', '==', u.pseudo).get().then(snapshot => {
            if (!snapshot.empty) {
                const p = snapshot.docs[0].data();
                document.getElementById('stat-tournaments-played').innerText = p.tournoisJoues || 0;
                document.getElementById('stat-victories').innerText = p.victoires || 0;
                document.getElementById('stat-kills').innerText = p.kills || 0;
            }
        });

        // Badges débloqués
        renderBadges(u.badges || ['Première inscription']);

        // Timeline Historique
        renderTimeline(uid);
    });
}

const badgeLibrary = {
    'Première inscription': { desc: 'Bienvenue sur la plateforme', icon: '🎖️', color: 'var(--accent-cyan)' },
    'Premier tournoi': { desc: 'Premier match compétitif joué', icon: '🎮', color: 'var(--ff-orange)' },
    'Top 10': { desc: 'Entré dans le Top 10 hebdomadaire', icon: '🏆', color: 'var(--accent-gold)' },
    'Ancien': { desc: 'Membre fidèle depuis 6 mois', icon: '🛡️', color: 'var(--accent-green)' },
    'Ambassadeur': { desc: 'Parrain de 5 joueurs actifs', icon: '👑', color: '#a855f7' }
};

function renderBadges(unlocked) {
    const container = document.getElementById('badges-grid');
    container.innerHTML = '';

    Object.keys(badgeLibrary).forEach(key => {
        const isUnlocked = unlocked.includes(key);
        const b = badgeLibrary[key];

        const card = document.createElement('div');
        card.style.background = isUnlocked ? 'var(--bg-card2)' : 'rgba(255,255,255,0.01)';
        card.style.border = '0.5px solid ' + (isUnlocked ? 'var(--border)' : 'rgba(255,255,255,0.02)');
        card.style.borderRadius = '8px';
        card.style.padding = '15px';
        card.style.textAlign = 'center';
        card.style.opacity = isUnlocked ? '1' : '0.35';
        card.innerHTML = `
            <div style="font-size:32px; filter:${isUnlocked ? `drop-shadow(0 0 5px ${b.color})` : 'none'}; margin-bottom:8px;">${b.icon}</div>
            <strong style="color:${isUnlocked ? '#fff' : 'var(--text-muted)'}; font-size:12px; display:block; line-height:1.2;">${key}</strong>
            <span style="font-size:10px; color:var(--text-muted); display:block; margin-top:4px;">${b.desc}</span>
        `;
        container.appendChild(card);
    });
}

function renderTimeline(uid) {
    const container = document.getElementById('timeline-container');
    container.innerHTML = '';

    // Chercher les inscriptions du joueur
    db.collection('inscriptions').where('userId', '==', uid).limit(5).get().then(snapshot => {
        if (snapshot.empty) {
            container.innerHTML = '<div style="color:var(--text-muted); font-size:12px; text-align:center; padding:10px 0;">Aucune activité enregistrée.</div>';
            return;
        }

        snapshot.forEach(doc => {
            const reg = doc.data();
            const date = reg.createdAt ? reg.createdAt.toDate().toLocaleDateString() : 'Récemment';
            
            const item = document.createElement('div');
            item.style.padding = '10px 15px';
            item.style.background = 'var(--bg-card2)';
            item.style.borderRadius = '6px';
            item.style.borderLeft = '3px solid var(--ff-orange)';
            item.style.fontSize = '13px';
            item.innerHTML = `
                <div style="display:flex; justify-content:space-between; margin-bottom:2px;">
                    <strong style="color:#fff;">📅 Inscription validée</strong>
                    <span style="font-size:10px; color:var(--text-muted);">${date}</span>
                </div>
                <p style="color:var(--text-muted);">Inscription au tournoi Free Fire validée.</p>
            `;
            container.appendChild(item);
        });
    });
}

// Parrainage copy link
function copyReferralLink() {
    if (!referralCode) return;
    
    // Déterminer l'URL d'inscription parrainée
    const url = window.location.origin + window.location.pathname.replace('profil.php', 'index.php') + '?ref=' + referralCode;
    
    navigator.clipboard.writeText(url).then(() => {
        alert("🎉 Lien de parrainage copié dans votre presse-papiers !\n" + url);
    });
}

// Modal d'édition
function openEditProfileModal() {
    if (!currentUser) return;
    
    db.collection('users').doc(currentUser.uid).get().then(doc => {
        if (doc.exists) {
            const u = doc.data();
            document.getElementById('edit-pseudo').value = u.pseudo || '';
            document.getElementById('edit-idff').value = u.idFF || '';
            document.getElementById('edit-pays').value = u.pays || 'Maroc';
            document.getElementById('edit-avatar').value = u.avatar || '';
            
            toggleEditProfileModal(true);
        }
    });
}

function toggleEditProfileModal(open) {
    const modal = document.getElementById('edit-profile-modal');
    modal.classList.toggle('open', open);
}

function handleProfileUpdate(e) {
    e.preventDefault();
    const pseudo = document.getElementById('edit-pseudo').value;
    const idFF = document.getElementById('edit-idff').value;
    const pays = document.getElementById('edit-pays').value;
    const avatar = document.getElementById('edit-avatar').value;

    db.collection('users').doc(currentUser.uid).update({
        pseudo: pseudo,
        idFF: idFF,
        pays: pays,
        avatar: avatar
    }).then(() => {
        // Mettre également à jour ou insérer dans /players pour le classement
        db.collection('players').doc(currentUser.uid).set({
            pseudo: pseudo,
            idFF: idFF,
            pays: pays,
            avatarUrl: avatar,
            updatedAt: firebase.firestore.FieldValue.serverTimestamp()
        }, { merge: true });

        alert("👍 Profil mis à jour avec succès !");
        toggleEditProfileModal(false);
    });
}
</script>

<?php require_once __DIR__ . '/footer.php'; ?>
