import "./bootstrap";

document.addEventListener("DOMContentLoaded", () => {
    const nav = document.getElementById("date-nav");
    if (!nav) return;

    const buttons = nav.querySelectorAll(".date-btn");
    buttons.forEach((button) => {
        button.addEventListener("click", () => {
            buttons.forEach((btn) => {
                btn.classList.remove("bg-bg-primary", "text-textSecondary");
                btn.classList.add("bg-textSecondary", "text-textPrimary");
            });
            button.classList.remove("bg-textSecondary", "text-textPrimary");
            button.classList.add("bg-bg-primary", "text-textSecondary");
        });
    });

    const menuNav = document.querySelector(".nav-menu");
    const links = menuNav.querySelectorAll(".menu-link");
    const border = menuNav.querySelector(".active-border");

    function setBorder(index) {
        const link = links[index];
        border.style.left = link.offsetLeft + "px";
    }

    setBorder(0);

    links.forEach((link, i) => {
        link.addEventListener("click", (e) => {
            e.preventDefault();
            setBorder(i);
        });
    });
});
