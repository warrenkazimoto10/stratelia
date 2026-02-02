/**
 * 🔍 Script de recherche hiérarchique simple
 * Recherche directe dans les tableaux affichés
 * Supporte les codes hiérarchiques : P1, P1.OS1, P1.OS1.PIL1, etc.
 */

class SimpleHierarchicalSearch {
    constructor() {
        this.init();
    }

    init() {
        console.log('🔍 Système de recherche hiérarchique simple initialisé');
        this.setupGlobalSearch();
    }

    /**
     * Configurer la recherche globale
     */
    setupGlobalSearch() {
        // Observer les changements Livewire pour réinitialiser la recherche (si Livewire est disponible)
        if (typeof Livewire !== 'undefined') {
            document.addEventListener('livewire:init', () => {
                if (typeof Livewire !== 'undefined' && Livewire.hook) {
                    Livewire.hook('morph.updated', () => {
                        setTimeout(() => this.initializeSearchBoxes(), 100);
                    });
                }
            });
        }

        // Initialiser les boîtes de recherche existantes
        document.addEventListener('DOMContentLoaded', () => {
            this.initializeSearchBoxes();
        });
    }

    /**
     * Initialiser toutes les boîtes de recherche
     */
    initializeSearchBoxes() {
        // Rechercher toutes les boîtes de recherche avec la classe search-container
        const searchBoxes = document.querySelectorAll('.search-container');
        
        searchBoxes.forEach(box => {
            const input = box.querySelector('input[type="text"]');
            if (input && !input.dataset.searchInitialized) {
                this.setupSearchBox(input, box);
                input.dataset.searchInitialized = 'true';
            }
        });
    }

    /**
     * Configurer une boîte de recherche
     */
    setupSearchBox(input, container) {
        const searchId = input.id || `search_${Date.now()}`;
        
        // Événement de saisie avec debounce
        let debounceTimer;
        input.addEventListener('input', (e) => {
            clearTimeout(debounceTimer);
            debounceTimer = setTimeout(() => {
                this.performSearch(input, container);
            }, 150);
        });

        // Événement de touche Escape pour effacer
        input.addEventListener('keydown', (e) => {
            if (e.key === 'Escape') {
                this.clearSearch(input, container);
            }
        });

        console.log(`✅ Boîte de recherche "${searchId}" initialisée`);
    }

    /**
     * Effectuer la recherche
     */
    performSearch(input, container) {
        const searchTerm = input.value.toLowerCase().trim();
        const table = this.findAssociatedTable(container);
        
        if (!table) {
            console.warn('Tableau non trouvé pour la recherche');
            return;
        }

        const rows = table.querySelectorAll('tbody tr');
        let visibleCount = 0;

        rows.forEach(row => {
            const shouldShow = this.rowMatchesSearch(row, searchTerm);
            
            if (shouldShow) {
                row.style.display = '';
                row.classList.remove('search-hidden');
                visibleCount++;
                this.highlightMatches(row, searchTerm);
            } else {
                row.style.display = 'none';
                row.classList.add('search-hidden');
                this.removeHighlights(row);
            }
        });

        // Mettre à jour les statistiques
        this.updateSearchStats(container, visibleCount, rows.length);
        
        // Afficher/masquer le message "aucun résultat"
        this.updateEmptyState(container, visibleCount, searchTerm);
        
        // Mettre à jour l'indicateur visuel
        this.updateSearchIndicator(input, searchTerm);

        console.log(`🔍 Recherche "${searchTerm}" - ${visibleCount} résultats trouvés`);
    }

    /**
     * Vérifier si une ligne correspond à la recherche
     */
    rowMatchesSearch(row, searchTerm) {
        if (!searchTerm) return true;

        // Recherche normale sur le texte
        const searchableText = this.extractSearchableText(row);
        if (searchableText.toLowerCase().includes(searchTerm)) {
            return true;
        }

        // Recherche intelligente sur les codes hiérarchiques
        if (this.matchesHierarchicalCode(row, searchTerm)) {
            return true;
        }

        return false;
    }

    /**
     * Vérifier si une ligne correspond à un code hiérarchique
     */
    matchesHierarchicalCode(row, searchTerm) {
        // Patterns de codes hiérarchiques
        const patterns = [
            /^p(\d+)$/i,                                    // P1, P2, P3...
            /^p(\d+)\.os(\d+)$/i,                           // P1.OS1, P2.OS3...
            /^p(\d+)\.os(\d+)\.pil(\d+)$/i,                 // P1.OS1.PIL1...
            /^p(\d+)\.os(\d+)\.pil(\d+)\.act(\d+)$/i,       // P1.OS1.PIL1.ACT1...
            /^p(\d+)\.os(\d+)\.pil(\d+)\.act(\d+)\.sa(\d+)$/i, // P1.OS1.PIL1.ACT1.SA1...
            /^os(\d+)$/i,                                    // OS1, OS2...
            /^pil(\d+)$/i,                                   // PIL1, PIL2...
            /^act(\d+)$/i,                                   // ACT1, ACT2...
            /^sa(\d+)$/i                                     // SA1, SA2...
        ];

        // Vérifier si le terme correspond à un pattern
        let matchedPattern = null;
        let matches = null;

        for (const pattern of patterns) {
            matches = searchTerm.match(pattern);
            if (matches) {
                matchedPattern = pattern;
                break;
            }
        }

        if (!matchedPattern) return false;

        // Extraire les informations du code hiérarchique
        const codeInfo = this.extractHierarchicalCodeInfo(matches, matchedPattern);
        
        // Vérifier la correspondance dans la ligne
        return this.rowMatchesHierarchicalCode(row, codeInfo);
    }

    /**
     * Extraire les informations d'un code hiérarchique
     */
    extractHierarchicalCodeInfo(matches, pattern) {
        const codeInfo = {
            pilier: null,
            objectifStrategique: null,
            objectifSpecifique: null,
            action: null,
            sousAction: null
        };

        if (pattern.source.includes('p(\\d+)')) {
            codeInfo.pilier = matches[1];
        }
        if (pattern.source.includes('os(\\d+)')) {
            codeInfo.objectifStrategique = matches[pattern.source.includes('p(\\d+)\\.') ? 2 : 1];
        }
        if (pattern.source.includes('pil(\\d+)')) {
            codeInfo.objectifSpecifique = matches[pattern.source.includes('p(\\d+)\\.os(\\d+)\\.') ? 3 : 1];
        }
        if (pattern.source.includes('act(\\d+)')) {
            codeInfo.action = matches[pattern.source.includes('p(\\d+)\\.os(\\d+)\\.pil(\\d+)\\.') ? 4 : 1];
        }
        if (pattern.source.includes('sa(\\d+)')) {
            codeInfo.sousAction = matches[pattern.source.includes('p(\\d+)\\.os(\\d+)\\.pil(\\d+)\\.act(\\d+)\\.') ? 5 : 1];
        }

        return codeInfo;
    }

    /**
     * Vérifier si une ligne correspond à un code hiérarchique spécifique
     */
    rowMatchesHierarchicalCode(row, codeInfo) {
        const rowCodes = this.extractCodesFromRow(row);
        
        // Vérifier chaque niveau de la hiérarchie
        if (codeInfo.pilier && !this.codeMatches(rowCodes.pilier, codeInfo.pilier)) {
            return false;
        }
        if (codeInfo.objectifStrategique && !this.codeMatches(rowCodes.objectifStrategique, codeInfo.objectifStrategique)) {
            return false;
        }
        if (codeInfo.objectifSpecifique && !this.codeMatches(rowCodes.objectifSpecifique, codeInfo.objectifSpecifique)) {
            return false;
        }
        if (codeInfo.action && !this.codeMatches(rowCodes.action, codeInfo.action)) {
            return false;
        }
        if (codeInfo.sousAction && !this.codeMatches(rowCodes.sousAction, codeInfo.sousAction)) {
            return false;
        }

        return true;
    }

    /**
     * Extraire tous les codes d'une ligne
     */
    extractCodesFromRow(row) {
        const codes = {
            pilier: null,
            objectifStrategique: null,
            objectifSpecifique: null,
            action: null,
            sousAction: null
        };

        const cells = row.querySelectorAll('td');
        cells.forEach(cell => {
            const cellText = cell.textContent.trim();
            this.extractCodesFromText(cellText, codes);
            
            // Chercher aussi dans les badges et spans
            const badges = cell.querySelectorAll('.badge, span');
            badges.forEach(badge => {
                this.extractCodesFromText(badge.textContent.trim(), codes);
            });
        });

        return codes;
    }

    /**
     * Extraire les codes d'un texte
     */
    extractCodesFromText(text, codes) {
        const patterns = {
            pilier: /p(\d+)/i,
            objectifStrategique: /os(\d+)/i,
            objectifSpecifique: /pil(\d+)/i,
            action: /act(\d+)/i,
            sousAction: /sa(\d+)/i
        };

        // Chercher chaque type de code
        for (const [type, pattern] of Object.entries(patterns)) {
            const match = text.match(pattern);
            if (match && !codes[type]) {
                codes[type] = match[1];
            }
        }

        // Chercher les codes complets hiérarchiques
        const hierarchicalPattern = /(p\d+\.os\d+\.pil\d+\.act\d+\.sa\d+)|(p\d+\.os\d+\.pil\d+\.act\d+)|(p\d+\.os\d+\.pil\d+)|(p\d+\.os\d+)|(p\d+)/gi;
        const hierarchicalMatches = text.match(hierarchicalPattern);
        
        if (hierarchicalMatches) {
            hierarchicalMatches.forEach(match => {
                this.parseHierarchicalCode(match, codes);
            });
        }
    }

    /**
     * Parser un code hiérarchique complet
     */
    parseHierarchicalCode(code, codes) {
        const parts = code.toLowerCase().split('.');
        
        parts.forEach(part => {
            if (part.startsWith('p') && !codes.pilier) {
                codes.pilier = part.substring(1);
            } else if (part.startsWith('os') && !codes.objectifStrategique) {
                codes.objectifStrategique = part.substring(2);
            } else if (part.startsWith('pil') && !codes.objectifSpecifique) {
                codes.objectifSpecifique = part.substring(3);
            } else if (part.startsWith('act') && !codes.action) {
                codes.action = part.substring(3);
            } else if (part.startsWith('sa') && !codes.sousAction) {
                codes.sousAction = part.substring(2);
            }
        });
    }

    /**
     * Vérifier si un code correspond
     */
    codeMatches(rowCode, searchCode) {
        if (!rowCode || !searchCode) return false;
        return rowCode === searchCode;
    }

    /**
     * Extraire le texte recherchable d'une ligne
     */
    extractSearchableText(row) {
        const cells = row.querySelectorAll('td');
        let text = '';

        cells.forEach(cell => {
            if (!cell.querySelector('.btn-group') && !cell.querySelector('.btn-action')) {
                text += ' ' + cell.textContent.trim();
            }
        });

        return text;
    }

    /**
     * Trouver le tableau associé à une boîte de recherche
     */
    findAssociatedTable(container) {
        let next = container.nextElementSibling;
        while (next) {
            const table = next.querySelector('table');
            if (table) {
                return table;
            }
            next = next.nextElementSibling;
        }
        return null;
    }

    /**
     * Mettre en surbrillance les correspondances
     */
    highlightMatches(row, searchTerm) {
        if (!searchTerm) return;

        const cells = row.querySelectorAll('td');
        cells.forEach(cell => {
            if (!cell.querySelector('.btn-group') && !cell.querySelector('.btn-action')) {
                this.highlightTextInElement(cell, searchTerm);
            }
        });
    }

    /**
     * Mettre en surbrillance le texte dans un élément
     */
    highlightTextInElement(element, searchTerm) {
        const walker = document.createTreeWalker(
            element,
            NodeFilter.SHOW_TEXT,
            null,
            false
        );

        const textNodes = [];
        let node;
        while (node = walker.nextNode()) {
            textNodes.push(node);
        }

        textNodes.forEach(textNode => {
            const text = textNode.textContent;
            const regex = new RegExp(`(${this.escapeRegex(searchTerm)})`, 'gi');
            
            if (regex.test(text)) {
                const highlightedText = text.replace(regex, '<mark class="search-highlight">$1</mark>');
                const span = document.createElement('span');
                span.innerHTML = highlightedText;
                textNode.parentNode.replaceChild(span, textNode);
            }
        });
    }

    /**
     * Supprimer les surbrillances
     */
    removeHighlights(row) {
        const highlights = row.querySelectorAll('.search-highlight');
        highlights.forEach(highlight => {
            const parent = highlight.parentNode;
            parent.replaceChild(document.createTextNode(highlight.textContent), highlight);
            parent.normalize();
        });
    }

    /**
     * Échapper les caractères spéciaux regex
     */
    escapeRegex(string) {
        return string.replace(/[.*+?^${}()|[\]\\]/g, '\\$&');
    }

    /**
     * Mettre à jour les statistiques de recherche
     */
    updateSearchStats(container, visibleCount, totalCount) {
        const countElement = container.querySelector('.search-count');
        if (countElement) {
            countElement.textContent = visibleCount === totalCount ? totalCount : `${visibleCount}/${totalCount}`;
        }
    }

    /**
     * Mettre à jour l'état vide
     */
    updateEmptyState(container, visibleCount, searchTerm) {
        const table = this.findAssociatedTable(container);
        if (!table) return;

        // Supprimer l'ancien message
        const existingMessage = table.parentNode.querySelector('.search-no-results');
        if (existingMessage) {
            existingMessage.remove();
        }

        // Ajouter un message si aucun résultat
        if (visibleCount === 0 && searchTerm.trim()) {
            const message = document.createElement('div');
            message.className = 'search-no-results alert alert-warning mt-3';
            message.innerHTML = `
                <i class="fas fa-search me-2"></i>
                <strong>Aucun résultat trouvé</strong><br>
                Aucun élément ne correspond à votre recherche "<em>${searchTerm}</em>".<br>
                <small class="text-muted">Essayez avec un code hiérarchique comme P1, P1.OS1, P1.OS1.PIL1, etc.</small>
                <button class="btn btn-sm btn-outline-secondary ms-2" onclick="simpleHierarchicalSearch.clearSearch(this)">
                    <i class="fas fa-times me-1"></i>Effacer
                </button>
            `;
            table.parentNode.appendChild(message);
        }
    }

    /**
     * Mettre à jour l'indicateur de recherche
     */
    updateSearchIndicator(input, searchTerm) {
        if (searchTerm.trim()) {
            input.classList.add('search-active');
        } else {
            input.classList.remove('search-active');
        }
    }

    /**
     * Effacer une recherche
     */
    clearSearch(button) {
        const container = button.closest('.search-container') || button.closest('.alert').previousElementSibling;
        const input = container.querySelector('input[type="text"]');
        
        if (input) {
            input.value = '';
            this.performSearch(input, container);
            input.focus();
        }
    }
}

// Initialiser le système de recherche
const simpleHierarchicalSearch = new SimpleHierarchicalSearch();

// Exposer globalement
window.simpleHierarchicalSearch = simpleHierarchicalSearch;

// CSS pour la recherche
const searchStyles = `
<style>
.search-active {
    border-color: #007bff !important;
    box-shadow: 0 0 0 0.2rem rgba(0,123,255,0.25) !important;
}

.search-highlight {
    background-color: #fff3cd;
    color: #856404;
    padding: 1px 2px;
    border-radius: 2px;
    font-weight: 600;
}

.search-hidden {
    display: none !important;
}

.search-no-results {
    text-align: center;
    margin: 1rem 0;
}

/* Animation pour les résultats */
@keyframes fadeIn {
    from { opacity: 0; transform: translateY(-5px); }
    to { opacity: 1; transform: translateY(0); }
}

tbody tr:not(.search-hidden) {
    animation: fadeIn 0.3s ease;
}
</style>
`;

// Injecter les styles
document.head.insertAdjacentHTML('beforeend', searchStyles);

console.log('🚀 Système de recherche hiérarchique simple chargé et prêt');
console.log('🔍 Recherche intelligente sur codes hiérarchiques activée');
console.log('📋 Exemples: P1, P1.OS1, P1.OS1.PIL1, P1.OS1.PIL1.ACT1, P1.OS1.PIL1.ACT1.SA1');
