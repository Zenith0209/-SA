<?php
include 'db.php';

$id = $_GET['id'];

$result = $conn->query("SELECT * FROM equipment WHERE id=$id");
$row = $result->fetch_assoc();
?>

<h2><?= $row['name'] ?></h2>

<form action="save.php" method="POST">
<input type="hidden" name="id" value="<?= $id ?>">

<select name="status">
<option>可借用</option>
<option>已借用</option>
<option>維修中</option>
</select>

<button>儲存</button>
</form>