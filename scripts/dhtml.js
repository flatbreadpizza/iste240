// Ricky Bills

<<<<<<< HEAD
// Move Up / Down and Change Color box (first DHTML demo)
=======
>>>>>>> 48bbc7fa6d17d0f33afc5efafba50a75e55570e9
var colors = ["royalblue", "crimson", "seagreen", "orange"];
var colorIndex = 0;

function down(element) {
    "use strict";
    const box = document.getElementById(element);
<<<<<<< HEAD
    // stop at the bottom of its stage, like right() stops at the edge
    const floor = box.parentNode.clientHeight - box.offsetHeight;
    let top = parseInt(box.style.top, 10) + 50;
    if (top > floor) {
        top = floor;
    }
    box.style.top = top + "px";
=======
    box.style.top = parseInt(box.style.top, 10) + 50 + "px";
>>>>>>> 48bbc7fa6d17d0f33afc5efafba50a75e55570e9
}

function up(element) {
    "use strict";
    const box = document.getElementById(element);
    let top = parseInt(box.style.top, 10) - 50;
    if (top < 0) {
        top = 0;
    }
    box.style.top = top + "px";
}

function changeColor(element) {
    "use strict";
    const box = document.getElementById(element);
    colorIndex = colorIndex + 1;
    if (colorIndex >= colors.length) {
        colorIndex = 0;
    }
    box.style.backgroundColor = colors[colorIndex];
}

<<<<<<< HEAD
// renamed from reset() so it doesn't clash with the circle's reset below
function resetBox(element) {
=======
function reset(element) {
>>>>>>> 48bbc7fa6d17d0f33afc5efafba50a75e55570e9
    "use strict";
    const box = document.getElementById(element);
    colorIndex = 0;
    box.style.top = "0px";
    box.style.backgroundColor = colors[0];
}

/*****************************************************************************
    dhtml.js   JavaScript
    Ricky Bills - ISTE240 Week 07 DHTML
*****************************************************************************/

// mobile menu, same as the other pages
function myFunction() {
  var x = document.getElementById("myTopnav");
  if (x.className === "topnav") {
    x.className += " responsive";
  } else {
    x.className = "topnav";
  }
}

// week 6 mouseover code, swaps the picture an img shows
function change(id, img)
{
"use strict";
    document.getElementById(id).src = img;
}

// shortcut from the lecture so getElementById isn't typed on every line
function $(id)
{
"use strict";
    return document.getElementById(id);
}

// global so Stop and Reset can cancel whatever timer is running
var moving;
var fading;

// the furthest left value that still keeps the circle inside its box
function maxLeft(id)
{
"use strict";
    return $(id).parentNode.clientWidth - $(id).offsetWidth;
}

// each click moves the circle 50px, like the class demo
function right(id)
{
"use strict";
    var current = parseInt($(id).style.left);
    stopMoving();

    if (current >= maxLeft(id)) {
        alert("That is as far to the right that you can move the circle.");
    }
    else {
        $(id).style.left = Math.min(current + 50, maxLeft(id)) + "px";
    }

}//end of javascript function right

function left(id)
{
"use strict";
    var current = parseInt($(id).style.left);
    stopMoving();
    $(id).style.left = Math.max(current - 50, 0) + "px";

}//end of javascript function left

// setTimeout calls this again every 10ms until Stop is pressed,
// and the circle starts over at the left once it reaches the edge
function moveAutomatically(id)
{
"use strict";
    var next = parseInt($(id).style.left) + 2;
    stopMoving();

    if (next > maxLeft(id)) {
        next = 0;
    }
    $(id).style.left = next + "px";
    moving = setTimeout(function () { moveAutomatically(id); }, 10);

}//end of javascript function moveAutomatically

function stopMoving()
{
"use strict";
    clearTimeout(moving);
}

// opacity runs from 0 to 1, so this needs parseFloat instead of parseInt.
// Fade In stays locked until the fade out is done so the two can't fight.
function fadeOut(id)
{
"use strict";
    var opacity = parseFloat($(id).style.opacity);
    clearTimeout(fading);

    if (opacity > 0) {
        $(id).style.opacity = Math.max(opacity - 0.01, 0).toFixed(2);
        $("fadeInBtn").disabled = true;
        fading = setTimeout(function () { fadeOut(id); }, 10);
    }
    else {
        $("fadeInBtn").disabled = false;
    }

}//end of javascript function fadeOut

function fadeIn(id)
{
"use strict";
    var opacity = parseFloat($(id).style.opacity);
    clearTimeout(fading);

    if (opacity < 1) {
        $(id).style.opacity = Math.min(opacity + 0.01, 1).toFixed(2);
        $("fadeOutBtn").disabled = true;
        fading = setTimeout(function () { fadeIn(id); }, 10);
    }
    else {
        $("fadeOutBtn").disabled = false;
    }

}//end of javascript function fadeIn

// stops everything and puts the circle back where it started
function reset(id)
{
"use strict";
    stopMoving();
    clearTimeout(fading);
    $(id).style.left = "0px";
    $(id).style.opacity = "1";
    $("fadeOutBtn").disabled = false;
    $("fadeInBtn").disabled = false;

}//end of javascript function reset
