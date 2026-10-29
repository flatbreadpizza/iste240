/*****************************************************************************
    EX05.js   JavaScript
    Ricky Bills - ISTE240 Exercise 05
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

// shared input checks: pink box + red border, same as Exercise 4
function markError(box)
{
"use strict";
    box.style.backgroundColor = "pink";
    box.style.border = "3px solid red";
}

function clearError(box)
{
"use strict";
    box.style.backgroundColor = '';
    box.style.border = '';
}

function showMessage(id, text, isError)
{
"use strict";
    const message = document.getElementById(id);
    message.textContent = text;
    message.className = isError ? "message error" : "message ok";
}

function clearMessage(id)
{
"use strict";
    const message = document.getElementById(id);
    message.textContent = '';
    message.className = "message";
}

function money(amount)
{
"use strict";
    return "$" + amount.toFixed(2);
}


// 5A + 5D: each menu color and a partner color with good contrast (4.5:1 or better)
var colorPairs = {
    Plum: "Indigo",
    Navy: "White",
    Tomato: "Black",
    OrangeRed: "Black",
    MediumPurple: "Black",
    HotPink: "Black",
    Turquoise: "Black",
    LightGreen: "Black",
    LightSkyBlue: "Navy",
    Yellow: "Black",
    Bisque: "Maroon",
    Lime: "Black",
    LightBlue: "Navy",
    LemonChiffon: "DarkSlateGray",
    MediumAquaMarine: "Black",
    Maroon: "LightGray"
};

// 5A
var moves = 0;
var MOVE_STEP = 10;
var MAX_MOVES = 10;

function moveText()
{
"use strict";
    const text = document.getElementById("movingText");
    moves = moves + 1;

    // the 10th press sends the text back to the start
    if (moves >= MAX_MOVES) {
        resetText();
        document.getElementById("moveCount").textContent = "Moves: 10 of 10 - back to the start!";
        return;
    }

    text.style.left = (moves * MOVE_STEP) + "px";
    document.getElementById("moveCount").textContent = "Moves: " + moves + " of " + MAX_MOVES;

}//end of javascript function moveText

function resetText()
{
"use strict";
    moves = 0;
    document.getElementById("movingText").style.left = "0px";
    document.getElementById("moveCount").textContent = "Moves: 0 of " + MAX_MOVES;

}//end of javascript function resetText

function changeTextColor()
{
"use strict";
    const color = document.getElementById("colorChoice").value;
    const text = document.getElementById("movingText");

    if (color === '') {
        showMessage("colorMessage", "Pick a color from the menu first.", true);
        return;
    }

    // light text gets a dark background and dark text gets a light one
    text.style.color = color;
    text.style.backgroundColor = colorPairs[color];
    showMessage("colorMessage", color + " text on " + colorPairs[color] + " background.", false);

    colorPartD();

}//end of javascript function changeTextColor


// 5B
var roster = [];

function addPlayer()
{
"use strict";
    const nameBox = document.getElementById("playerName");
    const jerseyBox = document.getElementById("jerseyNumber");
    const positionBox = document.getElementById("playerPosition");
    const name = nameBox.value.trim();
    const jersey = jerseyBox.value.trim();
    const position = positionBox.value.trim();
    let problems = [];

    clearError(nameBox);
    clearError(jerseyBox);
    clearError(positionBox);

    if (name === '') {
        markError(nameBox);
        problems.push("Please enter the player's name.");
    }

    if (jersey === '') {
        markError(jerseyBox);
        problems.push("Please enter a jersey number.");
    }
    else if (isNaN(Number(jersey))) {
        markError(jerseyBox);
        problems.push("The jersey number must be numeric.");
    }
    else if (!/^[0-9]{1,2}$/.test(jersey)) {
        markError(jerseyBox);
        problems.push("The jersey number must be a whole number from 0 to 99.");
    }
    else if (jerseyTaken(Number(jersey))) {
        markError(jerseyBox);
        problems.push("Jersey #" + Number(jersey) + " already belongs to another player.");
    }

    if (position === '') {
        markError(positionBox);
        problems.push("Please enter the player's position.");
    }

    if (problems.length > 0) {
        showMessage("rosterMessage", problems.join(" "), true);
        return;
    }

    roster.push({ name: name, jersey: Number(jersey), position: position });
    showRoster();
    showMessage("rosterMessage", name + " was added to the roster.", false);

    nameBox.value = '';
    jerseyBox.value = '';
    positionBox.value = '';
    nameBox.focus();

}//end of javascript function addPlayer

function jerseyTaken(number)
{
"use strict";
    for (let i = 0; i < roster.length; i++) {
        if (roster[i].jersey === number) {
            return true;
        }
    }
    return false;
}

// rebuilds the table rows from the roster array
function showRoster()
{
"use strict";
    const body = document.getElementById("rosterBody");
    body.textContent = '';

    if (roster.length === 0) {
        const emptyRow = document.createElement("tr");
        const emptyCell = document.createElement("td");
        emptyCell.colSpan = 4;
        emptyCell.textContent = "No players added yet.";
        emptyRow.appendChild(emptyCell);
        body.appendChild(emptyRow);
    }

    for (let i = 0; i < roster.length; i++) {
        const row = document.createElement("tr");
        const values = [i + 1, roster[i].name, roster[i].jersey, roster[i].position];

        for (let j = 0; j < values.length; j++) {
            const cell = document.createElement("td");
            cell.textContent = values[j];
            row.appendChild(cell);
        }
        body.appendChild(row);
    }

    document.getElementById("playerCount").textContent = roster.length;

}//end of javascript function showRoster

function clearRoster()
{
"use strict";
    roster = [];
    showRoster();

    clearError(document.getElementById("playerName"));
    clearError(document.getElementById("jerseyNumber"));
    clearError(document.getElementById("playerPosition"));
    showMessage("rosterMessage", "The roster was cleared.", false);

}//end of javascript function clearRoster


// 5C
var ADULT_PRICE = 18;
var CHILD_PRICE = 10;
var SENIOR_PRICE = 12;
var TAX_RATE = 0.08;

// blank counts as 0; anything else has to be a whole number 0 or higher
function readTickets(box, label, problems)
{
"use strict";
    const text = box.value.trim();
    const count = Number(text);

    if (text === '') {
        return 0;
    }
    if (isNaN(count)) {
        markError(box);
        problems.push(label + " tickets must be a number.");
    }
    else if (count < 0) {
        markError(box);
        problems.push(label + " tickets cannot be negative.");
    }
    else if (!Number.isInteger(count)) {
        markError(box);
        problems.push(label + " tickets must be a whole number.");
    }
    else {
        return count;
    }
    return 0;
}

function calculateTickets()
{
"use strict";
    const boxes = document.getElementById("ticketForm").getElementsByTagName("input");
    const grand = document.getElementById("grandTotal");
    let problems = [];

    for (let i = 0; i < boxes.length; i++) {
        clearError(boxes[i]);
    }

    const adults = readTickets(document.getElementById("adultTickets"), "Adult", problems);
    const children = readTickets(document.getElementById("childTickets"), "Child", problems);
    const seniors = readTickets(document.getElementById("seniorTickets"), "Senior", problems);

    let adultTotal = 0;
    let childTotal = 0;
    let seniorTotal = 0;
    let subtotal = 0;
    let tax = 0;
    let grandTotal = 0;

    if (problems.length > 0) {
        showMessage("ticketMessage", problems.join(" "), true);
        grand.className = "grand-total";
    }
    else {
        adultTotal = adults * ADULT_PRICE;
        childTotal = children * CHILD_PRICE;
        seniorTotal = seniors * SENIOR_PRICE;
        subtotal = adultTotal + childTotal + seniorTotal;
        tax = subtotal * TAX_RATE;
        grandTotal = subtotal + tax;

        // under $50 green, $50 to $100 orange, above $100 red
        if (grandTotal < 50) {
            grand.className = "grand-total total-low";
        }
        else if (grandTotal <= 100) {
            grand.className = "grand-total total-mid";
        }
        else {
            grand.className = "grand-total total-high";
        }

        showMessage("ticketMessage", (adults + children + seniors) + " ticket(s) priced.", false);
    }

    document.getElementById("adultTotal").textContent = money(adultTotal);
    document.getElementById("childTotal").textContent = money(childTotal);
    document.getElementById("seniorTotal").textContent = money(seniorTotal);
    document.getElementById("subtotal").textContent = money(subtotal);
    document.getElementById("salesTax").textContent = money(tax);
    grand.textContent = money(grandTotal);

}//end of javascript function calculateTickets


// 5D
function analyzeStats()
{
"use strict";
    const boxes = document.getElementById("gameForm").getElementsByTagName("input");
    const cells = document.getElementById("lineScore").getElementsByTagName("td");
    let runs = [];
    let problems = [];
    let total = 0;

    for (let i = 0; i < boxes.length; i++) {
        const text = boxes[i].value.trim();
        const value = Number(text);
        clearError(boxes[i]);

        if (text === '') {
            markError(boxes[i]);
            problems.push("Enter the runs for Game " + (i + 1) + ".");
        }
        else if (isNaN(value) || value < 0 || !Number.isInteger(value)) {
            markError(boxes[i]);
            problems.push("Game " + (i + 1) + " runs must be a whole number 0 or higher.");
        }
        else {
            runs.push(value);
            total = total + value;
        }
    }

    if (problems.length > 0) {
        showMessage("statsMessage", problems.join(" "), true);
        return;
    }
    clearMessage("statsMessage");

    const average = total / runs.length;
    let classification;

    if (average >= 7) {
        classification = "Outstanding Offensive Performance";
    }
    else if (average >= 4) {
        classification = "Average Offensive Performance";
    }
    else {
<<<<<<< HEAD
        classification = "Offensive Improvement Needed";
=======
        classification = "Offensive Improvement Required";
>>>>>>> 48bbc7fa6d17d0f33afc5efafba50a75e55570e9
    }

    // line score: one cell per game, last cell is the total
    for (let i = 0; i < runs.length; i++) {
        cells[i].textContent = runs[i];
    }
    cells[cells.length - 1].textContent = total;

    document.getElementById("totalRuns").textContent = total;
    document.getElementById("averageRuns").textContent = average.toFixed(2);
    document.getElementById("teamClass").textContent = classification;

    colorPartD();

}//end of javascript function analyzeStats

// reuses the 5A menu: the chosen color fills 5D and its partner color is the text
function colorPartD()
{
"use strict";
    const color = document.getElementById("colorChoice").value;
    const partD = document.getElementById("partD");

    if (color === '') {
        partD.style.backgroundColor = '';
        partD.style.color = '';
        partD.className = "task";
        return;
    }

    partD.style.backgroundColor = color;
    partD.style.color = colorPairs[color];
    partD.className = "task themed";

}//end of javascript function colorPartD
