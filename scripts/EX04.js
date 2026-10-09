// Ricky Bills

function myFunction() {
  var x = document.getElementById("myTopnav");
  if (x.className === "topnav") {
    x.className += " responsive";
  } else {
    x.className = "topnav";
  }
}

// 4A
var lightState = false;

function change(id, img)
{
    document.getElementById(id).src = img;
}

function toggleBulb()
{
"use strict";
    const message = document.getElementById("message");

    if (lightState === false) {
        change("bulb", "images/lightbulb_on.png");
        message.innerHTML = "Light is On. Please do not forget to turn off the lights when you leave the room.";
        lightState = true;
    }
    else {
        change("bulb", "images/lightbulb_off.png");
        message.innerHTML = "Lights Out. Time to Sleep and Recharge for Tomorrow.";
        lightState = false;
    }
}

// 4B
function welcomeStudent()
{
"use strict";
    const fname = document.getElementById("fname");
    let major = document.getElementById("major").value.trim();
    const output = document.getElementById("welcomeOutput");

    if (fname.value.trim() === '') {
        fname.style.backgroundColor = "pink";
        fname.style.border = "2px solid red";
        output.innerHTML = '';
        return;
    }

    fname.style.backgroundColor = '';
    fname.style.border = '';

    if (major === '') {
        major = "Undeclared";
    }

    const welcome = "Welcome " + fname.value.trim() + "! Your major is " + major + ".";
    output.innerHTML = welcome;
    alert(welcome);
    console.log(welcome);
}

function clearWelcomeStudent()
{
"use strict";
    const fname = document.getElementById("fname");
    fname.value = '';
    fname.style.backgroundColor = '';
    fname.style.border = '';
    document.getElementById("major").value = '';
    document.getElementById("welcomeOutput").innerHTML = '';
}

// 4C
function studyAdvisor()
{
"use strict";
    const hoursText = document.getElementById("studyHours").value;
    const hours = parseFloat(hoursText);
    const output = document.getElementById("studyOutput");

    if (hoursText === '') {
        output.innerHTML = "Please enter your study hours.";
    }
    else if (hours < 0) {
        output.innerHTML = "Study hours cannot be negative.";
    }
    else if (hours <= 4) {
        output.innerHTML = "You may need to dedicate more time to studying.";
    }
    else if (hours <= 10) {
        output.innerHTML = "Good start. Additional study time may improve performance.";
    }
    else if (hours <= 20) {
        output.innerHTML = "Excellent study habits. Keep up the great work.";
    }
    else {
        output.innerHTML = "Outstanding dedication to your coursework.";
    }
}

// 4D
function themeSelector()
{
"use strict";
    const choice = document.getElementById("themeColor");
    const colorName = choice.options[choice.selectedIndex].text;

    if (choice.value === "clear") {
        document.body.style.backgroundColor = '';
    }
    else {
        document.body.style.backgroundColor = choice.value;
    }

    document.getElementById("themeOutput").innerHTML = "Selected Theme Color: " + colorName;
}

// 4E
function gpaRecognition()
{
"use strict";
    const gpaText = document.getElementById("gpa").value.trim();
    const gpa = Number(gpaText);
    const output = document.getElementById("gpaOutput");

    if (gpaText === '') {
        output.innerHTML = "Please enter a GPA.";
    }
    else if (isNaN(gpa)) {
        output.innerHTML = "The GPA must be a number.";
    }
    else if (gpa < 0) {
        output.innerHTML = "The GPA cannot be below 0.";
    }
    else if (gpa > 4) {
        output.innerHTML = "The GPA cannot be above 4.0.";
    }
    else if (gpa >= 3.85) {
        output.innerHTML = "Dean List";
    }
    else if (gpa >= 3.5) {
        output.innerHTML = "Strong Academic Standing";
    }
    else if (gpa >= 3.0) {
        output.innerHTML = "Good Academic Progress";
    }
    else {
        output.innerHTML = "Improvement Recommended";
    }
}

function clearGPARecognition()
{
"use strict";
    document.getElementById("gpa").value = '';
    document.getElementById("gpaOutput").innerHTML = '';
}

// 4F
function tuitionEstimator()
{
"use strict";
    const creditsText = document.getElementById("credits").value;
    const costText = document.getElementById("cost").value;
    const credits = parseFloat(creditsText);
    const cost = parseFloat(costText);
    const output = document.getElementById("tuitionOutput");

    if (creditsText === '') {
        output.innerHTML = "Please enter the number of credits.";
    }
    else if (costText === '') {
        output.innerHTML = "Please enter the cost per credit.";
    }
    else if (credits < 0 || cost < 0) {
        output.innerHTML = "The credits and the cost cannot be negative.";
    }
    else {
        const tuition = "Tuition is $" + (credits * cost).toFixed(2);
        output.innerHTML = tuition;
        console.log(tuition);
    }
}

function clearTuitionCosts()
{
"use strict";
    document.getElementById("credits").value = '';
    document.getElementById("cost").value = '';
    document.getElementById("tuitionOutput").innerHTML = '';
}

function showLastUpdated()
{
"use strict";
    const days = ["Sunday", "Monday", "Tuesday", "Wednesday", "Thursday", "Friday", "Saturday"];
    const months = ["January", "February", "March", "April", "May", "June", "July",
                    "August", "September", "October", "November", "December"];
    const changed = new Date(document.lastModified);

    document.getElementById("lastUpdated").innerHTML = days[changed.getDay()] + ", " +
        months[changed.getMonth()] + " " + changed.getDate() + ", " + changed.getFullYear();
}
