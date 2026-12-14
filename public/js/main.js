
// ==========================================
// Chef's Choice - JavaScript
// ==========================================


// Huidige pagina ophalen uit de URL
const currentPage = window.location.pathname.split('/').pop() || 'index.php';


// Alle links in het navigatiemenu ophalen
document.querySelectorAll('nav a').forEach((link) => {

    // Controleren of de link bij de huidige pagina hoort
    if (link.getAttribute('href') === currentPage) {

        // De huidige pagina markeren als actief
        link.setAttribute('aria-current', 'page');

    }

});
