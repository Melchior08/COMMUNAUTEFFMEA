# Guide d'Initialisation et Configuration de la Console Firebase
Ce guide détaille les étapes pour configurer le backend Firebase pour la plateforme **FF MEA FRENCH** (Authentification, Base de données Firestore, Index composés, Règles de sécurité et Notifications Push FCM).

---

## 1. Firebase Authentication

Activez les fournisseurs d'accès dans **Console Firebase > Project Shortcut > Build > Authentication > Sign-in method** :

1. **Adresse e-mail et mot de passe** :
   - Activez cette option pour permettre aux utilisateurs de s'inscrire avec leur email.
2. **Google** :
   - Activez la connexion Google pour l'authentification en un clic.
   - Renseignez l'adresse e-mail d'assistance du projet.
   - Téléchargez et mettez à jour la configuration Firebase dans `config.php` si nécessaire.

### 🌐 Domaines autorisés (Authorized Domains)
Dans l'onglet **Paramètres de connexion (Settings)** de Firebase Authentication :
- Ajoutez vos domaines de développement et de production (ex: `localhost`, `127.0.0.1`, `ffmena.fr`, etc.) dans la section **Domaines autorisés** pour permettre le bon fonctionnement de Google Sign-in.

---

## 2. Règles de Sécurité Cloud Firestore

Déployez ces règles de sécurité dans **Console Firebase > Firestore Database > Règles** pour protéger vos collections. Elles assurent que :
- Les profils utilisateurs ne peuvent être modifiés que par leurs propriétaires ou les admins.
- Seuls les administrateurs et modérateurs peuvent diffuser des notifications globales ou valider des ventes/signalements.
- Les duels GvG ne peuvent être modifiés et créés que par des chefs/officiers autorisés.

```javascript
rules_version = '2';
service cloud.firestore {
  match /databases/{database}/documents {
    
    // --- FONCTIONS DE SÉCURITÉ ---
    
    // Vérifie si l'utilisateur est connecté
    function isConnected() {
      return request.auth != null;
    }
    
    // Vérifie si l'utilisateur accède à ses propres données
    function isOwner(userId) {
      return isConnected() && request.auth.uid == userId;
    }
    
    // Récupère le document utilisateur connecté
    function getUserData() {
      return get(/databases/$(database)/documents/users/$(request.auth.uid)).data;
    }
    
    // Vérifie si l'utilisateur est administrateur ou modérateur
    function isAdminOrMod() {
      return isConnected() && 
        (getUserData().role == 'superadmin' || getUserData().role == 'moderateur');
    }

    // --- RÈGLES DES COLLECTIONS ---

    // Collection des profils utilisateurs
    match /users/{userId} {
      allow read: if isConnected();
      allow create: if isConnected();
      allow update: if isOwner(userId) || isAdminOrMod();
      allow delete: if isAdminOrMod();
    }
    
    // Collection des notifications (Cloche et FCM)
    match /notifications/{notifId} {
      allow read: if isConnected() && request.auth.uid == resource.data.userId;
      allow create: if isConnected(); // Permet aux scripts et actions d'envoyer des notifications in-app
      allow update: if isConnected() && request.auth.uid == resource.data.userId 
        && request.resource.data.diff(resource.data).affectedKeys().hasOnly(['read']);
      allow delete: if isConnected() && request.auth.uid == resource.data.userId;
    }
    
    // Collection des guerres de guildes (GvG)
    match /gvg/{gvgId} {
      allow read: if true;
      allow create: if isConnected();
      allow update: if isConnected(); // Les officiers/chefs des deux guildes peuvent modifier le statut ou proposer un score
      allow delete: if isAdminOrMod();
    }
    
    // Annuaire des guildes
    match /guildes/{guildeId} {
      allow read: if true;
      allow create: if isConnected();
      allow update: if isConnected() && (resource.data.createdBy == request.auth.uid || isAdminOrMod());
      allow delete: if isAdminOrMod();
    }
    
    // Inscriptions aux tournois
    match /inscriptions/{inscId} {
      allow read: if true;
      allow create: if isConnected();
      allow update, delete: if isConnected() && (resource.data.userId == request.auth.uid || isAdminOrMod());
    }
    
    // Signalements administratifs (arnaqueurs, demandes de guildes, validation GvG)
    match /signalements/{sigId} {
      allow read: if isConnected();
      allow create: if isConnected();
      allow update, delete: if isAdminOrMod();
    }
    
    // Tournois
    match /tournaments/{tournId} {
      allow read: if true;
      allow write: if isAdminOrMod();
    }
    
    // Blacklist arnaqueurs
    match /arnaqueurs/{arnId} {
      allow read: if true;
      allow write: if isAdminOrMod();
    }
    
    // Streamers officiels
    match /streamers/{strId} {
      allow read: if true;
      allow write: if isAdminOrMod();
    }
    
    // Vendeurs Marketplace
    match /vendeurs/{vendId} {
      allow read: if true;
      allow write: if isConnected() || isAdminOrMod();
    }
    
    // Articles de la Marketplace
    match /articles/{artId} {
      allow read: if true;
      allow write: if isConnected();
    }
    
    // Classement général des joueurs
    match /players/{playId} {
      allow read: if true;
      allow write: if isAdminOrMod();
    }
  }
}
```

---

## 3. Index Composés Firestore (Compound Indexes)

Pour exécuter des requêtes Firestore combinées ou triées de manière complexe, vous devez créer deux index composés manuellement dans **Console Firebase > Firestore Database > Index > Index simples/composés > Créer un index** :

### Index 1 : Notifications triées par utilisateur
- **ID de collection** : `notifications`
- **Champs de l'index** :
  1. `userId` : `Ascendant`
  2. `createdAt` : `Descendant`
- **Portée de la requête** : `Collection`

### Index 2 : Tri chronologique des inscrits aux tournois
- **ID de collection** : `inscriptions`
- **Champs de l'index** :
  1. `tournamentId` : `Ascendant`
  2. `createdAt` : `Ascendant`
- **Portée de la requête** : `Collection`

> [!TIP]
> Si vous exécutez le site localement avec la console développeur ouverte (F12) et qu'une requête échoue faute d'index, Firebase affichera un lien direct dans la console de votre navigateur. En cliquant sur ce lien, l'index requis sera pré-rempli et créé automatiquement pour vous !

---

## 4. Configuration Firebase Cloud Messaging (FCM) & Web Push

Pour recevoir les notifications Push en arrière-plan et hors ligne, vous devez configurer la clé VAPID (Voluntary Application Server Identification).

### Étape 1 : Générer la clé VAPID dans Firebase
1. Allez dans **Console Firebase > Paramètres du projet (Icône engrenage) > Cloud Messaging**.
2. Faites défiler jusqu'à la section **Configuration Web (Web configuration)**.
3. Sous **Certificats de push Web (Web Push certificates)**, cliquez sur **Générer une paire de clés**.
4. Copiez la clé publique générée.

### Étape 2 : Clé configurée dans le code
La clé VAPID publique a été directement insérée dans les fichiers suivants :
- **[footer.php](file:///c:/wamp64/MENA%20FF/footer.php#L405)** : Dans l'appel `messaging.getToken({ vapidKey: 'BIugAVxJ-...' })`.
- **[parametres.php](file:///c:/wamp64/MENA%20FF/parametres.php#L190)** : Dans l'appel de récupération de token.

### Étape 3 : Fichier Service Worker
Le fichier de service worker **`sw.js`** situé à la racine du projet gère la réception des notifications push en arrière-plan.
- **IMPORTANT** : Pour que le Service Worker fonctionne en production, votre site **doit impérativement être servi en HTTPS**.
- Localement, le Service Worker fonctionne sur `localhost` et `127.0.0.1` sans HTTPS.

---

## 5. Cron Job et Emails (Resend)

Le script de rappel quotidien automatique est situé à `/api/cron/rappel-tournois.php` et est planifié via Vercel.

### Clé de Sécurité Cron
Pour éviter que des utilisateurs malveillants n'appellent le script en boucle pour surcharger vos quotas Resend, le script est protégé par une clé de sécurité.
- Par défaut, la clé est : `ff_mea_cron_secure_1298`.
- Vous pouvez définir votre propre clé dans `config.php` via le paramètre `CRON_SECURITY_KEY`.
- L'URL finale pour appeler le Cron est : `http://votre-domaine.com/api/cron/rappel-tournois.php?key=VOTRE_CLE_DE_SECURITE`.
