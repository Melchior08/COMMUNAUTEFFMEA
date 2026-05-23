<?php
$page_title = "Marketplace Vendeurs - FF MEA";
require_once __DIR__ . '/header.php';
?>

<main style="max-width: 1200px; margin: 0 auto; padding: 120px 20px 80px; font-family: 'Exo 2';">

    <!-- Bannière Warning Rouge -->
    <div style="background: rgba(239, 68, 68, 0.1); border: 1px solid #ef4444; color: #ef4444; border-radius: 8px; padding: 15px 20px; display: flex; align-items: center; gap: 12px; font-size: 14px; font-weight: 600; line-height: 1.5; margin-bottom: 40px;" class="fade-in">
        <svg width="24" height="24" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" style="flex-shrink:0;"><path d="M10.29 3.86L1.82 18a2 2 0 0 0 1.71 3h16.94a2 2 0 0 0 1.71-3L13.71 3.86a2 2 0 0 0-3.42 0z"></path><line x1="12" y1="9" x2="12" y2="13"></line><line x1="12" y1="17" x2="12.01" y2="17"></line></svg>
        <span>⚠️ ATTENTION : N'achetez jamais auprès d'un vendeur non certifié. La communauté ne pourra pas vous indemniser ou vous aider en cas de litige en dehors de notre réseau agréé.</span>
    </div>

    <!-- En-tête Page -->
    <div style="text-align: center; margin-bottom: 50px;">
        <h1 style="font-size: 40px; color: #fff; text-transform: uppercase;">💎 MARKETPLACE SURVEILLÉ</h1>
        <p style="color: var(--text-muted); font-size: 15px; margin-top: 5px;">Achetez des recharges de diamants et des comptes certifiés en toute sécurité.</p>
        <div style="width: 60px; height: 3px; background: var(--ff-orange); margin: 15px auto 0; border-radius: 2px;"></div>
    </div>

    <!-- FILTRES & CONFIGURATIONS -->
    <div class="card" style="padding: 20px; margin-bottom: 40px; background: var(--bg-card); display: flex; flex-wrap: wrap; gap: 20px; align-items: center; justify-content: space-between;">
        
        <!-- Tabs Service -->
        <div style="display: flex; background: var(--bg-primary); border-radius: 8px; padding: 4px; border: 0.5px solid var(--border); flex-wrap: wrap;">
            <button onclick="setMarketTab('all')" id="tab-mk-all" class="btn" style="padding: 6px 16px; font-size: 12px; background: var(--ff-orange); color:#fff;">Tous Services</button>
            <button onclick="setMarketTab('Diamants')" id="tab-mk-Diamants" class="btn" style="padding: 6px 16px; font-size: 12px; background: transparent; color: var(--text-muted);">Recharge Diamants</button>
            <button onclick="setMarketTab('Comptes')" id="tab-mk-Comptes" class="btn" style="padding: 6px 16px; font-size: 12px; background: transparent; color: var(--text-muted);">Comptes Free Fire</button>
            <button onclick="setMarketTab('Services')" id="tab-mk-Services" class="btn" style="padding: 6px 16px; font-size: 12px; background: transparent; color: var(--text-muted);">Services tiers</button>
        </div>

        <!-- Toggle Certifiés Uniquement -->
        <div style="display: flex; align-items: center; gap: 10px;">
            <label class="form-label" style="margin:0; font-weight:600; color: #fff; cursor:pointer;" for="toggle-cert-vendeur">Certifiés uniquement</label>
            <input type="checkbox" id="toggle-cert-vendeur" onchange="toggleCertifiedFilter()" checked style="width: 18px; height: 18px; accent-color: var(--accent-cyan); cursor:pointer;">
        </div>
    </div>

    <!-- Grille des Vendeurs -->
    <div id="sellers-grid" style="display: grid; grid-template-columns: repeat(auto-fit, minmax(330px, 1fr)); gap: 25px; margin-bottom: 60px;">
        <!-- Injecté dynamiquement par JS -->
        <div style="text-align: center; color: var(--text-muted); grid-column: 1/-1; padding: 40px 0;">
            <div class="laura-writing-dot" style="display:inline-block; margin:0 3px;"></div>
            <div class="laura-writing-dot" style="display:inline-block; margin:0 3px;"></div>
            <div class="laura-writing-dot" style="display:inline-block; margin:0 3px;"></div>
        </div>
    </div>

    <!-- Layout Formulaire & FAQ -->
    <!-- Layout Formulaire & FAQ (Formulaire au-dessus de la FAQ) -->
    <div style="display: flex; flex-direction: column; gap: 40px; margin-top: 60px; max-width: 800px; margin-left: auto; margin-right: auto; width: 100%;" class="fade-in">
        
        <!-- Formulaire Candidature Vendeur -->
        <section class="card" style="padding: 30px; background: var(--bg-card);">
            <div style="margin-bottom: 25px;">
                <h3 class="logo-font" style="font-size: 26px; color: var(--ff-orange);">⭐ DEVENIR VENDEUR AGRÉÉ</h3>
                <p style="color: var(--text-muted); font-size: 13px; margin-top: 4px;">Accédez à des milliers d'acheteurs en faisant valider votre statut par l'équipe administrative.</p>
            </div>
            
            <form id="seller-apply-form" onsubmit="handleSellerApplySubmit(event)">
                <div class="form-group">
                    <label class="form-label">Nom Complet / Pseudo Vendeur</label>
                    <input type="text" id="sel-name" class="form-control" required placeholder="ex: FF_DIAMOND_SHOP">
                </div>
                <div class="form-group">
                    <label class="form-label">Numéro WhatsApp (Format International complet)</label>
                    <input type="text" id="sel-whatsapp" class="form-control" required placeholder="ex: 221771234567">
                </div>
                <div style="display: grid; grid-template-columns: 1fr 1fr; gap: 15px;">
                    <div class="form-group">
                        <label class="form-label">Pays</label>
                        <select id="sel-pays" class="form-control" style="background: var(--bg-card2);" required>
                            <option value="Algérie">Algérie</option>
                            <option value="Cameroun">Cameroun</option>
                            <option value="Côte d'Ivoire">Côte d'Ivoire</option>
                            <option value="Maroc">Maroc</option>
                            <option value="Sénégal">Sénégal</option>
                            <option value="Tunisie">Tunisie</option>
                        </select>
                    </div>
                    <div class="form-group">
                        <label class="form-label">Service proposé</label>
                        <select id="sel-service" class="form-control" style="background: var(--bg-card2);" required>
                            <option value="Diamants">Recharge Diamants</option>
                            <option value="Comptes">Comptes Free Fire</option>
                            <option value="Services">Services tiers</option>
                        </select>
                    </div>
                </div>

                <div class="form-group">
                    <label class="form-label">Description des produits & Tarifs standards</label>
                    <textarea id="sel-desc" class="form-control" rows="3" required placeholder="Décrivez vos offres..."></textarea>
                </div>

                <div class="form-group">
                    <label class="form-label">Lien de preuve d'activité (Capture d'écran de transactions réussies, page FB, etc.)</label>
                    <input type="url" id="sel-proof" class="form-control" required placeholder="https://imgbb.com/ma-preuve">
                </div>

                <button type="submit" class="btn btn-primary" style="width: 100%; margin-top: 15px;">Soumettre mon dossier</button>
            </form>
        </section>

        <!-- FAQ Accordéon -->
        <section id="faq" style="display: flex; flex-direction: column; gap: 15px;">
            <h3 class="logo-font" style="font-size: 26px; color: #fff; margin-bottom: 10px;">❓ QUESTIONS FRÉQUENTES</h3>
            
            <!-- Accordéon 1 -->
            <div class="card" style="padding: 15px 20px; background: var(--bg-card2); cursor:pointer;" onclick="toggleFaqAccordion(1)">
                <div style="display:flex; justify-content:space-between; align-items:center; font-weight:600; color:#fff; font-size:15px;">
                    <span>Comment vérifier qu'un vendeur est bien certifié ?</span>
                    <span id="faq-icon-1" style="color:var(--accent-cyan); font-weight:700;">+</span>
                </div>
                <div id="faq-content-1" style="display:none; margin-top:12px; font-size:13px; color:var(--text-muted); line-height:1.6; border-top: 0.5px solid var(--border); padding-top:10px;">
                    Tous les vendeurs listés sur cette page avec le filtre "Certifiés uniquement" sont validés manuellement par nos administrateurs. Ils possèdent des badges de confiance de couleur spécifique : <strong>GOLD</strong>, <strong>CERTIFIÉ</strong> (cyan) ou <strong>AUTORISÉ</strong> (vert). Ne faites jamais confiance à un utilisateur sur Discord ou WhatsApp qui prétend être vendeur si son pseudo ne figure pas exactement sur cette page officielle.
                </div>
            </div>

            <!-- Accordéon 2 -->
            <div class="card" style="padding: 15px 20px; background: var(--bg-card2); cursor:pointer;" onclick="toggleFaqAccordion(2)">
                <div style="display:flex; justify-content:space-between; align-items:center; font-weight:600; color:#fff; font-size:15px;">
                    <span>Que faire si je me fais arnaquer ?</span>
                    <span id="faq-icon-2" style="color:var(--accent-cyan); font-weight:700;">+</span>
                </div>
                <div id="faq-content-2" style="display:none; margin-top:12px; font-size:13px; color:var(--text-muted); line-height:1.6; border-top: 0.5px solid var(--border); padding-top:10px;">
                    Si vous subissez une fraude, rassemblez toutes vos preuves immédiatement (captures d'écran de discussions WhatsApp, reçus de transfert d'argent, ID en jeu). Rendez-vous ensuite sur la page <a href="arnaqueurs.php" style="color:var(--ff-orange);">Arnaqueurs</a> et remplissez le formulaire officiel de signalement. Notre équipe de modération mènera l'enquête et publiera son ID sur notre liste noire pour avertir la communauté.
                </div>
            </div>

            <!-- Accordéon 3 -->
            <div class="card" style="padding: 15px 20px; background: var(--bg-card2); cursor:pointer;" onclick="toggleFaqAccordion(3)">
                <div style="display:flex; justify-content:space-between; align-items:center; font-weight:600; color:#fff; font-size:15px;">
                    <span>Comment devenir vendeur certifié ?</span>
                    <span id="faq-icon-3" style="color:var(--accent-cyan); font-weight:700;">+</span>
                </div>
                <div id="faq-content-3" style="display:none; margin-top:12px; font-size:13px; color:var(--text-muted); line-height:1.6; border-top: 0.5px solid var(--border); padding-top:10px;">
                    Pour postuler, vous devez remplir le formulaire à gauche en fournissant des preuves concrètes d'activité licite (antécédents de ventes réussies sans aucun litige). Un administrateur prendra contact avec vous sur WhatsApp pour mener un entretien de sécurité avant d'approuver votre fiche sur le site.
                </div>
            </div>

        </section>
    </div>

</main>

<script>
// Mock data de fallback pour les vendeurs si la collection Firestore est vide
const fallbackSellers = [
    { id: 'sel1', nom: 'MEA DIAMOND BOOSTER', whatsapp: '212600123456', pays: 'Maroc', services: ['Diamants', 'Services'], niveau: 'GOLD', note: 5, transactions: 1250, enligne: true, approuve: true, reponse: '5 min' },
    { id: 'sel2', nom: 'SENEGAL CODES SHOP', whatsapp: '221770001122', pays: 'Sénégal', services: ['Diamants'], niveau: 'CERTIFIÉ', note: 4.8, transactions: 680, enligne: true, approuve: true, reponse: '10 min' },
    { id: 'sel3', nom: 'IVORY ACCOUNTS CENTER', whatsapp: '22505050505', pays: 'Côte d\'Ivoire', services: ['Comptes', 'Services'], niveau: 'AUTORISÉ', note: 4.6, transactions: 240, enligne: false, approuve: true, reponse: '30 min' },
    { id: 'sel4', nom: 'ALGERIA REFILL PRO', whatsapp: '213550112233', pays: 'Algérie', services: ['Diamants'], niveau: 'GOLD', note: 4.9, transactions: 920, enligne: true, approuve: true, reponse: '8 min' }
];

let allSellers = [];
let activeMarketTab = 'all';
let certifiedOnly = true;

document.addEventListener("DOMContentLoaded", function() {
    setTimeout(() => {
        if (db) {
            loadSellersDatabase();
        }
    }, 1000);
});

function loadSellersDatabase() {
    db.collection('vendeurs').where('approuve', '==', true).onSnapshot(snapshot => {
        allSellers = [];
        if (snapshot.empty) {
            // Seeder Firestore si vide
            fallbackSellers.forEach(s => {
                db.collection('vendeurs').doc(s.id).set({
                    ...s,
                    createdAt: firebase.firestore.FieldValue.serverTimestamp()
                });
            });
            return;
        }

        snapshot.forEach(doc => {
            allSellers.push({ id: doc.id, ...doc.data() });
        });

        applySellersFilters();
    });
}

function setMarketTab(tab) {
    activeMarketTab = tab;
    ['all', 'Diamants', 'Comptes', 'Services'].forEach(t => {
        const btn = document.getElementById('tab-mk-' + t);
        if (t === tab) {
            btn.style.background = 'var(--ff-orange)';
            btn.style.color = '#fff';
        } else {
            btn.style.background = 'transparent';
            btn.style.color = 'var(--text-muted)';
        }
    });

    applySellersFilters();
}

function toggleCertifiedFilter() {
    certifiedOnly = document.getElementById('toggle-cert-vendeur').checked;
    applySellersFilters();
}

function applySellersFilters() {
    const grid = document.getElementById('sellers-grid');
    grid.innerHTML = '';

    let filtered = [...allSellers];

    // Certifiés uniquement
    if (certifiedOnly) {
        filtered = filtered.filter(s => ['GOLD', 'CERTIFIÉ'].includes(s.niveau));
    }

    // Filtre type de service
    if (activeMarketTab !== 'all') {
        filtered = filtered.filter(s => s.services.includes(activeMarketTab));
    }

    if (filtered.length === 0) {
        grid.innerHTML = '<div style="color:var(--text-muted); font-size:14px; text-align:center; grid-column:1/-1; padding:40px 0;">Aucun vendeur certifié disponible dans cette catégorie.</div>';
        return;
    }

    filtered.forEach(s => {
        let tagClass = 'tag-cert';
        if (s.niveau === 'GOLD') tagClass = 'tag-gold';
        else if (s.niveau === 'AUTORISÉ') tagClass = 'tag-new';

        const isOnlineHTML = s.enligne 
            ? '<span style="display:flex; align-items:center; gap:5px; font-size:11px; color:var(--accent-green);"><span style="width:6px; height:6px; background:var(--accent-green); border-radius:50%; display:inline-block;"></span>En Ligne</span>'
            : '<span style="display:flex; align-items:center; gap:5px; font-size:11px; color:var(--text-muted);"><span style="width:6px; height:6px; background:var(--text-muted); border-radius:50%; display:inline-block;"></span>Hors Ligne</span>';

        // Stars SVG rating builder
        let starsHTML = '';
        const roundedNote = Math.round(s.note);
        for (let i = 1; i <= 5; i++) {
            starsHTML += `<svg width="14" height="14" fill="${i <= roundedNote ? 'var(--accent-gold)' : 'rgba(255,255,255,0.1)'}" viewBox="0 0 24 24" style="margin-right:2px;"><path d="M12 .587l3.668 7.431 8.2 1.192-5.934 5.787 1.4 8.168L12 18.896l-7.334 3.858 1.4-8.168L.132 9.41l8.2-1.192z"/></svg>`;
        }

        const servicesHTML = s.services.map(ser => `<span class="tag" style="background:rgba(255,255,255,0.03); color:#fff; font-size:9px;">${ser}</span>`).join(' ');

        const card = document.createElement('div');
        card.className = 'card fade-in active';
        card.innerHTML = `
            <div style="display:flex; justify-content:space-between; align-items:flex-start; margin-bottom:15px;">
                <div style="display:flex; align-items:center; gap:10px;">
                    <span style="width:36px; height:36px; border-radius:50%; background:rgba(0,229,255,0.05); border:0.5px solid var(--accent-cyan); display:inline-flex; align-items:center; justify-content:center; color:var(--accent-cyan); font-weight:700; font-size:14px;">${s.nom.charAt(0)}</span>
                    <div>
                        <h4 style="font-size:17px; color:#fff; margin:0;">${s.nom}</h4>
                        <span style="font-size:11px; color:var(--text-muted);">${getCountryEmoji(s.pays)} ${s.pays}</span>
                    </div>
                </div>
                <span class="tag ${tagClass}">${s.niveau}</span>
            </div>

            <div style="margin-bottom:15px; display:flex; flex-wrap:wrap; gap:4px;">
                ${servicesHTML}
            </div>

            <div style="background:var(--bg-card2); border:0.5px solid var(--border); border-radius:8px; padding:12px; display:grid; grid-template-columns:1fr 1fr; gap:10px; margin-bottom:20px; font-size:12px;">
                <div>
                    <span style="color:var(--text-muted); display:block;">Transactions</span>
                    <strong style="color:#fff;" class="numbers-font">${s.transactions}+ validées</strong>
                </div>
                <div>
                    <span style="color:var(--text-muted); display:block;">Réponse Moyenne</span>
                    <strong style="color:#fff;">~ ${s.reponse}</strong>
                </div>
                <div style="grid-column: 1/-1; display:flex; justify-content:space-between; align-items:center; border-top:0.5px solid var(--border); padding-top:8px; margin-top:4px;">
                    ${isOnlineHTML}
                    <div style="display:flex; align-items:center;">${starsHTML}</div>
                </div>
            </div>

            <div style="display:flex; gap:10px;">
                <a href="https://wa.me/${s.whatsapp}?text=Bonjour%20je%20vous%20contacte%20depuis%20FF%20MEA%20FRENCH" target="_blank" class="btn btn-primary" style="flex:1; background:linear-gradient(135deg, #25d366, #128c7e); box-shadow:none;">
                    <svg width="16" height="16" fill="currentColor" viewBox="0 0 24 24" style="margin-right:4px;"><path d="M.057 24l1.687-6.163c-1.041-1.804-1.588-3.849-1.587-5.946C.06 5.348 5.397.01 12.008.01c3.202.001 6.212 1.246 8.477 3.513 2.266 2.268 3.507 5.28 3.505 8.484-.004 6.657-5.34 11.997-11.953 11.997-2.005-.001-3.973-.502-5.725-1.455L0 24zm6.59-4.846c1.6.95 3.197 1.487 4.85 1.488 5.25.003 9.522-4.264 9.525-9.519.002-2.546-.988-4.94-2.79-6.745C16.326 2.57 13.934 1.58 11.4 1.58 6.148 1.58 1.877 5.85 1.874 11.103c-.001 1.764.464 3.486 1.348 5.011l-1.02 3.723 3.845-.983zm13.153-7.534c-.29-.145-1.713-.846-1.977-.942-.265-.096-.457-.145-.65.145-.19.29-.738.942-.906 1.135-.167.19-.335.216-.625.072-.29-.145-1.223-.45-2.33-1.439-.86-.768-1.442-1.716-1.61-2.006-.168-.29-.018-.447.127-.59.13-.13.29-.338.435-.507.145-.17.193-.29.29-.483.097-.193.048-.362-.024-.507-.072-.145-.65-1.57-.892-2.148-.236-.569-.475-.49-.65-.499-.17-.008-.36-.008-.553-.008-.193 0-.507.072-.772.362-.265.29-1.013.99-1.013 2.415 0 1.425 1.037 2.802 1.182 2.995.145.193 2.04 3.115 4.94 4.373.69.298 1.23.477 1.65.61.693.22 1.325.19 1.825.115.557-.084 1.713-.7 1.953-1.376.24-.677.24-1.256.17-1.376-.07-.12-.26-.192-.55-.337z"/></svg>
                    WhatsApp
                </a>
                <button class="btn btn-ghost" style="flex:1; padding:6px 12px; border-color:var(--border); color:#fff; font-size:12px;">Profil</button>
            </div>
        `;
        grid.appendChild(card);
    });
}

// Candidature Vendeur
function handleSellerApplySubmit(e) {
    e.preventDefault();
    if (!currentUser) {
        alert("🔒 Vous devez d'abord vous connecter pour postuler.");
        openAuthModal('login');
        return;
    }

    const name = document.getElementById('sel-name').value;
    const whatsapp = document.getElementById('sel-whatsapp').value;
    const pays = document.getElementById('sel-pays').value;
    const service = document.getElementById('sel-service').value;
    const desc = document.getElementById('sel-desc').value;
    const proof = document.getElementById('sel-proof').value;

    db.collection('vendeurs').add({
        nom: name,
        whatsapp: whatsapp,
        pays: pays,
        services: [service],
        niveau: 'AUTORISÉ',
        note: 5.0,
        transactions: 0,
        enligne: true,
        reponse: '10 min',
        approuve: false, // En attente validation admin
        userId: currentUser.uid,
        createdAt: firebase.firestore.FieldValue.serverTimestamp()
    }).then(() => {
        // Envoi d'un rapport de validation administrative
        db.collection('signalements').add({
            type: 'demande_vendeur',
            description: `Demande de statut vendeur certifié de ${name} (${pays}, WhatsApp: ${whatsapp}, Preuve: ${proof}).`,
            plaignantId: currentUser.uid,
            sujetId: name,
            statut: 'NOUVEAU',
            notesAdmin: '',
            createdAt: firebase.firestore.FieldValue.serverTimestamp()
        });

        alert("🎉 Votre candidature de vendeur certifié a été soumise avec succès ! Un administrateur vous contactera sur WhatsApp pour vérification.");
        document.getElementById('seller-apply-form').reset();
    });
}

// Accordéon FAQ
function toggleFaqAccordion(index) {
    const content = document.getElementById('faq-content-' + index);
    const icon = document.getElementById('faq-icon-' + index);
    const isOpen = content.style.display === 'block';

    // Fermer tous les accordéons
    for (let i = 1; i <= 3; i++) {
        document.getElementById('faq-content-' + i).style.display = 'none';
        document.getElementById('faq-icon-' + i).innerText = '+';
        document.getElementById('faq-icon-' + i).style.color = 'var(--accent-cyan)';
    }

    if (!isOpen) {
        content.style.display = 'block';
        icon.innerText = '-';
        icon.style.color = 'var(--ff-orange)';
    }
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
