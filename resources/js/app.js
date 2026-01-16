import './bootstrap';

document.addEventListener('DOMContentLoaded', () => {
    const modal = document.getElementById('addApiModal');
    const openBtn = document.getElementById('openAddApiModal');
    const closeBtn = document.getElementById('closeAddApiModal');

    if (!modal || !openBtn || !closeBtn) {
        console.warn('Modal elements not found');
        return;
    }

    openBtn.addEventListener('click', () => {
        modal.classList.remove('hidden');
        modal.classList.add('flex');
    });

    closeBtn.addEventListener('click', () => {
        modal.classList.add('hidden');
        modal.classList.remove('flex');
    });
});
