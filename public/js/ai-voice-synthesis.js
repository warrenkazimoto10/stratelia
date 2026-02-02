/**
 * Widget Chat IA - Synthèse Vocale
 */

class AIVoiceSynthesis {
    constructor() {
        this.synthesis = window.speechSynthesis;
        this.utterance = null;
        this.isSpeaking = false;
        this.isPaused = false;
        this.currentText = '';
        
        this.init();
    }

    init() {
        if (!this.isSupported()) {
            console.warn('Speech Synthesis not supported');
            return;
        }

        // Load voices
        this.loadVoices();
        
        // Some browsers load voices asynchronously
        if (this.synthesis.onvoiceschanged !== undefined) {
            this.synthesis.onvoiceschanged = () => this.loadVoices();
        }
    }

    isSupported() {
        return 'speechSynthesis' in window;
    }

    loadVoices() {
        this.voices = this.synthesis.getVoices();
    }

    getFrenchVoice() {
        // Try to find a French voice
        const frenchVoices = this.voices.filter(voice => 
            voice.lang.startsWith('fr') || voice.lang.includes('French')
        );

        if (frenchVoices.length > 0) {
            // Prefer female voices (usually more natural)
            const femaleVoice = frenchVoices.find(voice => 
                voice.name.includes('Female') || voice.name.includes('Femme')
            );
            return femaleVoice || frenchVoices[0];
        }

        // Fallback to default voice
        return this.voices.find(voice => voice.default) || this.voices[0];
    }

    speak(text, options = {}) {
        if (!this.isSupported()) {
            return;
        }

        // Stop any current speech
        this.stop();

        // Clean text (remove markdown, HTML tags, etc.)
        const cleanText = this.cleanText(text);

        if (!cleanText.trim()) {
            return;
        }

        this.currentText = cleanText;
        this.utterance = new SpeechSynthesisUtterance(cleanText);

        // Configure voice
        const voice = this.getFrenchVoice();
        if (voice) {
            this.utterance.voice = voice;
        }
        this.utterance.lang = 'fr-FR';

        // Configure speech parameters
        this.utterance.rate = options.rate || 1.0;
        this.utterance.pitch = options.pitch || 1.0;
        this.utterance.volume = options.volume || 1.0;

        // Setup events
        this.utterance.onstart = () => {
            this.isSpeaking = true;
            this.isPaused = false;
            this.updateUI(true);
        };

        this.utterance.onend = () => {
            this.isSpeaking = false;
            this.isPaused = false;
            this.updateUI(false);
        };

        this.utterance.onerror = (event) => {
            console.error('Speech synthesis error:', event.error);
            this.isSpeaking = false;
            this.updateUI(false);
        };

        // Speak
        this.synthesis.speak(this.utterance);
    }

    pause() {
        if (this.isSpeaking && !this.isPaused) {
            this.synthesis.pause();
            this.isPaused = true;
            this.updateUI(true, true);
        }
    }

    resume() {
        if (this.isPaused) {
            this.synthesis.resume();
            this.isPaused = false;
            this.updateUI(true, false);
        }
    }

    stop() {
        if (this.synthesis.speaking) {
            this.synthesis.cancel();
        }
        this.isSpeaking = false;
        this.isPaused = false;
        this.updateUI(false);
    }

    cleanText(text) {
        // Remove markdown formatting
        let clean = text
            .replace(/\*\*(.+?)\*\*/g, '$1') // Bold
            .replace(/\*(.+?)\*/g, '$1') // Italic
            .replace(/`(.+?)`/g, '$1') // Code
            .replace(/#{1,6}\s/g, '') // Headers
            .replace(/\[(.+?)\]\(.+?\)/g, '$1') // Links
            .replace(/!\[.+?\]\(.+?\)/g, '') // Images
            .replace(/```[\s\S]*?```/g, '') // Code blocks
            .replace(/`(.+?)`/g, '$1') // Inline code
            .replace(/\n{2,}/g, '. ') // Multiple newlines
            .replace(/\n/g, '. ') // Single newlines
            .replace(/\s{2,}/g, ' ') // Multiple spaces
            .trim();

        return clean;
    }

    updateUI(speaking, paused = false) {
        // Update status indicator if needed
        const status = document.getElementById('ai-chat-status');
        const statusText = document.getElementById('ai-chat-status-text');
        
        if (status && statusText) {
            if (speaking && !paused) {
                status.classList.add('typing');
                statusText.textContent = 'En train de parler...';
            } else if (paused) {
                status.classList.add('typing');
                statusText.textContent = 'En pause...';
            } else {
                status.classList.remove('typing');
                statusText.textContent = 'En ligne';
            }
        }
    }

    setRate(rate) {
        this.rate = Math.max(0.1, Math.min(10, rate));
    }

    setPitch(pitch) {
        this.pitch = Math.max(0, Math.min(2, pitch));
    }

    setVolume(volume) {
        this.volume = Math.max(0, Math.min(1, volume));
    }
}
