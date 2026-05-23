<?php
$page_title = "Accueil - Communauté Officielle Free Fire MEA";
require_once __DIR__ . '/header.php';
?>

<!-- Section Hero -->
<section id="hero" style="position: relative; min-height: 100vh; display: flex; flex-direction: column; align-items: center; justify-content: center; padding: 120px 20px 80px; overflow: hidden; background: radial-gradient(circle at 10% 20%, rgba(255, 69, 0, 0.08) 0%, transparent 40%), radial-gradient(circle at 90% 80%, rgba(0, 229, 255, 0.04) 0%, transparent 40%);">
    
    <!-- Canvas de Particules Javascript -->
    <canvas id="particle-canvas" style="position: absolute; top: 0; left: 0; width: 100%; height: 100%; pointer-events: none; z-index: 1;"></canvas>

    <div style="position: relative; z-index: 2; max-width: 900px; text-align: center; display: flex; flex-direction: column; align-items: center; gap: 24px;">
        
        <!-- Badge Animé -->
        <div style="display: inline-flex; align-items: center; gap: 10px; background: rgba(255, 69, 0, 0.1); border: 1px solid rgba(255, 69, 0, 0.25); border-radius: 20px; padding: 6px 16px; animation: pulse-orange 2s infinite;">
            <span style="width: 8px; height: 8px; background: var(--ff-orange); border-radius: 50%; display: inline-block; box-shadow: var(--glow-orange);"></span>
            <span class="logo-font" style="font-size: 13px; font-weight: 700; color: #fff; letter-spacing: 1px; text-transform: uppercase;">Communauté Officielle MEA French</span>
        </div>

        <!-- H1 -->
        <h1 style="font-size: 56px; font-weight: 800; color: #fff; line-height: 1.1; font-family: 'Rajdhani';">
            La plus grande communauté <br>
            <span style="background: linear-gradient(135deg, var(--ff-orange), var(--ff-orange2)); -webkit-background-clip: text; -webkit-text-fill-color: transparent; filter: drop-shadow(var(--glow-orange));">Free Fire</span> francophone d'Afrique
        </h1>

        <!-- Sous-titre -->
        <p style="font-size: 18px; color: var(--text-muted); max-width: 650px; line-height: 1.6;">
            Tournois hebdomadaires, classements en direct, vendeurs certifiés sécurisés et bien plus — conçu exclusivement pour tous les joueurs FF MEA francophones.
        </p>

        <!-- CTA Boutons -->
        <div style="display: flex; flex-wrap: wrap; justify-content: center; gap: 16px; margin-top: 10px; width: 100%;">
            <button onclick="openAuthModal('signup')" class="btn btn-primary" style="height: 48px; padding: 0 30px; font-size: 15px;">Rejoindre la communauté</button>
            <a href="tournois.php" class="btn btn-ghost" style="height: 48px; padding: 0 30px; font-size: 15px;">Voir les tournois</a>
        </div>

        <!-- Stats Bar -->
        <div class="fade-in" style="margin-top: 50px; width: 100%; max-width: 800px; background: rgba(17, 17, 25, 0.6); backdrop-filter: blur(12px); -webkit-backdrop-filter: blur(12px); border: 0.5px solid var(--border); border-radius: 12px; padding: 20px; display: grid; grid-template-columns: repeat(auto-fit, minmax(130px, 1fr)); gap: 20px;">
            <div style="text-align: center;">
                <div class="numbers-font" data-target="40000" id="stat-members" style="font-size: 26px; color: var(--ff-orange); text-shadow: var(--glow-orange);">0</div>
                <div style="font-size: 12px; color: var(--text-muted); font-weight: 600; text-transform: uppercase; font-family: 'Rajdhani'; margin-top: 4px;">Membres</div>
            </div>
            <div style="text-align: center; border-left: 0.5px solid var(--border);">
                <div class="numbers-font" data-target="60" id="stat-guilds" style="font-size: 26px; color: var(--accent-cyan); text-shadow: var(--glow-cyan);">0</div>
                <div style="font-size: 12px; color: var(--text-muted); font-weight: 600; text-transform: uppercase; font-family: 'Rajdhani'; margin-top: 4px;">Guildes</div>
            </div>
            <div style="text-align: center; border-left: 0.5px solid var(--border);">
                <div class="numbers-font" data-target="120" id="stat-tournaments" style="font-size: 26px; color: var(--accent-gold);">0</div>
                <div style="font-size: 12px; color: var(--text-muted); font-weight: 600; text-transform: uppercase; font-family: 'Rajdhani'; margin-top: 4px;">Tournois</div>
            </div>
            <div style="text-align: center; border-left: 0.5px solid var(--border);">
                <div class="numbers-font" data-target="15" id="stat-countries" style="font-size: 26px; color: var(--accent-green);">0</div>
                <div style="font-size: 12px; color: var(--text-muted); font-weight: 600; text-transform: uppercase; font-family: 'Rajdhani'; margin-top: 4px;">Pays</div>
            </div>
            <div style="text-align: center; border-left: 0.5px solid var(--border);">
                <div class="numbers-font" style="font-size: 26px; color: #fff;">24/7</div>
                <div style="font-size: 12px; color: var(--text-muted); font-weight: 600; text-transform: uppercase; font-family: 'Rajdhani'; margin-top: 4px;">Support</div>
            </div>
        </div>

    </div>
</section>

<!-- Section Features -->
<section style="max-width: 1200px; margin: 0 auto; padding: 80px 20px;">
    <div style="text-align: center; margin-bottom: 50px;">
        <h2 style="font-size: 32px; color: #fff; text-transform: uppercase; letter-spacing: 1px;">Pourquoi nous rejoindre ?</h2>
        <div style="width: 50px; height: 3px; background: var(--ff-orange); margin: 10px auto 0; border-radius: 2px;"></div>
    </div>

    <div style="display: grid; grid-template-columns: repeat(auto-fit, minmax(250px, 1fr)); gap: 20px;">
        
        <!-- Card 1 -->
        <div class="card fade-in">
            <span class="tag tag-new" style="position: absolute; top: 15px; right: 15px;">NEW</span>
            <div style="color: var(--ff-orange); margin-bottom: 15px;">
                <svg width="36" height="36" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><path d="M4 15s1-1 4-1 5 2 8 2 4-1 4-1V3s-1 1-4 1-5-2-8-2-4 1-4 1z"></path><line x1="4" y1="22" x2="4" y2="15"></line></svg>
            </div>
            <h3 style="font-size: 20px; color: #fff; margin-bottom: 8px;">Tournois en Ligne</h3>
            <p style="color: var(--text-muted); font-size: 14px; line-height: 1.6;">Inscris-toi facilement, joue contre les meilleurs et remporte des cash prizes et diamants.</p>
        </div>

        <!-- Card 2 -->
        <div class="card fade-in">
            <span class="tag tag-live" style="position: absolute; top: 15px; right: 15px;">LIVE</span>
            <div style="color: var(--accent-cyan); margin-bottom: 15px;">
                <svg width="36" height="36" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><circle cx="12" cy="8" r="7"></circle><polyline points="8.21 13.89 7 23 12 20 17 23 15.79 13.88"></polyline></svg>
            </div>
            <h3 style="font-size: 20px; color: #fff; margin-bottom: 8px;">Classements en Direct</h3>
            <p style="color: var(--text-muted); font-size: 14px; line-height: 1.6;">Ton classement individuel et celui de ta guilde mis à jour en temps réel selon tes scores de match.</p>
        </div>

        <!-- Card 3 -->
        <div class="card fade-in">
            <span class="tag tag-cert" style="position: absolute; top: 15px; right: 15px;">CERTIFIÉ</span>
            <div style="color: var(--accent-green); margin-bottom: 15px;">
                <svg width="36" height="36" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><rect x="3" y="11" width="18" height="11" rx="2" ry="2"></rect><path d="M7 11V7a5 5 0 0 1 10 0v4"></path></svg>
            </div>
            <h3 style="font-size: 20px; color: #fff; margin-bottom: 8px;">Vendeurs Certifiés</h3>
            <p style="color: var(--text-muted); font-size: 14px; line-height: 1.6;">Achète tes diamants et comptes Free Fire en toute sécurité via notre réseau de vendeurs agréés.</p>
        </div>

        <!-- Card 4 -->
        <div class="card fade-in">
            <span class="tag tag-ia" style="position: absolute; top: 15px; right: 15px;">IA</span>
            <div style="color: #a855f7; margin-bottom: 15px;">
                <svg width="36" height="36" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><path d="M21 15a2 2 0 0 1-2 2H7l-4 4V5a2 2 0 0 1 2-2h14a2 2 0 0 1 2 2z"></path></svg>
            </div>
            <h3 style="font-size: 20px; color: #fff; margin-bottom: 8px;">Laura IA</h3>
            <p style="color: var(--text-muted); font-size: 14px; line-height: 1.6;">Une assistante intelligente disponible 24h/24 pour répondre à toutes tes questions sur la communauté.</p>
        </div>

    </div>
</section>

<!-- Section Tournois à Venir -->
<section style="background: var(--bg-card2); border-y: 0.5px solid var(--border); padding: 80px 20px;">
    <div style="max-width: 1200px; margin: 0 auto;">
        
        <div style="display: flex; justify-content: space-between; align-items: flex-end; margin-bottom: 50px;">
            <div>
                <h2 style="font-size: 32px; color: #fff; text-transform: uppercase;">🎮 Tournois à Venir</h2>
                <p style="color: var(--text-muted); font-size: 14px; margin-top: 5px;">Rejoins la bataille et affirme ta suprématie sur le continent.</p>
            </div>
            <a href="tournois.php" class="btn btn-ghost" style="padding: 8px 16px;">Tous les tournois &rarr;</a>
        </div>

        <div id="tournaments-preview-grid" style="display: grid; grid-template-columns: repeat(auto-fit, minmax(320px, 1fr)); gap: 25px;">
            <!-- Rendu dynamique par JS, avec fallback HTML statique si Firestore vide -->
            
            <!-- Tournoi 1 Mockup -->
            <div class="card fade-in" style="background: var(--bg-card); display: flex; flex-direction: column; justify-content: space-between; min-height: 380px;">
                <div>
                    <div style="display: flex; justify-content: space-between; align-items: center; margin-bottom: 15px;">
                        <span style="background: var(--ff-orange); color: #fff; font-size: 11px; font-weight: 700; padding: 4px 8px; border-radius: 4px; font-family: 'Orbitron';">28 MAI · 18:00</span>
                        <span class="tag tag-new">Inscriptions Ouvertes</span>
                    </div>
                    <h3 style="font-size: 22px; color: #fff; margin-bottom: 10px;">CUP MEA SQUAD SHIELD</h3>
                    <p style="color: var(--text-muted); font-size: 13px; line-height: 1.6; margin-bottom: 20px;">Le tournoi en Squad ultime de la saison. Affronte 48 équipes issues de toute la région MEA.</p>
                    
                    <div style="display: flex; flex-wrap: wrap; gap: 8px; margin-bottom: 20px;">
                        <span class="tag" style="background: rgba(255,255,255,0.03); color:#fff;">Format: Squad (4v4)</span>
                        <span class="tag" style="background: rgba(255,215,0,0.1); color: var(--accent-gold); border: 0.5px solid rgba(255,215,0,0.2);">Prize Pool: 50,000 Pts</span>
                    </div>
                </div>

                <div>
                    <div style="display: flex; justify-content: space-between; font-size: 12px; color: var(--text-muted); margin-bottom: 6px;">
                        <span>Inscriptions : 38 / 48 Squads</span>
                        <span style="color: var(--accent-green); font-weight: 600;">80% Rempli</span>
                    </div>
                    <!-- Barre de progression -->
                    <div style="width: 100%; height: 6px; background: rgba(255,255,255,0.05); border-radius: 3px; overflow: hidden; margin-bottom: 20px;">
                        <div style="width: 80%; height: 100%; background: var(--accent-green); border-radius: 3px;"></div>
                    </div>
                    <a href="tournois.php" class="btn btn-primary" style="width: 100%;">S'inscrire au Tournoi</a>
                </div>
            </div>

            <!-- Tournoi 2 Mockup -->
            <div class="card fade-in" style="background: var(--bg-card); display: flex; flex-direction: column; justify-content: space-between; min-height: 380px;">
                <div>
                    <div style="display: flex; justify-content: space-between; align-items: center; margin-bottom: 15px;">
                        <span style="background: var(--ff-orange); color: #fff; font-size: 11px; font-weight: 700; padding: 4px 8px; border-radius: 4px; font-family: 'Orbitron';">03 JUIN · 20:00</span>
                        <span class="tag tag-cert" style="background: rgba(0, 255, 136, 0.1); color: var(--accent-green);">Tournoi Vérifié</span>
                    </div>
                    <h3 style="font-size: 22px; color: #fff; margin-bottom: 10px;">SOLO KINGDOM RUMBLE</h3>
                    <p style="color: var(--text-muted); font-size: 13px; line-height: 1.6; margin-bottom: 20px;">La guerre de survie en mode Solo. 100 joueurs s'affrontent sur Bermuda pour le titre suprême.</p>
                    
                    <div style="display: flex; flex-wrap: wrap; gap: 8px; margin-bottom: 20px;">
                        <span class="tag" style="background: rgba(255,255,255,0.03); color:#fff;">Format: Solo</span>
                        <span class="tag" style="background: rgba(255,215,0,0.1); color: var(--accent-gold); border: 0.5px solid rgba(255,215,0,0.2);">Prize Pool: 15,000 Pts</span>
                    </div>
                </div>

                <div>
                    <div style="display: flex; justify-content: space-between; font-size: 12px; color: var(--text-muted); margin-bottom: 6px;">
                        <span>Inscriptions : 15 / 100 Joueurs</span>
                        <span style="color: var(--accent-green); font-weight: 600;">15% Rempli</span>
                    </div>
                    <div style="width: 100%; height: 6px; background: rgba(255,255,255,0.05); border-radius: 3px; overflow: hidden; margin-bottom: 20px;">
                        <div style="width: 15%; height: 100%; background: var(--accent-green); border-radius: 3px;"></div>
                    </div>
                    <a href="tournois.php" class="btn btn-primary" style="width: 100%;">S'inscrire au Tournoi</a>
                </div>
            </div>

            <!-- Tournoi 3 Mockup (Complet) -->
            <div class="card fade-in" style="background: var(--bg-card); display: flex; flex-direction: column; justify-content: space-between; min-height: 380px;">
                <div>
                    <div style="display: flex; justify-content: space-between; align-items: center; margin-bottom: 15px;">
                        <span style="background: rgba(255,255,255,0.05); color: var(--text-muted); font-size: 11px; font-weight: 700; padding: 4px 8px; border-radius: 4px; font-family: 'Orbitron';">25 MAI · 15:00</span>
                        <span class="tag tag-live" style="background: rgba(239, 68, 68, 0.2); color: #ef4444; border-color: rgba(239,68,68,0.5);">COMPLET</span>
                    </div>
                    <h3 style="font-size: 22px; color: #fff; margin-bottom: 10px;">CLASH SQUAD DUO SHIELD</h3>
                    <p style="color: var(--text-muted); font-size: 13px; line-height: 1.6; margin-bottom: 20px;">Le format Clash Squad à 2 contre 2. Rapidité, précision et coordination sont de mise.</p>
                    
                    <div style="display: flex; flex-wrap: wrap; gap: 8px; margin-bottom: 20px;">
                        <span class="tag" style="background: rgba(255,255,255,0.03); color:#fff;">Format: Duo (2v2)</span>
                        <span class="tag" style="background: rgba(255,215,0,0.1); color: var(--accent-gold); border: 0.5px solid rgba(255,215,0,0.2);">Prize Pool: 20,000 Pts</span>
                    </div>
                </div>

                <div>
                    <div style="display: flex; justify-content: space-between; font-size: 12px; color: var(--text-muted); margin-bottom: 6px;">
                        <span>Inscriptions : 32 / 32 Inscrits</span>
                        <span style="color: #ef4444; font-weight: 600;">100% Complet</span>
                    </div>
                    <div style="width: 100%; height: 6px; background: rgba(255,255,255,0.05); border-radius: 3px; overflow: hidden; margin-bottom: 20px;">
                        <div style="width: 100%; height: 100%; background: #ef4444; border-radius: 3px;"></div>
                    </div>
                    <button class="btn btn-ghost" style="width: 100%; border-color: var(--border); color: var(--text-muted); cursor: not-allowed;" disabled>Inscriptions Closes</button>
                </div>
            </div>

        </div>

    </div>
</section>

<!-- Section Classement Preview -->
<section style="max-width: 900px; margin: 0 auto; padding: 80px 20px;">
    <div style="text-align: center; margin-bottom: 40px;">
        <h2 style="font-size: 32px; color: #fff; text-transform: uppercase;">🏆 Top Joueurs MEA de la Semaine</h2>
        <p style="color: var(--text-muted); font-size: 14px; margin-top: 5px;">Mise à jour automatique en temps réel selon les performances de tournoi.</p>
    </div>

    <!-- Tab Bar -->
    <div style="display: flex; justify-content: center; gap: 10px; margin-bottom: 25px; border-bottom: 0.5px solid var(--border); padding-bottom: 12px;">
        <button onclick="switchRankingTab('kills')" id="tab-rank-kills" class="logo-font" style="background: transparent; border: none; color: var(--ff-orange); font-size: 16px; cursor: pointer; padding-bottom: 8px; border-bottom: 2px solid var(--ff-orange); font-weight: 700;">KILLS</button>
        <button onclick="switchRankingTab('kd')" id="tab-rank-kd" class="logo-font" style="background: transparent; border: none; color: var(--text-muted); font-size: 16px; cursor: pointer; padding-bottom: 8px; border-bottom: 2px solid transparent; font-weight: 700;">KD RATIO</button>
        <button onclick="switchRankingTab('victoires')" id="tab-rank-victoires" class="logo-font" style="background: transparent; border: none; color: var(--text-muted); font-size: 16px; cursor: pointer; padding-bottom: 8px; border-bottom: 2px solid transparent; font-weight: 700;">VICTOIRES</button>
        <button onclick="switchRankingTab('tournois')" id="tab-rank-tournois" class="logo-font" style="background: transparent; border: none; color: var(--text-muted); font-size: 16px; cursor: pointer; padding-bottom: 8px; border-bottom: 2px solid transparent; font-weight: 700;">TOURNOIS</button>
    </div>

    <!-- Tableau -->
    <div class="card fade-in" style="padding: 10px; background: var(--bg-card); overflow-x: auto;">
        <table style="width: 100%; border-collapse: collapse; min-width: 500px; font-size: 14px; text-align: left;">
            <thead>
                <tr style="border-bottom: 0.5px solid var(--border); color: var(--text-muted);">
                    <th style="padding: 15px 10px;">Rang</th>
                    <th style="padding: 15px 10px;">Joueur</th>
                    <th style="padding: 15px 10px;">Drapeau</th>
                    <th style="padding: 15px 10px; text-align: center;">KD</th>
                    <th style="padding: 15px 10px; text-align: center;">Kills</th>
                    <th style="padding: 15px 10px; text-align: center;">Points</th>
                </tr>
            </thead>
            <tbody id="ranking-preview-body">
                <!-- Rempli par JavaScript (Mockup par défaut) -->
            </tbody>
        </table>
    </div>

    <div style="text-align: center; margin-top: 30px;">
        <a href="classements.php" class="btn btn-ghost" style="padding: 10px 24px;">Voir le classement complet</a>
    </div>
</section>

<!-- Section Streamers -->
<section style="background: var(--bg-card2); border-y: 0.5px solid var(--border); padding: 80px 20px;">
    <div style="max-width: 1200px; margin: 0 auto;">
        
        <div style="display: flex; justify-content: space-between; align-items: flex-end; margin-bottom: 50px;">
            <div>
                <h2 style="font-size: 32px; color: #fff; text-transform: uppercase;">🎥 Créateurs en Vedette</h2>
                <p style="color: var(--text-muted); font-size: 14px; margin-top: 5px;">Suivez vos streamers favoris de la région MEA.</p>
            </div>
            <a href="streamers.php" class="btn btn-ghost" style="padding: 8px 16px;">Tous les streamers &rarr;</a>
        </div>

        <div style="display: grid; grid-template-columns: repeat(auto-fit, minmax(260px, 1fr)); gap: 20px;">
            
            <!-- Streamer 1 -->
            <div class="card fade-in" style="background: var(--bg-card); padding: 0; overflow: hidden; min-height: 240px; display: flex; flex-direction: column;">
                <div style="height: 110px; background: linear-gradient(135deg, #ff4500, #9333ea); position: relative; display: flex; align-items: center; justify-content: center;">
                    <span style="position: absolute; top: 12px; left: 12px; display: flex; align-items: center; gap: 4px; background: #ef4444; color:#fff; font-size:10px; font-weight:700; padding: 2px 6px; border-radius: 4px; animation: pulse-live 1.5s infinite;">
                        <span style="width: 5px; height: 5px; background: #fff; border-radius: 50%;"></span> LIVE
                    </span>
                    <span style="position: absolute; top: 12px; right: 12px; background: rgba(0,0,0,0.4); color:#fff; font-size:10px; font-weight:700; padding: 2px 6px; border-radius: 4px; font-family:'Orbitron';">420 SPECTATEURS</span>
                    <svg width="40" height="40" fill="currentColor" style="color: #fff; opacity: 0.8;" viewBox="0 0 24 24"><path d="M23.498 6.163a3.003 3.003 0 0 0-2.11-2.11C19.517 3.545 12 3.545 12 3.545s-7.517 0-9.388.508a3.003 3.003 0 0 0-2.11 2.11C0 8.033 0 12 0 12s0 3.967.502 5.837a3.003 3.003 0 0 0 2.11 2.11c1.871.508 9.388.508 9.388.508s7.517 0 9.388-.508a3.003 3.003 0 0 0 2.11-2.11C24 15.967 24 12 24 12s0-3.967-.502-5.837zM9.545 15.568V8.432L15.818 12l-6.273 3.568z"/></svg>
                </div>
                <div style="padding: 20px; flex-grow: 1; display: flex; flex-direction: column; justify-content: space-between;">
                    <div>
                        <h4 style="font-size: 18px; color: #fff;">SNAKE_FF_OFFICIEL</h4>
                        <div style="font-size: 12px; color: var(--text-muted); display:flex; justify-content:space-between; margin-top: 5px;">
                            <span>YouTube Gaming</span>
                            <span>🇸🇳 Sénégal</span>
                        </div>
                    </div>
                    <div style="margin-top: 15px; display: flex; justify-content: space-between; align-items: center;">
                        <div>
                            <span class="numbers-font" style="font-size: 16px; color: var(--ff-orange);">140K</span>
                            <span style="font-size: 10px; color: var(--text-muted); display:block; text-transform:uppercase;">Abonnés</span>
                        </div>
                        <a href="streamers.php" class="btn btn-ghost" style="padding: 6px 12px; font-size: 11px;">Regarder</a>
                    </div>
                </div>
            </div>

            <!-- Streamer 2 -->
            <div class="card fade-in" style="background: var(--bg-card); padding: 0; overflow: hidden; min-height: 240px; display: flex; flex-direction: column;">
                <div style="height: 110px; background: linear-gradient(135deg, #0055ff, #00e5ff); position: relative; display: flex; align-items: center; justify-content: center;">
                    <span style="position: absolute; top: 12px; left: 12px; background: rgba(0,0,0,0.4); color: var(--text-muted); font-size:10px; font-weight:700; padding: 2px 6px; border-radius: 4px;">HORS LIGNE</span>
                    <svg width="40" height="40" fill="currentColor" style="color: #fff; opacity: 0.8;" viewBox="0 0 24 24"><path d="M12.525.07c1.29-.05 2.58-.06 3.87-.06.08 1.63.7 3.2 1.87 4.31 1.09.96 2.51 1.48 3.97 1.54v3.31c-1.78-.05-3.52-.72-4.88-.93-.02 2.92.01 5.84-.02 8.76-.08 2.37-1.34 4.67-3.48 5.75-2.07 1.09-4.67 1.05-6.69-.12-2.12-1.21-3.37-3.66-3.19-6.09.11-2.06 1.25-4.04 3.12-4.96 1.26-.64 2.7-.8 4.09-.47V13.8c-.88-.28-1.85-.2-2.65.29-.98.58-1.57 1.68-1.52 2.8.04 1.15.72 2.22 1.76 2.69 1.15.54 2.58.37 3.54-.46.75-.62 1.15-1.62 1.12-2.59V.07z"/></svg>
                </div>
                <div style="padding: 20px; flex-grow: 1; display: flex; flex-direction: column; justify-content: space-between;">
                    <div>
                        <h4 style="font-size: 18px; color: #fff;">AMIRA_FF_GIRL</h4>
                        <div style="font-size: 12px; color: var(--text-muted); display:flex; justify-content:space-between; margin-top: 5px;">
                            <span>TikTok Live</span>
                            <span>🇲🇦 Maroc</span>
                        </div>
                    </div>
                    <div style="margin-top: 15px; display: flex; justify-content: space-between; align-items: center;">
                        <div>
                            <span class="numbers-font" style="font-size: 16px; color: var(--ff-orange);">95K</span>
                            <span style="font-size: 10px; color: var(--text-muted); display:block; text-transform:uppercase;">Abonnés</span>
                        </div>
                        <a href="streamers.php" class="btn btn-ghost" style="padding: 6px 12px; font-size: 11px;">Voir profil</a>
                    </div>
                </div>
            </div>

            <!-- Streamer 3 -->
            <div class="card fade-in" style="background: var(--bg-card); padding: 0; overflow: hidden; min-height: 240px; display: flex; flex-direction: column;">
                <div style="height: 110px; background: linear-gradient(135deg, #a855f7, #6b21a8); position: relative; display: flex; align-items: center; justify-content: center;">
                    <span style="position: absolute; top: 12px; left: 12px; display: flex; align-items: center; gap: 4px; background: #ef4444; color:#fff; font-size:10px; font-weight:700; padding: 2px 6px; border-radius: 4px; animation: pulse-live 1.5s infinite;">
                        <span style="width: 5px; height: 5px; background: #fff; border-radius: 50%;"></span> LIVE
                    </span>
                    <span style="position: absolute; top: 12px; right: 12px; background: rgba(0,0,0,0.4); color:#fff; font-size:10px; font-weight:700; padding: 2px 6px; border-radius: 4px; font-family:'Orbitron';">150 SPECTATEURS</span>
                    <svg width="40" height="40" fill="currentColor" style="color: #fff; opacity: 0.8;" viewBox="0 0 24 24"><path d="M23.498 6.163a3.003 3.003 0 0 0-2.11-2.11C19.517 3.545 12 3.545 12 3.545s-7.517 0-9.388.508a3.003 3.003 0 0 0-2.11 2.11C0 8.033 0 12 0 12s0 3.967.502 5.837a3.003 3.003 0 0 0 2.11 2.11c1.871.508 9.388.508 9.388.508s7.517 0 9.388-.508a3.003 3.003 0 0 0 2.11-2.11C24 15.967 24 12 24 12s0-3.967-.502-5.837zM9.545 15.568V8.432L15.818 12l-6.273 3.568z"/></svg>
                </div>
                <div style="padding: 20px; flex-grow: 1; display: flex; flex-direction: column; justify-content: space-between;">
                    <div>
                        <h4 style="font-size: 18px; color: #fff;">KHALED_FF_KING</h4>
                        <div style="font-size: 12px; color: var(--text-muted); display:flex; justify-content:space-between; margin-top: 5px;">
                            <span>YouTube Gaming</span>
                            <span>🇩🇿 Algérie</span>
                        </div>
                    </div>
                    <div style="margin-top: 15px; display: flex; justify-content: space-between; align-items: center;">
                        <div>
                            <span class="numbers-font" style="font-size: 16px; color: var(--ff-orange);">310K</span>
                            <span style="font-size: 10px; color: var(--text-muted); display:block; text-transform:uppercase;">Abonnés</span>
                        </div>
                        <a href="streamers.php" class="btn btn-ghost" style="padding: 6px 12px; font-size: 11px;">Regarder</a>
                    </div>
                </div>
            </div>

            <!-- Streamer 4 -->
            <div class="card fade-in" style="background: var(--bg-card); padding: 0; overflow: hidden; min-height: 240px; display: flex; flex-direction: column;">
                <div style="height: 110px; background: linear-gradient(135deg, #10b981, #059669); position: relative; display: flex; align-items: center; justify-content: center;">
                    <span style="position: absolute; top: 12px; left: 12px; background: rgba(0,0,0,0.4); color: var(--text-muted); font-size:10px; font-weight:700; padding: 2px 6px; border-radius: 4px;">HORS LIGNE</span>
                    <svg width="40" height="40" fill="currentColor" style="color: #fff; opacity: 0.8;" viewBox="0 0 24 24"><path d="M12.525.07c1.29-.05 2.58-.06 3.87-.06.08 1.63.7 3.2 1.87 4.31 1.09.96 2.51 1.48 3.97 1.54v3.31c-1.78-.05-3.52-.72-4.88-.93-.02 2.92.01 5.84-.02 8.76-.08 2.37-1.34 4.67-3.48 5.75-2.07 1.09-4.67 1.05-6.69-.12-2.12-1.21-3.37-3.66-3.19-6.09.11-2.06 1.25-4.04 3.12-4.96 1.26-.64 2.7-.8 4.09-.47V13.8c-.88-.28-1.85-.2-2.65.29-.98.58-1.57 1.68-1.52 2.8.04 1.15.72 2.22 1.76 2.69 1.15.54 2.58.37 3.54-.46.75-.62 1.15-1.62 1.12-2.59V.07z"/></svg>
                </div>
                <div style="padding: 20px; flex-grow: 1; display: flex; flex-direction: column; justify-content: space-between;">
                    <div>
                        <h4 style="font-size: 18px; color: #fff;">IVORY_VIPER_FF</h4>
                        <div style="font-size: 12px; color: var(--text-muted); display:flex; justify-content:space-between; margin-top: 5px;">
                            <span>TikTok Live</span>
                            <span>🇨🇮 Côte d'Ivoire</span>
                        </div>
                    </div>
                    <div style="margin-top: 15px; display: flex; justify-content: space-between; align-items: center;">
                        <div>
                            <span class="numbers-font" style="font-size: 16px; color: var(--ff-orange);">52K</span>
                            <span style="font-size: 10px; color: var(--text-muted); display:block; text-transform:uppercase;">Abonnés</span>
                        </div>
                        <a href="streamers.php" class="btn btn-ghost" style="padding: 6px 12px; font-size: 11px;">Voir profil</a>
                    </div>
                </div>
            </div>

        </div>

    </div>
</section>

<!-- Section Réseaux Sociaux -->
<section style="max-width: 1200px; margin: 0 auto; padding: 80px 20px;">
    <div style="text-align: center; margin-bottom: 50px;">
        <h2 style="font-size: 32px; color: #fff; text-transform: uppercase;">💬 Rejoignez Nos Canaux</h2>
        <p style="color: var(--text-muted); font-size: 14px; margin-top: 5px;">Discutez en temps réel avec des milliers de joueurs de votre pays.</p>
    </div>

    <div style="display: grid; grid-template-columns: repeat(auto-fit, minmax(260px, 1fr)); gap: 20px;">
        
        <!-- Discord -->
        <div class="card fade-in" style="background: rgba(88, 101, 242, 0.08); border-color: rgba(88, 101, 242, 0.25); display: flex; flex-direction: column; justify-content: space-between; min-height: 200px;">
            <div>
                <div style="color: #5865f2; margin-bottom: 12px;">
                    <svg width="40" height="40" fill="currentColor" viewBox="0 0 24 24"><path d="M20.317 4.37a19.791 19.791 0 0 0-4.885-1.515.074.074 0 0 0-.079.037c-.21.375-.444.864-.608 1.25a18.27 18.27 0 0 0-5.487 0 12.64 12.64 0 0 0-.617-1.25.077.077 0 0 0-.079-.037A19.736 19.736 0 0 0 3.5 4.37a.07.07 0 0 0-.032.027C.533 9.046-.32 13.58.099 18.057a.082.082 0 0 0 .031.057 19.9 19.9 0 0 0 5.993 3.03.078.078 0 0 0 .084-.028c.462-.63.874-1.295 1.226-1.994.021-.041.001-.09-.041-.106a13.094 13.094 0 0 1-1.873-.894.077.077 0 0 1-.008-.128c.126-.093.252-.19.372-.287a.075.075 0 0 1 .077-.011c3.92 1.793 8.18 1.793 12.061 0a.073.073 0 0 1 .078.009c.12.099.246.195.373.289a.077.077 0 0 1-.006.127 12.299 12.299 0 0 1-1.873.894.077.077 0 0 0-.041.107c.36.698.772 1.362 1.225 1.993a.076.076 0 0 0 .084.028 19.839 19.839 0 0 0 6.002-3.03.077.077 0 0 0 .032-.054c.5-5.177-.838-9.674-3.549-13.66a.061.061 0 0 0-.031-.03zM8.02 15.33c-1.183 0-2.157-1.085-2.157-2.419 0-1.333.956-2.419 2.156-2.419 1.21 0 2.176 1.096 2.157 2.42 0 1.333-.956 2.418-2.156 2.418zm7.975 0c-1.183 0-2.157-1.085-2.157-2.419 0-1.333.955-2.419 2.156-2.419 1.21 0 2.176 1.096 2.157 2.42 0 1.333-.946 2.418-2.156 2.418z"/></svg>
                </div>
                <h3 style="font-size: 20px; color: #fff;">DISCORD OFFICIEL</h3>
                <p style="color: var(--text-muted); font-size: 13px; margin: 5px 0 15px;">Canaux vocaux de tournois, salons par pays et modération 24/7.</p>
            </div>
            <div>
                <div style="font-size: 12px; color: var(--text-muted); margin-bottom: 12px; font-family:'Orbitron';">15,000 GAMERS</div>
                <a href="<?php echo $site_settings['socials']['discord']; ?>" target="_blank" class="btn btn-primary" style="width: 100%; background: #5865f2; border: none; box-shadow: none;">Rejoindre le serveur</a>
            </div>
        </div>

        <!-- Facebook -->
        <div class="card fade-in" style="background: rgba(24, 119, 242, 0.08); border-color: rgba(24, 119, 242, 0.25); display: flex; flex-direction: column; justify-content: space-between; min-height: 200px;">
            <div>
                <div style="color: #1877f2; margin-bottom: 12px;">
                    <svg width="40" height="40" fill="currentColor" viewBox="0 0 24 24"><path d="M24 12.073c0-6.627-5.373-12-12-12s-12 5.373-12 12c0 5.99 4.388 10.954 10.125 11.854v-8.385H7.078v-3.47h3.047V9.43c0-3.007 1.792-4.669 4.533-4.669 1.312 0 2.686.235 2.686.235v2.953H15.83c-1.491 0-1.956.925-1.956 1.874v2.25h3.328l-.532 3.47h-2.796v8.385C19.612 23.027 24 18.062 24 12.073z"/></svg>
                </div>
                <h3 style="font-size: 20px; color: #fff;">FACEBOOK PAGE</h3>
                <p style="color: var(--text-muted); font-size: 13px; margin: 5px 0 15px;">Toutes les publications de tournois, actualités importantes de Garena et clips de la communauté.</p>
            </div>
            <div>
                <div style="font-size: 12px; color: var(--text-muted); margin-bottom: 12px; font-family:'Orbitron';">25,000 FOLLOWERS</div>
                <a href="<?php echo $site_settings['socials']['facebook']; ?>" target="_blank" class="btn btn-primary" style="width: 100%; background: #1877f2; border: none; box-shadow: none;">S'abonner à la Page</a>
            </div>
        </div>

        <!-- WhatsApp -->
        <div class="card fade-in" style="background: rgba(37, 211, 102, 0.08); border-color: rgba(37, 211, 102, 0.25); display: flex; flex-direction: column; justify-content: space-between; min-height: 200px;">
            <div>
                <div style="color: #25d366; margin-bottom: 12px;">
                    <svg width="40" height="40" fill="currentColor" viewBox="0 0 24 24"><path d="M.057 24l1.687-6.163c-1.041-1.804-1.588-3.849-1.587-5.946C.06 5.348 5.397.01 12.008.01c3.202.001 6.212 1.246 8.477 3.513 2.266 2.268 3.507 5.28 3.505 8.484-.004 6.657-5.34 11.997-11.953 11.997-2.005-.001-3.973-.502-5.725-1.455L0 24zm6.59-4.846c1.6.95 3.197 1.487 4.85 1.488 5.25.003 9.522-4.264 9.525-9.519.002-2.546-.988-4.94-2.79-6.745C16.326 2.57 13.934 1.58 11.4 1.58 6.148 1.58 1.877 5.85 1.874 11.103c-.001 1.764.464 3.486 1.348 5.011l-1.02 3.723 3.845-.983zm13.153-7.534c-.29-.145-1.713-.846-1.977-.942-.265-.096-.457-.145-.65.145-.19.29-.738.942-.906 1.135-.167.19-.335.216-.625.072-.29-.145-1.223-.45-2.33-1.439-.86-.768-1.442-1.716-1.61-2.006-.168-.29-.018-.447.127-.59.13-.13.29-.338.435-.507.145-.17.193-.29.29-.483.097-.193.048-.362-.024-.507-.072-.145-.65-1.57-.892-2.148-.236-.569-.475-.49-.65-.499-.17-.008-.36-.008-.553-.008-.193 0-.507.072-.772.362-.265.29-1.013.99-1.013 2.415 0 1.425 1.037 2.802 1.182 2.995.145.193 2.04 3.115 4.94 4.373.69.298 1.23.477 1.65.61.693.22 1.325.19 1.825.115.557-.084 1.713-.7 1.953-1.376.24-.677.24-1.256.17-1.376-.07-.12-.26-.192-.55-.337z"/></svg>
                </div>
                <h3 style="font-size: 20px; color: #fff;">GROUPE WHATSAPP</h3>
                <p style="color: var(--text-muted); font-size: 13px; margin: 5px 0 15px;">Canal de discussion direct pour s'entraider, former des guildes et partager des stratégies.</p>
            </div>
            <div>
                <div style="font-size: 12px; color: var(--text-muted); margin-bottom: 12px; font-family:'Orbitron';">8,000 MEMBRES</div>
                <a href="<?php echo $site_settings['socials']['whatsapp']; ?>" target="_blank" class="btn btn-primary" style="width: 100%; background: #25d366; border: none; box-shadow: none;">Rejoindre la Communauté</a>
            </div>
        </div>

        <!-- TikTok -->
        <div class="card fade-in" style="background: rgba(255, 255, 255, 0.02); display: flex; flex-direction: column; justify-content: space-between; min-height: 200px;">
            <div>
                <div style="color: #fff; margin-bottom: 12px;">
                    <svg width="40" height="40" fill="currentColor" viewBox="0 0 24 24"><path d="M12.525.07c1.29-.05 2.58-.06 3.87-.06.08 1.63.7 3.2 1.87 4.31 1.09.96 2.51 1.48 3.97 1.54v3.31c-1.78-.05-3.52-.72-4.88-.93-.02 2.92.01 5.84-.02 8.76-.08 2.37-1.34 4.67-3.48 5.75-2.07 1.09-4.67 1.05-6.69-.12-2.12-1.21-3.37-3.66-3.19-6.09.11-2.06 1.25-4.04 3.12-4.96 1.26-.64 2.7-.8 4.09-.47V13.8c-.88-.28-1.85-.2-2.65.29-.98.58-1.57 1.68-1.52 2.8.04 1.15.72 2.22 1.76 2.69 1.15.54 2.58.37 3.54-.46.75-.62 1.15-1.62 1.12-2.59V.07z"/></svg>
                </div>
                <h3 style="font-size: 20px; color: #fff;">TIKTOK CHANNEL</h3>
                <p style="color: var(--text-muted); font-size: 13px; margin: 5px 0 15px;">Best-of de tournois communautaires, moments drôles et clips de gameplay incroyables.</p>
            </div>
            <div>
                <div style="font-size: 12px; color: var(--text-muted); margin-bottom: 12px; font-family:'Orbitron';">18,000 ABONNÉS</div>
                <a href="<?php echo $site_settings['socials']['tiktok']; ?>" target="_blank" class="btn btn-primary" style="width: 100%; background: linear-gradient(135deg,#000,#222); border: 0.5px solid var(--border); box-shadow: none;">Suivre nos Clips</a>
            </div>
        </div>

    </div>
</section>

<!-- SCRIPTS JAVASCRIPT SPECIFIQUES INDEX -->
<script>
// 1. Canvas Particules dans le Hero
const canvas = document.getElementById('particle-canvas');
const ctx = canvas.getContext('2d');

let particlesArray = [];
const numberOfParticles = 40;

function setCanvasSize() {
    canvas.width = canvas.parentElement.offsetWidth;
    canvas.height = canvas.parentElement.offsetHeight;
}
window.addEventListener('resize', setCanvasSize);
setCanvasSize();

class Particle {
    constructor() {
        this.x = Math.random() * canvas.width;
        this.y = Math.random() * canvas.height;
        this.size = Math.random() * 2 + 1;
        this.speedX = Math.random() * 0.4 - 0.2;
        this.speedY = Math.random() * 0.4 - 0.2;
        this.color = Math.random() > 0.5 ? 'rgba(255, 69, 0, 0.15)' : 'rgba(0, 229, 255, 0.1)';
    }
    update() {
        this.x += this.speedX;
        this.y += this.speedY;

        if (this.x > canvas.width || this.x < 0) this.speedX = -this.speedX;
        if (this.y > canvas.height || this.y < 0) this.speedY = -this.speedY;
    }
    draw() {
        ctx.fillStyle = this.color;
        ctx.beginPath();
        ctx.arc(this.x, this.y, this.size, 0, Math.PI * 2);
        ctx.fill();
    }
}

function initParticles() {
    particlesArray = [];
    for (let i = 0; i < numberOfParticles; i++) {
        particlesArray.push(new Particle());
    }
}

function animateParticles() {
    ctx.clearRect(0, 0, canvas.width, canvas.height);
    for (let i = 0; i < particlesArray.length; i++) {
        particlesArray[i].update();
        particlesArray[i].draw();
    }
    
    // Dessiner des lignes de connexion légères
    for (let a = 0; a < particlesArray.length; a++) {
        for (let b = a; b < particlesArray.length; b++) {
            let dx = particlesArray[a].x - particlesArray[b].x;
            let dy = particlesArray[a].y - particlesArray[b].y;
            let distance = Math.sqrt(dx * dx + dy * dy);

            if (distance < 120) {
                ctx.strokeStyle = particlesArray[a].color.replace('0.15', '0.04').replace('0.1', '0.03');
                ctx.lineWidth = 0.5;
                ctx.beginPath();
                ctx.moveTo(particlesArray[a].x, particlesArray[a].y);
                ctx.lineTo(particlesArray[b].x, particlesArray[b].y);
                ctx.stroke();
            }
        }
    }
    requestAnimationFrame(animateParticles);
}

initParticles();
animateParticles();

// 2. Compteurs animés (IntersectionObserver)
const statsObserver = new IntersectionObserver((entries) => {
    entries.forEach(entry => {
        if (entry.isIntersecting) {
            const el = entry.target;
            const target = parseInt(el.getAttribute('data-target'));
            let count = 0;
            const speed = target / 50; // Ajustement de la vitesse d'incrément
            
            const updateCount = () => {
                count += speed;
                if (count < target) {
                    el.innerText = Math.floor(count).toLocaleString() + (target >= 40000 ? '+' : '+');
                    setTimeout(updateCount, 15);
                } else {
                    el.innerText = target.toLocaleString() + '+';
                }
            };
            updateCount();
            statsObserver.unobserve(el);
        }
    });
}, { threshold: 0.5 });

document.querySelectorAll('[id^="stat-"]').forEach(el => statsObserver.observe(el));

// 3. Tab Classement Preview (Mockup + dynamique Firestore)
const mockPlayers = {
    kills: [
        { rank: 1, avatar: 'SK', name: 'SNAKE_FF_YT', country: '🇸🇳', kd: '7.82', kills: '482', points: '1420' },
        { rank: 2, avatar: 'DZ', name: 'DZ_WASSIM', country: '🇩🇿', kd: '6.45', kills: '392', points: '1150' },
        { rank: 3, avatar: 'MA', name: 'MA_GHOST', country: '🇲🇦', kd: '5.92', kills: '342', points: '980' },
        { rank: 4, avatar: 'CI', name: 'CI_KIRA', country: '🇨🇮', kd: '5.10', kills: '280', points: '890' },
        { rank: 5, avatar: 'TN', name: 'TN_PHOENIX', country: '🇹🇳', kd: '4.85', kills: '250', points: '810' }
    ],
    kd: [
        { rank: 1, avatar: 'SK', name: 'SNAKE_FF_YT', country: '🇸🇳', kd: '7.82', kills: '482', points: '1420' },
        { rank: 2, avatar: 'MA', name: 'MA_HUNTER', country: '🇲🇦', kd: '7.12', kills: '210', points: '740' },
        { rank: 3, avatar: 'DZ', name: 'DZ_WASSIM', country: '🇩🇿', kd: '6.45', kills: '392', points: '1150' },
        { rank: 4, avatar: 'CI', name: 'CI_GOKU', country: '🇨🇮', kd: '6.12', kills: '190', points: '620' },
        { rank: 5, avatar: 'MA', name: 'MA_GHOST', country: '🇲🇦', kd: '5.92', kills: '342', points: '980' }
    ],
    victoires: [
        { rank: 1, avatar: 'DZ', name: 'DZ_WASSIM', country: '🇩🇿', kd: '6.45', kills: '392', points: '1150', wins: '48' },
        { rank: 2, avatar: 'SK', name: 'SNAKE_FF_YT', country: '🇸🇳', kd: '7.82', kills: '482', points: '1420', wins: '42' },
        { rank: 3, avatar: 'MA', name: 'MA_GHOST', country: '🇲🇦', kd: '5.92', kills: '342', points: '980', wins: '38' },
        { rank: 4, avatar: 'TN', name: 'TN_PHOENIX', country: '🇹🇳', kd: '4.85', kills: '250', points: '810', wins: '32' },
        { rank: 5, avatar: 'CI', name: 'CI_KIRA', country: '🇨🇮', kd: '5.10', kills: '280', points: '890', wins: '29' }
    ],
    tournois: [
        { rank: 1, avatar: 'MA', name: 'MA_GHOST', country: '🇲🇦', kd: '5.92', kills: '342', points: '980', tourneys: '18' },
        { rank: 2, avatar: 'DZ', name: 'DZ_WASSIM', country: '🇩🇿', kd: '6.45', kills: '392', points: '1150', tourneys: '16' },
        { rank: 3, avatar: 'SK', name: 'SNAKE_FF_YT', country: '🇸🇳', kd: '7.82', kills: '482', points: '1420', tourneys: '15' },
        { rank: 4, avatar: 'CI', name: 'CI_KIRA', country: '🇨🇮', kd: '5.10', kills: '280', points: '890', tourneys: '12' },
        { rank: 5, avatar: 'TN', name: 'TN_PHOENIX', country: '🇹🇳', kd: '4.85', kills: '250', points: '810', tourneys: '10' }
    ]
};

function renderRankingTable(category) {
    const tbody = document.getElementById('ranking-preview-body');
    tbody.innerHTML = '';
    
    const players = mockPlayers[category] || mockPlayers.kills;
    
    players.forEach(p => {
        let rankColor = '#fff';
        let rankText = p.rank;
        if (p.rank === 1) { rankColor = 'var(--accent-gold)'; rankText = '🥇 ' + p.rank; }
        else if (p.rank === 2) { rankColor = '#c0c0c0'; rankText = '🥈 ' + p.rank; }
        else if (p.rank === 3) { rankColor = '#cd7f32'; rankText = '🥉 ' + p.rank; }
        
        const row = document.createElement('tr');
        row.style.borderBottom = '0.5px solid var(--border)';
        row.style.background = 'transparent';
        row.innerHTML = `
            <td style="padding:15px 10px; font-weight:700; color:${rankColor}; font-family:'Orbitron';">${rankText}</td>
            <td style="padding:15px 10px; display:flex; align-items:center; gap:10px;">
                <span style="width:30px; height:30px; border-radius:50%; background:rgba(255,69,0,0.1); border:0.5px solid var(--ff-orange); display:inline-flex; align-items:center; justify-content:center; font-weight:700; font-size:12px; color:var(--ff-orange);">${p.avatar}</span>
                <span style="font-weight:600; color:#fff;">${p.name}</span>
            </td>
            <td style="padding:15px 10px; font-size:18px;">${p.country}</td>
            <td style="padding:15px 10px; text-align:center; color:var(--accent-cyan); font-family:'Orbitron'; font-weight:600;">${p.kd}</td>
            <td style="padding:15px 10px; text-align:center; color:var(--text-primary); font-family:'Orbitron';">${p.kills}</td>
            <td style="padding:15px 10px; text-align:center; color:var(--accent-gold); font-family:'Orbitron'; font-weight:700;">${p.points}</td>
        `;
        tbody.appendChild(row);
    });
}

function switchRankingTab(category) {
    // Reset tabs colors
    ['kills', 'kd', 'victoires', 'tournois'].forEach(cat => {
        const btn = document.getElementById('tab-rank-' + cat);
        btn.style.color = 'var(--text-muted)';
        btn.style.borderBottomColor = 'transparent';
    });
    
    // Activer le bouton cliqué
    const activeBtn = document.getElementById('tab-rank-' + category);
    activeBtn.style.color = 'var(--ff-orange)';
    activeBtn.style.borderBottomColor = 'var(--ff-orange)';
    
    renderRankingTable(category);
}

// Lancement par défaut
renderRankingTable('kills');
</script>

<?php require_once __DIR__ . '/footer.php'; ?>
