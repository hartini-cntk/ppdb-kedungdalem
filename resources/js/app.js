import './bootstrap';
import 'bootstrap';

if (window.location.pathname.startsWith('/admin/')) {
    const themeKey = 'admin-dashboard-theme';
    const themeToggle = document.getElementById('themeToggle') || document.createElement('button');

    if (!themeToggle.id && !document.body.hasAttribute('data-hide-theme-toggle')) {
        themeToggle.type = 'button';
        themeToggle.id = 'themeToggle';
        themeToggle.className = 'admin-theme-toggle';
        themeToggle.innerHTML = '<span class="admin-theme-icon" aria-hidden="true"></span><span class="admin-theme-label"></span>';
        const toolbar = document.querySelector('.navbar-actions, .preview-navbar .container .d-flex, .navbar .container, .topbar .container, .preview-navbar .container, .navbar, .topbar, .preview-navbar');
        toolbar?.append(themeToggle);
    }

    const icon = themeToggle.querySelector('.admin-theme-icon') || document.getElementById('themeToggleIcon');
    const label = themeToggle.querySelector('.admin-theme-label') || document.getElementById('themeToggleLabel');
    const moonIcon = '<svg viewBox="0 0 24 24" aria-hidden="true" focusable="false"><path d="M20.2 15.4A8.6 8.6 0 0 1 8.6 3.8 8.7 8.7 0 1 0 20.2 15.4Z"/></svg>';
    const sunIcon = '<svg viewBox="0 0 24 24" aria-hidden="true" focusable="false"><circle cx="12" cy="12" r="4"/><path d="M12 2v2m0 16v2M4.93 4.93l1.42 1.42m11.3 11.3 1.42 1.42M2 12h2m16 0h2M4.93 19.07l1.42-1.42m11.3-11.3 1.42-1.42"/></svg>';
    const applyTheme = (theme) => {
        const isDark = theme === 'dark';
        document.documentElement.dataset.theme = theme;
        themeToggle.setAttribute('aria-pressed', String(isDark));
        themeToggle.setAttribute('aria-label', isDark ? 'Ganti ke tema terang' : 'Ganti ke tema gelap');
        if (icon) icon.innerHTML = isDark ? sunIcon : moonIcon;
        if (label) label.textContent = isDark ? 'Terang' : 'Gelap';
    };

    let savedTheme = 'light';
    try { savedTheme = localStorage.getItem(themeKey) || 'light'; } catch {}
    applyTheme(savedTheme);
    themeToggle.addEventListener('click', () => {
        const nextTheme = document.documentElement.dataset.theme === 'dark' ? 'light' : 'dark';
        applyTheme(nextTheme);
        try { localStorage.setItem(themeKey, nextTheme); } catch {}
    });
}
