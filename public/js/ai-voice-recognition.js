/**
 * Widget Chat IA - Reconnaissance Vocale
 */

class AIVoiceRecognition {
    constructor(chatWidget) {
        this.chatWidget = chatWidget;
        this.recognition = null;
        this.isListening = false;
        this.finalTranscript = '';
        this.interimTranscript = '';
        this.manualStop = false;
        this.sendButtonVisible = false;
        
        this.init();
    }

    init() {
        if (!this.isSupported()) {
            console.warn('Speech Recognition not supported');
            return;
        }

        const SpeechRecognition = window.SpeechRecognition || window.webkitSpeechRecognition;
        this.recognition = new SpeechRecognition();
        
        this.recognition.lang = 'fr-FR';
        this.recognition.continuous = true; // Mode continu pour permettre de continuer à parler
        this.recognition.interimResults = true;
        this.recognition.maxAlternatives = 1;

        this.setupEvents();
    }

    isSupported() {
        return 'SpeechRecognition' in window || 'webkitSpeechRecognition' in window;
    }

    setupEvents() {
        if (!this.recognition) return;

        this.recognition.onstart = () => {
            this.isListening = true;
            this.finalTranscript = '';
            this.interimTranscript = '';
            this.updateUI(true);
        };

        this.recognition.onresult = (event) => {
            let interim = '';
            
            for (let i = event.resultIndex; i < event.results.length; i++) {
                const transcript = event.results[i][0].transcript;
                
                if (event.results[i].isFinal) {
                    this.finalTranscript += transcript + ' ';
                } else {
                    interim += transcript;
                }
            }

            this.interimTranscript = interim;
            this.updateTranscript();
        };

        this.recognition.onerror = (event) => {
            console.error('Speech recognition error:', event.error);
            this.handleError(event.error);
        };

        this.recognition.onend = () => {
            // Ne pas envoyer automatiquement après silence
            // Laisser l'utilisateur décider quand envoyer
            if (!this.manualStop) {
                // Si c'est une fin automatique (silence), on continue à écouter
                // mais on n'envoie pas automatiquement
                if (this.finalTranscript.trim()) {
                    // Afficher le bouton envoyer au lieu d'envoyer automatiquement
                    this.showSendButton();
                    // Redémarrer silencieusement pour continuer à écouter
                    try {
                        setTimeout(() => {
                            if (!this.manualStop) {
                                this.recognition.start();
                            }
                        }, 100);
                    } catch (e) {
                        // Si erreur, on arrête proprement
                        this.isListening = false;
                        this.updateUI(false);
                    }
                } else {
                    // Si pas de transcript, redémarrer silencieusement
                    try {
                        setTimeout(() => {
                            if (!this.manualStop) {
                                this.recognition.start();
                            }
                        }, 100);
                    } catch (e) {
                        this.isListening = false;
                        this.updateUI(false);
                    }
                }
            } else {
                // Arrêt manuel
                this.isListening = false;
                this.updateUI(false);
                this.manualStop = false;
            }
        };
    }

    start() {
        if (!this.recognition) {
            this.showError('Reconnaissance vocale non supportée par votre navigateur.');
            return;
        }

        if (this.isListening) {
            this.stop();
            return;
        }

        // Request microphone permission
        navigator.mediaDevices.getUserMedia({ audio: true })
            .then(() => {
                try {
                    this.recognition.start();
                } catch (e) {
                    if (e.name !== 'InvalidStateError') {
                        console.error('Error starting recognition:', e);
                        this.showError('Erreur lors du démarrage de la reconnaissance vocale.');
                    }
                }
            })
            .catch((error) => {
                console.error('Microphone permission denied:', error);
                this.showError('Permission microphone refusée. Veuillez autoriser l\'accès au microphone.');
            });
    }

    stop() {
        if (this.recognition && this.isListening) {
            this.manualStop = true;
            this.recognition.stop();
            // Afficher le bouton envoyer si on a du texte
            if (this.finalTranscript.trim()) {
                this.showSendButton();
            }
        }
    }

    updateUI(listening) {
        const voiceBtn = document.getElementById('ai-chat-voice-btn');
        const voiceFeedback = document.getElementById('ai-chat-voice-feedback');
        const sendBtn = document.getElementById('ai-chat-send-btn');
        
        if (voiceBtn) {
            if (listening) {
                voiceBtn.classList.add('listening');
                voiceBtn.setAttribute('aria-label', 'Arrêter l\'écoute');
            } else {
                voiceBtn.classList.remove('listening');
                voiceBtn.setAttribute('aria-label', 'Activer la voix');
            }
        }

        if (voiceFeedback) {
            voiceFeedback.style.display = listening ? 'block' : 'none';
        }
        
        // Afficher le bouton envoyer quand on a du texte et qu'on écoute
        if (listening && this.finalTranscript.trim()) {
            this.showSendButton();
        } else if (!listening && !this.finalTranscript.trim()) {
            this.hideSendButton();
        }
    }
    
    showSendButton() {
        const sendBtn = document.getElementById('ai-chat-send-btn');
        if (sendBtn && !this.sendButtonVisible) {
            sendBtn.classList.add('voice-active');
            sendBtn.setAttribute('aria-label', 'Envoyer le message vocal');
            sendBtn.title = 'Cliquez pour envoyer votre message vocal';
            this.sendButtonVisible = true;
            
            // Remplacer temporairement le gestionnaire pour envoyer le transcript vocal
            const originalOnClick = sendBtn.onclick;
            sendBtn.onclick = (e) => {
                e.stopPropagation();
                if (this.finalTranscript.trim()) {
                    this.sendTranscript();
                } else if (this.chatWidget) {
                    // Si pas de transcript vocal, utiliser le comportement normal
                    this.chatWidget.sendMessage();
                }
            };
        }
    }
    
    hideSendButton() {
        const sendBtn = document.getElementById('ai-chat-send-btn');
        if (sendBtn && this.sendButtonVisible) {
            sendBtn.classList.remove('voice-active');
            sendBtn.setAttribute('aria-label', 'Envoyer');
            sendBtn.title = 'Envoyer';
            this.sendButtonVisible = false;
        }
    }

    updateTranscript() {
        const voiceText = document.getElementById('ai-chat-voice-text');
        const text = this.finalTranscript + this.interimTranscript;
        
        if (voiceText) {
            voiceText.textContent = text || 'Parlez maintenant...';
        }

        // Update input field with final transcript
        const input = document.getElementById('ai-chat-input');
        if (input && this.finalTranscript) {
            input.value = this.finalTranscript.trim();
        }
        
        // Afficher le bouton envoyer si on a du texte final
        if (this.finalTranscript.trim() && this.isListening) {
            this.showSendButton();
        }
    }

    clearTranscript() {
        this.finalTranscript = '';
        this.interimTranscript = '';
        
        const voiceText = document.getElementById('ai-chat-voice-text');
        if (voiceText) {
            voiceText.textContent = '';
        }
    }
    
    showSendButton() {
        const sendBtn = document.getElementById('ai-chat-send-btn');
        if (sendBtn && !this.sendButtonVisible) {
            sendBtn.classList.add('voice-active');
            sendBtn.setAttribute('aria-label', 'Envoyer le message vocal');
            sendBtn.title = 'Cliquez pour envoyer votre message vocal';
            this.sendButtonVisible = true;
            
            // Stocker le gestionnaire original si pas déjà fait
            if (!sendBtn.dataset.voiceHandlerAdded) {
                sendBtn.dataset.voiceHandlerAdded = 'true';
                // Ajouter un listener spécifique pour le mode vocal
                sendBtn.addEventListener('click', this.handleVoiceSend.bind(this), { once: false });
            }
        }
    }
    
    handleVoiceSend(e) {
        // Ne gérer que si le bouton est en mode voice-active
        const sendBtn = e.target.closest('.ai-chat-send-btn');
        if (sendBtn && sendBtn.classList.contains('voice-active')) {
            e.stopPropagation();
            e.preventDefault();
            if (this.finalTranscript.trim()) {
                this.sendTranscript();
            }
        }
    }
    
    hideSendButton() {
        const sendBtn = document.getElementById('ai-chat-send-btn');
        if (sendBtn && this.sendButtonVisible) {
            sendBtn.classList.remove('voice-active');
            sendBtn.setAttribute('aria-label', 'Envoyer');
            sendBtn.title = 'Envoyer';
            this.sendButtonVisible = false;
        }
    }

    sendTranscript() {
        if (this.finalTranscript.trim() && this.chatWidget) {
            // Arrêter l'écoute avant d'envoyer
            if (this.isListening) {
                this.manualStop = true;
                this.recognition.stop();
            }
            this.chatWidget.sendMessage(this.finalTranscript.trim());
            this.clearTranscript();
            this.hideSendButton();
        }
    }

    handleError(error) {
        this.isListening = false;
        this.updateUI(false);
        this.clearTranscript();

        let message = 'Erreur de reconnaissance vocale.';
        
        switch (error) {
            case 'no-speech':
                message = 'Aucune parole détectée. Veuillez réessayer.';
                break;
            case 'audio-capture':
                message = 'Microphone non disponible.';
                break;
            case 'not-allowed':
                message = 'Permission microphone refusée.';
                break;
            case 'network':
                message = 'Erreur réseau. Vérifiez votre connexion.';
                break;
            case 'aborted':
                // User stopped, no error message needed
                return;
            default:
                message = `Erreur: ${error}`;
        }

        this.showError(message);
    }

    showError(message) {
        // Show error as a temporary message in chat
        if (this.chatWidget) {
            this.chatWidget.addMessage('ai', `⚠️ ${message}`);
        }
    }
}

// Attach to voice button when it exists
document.addEventListener('DOMContentLoaded', () => {
    const voiceBtn = document.getElementById('ai-chat-voice-btn');
    if (voiceBtn) {
        voiceBtn.addEventListener('click', () => {
            if (window.aiVoiceRecognition) {
                window.aiVoiceRecognition.start();
            } else {
                // Initialize if not already done
                if (window.aiChatWidget) {
                    window.aiVoiceRecognition = new AIVoiceRecognition(window.aiChatWidget);
                    window.aiVoiceRecognition.start();
                }
            }
        });
    }
});
