import "./bootstrap";

// Import Bootstrap JavaScript
import "bootstrap/dist/js/bootstrap.bundle.min.js";

// Import jQuery (required for AdminLTE)
import $ from "jquery";
window.$ = window.jQuery = $;

// Import AdminLTE
import "admin-lte/dist/js/adminlte.min.js";

import Alpine from "alpinejs";

window.Alpine = Alpine;

Alpine.start();

// ApotekPro Custom JavaScript
document.addEventListener("DOMContentLoaded", function () {
    // Auto-hide alerts after 5 seconds
    setTimeout(function () {
        $(".alert").fadeOut("slow");
    }, 5000);

    // Initialize tooltips
    $('[data-toggle="tooltip"]').tooltip();

    // Initialize popovers
    $('[data-toggle="popover"]').popover();
});
