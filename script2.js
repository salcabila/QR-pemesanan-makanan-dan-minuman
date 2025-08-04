// slider
$('.hero-slider').slick({
    autoplay: true,
    infinite: true,
    speed: 500,
    nextArrow: $('.next'),
    prevArrow: $('.prev')
});

const header = document.querySelector('header');
function fixedNavbar() {
    header.classList.toggle('scrolled', window.scrollY > 0);
}
fixedNavbar();
window.addEventListener('scroll', fixedNavbar);

let menu = document.querySelector('#menu-btn');
let userBtn = document.querySelector('#user-btn');

if (menu) {
    menu.addEventListener('click', function () {
        let nav = document.querySelector('.navbar');
        nav.classList.toggle('active');
    });
}

if (userBtn) {
    userBtn.addEventListener('click', function () {
        let userBox = document.querySelector('.user-box');
        userBox.classList.toggle('active');
    });
}

const closeBtn = document.querySelector('#close-form');
if (closeBtn) {
    closeBtn.addEventListener('click', () => {
        document.querySelector('.update-container').style.display = 'none';
    });
}

