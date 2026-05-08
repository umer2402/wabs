document.addEventListener("DOMContentLoaded", () => {
    const sidebar = document.getElementById("appSidebar");
    const backdrop = document.getElementById("sidebarBackdrop");
    const toggleButton = document.getElementById("sidebarToggle");

    const toggleSidebar = () => {
        sidebar?.classList.toggle("show");
        backdrop?.classList.toggle("show");
    };

    toggleButton?.addEventListener("click", toggleSidebar);
    backdrop?.addEventListener("click", toggleSidebar);

    document.querySelectorAll("[data-auto-dismiss]").forEach((element) => {
        setTimeout(() => element.remove(), 5000);
    });
});
