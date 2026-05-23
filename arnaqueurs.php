<?php
$page_title = "Blacklist Officielle - Arnaqueurs FF";
require_once __DIR__ . '/header.php';
?>

<main style="max-width: 1200px; margin: 0 auto; padding: 120px 20px 80px; font-family: 'Exo 2';">

    <!-- Bannière Rouge Liste Noire -->
    <div style="background: rgba(239, 68, 68, 0.1); border: 1.5px solid #ef4444; border-radius: 8px; padding: 20px 25px; margin-bottom: 40px; display: flex; align-items: center; gap: 15px;" class="fade-in">
        <div style="color: #ef4444; filter: drop-shadow(0 0 5px rgba(239,68,68,0.4)); flex-shrink: 0;">
            <svg width="32" height="32" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><path d="M10.29 3.86L1.82 18a2 2 0 0 0 1.71 3h16.94a2 2 0 0 0 1.71-3L13.71 3.86a2 2 0 0 0-3.42 0z"></path><line x1="12" y1="9" x2="12" y2="13"></line><line x1="12" y1="17" x2="12.01" y2="17"></line></svg>
        </div>
        <div>
            <h3 class="logo-font" style="font-size: 20px; color: #fff; text-transform: uppercase;">🚫 LISTE NOIRE OFFICIELLE</h3>
            <p style="color: var(--text-muted); font-size: 13px; margin-top: 3px; line-height: 1.5;">Chaque signalement envoyé par la communauté fait l'objet d'une enquête rigoureuse de notre équipe de modération. Les fausses accusations pour nuire à un joueur sont sévèrement sanctionnées.</p>
        </div>
    </div>

    <!-- Moteur de Recherche Blacklist -->
    <div class="card" style="padding: 20px; margin-bottom: 30px; background: var(--bg-card); display: flex; gap: 15px; align-items: center;">
        <svg width="20" height="20" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" style="color: var(--text-muted);"><circle cx="11" cy="11" r="8"></circle><line x1="21" y1="21" x2="16.65" y2="16.65"></line></svg>
        <input type="text" id="blacklist-search" onkeyup="handleBlacklistSearch(this.value)" class="form-control" placeholder="Rechercher par Pseudo en jeu ou par ID Free Fire (10 chiffres)..." style="background: var(--bg-primary); border-color: var(--border); padding: 12px; font-size: 15px;">
    </div>

    <!-- TABLEAU BLACKLIST -->
    <div class="card fade-in" style="padding: 10px; background: var(--bg-card); overflow-x: auto; margin-bottom: 50px;">
        <table class="responsive-table" style="width: 100%; border-collapse: collapse; font-size: 14px; text-align: left;">
            <thead>
                <tr style="border-bottom: 0.5px solid var(--border); color: var(--text-muted);">
                    <th style="padding: 15px 12px;">Pseudo Arnaqueur</th>
                    <th style="padding: 15px 12px;">ID Joueur FF</th>
                    <th style="padding: 15px 12px;">Type d'Arnaque</th>
                    <th class="hide-tablet" style="padding: 15px 12px;">Date Signalement</th>
                    <th style="padding: 15px 12px; text-align: center;">Preuves Screenshots</th>
                    <th style="padding: 15px 12px; text-align: center;">Statut validation</th>
                </tr>
            </thead>
            <tbody id="blacklist-table-body">
                <!-- Chargé dynamiquement par JS -->
                <tr>
                    <td colspan="6" style="text-align:center; padding:30px; color:var(--text-muted);">
                        <div class="laura-writing-dot" style="display:inline-block; margin:0 3px;"></div>
                        <div class="laura-writing-dot" style="display:inline-block; margin:0 3px;"></div>
                        <div class="laura-writing-dot" style="display:inline-block; margin:0 3px;"></div>
                    </td>
                </tr>
            </tbody>
        </table>
    </div>

    <!-- FORMULAIRE SIGNALER UN FRAUDEUR -->
    <section class="card fade-in" style="max-width: 750px; margin: 0 auto; background: var(--bg-card2); border-color: rgba(239, 68, 68, 0.25); padding: 40px 30px;">
        <div style="text-align: center; margin-bottom: 30px;">
            <h3 class="logo-font" style="font-size: 26px; color: #ef4444; display:flex; align-items:center; justify-content:center; gap:8px;">
                <svg width="24" height="24" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><path d="M10.29 3.86L1.82 18a2 2 0 0 0 1.71 3h16.94a2 2 0 0 0 1.71-3L13.71 3.86a2 2 0 0 0-3.42 0z"></path></svg>
                SIGNALER UN ARNAQUEUR / VOL
            </h3>
            <p style="color: var(--text-muted); font-size: 13px; margin-top: 5px;">Aidez à protéger les autres joueurs en signalant tout comportement frauduleux constaté.</p>
        </div>

        <form id="scam-report-form" onsubmit="handleScamReportSubmit(event)">
            
            <div style="display: grid; grid-template-columns: 1fr 1fr; gap: 15px;">
                <div class="form-group">
                    <label class="form-label">Pseudo du fraudeur (en jeu)</label>
                    <input type="text" id="scam-pseudo" class="form-control" required placeholder="ex: FF_ARNAQ_99">
                </div>
                <div class="form-group">
                    <label class="form-label">ID Free Fire du fraudeur (obligatoire)</label>
                    <input type="text" id="scam-idff" class="form-control" required placeholder="ex: 9876543210">
                </div>
            </div>

            <div style="display: grid; grid-template-columns: 1fr 1fr; gap: 15px;">
                <div class="form-group">
                    <label class="form-label">Type d'arnaque</label>
                    <select id="scam-type" class="form-control" style="background: var(--bg-card);" required>
                        <option value="Vol de compte">Vol de compte Garena</option>
                        <option value="Faux Vendeur">Faux Vendeur de diamants</option>
                        <option value="Non-Paiement">Non-Paiement de transaction</option>
                        <option value="Hacks / Triche">Triche / Hack de points</option>
                    </select>
                </div>
                <div class="form-group">
                    <label class="form-label">Lien preuve d'arnaque (Screenshot discussion, reçu...)</label>
                    <input type="url" id="scam-proof" class="form-control" required placeholder="https://imgbb.com/ma-preuve">
                </div>
            </div>

            <div class="form-group">
                <label class="form-label">Description précise du déroulement des faits</label>
                <textarea id="scam-desc" class="form-control" rows="4" required placeholder="Expliquez comment la fraude s'est déroulée, le moyen de paiement utilisé..."></textarea>
            </div>

            <div style="display: grid; grid-template-columns: 1fr 1fr; gap: 15px; border-top: 0.5px solid var(--border); padding-top: 20px; margin-top: 20px;">
                <div class="form-group">
                    <label class="form-label">Votre pseudo Free Fire (Vérification anti-abus)</label>
                    <input type="text" id="reporter-pseudo" class="form-control" required placeholder="Votre pseudo">
                </div>
                <div class="form-group">
                    <label class="form-label">Votre ID Free Fire (Vérification anti-abus)</label>
                    <input type="text" id="reporter-idff" class="form-control" required placeholder="Votre ID">
                </div>
            </div>

            <button type="submit" class="btn btn-primary" style="width: 100%; margin-top: 15px; background:linear-gradient(135deg, #ef4444, #dc2626); box-shadow:none;">Envoyer le Signalement</button>
        </form>
    </section>

</main>

<script>
// Mock data de fallback pour la liste noire
const fallbackScammers = [
    { id: 'sc1', pseudo: 'FF_HAX_GOD', idFF: '9988776655', typeArnaque: 'Hacks / Triche', description: 'Utilise des auto-aims et des hacks de texture pour tricher en tournoi de guilde.', proofUrl: 'https://images.unsplash.com', signalePar: 'DZ_WASSIM', statut: 'CONFIRMÉ', dateStr: '15/05/2026' },
    { id: 'sc2', pseudo: 'DIAMOND_FREE_GIFT', idFF: '1122334455', typeArnaque: 'Faux Vendeur', description: 'Propose des recharges de diamants gratuites puis vole le compte lors du transfert du code.', proofUrl: 'https://images.unsplash.com', signalePar: 'MA_GHOST', statut: 'CONFIRMÉ', dateStr: '12/05/2026' },
    { id: 'sc3', pseudo: 'Chef_Viper_Scam', idFF: '5566778899', typeArnaque: 'Vol de compte', description: 'A convaincu la victime d\'échanger sa guilde contre un compte puis a changé les mots de passe.', proofUrl: 'https://images.unsplash.com', signalePar: 'CI_KIRA', statut: 'CONFIRMÉ', dateStr: '08/05/2026' },
    { id: 'sc4', pseudo: 'DZ_SELLER_FAKE', idFF: '4455667788', typeArnaque: 'Non-Paiement', description: 'A bloqué l\'acheteur sur WhatsApp après avoir reçu le virement Wave.', proofUrl: 'https://images.unsplash.com', signalePar: 'TN_PHOENIX', statut: 'EN VÉRIFICATION', dateStr: '22/05/2026' }
];

let allScammers = [];
let searchQuery = '';

document.addEventListener("DOMContentLoaded", function() {
    setTimeout(() => {
        if (db) {
            loadBlacklistDatabase();
        }
    }, 1000);
});

function loadBlacklistDatabase() {
    db.collection('arnaqueurs').orderBy('createdAt', 'desc').onSnapshot(snapshot => {
        allScammers = [];
        if (snapshot.empty) {
            // Seeder Firestore
            fallbackScammers.forEach(s => {
                db.collection('arnaqueurs').doc(s.id).set({
                    ...s,
                    createdAt: firebase.firestore.FieldValue.serverTimestamp()
                });
            });
            return;
        }

        snapshot.forEach(doc => {
            allScammers.push({ id: doc.id, ...doc.data() });
        });

        applyBlacklistFilters();
    });
}

function handleBlacklistSearch(val) {
    searchQuery = val;
    applyBlacklistFilters();
}

function applyBlacklistFilters() {
    const tbody = document.getElementById('blacklist-table-body');
    tbody.innerHTML = '';

    let filtered = [...allScammers];

    if (searchQuery.trim().length > 0) {
        filtered = filtered.filter(s => 
            s.pseudo.toLowerCase().includes(searchQuery.toLowerCase()) || 
            s.idFF.includes(searchQuery)
        );
    }

    if (filtered.length === 0) {
        tbody.innerHTML = '<tr><td colspan="6" style="text-align:center; padding:30px; color:var(--text-muted);">Aucun fraudeur correspondant dans la liste noire.</td></tr>';
        return;
    }

    filtered.forEach(s => {
        let tagClass = 'tag-new'; // vert par défaut
        if (s.statut === 'CONFIRMÉ') tagClass = 'tag-live'; // rouge
        else if (s.statut === 'EN VÉRIFICATION') tagClass = 'tag-gold'; // orange/jaune

        const row = document.createElement('tr');
        row.style.borderBottom = '0.5px solid var(--border)';
        row.style.background = 'transparent';
        row.innerHTML = `
            <td data-label="Pseudo Arnaqueur" style="padding:15px 12px; font-weight:700; color:#fff;">🚫 ${s.pseudo}</td>
            <td data-label="ID Joueur FF" style="padding:15px 12px; font-family:'Orbitron'; font-size:13px; color:var(--text-muted);">${s.idFF}</td>
            <td data-label="Type d'Arnaque" style="padding:15px 12px;"><span class="tag tag-live" style="background:rgba(239,68,68,0.08); color:#ef4444; border-color:rgba(239,68,68,0.2);">${s.typeArnaque}</span></td>
            <td class="hide-tablet" data-label="Date Signalement" style="padding:15px 12px; font-size:13px; color:var(--text-muted);">${s.dateStr || 'Récemment'}</td>
            <td data-label="Preuves Screenshots" style="padding:15px 12px; text-align:center;">
                <a href="${s.proofUrl}" target="_blank" style="color:var(--accent-cyan); text-decoration:none; display:inline-flex; align-items:center; gap:4px; font-size:12px;">
                    <svg width="14" height="14" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><path d="M10 13a5 5 0 0 0 7.54.54l3-3a5 5 0 0 0-7.07-7.07l-1.72 1.71"></path><path d="M14 11a5 5 0 0 0-7.54-.54l-3 3a5 5 0 0 0 7.07 7.07l1.71-1.71"></path></svg>
                    Voir Screenshot
                </a>
            </td>
            <td data-label="Statut validation" style="padding:15px 12px; text-align:center;"><span class="tag ${tagClass}">${s.statut}</span></td>
        `;
        tbody.appendChild(row);
    });
}

function handleScamReportSubmit(e) {
    e.preventDefault();
    if (!currentUser) {
        alert("🔒 Vous devez d'abord vous connecter pour signaler une fraude.");
        openAuthModal('login');
        return;
    }

    const pseudo = document.getElementById('scam-pseudo').value;
    const idFF = document.getElementById('scam-idff').value;
    const type = document.getElementById('scam-type').value;
    const proof = document.getElementById('scam-proof').value;
    const desc = document.getElementById('scam-desc').value;
    
    const reporterPseudo = document.getElementById('reporter-pseudo').value;
    const reporterIdFF = document.getElementById('reporter-idff').value;

    db.collection('arnaqueurs').add({
        pseudo: pseudo,
        idFF: idFF,
        typeArnaque: type,
        description: desc,
        proofUrl: proof,
        signalePar: reporterPseudo,
        statut: 'EN VÉRIFICATION', // Requiert modération admin !
        dateStr: new Date().toLocaleDateString(),
        reporterId: currentUser.uid,
        createdAt: firebase.firestore.FieldValue.serverTimestamp()
    }).then(() => {
        
        // Ajouter +5 points de communauté pour signalement de fraude utile
        db.collection('users').doc(currentUser.uid).update({
            points: firebase.firestore.FieldValue.increment(5)
        });

        // Alerte plainte de modération
        db.collection('signalements').add({
            type: 'signalement_arnaqueur',
            description: `Nouveau signalement d'arnaque visant ${pseudo} (ID: ${idFF}, Preuve: ${proof}). Plaignant: ${reporterPseudo} (ID: ${reporterIdFF}).`,
            plaignantId: currentUser.uid,
            sujetId: pseudo,
            statut: 'NOUVEAU',
            notesAdmin: '',
            createdAt: firebase.firestore.FieldValue.serverTimestamp()
        });

        // Envoyer une notification Firestore à la victime
        db.collection('notifications').add({
            userId: currentUser.uid,
            title: "🚫 Signalement reçu",
            message: `Votre signalement visant '${pseudo}' a bien été enregistré. Merci d'aider à sécuriser le serveur ! +5 Pts ajoutés.`,
            read: false,
            createdAt: firebase.firestore.FieldValue.serverTimestamp()
        });

        alert("🎉 Votre signalement a été envoyé avec succès à l'équipe de modération. Merci de votre contribution !");
        document.getElementById('scam-report-form').reset();
    });
}
</script>

<?php require_once __DIR__ . '/footer.php'; ?>
