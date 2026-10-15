/*****************************************************************************
    main.js   JavaScript
    Ricky Bills - ISTE240 Individual Project Part 1 - My New York
*****************************************************************************/

// mobile menu, same idea as the other pages
function myFunction() {
  var x = document.getElementById("site-nav");
  if (x.className === "site-nav") {
    x.className += " open";
  } else {
    x.className = "site-nav";
  }
}

// slideshow, same code as my homepage
let slideIndex = 1;

// Next/previous controls
function plusSlides(n) {
  showSlides(slideIndex += n);
}

// Thumbnail image controls
function currentSlide(n) {
  showSlides(slideIndex = n);
}

function showSlides(n) {
  let i;
  let slides = document.getElementsByClassName("mySlides");
  let dots = document.getElementsByClassName("dot");
  if (n > slides.length) {slideIndex = 1}
  if (n < 1) {slideIndex = slides.length}
  for (i = 0; i < slides.length; i++) {
    slides[i].style.display = "none";
  }
  for (i = 0; i < dots.length; i++) {
    dots[i].className = dots[i].className.replace(" active", "");
  }
  // flow-root so the floated photo stays inside the slide
  slides[slideIndex-1].style.display = "flow-root";
  dots[slideIndex-1].className += " active";
}

// only the home page has a slideshow
if (document.getElementsByClassName("mySlides").length > 0) {
  showSlides(slideIndex);
}

// week 6 mouseover code, swaps the picture an img shows
function change(id, img)
{
"use strict";
    document.getElementById(id).src = img;
}

// thank you page, survey-mail.php adds ?name= to the address
var thanksName = document.getElementById("thanks-name");
if (thanksName) {
    var visitor = new URLSearchParams(window.location.search).get("name");
    if (visitor) {
        thanksName.textContent = ", " + visitor;
    }
}
