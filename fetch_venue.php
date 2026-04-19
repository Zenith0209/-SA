<?php
include 'db.php';

$date=$_GET['date'];

$result=$conn->query("SELECT * FROM venue WHERE date='$date'");

while($row=$result->fetch_assoc()){
echo "
<div class='card mb-2 p-2'>
{$row['time']} - {$row['club']} - {$row['purpose']}
</div>
";
}
?>