// Markeer de actieve pagina in de navigatie.
const currentPage = window.location.pathname.split('/').pop() || 'index.php';
document.querySelectorAll('nav a').forEach((link) => {
    if (link.getAttribute('href') === currentPage) {
        link.setAttribute('aria-current', 'page');
    }
});
