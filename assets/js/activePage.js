document.addEventListener('DOMContentLoaded', function () {
    const currentPath = window.location.pathname;
    
    let currentPage = '';
    if (currentPath.includes('/aboutUs')) {
        currentPage = 'aboutUs';
    } else if (currentPath.includes('/products')) {
        currentPage = 'products';
    } else if (currentPath.includes('/news')) {
        currentPage = 'news';
    } else if (currentPath.includes('/quality')) {
        currentPage = 'production';
    } else if (currentPath.includes('/faq')) {
        currentPage = 'faq';
    } else if (currentPath.includes('/map')) {
        currentPage = 'map';
    }

    const activeLink = document.querySelector(`.hero__link[data-page="${currentPage}"]`);
    if (activeLink) {
        activeLink.classList.add('hero__link_active');
    }
});