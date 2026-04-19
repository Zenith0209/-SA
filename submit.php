<?php
include 'db.php';

$club=$_POST['club'];
$time=implode(",",$_POST['time']);

$conn->query("INSERT INTO venue(time,club,purpose)
VALUES('$time','$club','借用')");

header("Location:venue.php");
?>