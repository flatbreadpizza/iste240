<?php
// Ricky Bills - ISTE240 Exercise 05
require_once __DIR__ . '/includes/ex05_footer.php';
?>
<!DOCTYPE html>
<!-- Ricky Bills -->
<html lang="en">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>Ricky Bills - ISTE240 Exercise 05</title>
    <link href="https://fonts.googleapis.com/css?family=Assistant|Graduate" rel="stylesheet">
    <link rel="stylesheet" href="styles/EX05.css">
    <script src="scripts/EX05.js"></script>
</head>
<body>

    <div class="topnav" id="myTopnav">
        <a href="index.html">Exercise 1</a>
        <a href="ass2.html">Exercise 2</a>
        <a href="ass3.html">Exercise 3</a>
        <a href="ass4.html">Exercise 4</a>
        <a href="dhtml.html">DHTML</a>
        <a href="https://www.rit.edu/">RIT</a>
        <a href="javascript:void(0);" class="icon" onclick="myFunction();">&#9776;</a>
    </div>

    <div class="header">
        <img src="images/baseball-pitcher.gif" alt="Animated pitcher throwing a pitch" width="160" height="120">
        <h1>ISTE240 Exercise 05 - JavaScript Part 2</h1>
        <p>
            Name: Ricky Bills<br>
            Course: ISTE 240 - Web and Mobile I<br>
            Semester: Fall 2026 (Term 2261)<br>
            Assignment: Exercise 5<br>
            Due Date: Thursday, October 29, 2026 at 11:59 PM
        </p>
    </div>

    <!-- 5A -->
    <div class="task" id="partA">
        <h2>5A - Move Over / Change Color / Reset</h2>
        <div class="stage">
            <p id="movingText">This line of text will move 10 pixels to the right when the button is clicked</p>
        </div>
        <p id="moveCount">Moves: 0 of 10</p>
        <p>
            <button onclick="moveText();">Change POSITION of text</button>
            <button onclick="resetText();">Reset</button>
        </p>
        <p>
            <label for="colorChoice">Text Color:</label>
            <select id="colorChoice" onchange="colorPartD();">
                <option value="">-- Pick a color --</option>
                <option value="Plum">Plum</option>
                <option value="Navy">Navy</option>
                <option value="Tomato">Tomato</option>
                <option value="OrangeRed">OrangeRed</option>
                <option value="MediumPurple">MediumPurple</option>
                <option value="HotPink">HotPink</option>
                <option value="Turquoise">Turquoise</option>
                <option value="LightGreen">LightGreen</option>
                <option value="LightSkyBlue">LightSkyBlue</option>
                <option value="Yellow">Yellow</option>
                <option value="Bisque">Bisque</option>
                <option value="Lime">Lime</option>
                <option value="LightBlue">LightBlue</option>
                <option value="LemonChiffon">LemonChiffon</option>
                <option value="MediumAquaMarine">MediumAquaMarine</option>
                <option value="Maroon">Maroon</option>
            </select>
            <button onclick="changeTextColor();">Change Text Color</button>
        </p>
        <p id="colorMessage"></p>
    </div>

    <!-- 5B -->
    <div class="task" id="partB">
        <h2>5B - Favorite Baseball Team Roster Manager</h2>
        <p>
            <label for="playerName">Player Name:</label>
            <input type="text" id="playerName">
        </p>
        <p>
            <label for="jerseyNumber">Jersey Number:</label>
            <input type="text" id="jerseyNumber">
        </p>
        <p>
            <label for="playerPosition">Position:</label>
            <input type="text" id="playerPosition">
        </p>
        <p>
            <button onclick="addPlayer();">Add Player</button>
            <button onclick="clearRoster();">Clear Entire Roster</button>
        </p>
        <p id="rosterMessage"></p>
        <p>Current Number of Players: <span id="playerCount">0</span></p>
        <table>
            <caption>Complete Team Roster</caption>
            <thead>
                <tr><th>#</th><th>Player</th><th>Jersey</th><th>Position</th></tr>
            </thead>
            <tbody id="rosterBody">
                <tr><td colspan="4">No players added yet.</td></tr>
            </tbody>
        </table>
    </div>

    <!-- 5C -->
    <div class="task" id="partC">
        <h2>5C - Baseball Stadium Ticket Calculator</h2>
        <table>
            <caption>Fixed Ticket Prices</caption>
            <thead>
                <tr><th>Ticket Type</th><th>Cost</th></tr>
            </thead>
            <tbody>
                <tr><td>Adult</td><td>$18</td></tr>
                <tr><td>Child</td><td>$10</td></tr>
                <tr><td>Senior</td><td>$12</td></tr>
            </tbody>
        </table>
        <div id="ticketForm">
            <p>
                <label for="adultTickets">Adult Tickets:</label>
                <input type="text" id="adultTickets">
            </p>
            <p>
                <label for="childTickets">Child Tickets:</label>
                <input type="text" id="childTickets">
            </p>
            <p>
                <label for="seniorTickets">Senior Tickets:</label>
                <input type="text" id="seniorTickets">
            </p>
        </div>
        <button onclick="calculateTickets();">Calculate Ticket Cost</button>
        <p id="ticketMessage"></p>
        <p>Adult Total: <span id="adultTotal">$0.00</span></p>
        <p>Child Total: <span id="childTotal">$0.00</span></p>
        <p>Senior Total: <span id="seniorTotal">$0.00</span></p>
        <p>Subtotal: <span id="subtotal">$0.00</span></p>
        <p>Sales Tax (8%): <span id="salesTax">$0.00</span></p>
        <p>Grand Total: <span id="grandTotal" class="grand-total">$0.00</span></p>
    </div>

    <!-- 5D -->
    <div class="task" id="partD">
        <h2>5D - Baseball Math</h2>
        <div id="gameForm">
            <p>
                <label for="game1">Game 1 Runs Scored:</label>
                <input type="text" id="game1">
            </p>
            <p>
                <label for="game2">Game 2 Runs Scored:</label>
                <input type="text" id="game2">
            </p>
            <p>
                <label for="game3">Game 3 Runs Scored:</label>
                <input type="text" id="game3">
            </p>
            <p>
                <label for="game4">Game 4 Runs Scored:</label>
                <input type="text" id="game4">
            </p>
            <p>
                <label for="game5">Game 5 Runs Scored:</label>
                <input type="text" id="game5">
            </p>
        </div>
        <button onclick="analyzeStats();">Analyze Statistics</button>
        <p id="statsMessage"></p>
        <div class="dashboard">
            <h3>Baseball Statistics Dashboard</h3>
            <table>
                <thead>
                    <tr><th>Game</th><th>1</th><th>2</th><th>3</th><th>4</th><th>5</th><th>R</th></tr>
                </thead>
                <tbody>
                    <tr id="lineScore"><th>Runs</th><td>-</td><td>-</td><td>-</td><td>-</td><td>-</td><td>0</td></tr>
                </tbody>
            </table>
            <p>Total Runs: <span id="totalRuns">0</span></p>
            <p>Average Runs: <span id="averageRuns">0.00</span></p>
            <p>Team Classification: <span id="teamClass">Not Calculated Yet</span></p>
        </div>
    </div>

    <!-- credits -->
    <div class="task">
        <h2>Sources</h2>
        <ul>
            <li>Animated pitcher GIF: "<a href="https://commons.wikimedia.org/wiki/File:Pitcher_High_school_baseball_in_Japan_2007.gif">Pitcher High school baseball in Japan 2007</a>" by DX Broadrec, Wikimedia Commons, licensed <a href="https://creativecommons.org/licenses/by-sa/3.0/">CC BY-SA 3.0</a>.</li>
            <li>Fonts: <a href="https://fonts.google.com/specimen/Assistant">Assistant</a> and <a href="https://fonts.google.com/specimen/Graduate">Graduate</a> from Google Fonts.</li>
            <li>Color names: <a href="https://developer.mozilla.org/en-US/docs/Web/CSS/named-color">MDN CSS named colors</a>.</li>
            <li>JavaScript: <a href="https://www.w3schools.com/jsref/met_document_getelementbyid.asp">W3Schools getElementById()</a>, <a href="https://developer.mozilla.org/en-US/docs/Web/API/Document/getElementsByTagName">MDN getElementsByTagName()</a>, <a href="https://developer.mozilla.org/en-US/docs/Web/API/Node/textContent">MDN textContent</a>.</li>
            <li>PHP: <a href="https://www.w3schools.com/php/php_mysql_connect.asp">W3Schools PHP MySQL Connect</a>, <a href="https://www.php.net/manual/en/function.filemtime.php">PHP filemtime()</a>.</li>
        </ul>
    </div>

<?php
// footer is written by PHP with the two objects
$modified = new LastModified(__FILE__);
$counter = new HitCounter('ass5.php');
$counter->countVisit();

echo "    <footer>\n";
echo "        <p>Ricky Bills; <a href='mailto:rdb9783@rit.edu'>rdb9783@rit.edu</a></p>\n";
echo "        <p><img src='images/updated_small.gif' alt='Updated' width='54' height='15'> Last modified: " . $modified->getStamp() . "</p>\n";
echo "        <p>" . $counter->getText() . "</p>\n";
echo "        <p>\n";
echo "            <a href='https://validator.w3.org/check?uri=https%3A%2F%2Fpeople.rit.edu%2F~rdb9783%2Fiste240%2Fass5.php'>\n";
echo "                <img id='htmlvalid' src='images/html5-icon_small_blue.png' alt='HTML Validator' width='40' height='40'\n";
echo "                    onmouseover=\"change('htmlvalid', 'images/html5-icon_small_orange.png');\"\n";
echo "                    onmouseout=\"change('htmlvalid', 'images/html5-icon_small_blue.png');\">\n";
echo "            </a>\n";
echo "            <a href='https://jigsaw.w3.org/css-validator/validator?uri=https%3A%2F%2Fpeople.rit.edu%2F~rdb9783%2Fiste240%2Fass5.php'>\n";
echo "                <img id='cssvalid' src='images/css-validator-icon_transparent_black_and_white.png' alt='CSS Validator' width='40' height='40'\n";
echo "                    onmouseover=\"change('cssvalid', 'images/css-validator-icon_transparent_black_and_white_over.png');\"\n";
echo "                    onmouseout=\"change('cssvalid', 'images/css-validator-icon_transparent_black_and_white.png');\">\n";
echo "            </a>\n";
echo "        </p>\n";
echo "    </footer>\n";
?>

</body>
</html>
