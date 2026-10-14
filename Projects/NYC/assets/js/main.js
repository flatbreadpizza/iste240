/*****************************************************************************
    main.js - shared scripts for every page of the My New York guide
    Ricky Bills - ISTE240 Individual Project Part 1 (Midterm)

    1. mobile menu toggle (every page)
    2. slideshow (any element with class "slideshow")
    3. place map image rollover (home page)
    4. thank-you page greeting (thanks.html)
*****************************************************************************/


/* ---------- 1. mobile menu ---------- */
function setupMenu() {
    "use strict";
    const button = document.getElementById("menu-toggle");
    const nav = document.getElementById("site-nav");
    if (!button || !nav) {
        return;
    }

    button.addEventListener("click", function () {
        const isOpen = nav.classList.toggle("open");
        button.setAttribute("aria-expanded", isOpen ? "true" : "false");
    });
}


/* ---------- 2. slideshow ---------- */
// the slides are plain HTML so they still show (stacked) without JavaScript;
// this adds the prev/next buttons, the dots and the one-at-a-time display
function setupSlideshow(show) {
    "use strict";
    const slides = show.querySelectorAll(".slide");
    const controls = show.querySelector(".slide-controls");
    const dotHolder = show.querySelector(".slide-dots");
    const counter = show.querySelector(".slide-count");
    const dots = [];
    let current = 0;

    if (slides.length === 0 || !controls) {
        return;
    }

    function showSlide(n) {
        // wrap around at both ends
        current = (n + slides.length) % slides.length;

        slides.forEach(function (slide, i) {
            slide.classList.toggle("is-active", i === current);
        });
        dots.forEach(function (dot, i) {
            dot.classList.toggle("is-active", i === current);
            dot.setAttribute("aria-current", i === current ? "true" : "false");
        });
        if (counter) {
            counter.textContent = (current + 1) + " / " + slides.length;
        }
    }

    // one dot per slide
    slides.forEach(function (slide, i) {
        const dot = document.createElement("button");
        dot.type = "button";
        dot.className = "slide-dot";
        dot.setAttribute("aria-label", "Show slide " + (i + 1));
        dot.addEventListener("click", function () {
            showSlide(i);
        });
        dotHolder.appendChild(dot);
        dots.push(dot);
    });

    show.querySelector(".slide-prev").addEventListener("click", function () {
        showSlide(current - 1);
    });
    show.querySelector(".slide-next").addEventListener("click", function () {
        showSlide(current + 1);
    });

    // left/right arrow keys work while focus is inside the slideshow
    show.addEventListener("keydown", function (event) {
        if (event.key === "ArrowLeft") {
            showSlide(current - 1);
        } else if (event.key === "ArrowRight") {
            showSlide(current + 1);
        }
    });

    show.classList.add("js-ready");
    controls.hidden = false;
    showSlide(0);
}


/* ---------- 3. place map image rollover ---------- */
// hovering (or tabbing to) Manhattan, Brooklyn or Long Island on the map, or
// its name in the list under the map, swaps the preview photo and caption.
// each place's photo comes from the data-photo / data-alt attributes on its
// list item, and its photo credit (if it isn't Ricky's) from data-credit.
function setupMap() {
    "use strict";
    const map = document.getElementById("nyc-map");
    const photo = document.getElementById("map-photo");
    const title = document.getElementById("map-title-text");
    const blurb = document.getElementById("map-blurb");
    const credit = document.getElementById("map-credit");
    const area = document.querySelector(".map-area");
    if (!map || !photo || !area) {
        return;
    }

    const items = document.querySelectorAll(".place-list li[data-place]");
    const original = {
        src: photo.getAttribute("src"),
        alt: photo.alt,
        title: title.textContent,
        blurb: blurb.textContent
    };

    // preload the rollover photos so the swap is instant
    items.forEach(function (item) {
        const img = new Image();
        img.src = item.dataset.photo;
    });

    function setActive(name) {
        items.forEach(function (item) {
            item.classList.toggle("is-active", item.dataset.place === name);
        });
        map.querySelectorAll(".place").forEach(function (shape) {
            shape.classList.toggle("is-active", shape.id === "map-" + name);
        });
    }

    function showPlace(name) {
        const item = document.querySelector('.place-list li[data-place="' + name + '"]');
        if (!item) {
            return;
        }
        photo.src = item.dataset.photo;
        photo.alt = item.dataset.alt;
        title.textContent = item.querySelector("a").textContent;
        blurb.textContent = item.querySelector(".blurb").textContent;
        credit.textContent = item.dataset.credit || "";
        setActive(name);
    }

    function reset() {
        photo.src = original.src;
        photo.alt = original.alt;
        title.textContent = original.title;
        blurb.textContent = original.blurb;
        credit.textContent = "";
        setActive("");
    }

    map.querySelectorAll(".place").forEach(function (shape) {
        const name = shape.id.replace("map-", "");
        shape.addEventListener("mouseenter", function () { showPlace(name); });
        shape.addEventListener("focus", function () { showPlace(name); });
    });

    items.forEach(function (item) {
        const name = item.dataset.place;
        item.addEventListener("mouseenter", function () { showPlace(name); });
        item.addEventListener("focusin", function () { showPlace(name); });
    });

    area.addEventListener("mouseleave", reset);
    area.addEventListener("focusout", function (event) {
        if (!area.contains(event.relatedTarget)) {
            reset();
        }
    });
}


/* ---------- 4. thank-you page greeting ---------- */
// survey-mail.php sends the visitor here with ?name=..., so greet them by name
function setupThanks() {
    "use strict";
    const target = document.getElementById("thanks-name");
    if (!target) {
        return;
    }
    const name = new URLSearchParams(window.location.search).get("name");
    if (name) {
        target.textContent = ", " + name;
    }
}


setupMenu();
document.querySelectorAll(".slideshow").forEach(setupSlideshow);
setupMap();
setupThanks();
