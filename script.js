// Navbar tetap saat scroll
const header = document.querySelector('header');
function fixedNavbar() {
    header.classList.toggle('scrolled', window.scrollY > 0);
}
fixedNavbar();
window.addEventListener('scroll', fixedNavbar);

// Toggle menu (ikon burger)
const menuBtn = document.getElementById('menu-btn');
const navbar = document.querySelector('.navbar');

menuBtn.addEventListener('click', () => {
    navbar.classList.toggle('show'); // toggle class 'show' ke .navbar
});

// Toggle user-box (ikon user)
const userBtn = document.getElementById('user-btn');
const userBox = document.querySelector('.user-box');

userBtn.addEventListener('click', () => {
    userBox.classList.toggle('active'); // toggle class 'active' ke .user-box
});

// Tombol close form update
const closeBtn = document.getElementById('close-form');
if (closeBtn) {
    closeBtn.addEventListener('click', () => {
        document.querySelector('.update-container').style.display = 'none';
    });
}
