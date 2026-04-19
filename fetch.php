<?php
include 'db.php';

$search = $_GET['search'] ?? "";

$sql = "SELECT * FROM equipment WHERE name LIKE '%$search%'";
$result = $conn->query($sql);

echo "<table class='table table-bordered text-center'>";

echo "
<tr style='background:#f1b64d'>
  <th>器材</th>
  <th>限借</th>
  <th>可借用/總數</th>
  <th>申請中</th>
  <th>已借用</th>
</tr>
";

while($row = $result->fetch_assoc()){
  echo "
  <tr onclick='openModal({$row['id']})' style='cursor:pointer'>
    <td>{$row['name']}</td>
    <td>{$row['limit_num']}</td>
    <td>{$row['available']}/{$row['total']}</td>
    <td>{$row['pending']}</td>
    <td>{$row['borrowed']}</td>
  </tr>
  ";
}

echo "</table>";
?>