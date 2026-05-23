<?php
$page_title = "Laura IA - Assistante Officielle Free Fire";
require_once __DIR__ . '/header.php';
?>

<main style="max-width: 900px; margin: 0 auto; padding: 120px 20px 80px; font-family: 'Exo 2';">

    <!-- En-tête Assistant -->
    <div style="display:flex; align-items:center; justify-content:space-between; margin-bottom:30px; border-bottom:0.5px solid var(--border); padding-bottom:20px;">
        <div style="display:flex; align-items:center; gap:15px;">
            <!-- Avatar animé Laura -->
            <div style="width:50px; height:50px; border-radius:50%; background:rgba(0,229,255,0.05); border:1.5px solid var(--accent-cyan); display:flex; align-items:center; justify-content:center; position:relative; box-shadow: var(--glow-cyan);">
                <span class="logo-font" style="font-size:22px; font-weight:700; color:var(--accent-cyan);">L</span>
                <span style="position:absolute; bottom:0; right:0; width:10px; height:10px; background:var(--accent-green); border-radius:50%; border:1.5px solid var(--bg-primary);"></span>
            </div>
            <div>
                <h1 class="logo-font" style="font-size: 26px; color: #fff; margin:0;">LAURA IA ASSISTANTE</h1>
                <p style="color: var(--accent-cyan); font-size:12px; margin:0; font-weight:600; text-transform:uppercase;">Officiel FF MEA FRENCH · En Ligne</p>
            </div>
        </div>
        <button onclick="clearChatHistory()" class="btn btn-ghost" style="border-color:var(--border); color:var(--text-muted); font-size:11px; padding:6px 12px;">Effacer l'historique</button>
    </div>

    <!-- ZONE DE CHAT -->
    <div class="card" style="background: var(--bg-card); border-radius:12px; height: 500px; display:flex; flex-direction:column; justify-content:space-between; padding:20px; overflow:hidden;">
        
        <!-- Liste de messages (Scrollable) -->
        <div id="chat-messages-container" style="flex-grow: 1; overflow-y: auto; display:flex; flex-direction:column; gap:16px; padding-right:8px; margin-bottom:20px;">
            <!-- Rempli par JS (chargé du localStorage ou message d'accueil) -->
        </div>

        <!-- Indicateur Laura Écrit (3 points) -->
        <div id="laura-typing" style="display:none; align-items:center; gap:8px; padding-left:55px; margin-bottom:15px;">
            <span style="font-size:11px; color:var(--accent-cyan); font-weight:500;">Laura réfléchit</span>
            <div style="display:flex; gap:3px;">
                <div class="laura-writing-dot"></div>
                <div class="laura-writing-dot"></div>
                <div class="laura-writing-dot"></div>
            </div>
        </div>

        <!-- Chips / Suggestions Rapides -->
        <div style="display:flex; flex-wrap:wrap; gap:8px; margin-bottom:12px; border-top:0.5px solid var(--border); padding-top:12px;">
            <button onclick="sendQuickPrompt('Comment s\'inscrire à un tournoi ?')" class="btn" style="background:rgba(255,255,255,0.02); border:0.5px solid var(--border); color:var(--text-primary); font-size:11px; padding:4px 10px; border-radius:15px;">📅 Inscription Tournois</button>
            <button onclick="sendQuickPrompt('Comment trouver un vendeur certifié ?')" class="btn" style="background:rgba(255,255,255,0.02); border:0.5px solid var(--border); color:var(--text-primary); font-size:11px; padding:4px 10px; border-radius:15px;">💎 Vendeurs Certifiés</button>
            <button onclick="sendQuickPrompt('Quelles sont les règles de la communauté ?')" class="btn" style="background:rgba(255,255,255,0.02); border:0.5px solid var(--border); color:var(--text-primary); font-size:11px; padding:4px 10px; border-radius:15px;">⚖️ Règles</button>
            <button onclick="sendQuickPrompt('Comment signaler un arnaqueur ?')" class="btn" style="background:rgba(255,255,255,0.02); border:0.5px solid var(--border); color:var(--text-primary); font-size:11px; padding:4px 10px; border-radius:15px;">🚫 Signaler Arnaque</button>
        </div>

        <!-- Zone Saisie / Formulaire Envoi -->
        <form id="chat-input-form" onsubmit="handleChatSubmit(event)" style="display:flex; gap:10px;">
            <input type="text" id="chat-input-field" class="form-control" placeholder="Posez une question à Laura (ex: Règles du tournoi)..." autocomplete="off" style="padding:14px; background:var(--bg-primary); font-size:14px; border-color:var(--border);">
            <button type="submit" class="btn btn-primary" style="padding:0 24px; font-size:14px; background:linear-gradient(135deg, var(--ff-orange), var(--ff-orange2)); display:flex; align-items:center; gap:8px;">
                Envoyer
                <svg width="14" height="14" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><line x1="22" y1="2" x2="11" y2="13"></line><polygon points="22 2 15 22 11 13 2 9 22 2"></polygon></svg>
            </button>
        </form>

    </div>

</main>

<script>
let chatHistory = [];

document.addEventListener("DOMContentLoaded", function() {
    loadChatHistory();
});

// Charger l'historique du localStorage
function loadChatHistory() {
    const stored = localStorage.getItem('laura_chat_session');
    if (stored) {
        chatHistory = JSON.parse(stored);
    } else {
        // Message de bienvenue initial par défaut
        chatHistory = [
            {
                sender: 'laura',
                text: 'Salut gamer ! Je suis **Laura**, ton assistante virtuelle officielle de la communauté **FF MEA FRENCH**. 🎮<br><br>Je peux t\'aider à t\'inscrire aux tournois, trouver un vendeur de diamants certifié ou signaler un fraudeur pour sécuriser la communauté. Que veux-tu savoir aujourd\'hui ?',
                time: new Date().toLocaleTimeString([], {hour: '2-digit', minute:'2-digit'})
            }
        ];
        saveChatHistory();
    }
    renderChatMessages();
}

function saveChatHistory() {
    localStorage.setItem('laura_chat_session', JSON.stringify(chatHistory));
}

function clearChatHistory() {
    if (confirm("Voulez-vous vraiment effacer toute la conversation avec Laura ?")) {
        localStorage.removeItem('laura_chat_session');
        loadChatHistory();
    }
}

// Rendu des bulles de messages
function renderChatMessages() {
    const container = document.getElementById('chat-messages-container');
    container.innerHTML = '';

    chatHistory.forEach(msg => {
        const bubble = document.createElement('div');
        bubble.style.display = 'flex';
        bubble.style.gap = '12px';
        bubble.style.maxWidth = '80%';
        
        if (msg.sender === 'laura') {
            bubble.style.alignSelf = 'flex-start';
            bubble.innerHTML = `
                <div style="width:34px; height:34px; border-radius:50%; background:rgba(0,229,255,0.05); border:1px solid var(--accent-cyan); display:flex; align-items:center; justify-content:center; flex-shrink:0; font-weight:700; color:var(--accent-cyan); font-family:'Rajdhani'; font-size:14px;">L</div>
                <div style="background:var(--bg-card2); border:0.5px solid var(--border); border-left-color:var(--accent-cyan); border-radius:12px; border-top-left-radius:0; padding:12px 16px; font-size:14px; color:#fff; line-height:1.6;">
                    <p style="margin:0;">${msg.text}</p>
                    <span style="font-size:10px; color:var(--text-muted); display:block; text-align:right; margin-top:6px;">${msg.time}</span>
                </div>
            `;
        } else {
            bubble.style.alignSelf = 'flex-end';
            bubble.style.justifyContent = 'flex-end';
            bubble.innerHTML = `
                <div style="background:rgba(255, 69, 0, 0.05); border:0.5px solid rgba(255,69,0,0.15); border-right-color:var(--ff-orange); border-radius:12px; border-top-right-radius:0; padding:12px 16px; font-size:14px; color:#fff; line-height:1.6;">
                    <p style="margin:0;">${msg.text}</p>
                    <span style="font-size:10px; color:var(--text-muted); display:block; text-align:right; margin-top:6px;">${msg.time}</span>
                </div>
            `;
        }
        container.appendChild(bubble);
    });
    
    // Auto-scroll vers le bas
    container.scrollTop = container.scrollHeight;
}

function handleChatSubmit(e) {
    e.preventDefault();
    const input = document.getElementById('chat-input-field');
    const msgText = input.value.trim();
    if (!msgText) return;

    input.value = '';
    sendMessageToLaura(msgText);
}

function sendQuickPrompt(promptText) {
    sendMessageToLaura(promptText);
}

function sendMessageToLaura(text) {
    // Ajouter le message utilisateur
    const timeStr = new Date().toLocaleTimeString([], {hour: '2-digit', minute:'2-digit'});
    chatHistory.push({
        sender: 'user',
        text: text,
        time: timeStr
    });
    renderChatMessages();

    // Afficher l'indicateur "Laura écrit..."
    document.getElementById('laura-typing').style.display = 'flex';
    document.getElementById('chat-messages-container').scrollTop = document.getElementById('chat-messages-container').scrollHeight;

    // Créer une bulle vide temporaire pour le streaming de Laura
    const container = document.getElementById('chat-messages-container');
    const lauraBubble = document.createElement('div');
    lauraBubble.style.display = 'flex';
    lauraBubble.style.gap = '12px';
    lauraBubble.style.maxWidth = '80%';
    lauraBubble.style.alignSelf = 'flex-start';
    
    lauraBubble.innerHTML = `
        <div style="width:34px; height:34px; border-radius:50%; background:rgba(0,229,255,0.05); border:1px solid var(--accent-cyan); display:flex; align-items:center; justify-content:center; flex-shrink:0; font-weight:700; color:var(--accent-cyan); font-family:'Rajdhani'; font-size:14px;">L</div>
        <div style="background:var(--bg-card2); border:0.5px solid var(--border); border-left-color:var(--accent-cyan); border-radius:12px; border-top-left-radius:0; padding:12px 16px; font-size:14px; color:#fff; line-height:1.6;">
            <p style="margin:0;" id="streaming-text-target"></p>
            <span style="font-size:10px; color:var(--text-muted); display:block; text-align:right; margin-top:6px;">${timeStr}</span>
        </div>
    `;
    container.appendChild(lauraBubble);
    container.scrollTop = container.scrollHeight;
    
    const textTarget = document.getElementById('streaming-text-target');
    let fullResponseText = '';

    // Établir le flux SSE (Server-Sent Events) vers le proxy PHP sécurisé
    const eventSource = new EventSource(`api/laura.php?msg=${encodeURIComponent(text)}`);

    eventSource.onmessage = function(e) {
        if (e.data === '[DONE]') {
            eventSource.close();
            // Masquer l'indicateur "écrit"
            document.getElementById('laura-typing').style.display = 'none';
            
            // Retirer la bulle temporaire de streaming et enregistrer proprement
            lauraBubble.remove();
            
            chatHistory.push({
                sender: 'laura',
                text: fullResponseText,
                time: timeStr
            });
            saveChatHistory();
            renderChatMessages();
        } else {
            try {
                const decoded = JSON.parse(e.data);
                if (decoded.type === 'content_block_delta' && decoded.delta && decoded.delta.text) {
                    fullResponseText += decoded.delta.text;
                    
                    // Formater le markdown basique de Claude pour l'affichage en direct
                    textTarget.innerHTML = formatMarkdown(fullResponseText);
                    container.scrollTop = container.scrollHeight;
                }
            } catch (err) {
                console.error("SSE parse error:", err);
            }
        }
    };

    eventSource.onerror = function() {
        eventSource.close();
        document.getElementById('laura-typing').style.display = 'none';
        
        lauraBubble.remove();
        chatHistory.push({
            sender: 'laura',
            text: "Désolée, j'ai rencontré un petit problème de réseau. S'il te plaît, contacte notre équipe d'assistance ou réessaye dans quelques instants ! 🌐",
            time: timeStr
        });
        saveChatHistory();
        renderChatMessages();
    };
}

// Formater le markdown basique en HTML (pour les liens, le gras, etc.)
function formatMarkdown(text) {
    return text
        .replace(/\*\*(.*?)\*\*/g, '<strong>$1</strong>')
        .replace(/\[(.*?)\]\((.*?)\)/g, '<a href="$2" style="color:var(--accent-cyan); font-weight:600; text-decoration:none;">$1</a>');
}
</script>

<?php require_once __DIR__ . '/footer.php'; ?>
