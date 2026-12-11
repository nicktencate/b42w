import './bootstrap';

try {
    if (localStorage.getItem('theme') === 'light') {
        document.documentElement.dataset.bsTheme = 'light';
    }
} catch (error) {}

const themeToggle = document.querySelector('.theme-toggle');

if (themeToggle) {
    const updateToggle = () => {
        const isLight = document.documentElement.dataset.bsTheme === 'light';
        const label = isLight ? 'Donkere modus' : 'Lichte modus';
        themeToggle.setAttribute('aria-label', label);
        themeToggle.title = label;
    };

    updateToggle();
    themeToggle.hidden = false;
    themeToggle.addEventListener('click', () => {
        const theme = document.documentElement.dataset.bsTheme === 'light' ? 'dark' : 'light';
        document.documentElement.dataset.bsTheme = theme;
        try {
            localStorage.setItem('theme', theme);
        } catch (error) {}
        updateToggle();
    });
}
