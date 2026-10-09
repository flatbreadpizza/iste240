// Ricky Bills

var colors = ["royalblue", "crimson", "seagreen", "orange"];
var colorIndex = 0;

function down(element) {
    "use strict";
    const box = document.getElementById(element);
    box.style.top = parseInt(box.style.top, 10) + 50 + "px";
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

function reset(element) {
    "use strict";
    const box = document.getElementById(element);
    colorIndex = 0;
    box.style.top = "0px";
    box.style.backgroundColor = colors[0];
}
