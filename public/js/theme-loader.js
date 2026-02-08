(function () {
    const savedId = localStorage.getItem('portfolio_theme_id') || 'default';
    const linkTag = document.getElementById('theme-stylesheet');

    if (savedId === 'minimal') {
        linkTag.setAttribute('href', 'css/minimal.css');
        document.documentElement.removeAttribute('data-theme');
    } else if (savedId === 'brutalist') {
        linkTag.setAttribute('href', 'css/brutalist.css');
        document.documentElement.removeAttribute('data-theme');
    } else if (savedId === 'terminal') {
        linkTag.setAttribute('href', 'css/terminal.css');
        document.documentElement.removeAttribute('data-theme');
    } else if (savedId === 'midnight') {
        linkTag.setAttribute('href', 'css/midnight.css');
        document.documentElement.removeAttribute('data-theme');
    } else if (savedId === 'forest') {
        linkTag.setAttribute('href', 'css/forest.css');
        document.documentElement.removeAttribute('data-theme');
    } else if (savedId === 'lofi') {
        linkTag.setAttribute('href', 'css/lofi.css');
        document.documentElement.removeAttribute('data-theme');
    } else if (savedId === 'cyberpunk') {
        linkTag.setAttribute('href', 'css/cyberpunk.css');
        document.documentElement.removeAttribute('data-theme');
    } else if (savedId === 'pastel') {
        linkTag.setAttribute('href', 'css/pastel.css');
        document.documentElement.removeAttribute('data-theme');
    } else if (savedId === 'monochrome') {
        linkTag.setAttribute('href', 'css/monochrome.css');
        document.documentElement.removeAttribute('data-theme');
    } else {
        linkTag.setAttribute('href', 'css/style.css');
        document.documentElement.setAttribute('data-theme', savedId);
    }
})();
