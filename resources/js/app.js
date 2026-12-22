import './bootstrap';

const colorScheme = window.matchMedia('(prefers-color-scheme: dark)');
let savedTheme;

try {
    savedTheme = localStorage.getItem('theme');
} catch (error) {}

if (savedTheme !== 'light' && savedTheme !== 'dark') {
    savedTheme = null;
}

document.documentElement.dataset.bsTheme = savedTheme || (colorScheme.matches ? 'dark' : 'light');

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
        savedTheme = theme;
        document.documentElement.dataset.bsTheme = theme;
        try {
            localStorage.setItem('theme', theme);
        } catch (error) {}
        updateToggle();
    });
}

colorScheme.addEventListener('change', (event) => {
    if (!savedTheme) {
        document.documentElement.dataset.bsTheme = event.matches ? 'dark' : 'light';
        if (themeToggle) {
            const label = event.matches ? 'Lichte modus' : 'Donkere modus';
            themeToggle.setAttribute('aria-label', label);
            themeToggle.title = label;
        }
    }
});
