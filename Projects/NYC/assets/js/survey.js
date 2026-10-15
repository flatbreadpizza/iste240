/*****************************************************************************
    survey.js   JavaScript
    Ricky Bills - ISTE240 Individual Project Part 1 - My New York
    my Exercise 3 survey checks (scripts/ass3.js), updated for New York
*****************************************************************************/

function toISODate(d) {
  var m = d.getMonth() + 1;
  var day = d.getDate();
  if (m < 10) { m = "0" + m; }
  if (day < 10) { day = "0" + day; }
  return d.getFullYear() + "-" + m + "-" + day;
}

// red border and background on a field that needs fixing
function markField(el, ok) {
  if (ok) {
    el.classList.remove("invalid");
  } else {
    el.classList.add("invalid");
  }
}

function validateForm() {
"use strict";
var isvalid = true;

  // fix from Exercise 3: a field that passes no longer sets isvalid back to true
  var name = document.getElementById("visitorName");
  if (name.value.trim() == '') {
    markField(name, false);
    isvalid = false;
  } else {
    markField(name, true);
  }

  var group = document.getElementById("groupSize");
  if (group.value == '' || group.value < 1 || group.value > 10) {
    markField(group, false);
    isvalid = false;
  } else {
    markField(group, true);
  }

  var visitDate = document.getElementById("visitDate");
  var today = toISODate(new Date());
  if (visitDate.value == '' || visitDate.value >= today) {
    markField(visitDate, false);
    isvalid = false;
  } else {
    markField(visitDate, true);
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
    markField(activityGroup, false);
    isvalid = false;
  } else {
    markField(activityGroup, true);
  }

return (isvalid);
}//end of javascript function validateForm

// latest date the picker allows is yesterday
var dateInput = document.getElementById("visitDate");
var yesterday = new Date();
yesterday.setDate(yesterday.getDate() - 1);
dateInput.max = toISODate(yesterday);

// Clear Form also clears the red boxes
document.getElementById("survey-form").addEventListener("reset", function () {
  var bad = document.querySelectorAll(".invalid");
  for (var i = 0; i < bad.length; i++) {
    markField(bad[i], true);
  }
});
