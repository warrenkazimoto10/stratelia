// Fonction partagée pour implémenter la fonctionnalité de mention "@" dans CKEditor 5
// Cette fonction est utilisée par create.blade.php et edit.blade.php

function implementMentionFeature(editor, mentionItems) {
    let mentionPopup = null;
    let currentQuery = '';
    let selectedIndex = 0;
    
    // Créer le popup d'autocomplétion
    function createMentionPopup() {
        if (mentionPopup) return mentionPopup;
        
        const popup = document.createElement('div');
        popup.id = 'mention-popup-' + Math.random().toString(36).substr(2, 9);
        popup.className = 'mention-popup';
        popup.style.cssText = 'display: none; position: fixed; background: white; border: 1px solid #ddd; border-radius: 8px; box-shadow: 0 4px 12px rgba(0,0,0,0.15); max-height: 300px; overflow-y: auto; z-index: 10000; min-width: 300px;';
        document.body.appendChild(popup);
        return popup;
    }
    
    // Afficher les suggestions
    function showSuggestions(query, position) {
        mentionPopup = createMentionPopup();
        currentQuery = query.toLowerCase();
        
        // Filtrer les éléments selon la requête
        const filtered = mentionItems.filter(item => {
            const searchText = `${item.code} ${item.libelle} ${item.typeLabel}`.toLowerCase();
            return searchText.includes(currentQuery);
        });
        
        if (filtered.length === 0) {
            mentionPopup.style.display = 'none';
            return;
        }
        
        selectedIndex = 0;
        
        // Créer le contenu HTML
        mentionPopup.innerHTML = filtered.map((item, index) => {
            const isSelected = index === selectedIndex ? 'selected' : '';
            return `
                <div class="mention-item ${isSelected}" 
                     data-index="${index}" 
                     data-code="${item.code}" 
                     data-type="${item.type}"
                     style="padding: 10px 15px; cursor: pointer; border-bottom: 1px solid #f0f0f0; ${isSelected ? 'background: #f0f7ff;' : ''}">
                    <div style="font-weight: bold; color: #333; margin-bottom: 4px;">${item.typeLabel} ${item.code}</div>
                    <div style="font-size: 0.9em; color: #666;">${item.libelle}</div>
                </div>
            `;
        }).join('');
        
        // Afficher le popup
        mentionPopup.style.display = 'block';
        mentionPopup.style.left = position.x + 'px';
        mentionPopup.style.top = (position.y - mentionPopup.offsetHeight - 10) + 'px';
        
        // Ajuster la position si le popup dépasse de l'écran
        const rect = mentionPopup.getBoundingClientRect();
        if (rect.right > window.innerWidth) {
            mentionPopup.style.left = (position.x - mentionPopup.offsetWidth) + 'px';
        }
        if (rect.top < 0) {
            mentionPopup.style.top = (position.y + 25) + 'px';
        }
        
        // Gestion du hover
        mentionPopup.querySelectorAll('.mention-item').forEach((item, index) => {
            item.addEventListener('mouseenter', () => {
                selectedIndex = index;
                updateSelection();
            });
            
            item.addEventListener('click', () => {
                insertMention(filtered[index], editor);
                hideSuggestions();
            });
        });
    }
    
    // Mettre à jour la sélection visuelle
    function updateSelection() {
        if (!mentionPopup) return;
        
        mentionPopup.querySelectorAll('.mention-item').forEach((item, index) => {
            if (index === selectedIndex) {
                item.classList.add('selected');
                item.style.background = '#f0f7ff';
                // Scroll vers l'élément sélectionné
                item.scrollIntoView({ block: 'nearest', behavior: 'smooth' });
            } else {
                item.classList.remove('selected');
                item.style.background = '';
            }
        });
    }
    
    // Insérer la mention dans l'éditeur
    function insertMention(item, editor) {
        editor.model.change(writer => {
            const selection = editor.model.document.selection;
            const range = selection.getFirstRange();
            
            if (!range) return;
            
            const position = range.start;
            const mentionText = `${item.typeLabel} ${item.code}`;
            
            // Obtenir le contenu actuel pour trouver "@"
            const data = editor.getData();
            const htmlText = new DOMParser().parseFromString(data, 'text/html').body.textContent || '';
            
            // Méthode simplifiée : remplacer le dernier "@" + texte après dans le HTML
            // Puis réinsérer le HTML modifié
            const parts = htmlText.split('@');
            if (parts.length > 1) {
                const lastPart = parts[parts.length - 1];
                const beforeAt = parts.slice(0, -1).join('@');
                const afterAt = lastPart.split(/\s/)[0]; // Texte après "@" jusqu'au premier espace
                const rest = lastPart.substring(afterAt.length);
                
                const newText = beforeAt + mentionText + rest;
                
                // Utiliser une approche plus simple : insérer le texte directement
                const modelRoot = editor.model.document.getRoot();
                const walker = writer.createRangeIn(modelRoot).getWalker();
                
                // Trouver et remplacer "@" + texte
                let found = false;
                for (const value of walker) {
                    if (value.item.is('$textProxy')) {
                        const text = value.item.data;
                        const atIndex = text.lastIndexOf('@');
                        if (atIndex !== -1) {
                            const textAfterAt = text.substring(atIndex + 1).split(/\s/)[0];
                            if (textAfterAt) {
                                const startPos = writer.createPositionAt(value.item.parent, value.offset + atIndex);
                                const endPos = writer.createPositionAt(value.item.parent, value.offset + atIndex + 1 + textAfterAt.length);
                                
                                writer.remove(writer.createRange(startPos, endPos));
                                writer.insertText(mentionText, startPos);
                                found = true;
                                break;
                            }
                        }
                    }
                }
                
                // Si on n'a pas trouvé, insérer simplement le texte à la position actuelle
                if (!found) {
                    writer.insertText(mentionText + ' ', position);
                }
            } else {
                // Pas de "@" trouvé, insérer simplement
                writer.insertText(mentionText + ' ', position);
            }
        });
    }
    
    // Cacher les suggestions
    function hideSuggestions() {
        if (mentionPopup) {
            mentionPopup.style.display = 'none';
            selectedIndex = 0;
            currentQuery = '';
        }
    }
    
    // Détecter la frappe "@" et le texte suivant
    editor.editing.view.document.on('keydown', (evt, data) => {
        if (data.keyCode === 27) { // ESC
            hideSuggestions();
            return;
        }
        
        if (data.keyCode === 13 || data.keyCode === 9) { // Enter ou Tab
            if (mentionPopup && mentionPopup.style.display !== 'none') {
                const filtered = mentionItems.filter(item => {
                    const searchText = `${item.code} ${item.libelle} ${item.typeLabel}`.toLowerCase();
                    return searchText.includes(currentQuery);
                });
                
                if (filtered[selectedIndex]) {
                    evt.stop();
                    data.preventDefault();
                    insertMention(filtered[selectedIndex], editor);
                    hideSuggestions();
                }
                return;
            }
        }
        
        if (data.keyCode === 38) { // Flèche haut
            if (mentionPopup && mentionPopup.style.display !== 'none') {
                evt.stop();
                const filtered = mentionItems.filter(item => {
                    const searchText = `${item.code} ${item.libelle} ${item.typeLabel}`.toLowerCase();
                    return searchText.includes(currentQuery);
                });
                selectedIndex = Math.max(0, selectedIndex - 1);
                updateSelection();
            }
            return;
        }
        
        if (data.keyCode === 40) { // Flèche bas
            if (mentionPopup && mentionPopup.style.display !== 'none') {
                evt.stop();
                const filtered = mentionItems.filter(item => {
                    const searchText = `${item.code} ${item.libelle} ${item.typeLabel}`.toLowerCase();
                    return searchText.includes(currentQuery);
                });
                selectedIndex = Math.min(filtered.length - 1, selectedIndex + 1);
                updateSelection();
            }
            return;
        }
    }, { priority: 'high' });
    
    // Observer les changements de texte pour détecter "@"
    let checkMentionTimeout;
    editor.model.document.on('change:data', () => {
        clearTimeout(checkMentionTimeout);
        
        checkMentionTimeout = setTimeout(() => {
            try {
                const selection = editor.model.document.selection;
                const range = selection.getFirstRange();
                
                if (!range) {
                    hideSuggestions();
                    return;
                }
                
                // Obtenir le contenu HTML pour analyser
                const data = editor.getData();
                const htmlDoc = new DOMParser().parseFromString(data, 'text/html');
                const textContent = htmlDoc.body.textContent || '';
                
                // Obtenir la position du curseur dans le texte
                const position = range.start;
                const viewPosition = editor.editing.view.domConverter.modelToViewPosition(position, editor.editing.view.document);
                
                if (!viewPosition) {
                    hideSuggestions();
                    return;
                }
                
                // Obtenir la position DOM
                const domEditor = editor.ui.element;
                const editorContent = domEditor.querySelector('.ck-content');
                
                if (!editorContent) {
                    hideSuggestions();
                    return;
                }
                
                // Créer une sélection pour obtenir le texte avant le curseur
                const sel = window.getSelection();
                if (!sel.rangeCount) {
                    hideSuggestions();
                    return;
                }
                
                const domRange = sel.getRangeAt(0);
                const range2 = document.createRange();
                range2.selectNodeContents(editorContent);
                range2.setEnd(domRange.startContainer, domRange.startOffset);
                const textBeforeCursor = range2.toString();
                
                // Chercher le dernier "@" dans le texte avant le curseur
                const lastAtIndex = textBeforeCursor.lastIndexOf('@');
                
                if (lastAtIndex !== -1) {
                    const textAfterAt = textBeforeCursor.substring(lastAtIndex + 1);
                    
                    // Si on a "@" suivi de texte (sans espace, ni retour à la ligne)
                    if (!textAfterAt.includes(' ') && !textAfterAt.includes('\n') && textAfterAt.length >= 0) {
                        const query = textAfterAt.toLowerCase();
                        
                        // Obtenir la position visuelle pour le popup
                        const rect = domRange.getBoundingClientRect();
                        
                        showSuggestions(query, {
                            x: rect.left + window.scrollX,
                            y: rect.top + window.scrollY - 10
                        });
                    } else {
                        hideSuggestions();
                    }
                } else {
                    hideSuggestions();
                }
            } catch (error) {
                console.error('Erreur détection mention:', error);
                hideSuggestions();
            }
        }, 150); // Petit délai pour laisser le DOM se mettre à jour
    });
    
    // Cacher le popup si on clique ailleurs
    document.addEventListener('click', (e) => {
        if (mentionPopup && !mentionPopup.contains(e.target) && !e.target.closest('.ck-editor')) {
            hideSuggestions();
        }
    });
}
