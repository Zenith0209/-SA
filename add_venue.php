<?php
include 'db.php';

$date=$_POST['date'];
$club=$_POST['club'];
$time=$_POST['time'];

$conn->query("INSERT INTO venue(date,time,club,purpose)
VALUES('$date','$time','$club','借用')");
?>