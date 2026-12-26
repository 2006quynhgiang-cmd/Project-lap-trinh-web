const generateButton = document.querySelector(".btn-generate");

const dropdownMenu = document.querySelector(".dropdown-menu");

const dropdown = document.querySelector(".dropdown");

generateButton.addEventListener("click", function() {

    const isOpen = dropdownMenu.classList.toggle("show");

    generateButton.setAttribute("aria-expanded", isOpen);

});
document.addEventListener("click", function(event) {

    if (!dropdown.contains(event.target)) {

        dropdownMenu.classList.remove("show");

        generateButton.setAttribute("aria-expanded", "false");

    }

});
// Chuyển trạng thái thanh menu chính

const navItems = document.querySelectorAll(".nav-item");

navItems.forEach(function(item) {

    item.addEventListener("click", function() {

        navItems.forEach(function(nav) {
            nav.classList.remove("active-nav");
        });

        item.classList.add("active-nav");

    });

});
// Lấy tất cả dropdown trên thanh menu CRM

const navDropdowns = document.querySelectorAll(".nav-dropdown");
function closeAllMenus() {

    navDropdowns.forEach(function(dropdown) {

        const menu = dropdown.querySelector(".nav-dropdown-menu");

        const button = dropdown.querySelector(".nav-item");

        menu.classList.remove("show");

        button.setAttribute("aria-expanded", "false");

    });

}
navDropdowns.forEach(function(dropdown) {

    const button = dropdown.querySelector(".nav-item");

    const menu = dropdown.querySelector(".nav-dropdown-menu");

    button.addEventListener("click", function() {

        const isOpen = menu.classList.contains("show");

        closeAllMenus();

        if (!isOpen) {

            menu.classList.add("show");

            button.setAttribute("aria-expanded", "true");

        }

    });

});
// Dropdown tài khoản

const accountDropdown = document.querySelector(".account-dropdown");

const accountButton = document.querySelector(".account-btn");

const accountMenu = document.querySelector(".account-menu");
document.addEventListener("click", function(event) {

    if (!event.target.closest(".nav-dropdown")) {

        closeAllMenus();

    }

});
document.addEventListener("keydown", function(event) {

    if (event.key === "Escape") {

        closeAllMenus();

    }

});
// Hàm đóng tài khoản
function closeAccountMenu() {

    accountMenu.classList.remove("show");

    accountButton.setAttribute("aria-expanded", "false");

}
// Xử lý khi nhấn tài khoản
accountButton.addEventListener("click", function() {

    const isOpen = accountMenu.classList.toggle("show");

    accountButton.setAttribute("aria-expanded", isOpen);

});
// Nhấn ra ngoài để đóng tài khoản
document.addEventListener("click", function(event) {

    if (!accountDropdown.contains(event.target)) {

        closeAccountMenu();

    }

});
// HOẶC NHẤN ESC
document.addEventListener("keydown", function(event) {

    if (
        event.key === "Escape" &&
        accountMenu.classList.contains("show")
    ) {

        closeAccountMenu();

        accountButton.focus();

    }

});