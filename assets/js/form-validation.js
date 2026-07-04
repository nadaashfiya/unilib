/**
 * UniLib — Form Validation & Security Helpers JS
 */

document.addEventListener('DOMContentLoaded', () => {
    initPasswordStrength();
});

/**
 * Initializes the password strength meter on input elements with ID 'password'.
 */
function initPasswordStrength() {
    const passwordInput = document.getElementById('password');
    const strengthFill = document.getElementById('strength-fill');
    const strengthText = document.getElementById('strength-text');
    
    if (!passwordInput || !strengthFill || !strengthText) return;
    
    passwordInput.addEventListener('input', () => {
        const val = passwordInput.value;
        const result = checkPasswordStrength(val);
        
        // Update bar width and color
        strengthFill.style.width = `${result.score * 25}%`;
        
        // Clear classes and colors
        strengthFill.style.backgroundColor = '';
        strengthText.style.color = '';
        
        if (val.length === 0) {
            strengthFill.style.width = '0%';
            strengthText.textContent = '';
            return;
        }
        
        switch (result.label) {
            case 'Lemah':
                strengthFill.style.backgroundColor = 'var(--rose)';
                strengthText.textContent = 'Lemah';
                strengthText.style.color = 'var(--rose)';
                break;
            case 'Cukup':
                strengthFill.style.backgroundColor = 'var(--amber)';
                strengthText.textContent = 'Cukup';
                strengthText.style.color = 'var(--amber)';
                break;
            case 'Baik':
                strengthFill.style.backgroundColor = 'var(--blue)';
                strengthText.textContent = 'Baik';
                strengthText.style.color = 'var(--blue)';
                break;
            case 'Kuat':
                strengthFill.style.backgroundColor = 'var(--emerald)';
                strengthText.textContent = 'Kuat';
                strengthText.style.color = 'var(--emerald)';
                break;
        }
    });
}

/**
 * Evaluates a password and returns a score and descriptive label.
 * 
 * @param {string} password 
 * @returns {object} { score: number, label: string }
 */
function checkPasswordStrength(password) {
    let score = 0;
    
    if (password.length >= 6) score++;
    if (password.length >= 10) score++;
    if (/[A-Z]/.test(password)) score++;
    if (/[0-9]/.test(password)) score++;
    if (/[^A-Za-z0-9]/.test(password)) score++;
    
    // cap at 4 points
    score = Math.min(4, score);
    
    let label = 'Lemah';
    if (score === 2) label = 'Cukup';
    if (score === 3) label = 'Baik';
    if (score === 4) label = 'Kuat';
    
    return { score, label };
}
