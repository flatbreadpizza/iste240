// Ricky Bills

var colors = ["royalblue", "crimson", "seagreen", "orange"];
var colorIndex = 0;

function down(element) {
    "use strict";
    var box = document.getElementById(element);
    box.style.top = parseInt(box.style.top) + 50 + "px";
}

function up(element) {
    "use strict";
    var box = document.getElementById(element);
    var top = parseInt(box.style.top) - 50;
    if (top < 0) {
        top = 0;
    }
    box.style.top = top + "px";
}

function changeColor(element) {
    "use strict";
    colorIndex = colorIndex + 1;
    if (colorIndex >= colors.length) {
        colorIndex = 0;
    }
    document.getElementById(element).style.backgroundColor = colors[colorIndex];
}

function reset(element) {
    "use strict";
    var box = document.getElementById(element);
    colorIndex = 0;
    box.style.top = "0px";
    box.style.backgroundColor = colors[0];
}
