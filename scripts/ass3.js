/* Exercise 3 scripts */

// mobile menu toggle
function myFunction() {
  var x = document.getElementById("myTopnav");
  if (x.className === "topnav") {
    x.className += " responsive";
  } else {
    x.className = "topnav";
  }
}

// ---------- helpers ----------

// date as YYYY-MM-DD
function toISODate(d) {
  var month = String(d.getMonth() + 1).padStart(2, "0");
  var day = String(d.getDate()).padStart(2, "0");
  return d.getFullYear() + "-" + month + "-" + day;
}

// show/clear a field error
function setError(wrapper, messageId, message) {
  document.getElementById(messageId).textContent = message;
  if (message) {
    wrapper.classList.add("has-error");
  } else {
    wrapper.classList.remove("has-error");
  }
}

// ---------- validation ----------

function validateForm() {
  var nameInput = document.getElementById("visitorName");
  var groupInput = document.getElementById("groupSize");
  var dateInput = document.getElementById("visitDate");
  var activityGroup = document.getElementById("activityGroup");
  var firstBad = null;

  // name
  var name = nameInput.value.trim();
  var nameMsg = "";
  if (name === "") {
    nameMsg = "Please enter your name.";
  } else if (!/^[A-Za-z][A-Za-z .'-]*$/.test(name)) {
    nameMsg = "Names can only use letters, spaces, apostrophes, hyphens and periods.";
  }
  setError(nameInput.parentNode, "visitorNameError", nameMsg);
  if (nameMsg && !firstBad) { firstBad = nameInput; }

  // group size
  var group = Number(groupInput.value);
  var groupMsg = "";
  if (groupInput.value === "" || !Number.isInteger(group) || group < 1 || group > 10) {
    groupMsg = "Group size must be a whole number from 1 to 10.";
  }
  setError(groupInput.parentNode, "groupSizeError", groupMsg);
  if (groupMsg && !firstBad) { firstBad = groupInput; }

  // visit date (must be in the past)
  var visit = dateInput.value;
  var today = toISODate(new Date());
  var dateMsg = "";
  if (visit === "") {
    dateMsg = "Please enter the date you visited.";
  } else if (!/^\d{4}-\d{2}-\d{2}$/.test(visit) || isNaN(new Date(visit + "T00:00:00").getTime())) {
    dateMsg = "Please enter a valid date.";
  } else if (visit >= today) {
    dateMsg = "Your visit must be in the past; today and future dates are not allowed.";
  } else if (visit < "1900-01-01") {
    dateMsg = "Please enter a date after 1900.";
  }
  setError(dateInput.parentNode, "visitDateError", dateMsg);
  if (dateMsg && !firstBad) { firstBad = dateInput; }

  // favorite activity
  var picked = document.querySelector('input[name="activity"]:checked');
  var activityMsg = picked ? "" : "Please pick your favorite activity.";
  setError(activityGroup, "activityError", activityMsg);
  if (activityMsg && !firstBad) { firstBad = activityGroup.querySelector("input"); }

  if (firstBad) {
    firstBad.focus();
    return false;
  }
  return true;
}

// ---------- page setup ----------

document.addEventListener("DOMContentLoaded", function () {
  var form = document.getElementById("survey-form");
  var dateInput = document.getElementById("visitDate");
  var rating = document.getElementById("rating");
  var ratingValue = document.getElementById("ratingValue");

  // confirmation page has no form
  if (!form) { return; }

  // latest pickable date is yesterday
  var yesterday = new Date();
  yesterday.setDate(yesterday.getDate() - 1);
  dateInput.max = toISODate(yesterday);
  dateInput.min = "1900-01-01";

  // slider readout
  rating.addEventListener("input", function () {
    ratingValue.textContent = rating.value;
  });

  // clear errors as they're fixed
  form.addEventListener("input", function (e) {
    var wrapper = e.target.closest(".field, .choice-group");
    if (!wrapper) { return; }
    var msg = wrapper.querySelector(".error-msg");
    if (msg && msg.textContent) {
      msg.textContent = "";
      wrapper.classList.remove("has-error");
    }
  });

  // reset errors and readout
  form.addEventListener("reset", function () {
    var i;
    var msgs = form.querySelectorAll(".error-msg");
    var flagged = form.querySelectorAll(".has-error");
    for (i = 0; i < msgs.length; i++) { msgs[i].textContent = ""; }
    for (i = 0; i < flagged.length; i++) { flagged[i].classList.remove("has-error"); }
    setTimeout(function () {
      ratingValue.textContent = rating.value;
    }, 0);
  });
});
