<?php
// Ricky Bills - ISTE240 Exercise 05
// footer objects: LastModified and HitCounter (MariaDB)
require_once __DIR__ . '/includes/ex05_footer.php';
?>
<!DOCTYPE html>
<!-- Ricky Bills -->
<!-- ISTE240 Exercise 05 - JavaScript Part 2 -->
<html lang="en">
    <head>
        <meta charset="utf-8">
        <meta http-equiv="X-UA-Compatible" content="IE=edge">
        <title>Ricky Bills - ISTE240 Exercise 05</title>
        <meta name="description" content="Exercise 5: baseball JavaScript tools and a PHP hit counter.">
        <meta name="viewport" content="width=device-width, initial-scale=1">

        <!-- Google Fonts -->
        <link rel="preconnect" href="https://fonts.googleapis.com">
        <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
        <link rel="stylesheet" href="https://fonts.googleapis.com/css2?family=Righteous&family=Nunito+Sans:wght@400;600;700&family=Graduate&display=swap">

        <link rel="stylesheet" href="styles/index.css">
        <link rel="stylesheet" href="styles/EX05.css">
        <script src="scripts/EX05.js"></script>
    </head>
    <body>

        <a href="index.html" class="home-btn" title="Home">
            <svg><path d="M12 3 2 12h3v8h5v-6h4v6h5v-8h3z"/></svg>
        </a>

        <!-- mobile menu -->
        <nav class="topnav" id="myTopnav">
            <a href="index.html" class="logo" title="Ricky Bills > ISTE 240">
                <img src="images/rochester-flag.svg" alt="Flag of Rochester, NY" width="125" height="75">
            </a>
            <a href="index.html">Exercise 1</a>
            <a href="ass2.html">Exercise 2</a>
            <a href="ass3.html">Exercise 3</a>
            <a href="ass4.html">Exercise 4</a>
            <a href="dhtml.html">DHTML</a>
            <a href="ass5.php" class="active">Exercise 5</a>
            <a href="https://www.rit.edu/">RIT</a>
            <a href="javascript:void(0);" class="icon" onclick="myFunction();">
                <svg><path d="M3 5h18v3H3zm0 5.5h18v3H3zM3 16h18v3H3z"/></svg>
            </a>
        </nav>

        <!-- student info with the animated baseball in the top right -->
        <header class="ex-header">
            <h1 class="page-title">ISTE240 Exercise 05 - JavaScript Part 2</h1>
            <!-- animated gif: DX Broadrec, CC BY-SA 3.0, credited in Sources below -->
            <img class="ex-gif" src="images/baseball-pitcher.gif" alt="Animated high school pitcher throwing a pitch" width="320" height="240">
            <ul class="student-info">
                <li><span>Name:</span> Ricky Bills</li>
                <li><span>Course:</span> ISTE 240 - Web and Mobile I</li>
                <li><span>Semester:</span> Fall 2026 (Term 2261)</li>
                <li><span>Assignment:</span> Exercise 5</li>
                <li><span>Due Date:</span> <time datetime="2026-10-29T23:59">Thursday, October 29, 2026 at 11:59 PM</time></li>
            </ul>
        </header>

        <main id="ex05-page">

            <!-- 5A -->
            <section class="task" id="partA">
                <h2>5A - Move Over / Change Color / Reset</h2>
                <div class="task-body">
                    <!-- the text moves inside this box so it can't push the page sideways -->
                    <div class="stage">
                        <p id="movingText">This line of text will move 10 pixels to the right when the button is clicked</p>
                    </div>
                    <p id="moveCount">Moves: 0 of 10</p>

                    <div class="task-actions">
                        <button type="button" class="btn btn-primary" onclick="moveText();">Change POSITION of text</button>
                        <button type="button" class="btn btn-secondary" onclick="resetText();">Reset</button>
                    </div>

                    <!-- this one menu drives both 5A and 5D -->
                    <div class="field">
                        <label for="colorChoice">Text Color (also themes 5D):</label>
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
                    </div>
                    <div class="task-actions">
                        <button type="button" class="btn btn-primary" onclick="changeTextColor();">Change Text Color</button>
                    </div>
                    <p id="colorMessage" class="message"></p>
                </div>
            </section>

            <!-- 5B -->
            <section class="task" id="partB">
                <h2>5B - Favorite Baseball Team Roster Manager</h2>
                <div class="task-body">
                    <div class="field">
                        <label for="playerName">Player Name:</label>
                        <input type="text" id="playerName" maxlength="40">
                    </div>
                    <div class="field">
                        <label for="jerseyNumber">Jersey Number:</label>
                        <input type="text" id="jerseyNumber" inputmode="numeric">
                    </div>
                    <div class="field">
                        <label for="playerPosition">Position:</label>
                        <input type="text" id="playerPosition" maxlength="20" placeholder="e.g. Pitcher, SS, Center Field">
                    </div>

                    <div class="task-actions">
                        <button type="button" class="btn btn-primary" onclick="addPlayer();">Add Player</button>
                        <button type="button" class="btn btn-secondary" onclick="clearRoster();">Clear Entire Roster</button>
                    </div>
                    <p id="rosterMessage" class="message"></p>

                    <p class="count">Current Number of Players: <span id="playerCount">0</span></p>
                    <table class="roster">
                        <caption>Complete Team Roster</caption>
                        <thead>
                            <tr><th>#</th><th>Player</th><th>Jersey</th><th>Position</th></tr>
                        </thead>
                        <tbody id="rosterBody">
                            <tr><td colspan="4">No players added yet.</td></tr>
                        </tbody>
                    </table>
                </div>
            </section>

            <!-- 5C -->
            <section class="task" id="partC">
                <h2>5C - Baseball Stadium Ticket Calculator</h2>
                <div class="task-body">
                    <table class="prices">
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
                        <div class="field">
                            <label for="adultTickets">Adult Tickets:</label>
                            <input type="text" id="adultTickets" inputmode="numeric" placeholder="0">
                        </div>
                        <div class="field">
                            <label for="childTickets">Child Tickets:</label>
                            <input type="text" id="childTickets" inputmode="numeric" placeholder="0">
                        </div>
                        <div class="field">
                            <label for="seniorTickets">Senior Tickets:</label>
                            <input type="text" id="seniorTickets" inputmode="numeric" placeholder="0">
                        </div>
                    </div>

                    <div class="task-actions">
                        <button type="button" class="btn btn-primary" onclick="calculateTickets();">Calculate Ticket Cost</button>
                    </div>
                    <p id="ticketMessage" class="message"></p>

                    <dl class="results">
                        <dt>Adult Total:</dt><dd id="adultTotal">$0.00</dd>
                        <dt>Child Total:</dt><dd id="childTotal">$0.00</dd>
                        <dt>Senior Total:</dt><dd id="seniorTotal">$0.00</dd>
                        <dt>Subtotal:</dt><dd id="subtotal">$0.00</dd>
                        <dt>Sales Tax (8%):</dt><dd id="salesTax">$0.00</dd>
                        <dt>Grand Total:</dt><dd><span id="grandTotal" class="grand-total">$0.00</span></dd>
                    </dl>
                </div>
            </section>

            <!-- 5D: background and text color come from the 5A menu -->
            <section class="task" id="partD">
                <h2>5D - Baseball Math</h2>
                <div class="task-body">
                    <div id="gameForm">
                        <div class="field">
                            <label for="game1">Game 1 Runs Scored:</label>
                            <input type="text" id="game1" inputmode="numeric">
                        </div>
                        <div class="field">
                            <label for="game2">Game 2 Runs Scored:</label>
                            <input type="text" id="game2" inputmode="numeric">
                        </div>
                        <div class="field">
                            <label for="game3">Game 3 Runs Scored:</label>
                            <input type="text" id="game3" inputmode="numeric">
                        </div>
                        <div class="field">
                            <label for="game4">Game 4 Runs Scored:</label>
                            <input type="text" id="game4" inputmode="numeric">
                        </div>
                        <div class="field">
                            <label for="game5">Game 5 Runs Scored:</label>
                            <input type="text" id="game5" inputmode="numeric">
                        </div>
                    </div>

                    <div class="task-actions">
                        <button type="button" class="btn btn-primary" onclick="analyzeStats();">Analyze Statistics</button>
                    </div>
                    <p id="statsMessage" class="message"></p>

                    <div class="dashboard">
                        <h3>Baseball Statistics Dashboard</h3>
                        <!-- line score, filled in by analyzeStats() -->
                        <table class="scoreboard">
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
            </section>

            <!-- credits for outside assets and references -->
            <section class="task" id="credits">
                <h2>Sources &amp; Credits</h2>
                <div class="task-body">
                    <ul class="credit-list">
                        <li>Animated pitcher GIF: "<a href="https://commons.wikimedia.org/wiki/File:Pitcher_High_school_baseball_in_Japan_2007.gif">Pitcher High school baseball in Japan 2007</a>" by DX Broadrec, Wikimedia Commons, licensed <a href="https://creativecommons.org/licenses/by-sa/3.0/">CC BY-SA 3.0</a>. Used unmodified.</li>
                        <li>Fonts: <a href="https://fonts.google.com/specimen/Righteous">Righteous</a>, <a href="https://fonts.google.com/specimen/Nunito+Sans">Nunito Sans</a> and <a href="https://fonts.google.com/specimen/Graduate">Graduate</a> from Google Fonts, <a href="https://openfontlicense.org/">SIL Open Font License</a>.</li>
                        <li>Color names: <a href="https://developer.mozilla.org/en-US/docs/Web/CSS/named-color">MDN - CSS named colors</a>. Contrast checked against the <a href="https://www.w3.org/WAI/WCAG21/Understanding/contrast-minimum.html">WCAG 4.5:1 minimum</a>.</li>
                        <li>JavaScript references: <a href="https://www.w3schools.com/jsref/met_document_getelementbyid.asp">W3Schools getElementById()</a>, <a href="https://developer.mozilla.org/en-US/docs/Web/API/Document/getElementsByTagName">MDN getElementsByTagName()</a>, <a href="https://developer.mozilla.org/en-US/docs/Web/API/Document/createElement">MDN createElement()</a>, <a href="https://developer.mozilla.org/en-US/docs/Web/API/Node/textContent">MDN textContent</a>.</li>
                        <li>PHP references: <a href="https://www.php.net/manual/en/function.filemtime.php">PHP filemtime()</a>, <a href="https://www.php.net/manual/en/book.mysqli.php">PHP MySQLi</a>, <a href="https://www.w3schools.com/php/php_mysql_connect.asp">W3Schools PHP MySQL Connect</a>.</li>
                    </ul>
                </div>
            </section>

        </main>

<?php
// the whole footer is written by PHP, using the two objects from ex05_footer.php
$modified = new LastModified(__FILE__);
$counter = new HitCounter('ass5.php');
$counter->countVisit();

// validators can't reach web01, so they check the banjo copy
$pageUrl = rawurlencode('https://people.rit.edu/~rdb9783/iste240/ass5.php');

echo "        <footer class=\"page-footer\">\n";
echo "            <p>Ricky Bills; <a href=\"mailto:rdb9783@rit.edu\">rdb9783@rit.edu</a></p>\n";
echo "            <p class=\"updated\">\n";
echo "                <img src=\"images/updated_small.gif\" alt=\"Updated\" width=\"54\" height=\"15\">\n";
echo "                Last modified: <time datetime=\"" . $modified->getIso() . "\">" . htmlspecialchars($modified->getStamp()) . "</time>\n";
echo "            </p>\n";
echo "            <p class=\"hits\">" . htmlspecialchars($counter->getText()) . "</p>\n";
echo "            <div class=\"validators\">\n";
echo "                <a href=\"https://validator.w3.org/nu/?doc=" . $pageUrl . "\" target=\"_blank\" rel=\"noopener\" title=\"Validate this page's HTML\">\n";
echo "                    <img id=\"htmlvalid\" src=\"images/html5-icon_small_blue.png\" alt=\"W3C HTML validator\" width=\"40\" height=\"40\"\n";
echo "                        onmouseover=\"change('htmlvalid','images/html5-icon_small_orange.png')\"\n";
echo "                        onmouseout=\"change('htmlvalid','images/html5-icon_small_blue.png')\">\n";
echo "                </a>\n";
echo "                <a href=\"https://jigsaw.w3.org/css-validator/validator?uri=" . $pageUrl . "\" target=\"_blank\" rel=\"noopener\" title=\"Validate this page's CSS\">\n";
echo "                    <img id=\"cssvalid\" src=\"images/css-validator-icon_transparent_black_and_white.png\" alt=\"W3C CSS validator\" width=\"40\" height=\"40\"\n";
echo "                        onmouseover=\"change('cssvalid','images/css-validator-icon_transparent_black_and_white_over.png')\"\n";
echo "                        onmouseout=\"change('cssvalid','images/css-validator-icon_transparent_black_and_white.png')\">\n";
echo "                </a>\n";
echo "            </div>\n";
echo "        </footer>\n";
?>

    </body>
</html>
