<?php
include 'db.php';

$id = $_POST['id'];
$status = $_POST['status'];

if($status == "已借用"){
$conn->query("UPDATE equipment SET borrowed=borrowed+1 WHERE id=$id");
}

header("Location: index.php");
?>