<?php
$page_title = "Télécharger l'App PWA - FF MEA";
require_once __DIR__ . '/header.php';
?>

<main style="max-width: 1000px; margin: 0 auto; padding: 120px 20px 80px; font-family: 'Exo 2';">

    <style>
    /* Responsivité Page Téléchargement PWA */
    .download-split-layout {
        display: grid;
        grid-template-columns: 2fr 1fr;
        gap: 40px;
        align-items: start;
    }
    .page-title-h1 {
        font-size: 40px;
        color: #fff;
        text-transform: uppercase;
    }
    @media (max-width: 991px) {
        .download-split-layout {
            grid-template-columns: 1fr !important;
            gap: 30px !important;
        }
    }
    @media (max-width: 767px) {
        .page-title-h1 {
            font-size: 28px !important;
        }
        .card {
            padding: 20px !important;
        }
    }
    </style>

    <!-- En-tête Page -->
    <div style="text-align: center; margin-bottom: 50px;">
        <h1 class="page-title-h1">📲 INSTALLEZ L'APPLICATION MOBILE</h1>
        <p style="color: var(--text-muted); font-size: 15px; margin-top: 5px;">Accédez instantanément à la communauté, recevez les alertes de tournois et jouez hors-ligne.</p>
        <div style="width: 60px; height: 3px; background: var(--ff-orange); margin: 15px auto 0; border-radius: 2px;"></div>
    </div>

    <!-- Layout Grille 2 Colonnes -->
    <div class="download-split-layout">
        
        <!-- Colonne Gauche : Avantages & Bouton intelligent & Instructions -->
        <div style="display: flex; flex-direction: column; gap: 30px;">
            
            <!-- Avantages -->
            <div class="card" style="padding: 30px;">
                <h3 class="logo-font" style="font-size: 24px; color: #fff; margin-bottom: 20px;">🌟 POURQUOI INSTALLER L'APPLICATION ?</h3>
                
                <div style="display: grid; grid-template-columns: repeat(auto-fit, minmax(200px, 1fr)); gap: 20px;">
                    <div>
                        <div style="color: var(--ff-orange); margin-bottom: 10px;">
                            <svg width="24" height="24" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><path d="M18 8A6 6 0 0 0 6 8c0 7-3 9-3 9h18s-3-2-3-9"></path><path d="M13.73 21a2 2 0 0 1-3.46 0"></path></svg>
                        </div>
                        <h4 style="font-size: 16px; color: #fff; margin-bottom: 6px;">Notifications Push</h4>
                        <p style="color: var(--text-muted); font-size: 12px; line-height: 1.5;">Soyez alerté immédiatement du début de votre match ou des brackets mis à jour.</p>
                    </div>
                    <div>
                        <div style="color: var(--accent-cyan); margin-bottom: 10px;">
                            <svg width="24" height="24" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><rect x="5" y="2" width="14" height="20" rx="2" ry="2"></rect><line x1="12" y1="18" x2="12.01" y2="18"></line></svg>
                        </div>
                        <h4 style="font-size: 16px; color: #fff; margin-bottom: 6px;">Accès Écran d'accueil</h4>
                        <p style="color: var(--text-muted); font-size: 12px; line-height: 1.5;">Lancez l'application en un clic comme un jeu natif, sans passer par le navigateur web.</p>
                    </div>
                    <div>
                        <div style="color: var(--accent-green); margin-bottom: 10px;">
                            <svg width="24" height="24" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><path d="M5 12.55a11 11 0 0 1 14.08 0"></path><path d="M1.42 9a16 16 0 0 1 21.16 0"></path><path d="M8.53 16.11a6 6 0 0 1 6.95 0"></path><line x1="12" y1="20" x2="12.01" y2="20"></line></svg>
                        </div>
                        <h4 style="font-size: 16px; color: #fff; margin-bottom: 6px;">Mode Hors-ligne</h4>
                        <p style="color: var(--text-muted); font-size: 12px; line-height: 1.5;">Consultez les classements et l'historique de vos tournois même sans connexion Internet.</p>
                    </div>
                </div>
            </div>

            <!-- BOUTON D'INSTALLATION INTELLIGENT -->
            <div class="card" style="padding: 30px; text-align: center; border-color: var(--accent-cyan); background: rgba(0, 229, 255, 0.01);">
                <h3 class="logo-font" style="font-size: 22px; color: var(--accent-cyan); margin-bottom: 12px;">📲 INSTALLATION RAPIDE</h3>
                <p style="color: var(--text-muted); font-size: 13px; max-width: 500px; margin: 0 auto 20px; line-height: 1.5;">Cliquez sur le bouton ci-dessous pour déclencher l'installation automatique sur votre appareil.</p>
                
                <!-- Bouton Install (Togglé par JS) -->
                <button id="pwa-install-btn" class="btn btn-primary animate-pulse" style="padding: 12px 35px; font-size: 16px; font-family:'Orbitron'; background: linear-gradient(135deg, var(--ff-orange), var(--ff-orange2)); display: inline-flex; align-items: center; gap: 8px;">
                    INSTALLER MAINTENANT
                </button>
                
                <!-- Notice alternative si PWA non détectée directement -->
                <p id="pwa-not-installable" style="display: none; color: var(--text-muted); font-size: 12px; margin-top: 15px;">Note : Si le bouton ne s'active pas, suivez les instructions manuelles ci-dessous selon votre appareil.</p>
            </div>

            <!-- Instructions Manuelles par OS -->
            <div class="card" style="padding: 30px;">
                <h3 class="logo-font" style="font-size: 24px; color: #fff; margin-bottom: 20px;">🛡️ INSTRUCTIONS D'INSTALLATION MANUELLE</h3>
                
                <!-- Tabs OS -->
                <div style="display: flex; gap: 15px; border-bottom: 1px solid var(--border); margin-bottom: 20px;">
                    <button onclick="switchOsTab('android')" id="tab-os-android" class="logo-font" style="background:transparent; border:none; font-size:16px; color:var(--ff-orange); padding-bottom:8px; border-bottom:2px solid var(--ff-orange); cursor:pointer;">🤖 ANDROID</button>
                    <button onclick="switchOsTab('ios')" id="tab-os-ios" class="logo-font" style="background:transparent; border:none; font-size:16px; color:var(--text-muted); padding-bottom:8px; border-bottom:2px solid transparent; cursor:pointer;">🍏 IOS (IPHONE/IPAD)</button>
                </div>

                <!-- Instructions Android -->
                <div id="inst-android" style="display: flex; flex-direction: column; gap: 15px; font-size: 14px;">
                    <div style="display: flex; gap: 15px; align-items: flex-start;">
                        <span style="width: 26px; height: 26px; border-radius: 50%; background: var(--ff-orange); color: #fff; display: flex; align-items: center; justify-content: center; font-weight: 700; flex-shrink: 0;">1</span>
                        <p style="color: var(--text-primary); padding-top: 2px;">Ouvrez le site web sur votre navigateur <strong>Google Chrome</strong>.</p>
                    </div>
                    <div style="display: flex; gap: 15px; align-items: flex-start;">
                        <span style="width: 26px; height: 26px; border-radius: 50%; background: var(--ff-orange); color: #fff; display: flex; align-items: center; justify-content: center; font-weight: 700; flex-shrink: 0;">2</span>
                        <p style="color: var(--text-primary); padding-top: 2px;">Appuyez sur le menu principal du navigateur en haut à droite représenté par les trois petits points verticaux (<strong>⋮</strong>).</p>
                    </div>
                    <div style="display: flex; gap: 15px; align-items: flex-start;">
                        <span style="width: 26px; height: 26px; border-radius: 50%; background: var(--ff-orange); color: #fff; display: flex; align-items: center; justify-content: center; font-weight: 700; flex-shrink: 0;">3</span>
                        <p style="color: var(--text-primary); padding-top: 2px;">Sélectionnez l'option <strong>"Ajouter à l'écran d'accueil"</strong> ou <strong>"Installer l'application"</strong>.</p>
                    </div>
                </div>

                <!-- Instructions iOS -->
                <div id="inst-ios" style="display: none; flex-direction: column; gap: 15px; font-size: 14px;">
                    <div style="display: flex; gap: 15px; align-items: flex-start;">
                        <span style="width: 26px; height: 26px; border-radius: 50%; background: var(--accent-cyan); color: #000; display: flex; align-items: center; justify-content: center; font-weight: 700; flex-shrink: 0;">1</span>
                        <p style="color: var(--text-primary); padding-top: 2px;">Lancez le navigateur natif d'Apple, <strong>Safari</strong>, pour charger ce site.</p>
                    </div>
                    <div style="display: flex; gap: 15px; align-items: flex-start;">
                        <span style="width: 26px; height: 26px; border-radius: 50%; background: var(--accent-cyan); color: #000; display: flex; align-items: center; justify-content: center; font-weight: 700; flex-shrink: 0;">2</span>
                        <p style="color: var(--text-primary); padding-top: 2px;">Appuyez sur l'icône de **Partage** en bas de votre écran (le carré bleu avec une flèche pointant vers le haut).</p>
                    </div>
                    <div style="display: flex; gap: 15px; align-items: flex-start;">
                        <span style="width: 26px; height: 26px; border-radius: 50%; background: var(--accent-cyan); color: #000; display: flex; align-items: center; justify-content: center; font-weight: 700; flex-shrink: 0;">3</span>
                        <p style="color: var(--text-primary); padding-top: 2px;">Faites défiler le menu d'actions vers le bas et sélectionnez <strong>"Sur l'écran d'accueil"</strong> (ou <strong>Add to Home Screen</strong>).</p>
                    </div>
                </div>

            </div>

        </div>

        <!-- Colonne Droite : QR Code mobile -->
        <div class="card" style="padding: 24px; text-align: center; background: var(--bg-card2);">
            <h3 class="logo-font" style="font-size: 20px; color: var(--accent-gold); margin-bottom: 15px;">QR CODE DE L'APP</h3>
            <p style="color: var(--text-muted); font-size: 11px; margin-bottom: 20px; line-height: 1.4;">Scannez ce code vectoriel avec l'appareil photo de votre mobile pour charger le site et l'installer immédiatement.</p>
            
            <div style="background: #fff; padding: 15px; border-radius: 8px; display: inline-block; margin-bottom: 15px;">
                <img id="qr-code-img" src="" alt="PWA QR Code" style="width: 140px; height: 140px; display: block;">
            </div>
            
            <span class="logo-font" style="font-size: 13px; color: #fff; text-transform: uppercase; letter-spacing: 1px; display: block;">ff-mea-french.local</span>
        </div>

    </div>

</main>

<script>
// 1. Détection de l'événement PWA 'beforeinstallprompt'
let deferredPrompt = null;
const installBtn = document.getElementById('pwa-install-btn');

window.addEventListener('beforeinstallprompt', (e) => {
    // Empêcher Chrome de l'afficher directement
    e.preventDefault();
    deferredPrompt = e;
    
    // Rendre notre bouton visible et actif !
    installBtn.style.display = 'inline-flex';
    document.getElementById('pwa-not-installable').style.display = 'none';
});

installBtn.addEventListener('click', (e) => {
    if (deferredPrompt) {
        deferredPrompt.prompt();
        deferredPrompt.userChoice.then((choiceResult) => {
            if (choiceResult.outcome === 'accepted') {
                console.log('Player accepted the PWA install');
            } else {
                console.log('Player dismissed the PWA install');
            }
            deferredPrompt = null;
        });
    } else {
        // Fallback manuel si pas installable directement
        alert("📲 L'installation automatique n'est pas encore prête. Veuillez utiliser l'onglet d'instructions manuelles ci-dessous selon votre téléphone !");
        document.getElementById('pwa-not-installable').style.display = 'block';
    }
});

// 2. Gestion des tabs OS
function switchOsTab(os) {
    const tabAndroid = document.getElementById('tab-os-android');
    const tabIos = document.getElementById('tab-os-ios');
    const instAndroid = document.getElementById('inst-android');
    const instIos = document.getElementById('inst-ios');

    if (os === 'android') {
        tabAndroid.style.color = 'var(--ff-orange)';
        tabAndroid.style.borderBottomColor = 'var(--ff-orange)';
        tabIos.style.color = 'var(--text-muted)';
        tabIos.style.borderBottomColor = 'transparent';
        
        instAndroid.style.display = 'flex';
        instIos.style.display = 'none';
    } else {
        tabIos.style.color = 'var(--accent-cyan)';
        tabIos.style.borderBottomColor = 'var(--accent-cyan)';
        tabAndroid.style.color = 'var(--text-muted)';
        tabAndroid.style.borderBottomColor = 'transparent';
        
        instAndroid.style.display = 'none';
        instIos.style.display = 'flex';
    }
}

// 3. Génération du QR Code dynamique via Google Charts API (100% robuste, zéro dépendance)
document.addEventListener("DOMContentLoaded", function() {
    const siteUrl = window.location.origin + window.location.pathname.replace('telechargement.php', 'index.php');
    const qrImg = document.getElementById('qr-code-img');
    qrImg.src = `https://api.qrserver.com/v1/create-qr-code/?size=150x150&data=${encodeURIComponent(siteUrl)}&color=08080f&bgcolor=ffffff`;
});
</script>

<?php require_once __DIR__ . '/footer.php'; ?>
