/*****************************************************************************
    survey.js - checks the NYC visitor survey before it is emailed
    Ricky Bills - ISTE240 Individual Project Part 1 (updated Exercise 3)
*****************************************************************************/

// yyyy-mm-dd in local time, the format date inputs use
function toISODate(d) {
    "use strict";
    let m = d.getMonth() + 1;
    let day = d.getDate();
    if (m < 10) { m = "0" + m; }
    if (day < 10) { day = "0" + day; }
    return d.getFullYear() + "-" + m + "-" + day;
}

// flag a field as good or bad, both visually and for screen readers
function markField(el, ok) {
    "use strict";
    el.classList.toggle("invalid", !ok);
    if (el.tagName === "INPUT") {
        el.setAttribute("aria-invalid", ok ? "false" : "true");
    }
}

function validateForm() {
    "use strict";
    const problems = [];

    // name is required
    const name = document.getElementById("visitorName");
    const nameOk = name.value.trim() !== "";
    markField(name, nameOk);
    if (!nameOk) {
        problems.push("Enter your name.");
    }

    // email is optional, unless they asked for a copy of their answers
    const email = document.getElementById("visitorEmail");
    const wantsCopy = document.getElementById("sendCopy").checked;
    const emailText = email.value.trim();
    const emailOk = emailText === "" ? !wantsCopy : /^[^\s@]+@[^\s@]+\.[^\s@]+$/.test(emailText);
    markField(email, emailOk);
    if (!emailOk) {
        problems.push("Enter a valid email address so we can send you a copy.");
    }

    // group size has to be a whole number from 1 to 10
    const group = document.getElementById("groupSize");
    const size = Number(group.value);
    const groupOk = group.value !== "" && Number.isInteger(size) && size >= 1 && size <= 10;
    markField(group, groupOk);
    if (!groupOk) {
        problems.push("Group size must be a whole number from 1 to 10.");
    }

    // visit date has to be in the past
    const visitDate = document.getElementById("visitDate");
    const dateOk = visitDate.value !== "" && visitDate.value < toISODate(new Date());
    markField(visitDate, dateOk);
    if (!dateOk) {
        problems.push("Pick a visit date before today.");
    }

    // one favorite borough has to be picked
    const boroughOk = document.querySelector('input[name="borough"]:checked') !== null;
    markField(document.getElementById("boroughGroup"), boroughOk);
    if (!boroughOk) {
        problems.push("Choose your favorite borough.");
    }

    showProblems(problems);
    return problems.length === 0;
}//end of javascript function validateForm

// list every problem at the top of the form and move focus there
function showProblems(problems) {
    "use strict";
    const box = document.getElementById("form-errors");
    const list = box.querySelector("ul");
    list.innerHTML = "";

    if (problems.length === 0) {
        box.hidden = true;
        return;
    }

    problems.forEach(function (text) {
        const li = document.createElement("li");
        li.textContent = text;
        list.appendChild(li);
    });
    box.hidden = false;
    box.focus();
}

function setupSurvey() {
    "use strict";
    const form = document.getElementById("survey-form");
    if (!form) {
        return;
    }

    // newest date the picker allows is yesterday
    const yesterday = new Date();
    yesterday.setDate(yesterday.getDate() - 1);
    document.getElementById("visitDate").max = toISODate(yesterday);

    // live readout next to the rating slider
    const rating = document.getElementById("rating");
    const ratingValue = document.getElementById("ratingValue");
    rating.addEventListener("input", function () {
        ratingValue.textContent = rating.value;
    });

    form.addEventListener("submit", function (event) {
        if (!validateForm()) {
            event.preventDefault();
        }
    });

    // clearing the form also clears the error highlighting
    form.addEventListener("reset", function () {
        form.querySelectorAll(".invalid").forEach(function (el) {
            markField(el, true);
        });
        showProblems([]);
        ratingValue.textContent = "5";
    });
}

setupSurvey();
