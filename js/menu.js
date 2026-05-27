document.addEventListener('DOMContentLoaded', () => {
    // Selecionar os elementos
    const menuToggle = document.querySelector('#mobile-menu-btn');
    const sideMenu = document.querySelector('.side-menu');
    const closeMenu = document.querySelector('.close-menu');

    // 1. Abrir o Menu
    if (menuToggle) {
        menuToggle.addEventListener('click', () => {
            sideMenu.classList.add('active');
        });
    }

    // 2. Fechar o Menu (no X)
    if (closeMenu) {
        closeMenu.addEventListener('click', () => {
            sideMenu.classList.remove('active');
        });
    }

    // 3. Fechar o Menu (se clicar fora dele - Opcional, mas recomendado)
    document.addEventListener('click', (e) => {
        // Se o clique NÃO foi no menu, NEM no botão de abrir
        if (!sideMenu.contains(e.target) && !menuToggle.contains(e.target)) {
            sideMenu.classList.remove('active');
        }
    });
});
