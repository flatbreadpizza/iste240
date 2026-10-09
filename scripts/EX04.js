/*****************************************************************************
    EX04.js   JavaScript
    Ricky Bills - ISTE240 Exercise 04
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

// 4A - global so the page remembers if the light is on between clicks
let lightState = false;

function toggleBulb()
{
"use strict";
   var bulb = document.getElementById("bulb");
   var message = document.getElementById("message");

   if(lightState === false) {
      bulb.src = "images/lightbulb_on.png";
      bulb.alt = "Light bulb turned on";
      message.innerHTML = "Light is On. Please do not forget to turn off the lights when you leave the room.";
      lightState = true;
   }
   else {
      bulb.src = "images/lightbulb_off.png";
      bulb.alt = "Light bulb turned off";
      message.innerHTML = "Lights Out. Time to Sleep and Recharge for Tomorrow.";
      lightState = false;
   }

}//end of javascript function toggleBulb

// 4B - also runs on page load so old text from a refresh gets wiped
function clearWelcomeStudent() {
"use strict";
    var fname = document.getElementById("fname");
    fname.value = '';
    fname.style.backgroundColor = '';
    fname.style.borderColor = '';
    document.getElementById("major").value = '';
    document.getElementById("welcomeOutput").innerHTML = '';
}


function welcomeStudent()
{
"use strict";
    var fname = document.getElementById("fname");
    var major = document.getElementById("major").value.trim();
    var output = document.getElementById("welcomeOutput");

    // first name is required, so mark the box and stop with no output
    if (fname.value.trim() == '') {
        fname.style.backgroundColor = "pink";
        fname.style.borderColor = "red";
        output.innerHTML = '';
        return;
    }
    fname.style.backgroundColor = '';
    fname.style.borderColor = '';

    if (major == '') {
        major = "Undeclared";
    }

    var welcome = "Welcome " + fname.value.trim() + "! Your major is " + major + ".";
    output.innerHTML = welcome;
    alert(welcome);
    console.log(welcome);

}//end of javascript function welcomeStudent

// 4C
function studyAdvisor()
{
"use strict";
    var hoursBox = document.getElementById("studyHours");
    var output = document.getElementById("studyOutput");
    var hours = Number(hoursBox.value);

    if (hoursBox.value == '' || isNaN(hours) || hours < 0) {
        output.innerHTML = "Please enter your study hours (0 or more).";
    }
    else if (hours < 5) {
        output.innerHTML = "You may need to dedicate more time to studying.";
    }
    else if (hours < 11) {
        output.innerHTML = "Good start. Additional study time may improve performance.";
    }
    else if (hours < 21) {
        output.innerHTML = "Excellent study habits. Keep up the great work.";
    }
    else {
        output.innerHTML = "Outstanding dedication to your coursework.";
    }

}//end of javascript function studyAdvisor

// 4D - CLEAR removes the color and puts the normal page color back
function themeSelector()
{
"use strict";
    var choice = document.getElementById("themeColor");
    var colorName = choice.options[choice.selectedIndex].text;

    if (choice.value == "clear") {
        document.body.style.backgroundColor = '';
    }
    else {
        document.body.style.backgroundColor = choice.value;
    }

    document.getElementById("themeOutput").innerHTML = "Selected Theme Color: " + colorName;

}//end of javascript function themeSelector

// 4E
function clearGPARecognition(){
"use strict";
    document.getElementById("gpa").value = '';
    document.getElementById("gpaOutput").innerHTML = '';
}


function gpaRecognition()
{
"use strict";
    var gpaBox = document.getElementById("gpa");
    var output = document.getElementById("gpaOutput");
    var gpa = Number(gpaBox.value);

    if (gpaBox.value.trim() == '' || isNaN(gpa) || gpa < 0 || gpa > 4) {
        output.innerHTML = "Please enter a GPA from 0.0 to 4.0.";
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

}//end of javascript function gpaRecognition

// 4F
function clearTuitionCosts(){
    "use strict";
    document.getElementById("credits").value = '';
    document.getElementById("cost").value = '';
    document.getElementById("tuitionOutput").innerHTML ='';
}


function tuitionEstimator()
{
"use strict";
    var creditsBox = document.getElementById("credits");
    var costBox = document.getElementById("cost");
    var output = document.getElementById("tuitionOutput");
    var credits = Number(creditsBox.value);
    var cost = Number(costBox.value);

    if (creditsBox.value == '' || costBox.value == '' || credits < 0 || cost < 0) {
        output.innerHTML = "Please enter both the credits and the cost per credit.";
        return;
    }

    // toFixed(2) keeps the cents, so 730.4 shows as 730.40
    var tuition = "Tuition is $" + (credits * cost).toFixed(2);
    output.innerHTML = tuition;
    console.log(tuition);

}//end of javascript function tuitionEstimator
