<?php
/*****************************************************************************
    survey-mail.php   PHP
    Ricky Bills - ISTE240 Individual Project Part 1 - My New York
    my Exercise 3 mailer (ass3mail.php), updated for New York
*****************************************************************************/

$recipients = 'rdb9783@rit.edu, RITISTprofessor@gmail.com';

// nothing was sent, someone opened this page without the form
if (!isset($_POST['visitorName']) || trim($_POST['visitorName']) == '') {
    header('Location: survey.html');
    exit;
}

// the name goes in the subject line, so take out any line breaks
$name     = str_replace(array("\r", "\n"), ' ', trim($_POST['visitorName']));
$group    = $_POST['groupSize'];
$vdate    = $_POST['visitDate'];
// a radio button only gets sent if one was picked
$activity = isset($_POST['activity']) ? $_POST['activity'] : '';
$rating   = $_POST['rating'];

$subject = 'ISTE 240 Midterm - New York survey from ' . $name;

$body  = "Name: $name\n";
$body .= "Group size: $group\n";
$body .= "Visit date: $vdate\n";
$body .= "Favorite activity: $activity\n";
$body .= "Rating: $rating / 10\n";

if (isset($_POST['multipleVisits'])) {
    $body .= "User has previously visited New York City multiple times\n";
}

mail($recipients, $subject, $body);
header('Location: thanks.html?name=' . rawurlencode($name));
exit;
?>
