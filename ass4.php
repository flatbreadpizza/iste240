<?php
// page counter, the count is kept in a text file next to this page
$countFile = 'ass4count.txt';
$count = 0;
if (file_exists($countFile)) {
    $count = (int) file_get_contents($countFile);
}
$count++;
file_put_contents($countFile, $count, LOCK_EX);

date_default_timezone_set('America/New_York');
?>
<!DOCTYPE html>
<!-- Ricky Bills -->
<!-- ISTE240 Exercise 04 - JavaScript Part 1 -->
<html lang="en">
    <head>
        <meta charset="utf-8">
        <meta http-equiv="X-UA-Compatible" content="IE=edge">
        <title>Ricky Bills - ISTE240 Exercise 04</title>
        <meta name="description" content="ISTE240 Exercise 04, six small JavaScript functions.">
        <meta name="viewport" content="width=device-width, initial-scale=1">

        <!-- Google Font -->
        <link rel="preconnect" href="https://fonts.googleapis.com">
        <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
        <link rel="stylesheet" href="https://fonts.googleapis.com/css2?family=Righteous&family=Nunito+Sans:wght@400;600;700&display=swap">

        <link rel="stylesheet" href="styles/index.css">
        <link rel="stylesheet" href="styles/EX04.css">
        <script src="scripts/EX04.js"></script>
    </head>
    <body onload="clearWelcomeStudent();">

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
            <a href="ass4.php" class="active">Exercise 4</a>
            <a href="dhtml.html">DHTML</a>
            <a href="https://www.rit.edu/">RIT</a>
            <a href="https://www.rit.edu/graduateschool/">RIT Graduate School</a>
            <a href="https://www.rit.edu/recreationwellness/intramurals">RIT Intramurals</a>
            <a href="javascript:void(0);" class="icon" onclick="myFunction()">
                <svg><path d="M3 5h18v3H3zm0 5.5h18v3H3zM3 16h18v3H3z"/></svg>
            </a>
        </nav>

        <main id="ex04-page">
            <h1 class="page-title">ISTE240 Exercise 04 - JavaScript Part 1</h1>

            <!-- ========================================================= -->
            <!-- FUNCTION 4A -->
            <!-- ========================================================= -->
            <section class="task" id="task4a">
                <h2>4A - Light Bulb Toggle</h2>
                <div class="task-body">
                    <img id="bulb" src="images/lightbulb_off.png" alt="Light bulb turned off" width="178" height="250">
                    <p id="message">Click the button to turn on the light.</p>
                    <div class="task-actions">
                        <button type="button" class="btn btn-primary" onclick="toggleBulb()">Turn Light On / Off</button>
                    </div>
                </div>
            </section> <!-- end of FUNCTION 4A -->

            <!-- ========================================================= -->
            <!-- FUNCTION 4B -->
            <!-- ========================================================= -->
            <section class="task" id="task4b">
                <h2>4B - Campus Welcome Generator</h2>
                <div class="task-body">
                    <div class="field">
                        <label for="fname">First Name: <span class="star">*</span></label>
                        <input type="text" id="fname" maxlength="40">
                    </div>
                    <div class="field">
                        <label for="major">Major:</label>
                        <input type="text" id="major" maxlength="60">
                    </div>
                    <div class="task-actions">
                        <button type="button" class="btn btn-primary" onclick="welcomeStudent()">Generate Welcome Message</button>
                        <button type="button" class="btn btn-secondary" onclick="clearWelcomeStudent()">Clear</button>
                    </div>
                    <p id="welcomeOutput" class="output"></p>
                </div>
            </section> <!-- end of FUNCTION 4B -->

            <!-- ========================================================= -->
            <!-- FUNCTION 4C -->
            <!-- ========================================================= -->
            <section class="task" id="task4c">
                <h2>4C - Study Hours Advisor</h2>
                <div class="task-body">
                    <div class="field">
                        <label for="studyHours">Study Hours Per Week:</label>
                        <input type="number" id="studyHours" min="0" step="1">
                    </div>
                    <div class="task-actions">
                        <button type="button" class="btn btn-primary" onclick="studyAdvisor()">Check Study Advice</button>
                    </div>
                    <p id="studyOutput" class="output"></p>
                </div>
            </section> <!-- end of FUNCTION 4C -->

            <!-- ========================================================= -->
            <!-- FUNCTION 4D -->
            <!-- ========================================================= -->
            <section class="task" id="task4d">
                <h2>4D - Theme Color Selector</h2>
                <div class="task-body">
                    <div class="field">
                        <label for="themeColor">Theme Color:</label>
                        <select id="themeColor">
                            <option value="clear" selected>CLEAR</option>
                            <option value="maroon">Maroon</option>
                            <option value="navy">Navy</option>
                            <option value="darkgreen">Dark Green</option>
                            <option value="indigo">Indigo</option>
                            <option value="teal">Teal</option>
                            <option value="saddlebrown">Brown</option>
                        </select>
                    </div>
                    <div class="task-actions">
                        <button type="button" class="btn btn-primary" onclick="themeSelector()">Apply Theme Color</button>
                    </div>
                    <p id="themeOutput" class="output">Selected Theme Color: CLEAR</p>
                </div>
            </section> <!-- end of FUNCTION 4D -->

            <!-- ========================================================= -->
            <!-- FUNCTION 4E -->
            <!-- ========================================================= -->
            <section class="task" id="task4e">
                <h2>4E - GPA Recognition Tool</h2>
                <div class="task-body">
                    <div class="field">
                        <label for="gpa">GPA:</label>
                        <input type="text" id="gpa" maxlength="4" inputmode="decimal">
                    </div>
                    <div class="task-actions">
                        <button type="button" class="btn btn-primary" onclick="gpaRecognition()">Check Academic Status</button>
                        <button type="button" class="btn btn-secondary" onclick="clearGPARecognition()">Clear</button>
                    </div>
                    <p id="gpaOutput" class="output"></p>
                </div>
            </section> <!-- end of FUNCTION 4E -->

            <!-- ========================================================= -->
            <!-- FUNCTION 4F -->
            <!-- ========================================================= -->
            <section class="task" id="task4f">
                <h2>4F - Tuition Estimator</h2>
                <div class="task-body">
                    <div class="field">
                        <label for="credits">Credits:</label>
                        <input type="number" id="credits" min="0" step="1">
                    </div>
                    <div class="field">
                        <label for="cost">Cost Per Credit:</label>
                        <input type="number" id="cost" min="0" step="0.01">
                    </div>
                    <div class="task-actions">
                        <button type="button" class="btn btn-primary" onclick="tuitionEstimator()">Calculate Tuition</button>
                        <button type="button" class="btn btn-secondary" onclick="clearTuitionCosts()">Clear</button>
                    </div>
                    <p id="tuitionOutput" class="output"></p>
                </div>
            </section> <!-- end of FUNCTION 4F -->
        </main>

        <!-- the date stamp and page counter are the only parts done in PHP -->
        <footer class="page-footer">
            <p>Ricky Bills; <a href="mailto:rdb9783@rit.edu">rdb9783@rit.edu</a></p>
            <p class="updated">Last updated:
                <time datetime="<?php echo date('Y-m-d', getlastmod()); ?>"><?php echo date('l, F j, Y', getlastmod()); ?></time>
            </p>
            <p class="counter">Page views: <?php echo $count; ?></p>
            <div class="validators">
                <a href="https://validator.w3.org/nu/?doc=https%3A%2F%2Fpeople.rit.edu%2F~rdb9783%2Fiste240%2Fass4.php" target="_blank" rel="noopener" title="Validate this page's HTML">
                    <img src="https://www.w3.org/html/logo/downloads/HTML5_Badge_32.png" alt="W3C HTML5 validator" width="32" height="32">
                    <span>HTML</span>
                </a>
                <a href="https://jigsaw.w3.org/css-validator/validator?uri=https%3A%2F%2Fpeople.rit.edu%2F~rdb9783%2Fiste240%2Fass4.php" target="_blank" rel="noopener" title="Validate this page's CSS">
                    <img src="https://jigsaw.w3.org/css-validator/images/vcss-blue" alt="W3C CSS validator" width="88" height="31">
                </a>
            </div>
        </footer>

    </body>
</html>
