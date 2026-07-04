/**
 * UniLib — Instant AJAX search Suggestions JS
 * 
 * Wire up debounced keyup events to fetch search suggestions
 * and render a floating glass dropdown.
 */

document.addEventListener('DOMContentLoaded', () => {
    initSearchSuggestions();
});

/**
 * Initializes suggestions behavior on inputs.
 */
function initSearchSuggestions() {
    // We bind to search inputs that are wrapped inside containers that can host suggestions
    const searchInputs = document.querySelectorAll('.hero-search-input, .filter-search-input');
    
    searchInputs.forEach(input => {
        const wrapper = input.parentElement;
        if (!wrapper) return;
        
        // Ensure wrapper has relative positioning to anchor suggestions absolute box
        wrapper.style.position = 'relative';
        
        // Create suggestion element
        const suggestionsBox = document.createElement('div');
        suggestionsBox.className = 'glass search-suggestions';
        wrapper.appendChild(suggestionsBox);
        
        let debounceTimer;
        
        // Listen to input changes
        input.addEventListener('input', () => {
            clearTimeout(debounceTimer);
            const query = input.value.trim();
            
            if (query.length < 2) {
                suggestionsBox.classList.remove('active');
                suggestionsBox.innerHTML = '';
                return;
            }
            
            // Debounce api calls (300ms)
            debounceTimer = setTimeout(() => {
                fetchSuggestions(query, suggestionsBox);
            }, 300);
        });
        
        // Close on blur / click outside
        document.addEventListener('click', (e) => {
            if (!wrapper.contains(e.target)) {
                suggestionsBox.classList.remove('active');
            } else if (input.value.trim().length >= 2 && suggestionsBox.children.length > 0) {
                suggestionsBox.classList.add('active');
            }
        });
        
        // Refocus displays suggestions if query is valid
        input.addEventListener('focus', () => {
            if (input.value.trim().length >= 2 && suggestionsBox.children.length > 0) {
                suggestionsBox.classList.add('active');
            }
        });
    });
}

/**
 * Fetches suggestions from AJAX endpoint and displays them.
 * 
 * @param {string} query 
 * @param {HTMLElement} suggestionsBox 
 */
function fetchSuggestions(query, suggestionsBox) {
    // Relative URL search endpoint
    // Since we are running in various page levels, let's use the site path
    // We can assume base URL or relative root path.
    // The relative action location from /index.php or /catalog.php is actions/search_books.php.
    // Let's check where actions are located. They are always accessible at `actions/search_books.php` from root.
    // Since we are in root pages (index.php, catalog.php), the path "actions/search_books.php" is perfect.
    const url = `actions/search_books.php?q=${encodeURIComponent(query)}`;
    
    fetch(url)
        .then(response => {
            if (!response.ok) throw new Error('Network error');
            return response.json();
        })
        .then(data => {
            renderSuggestions(data, suggestionsBox);
        })
        .catch(err => {
            console.error('Error fetching suggestions:', err);
        });
}

/**
 * Renders suggestion items in the dropdown with cover art and status.
 * 
 * @param {Array} suggestions 
 * @param {HTMLElement} suggestionsBox 
 */
function renderSuggestions(suggestions, suggestionsBox) {
    suggestionsBox.innerHTML = '';
    
    if (suggestions.length === 0) {
        suggestionsBox.innerHTML = `<div class="suggestion-empty">Buku tidak ditemukan</div>`;
        suggestionsBox.classList.add('active');
        return;
    }
    
    suggestions.forEach(item => {
        const div = document.createElement('div');
        div.className = 'suggestion-item';
        
        // Compute initials for fallback cover
        const words = (item.title || '').split(' ');
        let initials = '';
        if (words[0]) initials += words[0].charAt(0).toUpperCase();
        if (words[1]) initials += words[1].charAt(0).toUpperCase();
        
        // Define cover html
        let coverHtml = '';
        if (item.cover_image) {
            coverHtml = `<img class="suggestion-cover" src="assets/uploads/covers/${escapeHtml(item.cover_image)}" alt="Cover">`;
        } else {
            coverHtml = `<div class="suggestion-cover-fallback">${escapeHtml(initials)}</div>`;
        }
        
        // Define availability badge
        const isAvailable = parseInt(item.available_copies || 0) > 0;
        const badgeClass = isAvailable ? 'badge-available' : 'badge-returned';
        const badgeText = isAvailable ? 'Tersedia' : 'Habis';
        
        div.innerHTML = `
            <div class="suggestion-left">
                ${coverHtml}
                <div class="suggestion-info">
                    <div class="suggestion-title">${escapeHtml(item.title)}</div>
                    <div class="suggestion-meta">
                        <span class="suggestion-author">${escapeHtml(item.author)}</span>
                        <span class="suggestion-divider">•</span>
                        <span class="suggestion-category">${escapeHtml(item.category_name || 'Umum')}</span>
                    </div>
                </div>
            </div>
            <div class="suggestion-right">
                <span class="badge ${badgeClass}">${badgeText}</span>
            </div>
        `;
        
        div.addEventListener('click', () => {
            window.location.href = `book-detail.php?id=${item.id}`;
        });
        
        suggestionsBox.appendChild(div);
    });
    
    suggestionsBox.classList.add('active');
}

/**
 * Escape raw strings for safe insertion into HTML templates.
 * 
 * @param {string} text 
 * @returns {string}
 */
function escapeHtml(text) {
    if (!text) return '';
    return text
        .replace(/&/g, "&amp;")
        .replace(/</g, "&lt;")
        .replace(/>/g, "&gt;")
        .replace(/"/g, "&quot;")
        .replace(/'/g, "&#039;");
}
