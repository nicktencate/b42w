import './bootstrap';

const themeToggle = document.querySelector('.theme-toggle');

if (themeToggle) {
    const updateToggle = () => {
        const isLight = document.documentElement.dataset.bsTheme === 'light';
        themeToggle.textContent = isLight ? 'Donkere modus' : 'Lichte modus';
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
