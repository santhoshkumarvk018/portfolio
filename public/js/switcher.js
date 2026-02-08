document.addEventListener('DOMContentLoaded', () => {
    // 1. Defined Themes
    // 'type': 'theme' uses standard style.css with CSS variables
    // 'type': 'template' uses a completely different CSS file
    const themes = [
        { id: 'default', name: 'Standard Dark', type: 'theme', color: '#0a0a0a', accent: '#2DE1FC' },
        { id: 'neon-dark', name: 'Neon Dark (Pro)', type: 'template', file: 'css/neon-dark.css', color: '#050505', accent: '#0ff0fc' },
        { id: 'terminal', name: 'Terminal (Hacker)', type: 'template', file: 'css/terminal.css', color: '#000', accent: '#33ff00' },
        { id: 'midnight', name: 'Midnight Purple', type: 'template', file: 'css/midnight.css', color: '#1a0b2e', accent: '#7000ff' },
        { id: 'forest', name: 'Mystic Forest', type: 'template', file: 'css/forest.css', color: '#051405', accent: '#00ff00' },
        { id: 'minimal', name: 'Minimal (Clean)', type: 'template', file: 'css/minimal.css', color: '#fff', accent: '#333' },
        { id: 'brutalist', name: 'Brutalist (Bold)', type: 'template', file: 'css/brutalist.css', color: '#fff', accent: '#000' },
        { id: 'lofi', name: 'Lo-Fi (Cozy)', type: 'template', file: 'css/lofi.css', color: '#f5e6d3', accent: '#8b5a2b' },
        { id: 'cyberpunk', name: 'Cyberpunk (2077)', type: 'template', file: 'css/cyberpunk.css', color: '#fcee0a', accent: '#00f0ff' },
        { id: 'pastel', name: 'Pastel (Soft)', type: 'template', file: 'css/pastel.css', color: '#ffd1dc', accent: '#b0e0e6' },
        { id: 'monochrome', name: 'Monochrome (Lux)', type: 'template', file: 'css/monochrome.css', color: '#111', accent: '#fff' }
    ];

    // 2. Inject Styles for Switcher
    const style = document.createElement('style');
    style.innerHTML = `
        .theme-switcher-fab {
            position: fixed;
            bottom: 2rem;
            right: 2rem;
            width: 50px;
            height: 50px;
            background: rgba(255, 255, 255, 0.1);
            border: 1px solid rgba(255, 255, 255, 0.2);
            border-radius: 50%;
            display: flex;
            align-items: center;
            justify-content: center;
            cursor: pointer;
            z-index: 10000;
            backdrop-filter: blur(10px);
            box-shadow: 0 0 15px rgba(0,0,0,0.5);
            transition: transform 0.3s ease;
        }
        .theme-switcher-fab:hover {
            transform: rotate(45deg) scale(1.1);
        }
        .theme-switcher-fab i {
            color: #fff; /* Always white icon for visibility */
            font-size: 1.5rem;
            text-shadow: 0 0 5px rgba(0,0,0,0.5);
        }
        
        .theme-panel {
            position: fixed;
            bottom: 6rem;
            right: 2rem;
            background: rgba(10, 10, 10, 0.95);
            border: 1px solid rgba(255,255,255,0.1);
            border-radius: 12px;
            padding: 1rem;
            display: flex;
            flex-direction: column;
            gap: 0.8rem;
            opacity: 0;
            pointer-events: none;
            transform: translateY(20px);
            transition: all 0.3s ease;
            z-index: 10000;
            backdrop-filter: blur(15px);
            min-width: 200px;
        }
        .theme-panel.active {
            opacity: 1;
            pointer-events: all;
            transform: translateY(0);
        }
        
        .theme-section-title {
            font-size: 0.75rem;
            text-transform: uppercase;
            color: #888;
            margin-top: 0.5rem;
            margin-bottom: 0.2rem;
            font-family: sans-serif;
            font-weight: 700;
        }
        
        .theme-btn {
            display: flex;
            align-items: center;
            gap: 0.8rem;
            background: transparent;
            border: none;
            color: #fff;
            padding: 0.5rem;
            cursor: pointer;
            border-radius: 6px;
            transition: background 0.2s;
            font-family: sans-serif;
            font-size: 0.9rem;
            width: 100%;
            text-align: left;
        }
        .theme-btn:hover {
            background: rgba(255,255,255,0.1);
        }
        .theme-preview {
            width: 20px;
            height: 20px;
            border-radius: 50%;
            border: 2px solid rgba(255,255,255,0.2);
            flex-shrink: 0;
        }
    `;
    document.head.appendChild(style);

    // 3. Create DOM Elements
    const fab = document.createElement('div');
    fab.className = 'theme-switcher-fab';
    fab.innerHTML = '<i class="fas fa-palette"></i>';
    document.body.appendChild(fab);

    const panel = document.createElement('div');
    panel.className = 'theme-panel';
    document.body.appendChild(panel);

    // Render Buttons Grouped
    const themeList = themes.filter(t => t.type === 'theme');
    const templateList = themes.filter(t => t.type === 'template');

    // Helper to render list
    function renderList(list, title) {
        if (title) {
            const h = document.createElement('div');
            h.className = 'theme-section-title';
            h.innerText = title;
            panel.appendChild(h);
        }
        list.forEach(theme => {
            const btn = document.createElement('button');
            btn.className = 'theme-btn';
            btn.innerHTML = `
                <div class="theme-preview" style="background:${theme.color}; border-color:${theme.accent}"></div>
                <span>${theme.name}</span>
            `;
            btn.onclick = () => setTheme(theme);
            panel.appendChild(btn);
        });
    }

    renderList(themeList, 'Color Themes');
    renderList(templateList, 'Full Templates');

    // 4. Toggle Logic
    fab.addEventListener('click', (e) => {
        e.stopPropagation();
        panel.classList.toggle('active');
    });

    document.addEventListener('click', (e) => {
        if (!panel.contains(e.target) && !fab.contains(e.target)) {
            panel.classList.remove('active');
        }
    });

    // 5. Theme Function
    function setTheme(themeObj) {
        const linkTag = document.getElementById('theme-stylesheet');

        if (themeObj.type === 'template') {
            // Swap Stylesheet
            linkTag.href = themeObj.file;
            document.documentElement.removeAttribute('data-theme'); // Clear data-theme
        } else {
            // Use Standard CSS + Data Theme
            linkTag.href = 'css/style.css';
            document.documentElement.setAttribute('data-theme', themeObj.id);
        }

        // Save
        localStorage.setItem('portfolio_theme_id', themeObj.id); // Save ID only

        // Dispatch event
        window.dispatchEvent(new Event('themeChanged'));
    }

    // 6. Init
    const savedId = localStorage.getItem('portfolio_theme_id') || 'default';
    const foundTheme = themes.find(t => t.id === savedId) || themes[0];
    setTheme(foundTheme);
});
