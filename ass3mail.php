<?php
$recipients = 'rdb9783@rit.edu, RITISTprofessor@gmail.com';

$name     = $_POST['visitorName'];
$group    = $_POST['groupSize'];
$vdate    = $_POST['visitDate'];
$activity = $_POST['activity'];
$rating   = $_POST['rating'];

$subject = 'ISTE 240 Exercise 3 - Rochester survey from ' . $name;

$body  = "Name: $name\n";
$body .= "Group size: $group\n";
$body .= "Visit date: $vdate\n";
$body .= "Favorite activity: $activity\n";
$body .= "Rating: $rating / 10\n";

if (isset($_POST['multipleVisits'])) {
    $body .= "User has previously visited Rochester, NY multiple times\n";
}

mail($recipients, $subject, $body);
header('Location: ass3.html?sent=1');
exit;
?>
