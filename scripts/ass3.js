function myFunction() {
  var x = document.getElementById("myTopnav");
  if (x.className === "topnav") {
    x.className += " responsive";
  } else {
    x.className = "topnav";
  }
}

function toISODate(d) {
  var m = d.getMonth() + 1;
  var day = d.getDate();
  if (m < 10) { m = "0" + m; }
  if (day < 10) { day = "0" + day; }
  return d.getFullYear() + "-" + m + "-" + day;
}

function validateForm() {
"use strict";
var isvalid = true;

  var name = document.getElementById("visitorName");
  if (name.value == '') {
    name.style.borderColor = "red";
    name.style.backgroundColor = "pink";
    isvalid = false;
  } else {
    name.style = null;
    isvalid = true;
  }

  var group = document.getElementById("groupSize");
  if (group.value == '' || group.value < 1 || group.value > 10) {
    group.style.borderColor = "red";
    group.style.backgroundColor = "pink";
    isvalid = false;
  } else {
    group.style = null;
    isvalid = true;
  }

  var visitDate = document.getElementById("visitDate");
  var today = toISODate(new Date());
  if (visitDate.value == '' || visitDate.value >= today) {
    visitDate.style.borderColor = "red";
    visitDate.style.backgroundColor = "pink";
    isvalid = false;
  } else {
    visitDate.style = null;
    isvalid = true;
  }

  var activityGroup = document.getElementById("activityGroup");
  var activityInputs = document.getElementsByName("activity");
  var picked = false;
  for (var i = 0; i < activityInputs.length; i++) {
    if (activityInputs[i].checked) {
      picked = true;
    }
  }
  if (!picked) {
    activityGroup.style.borderColor = "red";
    activityGroup.style.backgroundColor = "pink";
    isvalid = false;
  } else {
    activityGroup.style = null;
    isvalid = true;
  }

return (isvalid);
}//end of javascript function validateForm

var dateInput = document.getElementById("visitDate");
var yesterday = new Date();
yesterday.setDate(yesterday.getDate() - 1);
dateInput.max = toISODate(yesterday);

if (window.location.search.indexOf("sent=1") != -1) {
  alert("Form submitted");
}
