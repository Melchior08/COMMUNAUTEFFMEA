<?php
$page_title = "Tournois Free Fire MEA";
require_once __DIR__ . '/header.php';
?>

<!-- Conteneur principal -->
<main style="max-width: 1200px; margin: 0 auto; padding: 120px 20px 80px;">

    <!-- CAS 1 : DÉTAIL D'UN TOURNOI (?id=...) -->
    <div id="tournament-detail-view" style="display: none;">
        <div style="margin-bottom: 25px;">
            <a href="tournois.php" style="color: var(--accent-cyan); text-decoration: none; font-size: 14px; display: inline-flex; align-items: center; gap: 6px;">
                <svg width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><line x1="19" y1="12" x2="5" y2="12"></line><polyline points="12 19 5 12 12 5"></polyline></svg>
                Retour aux tournois
            </a>
        </div>
        
        <!-- Header Détail -->
        <div id="detail-header-card" class="card" style="margin-bottom: 30px; border-left: 4px solid var(--ff-orange); background: var(--bg-card2);">
            <!-- Rempli par JS -->
        </div>

        <!-- Layout Grille Détails -->
        <div style="display: grid; grid-template-columns: 2fr 1fr; gap: 30px; align-items: start;">
            
            <!-- Colonne Gauche : Bracket & Règles -->
            <div style="display: flex; flex-direction: column; gap: 30px;">
                <!-- Bracket SVG -->
                <div class="card">
                    <h3 class="logo-font" style="font-size: 22px; color: var(--accent-cyan); margin-bottom: 20px; display:flex; align-items:center; gap:8px;">
                        <svg width="20" height="20" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><rect x="3" y="3" width="7" height="9" rx="1"></rect><rect x="14" y="12" width="7" height="9" rx="1"></rect><path d="M10 8h4v6"></path></svg>
                        Arbre des Matchs (Bracket)
                    </h3>
                    <div id="bracket-container" style="overflow-x: auto; background: rgba(0,0,0,0.2); border-radius: 8px; padding: 20px; display: flex; justify-content: center;">
                        <!-- SVG injecté dynamiquement par JS -->
                    </div>
                </div>

                <!-- Règles -->
                <div class="card">
                    <h3 class="logo-font" style="font-size: 22px; color: #fff; margin-bottom: 15px;">⚖️ Règles Officielles du Tournoi</h3>
                    <div id="detail-rules" style="color: var(--text-muted); font-size: 14px; line-height: 1.6; display:flex; flex-direction:column; gap:12px;">
                        <!-- Rempli par JS -->
                    </div>
                </div>
            </div>

            <!-- Colonne Droite : Inscrits & Résultats -->
            <div style="display: flex; flex-direction: column; gap: 30px;">
                <!-- Résultats (si terminé) -->
                <div id="detail-results-card" class="card" style="display: none; border-color: var(--accent-gold);">
                    <h3 class="logo-font" style="font-size: 22px; color: var(--accent-gold); margin-bottom: 15px;">🥇 Podium & Résultats</h3>
                    <div id="detail-results-list" style="display:flex; flex-direction:column; gap:8px;">
                        <!-- Rempli par JS -->
                    </div>
                </div>

                <!-- Liste des inscrits -->
                <div class="card">
                    <h3 class="logo-font" style="font-size: 22px; color: #fff; margin-bottom: 15px; display:flex; justify-content:space-between; align-items:center;">
                        <span>👥 Participants</span>
                        <span id="detail-players-count" class="tag tag-cert" style="font-size: 11px;">0 inscrits</span>
                    </h3>
                    <div id="detail-players-list" style="max-height: 300px; overflow-y: auto; display: flex; flex-direction: column; gap: 8px;">
                        <!-- Rempli par JS -->
                        <div style="color: var(--text-muted); font-size: 13px; text-align: center; padding: 20px 0;">Aucun inscrit pour le moment</div>
                    </div>
                </div>
            </div>

        </div>
    </div>


    <!-- CAS 2 : LISTE DES TOURNOIS (Par défaut) -->
    <div id="tournaments-list-view">
        
        <!-- Header Page -->
        <div style="display: flex; flex-wrap: wrap; justify-content: space-between; align-items: center; gap: 20px; margin-bottom: 40px;">
            <div>
                <h1 style="font-size: 40px; color: #fff; text-transform: uppercase;">📅 Tournois Free Fire</h1>
                <p style="color: var(--text-muted); font-size: 15px; margin-top: 5px;">Rejoins les arènes de combat officielles et montre ton talent.</p>
            </div>
            <!-- Bouton Créer (visible par Admin JS) -->
            <a href="admin.php?module=tournois" id="admin-create-btn" class="btn btn-primary" style="display: none; background: linear-gradient(135deg, var(--accent-cyan), #00b0ff); border: none;">
                ➕ Créer un Tournoi (Admin)
            </a>
        </div>

        <!-- Filtres -->
        <div class="card" style="padding: 20px; margin-bottom: 30px; display: flex; flex-wrap: wrap; gap: 15px; align-items: center; background: var(--bg-card);">
            <!-- Status Tabs -->
            <div style="display: flex; background: var(--bg-primary); border-radius: 8px; padding: 4px; border: 0.5px solid var(--border);">
                <button onclick="filterByStatus('all')" id="tab-status-all" class="btn" style="padding: 6px 16px; font-size: 12px; background: var(--ff-orange); color:#fff;">Tous</button>
                <button onclick="filterByStatus('en-cours')" id="tab-status-en-cours" class="btn" style="padding: 6px 16px; font-size: 12px; background: transparent; color: var(--text-muted);">En Cours</button>
                <button onclick="filterByStatus('a-venir')" id="tab-status-a-venir" class="btn" style="padding: 6px 16px; font-size: 12px; background: transparent; color: var(--text-muted);">À venir</button>
                <button onclick="filterByStatus('termine')" id="tab-status-termine" class="btn" style="padding: 6px 16px; font-size: 12px; background: transparent; color: var(--text-muted);">Terminés</button>
            </div>

            <!-- Dropdown Pays -->
            <select id="filter-pays" onchange="applyFilters()" class="form-control" style="max-width: 180px; background: var(--bg-primary); border-color: var(--border);">
                <option value="">🌍 Tous Pays</option>
                <option value="Algérie">Algérie</option>
                <option value="Cameroun">Cameroun</option>
                <option value="Côte d'Ivoire">Côte d'Ivoire</option>
                <option value="Maroc">Maroc</option>
                <option value="Sénégal">Sénégal</option>
                <option value="Tunisie">Tunisie</option>
            </select>

            <!-- Dropdown Format -->
            <select id="filter-format" onchange="applyFilters()" class="form-control" style="max-width: 180px; background: var(--bg-primary); border-color: var(--border);">
                <option value="">🎮 Tous Formats</option>
                <option value="Solo">Solo</option>
                <option value="Duo">Duo</option>
                <option value="Squad">Squad</option>
                <option value="Guilde">Guilde</option>
            </select>
        </div>

        <!-- Grille Tournois -->
        <div id="tournaments-grid" style="display: grid; grid-template-columns: repeat(auto-fit, minmax(340px, 1fr)); gap: 25px;">
            <!-- Chargé par JS -->
            <div style="text-align: center; color: var(--text-muted); grid-column: 1/-1; padding: 40px 0;">
                <div class="laura-writing-dot" style="display:inline-block; margin:0 3px;"></div>
                <div class="laura-writing-dot" style="display:inline-block; margin:0 3px;"></div>
                <div class="laura-writing-dot" style="display:inline-block; margin:0 3px;"></div>
            </div>
        </div>

    </div>

</main>

<!-- Modal Inscription Tournoi -->
<div id="register-modal" class="modal">
    <div class="modal-content" style="max-width: 450px;">
        <button onclick="toggleRegisterModal(false)" class="modal-close">&times;</button>
        <h3 class="logo-font" style="font-size: 24px; color: var(--ff-orange); margin-bottom: 20px; display:flex; align-items:center; gap:8px;">
            <svg width="22" height="22" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><path d="M16 21v-2a4 4 0 0 0-4-4H5a4 4 0 0 0-4 4v2"></path><circle cx="8.5" cy="7" r="4"></circle><line x1="20" y1="8" x2="20" y2="14"></line><line x1="23" y1="11" x2="17" y2="11"></line></svg>
            Inscription Tournoi
        </h3>
        
        <div id="register-modal-error" style="background:rgba(239,68,68,0.1); border:0.5px solid rgba(239,68,68,0.3); color:#ef4444; border-radius:6px; padding:10px; font-size:12px; margin-bottom:15px; display:none;"></div>
        
        <form id="tournament-registration-form" onsubmit="handleRegistrationSubmit(event)">
            <input type="hidden" id="reg-tournament-id">
            <input type="hidden" id="reg-tournament-title">
            
            <div class="form-group">
                <label class="form-label">Pseudo Free Fire (Obligatoire)</label>
                <input type="text" id="reg-pseudo" class="form-control" required placeholder="ex: FF_VIPER_FR">
            </div>

            <div class="form-group">
                <label class="form-label">ID Joueur Free Fire (Obligatoire)</label>
                <input type="text" id="reg-idff" class="form-control" required placeholder="ex: 1234567890">
            </div>

            <div class="form-group">
                <label class="form-label">Pays</label>
                <select id="reg-pays" class="form-control" style="background: var(--bg-card2);" required>
                    <option value="" disabled selected>Sélectionne ton pays</option>
                    <option value="Algérie">Algérie</option>
                    <option value="Cameroun">Cameroun</option>
                    <option value="Côte d'Ivoire">Côte d'Ivoire</option>
                    <option value="Maroc">Maroc</option>
                    <option value="Sénégal">Sénégal</option>
                    <option value="Tunisie">Tunisie</option>
                    <option value="Autre">Autre</option>
                </select>
            </div>

            <div class="form-group">
                <label class="form-label">Guilde (Optionnel)</label>
                <select id="reg-guilde" class="form-control" style="background: var(--bg-card2);">
                    <option value="">Aucune Guilde</option>
                    <!-- Chargé par JS -->
                </select>
            </div>

            <div class="form-group" style="display:flex; align-items:center; gap:10px; margin-top: 15px;">
                <input type="checkbox" id="reg-rules-accept" required style="width:16px; height:16px; accent-color:var(--ff-orange);">
                <label for="reg-rules-accept" style="font-size:12px; color:var(--text-muted); cursor:pointer;">J'accepte le règlement officiel du tournoi</label>
            </div>

            <button type="submit" class="btn btn-primary" style="width: 100%; margin-top: 15px;">Confirmer l'Inscription</button>
        </form>
    </div>
</div>

<script>
// Mock data de fallback pour peupler Firestore à l'initialisation ou s'il est vide
const fallbackTournaments = [
    {
        id: 'mock-1',
        titre: 'CUP MEA SQUAD SHIELD',
        description: 'Le tournoi en Squad ultime de la saison. Affronte 48 équipes issues de toute la région MEA.',
        format: 'Squad',
        dateDebut: '28 mai 2026 à 18:00',
        maxJoueurs: 48,
        registeredCount: 38,
        prizePool: '50,000 Pts',
        statut: 'a-venir',
        pays: 'Maroc',
        regles: '1. Pas de triche ni de hacks (bannissement immédiat).\n2. Tous les membres d\'une Squad doivent appartenir au pays cible ou à la région MEA.\n3. Être présent sur Discord 30 min avant le début des matchs.\n4. Émulateurs interdits.',
        bracket: {
            quarters: ['Alpha Squad vs Beta', 'Gamma vs Omega', 'Viper vs Dragon', 'Delta vs Shadow'],
            semis: ['TBD vs TBD', 'TBD vs TBD'],
            finals: ['TBD vs TBD']
        }
    },
    {
        id: 'mock-2',
        titre: 'SOLO KINGDOM RUMBLE',
        description: 'La guerre de survie en mode Solo. 100 joueurs s\'affrontent sur Bermuda pour le titre suprême.',
        format: 'Solo',
        dateDebut: '03 juin 2026 à 20:00',
        maxJoueurs: 100,
        registeredCount: 15,
        prizePool: '15,000 Pts',
        statut: 'a-venir',
        pays: 'Sénégal',
        regles: '1. Mode Survie Solo classique.\n2. L\'alliance est strictement interdite (pénalité de score).\n3. Screenshots des scores obligatoires en fin de match.\n4. Émulateurs interdits.',
        bracket: null
    },
    {
        id: 'mock-3',
        titre: 'CLASH SQUAD DUO SHIELD',
        description: 'Le format Clash Squad à 2 contre 2. Rapidité, précision et coordination sont de mise.',
        format: 'Duo',
        dateDebut: '25 mai 2026 à 15:00',
        maxJoueurs: 32,
        registeredCount: 32,
        prizePool: '20,000 Pts',
        statut: 'en-cours',
        pays: 'Algérie',
        regles: '1. Clash Squad 2v2 sur map aléatoire.\n2. Double élimination (Bracket Winner/Loser).\n3. Pas d\'armes de type grenade ou lanceur.',
        bracket: {
            semis: ['Duo Wassim vs Duo Khaled', 'Duo Snake vs Duo Amira'],
            finals: ['TBD vs TBD']
        }
    }
];

let allTournaments = [];
let currentFilterStatus = 'all';

document.addEventListener("DOMContentLoaded", function() {
    // Vérifier si un ID est demandé dans l'URL
    const urlParams = new URLSearchParams(window.location.search);
    const tournamentId = urlParams.get('id');
    
    // Attendre l'init de Firebase pour charger
    setTimeout(() => {
        if (db) {
            // Afficher le bouton Créer si Admin
            if (currentUser) {
                db.collection('users').doc(currentUser.uid).get().then(doc => {
                    if (doc.exists && ['superadmin', 'organisateur'].includes(doc.data().role)) {
                        document.getElementById('admin-create-btn').style.display = 'inline-flex';
                    }
                });
            }

            if (tournamentId) {
                loadTournamentDetail(tournamentId);
            } else {
                loadTournamentsList();
            }
            loadGuildsDropdown();
        } else {
            console.error("Firestore database is unavailable");
        }
    }, 1000);
});

// Charger la liste principale
function loadTournamentsList() {
    document.getElementById('tournaments-list-view').style.display = 'block';
    document.getElementById('tournament-detail-view').style.display = 'none';

    db.collection('tournaments').orderBy('createdAt', 'desc').onSnapshot(snapshot => {
        allTournaments = [];
        if (snapshot.empty) {
            // Si Firestore est vide, écrire les mocks dans la base pour l'initialisation !
            fallbackTournaments.forEach(t => {
                db.collection('tournaments').doc(t.id).set({
                    ...t,
                    createdAt: firebase.firestore.FieldValue.serverTimestamp()
                });
            });
            return;
        }

        snapshot.forEach(doc => {
            allTournaments.push({ id: doc.id, ...doc.data() });
        });

        applyFilters();
    });
}

function filterByStatus(status) {
    currentFilterStatus = status;
    ['all', 'en-cours', 'a-venir', 'termine'].forEach(s => {
        const btn = document.getElementById('tab-status-' + s);
        if (s === status) {
            btn.style.background = 'var(--ff-orange)';
            btn.style.color = '#fff';
        } else {
            btn.style.background = 'transparent';
            btn.style.color = 'var(--text-muted)';
        }
    });
    applyFilters();
}

function applyFilters() {
    const grid = document.getElementById('tournaments-grid');
    grid.innerHTML = '';

    const filterPays = document.getElementById('filter-pays').value;
    const filterFormat = document.getElementById('filter-format').value;

    let filtered = allTournaments;

    // Filtre Statut
    if (currentFilterStatus !== 'all') {
        filtered = filtered.filter(t => t.statut === currentFilterStatus);
    }
    // Filtre Pays
    if (filterPays) {
        filtered = filtered.filter(t => t.pays === filterPays);
    }
    // Filtre Format
    if (filterFormat) {
        filtered = filtered.filter(t => t.format === filterFormat);
    }

    if (filtered.length === 0) {
        grid.innerHTML = '<div style="color:var(--text-muted); font-size:14px; text-align:center; grid-column:1/-1; padding:40px 0;">Aucun tournoi ne correspond aux critères de recherche.</div>';
        return;
    }

    filtered.forEach(t => {
        let leftBorder = 'rgba(255,255,255,0.08)';
        let statusBadge = '';
        let buttonHTML = '';
        
        if (t.statut === 'a-venir') {
            leftBorder = 'var(--ff-orange)';
            statusBadge = '<span class="tag tag-new">À venir</span>';
            const isFull = t.registeredCount >= t.maxJoueurs;
            if (isFull) {
                statusBadge = '<span class="tag tag-live" style="background:rgba(239,68,68,0.2); color:#ef4444; border-color:rgba(239,68,68,0.5);">COMPLET</span>';
                buttonHTML = `<button class="btn btn-ghost" style="width:100%; border-color:var(--border); color:var(--text-muted); cursor:not-allowed;" disabled>Complet</button>`;
            } else {
                buttonHTML = `<button onclick="openRegistrationModal('${t.id}', '${t.titre}')" class="btn btn-primary" style="width:100%;">S'inscrire</button>`;
            }
        } else if (t.statut === 'en-cours') {
            leftBorder = 'var(--accent-green)';
            statusBadge = '<span class="tag tag-live">En Cours</span>';
            buttonHTML = `<a href="tournois.php?id=${t.id}" class="btn btn-ghost" style="width:100%; border-color:var(--accent-green); color:var(--accent-green);">Suivre le live</a>`;
        } else if (t.statut === 'termine') {
            leftBorder = 'var(--text-muted)';
            statusBadge = '<span class="tag" style="background:rgba(255,255,255,0.05); color:var(--text-muted);">Terminé</span>';
            buttonHTML = `<a href="tournois.php?id=${t.id}" class="btn btn-ghost" style="width:100%; border-color:var(--border); color:var(--text-muted);">Voir résultats</a>`;
        }

        const pct = Math.min(100, Math.floor((t.registeredCount / t.maxJoueurs) * 100));

        const card = document.createElement('div');
        card.className = 'card fade-in active';
        card.style.borderLeft = `4px solid ${leftBorder}`;
        card.style.display = 'flex';
        card.style.flexDirection = 'column';
        card.style.justify = 'space-between';
        card.style.minHeight = '360px';
        card.innerHTML = `
            <div>
                <div style="display:flex; justify-content:space-between; align-items:center; margin-bottom:15px;">
                    <span style="font-size:11px; font-family:'Orbitron'; font-weight:700; color:var(--ff-orange);">${t.dateDebut}</span>
                    ${statusBadge}
                </div>
                <h3 class="logo-font" style="font-size:22px; color:#fff; margin-bottom:10px;">${t.titre}</h3>
                <p style="color:var(--text-muted); font-size:13px; line-height:1.6; margin-bottom:20px;">${t.description}</p>
                <div style="display:flex; flex-wrap:wrap; gap:8px; margin-bottom:20px;">
                    <span class="tag" style="background:rgba(255,255,255,0.03); color:#fff;">Format: ${t.format}</span>
                    <span class="tag" style="background:rgba(255,215,0,0.1); color:var(--accent-gold); border:0.5px solid rgba(255,215,0,0.2);">Prize Pool: ${t.prizePool}</span>
                    <span class="tag" style="background:rgba(0,229,255,0.05); color:var(--accent-cyan); border:0.5px solid rgba(0,229,255,0.15);">${t.pays}</span>
                </div>
            </div>
            <div>
                <div style="display:flex; justify-content:space-between; font-size:12px; color:var(--text-muted); margin-bottom:6px;">
                    <span>Inscriptions : ${t.registeredCount} / ${t.maxJoueurs}</span>
                    <span>${pct}% Rempli</span>
                </div>
                <div style="width:100%; height:6px; background:rgba(255,255,255,0.05); border-radius:3px; overflow:hidden; margin-bottom:20px;">
                    <div style="width:${pct}%; height:100%; background:${t.statut==='termine' ? 'var(--text-muted)' : (pct>=100 ? '#ef4444' : 'var(--accent-green)')}; border-radius:3px;"></div>
                </div>
                <div style="display:flex; gap:10px;">
                    <a href="tournois.php?id=${t.id}" class="btn btn-ghost" style="flex:1; border-color:rgba(255,255,255,0.1); color:#fff; padding:6px 12px; font-size:12px;">Détails</a>
                    <div style="flex:2;">${buttonHTML}</div>
                </div>
            </div>
        `;
        grid.appendChild(card);
    });
}

// Charger les détails d'un tournoi spécifique
function loadTournamentDetail(id) {
    document.getElementById('tournaments-list-view').style.display = 'none';
    document.getElementById('tournament-detail-view').style.display = 'block';

    db.collection('tournaments').doc(id).onSnapshot(doc => {
        if (!doc.exists) {
            alert("Tournoi introuvable");
            window.location.href = 'tournois.php';
            return;
        }

        const t = doc.data();
        
        // Header
        let statusTag = '';
        if (t.statut === 'a-venir') statusTag = '<span class="tag tag-new">À venir</span>';
        else if (t.statut === 'en-cours') statusTag = '<span class="tag tag-live">En Cours</span>';
        else if (t.statut === 'termine') statusTag = '<span class="tag" style="background:rgba(255,255,255,0.05); color:var(--text-muted);">Terminé</span>';

        const headerCard = document.getElementById('detail-header-card');
        headerCard.innerHTML = `
            <div style="display:flex; justify-content:space-between; align-items:flex-start; flex-wrap:wrap; gap:20px;">
                <div>
                    <div style="display:flex; align-items:center; gap:10px; margin-bottom:10px;">
                        ${statusTag}
                        <span class="tag" style="background:rgba(255,215,0,0.1); color:var(--accent-gold);">${t.prizePool} PRIZE POOL</span>
                        <span class="tag" style="background:rgba(0,229,255,0.05); color:var(--accent-cyan);">${t.format}</span>
                        <span class="tag" style="background:rgba(0,255,136,0.05); color:var(--accent-green);">${t.pays}</span>
                    </div>
                    <h1 style="font-size:36px; color:#fff; margin:0;">${t.titre}</h1>
                    <p style="color:var(--text-muted); font-size:14px; margin-top:8px; max-width:700px;">${t.description}</p>
                </div>
                <div style="text-align:right;">
                    <div style="font-size:12px; color:var(--text-muted);">DATE DE DÉBUT</div>
                    <div class="logo-font" style="font-size:18px; color:var(--ff-orange); margin-top:2px;">${t.dateDebut}</div>
                    
                    <div style="margin-top:15px;" id="detail-cta-container">
                        <!-- Rempli par JS -->
                    </div>
                </div>
            </div>
        `;

        const ctaContainer = document.getElementById('detail-cta-container');
        if (t.statut === 'a-venir') {
            if (t.registeredCount >= t.maxJoueurs) {
                ctaContainer.innerHTML = `<button class="btn btn-ghost" style="border-color:var(--border); color:var(--text-muted);" disabled>Tournoi Complet</button>`;
            } else {
                ctaContainer.innerHTML = `<button onclick="openRegistrationModal('${doc.id}', '${t.titre}')" class="btn btn-primary">S'inscrire Maintenant</button>`;
            }
        } else if (t.statut === 'en-cours') {
            ctaContainer.innerHTML = `<span class="btn btn-ghost" style="border-color:var(--accent-green); color:var(--accent-green); cursor:default;">🟢 Matchs en cours</span>`;
        } else {
            ctaContainer.innerHTML = `<span class="btn btn-ghost" style="border-color:var(--border); color:var(--text-muted); cursor:default;">⚪ Tournoi Clôturé</span>`;
        }

        // Bracket SVG Rendering
        renderBracketSVG(t.bracket);

        // Règles
        const rulesContainer = document.getElementById('detail-rules');
        rulesContainer.innerHTML = '';
        const rulesLines = t.regles ? t.regles.split('\n') : ['Aucune règle spécifique renseignée.'];
        rulesLines.forEach(line => {
            const p = document.createElement('p');
            p.innerText = line;
            rulesContainer.appendChild(p);
        });

        // Résultats
        if (t.statut === 'termine') {
            document.getElementById('detail-results-card').style.display = 'block';
            const list = document.getElementById('detail-results-list');
            list.innerHTML = `
                <div style="display:flex; justify-content:space-between; padding:8px; background:rgba(255,215,0,0.05); border-radius:6px; border:0.5px solid rgba(255,215,0,0.2);">
                    <span style="font-weight:700; color:var(--accent-gold);">🥇 1er Place</span>
                    <span style="font-weight:700; color:#fff;">${t.winner || 'TBD'}</span>
                </div>
                <div style="display:flex; justify-content:space-between; padding:8px; background:rgba(255,255,255,0.02); border-radius:6px; border:0.5px solid rgba(255,255,255,0.05);">
                    <span style="font-weight:700; color:#c0c0c0;">🥈 2e Place</span>
                    <span style="font-weight:600; color:#fff;">${t.second || 'TBD'}</span>
                </div>
            `;
        } else {
            document.getElementById('detail-results-card').style.display = 'none';
        }

        // Charger les inscrits du tournoi
        loadRegisteredPlayers(doc.id);
    });
}

// Rendu Arbre de Bracket SVG
function renderBracketSVG(bracket) {
    const container = document.getElementById('bracket-container');
    container.innerHTML = '';
    
    if (!bracket) {
        container.innerHTML = '<div style="color:var(--text-muted); font-size:13px; text-align:center; padding:15px 0;">Le bracket des matchs n\'a pas encore été généré par l\'organisateur.</div>';
        return;
    }

    // Dessinons un bracket SVG 100% vectoriel propre
    const svgWidth = 600;
    const svgHeight = 220;
    
    let svgHTML = `<svg width="${svgWidth}" height="${svgHeight}" viewBox="0 0 ${svgWidth} ${svgHeight}" xmlns="http://www.w3.org/2000/svg" style="font-family:'Rajdhani';">`;
    
    // Étape 1 : Quarts de finale (ou semis selon mock)
    const quarters = bracket.quarters || ['Team A vs Team B', 'Team C vs Team D'];
    const semis = bracket.semis || ['TBD vs TBD', 'TBD vs TBD'];
    const finals = bracket.finals || ['TBD vs TBD'];

    // Positionnements horizontaux : Cols
    const colWidth = 180;
    const colGap = 30;

    // Col 1 : Quarts (si existent)
    if (bracket.quarters) {
        for (let i = 0; i < 4; i++) {
            const y = 20 + i * 50;
            const txt = quarters[i] || 'TBD';
            svgHTML += `
                <rect x="10" y="${y}" width="140" height="30" rx="4" fill="var(--bg-card)" stroke="var(--border)" stroke-width="0.5" />
                <text x="20" y="${y+20}" fill="#fff" font-size="12" font-weight="600">${txt}</text>
                <line x1="150" y1="${y+15}" x2="170" y2="${y+15}" stroke="var(--ff-orange)" stroke-width="1" />
            `;
            if (i % 2 === 0) {
                svgHTML += `<line x1="170" y1="${y+15}" x2="170" y2="${y+65}" stroke="var(--ff-orange)" stroke-width="1" />`;
            }
        }
    }

    // Col 2 : Demi-finales
    const col2X = bracket.quarters ? 180 : 50;
    for (let i = 0; i < 2; i++) {
        const y = bracket.quarters ? (45 + i * 100) : (40 + i * 90);
        const txt = semis[i] || 'TBD';
        svgHTML += `
            <rect x="${col2X}" y="${y}" width="140" height="35" rx="4" fill="var(--bg-card)" stroke="var(--accent-cyan)" stroke-width="0.5" />
            <text x="${col2X+10}" y="${y+22}" fill="var(--accent-cyan)" font-size="12" font-weight="700">${txt}</text>
            <line x1="${col2X+140}" y1="${y+17}" x2="${col2X+165}" y2="${y+17}" stroke="var(--accent-cyan)" stroke-width="1" />
        `;
        if (i === 0) {
            svgHTML += `<line x1="${col2X+165}" y1="${y+17}" x2="${col2X+165}" y2="${y+117}" stroke="var(--accent-cyan)" stroke-width="1" />`;
        }
    }

    // Col 3 : Finale
    const col3X = bracket.quarters ? 360 : 250;
    const finalY = bracket.quarters ? 95 : 85;
    const finalTxt = finals[0] || 'TBD';
    svgHTML += `
        <rect x="${col3X}" y="${finalY}" width="160" height="40" rx="4" fill="rgba(255, 215, 0, 0.05)" stroke="var(--accent-gold)" stroke-width="1" style="filter:drop-shadow(0 0 5px rgba(255,215,0,0.15));" />
        <text x="${col3X+15}" y="${finalY+25}" fill="var(--accent-gold)" font-size="14" font-weight="700">🏆 ${finalTxt}</text>
    `;

    svgHTML += `</svg>`;
    container.innerHTML = svgHTML;
}

// Charger la liste des participants inscrits
function loadRegisteredPlayers(tournamentId) {
    db.collection('inscriptions').where('tournamentId', '==', tournamentId).orderBy('createdAt', 'asc').onSnapshot(snapshot => {
        const list = document.getElementById('detail-players-list');
        const countBadge = document.getElementById('detail-players-count');
        list.innerHTML = '';

        if (snapshot.empty) {
            list.innerHTML = '<div style="color:var(--text-muted); font-size:13px; text-align:center; padding:20px 0;">Aucun inscrit pour le moment.</div>';
            countBadge.innerText = '0 inscrits';
            return;
        }

        countBadge.innerText = snapshot.size + ' inscrits';
        
        snapshot.forEach(doc => {
            const reg = doc.data();
            const guildeText = reg.guildeId ? `<span style="font-size:11px; color:var(--accent-cyan);">[🛡️ ${reg.guildeId}]</span>` : '';
            const item = document.createElement('div');
            item.style.padding = '10px';
            item.style.background = 'var(--bg-card2)';
            item.style.borderRadius = '6px';
            item.style.border = '0.5px solid var(--border)';
            item.style.display = 'flex';
            item.style.justifyContent = 'space-between';
            item.style.alignItems = 'center';
            item.innerHTML = `
                <div style="display:flex; align-items:center; gap:8px;">
                    <span style="font-size:16px;">🌍</span>
                    <span style="font-weight:600; color:#fff; font-size:13px;">${reg.pseudo}</span>
                    ${guildeText}
                </div>
                <div style="font-size:11px; color:var(--text-muted); font-family:'Orbitron';">ID: ${reg.idFF}</div>
            `;
            list.appendChild(item);
        });
    });
}

// Modal Inscription
function openRegistrationModal(id, title) {
    if (!currentUser) {
        alert("🔒 Vous devez vous connecter ou créer un compte pour vous inscrire à un tournoi.");
        openAuthModal('login');
        return;
    }
    
    // Remplir les champs si l'utilisateur est connecté
    db.collection('users').doc(currentUser.uid).get().then(doc => {
        if (doc.exists) {
            const u = doc.data();
            document.getElementById('reg-pseudo').value = u.pseudo || '';
            document.getElementById('reg-idff').value = u.idFF || '';
            document.getElementById('reg-pays').value = u.pays || 'Maroc';
        }
    });

    document.getElementById('reg-tournament-id').value = id;
    document.getElementById('reg-tournament-title').value = title;
    toggleRegisterModal(true);
}

function toggleRegisterModal(open) {
    const modal = document.getElementById('register-modal');
    modal.classList.toggle('open', open);
    document.getElementById('register-modal-error').style.display = 'none';
}

function loadGuildsDropdown() {
    db.collection('guildes').where('actif', '==', true).get().then(snapshot => {
        const select = document.getElementById('reg-guilde');
        select.innerHTML = '<option value="">Aucune Guilde</option>';
        snapshot.forEach(doc => {
            const g = doc.data();
            const option = document.createElement('option');
            option.value = g.nom;
            option.innerText = g.nom + ` (${g.pays})`;
            select.appendChild(option);
        });
    });
}

function handleRegistrationSubmit(e) {
    e.preventDefault();
    const tournamentId = document.getElementById('reg-tournament-id').value;
    const tournamentTitle = document.getElementById('reg-tournament-title').value;
    const pseudo = document.getElementById('reg-pseudo').value;
    const idFF = document.getElementById('reg-idff').value;
    const pays = document.getElementById('reg-pays').value;
    const guilde = document.getElementById('reg-guilde').value;
    const errorNode = document.getElementById('register-modal-error');

    errorNode.style.display = 'none';

    // Vérifier si le joueur est déjà inscrit
    db.collection('inscriptions')
        .where('tournamentId', '==', tournamentId)
        .where('userId', '==', currentUser.uid)
        .get()
        .then(snapshot => {
            if (!snapshot.empty) {
                errorNode.innerText = "❌ Vous êtes déjà inscrit à ce tournoi !";
                errorNode.style.display = 'block';
                return;
            }

            // Écrire l'inscription dans Firestore
            db.collection('inscriptions').add({
                tournamentId: tournamentId,
                userId: currentUser.uid,
                pseudo: pseudo,
                idFF: idFF,
                pays: pays,
                guildeId: guilde || null,
                confirme: true,
                createdAt: firebase.firestore.FieldValue.serverTimestamp()
            }).then(() => {
                // Incrémenter le nombre d'inscrits sur le tournoi
                db.collection('tournaments').doc(tournamentId).update({
                    registeredCount: firebase.firestore.FieldValue.increment(1)
                });

                // Ajouter +10 points de communauté
                db.collection('users').doc(currentUser.uid).update({
                    points: firebase.firestore.FieldValue.increment(10)
                });

                // Envoyer une notification Firestore
                db.collection('notifications').add({
                    userId: currentUser.uid,
                    title: "📅 Inscription validée !",
                    message: `Votre inscription au tournoi '${tournamentTitle}' est confirmée ! +10 Pts de communauté débloqués.`,
                    read: false,
                    createdAt: firebase.firestore.FieldValue.serverTimestamp()
                });

                // Envoyer l'email de confirmation via le proxy PHP
                fetch('api/send-email.php', {
                    method: 'POST',
                    headers: { 'Content-Type': 'application/x-www-form-urlencoded' },
                    body: `email=${encodeURIComponent(currentUser.email)}&pseudo=${encodeURIComponent(pseudo)}&type=tournament&tournament=${encodeURIComponent(tournamentTitle)}`
                });

                alert("🎉 Inscription confirmée ! Un email de confirmation vous a été envoyé.");
                toggleRegisterModal(false);
            });
        });
}
</script>

<?php require_once __DIR__ . '/footer.php'; ?>
