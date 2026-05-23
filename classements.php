<?php
$page_title = "Classements - Leaderboard FF MEA";
require_once __DIR__ . '/header.php';
?>

<main style="max-width: 1200px; margin: 0 auto; padding: 120px 20px 80px; font-family: 'Exo 2';">
    
    <!-- En-tête Page -->
    <div style="text-align: center; margin-bottom: 50px;">
        <h1 style="font-size: 40px; color: #fff; text-transform: uppercase;">🏆 LEADERBOARD OFFICIEL MEA</h1>
        <p style="color: var(--text-muted); font-size: 15px; margin-top: 5px;">Découvre les meilleurs survivants et les plus grandes guildes de la région.</p>
        <div style="width: 60px; height: 3px; background: var(--ff-orange); margin: 15px auto 0; border-radius: 2px;"></div>
    </div>

    <!-- PODIUM TOP 3 -->
    <div id="podium-container" style="display: flex; align-items: flex-end; justify-content: center; gap: 20px; margin-bottom: 50px; flex-wrap: wrap; padding: 0 10px;">
        
        <!-- 2ème Place (Gauche) -->
        <div id="podium-2" class="fade-in" style="background: var(--bg-card); border: 1px solid rgba(192, 192, 192, 0.2); border-radius: 12px; width: 220px; padding: 25px 15px; text-align: center; display: flex; flex-direction: column; align-items: center; justify-content: center; position: relative; min-height: 200px; box-shadow: 0 10px 20px rgba(0,0,0,0.3);">
            <div style="position: absolute; top: -15px; background: #c0c0c0; color: #000; font-family: 'Orbitron'; font-weight: 800; padding: 2px 10px; border-radius: 10px; font-size: 11px;">RANG 2</div>
            <div style="width: 64px; height: 64px; border-radius: 50%; background: linear-gradient(135deg, #c0c0c0, #7f7f7f); color: #fff; font-size: 20px; font-weight: 700; display: flex; align-items: center; justify-content: center; border: 2px solid #c0c0c0; margin-bottom: 12px;" id="podium-2-avatar">DZ</div>
            <h4 style="font-size: 18px; color: #fff; margin: 0 0 4px;" id="podium-2-name">DZ_WASSIM</h4>
            <div style="font-size: 12px; color: var(--text-muted); margin-bottom: 10px;" id="podium-2-pays">🇩🇿 Algérie</div>
            <div class="numbers-font" style="font-size: 20px; color: #c0c0c0;" id="podium-2-points">1,150 Pts</div>
        </div>

        <!-- 1ère Place (Centre - Plus grand) -->
        <div id="podium-1" class="fade-in" style="background: var(--bg-card); border: 1.5px solid rgba(255, 215, 0, 0.4); border-radius: 12px; width: 250px; padding: 35px 20px; text-align: center; display: flex; flex-direction: column; align-items: center; justify-content: center; position: relative; min-height: 240px; box-shadow: 0 15px 30px rgba(255, 69, 0, 0.15); transform: scale(1.05);">
            <!-- Couronne dorée SVG -->
            <div style="position: absolute; top: -35px; color: var(--accent-gold); filter: drop-shadow(0 0 5px rgba(255, 215, 0, 0.5));">
                <svg width="42" height="42" viewBox="0 0 24 24" fill="currentColor"><path d="M2 22h20v-2H2v2zm1-3h18v-2H3v2zm8.5-5.333l-4.5 2.666v-9l4.5 5.334 3.5-7 3.5 7 4.5-5.334v9l-4.5-2.666-3.5 4.333-3.5-4.333z"/></svg>
            </div>
            <div style="position: absolute; top: -15px; background: var(--accent-gold); color: #000; font-family: 'Orbitron'; font-weight: 800; padding: 2px 12px; border-radius: 10px; font-size: 12px;">RANG 1</div>
            <div style="width: 80px; height: 80px; border-radius: 50%; background: linear-gradient(135deg, var(--accent-gold), #b8860b); color: #fff; font-size: 24px; font-weight: 700; display: flex; align-items: center; justify-content: center; border: 3px solid var(--accent-gold); margin-bottom: 12px;" id="podium-1-avatar">SK</div>
            <h4 style="font-size: 20px; color: #fff; margin: 0 0 4px;" id="podium-1-name">SNAKE_FF_YT</h4>
            <div style="font-size: 13px; color: var(--text-muted); margin-bottom: 12px;" id="podium-1-pays">🇸🇳 Sénégal</div>
            <div class="numbers-font" style="font-size: 24px; color: var(--accent-gold); text-shadow: 0 0 10px rgba(255, 215, 0, 0.3);" id="podium-1-points">1,420 Pts</div>
        </div>

        <!-- 3ème Place (Droite) -->
        <div id="podium-3" class="fade-in" style="background: var(--bg-card); border: 1px solid rgba(205, 127, 50, 0.2); border-radius: 12px; width: 220px; padding: 25px 15px; text-align: center; display: flex; flex-direction: column; align-items: center; justify-content: center; position: relative; min-height: 200px; box-shadow: 0 10px 20px rgba(0,0,0,0.3);">
            <div style="position: absolute; top: -15px; background: #cd7f32; color: #000; font-family: 'Orbitron'; font-weight: 800; padding: 2px 10px; border-radius: 10px; font-size: 11px;">RANG 3</div>
            <div style="width: 64px; height: 64px; border-radius: 50%; background: linear-gradient(135deg, #cd7f32, #8b4513); color: #fff; font-size: 20px; font-weight: 700; display: flex; align-items: center; justify-content: center; border: 2px solid #cd7f32; margin-bottom: 12px;" id="podium-3-avatar">MA</div>
            <h4 style="font-size: 18px; color: #fff; margin: 0 0 4px;" id="podium-3-name">MA_GHOST</h4>
            <div style="font-size: 12px; color: var(--text-muted); margin-bottom: 10px;" id="podium-3-pays">🇲🇦 Maroc</div>
            <div class="numbers-font" style="font-size: 20px; color: #cd7f32;" id="podium-3-points">980 Pts</div>
        </div>

    </div>

    <!-- FILTRES CLASSEMENT -->
    <div class="card" style="padding: 24px; margin-bottom: 30px; background: var(--bg-card); display: flex; flex-wrap: wrap; gap: 15px; align-items: center; justify-content: space-between;">
        
        <!-- Tabs d'options -->
        <div style="display: flex; background: var(--bg-primary); border-radius: 8px; padding: 4px; border: 0.5px solid var(--border);">
            <button onclick="setFilterCategory('points')" id="tab-cat-points" class="btn" style="padding: 6px 16px; font-size: 12px; background: var(--ff-orange); color:#fff;">Points</button>
            <button onclick="setFilterCategory('kills')" id="tab-cat-kills" class="btn" style="padding: 6px 16px; font-size: 12px; background: transparent; color: var(--text-muted);">Kills</button>
            <button onclick="setFilterCategory('kd')" id="tab-cat-kd" class="btn" style="padding: 6px 16px; font-size: 12px; background: transparent; color: var(--text-muted);">KD Ratio</button>
            <button onclick="setFilterCategory('victoires')" id="tab-cat-victoires" class="btn" style="padding: 6px 16px; font-size: 12px; background: transparent; color: var(--text-muted);">Victoires</button>
        </div>

        <!-- Moteur de recherche + Sélections dropdowns -->
        <div style="display: flex; flex-wrap: wrap; gap: 12px; align-items: center; width: 100%; md-width: auto; flex-grow: 1; justify-content: flex-end;">
            
            <!-- Recherche Pseudo -->
            <input type="text" id="search-player-input" onkeyup="handleLeaderboardSearch(this.value)" class="form-control" placeholder="Rechercher un pseudo..." style="max-width: 200px; background: var(--bg-primary); border-color: var(--border);">

            <!-- Sélection Pays -->
            <select id="filter-rank-pays" onchange="applyLeaderboardFilters()" class="form-control" style="max-width: 140px; background: var(--bg-primary); border-color: var(--border);">
                <option value="">🌍 Tous Pays</option>
                <option value="Algérie">Algérie</option>
                <option value="Cameroun">Cameroun</option>
                <option value="Côte d'Ivoire">Côte d'Ivoire</option>
                <option value="Maroc">Maroc</option>
                <option value="Sénégal">Sénégal</option>
                <option value="Tunisie">Tunisie</option>
            </select>

            <!-- Sélection Période -->
            <select id="filter-rank-period" onchange="applyLeaderboardFilters()" class="form-control" style="max-width: 140px; background: var(--bg-primary); border-color: var(--border);">
                <option value="week">Cette semaine</option>
                <option value="month">Ce mois</option>
                <option value="alltime">All-Time</option>
            </select>

        </div>
    </div>

    <!-- TABLEAU LEADERBOARD -->
    <div class="card fade-in" style="padding: 10px; background: var(--bg-card); overflow-x: auto; margin-bottom: 25px;">
        <table class="responsive-table" style="width: 100%; border-collapse: collapse; font-size: 14px; text-align: left;">
            <thead>
                <tr style="border-bottom: 0.5px solid var(--border); color: var(--text-muted);">
                    <th style="padding: 15px 12px;"># Rang</th>
                    <th style="padding: 15px 12px;">Joueur (Avatar / Pseudo)</th>
                    <th style="padding: 15px 12px;">Pays</th>
                    <th style="padding: 15px 12px;">Guilde</th>
                    <th style="padding: 15px 12px; text-align: center;">KD</th>
                    <th class="hide-tablet" style="padding: 15px 12px; text-align: center;">Kills</th>
                    <th class="hide-tablet" style="padding: 15px 12px; text-align: center;">Victoires</th>
                    <th style="padding: 15px 12px; text-align: center;">Points</th>
                </tr>
            </thead>
            <tbody id="leaderboard-table-body">
                <!-- Rempli par JavaScript -->
            </tbody>
        </table>
    </div>

    <!-- Pagination -->
    <div id="pagination-controls" style="display: flex; justify-content: center; align-items: center; gap: 10px; margin-top: 20px;">
        <!-- Rempli par JS -->
    </div>

</main>

<script>
// Mock data de fallback pour peupler la liste des joueurs
const fallbackPlayers = [
    { id: 'p1', pseudo: 'SNAKE_FF_YT', avatar: 'SK', pays: 'Sénégal', guildeId: 'SNAKE SHIELD', kd: 7.82, kills: 482, victoires: 42, points: 1420, tournoisJoues: 15 },
    { id: 'p2', pseudo: 'DZ_WASSIM', avatar: 'DZ', pays: 'Algérie', guildeId: 'DZ ARMY', kd: 6.45, kills: 392, victoires: 48, points: 1150, tournoisJoues: 16 },
    { id: 'p3', pseudo: 'MA_GHOST', avatar: 'MA', pays: 'Maroc', guildeId: 'ATLAS LIONS', kd: 5.92, kills: 342, victoires: 38, points: 980, tournoisJoues: 18 },
    { id: 'p4', pseudo: 'CI_KIRA', avatar: 'CK', pays: 'Côte d'Ivoire', guildeId: 'ELEPHANTS FF', kd: 5.10, kills: 280, victoires: 29, points: 890, tournoisJoues: 12 },
    { id: 'p5', pseudo: 'TN_PHOENIX', avatar: 'TP', pays: 'Tunisie', guildeId: 'CARTHAGE FF', kd: 4.85, kills: 250, victoires: 32, points: 810, tournoisJoues: 10 },
    { id: 'p6', pseudo: 'MA_HUNTER', avatar: 'MH', pays: 'Maroc', guildeId: 'ATLAS LIONS', kd: 7.12, kills: 210, victoires: 18, points: 740, tournoisJoues: 8 },
    { id: 'p7', pseudo: 'DZ_KHALED', avatar: 'DK', pays: 'Algérie', guildeId: 'DZ ARMY', kd: 5.40, kills: 220, victoires: 22, points: 680, tournoisJoues: 9 },
    { id: 'p8', pseudo: 'CI_GOKU', avatar: 'CG', pays: 'Côte d'Ivoire', guildeId: 'ABIDJAN GANG', kd: 6.12, kills: 190, victoires: 15, points: 620, tournoisJoues: 7 },
    { id: 'p9', pseudo: 'SN_VIPER', avatar: 'SV', pays: 'Sénégal', guildeId: 'SNAKE SHIELD', kd: 4.10, kills: 180, victoires: 14, points: 580, tournoisJoues: 8 },
    { id: 'p10', pseudo: 'TN_KAISER', avatar: 'TK', pays: 'Tunisie', guildeId: 'CARTHAGE FF', kd: 4.32, kills: 165, victoires: 12, points: 510, tournoisJoues: 6 },
    { id: 'p11', pseudo: 'MA_CHALLENGER', avatar: 'MC', pays: 'Maroc', guildeId: 'ATLAS LIONS', kd: 3.92, kills: 145, victoires: 11, points: 480, tournoisJoues: 7 }
];

let allPlayers = [];
let filteredPlayers = [];
let currentCategory = 'points';
let searchQuery = '';
let currentPage = 1;
const itemsPerPage = 20;

document.addEventListener("DOMContentLoaded", function() {
    setTimeout(() => {
        if (db) {
            loadPlayersDatabase();
        }
    }, 1000);
});

// Charger la base de données joueurs
function loadPlayersDatabase() {
    db.collection('players').orderBy('points', 'desc').onSnapshot(snapshot => {
        allPlayers = [];
        if (snapshot.empty) {
            // Seeder Firestore si vide
            fallbackPlayers.forEach(p => {
                db.collection('players').doc(p.id).set({
                    ...p,
                    updatedAt: firebase.firestore.FieldValue.serverTimestamp()
                });
            });
            return;
        }

        snapshot.forEach(doc => {
            allPlayers.push({ id: doc.id, ...doc.data() });
        });

        applyLeaderboardFilters();
    });
}

function setFilterCategory(category) {
    currentCategory = category;
    
    // Switch active buttons styles
    ['points', 'kills', 'kd', 'victoires'].forEach(cat => {
        const btn = document.getElementById('tab-cat-' + cat);
        if (cat === category) {
            btn.style.background = 'var(--ff-orange)';
            btn.style.color = '#fff';
        } else {
            btn.style.background = 'transparent';
            btn.style.color = 'var(--text-muted)';
        }
    });

    applyLeaderboardFilters();
}

function applyLeaderboardFilters() {
    const filterPays = document.getElementById('filter-rank-pays').value;

    filteredPlayers = [...allPlayers];

    // Filtre pays
    if (filterPays) {
        filteredPlayers = filteredPlayers.filter(p => p.pays === filterPays);
    }

    // Filtre recherche par pseudo
    if (searchQuery.trim().length > 0) {
        filteredPlayers = filteredPlayers.filter(p => p.pseudo.toLowerCase().includes(searchQuery.toLowerCase()));
    }

    // Trier les joueurs selon la catégorie active
    filteredPlayers.sort((a, b) => {
        if (currentCategory === 'kd') return b.kd - a.kd;
        if (currentCategory === 'kills') return b.kills - a.kills;
        if (currentCategory === 'victoires') return b.victoires - a.victoires;
        return b.points - a.points; // Par défaut : points
    });

    currentPage = 1;
    updatePodium();
    renderLeaderboardTable();
}

function handleLeaderboardSearch(val) {
    searchQuery = val;
    applyLeaderboardFilters();
}

// Mettre à jour le podium du Top 3
function updatePodium() {
    // Si pas assez de joueurs
    if (filteredPlayers.length < 3) {
        document.getElementById('podium-container').style.display = 'none';
        return;
    }
    document.getElementById('podium-container').style.display = 'flex';

    const p1 = filteredPlayers[0];
    const p2 = filteredPlayers[1];
    const p3 = filteredPlayers[2];

    const formatVal = (player) => {
        if (currentCategory === 'kd') return player.kd + ' KD';
        if (currentCategory === 'kills') return player.kills + ' Kills';
        if (currentCategory === 'victoires') return player.victoires + ' Victoires';
        return player.points.toLocaleString() + ' Pts';
    };

    // 1er Place
    document.getElementById('podium-1-avatar').innerText = p1.avatar || p1.pseudo.charAt(0).toUpperCase();
    document.getElementById('podium-1-name').innerText = p1.pseudo;
    document.getElementById('podium-1-pays').innerText = getCountryEmoji(p1.pays) + ' ' + p1.pays;
    document.getElementById('podium-1-points').innerText = formatVal(p1);

    // 2e Place
    document.getElementById('podium-2-avatar').innerText = p2.avatar || p2.pseudo.charAt(0).toUpperCase();
    document.getElementById('podium-2-name').innerText = p2.pseudo;
    document.getElementById('podium-2-pays').innerText = getCountryEmoji(p2.pays) + ' ' + p2.pays;
    document.getElementById('podium-2-points').innerText = formatVal(p2);

    // 3e Place
    document.getElementById('podium-3-avatar').innerText = p3.avatar || p3.pseudo.charAt(0).toUpperCase();
    document.getElementById('podium-3-name').innerText = p3.pseudo;
    document.getElementById('podium-3-pays').innerText = getCountryEmoji(p3.pays) + ' ' + p3.pays;
    document.getElementById('podium-3-points').innerText = formatVal(p3);
}

// Rendu du tableau
function renderLeaderboardTable() {
    const tbody = document.getElementById('leaderboard-table-body');
    tbody.innerHTML = '';

    if (filteredPlayers.length === 0) {
        tbody.innerHTML = '<tr><td colspan="8" style="text-align:center; padding:30px; color:var(--text-muted);">Aucun joueur trouvé.</td></tr>';
        document.getElementById('pagination-controls').innerHTML = '';
        return;
    }

    // Calcul de la pagination
    const totalPages = Math.ceil(filteredPlayers.length / itemsPerPage);
    const startIdx = (currentPage - 1) * itemsPerPage;
    const endIdx = startIdx + itemsPerPage;
    const paginated = filteredPlayers.slice(startIdx, endIdx);

    paginated.forEach((p, index) => {
        const absoluteRank = startIdx + index + 1;
        
        let rowBackground = 'transparent';
        let rankColor = '#fff';
        let rankText = absoluteRank;

        // Custom style pour le top 3
        if (absoluteRank === 1) {
            rowBackground = 'rgba(255, 215, 0, 0.02)';
            rankColor = 'var(--accent-gold)';
            rankText = '🥇 ' + absoluteRank;
        } else if (absoluteRank === 2) {
            rowBackground = 'rgba(255, 255, 255, 0.01)';
            rankColor = '#c0c0c0';
            rankText = '🥈 ' + absoluteRank;
        } else if (absoluteRank === 3) {
            rowBackground = 'rgba(205, 127, 50, 0.01)';
            rankColor = '#cd7f32';
            rankText = '🥉 ' + absoluteRank;
        }

        const row = document.createElement('tr');
        row.style.borderBottom = '0.5px solid var(--border)';
        row.style.background = rowBackground;
        row.innerHTML = `
            <td data-label="# Rang" style="padding:15px 12px; font-weight:700; color:${rankColor}; font-family:'Orbitron'; font-size:13px;">${rankText}</td>
            <td data-label="Joueur" style="padding:15px 12px; display:flex; align-items:center; gap:10px;">
                <span style="width:32px; height:32px; border-radius:50%; background:rgba(255,255,255,0.02); border:0.5px solid var(--border); display:inline-flex; align-items:center; justify-content:center; font-weight:700; font-size:12px; color:#fff; ${p.avatarUrl ? `background-image:url('${p.avatarUrl}'); background-size:cover;` : ''}">${p.avatarUrl ? '' : (p.avatar || p.pseudo.charAt(0).toUpperCase())}</span>
                <span style="font-weight:600; color:#fff; font-size:14px;">${p.pseudo}</span>
            </td>
            <td data-label="Pays" style="padding:15px 12px; font-size:13px;">${getCountryEmoji(p.pays)} ${p.pays}</td>
            <td data-label="Guilde" style="padding:15px 12px; font-size:13px; color:var(--text-muted); font-weight:500;">${p.guildeId || 'Sans Guilde'}</td>
            <td data-label="KD" style="padding:15px 12px; text-align:center; color:var(--accent-cyan); font-family:'Orbitron'; font-weight:600;">${p.kd.toFixed(2)}</td>
            <td class="hide-tablet" data-label="Kills" style="padding:15px 12px; text-align:center; color:var(--text-primary); font-family:'Orbitron';">${p.kills}</td>
            <td class="hide-tablet" data-label="Victoires" style="padding:15px 12px; text-align:center; color:var(--accent-green); font-family:'Orbitron'; font-weight:500;">${p.victoires}</td>
            <td data-label="Points" style="padding:15px 12px; text-align:center; color:var(--accent-gold); font-family:'Orbitron'; font-weight:700; font-size:15px; text-shadow: 0 0 10px rgba(255, 215, 0, 0.1);">${p.points.toLocaleString()}</td>
        `;
        tbody.appendChild(row);
    });

    renderPagination(totalPages);
}

function renderPagination(totalPages) {
    const container = document.getElementById('pagination-controls');
    container.innerHTML = '';
    
    if (totalPages <= 1) return;

    // Précédent
    const prevBtn = document.createElement('button');
    prevBtn.className = 'btn btn-ghost';
    prevBtn.style.padding = '6px 12px';
    prevBtn.disabled = currentPage === 1;
    prevBtn.innerText = '‹';
    prevBtn.onclick = () => { currentPage--; renderLeaderboardTable(); };
    container.appendChild(prevBtn);

    // Boutons de numéros
    for (let i = 1; i <= totalPages; i++) {
        const btn = document.createElement('button');
        btn.className = 'btn';
        btn.style.padding = '6px 12px';
        if (i === currentPage) {
            btn.style.background = 'var(--ff-orange)';
            btn.style.color = '#fff';
        } else {
            btn.style.background = 'var(--bg-card2)';
            btn.style.color = 'var(--text-muted)';
            btn.style.border = '0.5px solid var(--border)';
        }
        btn.innerText = i;
        btn.onclick = () => { currentPage = i; renderLeaderboardTable(); };
        container.appendChild(btn);
    }

    // Suivant
    const nextBtn = document.createElement('button');
    nextBtn.className = 'btn btn-ghost';
    nextBtn.style.padding = '6px 12px';
    nextBtn.disabled = currentPage === totalPages;
    nextBtn.innerText = '›';
    nextBtn.onclick = () => { currentPage++; renderLeaderboardTable(); };
    container.appendChild(nextBtn);
}

function getCountryEmoji(pays) {
    switch (pays) {
        case 'Algérie': return '🇩🇿';
        case 'Cameroun': return '🇨🇲';
        case 'Côte d\'Ivoire': return '🇨🇮';
        case 'Égypte': return '🇪🇬';
        case 'Gabon': return '🇬🇦';
        case 'Mali': return '🇲🇱';
        case 'Maroc': return '🇲🇦';
        case 'Sénégal': return '🇸🇳';
        case 'Tunisie': return '🇹🇳';
        default: return '🌍';
    }
}
</script>

<?php require_once __DIR__ . '/footer.php'; ?>
