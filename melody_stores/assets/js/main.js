document.addEventListener('DOMContentLoaded', () => {
    console.log('Melody Masters UI initialized.');
    
    // Mobile menu toggle
    const menuBtn = document.getElementById('mobile-menu-btn');
    const navLinks = document.getElementById('nav-links');
    
    if (menuBtn && navLinks) {
        menuBtn.addEventListener('click', () => {
            navLinks.classList.toggle('active');
        });
    }
});
