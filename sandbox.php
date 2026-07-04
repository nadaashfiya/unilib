<?php
// Design Sandbox for testing Phase 1 Design System Foundation
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Design System Sandbox - Perpustakaan Asrama Sahlan Rosjidi UNIMUS</title>
    <!-- Include Tokens, Base, and Components Stylesheets -->
    <link rel="stylesheet" href="assets/css/tokens.css">
    <link rel="stylesheet" href="assets/css/base.css">
    <link rel="stylesheet" href="assets/css/components.css">
    <style>
        .sandbox-container {
            max-width: 1200px;
            margin: 0 auto;
            padding: 32px 16px;
        }
        .section-header {
            margin-bottom: 24px;
            padding-bottom: 8px;
            border-bottom: 1px solid rgba(15, 18, 34, 0.1);
        }
        .sandbox-grid {
            display: grid;
            grid-template-columns: repeat(auto-fit, minmax(300px, 1fr));
            gap: 24px;
            margin-bottom: 48px;
        }
        .theme-dark-preview {
            background-color: var(--bg-deep);
            color: var(--ink-on-dark);
            padding: 32px;
            border-radius: var(--r-xl);
            margin-top: 32px;
        }
        .theme-dark-preview .section-header {
            border-bottom-color: rgba(255, 255, 255, 0.1);
        }
        .demo-row {
            display: flex;
            flex-wrap: wrap;
            gap: 16px;
            align-items: center;
            margin-bottom: 16px;
        }
    </style>
</head>
<body>

    <div class="sandbox-container">
        <header style="margin-bottom: 48px;">
            <span class="mono" style="font-weight: 500; color: var(--blue);">DESIGN SYSTEM SANDBOX</span>
            <h1 style="margin-top: 8px;">Perpustakaan Asrama Sahlan Rosjidi UNIMUS Visual Identity</h1>
            <p>Verification environment for CSS variables, colors, typography, buttons, inputs, glassmorphism, and the signature Due Ring component.</p>
        </header>

        <!-- Colors section -->
        <h3 class="section-header">1. Typography & Colors</h3>
        <div class="sandbox-grid">
            <div class="glass" style="padding: 24px;">
                <h4>Font Sora (Display)</h4>
                <h5 style="margin-top: 8px;">Geometric & Confident</h5>
                <p style="font-family: 'Inter'; font-size: 0.875rem; margin-top: 8px;">Used for display titles, numbers, and hero sections.</p>
                <div class="mono" style="margin-top: 16px; padding: 8px; background: rgba(0,0,0,0.05); border-radius: var(--r-sm);">
                    Font: Sora, 600 & 700
                </div>
            </div>
            <div class="glass" style="padding: 24px;">
                <h4>Font Inter (Body/UI)</h4>
                <p style="font-family: 'Inter'; margin-top: 8px;">Used for all body text, UI actions, form inputs, buttons, navigation, and badges.</p>
                <div class="mono" style="margin-top: 16px; padding: 8px; background: rgba(0,0,0,0.05); border-radius: var(--r-sm);">
                    Font: Inter, 400 & 500 & 600
                </div>
            </div>
            <div class="glass" style="padding: 24px;">
                <h4 class="mono">JetBrains Mono</h4>
                <p style="margin-top: 8px;">Used for call numbers, ISBNs, due dates, transaction IDs, and currency amounts.</p>
                <div class="mono" style="margin-top: 16px; padding: 8px; background: rgba(0,0,0,0.05); border-radius: var(--r-sm);">
                    Call No: QA76.76.D47 M37
                </div>
            </div>
        </div>

        <!-- Buttons Section -->
        <h3 class="section-header">2. Button Variants</h3>
        <div class="sandbox-grid">
            <div class="glass" style="padding: 24px;">
                <h5>Standard Buttons</h5>
                <div class="demo-row" style="margin-top: 16px;">
                    <button class="btn btn-primary">Primary Button</button>
                    <button class="btn btn-secondary">Secondary (Glass)</button>
                    <button class="btn btn-ghost">Ghost Link</button>
                </div>
                <div class="demo-row">
                    <button class="btn btn-destructive">Delete / Danger</button>
                </div>
            </div>
            <div class="glass" style="padding: 24px;">
                <h5>Disabled States</h5>
                <div class="demo-row" style="margin-top: 16px;">
                    <button class="btn btn-primary" disabled>Primary</button>
                    <button class="btn btn-secondary" disabled>Secondary</button>
                    <button class="btn btn-destructive" disabled>Danger</button>
                </div>
            </div>
        </div>

        <!-- Status Badges Section -->
        <h3 class="section-header">3. Status Badges</h3>
        <div class="glass" style="padding: 24px; margin-bottom: 48px;">
            <div class="demo-row">
                <span class="badge badge-available">Available</span>
                <span class="badge badge-due-soon">Due soon (≤3 days)</span>
                <span class="badge badge-overdue">Overdue</span>
                <span class="badge badge-returned">Returned</span>
            </div>
        </div>

        <!-- Inputs Section -->
        <h3 class="section-header">4. Form Inputs</h3>
        <div class="sandbox-grid">
            <div class="glass" style="padding: 24px;">
                <div class="form-group">
                    <label class="form-label" for="std-input">Student Identifier</label>
                    <input type="text" id="std-input" class="form-input" placeholder="e.g. 10123001">
                </div>
                <div class="form-group">
                    <label class="form-label" for="pwd-input">Password</label>
                    <input type="password" id="pwd-input" class="form-input" value="mypassword">
                    <span class="validation-message">Your password is insecure.</span>
                </div>
            </div>
            <div class="glass" style="padding: 24px; display: flex; flex-direction: column; justify-content: center; align-items: center;">
                <button class="btn btn-primary" id="btn-show-toast">Trigger Success Toast</button>
                <button class="btn btn-secondary" id="btn-show-modal" style="margin-top: 16px;">Open Confirm Modal</button>
            </div>
        </div>

        <!-- Signature Due Rings and Book Card -->
        <h3 class="section-header">5. Signature Due Rings & Book Card</h3>
        <div class="sandbox-grid">
            <!-- Due Rings -->
            <div class="glass" style="padding: 24px; display: flex; flex-direction: column; justify-content: space-between;">
                <h5>Signature Due Rings</h5>
                <p>Calculated dynamic percentages with color interpolation (emerald &rarr; amber &rarr; rose) and overdue pulse animation.</p>
                <div class="demo-row" style="justify-content: space-around; margin-top: 16px;">
                    <!-- Emerald/Healthy: borrowed 3 days out of 14 (11 remaining) -->
                    <div style="text-align: center;">
                        <div class="due-ring-wrapper" data-days-elapsed="3" data-max-days="14" data-size="80">
                            <div class="due-ring-content">
                                <span class="mono" style="font-size: 14px; font-weight: 600;">CS</span>
                            </div>
                        </div>
                        <div class="mono" style="font-size: 12px; margin-top: 8px;">11d left</div>
                    </div>
                    <!-- Amber/Due Soon: borrowed 12 days out of 14 (2 remaining) -->
                    <div style="text-align: center;">
                        <div class="due-ring-wrapper" data-days-elapsed="12" data-max-days="14" data-size="80">
                            <div class="due-ring-content">
                                <span class="mono" style="font-size: 14px; font-weight: 600; color: var(--amber);">LT</span>
                            </div>
                        </div>
                        <div class="mono" style="font-size: 12px; margin-top: 8px; color: var(--amber);">2d left</div>
                    </div>
                    <!-- Rose/Overdue: borrowed 18 days out of 14 (overdue by 4 days) -->
                    <div style="text-align: center;">
                        <div class="due-ring-wrapper" data-days-elapsed="18" data-max-days="14" data-size="80">
                            <div class="due-ring-content">
                                <span class="mono" style="font-size: 14px; font-weight: 600; color: var(--rose);">AD</span>
                            </div>
                        </div>
                        <div class="mono" style="font-size: 12px; margin-top: 8px; color: var(--rose); font-weight: bold;">Overdue</div>
                    </div>
                </div>
            </div>

            <!-- Book Card -->
            <div class="glass card book-card">
                <div class="book-cover-container">
                    <div class="book-cover-placeholder">
                        <div class="book-initials">CC</div>
                        <div class="book-title-fallback">Clean Code: A Handbook of Agile Software Craftsmanship</div>
                    </div>
                    <div class="book-action-overlay">
                        <button class="btn btn-primary" style="width: 100%;">Borrow Book</button>
                    </div>
                </div>
                <div class="book-info">
                    <div class="book-meta">
                        <span class="badge badge-available">Available</span>
                        <span class="mono" style="font-size: 0.75rem; color: var(--ink-500);">QA76.76</span>
                    </div>
                    <div class="book-title">Clean Code: A Handbook of Agile Software Craftsmanship</div>
                    <div class="book-author">Robert C. Martin</div>
                </div>
            </div>
        </div>

        <!-- Dark Theme Preview (Admin Shell Vibe) -->
        <div class="theme-dark-preview theme-dark">
            <h3 class="section-header">6. Dark Mode (Admin Layout Preview)</h3>
            <p>Admin interfaces are dark by default, using `--bg-deep` background and `--ink-on-dark` typography.</p>
            <div class="sandbox-grid" style="margin-top: 24px; margin-bottom: 0;">
                <div class="glass" style="padding: 24px;">
                    <h5>Dark Card Title</h5>
                    <p style="margin-top: 8px;">Notice how the glass card automatically adapts border transparency and opacity on dark surfaces.</p>
                    <div class="demo-row" style="margin-top: 16px;">
                        <button class="btn btn-primary">Primary Action</button>
                        <button class="btn btn-secondary">Secondary Action</button>
                    </div>
                </div>
                <div class="glass" style="padding: 24px;">
                    <div class="form-group">
                        <label class="form-label" for="dark-input">Admin Key Code</label>
                        <input type="text" id="dark-input" class="form-input" placeholder="e.g. system.settings.max_days">
                    </div>
                    <div class="demo-row">
                        <span class="badge badge-overdue">Suspended</span>
                        <span class="badge badge-available">Active</span>
                        <span class="badge badge-returned">Inactive</span>
                    </div>
                </div>
            </div>
        </div>

    </div>

    <!-- Modals Backdrop and Confirm Modal -->
    <div class="modal-backdrop" id="demo-modal-backdrop">
        <div class="modal">
            <h4 class="modal-title">Confirm Book Borrowing</h4>
            <p style="margin-bottom: 24px;">You are about to borrow <strong>Clean Code</strong> by Robert C. Martin. This book will be due 14 days from today.</p>
            <div class="modal-footer">
                <button class="btn btn-secondary" id="btn-close-modal">Cancel</button>
                <button class="btn btn-primary" id="btn-confirm-borrow">Confirm Borrow</button>
            </div>
        </div>
    </div>

    <!-- Toast container -->
    <div class="toast-container" id="toast-container"></div>

    <!-- Include Due Ring JS Script -->
    <script src="assets/js/due-ring.js"></script>
    <script>
        // Dialog Modal Logic
        const showModalBtn = document.getElementById('btn-show-modal');
        const closeModalBtn = document.getElementById('btn-close-modal');
        const confirmBorrowBtn = document.getElementById('btn-confirm-borrow');
        const modalBackdrop = document.getElementById('demo-modal-backdrop');

        showModalBtn.addEventListener('click', () => {
            modalBackdrop.classList.add('active');
        });

        closeModalBtn.addEventListener('click', () => {
            modalBackdrop.classList.remove('active');
        });

        confirmBorrowBtn.addEventListener('click', () => {
            modalBackdrop.classList.remove('active');
            createToast('success', 'Book borrowed successfully! Due: ' + new Date(Date.now() + 14 * 24 * 60 * 60 * 1000).toLocaleDateString());
        });

        // Toast Notification System
        const showToastBtn = document.getElementById('btn-show-toast');
        showToastBtn.addEventListener('click', () => {
            createToast('success', 'Action completed: Data system initialized!');
        });

        function createToast(type, message) {
            const container = document.getElementById('toast-container');
            const toast = document.createElement('div');
            toast.className = `toast toast-${type}`;
            
            let iconSvg = '';
            if (type === 'success') {
                iconSvg = `<svg width="18" height="18" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.5" stroke-linecap="round" stroke-linejoin="round"><polyline points="20 6 9 17 4 12"></polyline></svg>`;
            }

            toast.innerHTML = `
                <div class="toast-icon">${iconSvg}</div>
                <div class="toast-content">${message}</div>
                <button class="toast-close">
                    <svg width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><line x1="18" y1="6" x2="6" y2="18"></line><line x1="6" y1="6" x2="18" y2="18"></line></svg>
                </button>
                <div class="toast-progress"></div>
            `;
            
            container.appendChild(toast);
            
            // Progress bar animation
            const progress = toast.querySelector('.toast-progress');
            progress.style.transition = 'width 4000ms linear';
            // Force reflow
            progress.offsetHeight;
            progress.style.width = '0%';

            const closeBtn = toast.querySelector('.toast-close');
            closeBtn.addEventListener('click', () => dismissToast(toast));

            // Auto dismiss after 4s
            setTimeout(() => {
                dismissToast(toast);
            }, 4000);
        }

        function dismissToast(toast) {
            if (toast.classList.contains('dismissing')) return;
            toast.classList.add('dismissing');
            toast.addEventListener('animationend', () => {
                toast.remove();
            });
        }
    </script>
</body>
</html>
