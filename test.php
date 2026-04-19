
/*<?php
include 'db.php';

$user=$_POST['username'];
$pass=$_POST['password'];

$sql="SELECT * FROM users WHERE username='$user' AND password='$pass'";
$result=$conn->query($sql);

if($result->num_rows>0){
 $_SESSION['user']=$user;
 header("Location:index.php");
}else{
 echo "登入失敗";
}
?>*/