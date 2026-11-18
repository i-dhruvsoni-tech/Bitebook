/**
 * Bitebook - Editorial Interactive Engine
 */

document.addEventListener('DOMContentLoaded', () => {
    // ----------------------------------------------------
    // 1. Theme Switcher with Clean SVG Icons
    // ----------------------------------------------------
    const themeBtn = document.getElementById('themeToggleBtn');
    const currentTheme = localStorage.getItem('Bitebook-theme') || 'light';
    
    document.documentElement.setAttribute('data-theme', currentTheme);
    updateThemeIcon(currentTheme);

    if (themeBtn) {
        themeBtn.addEventListener('click', () => {
            const activeTheme = document.documentElement.getAttribute('data-theme');
            const newTheme = activeTheme === 'dark' ? 'light' : 'dark';
            
            document.documentElement.setAttribute('data-theme', newTheme);
            localStorage.setItem('Bitebook-theme', newTheme);
            updateThemeIcon(newTheme);
        });
    }

    function updateThemeIcon(theme) {
        if (!themeBtn) return;
        const sunSvg = '<svg class="icon-svg" viewBox="0 0 24 24" width="18" height="18" fill="none" stroke="currentColor" stroke-width="2"><circle cx="12" cy="12" r="5"/><line x1="12" y1="1" x2="12" y2="3"/><line x1="12" y1="21" x2="12" y2="23"/><line x1="4.22" y1="4.22" x2="5.64" y2="5.64"/><line x1="18.36" y1="18.36" x2="19.78" y2="19.78"/><line x1="1" y1="12" x2="3" y2="12"/><line x1="21" y1="12" x2="23" y2="12"/><line x1="4.22" y1="19.78" x2="5.64" y2="18.36"/><line x1="18.36" y1="5.64" x2="19.78" y2="4.22"/></svg>';
        const moonSvg = '<svg class="icon-svg" viewBox="0 0 24 24" width="18" height="18" fill="none" stroke="currentColor" stroke-width="2"><path d="M21 12.79A9 9 0 1 1 11.21 3 7 7 0 0 0 21 12.79z"/></svg>';
        themeBtn.innerHTML = theme === 'dark' ? sunSvg : moonSvg;
        themeBtn.setAttribute('title', theme === 'dark' ? 'Switch to Light Mode' : 'Switch to Dark Mode');
    }

    // ----------------------------------------------------
    // 2. Mobile Menu Toggle
    // ----------------------------------------------------
    const mobileBtn = document.getElementById('mobileMenuToggle') || document.querySelector('.mobile-toggle');
    const mobileDrawer = document.getElementById('mobileMenuDrawer') || document.querySelector('.mobile-menu-drawer');

    if (mobileBtn && mobileDrawer) {
        mobileBtn.addEventListener('click', (e) => {
            e.stopPropagation();
            mobileDrawer.classList.toggle('active');
            mobileBtn.classList.toggle('active');
        });

        document.addEventListener('click', (e) => {
            if (!mobileDrawer.contains(e.target) && !mobileBtn.contains(e.target)) {
                mobileDrawer.classList.remove('active');
                mobileBtn.classList.remove('active');
            }
        });
    }

    // ----------------------------------------------------
    // 2.1 Color Palette Switcher Engine
    // ----------------------------------------------------
    const paletteBtn = document.getElementById('paletteToggleBtn');
    const paletteMenu = document.getElementById('paletteMenu');
    const currentPalette = localStorage.getItem('bitebook-palette') || 'saffron';
    document.documentElement.setAttribute('data-palette', currentPalette);

    if (paletteBtn && paletteMenu) {
        paletteBtn.addEventListener('click', (e) => {
            e.stopPropagation();
            paletteMenu.classList.toggle('open');
        });

        document.addEventListener('click', (e) => {
            if (!paletteMenu.contains(e.target) && !paletteBtn.contains(e.target)) {
                paletteMenu.classList.remove('open');
            }
        });

        document.querySelectorAll('.palette-btn-opt').forEach(opt => {
            const val = opt.getAttribute('data-theme-val');
            if (val === currentPalette) opt.classList.add('active');
            
            opt.addEventListener('click', () => {
                document.querySelectorAll('.palette-btn-opt').forEach(b => b.classList.remove('active'));
                opt.classList.add('active');
                const selectedPalette = opt.getAttribute('data-theme-val');
                document.documentElement.setAttribute('data-palette', selectedPalette);
                localStorage.setItem('bitebook-palette', selectedPalette);
                paletteMenu.classList.remove('open');
                
                const title = opt.querySelector('span:last-child')?.textContent || selectedPalette;
                showToast('Palette updated to ' + title, 'success');
            });
        });
    }

    // ----------------------------------------------------
    // 3. AJAX Bookmark / Save Toggle
    // ----------------------------------------------------
    document.querySelectorAll('.btn-bookmark-ajax').forEach(btn => {
        btn.addEventListener('click', async (e) => {
            e.preventDefault();
            e.stopPropagation();
            
            const recipeId = btn.getAttribute('data-recipe-id');
            if (!recipeId) return;

            try {
                const response = await fetch(`${window.SITE_URL || ''}/ajax/toggle-save.php`, {
                    method: 'POST',
                    headers: { 'Content-Type': 'application/x-www-form-urlencoded' },
                    body: `recipe_id=${encodeURIComponent(recipeId)}`
                });

                const data = await response.json();
                if (data.status === 'unauthorized') {
                    window.location.href = `${window.SITE_URL || ''}/login.php`;
                    return;
                }

                if (data.status === 'success') {
                    btn.classList.toggle('saved', data.saved);
                    const filledSvg = '<svg class="icon-svg icon-svg-fill" viewBox="0 0 24 24" width="18" height="18"><path d="M19 21l-7-5-7 5V5a2 2 0 0 1 2-2h10a2 2 0 0 1 2 2z"/></svg>';
                    const outlineSvg = '<svg class="icon-svg" viewBox="0 0 24 24" width="18" height="18"><path d="M19 21l-7-5-7 5V5a2 2 0 0 1 2-2h10a2 2 0 0 1 2 2z"/></svg>';
                    btn.innerHTML = data.saved ? filledSvg : outlineSvg;
                    
                    const label = btn.querySelector('.bookmark-label');
                    if (label) label.textContent = data.saved ? 'Saved to Bookmarks' : 'Bookmark Recipe';

                    showToast(data.message, 'success');
                }
            } catch (err) {
                console.error('Error saving recipe:', err);
            }
        });
    });

    // ----------------------------------------------------
    // 4. AJAX Like Toggle
    // ----------------------------------------------------
    document.querySelectorAll('.btn-like-ajax').forEach(btn => {
        btn.addEventListener('click', async (e) => {
            e.preventDefault();
            
            const recipeId = btn.getAttribute('data-recipe-id');
            if (!recipeId) return;

            try {
                const response = await fetch(`${window.SITE_URL || ''}/ajax/toggle-like.php`, {
                    method: 'POST',
                    headers: { 'Content-Type': 'application/x-www-form-urlencoded' },
                    body: `recipe_id=${encodeURIComponent(recipeId)}`
                });

                const data = await response.json();
                if (data.status === 'unauthorized') {
                    window.location.href = `${window.SITE_URL || ''}/login.php`;
                    return;
                }

                if (data.status === 'success') {
                    btn.classList.toggle('liked', data.liked);
                    btn.classList.toggle('btn-primary', data.liked);
                    btn.classList.toggle('btn-secondary', !data.liked);

                    const countEl = btn.querySelector('.like-count');
                    if (countEl) countEl.textContent = data.total_likes;

                    const labelEl = btn.querySelector('.like-label');
                    if (labelEl) labelEl.textContent = data.liked ? 'Liked' : 'Like Dish';

                    showToast(data.message, 'success');
                }
            } catch (err) {
                console.error('Error liking recipe:', err);
            }
        });
    });

    // ----------------------------------------------------
    // 5. Toast Notifications
    // ----------------------------------------------------
    window.showToast = function(message, type = 'success') {
        let container = document.querySelector('.floating-toast-container');
        if (!container) {
            container = document.createElement('div');
            container.className = 'floating-toast-container';
            container.style.cssText = 'position:fixed;bottom:24px;right:24px;z-index:9999;display:flex;flex-direction:column;gap:8px;';
            document.body.appendChild(container);
        }

        const toast = document.createElement('div');
        toast.className = `toast-notification toast-${type}`;
        toast.style.margin = '0';
        toast.innerHTML = `<div>${message}</div>`;
        container.appendChild(toast);

        setTimeout(() => {
            toast.style.opacity = '0';
            toast.style.transform = 'translateY(8px)';
            toast.style.transition = 'all 0.25s ease';
            setTimeout(() => toast.remove(), 250);
        }, 3000);
    };

    // ----------------------------------------------------
    // 6. Hero Video Playback Toggle
    // ----------------------------------------------------
    const heroVideo = document.getElementById('heroBgVideo');
    const heroVideoBtn = document.getElementById('heroVideoToggleBtn');
    if (heroVideo && heroVideoBtn) {
        heroVideoBtn.addEventListener('click', () => {
            if (heroVideo.paused) {
                heroVideo.play();
                heroVideoBtn.innerHTML = '<span class="video-icon">⏸</span>';
                heroVideoBtn.setAttribute('title', 'Pause Video Background');
            } else {
                heroVideo.pause();
                heroVideoBtn.innerHTML = '<span class="video-icon">▶</span>';
                heroVideoBtn.setAttribute('title', 'Play Video Background');
            }
        });
    }
});

