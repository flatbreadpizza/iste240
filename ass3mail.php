<?php
// Exercise 3: emails the survey results
date_default_timezone_set('America/New_York');

$recipients = 'rdb9783@rit.edu, RITISTprofessor@gmail.com';
$sender = 'rdb9783@rit.edu';

// only accept form posts
if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
    header('Location: ass3.php');
    exit;
}

// allowed choices (must match ass3.php)
$activities = array(
    'Seeing shows at the Rochester International Jazz Festival',
    'Strolling the Lilac Festival in Highland Park',
    'Riding the coasters at Seabreeze Amusement Park',
    'Catching a Red Wings game at Innovative Field',
    "Eating a Garbage Plate at Nick Tahou's",
    'Biking the Genesee Riverway Trail'
);
$places = array(
    'High Falls',
    'The Strong National Museum of Play',
    'George Eastman Museum',
    'Rochester Public Market',
    'Ontario Beach Park',
    'Memorial Art Gallery'
);

// read a single text value from the post
function postValue($key)
{
    return (isset($_POST[$key]) && is_string($_POST[$key])) ? trim($_POST[$key]) : '';
}

// escape for html output
function h($text)
{
    return htmlspecialchars($text, ENT_QUOTES, 'UTF-8');
}

// server-side validation
$errors = array();

$name = postValue('visitorName');
if ($name === '' || !preg_match("/^[A-Za-z][A-Za-z .'-]{0,59}$/", $name)) {
    $errors[] = 'Please enter your name using letters only.';
}

$group = filter_var(postValue('groupSize'), FILTER_VALIDATE_INT,
    array('options' => array('min_range' => 1, 'max_range' => 10)));
if ($group === false) {
    $errors[] = 'Group size must be a whole number from 1 to 10.';
}

$dateRaw = postValue('visitDate');
$visit = DateTime::createFromFormat('!Y-m-d', $dateRaw);
if (!$visit || $visit->format('Y-m-d') !== $dateRaw) {
    $errors[] = 'Please enter the date you visited.';
} elseif ($dateRaw >= date('Y-m-d')) {
    $errors[] = 'Your visit date must be in the past.';
}

$activity = postValue('activity');
if (!in_array($activity, $activities, true)) {
    $errors[] = 'Please pick your favorite activity.';
}

$rating = filter_var(postValue('rating'), FILTER_VALIDATE_INT,
    array('options' => array('min_range' => 0, 'max_range' => 10)));
if ($rating === false) {
    $errors[] = 'Rating must be from 0 to 10.';
}

$visited = array();
if (isset($_POST['locations']) && is_array($_POST['locations'])) {
    foreach ($_POST['locations'] as $place) {
        if (is_string($place) && in_array($place, $places, true)) {
            $visited[] = $place;
        }
    }
}

$repeat = (postValue('repeatVisitor') === 'Yes') ? 'Yes' : 'No';

// build and send the email
$sent = false;
if (!$errors) {
    $visitLong = $visit->format('l, F j, Y');
    $placeList = $visited ? implode(', ', $visited) : 'None selected';

    $subject = 'ISTE 240 Exercise 3 - Rochester survey from ' . $name;

    $body = "Rochester, NY Visitor Survey\n"
          . "============================\n\n"
          . "Name:                    $name\n"
          . "Group size:              $group\n"
          . "Visit date:              $visitLong\n"
          . "Favorite activity:       $activity\n"
          . "Locations visited:       $placeList\n"
          . "Rating:                  $rating / 10\n"
          . "Visited multiple times:  $repeat\n\n"
          . 'Submitted ' . date('l, F j, Y \a\t g:i:s A T') . "\n";

    $headers = implode("\r\n", array(
        'From: Rochester Survey <' . $sender . '>',
        'Reply-To: ' . $sender,
        'MIME-Version: 1.0',
        'Content-Type: text/plain; charset=UTF-8'
    ));

    $sent = mail($recipients, $subject, $body, $headers);
}

$lastUpdated = filemtime(__FILE__);
?>
<!DOCTYPE html>
<html lang="en">
    <head>
        <meta charset="utf-8">
        <meta http-equiv="X-UA-Compatible" content="IE=edge">
        <title>Ricky Bills > Survey Sent</title>
        <meta name="description" content="Confirmation for the Rochester, NY visitor survey.">
        <meta name="viewport" content="width=device-width, initial-scale=1">

        <!-- Google Fonts -->
        <link rel="preconnect" href="https://fonts.googleapis.com">
        <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
        <link rel="stylesheet" href="https://fonts.googleapis.com/css2?family=Righteous&family=Nunito+Sans:wght@400;600;700&display=swap">

        <!-- styles -->
        <link rel="stylesheet" href="styles/index.css">
        <link rel="stylesheet" href="styles/ass3.css">
    </head>
    <body>

        <!-- home button -->
        <a href="index.html" class="home-btn" aria-label="Home" title="Home">
            <svg viewBox="0 0 24 24" aria-hidden="true"><path d="M12 3 2 12h3v8h5v-6h4v6h5v-8h3z"/></svg>
        </a>

        <!-- mobile menu -->
        <nav class="topnav" id="myTopnav">
            <a href="index.html" class="logo" title="Ricky Bills > ISTE 240">
                <img src="images/roc-logo.png" alt="Rochester, NY Flower City logo" width="125" height="125">
            </a>
            <a href="index.html">Exercise 1</a>
            <a href="ass2.html">Exercise 2</a>
            <a href="ass3.php" class="active">Exercise 3</a>
            <a href="https://www.rit.edu" target="_blank" rel="noopener">RIT</a>
            <a href="https://www.rit.edu/study/graduate" target="_blank" rel="noopener">RIT Graduate Degrees</a>
            <a href="javascript:void(0);" class="icon" onclick="myFunction()" aria-label="Toggle menu">
                <svg viewBox="0 0 24 24" aria-hidden="true"><path d="M3 5h18v3H3zm0 5.5h18v3H3zM3 16h18v3H3z"/></svg>
            </a>
        </nav>

        <main id="survey-page">
            <section class="survey">
<?php if ($errors): ?>
                <!-- validation problems -->
                <h1 class="survey-title">Almost there...</h1>
                <div class="result-body">
                    <p>A few answers need another look before the survey can be sent:</p>
                    <ul class="result-errors">
<?php foreach ($errors as $error): ?>
                        <li><?php echo h($error); ?></li>
<?php endforeach; ?>
                    </ul>
                    <p><a class="btn btn-primary" href="ass3.php">Back to the survey</a></p>
                </div>
<?php elseif (!$sent): ?>
                <!-- mail server problem -->
                <h1 class="survey-title">Something went wrong</h1>
                <div class="result-body">
                    <p>Your answers looked great, but the email could not be sent right now. Please try again in a few minutes.</p>
                    <p><a class="btn btn-primary" href="ass3.php">Back to the survey</a></p>
                </div>
<?php else: ?>
                <!-- success summary -->
                <h1 class="survey-title">Thanks, <?php echo h($name); ?>!</h1>
                <div class="result-body">
                    <p>Your survey was sent. Here is a copy of what you told me about Rochester:</p>
                    <dl class="result-list">
                        <dt>Group size</dt>
                        <dd><?php echo h((string) $group); ?></dd>
                        <dt>Visit date</dt>
                        <dd><?php echo h($visitLong); ?></dd>
                        <dt>Favorite activity</dt>
                        <dd><?php echo h($activity); ?></dd>
                        <dt>Locations visited</dt>
                        <dd><?php echo h($placeList); ?></dd>
                        <dt>Rating</dt>
                        <dd><?php echo h((string) $rating); ?> / 10</dd>
                        <dt>Visited multiple times</dt>
                        <dd><?php echo h($repeat); ?></dd>
                    </dl>
                    <p><a class="btn btn-secondary" href="ass3.php">Take the survey again</a></p>
                </div>
<?php endif; ?>
            </section>
        </main>

        <!-- footer -->
        <footer class="page-footer">
            <p>Ricky Bills; <a href="mailto:rdb9783@rit.edu">rdb9783@rit.edu</a></p>
            <p class="updated">Last updated:
                <time datetime="<?php echo date('c', $lastUpdated); ?>"><?php echo date('l, F j, Y \a\t g:i:s A T', $lastUpdated); ?></time>
            </p>
        </footer>

        <script src="scripts/ass3.js"></script>
    </body>
</html>
