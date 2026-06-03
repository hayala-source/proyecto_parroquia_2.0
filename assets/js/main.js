$(document).ready(function() {
    // Menú hamburguesa
    const mobileMenu = $('#mobile-menu');
    const navMenu = $('#nav-menu');

    mobileMenu.on('click', function() {
        navMenu.toggleClass('active');
    });

    // En móvil, al tocar un elemento con submenú se abre sin cargar
    $('.dropbtn').on('click', function(e) {
        if (window.innerWidth <= 768) {
            e.preventDefault();
            $(this).parent().toggleClass('active-dropdown');
        }
    });

    // Cerrar menú al seleccionar una opción
    $('.dropdown-content a').on('click', function() {
        if (window.innerWidth <= 768) {
            navMenu.removeClass('active');
        }
    });
});
