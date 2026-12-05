import { createIcons, icons } from 'lucide';

const initLucide = (options = {}) => {
    try {
        return createIcons({ icons, ...options });
    } catch (e) {
        console.error('Lucide createIcons error:', e);
    }
};

window.lucide = {
    createIcons: initLucide,
    icons
};

if (document.readyState === 'loading') {
    document.addEventListener('DOMContentLoaded', () => initLucide());
} else {
    initLucide();
}
