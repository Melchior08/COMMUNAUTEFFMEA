<?php
require_once __DIR__ . '/config.php';

// Récupération de la page actuelle pour l'indication active
$current_page = basename($_SERVER['PHP_SELF']);
?>
<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title><?php echo isset($page_title) ? $page_title . " - FF MEA FRENCH" : $site_settings['title']; ?></title>
    
    <!-- Balises SEO & OpenGraph -->
    <meta name="description" content="Plateforme officielle de la communauté Free Fire francophone d'Afrique et du Moyen-Orient (MEA). Rejoins des tournois, suis les classements et échange en sécurité.">
    <meta property="og:title" content="<?php echo isset($page_title) ? $page_title . " - FF MEA FRENCH" : $site_settings['title']; ?>">
    <meta property="og:description" content="Plateforme communautaire officielle Free Fire MEA French. Tournois, classements, actualités et Laura IA.">
    <meta property="og:type" content="website">
    <meta property="og:url" content="<?php echo $site_url; ?>">
    <meta property="og:image" content="<?php echo $site_url; ?>/assets/images/og-image.jpg">
    <meta name="theme-color" content="#ff4500">
    
    <!-- Manifest PWA -->
    <link rel="manifest" href="manifest.json">
    <link rel="apple-touch-icon" href="icons/icon-192.png">

    <!-- CSS Global -->
    <link rel="stylesheet" href="style.css">
</head>
<body>

<!-- Overlay texture de grain SVG -->
<div class="noise-overlay"></div>

<!-- Bannière de maintenance si active -->
<?php if ($site_settings['maintenance']): ?>
<div style="background: linear-gradient(90deg, #ff4500, #ff6a00); color: #fff; text-align: center; padding: 6px; font-size: 13px; font-weight: 600; font-family: 'Exo 2'; position: relative; z-index: 10000;">
    🔧 Le site est actuellement en maintenance. Certaines fonctionnalités peuvent être perturbées.
</div>
<?php endif; ?>

<!-- Navbar sticky -->
<header id="main-header" style="height: 64px; display: flex; align-items: center; width:100%;">
    <div style="width: 100%; max-width: 1200px; margin: 0 auto; display: flex; align-items: center; justify-content: space-between; padding: 0 20px;">
        
        <!-- Logo (Gauche) -->
        <a href="index.php" style="display: flex; align-items: center; gap: 6px; text-decoration: none;">
            <span class="logo-font" style="font-size: 22px; font-weight: 800; color: var(--ff-orange); text-shadow: var(--glow-orange);">FF</span>
            <span class="logo-font" style="font-size: 22px; font-weight: 700; color: #fff;">MEA FRENCH</span>
        </a>

        <!-- Liens Centre (Desktop uniquement) -->
        <nav class="desktop-menu" style="display: flex; align-items: center; gap: 4px;">
            <?php if ($current_page !== 'admin.php'): ?>
            <a href="index.php" class="nav-link <?php echo $current_page == 'index.php' ? 'active' : ''; ?>">Accueil</a>
            <a href="tournois.php" class="nav-link <?php echo ($current_page == 'tournois.php' || strpos($current_page, 'tournois.php') !== false) ? 'active' : ''; ?>">Tournois</a>
            <a href="classements.php" class="nav-link <?php echo $current_page == 'classements.php' ? 'active' : ''; ?>">Classements</a>
            <a href="streamers.php" class="nav-link <?php echo $current_page == 'streamers.php' ? 'active' : ''; ?>">Streamers</a>
            <a href="marketplace.php" class="nav-link <?php echo $current_page == 'marketplace.php' ? 'active' : ''; ?>">Marketplace</a>
            <a href="guildes.php" class="nav-link <?php echo $current_page == 'guildes.php' ? 'active' : ''; ?>">Guildes</a>
            <a href="actualites.php" class="nav-link <?php echo $current_page == 'actualites.php' ? 'active' : ''; ?>">News</a>
            <a href="arnaqueurs.php" class="nav-link <?php echo $current_page == 'arnaqueurs.php' ? 'active' : ''; ?>">Arnaqueurs</a>
            <a href="laura.php" class="nav-link <?php echo $current_page == 'laura.php' ? 'active' : ''; ?>" style="color: var(--accent-cyan); display: flex; align-items: center; gap: 4px;">
                <svg width="14" height="14" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><path d="M21 15a2 2 0 0 1-2 2H7l-4 4V5a2 2 0 0 1 2-2h14a2 2 0 0 1 2 2z"></path></svg>
                Laura IA
            </a>
            <?php else: ?>
            <a href="index.php" class="nav-link" style="color: var(--accent-gold); font-weight: 700;">🏠 Retour au Site Public</a>
            <?php endif; ?>
        </nav>

        <!-- Droite Navbar -->
        <div style="display: flex; align-items: center; gap: 15px;">
            
            <!-- Recherche globale bouton (Masqué sur mobile) -->
            <button onclick="toggleSearchModal(true)" class="hide-mobile" style="background: transparent; border: none; color: var(--text-primary); cursor: pointer; display: flex; align-items: center; justify-content: center; padding: 6px; border-radius: 50%;">
                <svg width="18" height="18" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><circle cx="11" cy="11" r="8"></circle><line x1="21" y1="21" x2="16.65" y2="16.65"></line></svg>
            </button>

            <!-- Notifications Bell (Visible partout) -->
            <div id="notif-wrapper" style="position: relative; display: none;">
                <button onclick="toggleNotifDropdown()" style="background: transparent; border: none; color: var(--text-primary); cursor: pointer; display: flex; align-items: center; justify-content: center; padding: 6px; border-radius: 50%;">
                    <svg width="18" height="18" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><path d="M18 8A6 6 0 0 0 6 8c0 7-3 9-3 9h18s-3-2-3-9"></path><path d="M13.73 21a2 2 0 0 1-3.46 0"></path></svg>
                    <span id="notif-badge" style="position: absolute; top: 0; right: 0; background: var(--ff-orange); color: #fff; font-size: 9px; font-weight: 700; width: 14px; height: 14px; border-radius: 50%; display: none; align-items: center; justify-content: center; border: 1px solid var(--bg-primary);">0</span>
                </button>
                <!-- Dropdown notifications -->
                <div id="notif-dropdown" style="position: absolute; top: 35px; right: 0; width: 280px; max-width: calc(100vw - 30px); background: var(--bg-card2); border: 1px solid var(--border); border-radius: 8px; box-shadow: 0 10px 25px rgba(0,0,0,0.5); display: none; z-index: 1001; padding: 10px;">
                    <div style="font-weight: 700; font-family: 'Rajdhani'; font-size: 14px; border-bottom: 0.5px solid var(--border); padding-bottom: 8px; margin-bottom: 8px; color: var(--accent-cyan); display: flex; justify-content: space-between;">
                        <span>NOTIFICATIONS</span>
                        <span onclick="clearAllNotifications()" style="cursor: pointer; font-size: 10px; color: var(--text-muted); text-transform: uppercase;">Tout effacer</span>
                    </div>
                    <div id="notif-list" style="max-height: 200px; overflow-y: auto; display: flex; flex-direction: column; gap: 8px;">
                        <div style="color: var(--text-muted); font-size: 12px; text-align: center; padding: 15px 0;">Aucune notification</div>
                    </div>
                </div>
            </div>

            <!-- Auth Containers (Guest / Logged-in) (Masqué sur mobile) -->
            <!-- Guest Container -->
            <div id="auth-guest" class="hide-mobile" style="display: flex; align-items: center; gap: 10px;">
                <button onclick="openAuthModal('login')" class="btn btn-ghost" style="padding: 8px 16px;">Connexion</button>
                <button onclick="openAuthModal('signup')" class="btn btn-primary" style="padding: 8px 16px;">S'inscrire</button>
            </div>

            <!-- Logged-in User Container (Masqué sur mobile) -->
            <div id="auth-logged" class="hide-mobile" style="display: none; align-items: center; gap: 15px; position: relative;">
                
                <!-- Dropdown Avatar -->
                <div style="position: relative;">
                    <button onclick="toggleAvatarDropdown(event)" id="nav-profile-avatar" style="text-decoration: none; display: flex; align-items: center; justify-content: center; width: 36px; height: 36px; border-radius: 50%; background: linear-gradient(135deg, var(--ff-orange), var(--accent-cyan)); color: #fff; font-weight: 700; font-size: 14px; border: 1px solid var(--border); cursor: pointer; padding:0;">
                        U
                    </button>
                    <!-- Dropdown List -->
                    <div id="avatar-dropdown" style="position: absolute; top: 45px; right: 0; width: 190px; background: var(--bg-card2); border: 1px solid var(--border); border-radius: 8px; box-shadow: 0 10px 25px rgba(0,0,0,0.5); display: none; z-index: 1002; padding: 12px; flex-direction: column; gap: 8px;">
                        <a href="profil.php" style="font-size:13px; color:#fff; text-decoration:none; display:block; padding: 4px 0;">👤 Mon profil</a>
                        <a href="profil.php?tab=tournois" style="font-size:13px; color:#fff; text-decoration:none; display:block; padding: 4px 0;">📅 Mes tournois</a>
                        <a href="parametres.php" style="font-size:13px; color:#fff; text-decoration:none; display:block; padding: 4px 0;">⚙️ Paramètres</a>
                        <div style="font-size:12px; color:var(--accent-gold); padding: 6px 0; font-weight:700; border-top:0.5px solid var(--border); border-bottom:0.5px solid var(--border);" id="nav-user-points">🪙 Points : 0</div>
                        <a href="admin.php" id="nav-admin-link" style="display: none; font-size:13px; color:var(--accent-gold); text-decoration:none; padding: 4px 0; font-weight:600;">🔧 Panneau Admin</a>
                        <button onclick="handleLogout()" class="btn btn-danger" style="width:100%; padding:6px; font-size:11px; margin-top:5px;">Déconnexion</button>
                    </div>
                </div>
            </div>

            <!-- Hamburger mobile/tablette -->
            <button onclick="toggleMobileMenu(true)" class="mobile-hamburger" style="background: transparent; border: none; color: var(--text-primary); cursor: pointer; display: none; padding: 6px;">
                <svg width="22" height="22" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><line x1="3" y1="12" x2="21" y2="12"></line><line x1="3" y1="6" x2="21" y2="6"></line><line x1="3" y1="18" x2="21" y2="18"></line></svg>
            </button>

        </div>
    </div>
</header>

<!-- Mobile Drawer Menu (Slide-in depuis la droite) -->
<div id="mobile-drawer" style="position: fixed; top: 0; right: -280px; width: 280px; height: 100vh; background: #08080fff; border-left: 1px solid var(--border); box-shadow: -10px 0 30px rgba(0,0,0,0.6); z-index: 2100; transition: right 0.3s cubic-bezier(0.25, 0.8, 0.25, 1); padding: 30px 20px; display: flex; flex-direction: column; gap: 20px; overflow-y: auto;">
    <div style="display: flex; align-items: center; justify-content: space-between; border-bottom: 0.5px solid var(--border); padding-bottom: 15px;">
        <span class="logo-font" style="font-size: 20px; font-weight: 700; color: var(--ff-orange);">MENU FFMEA</span>
        <button onclick="toggleMobileMenu(false)" style="background: transparent; border: none; color: var(--text-muted); cursor: pointer; font-size: 24px;">&times;</button>
    </div>
    
    <!-- Zone Auth Mobile -->
    <div id="mobile-auth-section" style="border-bottom: 0.5px solid var(--border); padding-bottom: 15px; display: flex; flex-direction: column; gap: 10px;">
        <!-- Injecté par JS : Connexion/Inscription ou Profil résumé -->
        <button onclick="openAuthModal('login'); toggleMobileMenu(false);" class="btn btn-ghost">Connexion</button>
        <button onclick="openAuthModal('signup'); toggleMobileMenu(false);" class="btn btn-primary">S'inscrire</button>
    </div>

    <!-- Liens empilés verticalement -->
    <nav style="display: flex; flex-direction: column; gap: 15px; font-size: 16px;">
        <?php if ($current_page !== 'admin.php'): ?>
        <a href="index.php" onclick="toggleMobileMenu(false)" class="nav-link <?php echo $current_page == 'index.php' ? 'active' : ''; ?>">Accueil</a>
        <a href="tournois.php" onclick="toggleMobileMenu(false)" class="nav-link <?php echo $current_page == 'tournois.php' ? 'active' : ''; ?>">Tournois</a>
        <a href="classements.php" onclick="toggleMobileMenu(false)" class="nav-link <?php echo $current_page == 'classements.php' ? 'active' : ''; ?>">Classements</a>
        <a href="streamers.php" onclick="toggleMobileMenu(false)" class="nav-link <?php echo $current_page == 'streamers.php' ? 'active' : ''; ?>">Streamers</a>
        <a href="marketplace.php" onclick="toggleMobileMenu(false)" class="nav-link <?php echo $current_page == 'marketplace.php' ? 'active' : ''; ?>">Marketplace</a>
        <a href="guildes.php" onclick="toggleMobileMenu(false)" class="nav-link <?php echo $current_page == 'guildes.php' ? 'active' : ''; ?>">Guildes</a>
        <a href="actualites.php" onclick="toggleMobileMenu(false)" class="nav-link <?php echo $current_page == 'actualites.php' ? 'active' : ''; ?>">News</a>
        <a href="arnaqueurs.php" onclick="toggleMobileMenu(false)" class="nav-link <?php echo $current_page == 'arnaqueurs.php' ? 'active' : ''; ?>">Arnaqueurs</a>
        <a href="laura.php" onclick="toggleMobileMenu(false)" class="nav-link <?php echo $current_page == 'laura.php' ? 'active' : ''; ?>" style="color: var(--accent-cyan);">Laura IA</a>
        <a href="telechargement.php" onclick="toggleMobileMenu(false)" class="nav-link <?php echo $current_page == 'telechargement.php' ? 'active' : ''; ?>" style="color: var(--accent-gold);">Télécharger l'App</a>
        <a href="parametres.php" onclick="toggleMobileMenu(false)" class="nav-link <?php echo $current_page == 'parametres.php' ? 'active' : ''; ?>" style="color: var(--accent-cyan);">⚙️ Paramètres</a>
        <?php else: ?>
        <a href="index.php" onclick="toggleMobileMenu(false)" class="nav-link" style="color: var(--accent-gold); font-weight: 700;">🏠 Retour au Site Public</a>
        <?php endif; ?>
    </nav>
</div>
<div id="drawer-overlay" onclick="toggleMobileMenu(false)" style="position: fixed; top: 0; left: 0; width: 100vw; height: 100vh; background: rgba(0,0,0,0.5); z-index: 2099; opacity: 0; pointer-events: none; transition: opacity 0.3s ease;"></div>

<!-- Modal Recherche Globale -->
<div id="search-modal" class="modal">
    <div class="modal-content" style="max-width: 600px;">
        <button onclick="toggleSearchModal(false)" class="modal-close">&times;</button>
        <h3 class="logo-font" style="font-size: 22px; margin-bottom: 15px; color: var(--accent-cyan); display: flex; align-items: center; gap: 8px;">
            <svg width="20" height="20" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><circle cx="11" cy="11" r="8"></circle><line x1="21" y1="21" x2="16.65" y2="16.65"></line></svg>
            Recherche Globale
        </h3>
        <input type="text" id="global-search-input" onkeyup="handleGlobalSearch(this.value)" class="form-control" placeholder="Rechercher des joueurs, guildes, tournois, vendeurs ou actualités..." style="background: rgba(255,255,255,0.03); border-color: rgba(255,255,255,0.15); padding: 12px; font-size: 15px;">
        
        <!-- Résultats de la recherche -->
        <div id="search-results" style="margin-top: 20px; max-height: 350px; overflow-y: auto; display: flex; flex-direction: column; gap: 15px;">
            <div style="color: var(--text-muted); font-size: 13px; text-align: center; padding: 20px 0;">Saisissez au moins 2 caractères pour lancer la recherche...</div>
        </div>
    </div>
</div>

<!-- Responsivité Navbar intégrée -->
<style>
/* desktop view standard heights */
header {
    height: 64px !important;
}

/* responsive controls styling */
@media (max-width: 1023px) {
    .desktop-menu { display: none !important; }
    .mobile-hamburger { display: block !important; }
}

@media (max-width: 767px) {
    header {
        height: 56px !important;
    }
    .hide-mobile { display: none !important; }
}
</style>

<script>
function toggleAvatarDropdown(e) {
    e.stopPropagation();
    const dropdown = document.getElementById('avatar-dropdown');
    dropdown.style.display = dropdown.style.display === 'flex' ? 'none' : 'flex';
}

// Close avatar dropdown when clicking outside
window.addEventListener('click', function() {
    const dropdown = document.getElementById('avatar-dropdown');
    if (dropdown) dropdown.style.display = 'none';
});
</script>

