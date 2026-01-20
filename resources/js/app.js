const sidebar = document.getElementById('sidebar');
const openBtn = document.getElementById('openSidebar');
const closeBtn = document.getElementById('closeSidebar');

if (openBtn) {
    openBtn.addEventListener('click', () => {
        sidebar.classList.remove('-translate-x-full');
    });
}

if (closeBtn) {
    closeBtn.addEventListener('click', () => {
        sidebar.classList.add('-translate-x-full');
    });
}


    document.querySelectorAll('form').forEach(form => {
    form.addEventListener('submit', () => {
        localStorage.setItem('scrollY', window.scrollY);
    });
});

    window.addEventListener('load', () => {
    const scrollY = localStorage.getItem('scrollY');
    if (scrollY !== null) {
    window.scrollTo(0, parseInt(scrollY));
    localStorage.removeItem('scrollY');
}
});
