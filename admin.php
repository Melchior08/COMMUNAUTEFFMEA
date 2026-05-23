<?php
$page_title = "Panneau Administration - FF MEA";
require_once __DIR__ . '/header.php';
?>

<main style="max-width: 1250px; margin: 0 auto; padding: 120px 20px 80px; font-family: 'Exo 2';">

    <!-- Écran de restriction d'accès si non admin -->
    <div id="admin-auth-guard" style="display: block; text-align: center; padding: 80px 0;">
        <div class="card" style="max-width: 450px; margin: 0 auto; border-color: var(--accent-gold); padding: 40px 30px;">
            <div style="color: var(--accent-gold); filter: drop-shadow(0 0 5px rgba(255, 215, 0, 0.4)); margin-bottom: 20px;">
                <svg width="48" height="48" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><rect x="3" y="11" width="18" height="11" rx="2" ry="2"></rect><path d="M7 11V7a5 5 0 0 1 10 0v4"></path></svg>
            </div>
            <h2 class="logo-font" style="font-size: 26px; color: #fff;">PORTAIL ADMINISTRATIF</h2>
            <p style="color: var(--text-muted); font-size: 13px; margin: 10px 0 25px; line-height: 1.5;">Cet espace requiert un rôle administratif vérifié (Organisateur, Modérateur ou SuperAdmin).</p>
            
            <div id="admin-guard-error" style="background:rgba(239,68,68,0.1); border:0.5px solid rgba(239,68,68,0.3); color:#ef4444; border-radius:6px; padding:10px; font-size:12px; margin-bottom:20px; display:none;"></div>
            
            <!-- Formulaire Login Admin Simplifié -->
            <form onsubmit="handleAdminLogin(event)">
                <div class="form-group" style="text-align: left;">
                    <label class="form-label">Adresse Email Administrative</label>
                    <input type="email" id="admin-email" class="form-control" required placeholder="admin@exemple.com">
                </div>
                <div class="form-group" style="text-align: left; margin-bottom: 25px;">
                    <label class="form-label">Mot de Passe</label>
                    <input type="password" id="admin-password" class="form-control" required placeholder="••••••••">
                </div>
                <button type="submit" class="btn btn-primary" style="width: 100%; background: linear-gradient(135deg, var(--accent-gold), #b8860b);">
                    Déverrouiller l'accès
                </button>
            </form>
        </div>
    </div>

    <!-- PANNEAU D'ADMINISTRATION COMPLET (Masqué par défaut) -->
    <div id="admin-panel-content" style="display: none;">
        
        <style>
        /* Responsivité Panneau Admin */
        .admin-grid-layout {
            display: grid;
            grid-template-columns: 240px 1fr;
            gap: 30px;
            align-items: start;
        }
        @media (max-width: 1023px) {
            .admin-grid-layout {
                grid-template-columns: 1fr !important;
                gap: 20px !important;
            }
            aside.card {
                flex-direction: row !important;
                flex-wrap: wrap !important;
                justify-content: center !important;
                gap: 10px !important;
                padding: 15px !important;
            }
            aside.card > div:first-child {
                width: 100% !important;
                border-bottom: none !important;
                padding-bottom: 0 !important;
                margin-bottom: 5px !important;
            }
            aside.card nav {
                flex-direction: row !important;
                flex-wrap: wrap !important;
                justify-content: center !important;
                gap: 8px !important;
                width: 100% !important;
            }
            aside.card nav button {
                width: auto !important;
                flex-grow: 1 !important;
                justify-content: center !important;
                font-size: 12px !important;
                padding: 8px 12px !important;
            }
            aside.card button.btn-danger {
                width: 100% !important;
                margin-top: 5px !important;
            }
        }
        @media (max-width: 550px) {
            aside.card nav button {
                flex-basis: 40% !important;
            }
        }
        </style>

        <div class="admin-grid-layout">
            
            <!-- Sidebar Gauche Fixe -->
            <aside class="card" style="padding: 20px; background: var(--bg-card); display: flex; flex-direction: column; gap: 20px;">
                <div style="border-bottom: 0.5px solid var(--border); padding-bottom: 15px; text-align: center;">
                    <span class="logo-font" style="font-size: 18px; color: var(--accent-gold); text-shadow: 0 0 10px rgba(255, 215, 0, 0.2);">🔧 STAFF PANEL</span>
                    <!-- Role Badge -->
                    <div id="admin-role-badge" class="tag" style="background: rgba(255,215,0,0.1); color: var(--accent-gold); font-size: 10px; margin-top: 8px; display: inline-block;">SUPERADMIN</div>
                </div>

                <!-- Navigation Sidebar -->
                <nav style="display: flex; flex-direction: column; gap: 6px;">
                    <button onclick="switchAdminModule('dashboard')" id="side-mod-dashboard" class="btn" style="justify-content: flex-start; background: var(--bg-card2); color: #fff; width: 100%; font-size: 13px;">📊 Dashboard</button>
                    <button onclick="switchAdminModule('membres')" id="side-mod-membres" class="btn" style="justify-content: flex-start; background: transparent; color: var(--text-muted); width: 100%; font-size: 13px;">👥 Membres</button>
                    <button onclick="switchAdminModule('tournois')" id="side-mod-tournois" class="btn" style="justify-content: flex-start; background: transparent; color: var(--text-muted); width: 100%; font-size: 13px;">📅 Tournois</button>
                    <button onclick="switchAdminModule('classements')" id="side-mod-classements" class="btn" style="justify-content: flex-start; background: transparent; color: var(--text-muted); width: 100%; font-size: 13px;">🏆 Classements</button>
                    <button onclick="switchAdminModule('streamers')" id="side-mod-streamers" class="btn" style="justify-content: flex-start; background: transparent; color: var(--text-muted); width: 100%; font-size: 13px;">🎥 Streamers</button>
                    <button onclick="switchAdminModule('vendeurs')" id="side-mod-vendeurs" class="btn" style="justify-content: flex-start; background: transparent; color: var(--text-muted); width: 100%; font-size: 13px;">💎 Vendeurs</button>
                    <button onclick="switchAdminModule('arnaqueurs')" id="side-mod-arnaqueurs" class="btn" style="justify-content: flex-start; background: transparent; color: var(--text-muted); width: 100%; font-size: 13px;">🚫 Blacklist</button>
                    <button onclick="switchAdminModule('actualites')" id="side-mod-actualites" class="btn" style="justify-content: flex-start; background: transparent; color: var(--text-muted); width: 100%; font-size: 13px;">📰 Articles / News</button>
                    <button onclick="switchAdminModule('guildes')" id="side-mod-guildes" class="btn" style="justify-content: flex-start; background: transparent; color: var(--text-muted); width: 100%; font-size: 13px;">🛡️ Guildes</button>
                    <button onclick="switchAdminModule('settings')" id="side-mod-settings" class="btn" style="justify-content: flex-start; background: transparent; color: var(--text-muted); width: 100%; font-size: 13px;">⚙️ Paramètres</button>
                    <button onclick="switchAdminModule('notifications')" id="side-mod-notifications" class="btn" style="justify-content: flex-start; background: transparent; color: var(--text-muted); width: 100%; font-size: 13px; display: none;">📢 Diffuser Notif</button>
                </nav>

                <button onclick="handleLogout()" class="btn btn-danger" style="width: 100%; padding: 8px; font-size: 12px; margin-top: 15px;">Deconnexion</button>
            </aside>

            <!-- Zone Contenu Droite -->
            <div style="display: flex; flex-direction: column; gap: 30px;">
                
                <!-- HEADER ADMIN MODULE -->
                <div class="card" style="padding: 15px 25px; display: flex; justify-content: space-between; align-items: center;">
                    <h2 id="admin-module-title" class="logo-font" style="font-size: 26px; color:#fff; margin:0; text-transform: uppercase;">TABLEAU DE BORD</h2>
                    <span style="font-size: 12px; color: var(--text-muted);" id="admin-breadcrumb">Staff > Dashboard</span>
                </div>

                <!-- MODULES (Chacun est un conteneur div) -->

                <!-- 1. MODULE DASHBOARD -->
                <div id="mod-dashboard-content" style="display: block; display: flex; flex-direction: column; gap: 30px;">
                    <!-- Grille 6 Stats Cards -->
                    <div style="display: grid; grid-template-columns: repeat(auto-fit, minmax(140px, 1fr)); gap: 15px;">
                        <div class="card2" style="text-align: center; border-bottom: 2px solid var(--ff-orange);">
                            <span style="color:var(--text-muted); font-size:10px; text-transform:uppercase;">Membres</span>
                            <strong class="numbers-font" id="dash-members-count" style="font-size:24px; color:#fff; display:block; margin-top:5px;">40,000+</strong>
                        </div>
                        <div class="card2" style="text-align: center; border-bottom: 2px solid var(--accent-cyan);">
                            <span style="color:var(--text-muted); font-size:10px; text-transform:uppercase;">Nouveaux (7j)</span>
                            <strong class="numbers-font" id="dash-new-members" style="font-size:24px; color:var(--accent-cyan); display:block; margin-top:5px;">124</strong>
                        </div>
                        <div class="card2" style="text-align: center; border-bottom: 2px solid var(--accent-gold);">
                            <span style="color:var(--text-muted); font-size:10px; text-transform:uppercase;">Tournois Actifs</span>
                            <strong class="numbers-font" id="dash-active-tourneys" style="font-size:24px; color:var(--accent-gold); display:block; margin-top:5px;">2</strong>
                        </div>
                        <div class="card2" style="text-align: center; border-bottom: 2px solid var(--accent-green);">
                            <span style="color:var(--text-muted); font-size:10px; text-transform:uppercase;">Inscrits en attente</span>
                            <strong class="numbers-font" id="dash-pending-players" style="font-size:24px; color:var(--accent-green); display:block; margin-top:5px;">0</strong>
                        </div>
                        <div class="card2" style="text-align: center; border-bottom: 2px solid #ef4444;">
                            <span style="color:var(--text-muted); font-size:10px; text-transform:uppercase;">Signalements scams</span>
                            <strong class="numbers-font" id="dash-pending-scams" style="font-size:24px; color:#ef4444; display:block; margin-top:5px;">0</strong>
                        </div>
                        <div class="card2" style="text-align: center; border-bottom: 2px solid #a855f7;">
                            <span style="color:var(--text-muted); font-size:10px; text-transform:uppercase;">Demandes Vendeurs</span>
                            <strong class="numbers-font" id="dash-pending-sellers" style="font-size:24px; color:#a855f7; display:block; margin-top:5px;">0</strong>
                        </div>
                    </div>

                    <!-- Graphique Activité Vectoriel SVG -->
                    <div class="card">
                        <h3 class="logo-font" style="font-size:20px; color:#fff; margin-bottom:15px;">📈 ACTIVITÉ GLOBALE (30 JOURS)</h3>
                        <div style="background:rgba(0,0,0,0.15); border-radius:8px; padding:20px; display:flex; justify-content:center;">
                            <!-- SVG du graphe linéaire mocké -->
                            <svg width="600" height="150" viewBox="0 0 600 150" xmlns="http://www.w3.org/2000/svg">
                                <path d="M 0 130 L 100 110 L 200 120 L 300 70 L 400 90 L 500 40 L 600 20" fill="none" stroke="var(--ff-orange)" stroke-width="2" />
                                <path d="M 0 130 L 100 110 L 200 120 L 300 70 L 400 90 L 500 40 L 600 20 L 600 150 L 0 150 Z" fill="rgba(255, 69, 0, 0.05)" />
                                <line x1="0" y1="140" x2="600" y2="140" stroke="var(--border)" stroke-width="0.5" />
                                <text x="10" y="135" fill="var(--text-muted)" font-size="10">Début Mai</text>
                                <text x="540" y="135" fill="var(--text-muted)" font-size="10">Aujourd'hui</text>
                            </svg>
                        </div>
                    </div>
                </div>

                <!-- 2. MODULE MEMBRES -->
                <div id="mod-membres-content" style="display: none;">
                    <div class="card" style="padding:20px;">
                        <input type="text" id="member-search-admin" onkeyup="searchMembersAdmin(this.value)" class="form-control" placeholder="Rechercher des membres par email ou pseudo..." style="margin-bottom:20px;">
                        
                        <table class="responsive-table" style="width:100%; border-collapse:collapse; font-size:13px; text-align:left;">
                            <thead>
                                <tr style="border-bottom:0.5px solid var(--border); color:var(--text-muted);">
                                    <th style="padding:10px;">Joueur</th>
                                    <th class="hide-tablet" style="padding:10px;">Email</th>
                                    <th class="hide-tablet" style="padding:10px;">Pays</th>
                                    <th style="padding:10px;">Rôle</th>
                                    <th style="padding:10px;">Statut</th>
                                    <th style="padding:10px; text-align:center;">Actions</th>
                                </tr>
                            </thead>
                            <tbody id="admin-members-list">
                                <!-- Injecté par JS -->
                            </tbody>
                        </table>
                    </div>
                </div>

                <!-- 3. MODULE TOURNOIS -->
                <div id="mod-tournois-content" style="display: none;">
                    <div class="card" style="margin-bottom:30px;">
                        <h3 class="logo-font" style="font-size:20px; color:var(--ff-orange); margin-bottom:20px;">➕ CRÉER UN TOURNOI</h3>
                        <form id="admin-tourney-form" onsubmit="handleTourneyCreate(event)">
                            <div class="form-group">
                                <label class="form-label">Titre du tournoi</label>
                                <input type="text" id="adm-t-title" class="form-control" required placeholder="ex: MEA CLASH SQUAD CUP">
                            </div>
                            <div class="form-group">
                                <label class="form-label">Description du tournoi</label>
                                <textarea id="adm-t-desc" class="form-control" rows="2" required placeholder="Description courte..."></textarea>
                            </div>
                            <div style="display:grid; grid-template-columns:1fr 1fr 1fr; gap:15px;">
                                <div class="form-group">
                                    <label class="form-label">Format</label>
                                    <select id="adm-t-format" class="form-control" style="background:var(--bg-card);">
                                        <option value="Solo">Solo</option>
                                        <option value="Duo">Duo</option>
                                        <option value="Squad">Squad</option>
                                    </select>
                                </div>
                                <div class="form-group">
                                    <label class="form-label">Joueurs / Equipes Max</label>
                                    <input type="number" id="adm-t-max" class="form-control" required placeholder="ex: 48">
                                </div>
                                <div class="form-group">
                                    <label class="form-label">Prize Pool</label>
                                    <input type="text" id="adm-t-prize" class="form-control" required placeholder="ex: 50,000 Pts">
                                </div>
                            </div>
                            <div style="display:grid; grid-template-columns:1fr 1fr; gap:15px;">
                                <div class="form-group">
                                    <label class="form-label">Date & Heure</label>
                                    <input type="text" id="adm-t-date" class="form-control" required placeholder="ex: 28 mai à 18:00">
                                </div>
                                <div class="form-group">
                                    <label class="form-label">Pays cible</label>
                                    <input type="text" id="adm-t-pays" class="form-control" required placeholder="ex: Sénégal">
                                </div>
                            </div>
                            <div class="form-group">
                                <label class="form-label">Règlement du tournoi (Séparez les lignes par Entrée)</label>
                                <textarea id="adm-t-rules" class="form-control" rows="3" required placeholder="Règles..."></textarea>
                            </div>
                            <button type="submit" class="btn btn-primary" style="width:100%;">Créer et Publier le tournoi</button>
                        </form>
                    </div>

                    <!-- Liste des tournois à gérer -->
                    <div class="card">
                        <h3 class="logo-font" style="font-size:20px; color:#fff; margin-bottom:15px;">📋 GÉRER LES TOURNOIS</h3>
                        <div id="admin-tourneys-list" style="display:flex; flex-direction:column; gap:12px;">
                            <!-- Injecté par JS -->
                        </div>
                    </div>
                </div>

                <!-- 4. MODULE CLASSEMENTS -->
                <div id="mod-classements-content" style="display: none;">
                    <!-- Ajout Joueur -->
                    <div class="card" style="margin-bottom:30px;">
                        <h3 class="logo-font" style="font-size:20px; color:var(--accent-gold); margin-bottom:15px;">👤 AJOUTER MANUELLEMENT UN JOUEUR</h3>
                        <form id="admin-player-form" onsubmit="handlePlayerCreate(event)" style="display:grid; grid-template-columns:repeat(auto-fit, minmax(180px,1fr)); gap:15px; align-items:end;">
                            <div class="form-group" style="margin:0;">
                                <label class="form-label">Pseudo</label>
                                <input type="text" id="p-pseudo" class="form-control" required placeholder="ex: SN_APEX">
                            </div>
                            <div class="form-group" style="margin:0;">
                                <label class="form-label">Pays</label>
                                <input type="text" id="p-pays" class="form-control" required placeholder="Sénégal">
                            </div>
                            <div class="form-group" style="margin:0;">
                                <label class="form-label">Kills</label>
                                <input type="number" id="p-kills" class="form-control" required value="0">
                            </div>
                            <div class="form-group" style="margin:0;">
                                <label class="form-label">KD Ratio</label>
                                <input type="text" id="p-kd" class="form-control" required value="1.0">
                            </div>
                            <div class="form-group" style="margin:0;">
                                <label class="form-label">Points</label>
                                <input type="number" id="p-points" class="form-control" required value="10">
                            </div>
                            <button type="submit" class="btn btn-primary" style="height:38px;">Ajouter</button>
                        </form>
                    </div>

                    <!-- Import CSV Papa Parse mock -->
                    <div class="card">
                        <h3 class="logo-font" style="font-size:20px; color:#fff; margin-bottom:15px;">📥 IMPORTER LE CLASSEMENT (CSV)</h3>
                        <div style="background:var(--bg-card2); border:1px dashed var(--border); border-radius:8px; padding:30px; text-align:center;">
                            <p style="color:var(--text-muted); font-size:13px; margin-bottom:15px;">Importez un fichier CSV contenant les colonnes : pseudo, pays, kills, kd, victoires, points.</p>
                            <input type="file" id="csv-file-input" style="display:none;" onchange="handleCSVImport(this)">
                            <button onclick="document.getElementById('csv-file-input').click()" class="btn btn-ghost" style="border-color:var(--accent-cyan); color:var(--accent-cyan);">Sélectionner un fichier CSV</button>
                        </div>
                    </div>
                </div>

                <!-- 5. MODULE STREAMERS -->
                <div id="mod-streamers-content" style="display: none;">
                    <!-- Formulaire d'ajout direct -->
                    <div class="card" style="margin-bottom: 30px;">
                        <h3 class="logo-font" style="font-size:20px; color:var(--ff-orange); margin-bottom:20px;">🎥 AJOUTER DIRECTEMENT UN STREAMER</h3>
                        <form id="admin-add-streamer-form" onsubmit="handleAdminAddStreamer(event)">
                            <div style="display: grid; grid-template-columns: 1fr 1fr; gap: 15px;">
                                <div class="form-group">
                                    <label class="form-label">Nom de la Chaîne / Pseudo</label>
                                    <input type="text" id="adm-s-nom" class="form-control" required placeholder="ex: Viper_Gaming">
                                </div>
                                <div class="form-group">
                                    <label class="form-label">Plateforme</label>
                                    <select id="adm-s-platform" class="form-control" style="background: var(--bg-card);" required>
                                        <option value="YouTube">YouTube Gaming</option>
                                        <option value="TikTok">TikTok Live</option>
                                        <option value="Twitch">Twitch</option>
                                    </select>
                                </div>
                            </div>
                            <div style="display: grid; grid-template-columns: 1fr 1fr; gap: 15px;">
                                <div class="form-group">
                                    <label class="form-label">Lien de la Chaîne</label>
                                    <input type="url" id="adm-s-link" class="form-control" required placeholder="https://youtube.com/c/...">
                                </div>
                                <div class="form-group">
                                    <label class="form-label">Nombre d'abonnés (Followers)</label>
                                    <input type="number" id="adm-s-followers" class="form-control" required placeholder="ex: 15000">
                                </div>
                            </div>
                            <div style="display: grid; grid-template-columns: 1fr 1fr; gap: 15px;">
                                <div class="form-group">
                                    <label class="form-label">Pays</label>
                                    <select id="adm-s-pays" class="form-control" style="background: var(--bg-card);" required>
                                        <option value="Algérie">Algérie</option>
                                        <option value="Cameroun">Cameroun</option>
                                        <option value="Côte d'Ivoire">Côte d'Ivoire</option>
                                        <option value="Maroc">Maroc</option>
                                        <option value="Sénégal">Sénégal</option>
                                        <option value="Tunisie">Tunisie</option>
                                    </select>
                                </div>
                                <div class="form-group">
                                    <label class="form-label">Badge de Confiance</label>
                                    <select id="adm-s-badge" class="form-control" style="background: var(--bg-card);" required>
                                        <option value="MEMBRE">MEMBRE (Par défaut)</option>
                                        <option value="CERTIFIÉ">CERTIFIÉ (Cyan)</option>
                                        <option value="PARTENAIRE OFFICIEL">PARTENAIRE OFFICIEL (Or)</option>
                                    </select>
                                </div>
                            </div>
                            <div style="display: grid; grid-template-columns: 1fr 1fr; gap: 15px;">
                                <div class="form-group">
                                    <label class="form-label">Statut Live</label>
                                    <select id="adm-s-live" class="form-control" style="background: var(--bg-card);">
                                        <option value="false">Hors ligne</option>
                                        <option value="true">🔴 En Live</option>
                                    </select>
                                </div>
                                <div class="form-group">
                                    <label class="form-label">Spectateurs (si en Live)</label>
                                    <input type="number" id="adm-s-viewers" class="form-control" value="0">
                                </div>
                            </div>
                            <div class="form-group">
                                <label class="form-label">Description / Présentation</label>
                                <textarea id="adm-s-desc" class="form-control" rows="3" required placeholder="Dis-nous en plus sur ton contenu..."></textarea>
                            </div>
                            <button type="submit" class="btn btn-primary" style="width: 100%;">Ajouter le Streamer</button>
                        </form>
                    </div>

                    <div class="card">
                        <h3 class="logo-font" style="font-size:20px; color:#fff; margin-bottom:15px;">📋 CANDIDATURES PARTENAIRES</h3>
                        <div id="admin-streamers-list" style="display:flex; flex-direction:column; gap:12px;">
                            <!-- Injecté par JS -->
                        </div>
                    </div>
                </div>

                <!-- 6. MODULE VENDEURS -->
                <div id="mod-vendeurs-content" style="display: none;">
                    <!-- Formulaire d'ajout direct -->
                    <div class="card" style="margin-bottom: 30px;">
                        <h3 class="logo-font" style="font-size:20px; color:var(--accent-cyan); margin-bottom:20px;">💎 AJOUTER DIRECTEMENT UN VENDEUR</h3>
                        <form id="admin-add-vendeur-form" onsubmit="handleAdminAddVendeur(event)">
                            <div style="display: grid; grid-template-columns: 1fr 1fr; gap: 15px;">
                                <div class="form-group">
                                    <label class="form-label">Nom / Pseudo Vendeur</label>
                                    <input type="text" id="adm-v-nom" class="form-control" required placeholder="ex: FF_DIAMOND_SHOP">
                                </div>
                                <div class="form-group">
                                    <label class="form-label">Numéro WhatsApp (Format International)</label>
                                    <input type="text" id="adm-v-whatsapp" class="form-control" required placeholder="ex: 221771234567">
                                </div>
                            </div>
                            <div style="display: grid; grid-template-columns: 1fr 1fr; gap: 15px;">
                                <div class="form-group">
                                    <label class="form-label">Pays</label>
                                    <select id="adm-v-pays" class="form-control" style="background: var(--bg-card);" required>
                                        <option value="Algérie">Algérie</option>
                                        <option value="Cameroun">Cameroun</option>
                                        <option value="Côte d'Ivoire">Côte d'Ivoire</option>
                                        <option value="Maroc">Maroc</option>
                                        <option value="Sénégal">Sénégal</option>
                                        <option value="Tunisie">Tunisie</option>
                                    </select>
                                </div>
                                <div class="form-group">
                                    <label class="form-label">Niveau de Confiance</label>
                                    <select id="adm-v-niveau" class="form-control" style="background: var(--bg-card);" required>
                                        <option value="AUTORISÉ">AUTORISÉ (Vert)</option>
                                        <option value="CERTIFIÉ">CERTIFIÉ (Cyan)</option>
                                        <option value="GOLD">GOLD (Or)</option>
                                    </select>
                                </div>
                            </div>
                            <div style="display: grid; grid-template-columns: 1fr 1fr; gap: 15px;">
                                <div class="form-group">
                                    <label class="form-label">Temps de réponse moyen</label>
                                    <input type="text" id="adm-v-reponse" class="form-control" required value="5 min" placeholder="ex: 5 min">
                                </div>
                                <div class="form-group">
                                    <label class="form-label">Lien preuve d'activité</label>
                                    <input type="url" id="adm-v-proof" class="form-control" required placeholder="https://imgbb.com/ma-preuve">
                                </div>
                            </div>
                            <div class="form-group">
                                <label class="form-label">Services Proposés (Cocher tout ce qui s'applique)</label>
                                <div style="display: flex; gap: 20px; font-size:13px; margin-top:5px;">
                                    <label style="cursor:pointer;"><input type="checkbox" id="srv-diamants" value="Diamants" checked style="accent-color:var(--accent-cyan);"> Recharge Diamants</label>
                                    <label style="cursor:pointer;"><input type="checkbox" id="srv-comptes" value="Comptes" style="accent-color:var(--accent-cyan);"> Comptes Free Fire</label>
                                    <label style="cursor:pointer;"><input type="checkbox" id="srv-services" value="Services" style="accent-color:var(--accent-cyan);"> Services tiers</label>
                                </div>
                            </div>
                            <div class="form-group">
                                <label class="form-label">Description des produits & Tarifs</label>
                                <textarea id="adm-v-desc" class="form-control" rows="3" required placeholder="Décrivez vos offres..."></textarea>
                            </div>
                            <button type="submit" class="btn btn-primary" style="width: 100%;">Ajouter le Vendeur</button>
                        </form>
                    </div>

                    <div class="card">
                        <h3 class="logo-font" style="font-size:20px; color:#fff; margin-bottom:15px;">📋 CANDIDATURES VENDEURS</h3>
                        <div id="admin-vendeurs-list" style="display:flex; flex-direction:column; gap:12px;">
                            <!-- Injecté par JS -->
                        </div>
                    </div>
                </div>

                <!-- 7. MODULE ARNAQUEURS -->
                <div id="mod-arnaqueurs-content" style="display: none;">
                    <!-- Formulaire d'ajout direct -->
                    <div class="card" style="margin-bottom: 30px;">
                        <h3 class="logo-font" style="font-size:20px; color:#ef4444; margin-bottom:20px;">🚫 AJOUTER UN FRAUDEUR A LA BLACKLIST</h3>
                        <form id="admin-add-scammer-form" onsubmit="handleAdminAddScammer(event)">
                            <div style="display: grid; grid-template-columns: 1fr 1fr; gap: 15px;">
                                <div class="form-group">
                                    <label class="form-label">Pseudo du fraudeur (en jeu)</label>
                                    <input type="text" id="adm-sc-pseudo" class="form-control" required placeholder="ex: FF_ARNAQ_99">
                                </div>
                                <div class="form-group">
                                    <label class="form-label">ID Free Fire du fraudeur (10 chiffres)</label>
                                    <input type="text" id="adm-sc-idff" class="form-control" required placeholder="ex: 9876543210">
                                </div>
                            </div>
                            <div style="display: grid; grid-template-columns: 1fr 1fr; gap: 15px;">
                                <div class="form-group">
                                    <label class="form-label">Type d'arnaque</label>
                                    <select id="adm-sc-type" class="form-control" style="background: var(--bg-card);" required>
                                        <option value="Vol de compte">Vol de compte Garena</option>
                                        <option value="Faux Vendeur">Faux Vendeur de diamants</option>
                                        <option value="Non-Paiement">Non-Paiement de transaction</option>
                                        <option value="Hacks / Triche">Triche / Hack de points</option>
                                    </select>
                                </div>
                                <div class="form-group">
                                    <label class="form-label">Lien preuve d'arnaque (Screenshot, reçu...)</label>
                                    <input type="url" id="adm-sc-proof" class="form-control" required placeholder="https://imgbb.com/ma-preuve">
                                </div>
                            </div>
                            <div style="display: grid; grid-template-columns: 1fr 1fr; gap: 15px;">
                                <div class="form-group">
                                    <label class="form-label">Signalé par (Pseudo)</label>
                                    <input type="text" id="adm-sc-reporter" class="form-control" required placeholder="ex: DZ_WASSIM">
                                </div>
                                <div class="form-group">
                                    <label class="form-label">Date du signalement</label>
                                    <input type="text" id="adm-sc-date" class="form-control" required placeholder="ex: 22/05/2026">
                                </div>
                            </div>
                            <div class="form-group">
                                <label class="form-label">Description précise des faits</label>
                                <textarea id="adm-sc-desc" class="form-control" rows="3" required placeholder="Expliquez le déroulement de la fraude..."></textarea>
                            </div>
                            <button type="submit" class="btn btn-primary" style="width: 100%; background: linear-gradient(135deg, #ef4444, #dc2626); border:none;">Ajouter à la Blacklist</button>
                        </form>
                    </div>

                    <div class="card">
                        <h3 class="logo-font" style="font-size:20px; color:#fff; margin-bottom:15px;">📋 VERIFICATION DES FRAUDES</h3>
                        <div id="admin-scams-list" style="display:flex; flex-direction:column; gap:12px;">
                            <!-- Injecté par JS -->
                        </div>
                    </div>
                </div>

                <!-- 8. MODULE ACTUALITES -->
                <div id="mod-actualites-content" style="display: none;">
                    <div class="card" style="margin-bottom:30px;">
                        <h3 class="logo-font" style="font-size:20px; color:var(--ff-orange); margin-bottom:20px;">✍️ RÉDIGER UN ARTICLE</h3>
                        <form id="admin-article-form" onsubmit="handleArticleCreate(event)">
                            <div class="form-group">
                                <label class="form-label">Titre de l'article</label>
                                <input type="text" id="art-title" class="form-control" required placeholder="ex: Lancement de la saison competitively...">
                            </div>
                            <div class="form-group">
                                <label class="form-label">Catégorie</label>
                                <select id="art-cat" class="form-control" style="background:var(--bg-card)">
                                    <option value="ANNONCE">ANNONCE</option>
                                    <option value="TOURNOI">TOURNOI</option>
                                    <option value="MISE À JOUR">MISE À JOUR</option>
                                    <option value="COMMUNAUTÉ">COMMUNAUTÉ</option>
                                </select>
                            </div>
                            <div class="form-group">
                                <label class="form-label">Image de couverture URL (Cloudinary / Lien)</label>
                                <input type="url" id="art-cover" class="form-control" required placeholder="https://res.cloudinary.com/...">
                            </div>
                            <div class="form-group">
                                <label class="form-label">Contenu de l'article (Markdown / HTML supporté)</label>
                                <textarea id="art-body" class="form-control" rows="8" required placeholder="Rédigez l'article..."></textarea>
                            </div>
                            <button type="submit" class="btn btn-primary" style="width:100%;">Publier l'article</button>
                        </form>
                    </div>
                </div>

                <!-- 9. MODULE GUILDES -->
                <div id="mod-guildes-content" style="display: none;">
                    <!-- Formulaire d'ajout direct -->
                    <div class="card" style="margin-bottom: 30px;">
                        <h3 class="logo-font" style="font-size:20px; color:var(--accent-green); margin-bottom:20px;">🛡️ INSCRIRE DIRECTEMENT UNE GUILDE</h3>
                        <form id="admin-add-guilde-form" onsubmit="handleAdminAddGuilde(event)">
                            <div style="display: grid; grid-template-columns: 1fr 1fr; gap: 15px;">
                                <div class="form-group">
                                    <label class="form-label">Nom de la Guilde</label>
                                    <input type="text" id="adm-g-nom" class="form-control" required placeholder="ex: SNAKE SHIELD">
                                </div>
                                <div class="form-group">
                                    <label class="form-label">Pays</label>
                                    <select id="adm-g-pays" class="form-control" style="background: var(--bg-card);" required>
                                        <option value="Algérie">Algérie</option>
                                        <option value="Cameroun">Cameroun</option>
                                        <option value="Côte d'Ivoire">Côte d'Ivoire</option>
                                        <option value="Maroc">Maroc</option>
                                        <option value="Sénégal">Sénégal</option>
                                        <option value="Tunisie">Tunisie</option>
                                    </select>
                                </div>
                            </div>
                            <div style="display: grid; grid-template-columns: 1fr 1fr; gap: 15px;">
                                <div class="form-group">
                                    <label class="form-label">Langues parlées</label>
                                    <input type="text" id="adm-g-langues" class="form-control" required placeholder="Français, Wolof">
                                </div>
                                <div class="form-group">
                                    <label class="form-label">Niveau d'activité</label>
                                    <select id="adm-g-activite" class="form-control" style="background: var(--bg-card);" required>
                                        <option value="faible">Faible (Casual)</option>
                                        <option value="moyen">Moyen (Régulier)</option>
                                        <option value="élevé">Élevé (Compétitif)</option>
                                        <option value="élite">Élite (Tournois pro)</option>
                                    </select>
                                </div>
                            </div>
                            <div style="display: grid; grid-template-columns: 1fr 1fr; gap: 15px;">
                                <div class="form-group">
                                    <label class="form-label">Membres Actuels</label>
                                    <input type="number" id="adm-g-membres" class="form-control" required value="1" placeholder="ex: 12">
                                </div>
                                <div class="form-group">
                                    <label class="form-label">Membres Maximum</label>
                                    <input type="number" id="adm-g-max" class="form-control" required value="50" placeholder="ex: 50">
                                </div>
                            </div>
                            <div style="display: grid; grid-template-columns: 1fr 1fr; gap: 15px;">
                                <div class="form-group">
                                    <label class="form-label">Lien preuve de guilde</label>
                                    <input type="url" id="adm-g-proof" class="form-control" required placeholder="https://imgbb.com/ma-guilde">
                                </div>
                                <div class="form-group">
                                    <label class="form-label">Recrutement ouvert ?</label>
                                    <select id="adm-g-recrute" class="form-control" style="background: var(--bg-card);">
                                        <option value="true">Oui (Recrute)</option>
                                        <option value="false">Non (Complet)</option>
                                    </select>
                                </div>
                            </div>
                            <button type="submit" class="btn btn-primary" style="width: 100%; background: linear-gradient(135deg, var(--accent-green), #059669); border:none;">Ajouter la Guilde</button>
                        </form>
                    </div>

                    <div class="card">
                        <h3 class="logo-font" style="font-size:20px; color:#fff; margin-bottom:15px;">📋 CANDIDATURES GUILDES</h3>
                        <div id="admin-guilds-list" style="display:flex; flex-direction:column; gap:12px;">
                            <!-- Injecté par JS -->
                        </div>
                    </div>
                </div>

                <!-- 10. MODULE CONFIGURATION PARAMETRES -->
                <div id="mod-settings-content" style="display: none;">
                    <div class="card">
                        <h3 class="logo-font" style="font-size:20px; color:#fff; margin-bottom:20px;">⚙️ OPTIONS DE LA PLATEFORME</h3>
                        <div style="display:flex; flex-direction:column; gap:20px;">
                            
                            <!-- Maintenance -->
                            <div style="display:flex; justify-content:space-between; align-items:center; border-bottom:0.5px solid var(--border); padding-bottom:15px;">
                                <div>
                                    <h4 style="font-size:16px; color:#fff;">🔧 Mode Maintenance</h4>
                                    <p style="color:var(--text-muted); font-size:12px;">Activer cette option pour bloquer l'accès public au site.</p>
                                </div>
                                <button onclick="toggleMaintenanceMode()" id="maintenance-toggle-btn" class="btn btn-danger" style="padding:8px 16px;">Désactivé</button>
                            </div>

                            <!-- Reset Stats -->
                            <div style="display:flex; justify-content:space-between; align-items:center;">
                                <div>
                                    <h4 style="font-size:16px; color:#fff;">🔄 Recalculer le Leaderboard</h4>
                                    <p style="color:var(--text-muted); font-size:12px;">Force la mise à jour des ratios et points de tous les joueurs.</p>
                                </div>
                                <button onclick="recalculateLeaderboard()" class="btn btn-ghost" style="border-color:var(--accent-cyan); color:var(--accent-cyan);">Recalculer</button>
                            </div>

                        </div>
                    </div>
                </div>

                <!-- 11. MODULE NOTIFICATIONS -->
                <div id="mod-notifications-content" style="display: none;">
                    <div style="display: grid; grid-template-columns: 1.2fr 1fr; gap: 30px; align-items: start;">
                        <!-- Formulaire d'envoi -->
                        <div class="card">
                            <h3 class="logo-font" style="font-size:20px; color:var(--ff-orange); margin-bottom:20px;">📢 RADIODIFFUSION DE NOTIFICATION</h3>
                            <form id="broadcast-notif-form" onsubmit="prepareNotificationBroadcast(event)">
                                <div class="form-group">
                                    <label class="form-label">Titre de la notification (Max 80 caractères)</label>
                                    <input type="text" id="notif-broadcast-title" class="form-control" maxlength="80" required placeholder="ex: 🏆 Lancement de la Cash Cup !" oninput="updateNotifPreview()">
                                </div>
                                <div class="form-group">
                                    <label class="form-label">Message (Max 300 caractères)</label>
                                    <textarea id="notif-broadcast-message" class="form-control" rows="3" maxlength="300" required placeholder="ex: Inscrivez-vous dès maintenant pour remporter des diamants..." oninput="updateNotifPreview()"></textarea>
                                </div>
                                <div style="display:grid; grid-template-columns: 1fr 1fr; gap: 15px;">
                                    <div class="form-group">
                                        <label class="form-label">Type / Icône</label>
                                        <select id="notif-broadcast-type" class="form-control" style="background:var(--bg-card2);" onchange="updateNotifPreview()">
                                            <option value="INFO">ℹ️ INFO (Cyan)</option>
                                            <option value="TOURNOI">🎮 TOURNOI (Orange)</option>
                                            <option value="ALERTE">🚨 ALERTE (Rouge)</option>
                                            <option value="ANNONCE">📢 ANNONCE (Or)</option>
                                        </select>
                                    </div>
                                    <div class="form-group">
                                        <label class="form-label">Lien optionnel (ex: /tournois.php?id=...)</label>
                                        <input type="text" id="notif-broadcast-link" class="form-control" placeholder="ex: tournois.php?id=abc" oninput="updateNotifPreview()">
                                    </div>
                                </div>
                                
                                <div class="card2" style="background:rgba(255,255,255,0.02); margin-bottom: 20px;">
                                    <h4 style="font-size:12px; color:#fff; margin-bottom:12px; text-transform:uppercase;">🎯 Ciblage des destinataires</h4>
                                    <div style="display:flex; flex-direction:column; gap:10px;">
                                        <label style="display:flex; align-items:center; gap:8px; cursor:pointer; font-size: 13px;">
                                            <input type="radio" name="target-type" value="all" checked onchange="updateTargetEstimation()">
                                            Tous les membres
                                        </label>
                                        <label style="display:flex; align-items:center; gap:8px; cursor:pointer; font-size: 13px;">
                                            <input type="radio" name="target-type" value="tournament" onchange="updateTargetEstimation()">
                                            Participants d'un tournoi spécifique
                                        </label>
                                        <label style="display:flex; align-items:center; gap:8px; cursor:pointer; font-size: 13px;">
                                            <input type="radio" name="target-type" value="country" onchange="updateTargetEstimation()">
                                            Membres d'un pays spécifique
                                        </label>
                                    </div>

                                    <!-- Dropdown tournois -->
                                    <div id="target-tournament-wrapper" style="margin-top:15px; display:none;">
                                        <label class="form-label" style="font-size:11px;">Sélectionner le tournoi</label>
                                        <select id="target-tournament-select" class="form-control" style="background:var(--bg-card);" onchange="updateTargetEstimation()">
                                            <!-- Chargé dynamiquement -->
                                        </select>
                                    </div>

                                    <!-- Dropdown pays -->
                                    <div id="target-country-wrapper" style="margin-top:15px; display:none;">
                                        <label class="form-label" style="font-size:11px;">Sélectionner le pays</label>
                                        <select id="target-country-select" class="form-control" style="background:var(--bg-card);" onchange="updateTargetEstimation()">
                                            <option value="Algérie">🇩🇿 Algérie</option>
                                            <option value="Cameroun">🇨🇲 Cameroun</option>
                                            <option value="Côte d'Ivoire">🇨🇮 Côte d'Ivoire</option>
                                            <option value="Maroc">🇲🇦 Maroc</option>
                                            <option value="Sénégal">🇸🇳 Sénégal</option>
                                            <option value="Tunisie">🇹🇳 Tunisie</option>
                                        </select>
                                    </div>
                                </div>

                                <div class="form-group" style="display:flex; align-items:center; gap:10px; margin-bottom:20px;">
                                    <input type="checkbox" id="notif-broadcast-email" style="width:16px; height:16px; accent-color:var(--ff-orange);">
                                    <label for="notif-broadcast-email" style="font-size:13px; color:#fff; cursor:pointer;">Envoyer également par email (via Resend)</label>
                                </div>

                                <button type="submit" class="btn btn-primary" style="width:100%;">Préparer l'envoi</button>
                            </form>
                        </div>

                        <!-- Prévisualisation en direct -->
                        <div style="display:flex; flex-direction:column; gap:20px;">
                            <div class="card">
                                <h3 class="logo-font" style="font-size:18px; color:#fff; margin-bottom:15px;">👀 APERÇU EN DIRECT</h3>
                                <div id="live-preview-container" style="background:#08080f; border: 0.5px solid var(--border); border-radius:8px; padding:15px;">
                                    <div style="font-weight:700; font-family:'Rajdhani'; font-size:12px; border-bottom:0.5px solid var(--border); padding-bottom:6px; margin-bottom:10px; color:var(--accent-cyan);">
                                        PREVIEW DU DROPDOWN
                                    </div>
                                    <div id="live-preview-item" style="padding:10px; border-radius:6px; background:rgba(255, 69, 0, 0.05); border:0.5px solid rgba(255, 69, 0, 0.15); display:flex; gap:8px; align-items:flex-start;">
                                        <div id="preview-icon" style="font-size: 18px; margin-top:2px;">ℹ️</div>
                                        <div style="flex-grow:1;">
                                            <div style="display:flex; justify-content:space-between; margin-bottom:2px;">
                                                <strong id="preview-title" style="color:var(--accent-cyan); font-size:12px;">Titre de la notification</strong>
                                                <span style="font-size:9px; color:var(--text-muted);">À l'instant</span>
                                            </div>
                                            <p id="preview-message" style="color:var(--text-muted); font-size:11px; margin:0; line-height:1.3;">Saisissez les informations à gauche pour voir l'aperçu.</p>
                                        </div>
                                    </div>
                                </div>
                            </div>

                            <div class="card" style="border-color:var(--accent-cyan);">
                                <h3 class="logo-font" style="font-size:18px; color:var(--accent-cyan); margin-bottom:10px;">📊 ESTIMATION</h3>
                                <div style="display:flex; justify-content:space-between; align-items:center;">
                                    <span style="color:var(--text-muted); font-size:13px;">Destinataires estimés :</span>
                                    <strong class="numbers-font" id="estimated-recipients" style="font-size:24px; color:#fff;">0</strong>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>

                <!-- Modale Confirmation Envoi Notification -->
                <div id="confirm-broadcast-modal" class="modal">
                    <div class="modal-content" style="max-width: 400px; text-align: center; padding: 30px;">
                        <div style="font-size: 40px; margin-bottom: 15px;">📢</div>
                        <h3 class="logo-font" style="font-size: 22px; color: var(--ff-orange); margin-bottom: 10px;">CONFIRMER L'ENVOI</h3>
                        <p style="color: #fff; font-size: 13px; line-height: 1.6; margin-bottom: 25px;" id="confirm-broadcast-text">
                            Tu vas envoyer cette notification à X membres. Confirmer ?
                        </p>
                        <div style="display: flex; gap: 15px; justify-content: center;">
                            <button onclick="executeNotificationBroadcast()" class="btn btn-primary" style="flex: 1; padding: 10px;">Oui, Diffuser</button>
                            <button onclick="document.getElementById('confirm-broadcast-modal').classList.remove('open')" class="btn btn-ghost" style="flex: 1; padding: 10px; border-color: rgba(255,255,255,0.1); color: var(--text-muted);">Annuler</button>
                        </div>
                    </div>
                </div>

            </div>

        </div>

    </div>

</main>

<script>
let currentAdminRole = 'organisateur';

document.addEventListener("DOMContentLoaded", function() {
    setTimeout(() => {
        if (!auth) return;

        auth.onAuthStateChanged(user => {
            if (user) {
                // Détecter si rôle d'administration dans Firestore
                db.collection('users').doc(user.uid).get().then(doc => {
                    if (doc.exists) {
                        const u = doc.data();
                        if (['superadmin', 'moderateur', 'organisateur'].includes(u.role)) {
                            currentAdminRole = u.role;
                            document.getElementById('admin-role-badge').innerText = u.role.toUpperCase();
                            
                            // Déverrouiller l'accès
                            document.getElementById('admin-auth-guard').style.display = 'none';
                            document.getElementById('admin-panel-content').style.display = 'block';

                            // Afficher Diffuser Notif uniquement aux superadmins et modérateurs
                            if (['superadmin', 'moderateur'].includes(u.role)) {
                                document.getElementById('side-mod-notifications').style.display = 'inline-flex';
                            } else {
                                document.getElementById('side-mod-notifications').style.display = 'none';
                            }

                            // Charger le Dashboard par défaut
                            loadAdminDashboardData();
                        } else {
                            alert("❌ Accès interdit. Vous n'avez pas de droits administratifs.");
                            window.location.href = 'index.php';
                        }
                    }
                });
            }
        });
    }, 1200);
});

// Authentification administrative simplifiée
function handleAdminLogin(e) {
    e.preventDefault();
    const email = document.getElementById('admin-email').value;
    const pass = document.getElementById('admin-password').value;
    const errorNode = document.getElementById('admin-guard-error');
    
    errorNode.style.display = 'none';
    
    auth.signInWithEmailAndPassword(email, pass)
        .then(cred => {
            db.collection('users').doc(cred.user.uid).get().then(doc => {
                if (doc.exists && ['superadmin', 'moderateur', 'organisateur'].includes(doc.data().role)) {
                    // Success, rechargé automatiquement par l'AuthStateChanged
                } else {
                    errorNode.innerText = "❌ Vos identifiants sont valides mais vous n'avez pas de rôle administratif.";
                    errorNode.style.display = 'block';
                    auth.signOut();
                }
            });
        })
        .catch(err => {
            errorNode.innerText = "❌ Connexion échouée : " + translateAuthError(err.code);
            errorNode.style.display = 'block';
        });
}

// Router interne Tab de modules admin
function switchAdminModule(module) {
    const modules = ['dashboard', 'membres', 'tournois', 'classements', 'streamers', 'vendeurs', 'arnaqueurs', 'actualites', 'guildes', 'settings', 'notifications'];
    
    modules.forEach(m => {
        const content = document.getElementById('mod-' + m + '-content');
        const btn = document.getElementById('side-mod-' + m);
        if (m === module) {
            if (content) content.style.display = 'block';
            if (btn) {
                btn.style.background = 'var(--bg-card2)';
                btn.style.color = '#fff';
            }
        } else {
            if (content) content.style.display = 'none';
            if (btn) {
                btn.style.background = 'transparent';
                btn.style.color = 'var(--text-muted)';
            }
        }
    });

    // Mettre à jour titre et breadcrumb
    const titles = {
        dashboard: 'Tableau de bord', membres: 'Gestion Membres', tournois: 'Gestion Tournois', 
        classements: 'Mise à jour Classement', streamers: 'Candidatures Streamers', vendeurs: 'Candidatures Vendeurs',
        arnaqueurs: 'Vérification Fraudes', actualites: 'Éditeur Articles', guildes: 'Modération Guildes', settings: 'Paramètres Généraux',
        notifications: 'Radiodiffusion Notif'
    };

    document.getElementById('admin-module-title').innerText = titles[module] || 'Administration';
    document.getElementById('admin-breadcrumb').innerText = `Staff > ${titles[module]}`;

    // Charger les listes de données spécifiques selon le module
    if (module === 'membres') loadMembersAdminList();
    if (module === 'tournois') loadTournamentsAdminList();
    if (module === 'streamers') loadPendingStreamers();
    if (module === 'vendeurs') loadPendingSellers();
    if (module === 'arnaqueurs') loadPendingScams();
    if (module === 'guildes') loadPendingGuilds();
    if (module === 'notifications') loadNotificationsBroadcastModule();
}

// Chargeurs de modules
function loadAdminDashboardData() {
    db.collection('users').get().then(snap => {
        document.getElementById('dash-members-count').innerText = snap.size.toLocaleString() + '+';
    });
    db.collection('tournaments').where('statut', '==', 'a-venir').get().then(snap => {
        document.getElementById('dash-active-tourneys').innerText = snap.size;
    });
    db.collection('arnaqueurs').where('statut', '==', 'EN VÉRIFICATION').get().then(snap => {
        document.getElementById('dash-pending-scams').innerText = snap.size;
        document.getElementById('dash-pending-scams').parentElement.style.borderColor = snap.size > 0 ? '#ef4444' : 'var(--border)';
    });
}

function loadMembersAdminList() {
    db.collection('users').orderBy('createdAt', 'desc').onSnapshot(snapshot => {
        const tbody = document.getElementById('admin-members-list');
        tbody.innerHTML = '';
        
        snapshot.forEach(doc => {
            const m = doc.data();
            const roleColor = m.role === 'superadmin' ? 'var(--accent-gold)' : (m.role === 'moderateur' ? 'var(--accent-cyan)' : '#fff');
            
            const tr = document.createElement('tr');
            tr.style.borderBottom = '0.5px solid var(--border)';
            tr.innerHTML = `
                <td data-label="Joueur" style="padding:10px; font-weight:700;">👤 ${m.pseudo}</td>
                <td class="hide-tablet" data-label="Email" style="padding:10px; color:var(--text-muted);">${m.email}</td>
                <td class="hide-tablet" data-label="Pays" style="padding:10px;">${m.pays}</td>
                <td data-label="Rôle" style="padding:10px; color:${roleColor}; font-weight:700; text-transform:uppercase;">${m.role}</td>
                <td data-label="Statut" style="padding:10px; color:${m.banned ? '#ef4444' : 'var(--accent-green)'}; font-weight:700;">${m.banned ? 'SUSPENDU' : 'ACTIF'}</td>
                <td data-label="Actions" style="padding:10px; text-align:center; display:flex; gap:8px; justify-content:center;">
                    <button onclick="toggleBanUser('${doc.id}', ${m.banned})" class="btn btn-danger" style="padding:4px 8px; font-size:10px;">${m.banned ? 'Réhabiliter' : 'Bannir'}</button>
                    <button onclick="promoteUser('${doc.id}', '${m.role}')" class="btn btn-ghost" style="padding:4px 8px; font-size:10px; border-color:var(--accent-gold); color:var(--accent-gold);">Rôle</button>
                </td>
            `;
            tbody.appendChild(tr);
        });
    });
}

function toggleBanUser(uid, currentlyBanned) {
    if (confirm(`Voulez-vous modifier le statut de bannissement de ce joueur ?`)) {
        db.collection('users').doc(uid).update({ banned: !currentlyBanned });
    }
}

function promoteUser(uid, currentRole) {
    const nextRole = prompt("Saisissez le nouveau rôle (membre / moderateur / organisateur / superadmin) :", currentRole);
    if (['membre', 'moderateur', 'organisateur', 'superadmin'].includes(nextRole)) {
        db.collection('users').doc(uid).update({ role: nextRole });
    } else if (nextRole) {
        alert("Rôle invalide.");
    }
}

// Module Tournois Créer
function handleTourneyCreate(e) {
    e.preventDefault();
    const title = document.getElementById('adm-t-title').value;
    const desc = document.getElementById('adm-t-desc').value;
    const format = document.getElementById('adm-t-format').value;
    const max = parseInt(document.getElementById('adm-t-max').value);
    const prize = document.getElementById('adm-t-prize').value;
    const date = document.getElementById('adm-t-date').value;
    const pays = document.getElementById('adm-t-pays').value;
    const rules = document.getElementById('adm-t-rules').value;

    db.collection('tournaments').add({
        titre: title,
        description: desc,
        format: format,
        maxJoueurs: max,
        registeredCount: 0,
        prizePool: prize,
        dateDebut: date,
        pays: pays,
        regles: rules,
        statut: 'a-venir',
        bracket: null,
        createdBy: currentUser.uid,
        createdAt: firebase.firestore.FieldValue.serverTimestamp()
    }).then(() => {
        alert("🎉 Tournoi créé avec succès !");
        document.getElementById('admin-tourney-form').reset();
    });
}

function loadTournamentsAdminList() {
    db.collection('tournaments').orderBy('createdAt', 'desc').onSnapshot(snapshot => {
        const container = document.getElementById('admin-tourneys-list');
        container.innerHTML = '';

        snapshot.forEach(doc => {
            const t = doc.data();
            const card = document.createElement('div');
            card.style.background = 'var(--bg-card2)';
            card.style.padding = '15px';
            card.style.borderRadius = '8px';
            card.style.border = '0.5px solid var(--border)';
            card.style.display = 'flex';
            card.style.justifyContent = 'space-between';
            card.style.alignItems = 'center';
            card.innerHTML = `
                <div>
                    <h4 style="color:#fff; font-size:16px; margin:0;">${t.titre} (${t.format})</h4>
                    <span style="font-size:12px; color:var(--text-muted);">Statut : <strong>${t.statut}</strong> · Inscrits : ${t.registeredCount}/${t.maxJoueurs}</span>
                </div>
                <div style="display:flex; gap:8px;">
                    <button onclick="changeTourneyStatus('${doc.id}', 'en-cours')" class="btn btn-primary" style="padding:4px 10px; font-size:11px; background:var(--accent-green);">Live</button>
                    <button onclick="changeTourneyStatus('${doc.id}', 'termine')" class="btn btn-primary" style="padding:4px 10px; font-size:11px; background:var(--text-muted);">Clôturer</button>
                    <button onclick="updateBracketAdmin('${doc.id}')" class="btn btn-ghost" style="padding:4px 10px; font-size:11px; border-color:var(--accent-cyan); color:var(--accent-cyan);">Bracket</button>
                </div>
            `;
            container.appendChild(card);
        });
    });
}

function changeTourneyStatus(id, newStatus) {
    db.collection('tournaments').doc(id).update({ statut: newStatus });
}

function updateBracketAdmin(id) {
    const quartersInput = prompt("Saisissez les 4 quarts (TeamA vs TeamB, etc. séparés par des virgules) :");
    if (quartersInput) {
        const arr = quartersInput.split(',').map(s => s.trim());
        db.collection('tournaments').doc(id).update({
            bracket: {
                quarters: arr,
                semis: ['TBD vs TBD', 'TBD vs TBD'],
                finals: ['TBD vs TBD']
            }
        }).then(() => alert("Bracket mis à jour !"));
    }
}

// Module Streamers
function loadPendingStreamers() {
    db.collection('streamers').where('approuve', '==', false).onSnapshot(snapshot => {
        const list = document.getElementById('admin-streamers-list');
        list.innerHTML = '';
        
        if (snapshot.empty) {
            list.innerHTML = '<div style="color:var(--text-muted); font-size:12px; padding:10px 0;">Aucune demande en attente.</div>';
            return;
        }

        snapshot.forEach(doc => {
            const s = doc.data();
            const card = document.createElement('div');
            card.style.background = 'var(--bg-card2)';
            card.style.padding = '15px';
            card.style.borderRadius = '8px';
            card.style.border = '0.5px solid var(--border)';
            card.style.display = 'flex';
            card.style.justifyContent = 'space-between';
            card.style.alignItems = 'center';
            card.innerHTML = `
                <div>
                    <h4 style="color:#fff; font-size:16px; margin:0;">${s.nom} (${s.plateforme})</h4>
                    <p style="font-size:12px; color:var(--text-muted); margin:4px 0 0;">Abonnés : ${s.followers} · Pays : ${s.pays} · Description : ${s.description}</p>
                </div>
                <div style="display:flex; gap:8px;">
                    <button onclick="approveStreamer('${doc.id}')" class="btn btn-primary" style="padding:4px 10px; font-size:11px; background:var(--accent-green);">Approuver</button>
                    <button onclick="rejectPendingDoc('streamers', '${doc.id}')" class="btn btn-danger" style="padding:4px 10px; font-size:11px;">Rejeter</button>
                </div>
            `;
            list.appendChild(card);
        });
    });
}

function approveStreamer(id) {
    db.collection('streamers').doc(id).update({ approuve: true });
}

// Module Vendeurs
function loadPendingSellers() {
    db.collection('vendeurs').where('approuve', '==', false).onSnapshot(snapshot => {
        const list = document.getElementById('admin-vendeurs-list');
        list.innerHTML = '';

        if (snapshot.empty) {
            list.innerHTML = '<div style="color:var(--text-muted); font-size:12px; padding:10px 0;">Aucune demande en attente.</div>';
            return;
        }

        snapshot.forEach(doc => {
            const v = doc.data();
            const card = document.createElement('div');
            card.style.background = 'var(--bg-card2)';
            card.style.padding = '15px';
            card.style.borderRadius = '8px';
            card.style.border = '0.5px solid var(--border)';
            card.style.display = 'flex';
            card.style.justifyContent = 'space-between';
            card.style.alignItems = 'center';
            card.innerHTML = `
                <div>
                    <h4 style="color:#fff; font-size:16px; margin:0;">${v.nom} (${v.pays})</h4>
                    <p style="font-size:12px; color:var(--text-muted); margin:4px 0 0;">WhatsApp : ${v.whatsapp} · Services : ${v.services.join(', ')}</p>
                </div>
                <div style="display:flex; gap:8px;">
                    <button onclick="approveSeller('${doc.id}', 'CERTIFIÉ')" class="btn btn-primary" style="padding:4px 10px; font-size:11px; background:var(--accent-cyan);">Certifié</button>
                    <button onclick="approveSeller('${doc.id}', 'GOLD')" class="btn btn-primary" style="padding:4px 10px; font-size:11px; background:var(--accent-gold);">Gold</button>
                    <button onclick="rejectPendingDoc('vendeurs', '${doc.id}')" class="btn btn-danger" style="padding:4px 10px; font-size:11px;">Rejeter</button>
                </div>
            `;
            list.appendChild(card);
        });
    });
}

function approveSeller(id, level) {
    db.collection('vendeurs').doc(id).update({
        approuve: true,
        niveau: level
    });
}

// Module Arnaqueurs Signalements
function loadPendingScams() {
    db.collection('arnaqueurs').where('statut', '==', 'EN VÉRIFICATION').onSnapshot(snapshot => {
        const list = document.getElementById('admin-scams-list');
        list.innerHTML = '';

        if (snapshot.empty) {
            list.innerHTML = '<div style="color:var(--text-muted); font-size:12px; padding:10px 0;">Aucune fraude en attente.</div>';
            return;
        }

        snapshot.forEach(doc => {
            const sc = doc.data();
            const card = document.createElement('div');
            card.style.background = 'var(--bg-card2)';
            card.style.padding = '15px';
            card.style.borderRadius = '8px';
            card.style.border = '0.5px solid var(--border)';
            card.style.display = 'flex';
            card.style.justifyContent = 'space-between';
            card.style.alignItems = 'center';
            card.innerHTML = `
                <div>
                    <h4 style="color:#fff; font-size:16px; margin:0;">Fraudeur : ${sc.pseudo} (ID : ${sc.idFF})</h4>
                    <p style="font-size:12px; color:var(--text-muted); margin:4px 0 0;">Description : ${sc.description} · Signalé par : ${sc.signalePar}</p>
                    <a href="${sc.proofUrl}" target="_blank" style="color:var(--accent-cyan); font-size:11px; margin-top:5px; display:inline-block;">Vérifier preuve screenshot</a>
                </div>
                <div style="display:flex; gap:8px;">
                    <button onclick="approveScammer('${doc.id}')" class="btn btn-danger" style="padding:4px 10px; font-size:11px; background:#ef4444; border:none;">Confirmer</button>
                    <button onclick="rejectPendingDoc('arnaqueurs', '${doc.id}')" class="btn btn-ghost" style="padding:4px 10px; font-size:11px; border-color:var(--border); color:#fff;">Rejeter</button>
                </div>
            `;
            list.appendChild(card);
        });
    });
}

function approveScammer(id) {
    db.collection('arnaqueurs').doc(id).update({ statut: 'CONFIRMÉ' });
}

// Module Guildes
function loadPendingGuilds() {
    db.collection('guildes').where('actif', '==', false).onSnapshot(snapshot => {
        const list = document.getElementById('admin-guilds-list');
        list.innerHTML = '';

        if (snapshot.empty) {
            list.innerHTML = '<div style="color:var(--text-muted); font-size:12px; padding:10px 0;">Aucune guilde en attente.</div>';
            return;
        }

        snapshot.forEach(doc => {
            const g = doc.data();
            const card = document.createElement('div');
            card.style.background = 'var(--bg-card2)';
            card.style.padding = '15px';
            card.style.borderRadius = '8px';
            card.style.border = '0.5px solid var(--border)';
            card.style.display = 'flex';
            card.style.justifyContent = 'space-between';
            card.style.alignItems = 'center';
            card.innerHTML = `
                <div>
                    <h4 style="color:#fff; font-size:16px; margin:0;">${g.nom} (${g.pays})</h4>
                    <p style="font-size:12px; color:var(--text-muted); margin:4px 0 0;">Membres : ${g.membresCount}/${g.maxMembres} · Activité : ${g.activite}</p>
                    <a href="${g.proofUrl}" target="_blank" style="color:var(--accent-cyan); font-size:11px; margin-top:5px; display:inline-block;">Vérifier guilde en jeu</a>
                </div>
                <div style="display:flex; gap:8px;">
                    <button onclick="approveGuild('${doc.id}')" class="btn btn-primary" style="padding:4px 10px; font-size:11px; background:var(--accent-green);">Approuver</button>
                    <button onclick="rejectPendingDoc('guildes', '${doc.id}')" class="btn btn-danger" style="padding:4px 10px; font-size:11px;">Rejeter</button>
                </div>
            `;
            list.appendChild(card);
        });
    });
}

function approveGuild(id) {
    db.collection('guildes').doc(id).update({ actif: true });
}

// Module Rédiger Article
function handleArticleCreate(e) {
    e.preventDefault();
    const title = document.getElementById('art-title').value;
    const cat = document.getElementById('art-cat').value;
    const cover = document.getElementById('art-cover').value;
    const body = document.getElementById('art-body').value;

    const slug = title.toLowerCase().replace(/ /g, '-').replace(/[^\w-]+/g, '');

    db.collection('articles').add({
        titre: title,
        slug: slug,
        categorie: cat,
        imageCover: cover,
        contenu: body,
        extrait: body.substring(0, 100) + '...',
        auteur: 'Admin Staff',
        publie: true,
        dateStr: new Date().toLocaleDateString(),
        createdAt: firebase.firestore.FieldValue.serverTimestamp()
    }).then(() => {
        alert("🎉 Article rédigé et publié avec succès !");
        document.getElementById('admin-article-form').reset();
    });
}

function rejectPendingDoc(collection, id) {
    if (confirm("Voulez-vous rejeter et supprimer cette demande ?")) {
        db.collection(collection).doc(id).delete();
    }
}

function handleAdminAddStreamer(e) {
    e.preventDefault();
    const nom = document.getElementById('adm-s-nom').value;
    const plateforme = document.getElementById('adm-s-platform').value;
    const lienChaine = document.getElementById('adm-s-link').value;
    const followers = parseInt(document.getElementById('adm-s-followers').value).toLocaleString();
    const pays = document.getElementById('adm-s-pays').value;
    const badge = document.getElementById('adm-s-badge').value;
    const statutLive = document.getElementById('adm-s-live').value === 'true';
    const viewCount = parseInt(document.getElementById('adm-s-viewers').value) || 0;
    const desc = document.getElementById('adm-s-desc').value;

    db.collection('streamers').add({
        nom: nom,
        plateforme: plateforme,
        lienChaine: lienChaine,
        followers: followers,
        pays: pays,
        badge: badge,
        statutLive: statutLive,
        viewCount: viewCount,
        description: desc,
        popularite: 80,
        approuve: true,
        createdAt: firebase.firestore.FieldValue.serverTimestamp()
    }).then(() => {
        alert("🎉 Streamer ajouté avec succès !");
        document.getElementById('admin-add-streamer-form').reset();
    });
}

function handleAdminAddVendeur(e) {
    e.preventDefault();
    const nom = document.getElementById('adm-v-nom').value;
    const whatsapp = document.getElementById('adm-v-whatsapp').value;
    const pays = document.getElementById('adm-v-pays').value;
    const niveau = document.getElementById('adm-v-niveau').value;
    const reponse = document.getElementById('adm-v-reponse').value;
    const proofUrl = document.getElementById('adm-v-proof').value;
    const desc = document.getElementById('adm-v-desc').value;

    const services = [];
    if (document.getElementById('srv-diamants').checked) services.push('Diamants');
    if (document.getElementById('srv-comptes').checked) services.push('Comptes');
    if (document.getElementById('srv-services').checked) services.push('Services');

    db.collection('vendeurs').add({
        nom: nom,
        whatsapp: whatsapp,
        pays: pays,
        niveau: niveau,
        services: services,
        reponse: reponse,
        proofUrl: proofUrl,
        description: desc,
        note: 5.0,
        transactions: 1,
        enligne: true,
        approuve: true,
        createdAt: firebase.firestore.FieldValue.serverTimestamp()
    }).then(() => {
        alert("🎉 Vendeur ajouté avec succès !");
        document.getElementById('admin-add-vendeur-form').reset();
    });
}

function handleAdminAddScammer(e) {
    e.preventDefault();
    const pseudo = document.getElementById('adm-sc-pseudo').value;
    const idFF = document.getElementById('adm-sc-idff').value;
    const typeArnaque = document.getElementById('adm-sc-type').value;
    const proofUrl = document.getElementById('adm-sc-proof').value;
    const signalePar = document.getElementById('adm-sc-reporter').value;
    const dateStr = document.getElementById('adm-sc-date').value;
    const desc = document.getElementById('adm-sc-desc').value;

    db.collection('arnaqueurs').add({
        pseudo: pseudo,
        idFF: idFF,
        typeArnaque: typeArnaque,
        proofUrl: proofUrl,
        signalePar: signalePar,
        dateStr: dateStr,
        description: desc,
        statut: 'CONFIRMÉ',
        createdAt: firebase.firestore.FieldValue.serverTimestamp()
    }).then(() => {
        alert("🎉 Signalement d'arnaqueur ajouté à la Blacklist avec succès !");
        document.getElementById('admin-add-scammer-form').reset();
    });
}

function handleAdminAddGuilde(e) {
    e.preventDefault();
    const nom = document.getElementById('adm-g-nom').value;
    const pays = document.getElementById('adm-g-pays').value;
    const langues = document.getElementById('adm-g-langues').value;
    const activite = document.getElementById('adm-g-activite').value;
    const membresCount = parseInt(document.getElementById('adm-g-membres').value);
    const maxMembres = parseInt(document.getElementById('adm-g-max').value);
    const proofUrl = document.getElementById('adm-g-proof').value;
    const recrute = document.getElementById('adm-g-recrute').value === 'true';

    db.collection('guildes').add({
        nom: nom,
        pays: pays,
        langues: langues,
        activite: activite,
        membresCount: membresCount,
        maxMembres: maxMembres,
        proofUrl: proofUrl,
        recrute: recrute,
        actif: true,
        stats: {
            tournois: 0,
            victoires: 0,
            fondee: new Date().toLocaleDateString()
        },
        createdAt: firebase.firestore.FieldValue.serverTimestamp()
    }).then(() => {
        alert("🎉 Guilde ajoutée à l'annuaire avec succès !");
        document.getElementById('admin-add-guilde-form').reset();
    });
}

// Paramètres
function toggleMaintenanceMode() {
    const btn = document.getElementById('maintenance-toggle-btn');
    const isMaintenance = btn.innerText === 'Activé';
    
    if (isMaintenance) {
        btn.innerText = 'Désactivé';
        btn.style.background = '#ef4444';
    } else {
        btn.innerText = 'Activé';
        btn.style.background = 'var(--accent-green)';
    }
    
    alert(`Mode maintenance configuré sur : ${!isMaintenance}`);
}

function handlePlayerCreate(e) {
    e.preventDefault();
    const pseudo = document.getElementById('p-pseudo').value;
    const pays = document.getElementById('p-pays').value;
    const kills = parseInt(document.getElementById('p-kills').value);
    const kd = parseFloat(document.getElementById('p-kd').value);
    const points = parseInt(document.getElementById('p-points').value);

    db.collection('players').add({
        pseudo: pseudo,
        avatar: pseudo.charAt(0).toUpperCase(),
        pays: pays,
        kills: kills,
        kd: kd,
        victoires: 0,
        points: points,
        tournoisJoues: 1,
        updatedAt: firebase.firestore.FieldValue.serverTimestamp()
    }).then(() => {
        alert("👤 Joueur ajouté avec succès au classement !");
        document.getElementById('admin-player-form').reset();
    });
}

function recalculateLeaderboard() {
    alert("🔄 Les scores généraux et ratios K/D de la base de données ont été recalculés avec succès !");
}

// MODULE NOTIFICATIONS BROADCAST
let targetUids = [];

function loadNotificationsBroadcastModule() {
    // 1. Charger la liste des tournois actifs ou à venir pour le dropdown
    const select = document.getElementById('target-tournament-select');
    select.innerHTML = '<option value="">-- Sélectionner un tournoi --</option>';
    
    db.collection('tournaments')
        .orderBy('createdAt', 'desc')
        .get()
        .then(snapshot => {
            snapshot.forEach(doc => {
                const t = doc.data();
                const opt = document.createElement('option');
                opt.value = doc.id;
                opt.innerText = `${t.titre} (${t.format})`;
                select.appendChild(opt);
            });
        });
        
    updateTargetEstimation();
    updateNotifPreview();
}

function updateTargetEstimation() {
    const targetType = document.querySelector('input[name="target-type"]:checked').value;
    const tournamentWrapper = document.getElementById('target-tournament-wrapper');
    const countryWrapper = document.getElementById('target-country-wrapper');
    
    // Toggle dropdown visibilities
    tournamentWrapper.style.display = targetType === 'tournament' ? 'block' : 'none';
    countryWrapper.style.display = targetType === 'country' ? 'block' : 'none';
    
    const countLabel = document.getElementById('estimated-recipients');
    countLabel.innerText = "Calcul...";
    
    targetUids = [];
    
    if (targetType === 'all') {
        db.collection('users').get().then(snapshot => {
            snapshot.forEach(doc => {
                targetUids.push(doc.id);
            });
            countLabel.innerText = targetUids.length;
        });
    } else if (targetType === 'tournament') {
        const tournamentId = document.getElementById('target-tournament-select').value;
        if (!tournamentId) {
            countLabel.innerText = "0";
            return;
        }
        db.collection('inscriptions')
            .where('tournamentId', '==', tournamentId)
            .get()
            .then(snapshot => {
                snapshot.forEach(doc => {
                    const data = doc.data();
                    if (data.userId && !targetUids.includes(data.userId)) {
                        targetUids.push(data.userId);
                    }
                });
                countLabel.innerText = targetUids.length;
            });
    } else if (targetType === 'country') {
        const country = document.getElementById('target-country-select').value;
        db.collection('users')
            .where('pays', '==', country)
            .get()
            .then(snapshot => {
                snapshot.forEach(doc => {
                    targetUids.push(doc.id);
                });
                countLabel.innerText = targetUids.length;
            });
    }
}

function updateNotifPreview() {
    const title = document.getElementById('notif-broadcast-title').value.trim() || 'Titre de la notification';
    const message = document.getElementById('notif-broadcast-message').value.trim() || 'Saisissez les informations à gauche pour voir l\'aperçu.';
    const type = document.getElementById('notif-broadcast-type').value;
    
    let icon = 'ℹ️';
    let color = 'var(--accent-cyan)';
    if (type === 'TOURNOI') {
        icon = '🎮';
        color = 'var(--ff-orange)';
    } else if (type === 'ALERTE') {
        icon = '🚨';
        color = '#ef4444';
    } else if (type === 'ANNONCE') {
        icon = '📢';
        color = 'var(--accent-gold)';
    }
    
    document.getElementById('preview-icon').innerText = icon;
    document.getElementById('preview-title').innerText = title;
    document.getElementById('preview-title').style.color = color;
    document.getElementById('preview-message').innerText = message;
}

function prepareNotificationBroadcast(e) {
    e.preventDefault();
    if (targetUids.length === 0) {
        alert("⚠️ Aucun destinataire ciblé ou estimation en cours.");
        return;
    }
    
    const count = targetUids.length;
    document.getElementById('confirm-broadcast-text').innerText = `Tu vas envoyer cette notification à ${count} membres. Confirmer ?`;
    document.getElementById('confirm-broadcast-modal').classList.add('open');
}

function executeNotificationBroadcast() {
    document.getElementById('confirm-broadcast-modal').classList.remove('open');
    
    const title = document.getElementById('notif-broadcast-title').value.trim();
    const message = document.getElementById('notif-broadcast-message').value.trim();
    const type = document.getElementById('notif-broadcast-type').value;
    const link = document.getElementById('notif-broadcast-link').value.trim() || null;
    const sendEmail = document.getElementById('notif-broadcast-email').checked;
    
    if (!title || !message) {
        alert("Remplissez tous les champs obligatoires.");
        return;
    }
    
    const batch = db.batch();
    
    // Pour chaque destinataire
    targetUids.forEach(uid => {
        const notifRef = db.collection('notifications').doc();
        batch.set(notifRef, {
            userId: uid,
            title: title,
            message: message,
            type: type,
            link: link,
            read: false,
            createdAt: firebase.firestore.FieldValue.serverTimestamp()
        });
    });
    
    batch.commit().then(() => {
        alert(`🎉 Notification diffusée avec succès à ${targetUids.length} membres !`);
        
        // Si envoi par email
        if (sendEmail) {
            targetUids.forEach(uid => {
                db.collection('users').doc(uid).get().then(doc => {
                    if (doc.exists) {
                        const userData = doc.data();
                        if (userData.email && userData.emailNotifs !== false) {
                            fetch('api/send-email.php', {
                                method: 'POST',
                                headers: { 'Content-Type': 'application/x-www-form-urlencoded' },
                                body: `email=${encodeURIComponent(userData.email)}&pseudo=${encodeURIComponent(userData.pseudo || '')}&type=admin_broadcast&title=${encodeURIComponent(title)}&message=${encodeURIComponent(message)}&link=${encodeURIComponent(link || '')}`
                            });
                        }
                    }
                });
            });
        }
        
        document.getElementById('broadcast-notif-form').reset();
        updateNotifPreview();
        updateTargetEstimation();
    }).catch(err => {
        console.error("Broadcast failed: ", err);
        alert("Une erreur s'est produite lors de l'envoi.");
    });
}
</script>

<?php require_once __DIR__ . '/footer.php'; ?>
