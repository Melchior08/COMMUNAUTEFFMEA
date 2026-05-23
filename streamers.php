<?php
$page_title = "Streamers Partenaires - FF MEA";
require_once __DIR__ . '/header.php';
?>

<main style="max-width: 1200px; margin: 0 auto; padding: 120px 20px 80px; font-family: 'Exo 2';">

    <!-- En-tête Page -->
    <div style="text-align: center; margin-bottom: 50px;">
        <h1 style="font-size: 40px; color: #fff; text-transform: uppercase;">🎥 STREAMERS & CRÉATEURS</h1>
        <p style="color: var(--text-muted); font-size: 15px; margin-top: 5px;">Découvre les créateurs de contenu officiels de la communauté FF MEA FRENCH.</p>
        <div style="width: 60px; height: 3px; background: var(--ff-orange); margin: 15px auto 0; border-radius: 2px;"></div>
    </div>

    <!-- Filtres -->
    <div class="card" style="padding: 20px; margin-bottom: 40px; display: flex; flex-wrap: wrap; gap: 15px; align-items: center; justify-content: space-between; background: var(--bg-card);">
        <div style="display: flex; background: var(--bg-primary); border-radius: 8px; padding: 4px; border: 0.5px solid var(--border); flex-wrap: wrap;">
            <button onclick="filterStreamers('all')" id="tab-st-all" class="btn" style="padding: 6px 16px; font-size: 12px; background: var(--ff-orange); color:#fff;">Tous</button>
            <button onclick="filterStreamers('YouTube')" id="tab-st-YouTube" class="btn" style="padding: 6px 16px; font-size: 12px; background: transparent; color: var(--text-muted);">YouTube</button>
            <button onclick="filterStreamers('TikTok')" id="tab-st-TikTok" class="btn" style="padding: 6px 16px; font-size: 12px; background: transparent; color: var(--text-muted);">TikTok</button>
            <button onclick="filterStreamers('Twitch')" id="tab-st-Twitch" class="btn" style="padding: 6px 16px; font-size: 12px; background: transparent; color: var(--text-muted);">Twitch</button>
            <button onclick="filterStreamers('live')" id="tab-st-live" class="btn" style="padding: 6px 16px; font-size: 12px; background: transparent; color: var(--text-muted); color: #ef4444;">🔴 Live</button>
        </div>

        <div style="font-size: 13px; color: var(--text-muted);">
            Envie de nous rejoindre ? Remplis le formulaire en bas de page !
        </div>
    </div>

    <!-- Grille Streamers -->
    <div id="streamers-grid" style="display: grid; grid-template-columns: repeat(auto-fit, minmax(280px, 1fr)); gap: 25px; margin-bottom: 60px;">
        <!-- Chargé par JS -->
        <div style="text-align: center; color: var(--text-muted); grid-column: 1/-1; padding: 40px 0;">
            <div class="laura-writing-dot" style="display:inline-block; margin:0 3px;"></div>
            <div class="laura-writing-dot" style="display:inline-block; margin:0 3px;"></div>
            <div class="laura-writing-dot" style="display:inline-block; margin:0 3px;"></div>
        </div>
    </div>

    <!-- Formulaire Devenir Partenaire -->
    <section class="fade-in" style="max-width: 700px; margin: 0 auto; background: var(--bg-card); border: 0.5px solid var(--border); border-radius: 12px; padding: 40px 30px;">
        <div style="text-align: center; margin-bottom: 30px;">
            <h2 style="font-size: 28px; color: #fff; text-transform: uppercase;">🤝 DEVENIR STREAMER PARTENAIRE</h2>
            <p style="color: var(--text-muted); font-size: 13px; margin-top: 5px;">Tu as une communauté et tu publies du Free Fire ? Postule pour obtenir ton badge officiel !</p>
        </div>

        <form id="streamer-apply-form" onsubmit="handleStreamerApply(event)">
            <div style="display: grid; grid-template-columns: 1fr 1fr; gap: 15px;">
                <div class="form-group">
                    <label class="form-label">Nom de la Chaîne / Pseudo</label>
                    <input type="text" id="app-name" class="form-control" required placeholder="ex: Viper_Gaming">
                </div>
                <div class="form-group">
                    <label class="form-label">Plateforme principale</label>
                    <select id="app-platform" class="form-control" style="background: var(--bg-card2);" required>
                        <option value="YouTube">YouTube Gaming</option>
                        <option value="TikTok">TikTok Live</option>
                        <option value="Twitch">Twitch</option>
                    </select>
                </div>
            </div>

            <div style="display: grid; grid-template-columns: 1fr 1fr; gap: 15px;">
                <div class="form-group">
                    <label class="form-label">Lien de la Chaîne</label>
                    <input type="url" id="app-link" class="form-control" required placeholder="https://youtube.com/c/...">
                </div>
                <div class="form-group">
                    <label class="form-label">Nombre d'abonnés (Followers)</label>
                    <input type="number" id="app-followers" class="form-control" required placeholder="ex: 15000">
                </div>
            </div>

            <div class="form-group">
                <label class="form-label">Pays</label>
                <select id="app-pays" class="form-control" style="background: var(--bg-card2);" required>
                    <option value="Algérie">Algérie</option>
                    <option value="Cameroun">Cameroun</option>
                    <option value="Côte d'Ivoire">Côte d'Ivoire</option>
                    <option value="Maroc">Maroc</option>
                    <option value="Sénégal">Sénégal</option>
                    <option value="Tunisie">Tunisie</option>
                </select>
            </div>

            <div class="form-group">
                <label class="form-label">Présentez-vous brièvement (Vos horaires de stream, vos motivations...)</label>
                <textarea id="app-desc" class="form-control" rows="4" required placeholder="Dis-nous en plus sur ton contenu..."></textarea>
            </div>

            <button type="submit" class="btn btn-primary" style="width: 100%; margin-top: 15px;">Envoyer ma Candidature</button>
        </form>
    </section>

</main>

<script>
// Mock data pour peupler les streamers si vide dans Firestore
const fallbackStreamers = [
    { id: 'st1', nom: 'SNAKE_FF_OFFICIEL', plateforme: 'YouTube', lienChaine: 'https://youtube.com', pays: 'Sénégal', followers: '140,000', badge: 'PARTENAIRE OFFICIEL', statutLive: true, popularite: 95, viewCount: 420, approuve: true },
    { id: 'st2', nom: 'AMIRA_FF_GIRL', plateforme: 'TikTok', lienChaine: 'https://tiktok.com', pays: 'Maroc', followers: '95,000', badge: 'CERTIFIÉ', statutLive: false, popularite: 70, viewCount: 0, approuve: true },
    { id: 'st3', nom: 'KHALED_FF_KING', plateforme: 'YouTube', lienChaine: 'https://youtube.com', pays: 'Algérie', followers: '310,000', badge: 'PARTENAIRE OFFICIEL', statutLive: true, popularite: 90, viewCount: 150, approuve: true },
    { id: 'st4', nom: 'IVORY_VIPER_FF', plateforme: 'TikTok', lienChaine: 'https://tiktok.com', pays: 'Côte d\'Ivoire', followers: '52,000', badge: 'MEMBRE', statutLive: false, popularite: 45, viewCount: 0, approuve: true },
    { id: 'st5', nom: 'MAROC_NINJA_FF', plateforme: 'Twitch', lienChaine: 'https://twitch.tv', pays: 'Maroc', followers: '12,500', badge: 'CERTIFIÉ', statutLive: true, popularite: 60, viewCount: 88, approuve: true }
];

let allStreamers = [];
let currentFilter = 'all';

document.addEventListener("DOMContentLoaded", function() {
    setTimeout(() => {
        if (db) {
            loadStreamersDatabase();
        }
    }, 1000);
});

function loadStreamersDatabase() {
    db.collection('streamers').where('approuve', '==', true).onSnapshot(snapshot => {
        allStreamers = [];
        if (snapshot.empty) {
            // Seeder les streamers de mock
            fallbackStreamers.forEach(s => {
                db.collection('streamers').doc(s.id).set({
                    ...s,
                    createdAt: firebase.firestore.FieldValue.serverTimestamp()
                });
            });
            return;
        }

        snapshot.forEach(doc => {
            allStreamers.push({ id: doc.id, ...doc.data() });
        });

        applyStreamersFilter();
    });
}

function filterStreamers(platform) {
    currentFilter = platform;
    ['all', 'YouTube', 'TikTok', 'Twitch', 'live'].forEach(p => {
        const btn = document.getElementById('tab-st-' + p);
        if (p === platform) {
            btn.style.background = 'var(--ff-orange)';
            btn.style.color = '#fff';
        } else {
            btn.style.background = 'transparent';
            btn.style.color = 'var(--text-muted)';
        }
    });

    applyStreamersFilter();
}

function applyStreamersFilter() {
    const grid = document.getElementById('streamers-grid');
    grid.innerHTML = '';

    let filtered = [...allStreamers];

    if (currentFilter === 'live') {
        filtered = filtered.filter(s => s.statutLive === true);
    } else if (currentFilter !== 'all') {
        filtered = filtered.filter(s => s.plateforme === currentFilter);
    }

    if (filtered.length === 0) {
        grid.innerHTML = '<div style="color:var(--text-muted); font-size:14px; text-align:center; grid-column:1/-1; padding:40px 0;">Aucun streamer ne correspond au critère.</div>';
        return;
    }

    filtered.forEach(s => {
        let platformColor = 'linear-gradient(135deg, #a855f7, #6b21a8)'; // Twitch par défaut
        let iconHTML = '';

        if (s.plateforme === 'YouTube') {
            platformColor = 'linear-gradient(135deg, #ef4444, #b91c1c)';
            iconHTML = '<svg width="18" height="18" fill="currentColor" viewBox="0 0 24 24" style="margin-right:6px; vertical-align:middle;"><path d="M23.498 6.163a3.003 3.003 0 0 0-2.11-2.11C19.517 3.545 12 3.545 12 3.545s-7.517 0-9.388.508a3.003 3.003 0 0 0-2.11 2.11C0 8.033 0 12 0 12s0 3.967.502 5.837a3.003 3.003 0 0 0 2.11 2.11c1.871.508 9.388.508 9.388.508s7.517 0 9.388-.508a3.003 3.003 0 0 0 2.11-2.11C24 15.967 24 12 24 12s0-3.967-.502-5.837zM9.545 15.568V8.432L15.818 12l-6.273 3.568z"/></svg>';
        } else if (s.plateforme === 'TikTok') {
            platformColor = 'linear-gradient(135deg, #00f2fe, #4facfe)';
            iconHTML = '<svg width="18" height="18" fill="currentColor" viewBox="0 0 24 24" style="margin-right:6px; vertical-align:middle;"><path d="M12.525.07c1.29-.05 2.58-.06 3.87-.06.08 1.63.7 3.2 1.87 4.31 1.09.96 2.51 1.48 3.97 1.54v3.31c-1.78-.05-3.52-.72-4.88-.93-.02 2.92.01 5.84-.02 8.76-.08 2.37-1.34 4.67-3.48 5.75-2.07 1.09-4.67 1.05-6.69-.12-2.12-1.21-3.37-3.66-3.19-6.09.11-2.06 1.25-4.04 3.12-4.96 1.26-.64 2.7-.8 4.09-.47V13.8c-.88-.28-1.85-.2-2.65.29-.98.58-1.57 1.68-1.52 2.8.04 1.15.72 2.22 1.76 2.69 1.15.54 2.58.37 3.54-.46.75-.62 1.15-1.62 1.12-2.59V.07z"/></svg>';
        } else {
            iconHTML = '<svg width="18" height="18" fill="currentColor" viewBox="0 0 24 24" style="margin-right:6px; vertical-align:middle;"><path d="M11.571 4.714h1.715v-1.715h-1.715v1.715zm0 4.286h1.715v-3.429h-1.715v3.429zm5.143-6h-8.572c-1.137 0-2.057.919-2.057 2.057v14.286c0 1.137.92 2.057 2.057 2.057h8.572c1.137 0 2.057-.92 2.057-2.057v-14.286c0-1.138-.92-2.057-2.057-2.057zm.343 16.343c0 .19-.153.343-.343.343h-8.572a.343.343 0 0 1-.343-.343v-14.286c0-.19.153-.343.343-.343h8.572c.19 0 .343.153.343.343v14.286z"/></svg>';
        }

        let badgeStyle = 'background: rgba(255,255,255,0.05); color:#fff; border: 0.5px solid var(--border);';
        if (s.badge === 'PARTENAIRE OFFICIEL') {
            badgeStyle = 'background: rgba(255,215,0,0.1); color:var(--accent-gold); border: 0.5px solid rgba(255,215,0,0.3);';
        } else if (s.badge === 'CERTIFIÉ') {
            badgeStyle = 'background: rgba(0,229,255,0.1); color:var(--accent-cyan); border: 0.5px solid rgba(0,229,255,0.3);';
        }

        let liveBadge = '';
        if (s.statutLive) {
            liveBadge = `
                <span style="position: absolute; top: 12px; left: 12px; display: flex; align-items: center; gap: 4px; background: #ef4444; color:#fff; font-size:10px; font-weight:700; padding: 2px 6px; border-radius: 4px; animation: pulse-live 1.5s infinite;">
                    <span style="width: 5px; height: 5px; background: #fff; border-radius: 50%;"></span> LIVE
                </span>
                <span style="position: absolute; top: 12px; right: 12px; background: rgba(0,0,0,0.4); color:#fff; font-size:10px; font-weight:700; padding: 2px 6px; border-radius: 4px; font-family:'Orbitron';">${s.viewCount || 0} SPECTATEURS</span>
            `;
        } else {
            liveBadge = `
                <span style="position: absolute; top: 12px; left: 12px; background: rgba(0,0,0,0.4); color: var(--text-muted); font-size:10px; font-weight:700; padding: 2px 6px; border-radius: 4px;">HORS LIGNE</span>
            `;
        }

        const card = document.createElement('div');
        card.className = 'card fade-in active';
        card.style.padding = '0';
        card.style.overflow = 'hidden';
        card.style.display = 'flex';
        card.style.flexDirection = 'column';
        card.style.justifyContent = 'space-between';
        card.innerHTML = `
            <div style="height: 110px; background: ${platformColor}; position: relative; display: flex; align-items: center; justify-content: center;">
                ${liveBadge}
                <svg width="40" height="40" fill="currentColor" style="color: #fff; opacity: 0.4;" viewBox="0 0 24 24"><path d="M12 2C6.48 2 2 6.48 2 12s4.48 10 10 10 10-4.48 10-10S17.52 2 12 2zm1 14h-2v-2h2v2zm0-4h-2V7h2v5z"/></svg>
            </div>
            <div style="padding: 20px; flex-grow: 1; display: flex; flex-direction: column; justify-content: space-between; gap: 15px;">
                <div>
                    <div style="display:flex; justify-content:space-between; align-items:center; margin-bottom:8px;">
                        <span class="tag" style="${badgeStyle}">${s.badge}</span>
                        <span style="font-size:12px; color:var(--text-muted);">${getCountryEmoji(s.pays)} ${s.pays}</span>
                    </div>
                    <h3 class="logo-font" style="font-size: 20px; color: #fff; margin: 0;">${s.nom}</h3>
                    <div style="font-size: 13px; color: var(--text-muted); margin-top: 5px; display:flex; align-items:center;">
                        ${iconHTML} ${s.plateforme} Gaming
                    </div>
                </div>
                
                <div>
                    <!-- Popularity Bar -->
                    <div style="margin-bottom:12px;">
                        <div style="display:flex; justify-content:space-between; font-size:11px; color:var(--text-muted); margin-bottom:4px;">
                            <span>Popularité</span>
                            <span>${s.popularite}%</span>
                        </div>
                        <div style="width:100%; height:4px; background:rgba(255,255,255,0.05); border-radius:2px;">
                            <div style="width:${s.popularite}%; height:100%; background:linear-gradient(90deg, var(--ff-orange), var(--ff-orange2)); border-radius:2px;"></div>
                        </div>
                    </div>

                    <div style="display: flex; justify-content: space-between; align-items: center; border-top: 0.5px solid var(--border); padding-top: 12px;">
                        <div>
                            <span class="numbers-font" style="font-size: 18px; color: var(--ff-orange);">${s.followers}</span>
                            <span style="font-size: 9px; color: var(--text-muted); display:block; text-transform:uppercase;">Abonnés</span>
                        </div>
                        <a href="${s.lienChaine}" target="_blank" class="btn btn-ghost" style="padding: 6px 12px; font-size: 12px;">Voir la chaîne</a>
                    </div>
                </div>
            </div>
        `;
        grid.appendChild(card);
    });
}

// Envoyer la demande de partenariat
function handleStreamerApply(e) {
    e.preventDefault();
    if (!currentUser) {
        alert("🔒 Vous devez d'abord vous connecter pour postuler au programme partenaire.");
        openAuthModal('login');
        return;
    }

    const nom = document.getElementById('app-name').value;
    const plateforme = document.getElementById('app-platform').value;
    const lienChaine = document.getElementById('app-link').value;
    const followers = document.getElementById('app-followers').value;
    const pays = document.getElementById('app-pays').value;
    const desc = document.getElementById('app-desc').value;

    db.collection('streamers').add({
        nom: nom,
        plateforme: plateforme,
        lienChaine: lienChaine,
        followers: parseInt(followers).toLocaleString(),
        pays: pays,
        description: desc,
        badge: 'MEMBRE',
        statutLive: false,
        popularite: 10,
        approuve: false, // En attente de validation admin !
        userId: currentUser.uid,
        createdAt: firebase.firestore.FieldValue.serverTimestamp()
    }).then(() => {
        // Envoi d'une plainte de notification pour validation administrative
        db.collection('signalements').add({
            type: 'demande_streamer',
            description: `Demande de partenariat de ${nom} (${plateforme}, ${followers} abonnés).`,
            plaignantId: currentUser.uid,
            sujetId: nom,
            statut: 'NOUVEAU',
            notesAdmin: '',
            createdAt: firebase.firestore.FieldValue.serverTimestamp()
        });

        alert("🎉 Votre candidature a bien été envoyée et est en cours de vérification par l'équipe administrative !");
        document.getElementById('streamer-apply-form').reset();
    });
}

function getCountryEmoji(pays) {
    switch (pays) {
        case 'Algérie': return '🇩🇿';
        case 'Cameroun': return '🇨🇲';
        case 'Côte d\'Ivoire': return '🇨🇮';
        case 'Maroc': return '🇲🇦';
        case 'Sénégal': return '🇸🇳';
        case 'Tunisie': return '🇹🇳';
        default: return '🌍';
    }
}
</script>

<?php require_once __DIR__ . '/footer.php'; ?>
