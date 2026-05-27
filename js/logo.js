// Seleciona todos os links dos logotipos
const logoLinks = document.querySelectorAll('.logo-link');
const body = document.body;

// Adiciona eventos de mouseover e mouseout para cada logotipo
logoLinks.forEach(link => {
    link.addEventListener('mouseover', () => {
        const color = link.getAttribute('data-color');
        body.style.transition = 'background 0.5s ease';
        body.style.background = color;
    });

    link.addEventListener('mouseout', () => {
        body.style.transition = 'background 0.5s ease';
        body.style.background = 'linear-gradient(to right, rgb(183, 107, 75), rgb(24, 87, 128))';
    });
});