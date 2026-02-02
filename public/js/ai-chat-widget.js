/**
 * Widget Chat IA Stratelia - Logique Principale
 */

class AIChatWidget {
    constructor(config = {}) {
        this.apiUrl = config.apiUrl || '/api/ai/chat';
        this.userId = config.userId || null;
        this.voiceEnabled = config.voiceEnabled !== false;
        
        this.isOpen = false;
        this.conversationHistory = [];
        this.isLoading = false;
        
        this.elements = {};
        this.debouncedSend = null;
        this.init();
    }

    init() {
        console.log('[AI Chat] 🚀 Initialisation du widget...');
        console.log('[AI Chat] ⚙️ Configuration:', {
            apiUrl: this.apiUrl,
            userId: this.userId,
            voiceEnabled: this.voiceEnabled
        });
        
        this.cacheElements();
        this.loadHistory();
        this.loadSettings();
        this.attachEvents();
        this.setupKeyboardShortcuts();
        // Debounce send message to prevent multiple rapid calls
        this.debouncedSend = this.debounce(this.sendMessage.bind(this), 300);
        
        console.log('[AI Chat] ✅ Widget initialisé avec succès');
    }

    cacheElements() {
        this.elements = {
            toggle: document.getElementById('ai-chat-toggle'),
            window: document.getElementById('ai-chat-window'),
            close: document.getElementById('ai-chat-close'),
            messages: document.getElementById('ai-chat-messages'),
            input: document.getElementById('ai-chat-input'),
            sendBtn: document.getElementById('ai-chat-send-btn'),
            voiceBtn: document.getElementById('ai-chat-voice-btn'),
            voiceToggle: document.getElementById('ai-chat-voice-toggle'),
            typing: document.getElementById('ai-chat-typing'),
            status: document.getElementById('ai-chat-status'),
            statusText: document.getElementById('ai-chat-status-text'),
            suggestions: document.getElementById('ai-chat-suggestions'),
            voiceFeedback: document.getElementById('ai-chat-voice-feedback'),
            voiceText: document.getElementById('ai-chat-voice-text'),
            badge: document.getElementById('ai-chat-badge'),
        };
    }

    attachEvents() {
        // Toggle widget
        this.elements.toggle?.addEventListener('click', () => this.toggle());
        this.elements.close?.addEventListener('click', () => this.close());

        // Send message
        this.elements.sendBtn?.addEventListener('click', (e) => {
            // Si le bouton est en mode vocal (voice-active), envoyer le transcript vocal
            if (this.elements.sendBtn.classList.contains('voice-active')) {
                e.stopPropagation();
                e.preventDefault();
                if (window.aiVoiceRecognition && window.aiVoiceRecognition.finalTranscript.trim()) {
                    window.aiVoiceRecognition.sendTranscript();
                }
            } else {
                // Comportement normal
                this.sendMessage();
            }
        });
        this.elements.input?.addEventListener('keypress', (e) => {
            if (e.key === 'Enter' && !e.shiftKey) {
                e.preventDefault();
                this.sendMessage();
            }
        });

        // Suggestions
        document.querySelectorAll('.ai-chat-suggestion').forEach(btn => {
            btn.addEventListener('click', () => {
                const suggestion = btn.getAttribute('data-suggestion');
                if (suggestion) {
                    this.elements.input.value = suggestion;
                    this.sendMessage();
                }
            });
        });

        // Voice toggle
        this.elements.voiceToggle?.addEventListener('click', () => {
            this.voiceEnabled = !this.voiceEnabled;
            this.elements.voiceToggle.classList.toggle('active', this.voiceEnabled);
            this.saveSettings();
        });

        // Close on outside click (mobile)
        if (window.innerWidth <= 768) {
            this.elements.window?.addEventListener('click', (e) => {
                if (e.target === this.elements.window) {
                    this.close();
                }
            });
        }
    }

    setupKeyboardShortcuts() {
        document.addEventListener('keydown', (e) => {
            // Ctrl+M or Cmd+M to toggle
            if ((e.ctrlKey || e.metaKey) && e.key === 'm') {
                e.preventDefault();
                this.toggle();
            }
            // Escape to close
            if (e.key === 'Escape' && this.isOpen) {
                this.close();
            }
        });
    }

    toggle() {
        if (this.isOpen) {
            this.close();
        } else {
            this.open();
        }
    }

    open() {
        if (!this.userId) {
            console.error('User ID not set');
            return;
        }

        this.isOpen = true;
        this.elements.window.classList.add('active');
        this.elements.window.setAttribute('aria-hidden', 'false');
        this.elements.input.focus();
        this.hideBadge();
        this.scrollToBottom();
    }

    close() {
        console.log('[AI Chat] 📂 Fermeture du widget');
        this.isOpen = false;
        this.elements.window.classList.remove('active');
        this.elements.window.setAttribute('aria-hidden', 'true');
    }

    async sendMessage(messageText = null) {
        const text = messageText || this.elements.input?.value?.trim();
        const startTime = performance.now();
        
        console.log('[AI Chat] 📤 Envoi du message:', text);
        
        if (!text || this.isLoading) {
            console.warn('[AI Chat] ⚠️ Message vide ou requête en cours');
            return;
        }

        // Prevent multiple simultaneous requests
        if (this.isLoading) {
            console.warn('[AI Chat] ⚠️ Requête déjà en cours, ignorée');
            return;
        }

        // Clear input
        if (this.elements.input) {
            this.elements.input.value = '';
        }

        // Hide welcome message
        const welcome = this.elements.messages?.querySelector('.ai-chat-welcome');
        if (welcome) {
            welcome.style.display = 'none';
        }

        // Add user message
        this.addMessage('user', text);

        // Show typing indicator
        this.showTyping();

        // Update status
        this.updateStatus('typing', 'En train d\'écrire...');

        try {
            const requestPayload = {
                message: text,
                user_id: this.userId,
                conversation_history: this.conversationHistory.slice(-5), // Last 5 messages
            };
            
            console.log('[AI Chat] 🔗 URL API:', this.apiUrl);
            console.log('[AI Chat] 📦 Payload:', requestPayload);
            
            // Call API with timeout (augmenté à 60s pour les requêtes complexes)
            const controller = new AbortController();
            const timeoutId = setTimeout(() => {
                console.error('[AI Chat] ⏱️ Timeout après 60s');
                controller.abort();
            }, 60000); // 60s timeout

            const fetchStartTime = performance.now();
            console.log('[AI Chat] 🌐 Début de la requête fetch...');

            const response = await fetch(this.apiUrl, {
                method: 'POST',
                headers: {
                    'Content-Type': 'application/json',
                    'Accept': 'application/json',
                    'X-CSRF-TOKEN': this.getCSRFToken(),
                },
                body: JSON.stringify(requestPayload),
                signal: controller.signal,
            });

            const fetchTime = performance.now() - fetchStartTime;
            console.log(`[AI Chat] ✅ Réponse reçue en ${fetchTime.toFixed(2)}ms, Status: ${response.status}`);

            clearTimeout(timeoutId);

            if (!response.ok) {
                const errorText = await response.text();
                console.error('[AI Chat] ❌ Erreur HTTP:', {
                    status: response.status,
                    statusText: response.statusText,
                    body: errorText
                });
                throw new Error(`HTTP error! status: ${response.status}`);
            }

            const parseStartTime = performance.now();
            const data = await response.json();
            const parseTime = performance.now() - parseStartTime;
            console.log(`[AI Chat] 📄 JSON parsé en ${parseTime.toFixed(2)}ms`);
            console.log('[AI Chat] 📥 Données reçues:', data);

            if (data.success) {
                const totalTime = performance.now() - startTime;
                console.log(`[AI Chat] ✅ Succès total en ${totalTime.toFixed(2)}ms`);
                
                // Add AI response
                this.addMessage('ai', data.response);
                
                // Update conversation history
                this.conversationHistory.push(
                    { role: 'user', content: text },
                    { role: 'assistant', content: data.response }
                );
                
                // Keep only last 50 messages in memory
                if (this.conversationHistory.length > 50) {
                    this.conversationHistory = this.conversationHistory.slice(-50);
                }
                
                this.saveHistory();

                // Speak response if voice enabled
                if (this.voiceEnabled && window.aiVoiceSynthesis) {
                    console.log('[AI Chat] 🔊 Lecture vocale activée');
                    window.aiVoiceSynthesis.speak(data.response);
                }
            } else {
                console.error('[AI Chat] ❌ Réponse non réussie:', data);
                this.addMessage('ai', data.response || 'Désolé, une erreur est survenue. Veuillez réessayer.');
            }
        } catch (error) {
            const totalTime = performance.now() - startTime;
            console.error(`[AI Chat] ❌ Erreur après ${totalTime.toFixed(2)}ms:`, {
                name: error.name,
                message: error.message,
                stack: error.stack
            });
            
            if (error.name === 'AbortError') {
                console.error('[AI Chat] ⏱️ Timeout - La requête a pris trop de temps');
                this.addMessage('ai', '⏱️ La requête a pris trop de temps. Veuillez réessayer.');
            } else if (error.name === 'TypeError' && error.message.includes('fetch')) {
                console.error('[AI Chat] 🌐 Erreur réseau - Impossible de contacter le serveur');
                this.addMessage('ai', '❌ Erreur de connexion. Vérifiez que le serveur AI Assistant est démarré.');
            } else {
                console.error('[AI Chat] ❌ Erreur inconnue:', error);
                this.addMessage('ai', '❌ Erreur de connexion. Vérifiez votre connexion internet.');
            }
        } finally {
            this.hideTyping();
            this.updateStatus('online', 'En ligne');
            this.scrollToBottom();
        }
    }

    addMessage(type, content, timestamp = null) {
        if (!this.elements.messages) return;

        const messageDiv = document.createElement('div');
        messageDiv.className = `ai-chat-message ${type}`;

        const time = timestamp || new Date().toLocaleTimeString('fr-FR', { 
            hour: '2-digit', 
            minute: '2-digit' 
        });

        if (type === 'user') {
            messageDiv.innerHTML = `
                <div class="ai-chat-message-avatar">
                    <i class="fas fa-user"></i>
                </div>
                <div class="ai-chat-message-content">
                    ${this.formatMessage(content)}
                    <div class="ai-chat-message-time">${time}</div>
                </div>
            `;
        } else {
            messageDiv.innerHTML = `
                <div class="ai-chat-message-avatar">
                    <i class="fas fa-robot"></i>
                </div>
                <div class="ai-chat-message-content">
                    ${this.formatMessage(content)}
                    <div class="ai-chat-message-time">${time}</div>
                </div>
            `;
        }

        this.elements.messages.appendChild(messageDiv);
        this.scrollToBottom();
    }

    formatMessage(text) {
        // Simple markdown formatting
        let formatted = text
            // Bold
            .replace(/\*\*(.+?)\*\*/g, '<strong>$1</strong>')
            // Italic
            .replace(/\*(.+?)\*/g, '<em>$1</em>')
            // Code
            .replace(/`(.+?)`/g, '<code>$1</code>')
            // Line breaks
            .replace(/\n/g, '<br>')
            // Lists
            .replace(/^[-•]\s(.+)$/gm, '<li>$1</li>')
            .replace(/(<li>.*<\/li>)/s, '<ul>$1</ul>');

        // Wrap in paragraphs if needed
        if (!formatted.includes('<p>') && !formatted.includes('<ul>')) {
            formatted = formatted.split('<br>').map(p => `<p>${p}</p>`).join('');
        }

        return formatted;
    }

    showTyping() {
        this.isLoading = true;
        if (this.elements.typing) {
            this.elements.typing.style.display = 'flex';
        }
        if (this.elements.sendBtn) {
            this.elements.sendBtn.disabled = true;
        }
        this.scrollToBottom();
    }

    hideTyping() {
        this.isLoading = false;
        if (this.elements.typing) {
            this.elements.typing.style.display = 'none';
        }
        if (this.elements.sendBtn) {
            this.elements.sendBtn.disabled = false;
        }
    }

    updateStatus(status, text) {
        if (this.elements.status) {
            this.elements.status.className = `ai-chat-status ${status}`;
        }
        if (this.elements.statusText) {
            this.elements.statusText.textContent = text;
        }
    }

    scrollToBottom() {
        setTimeout(() => {
            if (this.elements.messages) {
                this.elements.messages.scrollTop = this.elements.messages.scrollHeight;
            }
        }, 100);
    }

    showBadge(count = 1) {
        if (this.elements.badge) {
            this.elements.badge.textContent = count;
            this.elements.badge.style.display = 'flex';
        }
    }

    hideBadge() {
        if (this.elements.badge) {
            this.elements.badge.style.display = 'none';
        }
    }

    saveHistory() {
        try {
            // Only save last 20 messages to localStorage to avoid quota issues
            const recentHistory = this.conversationHistory.slice(-20);
            localStorage.setItem('ai_chat_history', JSON.stringify(recentHistory));
        } catch (e) {
            console.warn('Could not save history to localStorage:', e);
            // If quota exceeded, clear old data
            if (e.name === 'QuotaExceededError') {
                try {
                    localStorage.removeItem('ai_chat_history');
                    const recentHistory = this.conversationHistory.slice(-10);
                    localStorage.setItem('ai_chat_history', JSON.stringify(recentHistory));
                } catch (e2) {
                    console.error('Could not save history even after clearing:', e2);
                }
            }
        }
    }

    loadHistory() {
        try {
            const saved = localStorage.getItem('ai_chat_history');
            if (saved) {
                this.conversationHistory = JSON.parse(saved);
                // Optionally restore messages to UI (limit to last 10)
                const recent = this.conversationHistory.slice(-10);
                // Don't auto-restore to keep UI clean, but keep in memory for context
            }
        } catch (e) {
            console.warn('Could not load history from localStorage:', e);
        }
    }

    saveSettings() {
        try {
            const settings = {
                voice_enabled: this.voiceEnabled,
            };
            localStorage.setItem('ai_chat_settings', JSON.stringify(settings));
        } catch (e) {
            console.warn('Could not save settings to localStorage:', e);
        }
    }

    loadSettings() {
        try {
            const saved = localStorage.getItem('ai_chat_settings');
            if (saved) {
                const settings = JSON.parse(saved);
                this.voiceEnabled = settings.voice_enabled !== false;
                if (this.elements.voiceToggle) {
                    this.elements.voiceToggle.classList.toggle('active', this.voiceEnabled);
                }
            }
        } catch (e) {
            console.warn('Could not load settings from localStorage:', e);
        }
    }

    getCSRFToken() {
        const token = document.querySelector('meta[name="csrf-token"]');
        return token ? token.getAttribute('content') : '';
    }

    // Debounce helper
    debounce(func, wait) {
        let timeout;
        return function executedFunction(...args) {
            const later = () => {
                clearTimeout(timeout);
                func(...args);
            };
            clearTimeout(timeout);
            timeout = setTimeout(later, wait);
        };
    }

    setUserId(userId) {
        this.userId = userId;
    }

    setApiUrl(url) {
        this.apiUrl = url;
    }
}
