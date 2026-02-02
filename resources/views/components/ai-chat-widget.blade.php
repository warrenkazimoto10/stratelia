<!-- Widget Chat IA Stratelia -->
<div id="ai-chat-widget-container">
    <!-- Bouton flottant -->
    <button id="ai-chat-toggle" class="ai-chat-toggle" aria-label="Ouvrir l'assistant IA" title="Assistant IA Stratelia">
        <i class="fas fa-comments"></i>
        <span class="ai-chat-badge" id="ai-chat-badge" style="display: none;">1</span>
    </button>

    <!-- Fenêtre de chat -->
    <div id="ai-chat-window" class="ai-chat-window" role="dialog" aria-label="Assistant IA Stratelia" aria-hidden="true">
        <!-- Header -->
        <div class="ai-chat-header">
            <div class="ai-chat-avatar">
                <div class="ai-chat-avatar-icon">
                    <i class="fas fa-robot"></i>
                </div>
                <span class="ai-chat-status online" id="ai-chat-status" aria-label="Statut"></span>
            </div>
            <div class="ai-chat-info">
                <h3>Assistant Stratelia</h3>
                <span class="ai-chat-status-text" id="ai-chat-status-text">En ligne</span>
            </div>
            <div class="ai-chat-header-actions">
                <button class="ai-chat-voice-toggle" id="ai-chat-voice-toggle" aria-label="Activer/Désactiver la voix" title="Voix">
                    <i class="fas fa-volume-up"></i>
                </button>
                <button class="ai-chat-close" id="ai-chat-close" aria-label="Fermer">
                    <i class="fas fa-times"></i>
                </button>
            </div>
        </div>

        <!-- Messages -->
        <div class="ai-chat-messages" id="ai-chat-messages" role="log" aria-live="polite" aria-atomic="false">
            <!-- Messages chargés dynamiquement -->
            <div class="ai-chat-welcome">
                <div class="ai-chat-welcome-icon">
                    <i class="fas fa-robot"></i>
                </div>
                <h4>Bonjour ! 👋</h4>
                <p>Je suis votre assistant IA Stratelia. Comment puis-je vous aider aujourd'hui ?</p>
                <p class="ai-chat-welcome-hint">Vous pouvez taper votre message ou utiliser la voix 🎤</p>
            </div>
        </div>

        <!-- Typing indicator -->
        <div class="ai-chat-typing" id="ai-chat-typing" style="display: none;" aria-live="polite">
            <div class="ai-chat-typing-avatar">
                <i class="fas fa-robot"></i>
            </div>
            <div class="ai-chat-typing-dots">
                <span></span><span></span><span></span>
            </div>
        </div>

        <!-- Input area -->
        <div class="ai-chat-input-area">
            <button class="ai-chat-voice-btn" id="ai-chat-voice-btn" aria-label="Activer la voix" title="Parler">
                <i class="fas fa-microphone"></i>
            </button>
            <div class="ai-chat-input-wrapper">
                <input 
                    type="text" 
                    id="ai-chat-input" 
                    placeholder="Tapez votre message ou utilisez la voix..." 
                    autocomplete="off"
                    aria-label="Message"
                />
                <div class="ai-chat-voice-feedback" id="ai-chat-voice-feedback" style="display: none;">
                    <span class="ai-chat-voice-listening">
                        <i class="fas fa-circle"></i> Écoute en cours...
                    </span>
                    <span class="ai-chat-voice-text" id="ai-chat-voice-text"></span>
                </div>
            </div>
            <button class="ai-chat-send-btn" id="ai-chat-send-btn" aria-label="Envoyer" title="Envoyer">
                <i class="fas fa-paper-plane"></i>
            </button>
        </div>

        <!-- Suggestions -->
        <div class="ai-chat-suggestions" id="ai-chat-suggestions">
            <button class="ai-chat-suggestion" data-suggestion="Quels sont mes objectifs en retard ?">
                <i class="fas fa-exclamation-triangle"></i>
                Mes objectifs en retard
            </button>
            <button class="ai-chat-suggestion" data-suggestion="Quelle est ma progression moyenne ?">
                <i class="fas fa-chart-line"></i>
                Ma progression
            </button>
            <button class="ai-chat-suggestion" data-suggestion="Génère-moi des propositions d'actions">
                <i class="fas fa-lightbulb"></i>
                Propositions d'actions
            </button>
        </div>
    </div>
</div>
