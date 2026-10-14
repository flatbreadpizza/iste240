<?php
/*****************************************************************************
    survey-mail.php - emails the NYC visitor survey to several people, then
    sends the visitor to the thank-you page
    Ricky Bills - ISTE240 Individual Project Part 1 (updated Exercise 3)
*****************************************************************************/

// everyone who gets every survey
$recipients = array('rdb9783@rit.edu', 'RITISTprofessor@gmail.com');

// a posted field, trimmed, or an empty string if it was not sent
function field($key) {
    return isset($_POST[$key]) ? trim($_POST[$key]) : '';
}

// the name goes into the subject line, so keep line breaks out of it
$name     = str_replace(array("\r", "\n"), ' ', field('visitorName'));
$email    = field('visitorEmail');
$group    = field('groupSize');
$vdate    = field('visitDate');
$borough  = field('borough');
$rating   = field('rating');
$comments = field('comments');

// someone loaded this page directly instead of submitting the form
if ($name === '') {
    header('Location: survey.html');
    exit;
}

$validEmail = filter_var($email, FILTER_VALIDATE_EMAIL);

// the visitor gets their own copy if they asked for one
if ($validEmail && isset($_POST['sendCopy'])) {
    $recipients[] = $email;
}

$subject = 'NYC visitor survey from ' . $name;

$body  = "Name: $name\n";
$body .= "Email: " . ($validEmail ? $email : 'not given') . "\n";
$body .= "Group size: $group\n";
$body .= "Visit date: $vdate\n";
$body .= "Favorite borough: $borough\n";
$body .= "Rating: $rating / 10\n";

if (isset($_POST['multipleVisits'])) {
    $body .= "User has visited New York City multiple times\n";
}

if ($comments !== '') {
    $body .= "\nComments:\n$comments\n";
}

$headers = '';
if ($validEmail) {
    $headers = 'Reply-To: ' . $email;
}

mail(implode(', ', $recipients), $subject, $body, $headers);
header('Location: thanks.html?name=' . rawurlencode($name));
exit;
?>
