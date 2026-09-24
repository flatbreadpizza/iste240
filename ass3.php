<?php
/*
 * Exercise 3: Rochester, NY visitor survey.
 * PHP here only builds the footer's "last updated" stamp; the form itself
 * posts to ass3mail.php, which emails the results.
 */
date_default_timezone_set('America/New_York');

// newest edit across the page and its own stylesheet/script;
// files that are missing are skipped so filemtime() never throws a warning
$lastUpdated = filemtime(__FILE__);
foreach (array('/styles/ass3.css', '/scripts/ass3.js') as $asset) {
    if (is_file(__DIR__ . $asset)) {
        $lastUpdated = max($lastUpdated, filemtime(__DIR__ . $asset));
    }
}
?>
<!DOCTYPE html>
<html lang="en">
    <head>
        <meta charset="utf-8">
        <meta http-equiv="X-UA-Compatible" content="IE=edge">
        <title>Ricky Bills > Rochester Visitor Survey</title>
        <meta name="description" content="A short survey about your visit to Rochester, NY, the Flower City.">
        <meta name="viewport" content="width=device-width, initial-scale=1">

        <!-- Google Fonts: same pairing as the rest of the site -->
        <link rel="preconnect" href="https://fonts.googleapis.com">
        <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
        <link rel="stylesheet" href="https://fonts.googleapis.com/css2?family=Righteous&family=Nunito+Sans:wght@400;600;700&display=swap">

        <!-- shared site styles first, then this page's styles -->
        <link rel="stylesheet" href="styles/index.css">
        <link rel="stylesheet" href="styles/ass3.css">
    </head>
    <body>

        <!-- floating home button, same as the other pages -->
        <a href="index.html" class="home-btn" aria-label="Home" title="Home">
            <svg viewBox="0 0 24 24" aria-hidden="true"><path d="M12 3 2 12h3v8h5v-6h4v6h5v-8h3z"/></svg>
        </a>

        <!-- mobile-friendly menu: logo on the left, hamburger toggles the links on small screens -->
        <nav class="topnav" id="myTopnav">
            <a href="index.html" class="logo" title="Ricky Bills > ISTE 240">
                <img src="images/roc-logo.png" alt="Rochester, NY Flower City logo" width="125" height="125">
            </a>
            <a href="index.html">Exercise 1</a>
            <a href="ass2.html">Exercise 2</a>
            <a href="ass3.php" class="active" aria-current="page">Exercise 3</a>
            <a href="https://www.rit.edu" target="_blank" rel="noopener">RIT</a>
            <a href="https://www.rit.edu/study/graduate" target="_blank" rel="noopener">RIT Graduate Degrees</a>
            <a href="javascript:void(0);" class="icon" onclick="myFunction()" aria-label="Toggle menu">
                <svg viewBox="0 0 24 24" aria-hidden="true"><path d="M3 5h18v3H3zm0 5.5h18v3H3zM3 16h18v3H3z"/></svg>
            </a>
        </nav>

        <main id="survey-page">
            <section class="survey">
                <h1 class="survey-title">Tell us about your visit to Rochester, NY</h1>
                <p class="survey-lede">Thanks for stopping by the Flower City! This quick survey takes about a
                    minute and helps me learn what visitors love most about my hometown.</p>

                <!-- survey form: posts to ass3mail.php, which emails the answers.
                     validateForm() in scripts/ass3.js runs first and blocks bad input.
                     novalidate turns off the browser's own bubbles so the JS messages are the only ones shown. -->
                <form id="survey-form" class="survey-form" action="ass3mail.php" method="post" onsubmit="return validateForm();" novalidate>

                    <p class="form-note"><span class="star" aria-hidden="true">*</span> marks a field you must fill in.</p>

                    <!-- text input: visitor's name -->
                    <div class="field">
                        <label for="visitorName">Your name <span class="star" aria-hidden="true">*</span></label>
                        <input type="text" id="visitorName" name="visitorName" maxlength="60" autocomplete="name" placeholder="e.g. Susan B. Anthony" aria-describedby="visitorNameError">
                        <span class="error-msg" id="visitorNameError" aria-live="polite"></span>
                    </div>

                    <!-- number input: group size, limited to 1-10 -->
                    <div class="field">
                        <label for="groupSize">How many people were in your group? <span class="star" aria-hidden="true">*</span></label>
                        <input type="number" id="groupSize" name="groupSize" min="1" max="10" step="1" value="1" inputmode="numeric" aria-describedby="groupSizeHint groupSizeError">
                        <span class="hint" id="groupSizeHint">Groups of 1 to 10 people.</span>
                        <span class="error-msg" id="groupSizeError" aria-live="polite"></span>
                    </div>

                    <!-- date input: must be a day in the past (checked in JS) -->
                    <div class="field">
                        <label for="visitDate">When did you visit? <span class="star" aria-hidden="true">*</span></label>
                        <input type="date" id="visitDate" name="visitDate" aria-describedby="visitDateHint visitDateError">
                        <span class="hint" id="visitDateHint">Pick a day before today; this survey is for trips you have already taken.</span>
                        <span class="error-msg" id="visitDateError" aria-live="polite"></span>
                    </div>

                    <!-- radio group: hometown activities, one shared name so only ONE can be picked.
                         each label wraps its button, so the button and the words are both clickable -->
                    <fieldset class="choice-group" id="activityGroup" aria-describedby="activityError">
                        <legend>What was your favorite activity? <span class="star" aria-hidden="true">*</span></legend>
                        <label class="choice" for="actJazz">
                            <input type="radio" id="actJazz" name="activity" value="Seeing shows at the Rochester International Jazz Festival">
                            <span>Seeing shows at the Rochester International Jazz Festival</span>
                        </label>
                        <label class="choice" for="actLilac">
                            <input type="radio" id="actLilac" name="activity" value="Strolling the Lilac Festival in Highland Park">
                            <span>Strolling the Lilac Festival in Highland Park</span>
                        </label>
                        <label class="choice" for="actSeabreeze">
                            <input type="radio" id="actSeabreeze" name="activity" value="Riding the coasters at Seabreeze Amusement Park">
                            <span>Riding the coasters at Seabreeze Amusement Park</span>
                        </label>
                        <label class="choice" for="actRedWings">
                            <input type="radio" id="actRedWings" name="activity" value="Catching a Red Wings game at Innovative Field">
                            <span>Catching a Red Wings game at Innovative Field</span>
                        </label>
                        <label class="choice" for="actPlate">
                            <input type="radio" id="actPlate" name="activity" value="Eating a Garbage Plate at Nick Tahou's">
                            <span>Eating a Garbage Plate at Nick Tahou's</span>
                        </label>
                        <label class="choice" for="actRiverway">
                            <input type="radio" id="actRiverway" name="activity" value="Biking the Genesee Riverway Trail">
                            <span>Biking the Genesee Riverway Trail</span>
                        </label>
                        <span class="error-msg" id="activityError" aria-live="polite"></span>
                    </fieldset>

                    <!-- checkbox group: hometown locations, any number can be checked.
                         name ends in [] so PHP receives every checked box as an array -->
                    <fieldset class="choice-group" id="locationGroup">
                        <legend>Which Rochester spots did you check out?</legend>
                        <label class="choice" for="locHighFalls">
                            <input type="checkbox" id="locHighFalls" name="locations[]" value="High Falls">
                            <span>High Falls</span>
                        </label>
                        <label class="choice" for="locStrong">
                            <input type="checkbox" id="locStrong" name="locations[]" value="The Strong National Museum of Play">
                            <span>The Strong National Museum of Play</span>
                        </label>
                        <label class="choice" for="locEastman">
                            <input type="checkbox" id="locEastman" name="locations[]" value="George Eastman Museum">
                            <span>George Eastman Museum</span>
                        </label>
                        <label class="choice" for="locMarket">
                            <input type="checkbox" id="locMarket" name="locations[]" value="Rochester Public Market">
                            <span>Rochester Public Market</span>
                        </label>
                        <label class="choice" for="locOntario">
                            <input type="checkbox" id="locOntario" name="locations[]" value="Ontario Beach Park">
                            <span>Ontario Beach Park</span>
                        </label>
                        <label class="choice" for="locMAG">
                            <input type="checkbox" id="locMAG" name="locations[]" value="Memorial Art Gallery">
                            <span>Memorial Art Gallery</span>
                        </label>
                    </fieldset>

                    <!-- slider: rate the town 0-10; the <output> shows the live value -->
                    <div class="field rating-field">
                        <label for="rating">How would you rate Rochester? (0 to 10)</label>
                        <div class="rating-row">
                            <span class="rating-end" aria-hidden="true">0</span>
                            <input type="range" id="rating" name="rating" min="0" max="10" step="1" value="5" list="ratingMarks">
                            <span class="rating-end" aria-hidden="true">10</span>
                            <output id="ratingValue" for="rating">5</output>
                        </div>
                        <!-- tick marks under the slider -->
                        <datalist id="ratingMarks">
                            <option value="0" label="0"></option>
                            <option value="1" label="1"></option>
                            <option value="2" label="2"></option>
                            <option value="3" label="3"></option>
                            <option value="4" label="4"></option>
                            <option value="5" label="5"></option>
                            <option value="6" label="6"></option>
                            <option value="7" label="7"></option>
                            <option value="8" label="8"></option>
                            <option value="9" label="9"></option>
                            <option value="10" label="10"></option>
                        </datalist>
                    </div>

                    <!-- repeat-visitor checkbox: set apart in its own callout so it is easy to spot -->
                    <div class="repeat-visit">
                        <label class="repeat-label" for="repeatVisitor">
                            <input type="checkbox" id="repeatVisitor" name="repeatVisitor" value="Yes">
                            <span>I have visited Rochester on multiple occasions</span>
                        </label>
                    </div>

                    <!-- submit sends everything to ass3mail.php; reset clears the form -->
                    <div class="form-actions">
                        <input type="submit" class="btn btn-primary" value="Send Survey">
                        <input type="reset" class="btn btn-secondary" value="Clear Form">
                    </div>

                </form>
            </section>
        </main>

        <!-- footer: contact, dynamic last-updated stamp, and validator badges -->
        <footer class="page-footer">
            <p>Ricky Bills; <a href="mailto:rdb9783@rit.edu">rdb9783@rit.edu</a></p>
            <p class="updated">Last updated:
                <time datetime="<?php echo date('c', $lastUpdated); ?>"><?php echo date('l, F j, Y \a\t g:i:s A T', $lastUpdated); ?></time>
            </p>
            <div class="validators">
                <a href="https://validator.w3.org/nu/?doc=https%3A%2F%2Fpeople.rit.edu%2F~rdb9783%2Fiste240%2Fass3.php" target="_blank" rel="noopener" title="Validate this page's HTML">
                    <img src="https://www.w3.org/html/logo/downloads/HTML5_Badge_32.png" alt="W3C HTML5 validator" width="32" height="32">
                    <span>HTML</span>
                </a>
                <a href="https://jigsaw.w3.org/css-validator/validator?uri=https%3A%2F%2Fpeople.rit.edu%2F~rdb9783%2Fiste240%2Fass3.php" target="_blank" rel="noopener" title="Validate this page's CSS">
                    <img src="https://jigsaw.w3.org/css-validator/images/vcss-blue" alt="W3C CSS validator" width="88" height="31">
                </a>
            </div>
        </footer>

        <script src="scripts/ass3.js"></script>
    </body>
</html>
