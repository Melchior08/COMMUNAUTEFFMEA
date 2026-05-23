<?php
$page_title = "Défi Guild vs Guild (GvG) - FF MEA";
require_once __DIR__ . '/header.php';
$gvg_id = $_GET['id'] ?? '';
?>

<main style="max-width: 900px; margin: 0 auto; padding: 120px 20px 80px; font-family: 'Exo 2';">

    <!-- Écran de chargement -->
    <div id="gvg-loading" style="text-align: center; padding: 80px 0;">
        <h3 class="logo-font" style="font-size: 22px; color: var(--accent-cyan); margin-bottom: 20px;">Chargement du défi GvG...</h3>
        <div class="laura-writing-dot" style="display:inline-block; margin: 0 4px;"></div>
        <div class="laura-writing-dot" style="display:inline-block; margin: 0 4px;"></div>
        <div class="laura-writing-dot" style="display:inline-block; margin: 0 4px;"></div>
    </div>

    <!-- Contenu GvG -->
    <div id="gvg-content" style="display: none;">
        
        <!-- Retour -->
        <div style="margin-bottom: 25px;">
            <a href="guildes.php" style="color: var(--accent-cyan); text-decoration: none; font-size: 14px; display: inline-flex; align-items: center; gap: 6px;">
                <svg width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><line x1="19" y1="12" x2="5" y2="12"></line><polyline points="12 19 5 12 12 5"></polyline></svg>
                Retour à l'annuaire des guildes
            </a>
        </div>

        <!-- Statut du combat -->
        <div style="text-align: center; margin-bottom: 40px;">
            <div id="gvg-status-badge" class="tag" style="font-size: 14px; padding: 6px 16px; background: rgba(255,69,0,0.1); color: var(--ff-orange); font-weight:700; border: 1.5px solid var(--ff-orange); border-radius: 20px; display: inline-block;">EN ATTENTE DE RÉPONSE</div>
        </div>

        <!-- Duel Grid (Challenger vs Challenged) -->
        <div style="display: grid; grid-template-columns: 1fr auto 1fr; gap: 20px; align-items: center; margin-bottom: 50px;">
            
            <!-- Challenger -->
            <div class="card" style="text-align: center; padding: 40px 20px; border-color: var(--accent-cyan); background: rgba(0, 229, 255, 0.01);">
                <div style="width: 75px; height: 75px; border-radius: 12px; background: linear-gradient(135deg, var(--accent-cyan), #0891b2); display: flex; align-items: center; justify-content: center; font-size: 32px; font-weight: 700; color: #fff; margin: 0 auto 15px; font-family: 'Rajdhani';" id="gvg-challenger-logo">C</div>
                <h3 class="logo-font" style="font-size: 24px; color: #fff; margin: 0 0 5px;" id="gvg-challenger-nom">Guilde A</h3>
                <span class="tag" style="background: rgba(0,229,255,0.08); color: var(--accent-cyan); font-size: 11px;">CHALLENGER</span>
            </div>

            <!-- VS -->
            <div style="text-align: center;">
                <span class="logo-font" style="font-size: 40px; font-weight: 800; color: var(--ff-orange); text-shadow: var(--glow-orange); display: block; margin-bottom: 5px;">VS</span>
                <span style="font-size: 12px; color: var(--text-muted); text-transform: uppercase;" id="gvg-format-mode">4v4 · CLASH SQUAD</span>
            </div>

            <!-- Challenged -->
            <div class="card" style="text-align: center; padding: 40px 20px; border-color: var(--ff-orange); background: rgba(255, 69, 0, 0.01);">
                <div style="width: 75px; height: 75px; border-radius: 12px; background: linear-gradient(135deg, var(--ff-orange), var(--ff-orange2)); display: flex; align-items: center; justify-content: center; font-size: 32px; font-weight: 700; color: #fff; margin: 0 auto 15px; font-family: 'Rajdhani';" id="gvg-challenged-logo">A</div>
                <h3 class="logo-font" style="font-size: 24px; color: #fff; margin: 0 0 5px;" id="gvg-challenged-nom">Guilde B</h3>
                <span class="tag" style="background: rgba(255,69,0,0.08); color: var(--ff-orange); font-size: 11px;">ADVERSAIRE</span>
            </div>

        </div>

        <!-- Détails et Enjeux -->
        <div style="display: grid; grid-template-columns: 2fr 1fr; gap: 30px; align-items: start;">
            
            <div style="display: flex; flex-direction: column; gap: 30px;">
                <!-- Infos du Match -->
                <div class="card">
                    <h4 class="logo-font" style="color: #fff; font-size: 20px; margin-bottom: 20px;">📅 DÉTAILS DE LA RENCONTRE</h4>
                    <div style="display: flex; flex-direction: column; gap: 12px; font-size: 14px;">
                        <div style="display: flex; justify-content: space-between;">
                            <span style="color: var(--text-muted);">Date & Heure :</span>
                            <strong style="color: #fff;" id="gvg-datetime">28/05/2026 à 18:00</strong>
                        </div>
                        <div style="display: flex; justify-content: space-between;">
                            <span style="color: var(--text-muted);">Mode de jeu :</span>
                            <strong style="color: #fff;" id="gvg-game-mode">Clash Squad (Custom Room)</strong>
                        </div>
                        <div style="display: flex; justify-content: space-between;">
                            <span style="color: var(--text-muted);">Enjeu :</span>
                            <strong style="color: var(--accent-gold);" id="gvg-prize-pool">50 Points communauté (Gagnant)</strong>
                        </div>
                    </div>

                    <div style="background: rgba(255,255,255,0.02); border-left: 3px solid var(--ff-orange); padding: 15px; border-radius: 4px; margin-top: 25px;">
                        <span style="font-size: 10px; color: var(--text-muted); text-transform: uppercase; display: block; margin-bottom: 6px;">Message de provocation du challenger</span>
                        <p style="color: #fff; font-style: italic; margin: 0; font-size: 13px;" id="gvg-provoc-message">"On vous attend, venez si vous avez le courage 🔥"</p>
                    </div>
                </div>

                <!-- Proposition de contre-proposition active -->
                <div class="card" id="counter-offer-box" style="display: none; border-color: var(--accent-gold); background: rgba(255, 215, 0, 0.01);">
                    <h4 class="logo-font" style="color: var(--accent-gold); font-size: 18px; margin-bottom: 10px;">⏳ CONTRE-PROPOSITION PROPOSÉE</h4>
                    <p style="color: var(--text-muted); font-size: 13px; margin-bottom: 15px;">Une date/heure alternative a été proposée pour ce duel :</p>
                    <div style="background: rgba(0,0,0,0.2); padding: 12px; border-radius: 6px; font-size: 14px; margin-bottom: 20px;">
                        📅 Nouvelle date : <strong id="counter-offer-datetime" style="color:#fff;">-</strong>
                    </div>
                    <div id="counter-offer-actions" style="display: none; gap: 15px;">
                        <button onclick="respondToCounterOffer(true)" class="btn btn-primary" style="flex:1;">Accepter la date</button>
                        <button onclick="respondToCounterOffer(false)" class="btn btn-danger" style="flex:1;">Refuser la date</button>
                    </div>
                </div>

                <!-- Formulaire de Saisie de Score Post-Match -->
                <div class="card" id="score-input-box" style="display: none; border-color: var(--accent-green);">
                    <h4 class="logo-font" style="color: var(--accent-green); font-size: 20px; margin-bottom: 12px;">🏆 DÉCLARER LES RÉSULTATS</h4>
                    <p style="color: var(--text-muted); font-size: 12px; margin-bottom: 20px; line-height: 1.4;">
                        Le match est terminé ? Entrez les scores de chaque guilde. Les scores doivent être validés par la guilde adverse ou par un modérateur.
                    </p>
                    <form onsubmit="submitMatchScore(event)" style="display: grid; grid-template-columns: 1fr 1fr; gap: 15px; align-items: end;">
                        <div class="form-group" style="margin:0;">
                            <label class="form-label" id="label-score-challenger">Score Guilde A</label>
                            <input type="number" id="score-challenger" class="form-control" min="0" required placeholder="ex: 7">
                        </div>
                        <div class="form-group" style="margin:0;">
                            <label class="form-label" id="label-score-challenged">Score Guilde B</label>
                            <input type="number" id="score-challenged" class="form-control" min="0" required placeholder="ex: 5">
                        </div>
                        <button type="submit" class="btn btn-primary" style="grid-column: 1/-1; margin-top: 10px; height: 38px;">Enregistrer le Score</button>
                    </form>
                </div>
            </div>

            <!-- Sidebar Actions -->
            <div style="display: flex; flex-direction: column; gap: 20px;">
                
                <!-- Actions d'Acceptation (Challenged Only) -->
                <div class="card" id="challenged-actions-card" style="display: none;">
                    <h4 class="logo-font" style="color: #fff; font-size: 16px; margin-bottom: 15px;">⚔️ RÉPONDRE AU DÉFI</h4>
                    <div style="display: flex; flex-direction: column; gap: 12px;">
                        <button onclick="respondToGvg('accepte')" class="btn btn-primary" style="background: linear-gradient(135deg, var(--accent-green), #059669); border:none; width: 100%;">Accepter le GvG</button>
                        <button onclick="respondToGvg('refuse')" class="btn btn-danger" style="width: 100%;">Refuser le Défi</button>
                        <button onclick="showCounterOfferForm(true)" class="btn btn-ghost" style="border-color: var(--accent-gold); color: var(--accent-gold); width: 100%;">Proposer une date</button>
                    </div>

                    <!-- Formulaire contre-proposition -->
                    <div id="counter-offer-form" style="display: none; margin-top: 20px; border-top: 0.5px solid var(--border); padding-top: 15px;">
                        <h5 style="color:#fff; font-size:12px; margin-bottom:12px;">PROPOSER UNE AUTRE DATE</h5>
                        <div class="form-group">
                            <label class="form-label" style="font-size:11px;">Nouvelle Date</label>
                            <input type="date" id="counter-date" class="form-control" required style="color-scheme: dark;">
                        </div>
                        <div class="form-group">
                            <label class="form-label" style="font-size:11px;">Nouvelle Heure</label>
                            <input type="time" id="counter-time" class="form-control" required style="color-scheme: dark;">
                        </div>
                        <button onclick="submitCounterOffer()" class="btn btn-primary" style="width:100%; font-size:12px; padding:8px 0; margin-top:10px;">Proposer la date</button>
                    </div>
                </div>

                <!-- Partager le défi -->
                <div class="card">
                    <h4 class="logo-font" style="color: #fff; font-size: 16px; margin-bottom: 12px;">🔗 PARTAGER</h4>
                    <p style="color: var(--text-muted); font-size: 12px; line-height: 1.4; margin-bottom: 15px;">Partagez ce défi GvG directement avec les chefs de la guilde adverse sur WhatsApp.</p>
                    <a id="share-whatsapp-btn" href="#" target="_blank" class="btn btn-primary" style="background: #25d366; border: none; width: 100%; text-decoration: none; text-align: center; font-size: 13px; display: inline-flex; align-items: center; justify-content: center; gap: 8px;">
                        <svg width="16" height="16" viewBox="0 0 24 24" fill="currentColor"><path d="M.057 24l1.687-6.163c-1.041-1.804-1.588-3.849-1.587-5.946C.06 5.348 5.397.01 12.008.01c3.202.001 6.212 1.246 8.477 3.514 2.266 2.268 3.507 5.28 3.505 8.484-.004 6.657-5.34 11.997-11.953 11.997-2.005-.001-3.973-.503-5.73-1.455L0 24zm6.59-4.846c1.6.95 3.188 1.449 4.725 1.451 5.432.002 9.851-4.417 9.854-9.855.002-2.63-1.023-5.103-2.883-6.967-1.859-1.862-4.327-2.887-6.963-2.889-5.439 0-9.859 4.417-9.863 9.858-.002 1.637.472 3.239 1.369 4.646L1.87 22.09l4.777-1.258z"/></svg>
                        Partager WhatsApp
                    </a>
                </div>

            </div>

        </div>

    </div>

</main>

<script>
let currentGvgId = "<?php echo htmlspecialchars($gvg_id); ?>";
let gvgData = null;

document.addEventListener("DOMContentLoaded", function() {
    setTimeout(() => {
        if (!auth) return;
        
        auth.onAuthStateChanged(user => {
            if (user) {
                if (currentGvgId) {
                    loadGvgChallengeDetails(currentGvgId);
                } else {
                    alert("Défi manquant.");
                    window.location.href = 'guildes.php';
                }
            } else {
                alert("🔒 Veuillez vous connecter pour accéder au duel GvG.");
                window.location.href = 'index.php';
            }
        });
    }, 1000);
});

function loadGvgChallengeDetails(id) {
    db.collection('gvg').doc(id).onSnapshot(doc => {
        if (!doc.exists) {
            alert("Ce défi n'existe plus.");
            window.location.href = 'guildes.php';
            return;
        }

        gvgData = doc.data();

        // Cacher chargement, afficher contenu
        document.getElementById('gvg-loading').style.display = 'none';
        document.getElementById('gvg-content').style.display = 'block';

        // Logos et pseudos
        document.getElementById('gvg-challenger-nom').innerText = gvgData.challengerGuildeNom;
        document.getElementById('gvg-challenged-nom').innerText = gvgData.challengedGuildeNom;
        
        document.getElementById('gvg-challenger-logo').innerText = gvgData.challengerGuildeNom.split(' ').map(w => w.charAt(0)).join('').substring(0, 2).toUpperCase();
        document.getElementById('gvg-challenged-logo').innerText = gvgData.challengedGuildeNom.split(' ').map(w => w.charAt(0)).join('').substring(0, 2).toUpperCase();

        document.getElementById('gvg-format-mode').innerText = `${gvgData.format} · ${gvgData.mode}`;
        document.getElementById('gvg-datetime').innerText = `${gvgData.date} à ${gvgData.heure}`;
        document.getElementById('gvg-game-mode').innerText = `${gvgData.mode} (${gvgData.format})`;
        document.getElementById('gvg-prize-pool').innerText = gvgData.enjeu;
        document.getElementById('gvg-provoc-message').innerText = `"${gvgData.message || 'Honneur aux braves !'}"`;

        // Libellés scores
        document.getElementById('label-score-challenger').innerText = `Score ${gvgData.challengerGuildeNom}`;
        document.getElementById('label-score-challenged').innerText = `Score ${gvgData.challengedGuildeNom}`;

        // Statut Badge
        const statusBadge = document.getElementById('gvg-status-badge');
        statusBadge.className = 'tag';
        if (gvgData.statut === 'en_attente') {
            statusBadge.innerText = "EN ATTENTE DE RÉPONSE";
            statusBadge.style.borderColor = 'var(--ff-orange)';
            statusBadge.style.color = 'var(--ff-orange)';
            statusBadge.style.background = 'rgba(255, 69, 0, 0.05)';
        } else if (gvgData.statut === 'accepte') {
            statusBadge.innerText = "GVG ACCEPTE - COMBAT EN COURS";
            statusBadge.style.borderColor = 'var(--accent-green)';
            statusBadge.style.color = 'var(--accent-green)';
            statusBadge.style.background = 'rgba(16, 185, 129, 0.05)';
        } else if (gvgData.statut === 'refuse') {
            statusBadge.innerText = "DÉFI REFUSE";
            statusBadge.style.borderColor = '#ef4444';
            statusBadge.style.color = '#ef4444';
            statusBadge.style.background = 'rgba(239, 68, 68, 0.05)';
        } else if (gvgData.statut === 'termine') {
            statusBadge.innerText = "DÉFI TERMINÉ";
            statusBadge.style.borderColor = 'var(--accent-gold)';
            statusBadge.style.color = 'var(--accent-gold)';
            statusBadge.style.background = 'rgba(255, 215, 0, 0.05)';
        } else if (gvgData.statut === 'score_propose') {
            statusBadge.innerText = "SCORE EN ATTENTE DE VALIDATION ADMIN";
            statusBadge.style.borderColor = 'var(--accent-cyan)';
            statusBadge.style.color = 'var(--accent-cyan)';
            statusBadge.style.background = 'rgba(0, 229, 255, 0.05)';
        }

        // WhatsApp share button text
        const shareText = `⚔️ La guilde ${gvgData.challengerGuildeNom} vous défie en GVG ! Format : ${gvgData.format} · Date : ${gvgData.date} · Mode : ${gvgData.mode}. Répondez sur : ${window.location.href}`;
        document.getElementById('share-whatsapp-btn').href = `https://wa.me/?text=${encodeURIComponent(shareText)}`;

        // Gérer visibilité des actions pour la guilde adverse
        document.getElementById('challenged-actions-card').style.display = 'none';
        document.getElementById('score-input-box').style.display = 'none';
        
        // Vérifier si le user connecté est chef/officier de la guilde adverse (challenged)
        if (currentUser) {
            db.collection('users').doc(currentUser.uid).get().then(uDoc => {
                if (uDoc.exists) {
                    const uData = uDoc.data();
                    
                    // Saisie score visible si accepté par les chefs des deux guildes
                    if (gvgData.statut === 'accepte') {
                        if (uData.guilde === gvgData.challengerGuildeId || uData.guilde === gvgData.challengedGuildeId) {
                            document.getElementById('score-input-box').style.display = 'block';
                        }
                    }

                    // Boutons de décision visibles uniquement pour la guilde défiée (challenged)
                    if (gvgData.statut === 'en_attente' && uData.guilde === gvgData.challengedGuildeId) {
                        db.collection('guildes').doc(gvgData.challengedGuildeId).get().then(gDoc => {
                            if (gDoc.exists) {
                                const myGuild = gDoc.data();
                                const isLeaderOrOfficer = myGuild.createdBy === currentUser.uid || (myGuild.membres && myGuild.membres.some(m => m.uid === currentUser.uid && ['chef', 'officier'].includes(m.role)));
                                
                                if (isLeaderOrOfficer) {
                                    document.getElementById('challenged-actions-card').style.display = 'block';
                                }
                            }
                        });
                    }
                }
            });
        }

        // Contre-proposition affichage
        const counterBox = document.getElementById('counter-offer-box');
        if (gvgData.counterOffer) {
            counterBox.style.display = 'block';
            document.getElementById('counter-offer-datetime').innerText = `${gvgData.counterOffer.date} à ${gvgData.counterOffer.heure}`;
            
            // Actions de contre-proposition visibles au challenger d'origine
            db.collection('users').doc(currentUser.uid).get().then(uDoc => {
                if (uDoc.exists && uDoc.data().guilde === gvgData.challengerGuildeId) {
                    document.getElementById('counter-offer-actions').style.display = 'flex';
                }
            });
        } else {
            counterBox.style.display = 'none';
        }
    });
}

function respondToGvg(statut) {
    if (!currentGvgId) return;
    
    db.collection('gvg').doc(currentGvgId).update({
        statut: statut,
        counterOffer: null // Supprimer contre-proposition
    }).then(() => {
        // Notifier le challenger d'origine
        const prefix = statut === 'accepte' ? '⚔️ Défi GvG Accepté !' : '🔴 Défi GvG Refusé';
        const msg = statut === 'accepte' 
            ? `La guilde ${gvgData.challengedGuildeNom} a accepté votre défi GvG ! Préparez vos joueurs.`
            : `La guilde ${gvgData.challengedGuildeNom} a refusé votre défi GvG.`;
        
        db.collection('guildes').doc(gvgData.challengerGuildeId).get().then(challengerGuildDoc => {
            if (challengerGuildDoc.exists) {
                const challengerGuild = challengerGuildDoc.data();
                const challengerLeaderUid = challengerGuild.createdBy;
                
                if (challengerLeaderUid) {
                    db.collection('notifications').add({
                        userId: challengerLeaderUid,
                        title: prefix,
                        message: msg,
                        type: statut === 'accepte' ? 'TOURNOI' : 'ALERTE',
                        link: `gvg.php?id=${currentGvgId}`,
                        read: false,
                        createdAt: firebase.firestore.FieldValue.serverTimestamp()
                    });
                    
                    // Email
                    db.collection('users').doc(challengerLeaderUid).get().then(leaderDoc => {
                        if (leaderDoc.exists) {
                            const leader = leaderDoc.data();
                            if (leader.email && leader.emailNotifs !== false) {
                                fetch('api/send-email.php', {
                                    method: 'POST',
                                    headers: { 'Content-Type': 'application/x-www-form-urlencoded' },
                                    body: `email=${encodeURIComponent(leader.email)}&pseudo=${encodeURIComponent(leader.pseudo || '')}&type=admin_broadcast&title=${encodeURIComponent(prefix)}&message=${encodeURIComponent(msg)}&link=${encodeURIComponent(`gvg.php?id=${currentGvgId}`)}`
                                });
                            }
                        }
                    });
                }
            }
        });
        
        alert("Votre réponse a été enregistrée avec succès !");
    });
}

function showCounterOfferForm(show) {
    document.getElementById('counter-offer-form').style.display = show ? 'block' : 'none';
}

function submitCounterOffer() {
    const cDate = document.getElementById('counter-date').value;
    const cTime = document.getElementById('counter-time').value;
    
    if (!cDate || !cTime) {
        alert("Saisissez une date et heure valides.");
        return;
    }
    
    db.collection('gvg').doc(currentGvgId).update({
        counterOffer: {
            date: cDate,
            heure: cTime,
            proposedBy: currentUser.uid
        }
    }).then(() => {
        // Notifier le challenger d'origine
        db.collection('guildes').doc(gvgData.challengerGuildeId).get().then(challengerGuildDoc => {
            if (challengerGuildDoc.exists) {
                const leaderUid = challengerGuildDoc.data().createdBy;
                if (leaderUid) {
                    db.collection('notifications').add({
                        userId: leaderUid,
                        title: "⏳ GvG Contre-proposition",
                        message: `La guilde ${gvgData.challengedGuildeNom} propose une autre date pour le duel : ${cDate} à ${cTime}.`,
                        type: 'TOURNOI',
                        link: `gvg.php?id=${currentGvgId}`,
                        read: false,
                        createdAt: firebase.firestore.FieldValue.serverTimestamp()
                    });
                }
            }
        });
        
        alert("Contre-proposition soumise ! Le challenger a été notifié.");
        showCounterOfferForm(false);
    });
}

function respondToCounterOffer(accept) {
    if (accept) {
        // Mettre à jour date/heure d'origine et statut
        db.collection('gvg').doc(currentGvgId).update({
            date: gvgData.counterOffer.date,
            heure: gvgData.counterOffer.heure,
            statut: 'accepte',
            counterOffer: null
        }).then(() => {
            alert("Contre-proposition acceptée ! Le match GvG est maintenant officiel.");
            
            // Notifier le leader challenged de l'acceptation
            db.collection('guildes').doc(gvgData.challengedGuildeId).get().then(gDoc => {
                if (gDoc.exists) {
                    const leaderUid = gDoc.data().createdBy;
                    if (leaderUid) {
                        db.collection('notifications').add({
                            userId: leaderUid,
                            title: "⚔️ GvG Date validée !",
                            message: `La guilde ${gvgData.challengerGuildeNom} a validé votre contre-proposition. Le match commencera le ${gvgData.counterOffer.date} à ${gvgData.counterOffer.heure}.`,
                            type: 'TOURNOI',
                            link: `gvg.php?id=${currentGvgId}`,
                            read: false,
                            createdAt: firebase.firestore.FieldValue.serverTimestamp()
                        });
                    }
                }
            });
        });
    } else {
        // Supprimer contre-proposition uniquement
        db.collection('gvg').doc(currentGvgId).update({
            counterOffer: null
        }).then(() => {
            alert("Contre-proposition refusée.");
        });
    }
}

function submitMatchScore(e) {
    e.preventDefault();
    const scoreChallenger = parseInt(document.getElementById('score-challenger').value);
    const scoreChallenged = parseInt(document.getElementById('score-challenged').value);
    
    db.collection('gvg').doc(currentGvgId).update({
        statut: 'score_propose',
        scorePropose: {
            challengerScore: scoreChallenger,
            challengedScore: scoreChallenged,
            submittedBy: currentUser.uid,
            submittedAt: new Date().toLocaleDateString()
        }
    }).then(() => {
        // Signaler aux administrateurs pour validation
        db.collection('signalements').add({
            type: 'validation_gvg',
            description: `Le match GvG [${gvgData.challengerGuildeNom} vs ${gvgData.challengedGuildeNom}] est terminé. Score déclaré: ${scoreChallenger} - ${scoreChallenged}. Veuillez valider en BDD.`,
            plaignantId: currentUser.uid,
            sujetId: currentGvgId,
            statut: 'NOUVEAU',
            notesAdmin: '',
            createdAt: firebase.firestore.FieldValue.serverTimestamp()
        }).then(() => {
            alert("🏆 Score enregistré et soumis à validation des modérateurs !");
        });
    });
}
</script>

<?php require_once __DIR__ . '/footer.php'; ?>
