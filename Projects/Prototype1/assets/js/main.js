/* placeholder Prototype B - mobile menu, copy buttons, "Run it yourself" placeholder */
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

  Array.prototype.forEach.call(document.querySelectorAll("[data-copy]"), function (btn) {
    btn.addEventListener("click", function () {
      var block = btn.closest(".code-block");
      var codeEl = block ? block.querySelector("pre code") : null;
      if (!codeEl) { return; }
      var done = function (label) {
        btn.textContent = label;
        setTimeout(function () { btn.textContent = "Copy"; }, 1500);
      };
      if (navigator.clipboard && navigator.clipboard.writeText) {
        navigator.clipboard.writeText(codeEl.textContent).then(function () {
          done("Copied!");
        }, function () {
          done("Select and copy");
        });
      } else {
        done("Select and copy");
      }
    });
  });

  Array.prototype.forEach.call(document.querySelectorAll("[data-try]"), function (btn) {
    btn.addEventListener("click", function () {
      var msg = btn.nextElementSibling;
      if (msg) {
        msg.textContent = "The online code editor will be added in the final version of the site.";
      }
    });
  });
})();
