<?php
session_start();
$conn = new mysqli("localhost","root","12345678","school");

if($conn->connect_error){
 die("連線失敗");
}
?>