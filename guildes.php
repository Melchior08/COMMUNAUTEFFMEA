<?php
$page_title = "Guildes Communautaires - FF MEA";
require_once __DIR__ . '/header.php';
?>

<main style="max-width: 1200px; margin: 0 auto; padding: 120px 20px 80px; font-family: 'Exo 2';">

    <!-- CAS 1 : DÉTAIL D'UNE GUILDE (?id=...) -->
    <div id="guild-detail-view" style="display: none;">
        <div style="margin-bottom: 25px;">
            <a href="guildes.php" style="color: var(--accent-cyan); text-decoration: none; font-size: 14px; display: inline-flex; align-items: center; gap: 6px;">
                <svg width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><line x1="19" y1="12" x2="5" y2="12"></line><polyline points="12 19 5 12 12 5"></polyline></svg>
                Retour à l'annuaire
            </a>
        </div>

        <!-- Bannière & Logo -->
        <div id="guild-header-banner" style="height: 180px; background: linear-gradient(135deg, rgba(255, 69, 0, 0.2), rgba(0, 229, 255, 0.1)); border: 0.5px solid var(--border); border-radius: 12px; position: relative; margin-bottom: 70px; display: flex; align-items: flex-end; padding: 20px;">
            <!-- Logo Guilde absolu -->
            <div id="guild-detail-logo" style="position: absolute; bottom: -45px; left: 30px; width: 90px; height: 90px; border-radius: 12px; background: linear-gradient(135deg, var(--ff-orange), var(--ff-orange2)); border: 2px solid var(--bg-primary); display: flex; align-items: center; justify-content: center; font-size: 32px; font-weight: 700; color: #fff; font-family: 'Rajdhani'; box-shadow: var(--glow-orange);">
                GF
            </div>
            <div style="margin-left: 110px; margin-bottom: 10px;">
                <h1 id="guild-detail-title" class="logo-font" style="font-size: 36px; color:#fff; margin:0; line-height: 1;">GUILDE</h1>
                <p id="guild-detail-subtitle" style="color: var(--text-muted); font-size: 14px; margin-top: 5px;">Sénégal · Langues: Français, Wolof</p>
            </div>
        </div>

        <!-- Layout Grille Guilde -->
        <div style="display: grid; grid-template-columns: 1fr 2fr; gap: 30px; align-items: start;">
            
            <!-- Colonne Gauche : Stats & Infos -->
            <div style="display: flex; flex-direction: column; gap: 30px;">
                <!-- Stats -->
                <div class="card" style="background: var(--bg-card);">
                    <h3 class="logo-font" style="font-size: 20px; color: var(--accent-gold); margin-bottom: 20px; border-bottom:0.5px solid var(--border); padding-bottom:8px;">📊 STATS DE GUILDE</h3>
                    <div style="display:flex; flex-direction:column; gap:12px; font-size:13px;">
                        <div style="display:flex; justify-content:space-between;">
                            <span style="color:var(--text-muted);">Membres</span>
                            <strong style="color:#fff;" id="guild-detail-members-stat">24 / 50</strong>
                        </div>
                        <div style="display:flex; justify-content:space-between;">
                            <span style="color:var(--text-muted);">Tournois Joués</span>
                            <strong style="color:#fff;" id="guild-detail-tourneys-stat">12</strong>
                        </div>
                        <div style="display:flex; justify-content:space-between;">
                            <span style="color:var(--text-muted);">Victoires</span>
                            <strong style="color:var(--accent-green);" id="guild-detail-wins-stat">4</strong>
                        </div>
                        <div style="display:flex; justify-content:space-between;">
                            <span style="color:var(--text-muted);">Activité</span>
                            <strong style="color:var(--accent-cyan);" id="guild-detail-act-stat">Élite</strong>
                        </div>
                        <div style="display:flex; justify-content:space-between; border-top:0.5px solid var(--border); padding-top:8px;">
                            <span style="color:var(--text-muted);">Fondée le</span>
                            <strong style="color:#fff;" id="guild-detail-date-stat">10/02/2025</strong>
                        </div>
                    </div>
                </div>

                <!-- Recrutement CTA -->
                <div class="card" style="text-align: center;" id="guild-recruit-card">
                    <!-- Rempli par JS -->
                </div>

                <!-- GvG CTA -->
                <div class="card" style="text-align: center; border-color: var(--ff-orange); display: none;" id="guild-gvg-card">
                    <h4 class="logo-font" style="font-size:20px; color:var(--ff-orange); margin-bottom:10px;">⚔️ DÉFI GVG ACTIF</h4>
                    <p style="color:var(--text-muted); font-size:12px; line-height:1.5; margin-bottom:15px;">Défiez cette guilde dans un duel 4v4 ou 6v6 Clash Squad / Battle Royale !</p>
                    <button onclick="openGvgChallengeModal()" class="btn btn-primary" style="width:100%; background:linear-gradient(135deg, var(--ff-orange), var(--ff-orange2)); border:none;">⚔️ Lancer un GVG</button>
                </div>
            </div>

            <!-- Colonne Droite : Roster & Historique -->
            <div style="display: flex; flex-direction: column; gap: 30px;">
                <!-- Roster -->
                <div class="card">
                    <h3 class="logo-font" style="font-size: 22px; color: #fff; margin-bottom: 15px;">👥 Roster / Membres Actifs</h3>
                    <div id="guild-members-list" style="display: flex; flex-direction: column; gap: 10px;">
                        <!-- Rempli par JS -->
                    </div>
                </div>

                <!-- Historique des Tournois -->
                <div class="card">
                    <h3 class="logo-font" style="font-size: 22px; color: #fff; margin-bottom: 15px;">🏆 Historique en Compétition</h3>
                    <div id="guild-tournaments-history" style="display: flex; flex-direction: column; gap: 8px;">
                        <!-- Rempli par JS -->
                    </div>
                </div>

                <!-- Historique GvG -->
                <div class="card">
                    <h3 class="logo-font" style="font-size: 22px; color: #fff; margin-bottom: 15px;">⚔️ Duels GvG Communautaires</h3>
                    
                    <div style="display: grid; grid-template-columns: 1fr 1fr 1fr; gap: 15px; margin-bottom: 20px; text-align: center;">
                        <div class="card2" style="padding: 10px;">
                            <span style="font-size:10px; color:var(--text-muted); text-transform:uppercase;">Victoires GvG</span>
                            <strong style="font-size: 20px; color: var(--accent-green); display: block;" id="gvg-wins-count">0</strong>
                        </div>
                        <div class="card2" style="padding: 10px;">
                            <span style="font-size:10px; color:var(--text-muted); text-transform:uppercase;">Défaites GvG</span>
                            <strong style="font-size: 20px; color: #ef4444; display: block;" id="gvg-losses-count">0</strong>
                        </div>
                        <div class="card2" style="padding: 10px;">
                            <span style="font-size:10px; color:var(--text-muted); text-transform:uppercase;">Ratio Combats</span>
                            <strong style="font-size: 20px; color: var(--accent-cyan); display: block;" id="gvg-ratio">0%</strong>
                        </div>
                    </div>

                    <div style="overflow-x: auto;">
                        <table class="responsive-table" style="width: 100%; border-collapse: collapse; font-size: 12px; text-align: left;">
                            <thead>
                                <tr style="border-bottom: 0.5px solid var(--border); color: var(--text-muted);">
                                    <th style="padding: 8px;">Adversaire</th>
                                    <th style="padding: 8px;">Format</th>
                                    <th style="padding: 8px;">Date</th>
                                    <th style="padding: 8px;">Résultat</th>
                                    <th style="padding: 8px; text-align: center;">Points</th>
                                </tr>
                            </thead>
                            <tbody id="gvg-history-list">
                                <tr>
                                    <td colspan="5" style="color:var(--text-muted); text-align:center; padding: 15px 0;">Aucun combat enregistré</td>
                                </tr>
                            </tbody>
                        </table>
                    </div>
                </div>
            </div>

        </div>
    </div>


    <!-- CAS 2 : LISTE DES GUILDES (Par défaut) -->
    <div id="guilds-list-view">
        
        <!-- Header Page -->
        <div style="display: flex; flex-wrap: wrap; justify-content: space-between; align-items: center; gap: 20px; margin-bottom: 40px;">
            <div>
                <h1 style="font-size: 40px; color: #fff; text-transform: uppercase;">🛡️ GUILDES COMMUNAUTAIRES</h1>
                <p style="color: var(--text-muted); font-size: 15px; margin-top: 5px;">Rejoins un groupe soudé, entraîne-toi en équipe et participe aux guerres de guildes.</p>
            </div>
            <!-- Création de guilde -->
            <button onclick="scrollToGuildRegister()" class="btn btn-primary">
                🛡️ Inscrire ma Guilde
            </button>
        </div>

        <!-- Filtres -->
        <div class="card" style="padding: 20px; margin-bottom: 30px; display: flex; flex-wrap: wrap; gap: 15px; align-items: center; background: var(--bg-card);">
            <!-- Recherche par nom -->
            <input type="text" id="guild-search-input" onkeyup="handleGuildSearch(this.value)" class="form-control" placeholder="Rechercher par nom de guilde..." style="max-width: 250px; background: var(--bg-primary); border-color: var(--border);">

            <!-- Sélection Pays -->
            <select id="filter-guild-pays" onchange="applyGuildFilters()" class="form-control" style="max-width: 180px; background: var(--bg-primary); border-color: var(--border);">
                <option value="">🌍 Tous Pays</option>
                <option value="Algérie">Algérie</option>
                <option value="Cameroun">Cameroun</option>
                <option value="Côte d'Ivoire">Côte d'Ivoire</option>
                <option value="Maroc">Maroc</option>
                <option value="Sénégal">Sénégal</option>
                <option value="Tunisie">Tunisie</option>
            </select>

            <!-- Sélection Langue -->
            <select id="filter-guild-langue" onchange="applyGuildFilters()" class="form-control" style="max-width: 180px; background: var(--bg-primary); border-color: var(--border);">
                <option value="">🗣️ Toutes Langues</option>
                <option value="Français">Français</option>
                <option value="Arabe">Arabe</option>
                <option value="Wolof">Wolof</option>
                <option value="Anglais">Anglais</option>
            </select>
        </div>

        <!-- Grille Guildes -->
        <div id="guilds-grid" style="display: grid; grid-template-columns: repeat(auto-fit, minmax(320px, 1fr)); gap: 25px; margin-bottom: 60px;">
            <!-- Chargé par JS -->
            <div style="text-align: center; color: var(--text-muted); grid-column: 1/-1; padding: 40px 0;">
                <div class="laura-writing-dot" style="display:inline-block; margin:0 3px;"></div>
                <div class="laura-writing-dot" style="display:inline-block; margin:0 3px;"></div>
                <div class="laura-writing-dot" style="display:inline-block; margin:0 3px;"></div>
            </div>
        </div>

        <!-- Formulaire Inscription Guilde -->
        <section id="guild-register-section" class="fade-in" style="max-width: 700px; margin: 0 auto; background: var(--bg-card); border: 0.5px solid var(--border); border-radius: 12px; padding: 40px 30px;">
            <div style="text-align: center; margin-bottom: 30px;">
                <h2 style="font-size: 28px; color: #fff; text-transform: uppercase;">🛡️ INSCRIRE MA GUILDE</h2>
                <p style="color: var(--text-muted); font-size: 13px; margin-top: 5px;">Rendez votre guilde visible dans l'annuaire pour attirer les meilleurs joueurs.</p>
            </div>

            <form id="guild-apply-form" onsubmit="handleGuildApply(event)">
                <div class="form-group">
                    <label class="form-label">Nom de la Guilde (Rajdhani)</label>
                    <input type="text" id="g-name" class="form-control" required placeholder="ex: SNAKE SHIELD">
                </div>

                <div style="display: grid; grid-template-columns: 1fr 1fr; gap: 15px;">
                    <div class="form-group">
                        <label class="form-label">Pays</label>
                        <select id="g-pays" class="form-control" style="background: var(--bg-card2);" required>
                            <option value="Algérie">Algérie</option>
                            <option value="Cameroun">Cameroun</option>
                            <option value="Côte d'Ivoire">Côte d'Ivoire</option>
                            <option value="Maroc">Maroc</option>
                            <option value="Sénégal">Sénégal</option>
                            <option value="Tunisie">Tunisie</option>
                        </select>
                    </div>
                    <div class="form-group">
                        <label class="form-label">Langues parlées (Séparées par des virgules)</label>
                        <input type="text" id="g-langues" class="form-control" required placeholder="Français, Wolof">
                    </div>
                </div>

                <div style="display: grid; grid-template-columns: 1fr 1fr; gap: 15px;">
                    <div class="form-group">
                        <label class="form-label">Nombre de membres actuels</label>
                        <input type="number" id="g-membres" class="form-control" required placeholder="ex: 12">
                    </div>
                    <div class="form-group">
                        <label class="form-label">Nombre maximum de membres</label>
                        <input type="number" id="g-max" class="form-control" required placeholder="ex: 50">
                    </div>
                </div>

                <div class="form-group">
                    <label class="form-label">Niveau d'activité</label>
                    <select id="g-activite" class="form-control" style="background: var(--bg-card2);" required>
                        <option value="faible">Faible (Casual)</option>
                        <option value="moyen">Moyen (Régulier)</option>
                        <option value="élevé">Élevé (Compétitif)</option>
                        <option value="élite">Élite (Tournois pro)</option>
                    </select>
                </div>

                <div class="form-group">
                    <label class="form-label">Lien preuve de guilde (screenshot de la guilde en jeu)</label>
                    <input type="url" id="g-proof" class="form-control" required placeholder="https://imgbb.com/ma-guilde">
                </div>

                <button type="submit" class="btn btn-primary" style="width: 100%; margin-top: 15px;">Soumettre l'inscription</button>
            </form>
        </section>

    </div>

    <!-- Modal Défi GvG 4 Étapes -->
    <div id="gvg-challenge-modal" class="modal">
        <div class="modal-content" style="max-width: 550px; padding: 30px;">
            <button onclick="toggleGvgModal(false)" class="modal-close">&times;</button>
            
            <h3 class="logo-font" style="font-size: 24px; color: var(--ff-orange); margin-bottom: 20px; text-transform: uppercase;">⚔️ Lancer un Défi GvG</h3>
            
            <!-- Indicateur d'étape -->
            <div style="display: flex; justify-content: space-between; margin-bottom: 25px; font-size: 11px; text-transform: uppercase; color: var(--text-muted); border-bottom: 0.5px solid var(--border); padding-bottom: 12px;">
                <span id="step-indicator-1" style="color: var(--ff-orange); font-weight:700;">1. Ma Guilde</span>
                <span id="step-indicator-2">2. Paramètres</span>
                <span id="step-indicator-3">3. Adversaire</span>
                <span id="step-indicator-4">4. Validation</span>
            </div>

            <form id="gvg-challenge-form" onsubmit="handleGvgSubmit(event)">
                <!-- Étape 1 : Choisir sa Guilde -->
                <div id="gvg-step-1" style="display: block;">
                    <p style="color: var(--text-muted); font-size: 13px; line-height: 1.5; margin-bottom: 20px;">
                        Sélectionnez la guilde représentative sous laquelle vous lancez le défi :
                    </p>
                    <div class="form-group">
                        <label class="form-label">Ma Guilde de Combat</label>
                        <select id="gvg-my-guild-select" class="form-control" style="background: var(--bg-card2);" required>
                            <!-- Rempli automatiquement -->
                        </select>
                    </div>
                    <button type="button" class="btn btn-primary" style="width: 100%; margin-top: 15px;" onclick="goToGvgStep(2)">Étape Suivante &raquo;</button>
                </div>

                <!-- Étape 2 : Paramétrer le défi -->
                <div id="gvg-step-2" style="display: none;">
                    <div style="display: grid; grid-template-columns: 1fr 1fr; gap: 15px;">
                        <div class="form-group">
                            <label class="form-label">Format de Combat</label>
                            <select id="gvg-format" class="form-control" style="background: var(--bg-card2);">
                                <option value="4v4">4v4 (Standard)</option>
                                <option value="6v6">6v6 (Extended)</option>
                                <option value="Custom">Custom Roster</option>
                            </select>
                        </div>
                        <div class="form-group">
                            <label class="form-label">Mode de Jeu</label>
                            <select id="gvg-mode" class="form-control" style="background: var(--bg-card2);">
                                <option value="Clash Squad">Clash Squad CS</option>
                                <option value="Battle Royale">Battle Royale BR</option>
                                <option value="Custom Room">Custom Room</option>
                            </select>
                        </div>
                    </div>

                    <div style="display: grid; grid-template-columns: 1fr 1fr; gap: 15px;">
                        <div class="form-group">
                            <label class="form-label">Date Souhaitée</label>
                            <input type="date" id="gvg-date" class="form-control" required style="color-scheme: dark;">
                        </div>
                        <div class="form-group">
                            <label class="form-label">Heure Souhaitée</label>
                            <input type="time" id="gvg-time" class="form-control" required style="color-scheme: dark;">
                        </div>
                    </div>

                    <div class="form-group">
                        <label class="form-label">Enjeu du Combat</label>
                        <select id="gvg-prize" class="form-control" style="background: var(--bg-card2);">
                            <option value="Honneur">Honneur communautaire</option>
                            <option value="Points communauté">50 Points communauté (Gagnant)</option>
                            <option value="Custom">Custom / Enjeu amical</option>
                        </select>
                    </div>

                    <div class="form-group">
                        <label class="form-label">Message d'accroche (Max 200 caractères)</label>
                        <textarea id="gvg-message" class="form-control" rows="2" maxlength="200" required placeholder="ex: On vous attend, venez si vous avez le courage 🔥"></textarea>
                    </div>

                    <div style="display: flex; gap: 15px; margin-top: 15px;">
                        <button type="button" class="btn btn-ghost" style="flex: 1;" onclick="goToGvgStep(1)">&laquo; Retour</button>
                        <button type="button" class="btn btn-primary" style="flex: 1;" onclick="goToGvgStep(3)">Suivant &raquo;</button>
                    </div>
                </div>

                <!-- Étape 3 : Choisir la guilde adverse -->
                <div id="gvg-step-3" style="display: none;">
                    <p style="color: var(--text-muted); font-size: 13px; line-height: 1.5; margin-bottom: 20px;">
                        Le défi sera officiellement envoyé à la guilde suivante :
                    </p>
                    <div class="card2" style="display: flex; align-items: center; gap: 15px; border-color: var(--ff-orange); margin-bottom: 20px;">
                        <div style="width: 45px; height: 45px; border-radius: 6px; background: linear-gradient(135deg, var(--ff-orange), var(--ff-orange2)); display: flex; align-items: center; justify-content: center; font-size: 20px; font-weight: 700; color: #fff;" id="gvg-target-logo">GF</div>
                        <div>
                            <strong style="color: #fff; font-size: 16px; display: block;" id="gvg-target-name">NOM DE LA GUILDE</strong>
                            <span style="font-size: 11px; color: var(--text-muted);" id="gvg-target-meta">Maroc · Élite</span>
                        </div>
                    </div>

                    <div style="display: flex; gap: 15px; margin-top: 15px;">
                        <button type="button" class="btn btn-ghost" style="flex: 1;" onclick="goToGvgStep(2)">&laquo; Retour</button>
                        <button type="button" class="btn btn-primary" style="flex: 1;" onclick="goToGvgStep(4)">Suivant &raquo;</button>
                    </div>
                </div>

                <!-- Étape 4 : Validation finale -->
                <div id="gvg-step-4" style="display: none;">
                    <h4 style="color:#fff; font-size:15px; margin-bottom:15px; text-transform:uppercase;">Résumé du défi</h4>
                    <div style="background:rgba(255,255,255,0.02); border:0.5px solid var(--border); padding:15px; border-radius:8px; display:flex; flex-direction:column; gap:10px; font-size:13px; margin-bottom:20px;">
                        <div><span style="color:var(--text-muted);">Challenger :</span> <strong id="gvg-summary-challenger" style="color:#fff;">-</strong></div>
                        <div><span style="color:var(--text-muted);">Adversaire :</span> <strong id="gvg-summary-adversary" style="color:var(--ff-orange);">-</strong></div>
                        <div><span style="color:var(--text-muted);">Format & Mode :</span> <strong id="gvg-summary-mode" style="color:#fff;">-</strong></div>
                        <div><span style="color:var(--text-muted);">Date & Heure :</span> <strong id="gvg-summary-datetime" style="color:#fff;">-</strong></div>
                        <div><span style="color:var(--text-muted);">Enjeu :</span> <strong id="gvg-summary-prize" style="color:var(--accent-gold);">-</strong></div>
                    </div>
                    
                    <div style="display: flex; gap: 15px;">
                        <button type="button" class="btn btn-ghost" style="flex: 1;" onclick="goToGvgStep(3)">&laquo; Retour</button>
                        <button type="submit" class="btn btn-primary" style="flex: 1;">⚔️ Envoyer le Défi</button>
                    </div>
                </div>
            </form>

        </div>
    </div>

</main>

<script>
// Mock data de fallback pour les guildes si Firestore vide
const fallbackGuilds = [
    { id: 'g1', nom: 'SNAKE SHIELD', pays: 'Sénégal', langues: 'Français, Wolof', membresCount: 42, maxMembres: 50, activite: 'élite', recrute: true, actif: true, stats: { tournois: 15, victoires: 6, fondee: '12/01/2025' } },
    { id: 'g2', nom: 'DZ ARMY', pays: 'Algérie', langues: 'Français, Arabe', membresCount: 48, maxMembres: 50, activite: 'élite', recrute: false, actif: true, stats: { tournois: 18, victoires: 8, fondee: '01/02/2025' } },
    { id: 'g3', nom: 'ATLAS LIONS', pays: 'Maroc', langues: 'Français, Arabe', membresCount: 22, maxMembres: 40, activite: 'élevé', recrute: true, actif: true, stats: { tournois: 10, victoires: 3, fondee: '10/03/2025' } },
    { id: 'g4', nom: 'ELEPHANTS FF', pays: 'Côte d\'Ivoire', langues: 'Français, Dioula', membresCount: 15, maxMembres: 30, activite: 'moyen', recrute: true, actif: true, stats: { tournois: 6, victoires: 1, fondee: '08/04/2025' } }
];

const fallbackRoster = [
    { name: 'SNAKE_FF_YT', role: '👑 Chef de Guilde' },
    { name: 'SN_VIPER', role: '⚔️ Officier / Bras droit' },
    { name: 'SN_APEX', role: '🔥 Tireur d\'élite' },
    { name: 'SN_CLUTCH', role: '🛡️ Rusheur pro' }
];

let allGuilds = [];
let searchQuery = '';

document.addEventListener("DOMContentLoaded", function() {
    const urlParams = new URLSearchParams(window.location.search);
    const guildId = urlParams.get('id');

    setTimeout(() => {
        if (db) {
            if (guildId) {
                loadGuildDetail(guildId);
            } else {
                loadGuildsList();
            }
        }
    }, 1000);
});

function loadGuildsList() {
    document.getElementById('guilds-list-view').style.display = 'block';
    document.getElementById('guild-detail-view').style.display = 'none';

    db.collection('guildes').where('actif', '==', true).onSnapshot(snapshot => {
        allGuilds = [];
        if (snapshot.empty) {
            // Seeder Firestore si vide
            fallbackGuilds.forEach(g => {
                db.collection('guildes').doc(g.id).set({
                    ...g,
                    createdAt: firebase.firestore.FieldValue.serverTimestamp()
                });
            });
            return;
        }

        snapshot.forEach(doc => {
            allGuilds.push({ id: doc.id, ...doc.data() });
        });

        applyGuildFilters();
    });
}

function handleGuildSearch(val) {
    searchQuery = val;
    applyGuildFilters();
}

function applyGuildFilters() {
    const grid = document.getElementById('guilds-grid');
    grid.innerHTML = '';

    const filterPays = document.getElementById('filter-guild-pays').value;
    const filterLangue = document.getElementById('filter-guild-langue').value;

    let filtered = [...allGuilds];

    // Recherche nom
    if (searchQuery.trim().length > 0) {
        filtered = filtered.filter(g => g.nom.toLowerCase().includes(searchQuery.toLowerCase()));
    }
    // Filtre pays
    if (filterPays) {
        filtered = filtered.filter(g => g.pays === filterPays);
    }
    // Filtre langue
    if (filterLangue) {
        filtered = filtered.filter(g => g.langues.toLowerCase().includes(filterLangue.toLowerCase()));
    }

    if (filtered.length === 0) {
        grid.innerHTML = '<div style="color:var(--text-muted); font-size:14px; text-align:center; grid-column:1/-1; padding:40px 0;">Aucune guilde ne correspond aux filtres.</div>';
        return;
    }

    filtered.forEach(g => {
        const initials = g.nom.split(' ').map(w => w.charAt(0)).join('').substring(0, 2).toUpperCase();
        
        let actColor = 'var(--text-muted)';
        if (g.activite === 'élite') actColor = 'var(--accent-gold)';
        else if (g.activite === 'élevé') actColor = 'var(--accent-cyan)';
        else if (g.activite === 'moyen') actColor = 'var(--accent-green)';

        const actPercent = g.activite === 'élite' ? 100 : (g.activite === 'élevé' ? 80 : (g.activite === 'moyen' ? 50 : 25));

        const badgeHTML = g.recrute 
            ? '<span class="tag tag-cert">RECRUTE</span>'
            : '<span class="tag" style="background:rgba(255,255,255,0.05); color:var(--text-muted);">COMPLET</span>';

        const card = document.createElement('div');
        card.className = 'card fade-in active';
        card.innerHTML = `
            <div style="display:flex; justify-content:space-between; align-items:flex-start; margin-bottom:15px;">
                <div style="display:flex; align-items:center; gap:12px;">
                    <div style="width:40px; height:40px; border-radius:6px; background:linear-gradient(135deg, var(--ff-orange), var(--ff-orange2)); display:flex; align-items:center; justify-content:center; color:#fff; font-weight:700; font-family:'Rajdhani'; font-size:18px;">${initials}</div>
                    <div>
                        <h3 class="logo-font" style="font-size:20px; color:#fff; margin:0;">${g.nom}</h3>
                        <span style="font-size:11px; color:var(--text-muted);">${getCountryEmoji(g.pays)} ${g.pays}</span>
                    </div>
                </div>
                ${badgeHTML}
            </div>

            <p style="font-size:12px; color:var(--text-muted); margin-bottom:15px;">🗣️ Langues : ${g.langues}</p>

            <div style="margin-bottom:15px;">
                <div style="display:flex; justify-content:space-between; font-size:11px; color:var(--text-muted); margin-bottom:4px;">
                    <span>Activité : <span style="color:${actColor}; font-weight:600; text-transform:uppercase;">${g.activite}</span></span>
                    <span>${actPercent}%</span>
                </div>
                <div style="width:100%; height:4px; background:rgba(255,255,255,0.05); border-radius:2px;">
                    <div style="width:${actPercent}%; height:100%; background:${actColor}; border-radius:2px;"></div>
                </div>
            </div>

            <div style="display:flex; justify-content:space-between; align-items:center; border-top:0.5px solid var(--border); padding-top:12px; margin-top:12px;">
                <div>
                    <span class="numbers-font" style="font-size:16px; color:#fff;">${g.membresCount} / ${g.maxMembres}</span>
                    <span style="font-size:9px; color:var(--text-muted); display:block; text-transform:uppercase;">Membres</span>
                </div>
                <a href="guildes.php?id=${g.id}" class="btn btn-ghost" style="padding:6px 16px; font-size:12px;">Voir la Guilde</a>
            </div>
        `;
        grid.appendChild(card);
    });
}

// Charger le détail d'une guilde
// Charger le détail d'une guilde
let challengerGuildId = '';
let challengerGuildNom = '';
let targetGuildId = '';
let targetGuildNom = '';
let currentGvgStep = 1;

function loadGuildDetail(id) {
    document.getElementById('guilds-list-view').style.display = 'none';
    document.getElementById('guild-detail-view').style.display = 'block';
    
    targetGuildId = id;

    db.collection('guildes').doc(id).onSnapshot(doc => {
        if (!doc.exists) {
            alert("Guilde introuvable");
            window.location.href = 'guildes.php';
            return;
        }

        const g = doc.data();
        targetGuildNom = g.nom;
        const initials = g.nom.split(' ').map(w => w.charAt(0)).join('').substring(0, 2).toUpperCase();

        document.getElementById('guild-detail-logo').innerText = initials;
        document.getElementById('guild-detail-title').innerText = g.nom;
        document.getElementById('guild-detail-subtitle').innerText = `${g.pays} · Langues : ${g.langues}`;

        // Stats Card Gauche
        document.getElementById('guild-detail-members-stat').innerText = `${g.membresCount} / ${g.maxMembres}`;
        document.getElementById('guild-detail-tourneys-stat').innerText = g.stats ? g.stats.tournois : 0;
        document.getElementById('guild-detail-wins-stat').innerText = g.stats ? g.stats.victoires : 0;
        document.getElementById('guild-detail-act-stat').innerText = g.activite;
        document.getElementById('guild-detail-date-stat').innerText = g.stats ? g.stats.fondee : 'N/A';

        // Recrutement CTA Gauche
        const recruitCard = document.getElementById('guild-recruit-card');
        if (g.recrute) {
            recruitCard.style.borderColor = 'var(--accent-green)';
            recruitCard.innerHTML = `
                <h4 class="logo-font" style="font-size:20px; color:var(--accent-green); margin-bottom:10px;">🟢 RECRUTEMENT OUVERT</h4>
                <p style="color:var(--text-muted); font-size:12px; line-height:1.5; margin-bottom:15px;">Cette guilde recrute de nouveaux survivants compétitifs de niveau MEA.</p>
                <button onclick="applyToGuild('${g.nom}')" class="btn btn-primary" style="width:100%; background:linear-gradient(135deg, var(--accent-green), #059669); border:none;">Postuler / Rejoindre</button>
            `;
        } else {
            recruitCard.style.borderColor = 'var(--border)';
            recruitCard.innerHTML = `
                <h4 class="logo-font" style="font-size:20px; color:var(--text-muted); margin-bottom:10px;">🔴 RECRUTEMENT FERMÉ</h4>
                <p style="color:var(--text-muted); font-size:12px; line-height:1.5;">La guilde est actuellement au maximum de sa capacité de roster.</p>
            `;
        }

        // Vérifier éligibilité GvG
        document.getElementById('guild-gvg-card').style.display = 'none';
        if (currentUser) {
            db.collection('users').doc(currentUser.uid).get().then(userDoc => {
                if (userDoc.exists) {
                    const userData = userDoc.data();
                    const userGuildId = userData.guilde;
                    
                    if (userGuildId && userGuildId !== id) {
                        db.collection('guildes').doc(userGuildId).get().then(myGuildDoc => {
                            if (myGuildDoc.exists) {
                                const myGuild = myGuildDoc.data();
                                const isLeaderOrOfficer = myGuild.createdBy === currentUser.uid || (myGuild.membres && myGuild.membres.some(m => m.uid === currentUser.uid && ['chef', 'officier'].includes(m.role)));
                                
                                if (isLeaderOrOfficer) {
                                    document.getElementById('guild-gvg-card').style.display = 'block';
                                    challengerGuildId = userGuildId;
                                    challengerGuildNom = myGuild.nom;
                                    
                                    // Mettre à jour dropdown step 1
                                    const select = document.getElementById('gvg-my-guild-select');
                                    select.innerHTML = `<option value="${userGuildId}">${myGuild.nom}</option>`;
                                }
                            }
                        });
                    }
                }
            });
        }

        // Roster
        const rosterContainer = document.getElementById('guild-members-list');
        rosterContainer.innerHTML = '';
        fallbackRoster.forEach(m => {
            const item = document.createElement('div');
            item.style.padding = '8px 12px';
            item.style.background = 'var(--bg-card2)';
            item.style.borderRadius = '6px';
            item.style.border = '0.5px solid var(--border)';
            item.style.display = 'flex';
            item.style.justifyContent = 'space-between';
            item.style.fontSize = '13px';
            item.innerHTML = `
                <strong style="color:#fff;">${m.name}</strong>
                <span style="color:var(--accent-cyan); font-weight:600;">${m.role}</span>
            `;
            rosterContainer.appendChild(item);
        });

        // Historique en Compétition
        const historyContainer = document.getElementById('guild-tournaments-history');
        historyContainer.innerHTML = `
            <div style="padding:10px; border-radius:6px; background:rgba(0,255,136,0.02); border:0.5px solid rgba(0,255,136,0.1); font-size:12px; display:flex; justify-content:space-between; align-items:center;">
                <span>CUP MEA SQUAD SHIELD</span>
                <strong style="color:var(--accent-gold);">🏆 Victoire / Top 1</strong>
            </div>
            <div style="padding:10px; border-radius:6px; background:rgba(255,255,255,0.01); border:0.5px solid var(--border); font-size:12px; display:flex; justify-content:space-between; align-items:center; margin-top:8px;">
                <span>SOLO KINGDOM RUMBLE</span>
                <strong style="color:var(--text-muted);">Top 10 / Roster Participé</strong>
            </div>
        `;

        // Charger Historique GvG
        loadGvgHistory(id);
    });
}

function loadGvgHistory(guildId) {
    const q1 = db.collection('gvg').where('challengerGuildeId', '==', guildId).get();
    const q2 = db.collection('gvg').where('challengedGuildeId', '==', guildId).get();
    
    Promise.all([q1, q2]).then(results => {
        let combats = [];
        let wins = 0;
        let losses = 0;
        
        results.forEach(snap => {
            snap.forEach(doc => {
                const combat = doc.data();
                combats.push({ id: doc.id, ...combat });
                
                if (combat.statut === 'termine') {
                    if (combat.winnerId === guildId) {
                        wins++;
                    } else {
                        losses++;
                    }
                }
            });
        });
        
        // Mettre à jour stats globales
        document.getElementById('gvg-wins-count').innerText = wins;
        document.getElementById('gvg-losses-count').innerText = losses;
        const total = wins + losses;
        document.getElementById('gvg-ratio').innerText = total > 0 ? Math.round((wins / total) * 100) + '%' : '0%';
        
        const tbody = document.getElementById('gvg-history-list');
        tbody.innerHTML = '';
        
        if (combats.length === 0) {
            tbody.innerHTML = '<tr><td colspan="5" style="color:var(--text-muted); text-align:center; padding: 15px 0;">Aucun combat enregistré</td></tr>';
            return;
        }
        
        // Trier par date décroissante
        combats.sort((a, b) => b.createdAt - a.createdAt);
        
        combats.forEach(c => {
            const isChallenger = c.challengerGuildeId === guildId;
            const adversaryNom = isChallenger ? c.challengedGuildeNom : c.challengerGuildeNom;
            const adversaryId = isChallenger ? c.challengedGuildeId : c.challengerGuildeId;
            
            let resultHtml = '<span class="tag" style="background:rgba(255,255,255,0.05); color:var(--text-muted);">En attente</span>';
            let pointsText = '-';
            
            if (c.statut === 'accepte') {
                resultHtml = '<span class="tag tag-cert" style="background:rgba(0, 229, 255, 0.1); color:var(--accent-cyan);">Accepté</span>';
            } else if (c.statut === 'refuse') {
                resultHtml = '<span class="tag" style="background:rgba(239, 68, 68, 0.1); color:#ef4444;">Refusé</span>';
            } else if (c.statut === 'termine') {
                if (c.winnerId === guildId) {
                    resultHtml = '<strong style="color:var(--accent-green);">Victoire</strong>';
                    pointsText = '+50';
                } else {
                    resultHtml = '<strong style="color:#ef4444;">Défaite</strong>';
                    pointsText = '0';
                }
            }
            
            const tr = document.createElement('tr');
            tr.style.borderBottom = '0.5px solid var(--border)';
            tr.innerHTML = `
                <td style="padding: 8px; font-weight: 600;"><a href="guildes.php?id=${adversaryId}" style="color:#fff; text-decoration:none;">${adversaryNom}</a></td>
                <td style="padding: 8px; color:var(--text-muted);">${c.format} · ${c.mode}</td>
                <td style="padding: 8px; color:var(--text-muted);">${c.date}</td>
                <td style="padding: 8px;">${resultHtml}</td>
                <td style="padding: 8px; text-align: center; font-weight: 700; color:var(--accent-gold);">${pointsText}</td>
            `;
            tbody.appendChild(tr);
        });
    });
}

function applyToGuild(guildName) {
    if (!currentUser) {
        alert("🔒 Vous devez d'abord vous connecter pour postuler à une guilde.");
        openAuthModal('login');
        return;
    }
    
    // Notification à l'admin fictif de guilde
    alert(`🎉 Votre demande de recrutement pour rejoindre la guilde '${guildName}' a été envoyée avec succès aux officiers ! Ils prendront contact avec vous.`);
}

function handleGuildApply(e) {
    e.preventDefault();
    if (!currentUser) {
        alert("🔒 Vous devez vous connecter pour inscrire votre guilde.");
        openAuthModal('login');
        return;
    }

    const name = document.getElementById('g-name').value;
    const pays = document.getElementById('g-pays').value;
    const langues = document.getElementById('g-langues').value;
    const membres = document.getElementById('g-membres').value;
    const max = document.getElementById('g-max').value;
    const activite = document.getElementById('g-activite').value;
    const proof = document.getElementById('g-proof').value;

    db.collection('guildes').add({
        nom: name,
        pays: pays,
        langues: langues,
        membresCount: parseInt(membres),
        maxMembres: parseInt(max),
        activite: activite,
        recrute: true,
        actif: false, // Nécessite validation administrative !
        stats: {
            tournois: 0,
            victoires: 0,
            fondee: new Date().toLocaleDateString()
        },
        proofUrl: proof,
        createdBy: currentUser.uid,
        createdAt: firebase.firestore.FieldValue.serverTimestamp()
    }).then(() => {
        // Alerte plainte validation admin
        db.collection('signalements').add({
            type: 'inscription_guilde',
            description: `Demande d'inscription de guilde de ${name} (${pays}, Membres: ${membres}/${max}, Preuve: ${proof}).`,
            plaignantId: currentUser.uid,
            sujetId: name,
            statut: 'NOUVEAU',
            notesAdmin: '',
            createdAt: firebase.firestore.FieldValue.serverTimestamp()
        });

        alert("🎉 Demande d'inscription soumise ! Un modérateur va examiner les détails et activer votre guilde sous 24h.");
        document.getElementById('guild-apply-form').reset();
    });
}

function scrollToGuildRegister() {
    document.getElementById('guild-register-section').scrollIntoView({ behavior: 'smooth' });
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

// GvG CHALLENGE FUNCTIONS
function openGvgChallengeModal() {
    if (!currentUser) return;
    
    // Set target info in step 3
    document.getElementById('gvg-target-name').innerText = targetGuildNom;
    document.getElementById('gvg-target-meta').innerText = `ID: ${targetGuildId} · Active`;
    document.getElementById('gvg-target-logo').innerText = targetGuildNom.split(' ').map(w => w.charAt(0)).join('').substring(0, 2).toUpperCase();

    // Reset step
    goToGvgStep(1);
    
    // Open Modal
    toggleGvgModal(true);
}

function toggleGvgModal(open) {
    const modal = document.getElementById('gvg-challenge-modal');
    if (open) {
        modal.classList.add('open');
    } else {
        modal.classList.remove('open');
    }
}

function goToGvgStep(step) {
    currentGvgStep = step;
    
    // Hide all steps
    document.getElementById('gvg-step-1').style.display = 'none';
    document.getElementById('gvg-step-2').style.display = 'none';
    document.getElementById('gvg-step-3').style.display = 'none';
    document.getElementById('gvg-step-4').style.display = 'none';
    
    // Reset indicator colors
    document.getElementById('step-indicator-1').style.color = 'var(--text-muted)';
    document.getElementById('step-indicator-2').style.color = 'var(--text-muted)';
    document.getElementById('step-indicator-3').style.color = 'var(--text-muted)';
    document.getElementById('step-indicator-4').style.color = 'var(--text-muted)';
    
    document.getElementById('step-indicator-1').style.fontWeight = 'normal';
    document.getElementById('step-indicator-2').style.fontWeight = 'normal';
    document.getElementById('step-indicator-3').style.fontWeight = 'normal';
    document.getElementById('step-indicator-4').style.fontWeight = 'normal';
    
    // Show active step
    document.getElementById('gvg-step-' + step).style.display = 'block';
    
    // Highlight indicator
    const indicator = document.getElementById('step-indicator-' + step);
    indicator.style.color = 'var(--ff-orange)';
    indicator.style.fontWeight = '700';
    
    // Populate summary for step 4
    if (step === 4) {
        document.getElementById('gvg-summary-challenger').innerText = challengerGuildNom;
        document.getElementById('gvg-summary-adversary').innerText = targetGuildNom;
        
        const format = document.getElementById('gvg-format').value;
        const mode = document.getElementById('gvg-mode').value;
        document.getElementById('gvg-summary-mode').innerText = `${format} · ${mode}`;
        
        const date = document.getElementById('gvg-date').value;
        const time = document.getElementById('gvg-time').value;
        document.getElementById('gvg-summary-datetime').innerText = `${date} à ${time}`;
        
        const prize = document.getElementById('gvg-prize').value;
        document.getElementById('gvg-summary-prize').innerText = prize;
    }
}

function handleGvgSubmit(e) {
    e.preventDefault();
    if (!currentUser) return;
    
    const format = document.getElementById('gvg-format').value;
    const mode = document.getElementById('gvg-mode').value;
    const date = document.getElementById('gvg-date').value;
    const heure = document.getElementById('gvg-time').value;
    const message = document.getElementById('gvg-message').value;
    const enjeu = document.getElementById('gvg-prize').value;
    
    db.collection('gvg').add({
        challengerGuildeId: challengerGuildId,
        challengerGuildeNom: challengerGuildNom,
        challengedGuildeId: targetGuildId,
        challengedGuildeNom: targetGuildNom,
        format: format,
        mode: mode,
        date: date,
        heure: heure,
        message: message,
        enjeu: enjeu,
        statut: 'en_attente',
        createdBy: currentUser.uid,
        createdAt: firebase.firestore.FieldValue.serverTimestamp()
    }).then(docRef => {
        // Envoi notifications aux leaders/officiers de la guilde adverse
        db.collection('guildes').doc(targetGuildId).get().then(targetGuildDoc => {
            if (targetGuildDoc.exists) {
                const targetGuild = targetGuildDoc.data();
                
                // 1. Récupérer le pseudo ou UID du chef
                const leaderUid = targetGuild.createdBy;
                
                // 2. Créer la notification in-app pour le chef
                if (leaderUid) {
                    db.collection('notifications').add({
                        userId: leaderUid,
                        title: "⚔️ Défi GvG Reçu !",
                        message: `La guilde ${challengerGuildNom} vous défie en GvG ! Répondez avant 48h.`,
                        type: 'TOURNOI',
                        link: `gvg.php?id=${docRef.id}`,
                        read: false,
                        createdAt: firebase.firestore.FieldValue.serverTimestamp()
                    });
                    
                    // Récupérer l'email du chef pour lui envoyer l'email Resend
                    db.collection('users').doc(leaderUid).get().then(leaderUserDoc => {
                        if (leaderUserDoc.exists) {
                            const leaderUser = leaderUserDoc.data();
                            if (leaderUser.email && leaderUser.emailNotifs !== false) {
                                // Envoi via proxy PHP
                                fetch('api/send-email.php', {
                                    method: 'POST',
                                    headers: { 'Content-Type': 'application/x-www-form-urlencoded' },
                                    body: `email=${encodeURIComponent(leaderUser.email)}&pseudo=${encodeURIComponent(leaderUser.pseudo || '')}&type=admin_broadcast&title=${encodeURIComponent("⚔️ Défi GvG reçu !")}&message=${encodeURIComponent(`Salut, la guilde ${challengerGuildNom} vous a envoyé un défi GvG (Format: ${format}, Mode: ${mode}, Date: ${date} à ${heure}).\nAccroche: "${message}"`)}&link=${encodeURIComponent(`gvg.php?id=${docRef.id}`)}`
                                });
                            }
                        }
                    });
                }
            }
        });
        
        alert("⚔️ Votre défi GvG a été transmis avec succès ! Les officiers de la guilde adverse ont été notifiés.");
        toggleGvgModal(false);
    }).catch(err => {
        console.error("Gvg submission failed: ", err);
        alert("Une erreur s'est produite lors de l'envoi du défi.");
    });
}
</script>

<?php require_once __DIR__ . '/footer.php'; ?>
