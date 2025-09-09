const toggleBtn = document.getElementById("menuToggle");
const menu = document.getElementById("menu");
const body = document.body;

// Ouverture/fermeture du menu
toggleBtn.addEventListener("click", () => {
    menu.classList.toggle("show");
    body.classList.toggle("menu-open");
});

// Ferme le menu quand on clique ailleurs
document.addEventListener("click", (e) => {
    const isClickInsideMenu = menu.contains(e.target);
    const isToggleBtn = toggleBtn.contains(e.target);

    if (!isClickInsideMenu && !isToggleBtn) {
        menu.classList.remove("show");
        body.classList.remove("menu-open");
    }
});

// Ferme le menu si on clique sur un lien
const links = menu.querySelectorAll("a");
links.forEach(link => {
    link.addEventListener("click", () => {
        menu.classList.remove("show");
        body.classList.remove("menu-open");
    });
});
