var menuHolder = document.getElementById('menuHolder');
var mainNavigation = document.getElementById('mainNavigation');
var menuButton = document.querySelector('.menu-button');
var menuIcon = menuButton.querySelector('i');
var menuText = menuButton.querySelector('.menu-text');

// Set the menu icon and text to the default (open) state
menuIcon.className = 'bi bi-list me-1'; // Default open state icon
menuText.textContent = 'Menu';

// You can still add functionality to show/hide the menu
function menuToggle() {
  if (menuHolder.className === "drawMenu") {
    menuHolder.className = "";
    mainNavigation.classList.remove('navbar-open');
  } else {
    menuHolder.className = "drawMenu";
    mainNavigation.classList.add('navbar-open');
  }
}

document.addEventListener('click', function (event) {
  if (!menuHolder.contains(event.target) && !menuButton.contains(event.target)) {
    if (menuHolder.className === 'drawMenu') {
      menuToggle();
    }
  }
});
