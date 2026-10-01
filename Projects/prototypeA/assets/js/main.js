/* JavaStart Prototype A - mobile menu toggle + "Try it" placeholder */
(function () {
  "use strict";
  var toggle = document.querySelector(".menu-toggle");
  var nav = document.getElementById("lesson-nav");

  if (toggle && nav) {
    toggle.addEventListener("click", function () {
      var open = toggle.getAttribute("aria-expanded") === "true";
      toggle.setAttribute("aria-expanded", String(!open));
      nav.classList.toggle("is-open", !open);
    });
    document.addEventListener("keydown", function (e) {
      if (e.key === "Escape" && nav.classList.contains("is-open")) {
        toggle.setAttribute("aria-expanded", "false");
        nav.classList.remove("is-open");
        toggle.focus();
      }
    });
  }

  var tryButtons = document.querySelectorAll("[data-try]");
  Array.prototype.forEach.call(tryButtons, function (btn) {
    btn.addEventListener("click", function () {
      var msg = btn.nextElementSibling;
      if (msg) {
        msg.textContent = "The online code editor will be added in the final version of the site.";
      }
    });
  });
})();
