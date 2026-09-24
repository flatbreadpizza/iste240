<?php
/*
 * Exercise 3: Rochester, NY visitor survey.
 * PHP here only builds the footer's "last updated" stamp; the form itself
 * posts to ass3mail.php, which emails the results.
 */
date_default_timezone_set('America/New_York');

// newest edit across the page and its own stylesheet/script
$lastUpdated = max(
    filemtime(__FILE__),
    filemtime(__DIR__ . '/styles/ass3.css'),
    filemtime(__DIR__ . '/scripts/ass3.js')
);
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

                <!-- survey form goes here -->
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
