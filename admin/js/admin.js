document.addEventListener('DOMContentLoaded', () => {
    const toggle = document.getElementById('theme-toggle');
    const body = document.body;

    // Check local storage (Unified with public site)
    const currentTheme = localStorage.getItem('user-theme');
    if (currentTheme) {
        body.setAttribute('data-theme', currentTheme);
        if (currentTheme === 'minimal') {
            toggle.checked = true;
        }
    }

    toggle.addEventListener('change', () => {
        if (toggle.checked) {
            body.setAttribute('data-theme', 'minimal');
            localStorage.setItem('user-theme', 'minimal');
        } else {
            body.setAttribute('data-theme', 'default');
            localStorage.setItem('user-theme', 'default');
        }
    });
});
