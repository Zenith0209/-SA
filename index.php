<?php 
include 'db.php';
if(!isset($_SESSION['user'])){
 header("Location: login.php");
 exit;
}

$search = $_GET['search'] ?? "";
?>

<!DOCTYPE html>
<html>
<head>
<meta charset="UTF-8">

<link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">

<style>

body{
  margin:0;
  background:#efefef;
  font-family:sans-serif;
}

/* Header */
.header{
  background:#2F6FC2;
  color:white;
  padding:15px 30px;
  display:flex;
  justify-content:space-between;
  align-items:center;
}

.logout{
  background:white;
  border:none;
  padding:5px 15px;
  border-radius:10px;
}

/* Tabs */
.tabs{
  background:#ddd;
  padding:10px 30px;
}

.tab{
  padding:10px 20px;
  margin-right:10px;
  background:#bbb;
  color:white;
  display:inline-block;
}

.active{
  background:#888;
}

/* Container */
.container{
  padding:30px;
}

/* Top */
.top{
  display:flex;
  align-items:center;
  gap:20px;
}

.search-box{
  margin-left:auto;
}

.search-box input{
  padding:8px;
  width:200px;
}

/* 表格 */
.table-custom{
  display:grid;
  grid-template-columns:2fr 1fr 1.5fr 1fr 1fr;
  gap:6px;
  margin-top:20px;
}

.cell{
  padding:15px;
  text-align:center;
}

.header1{
  background:#f1b64d;
  font-weight:bold;
}

.header2{
  background:#90aed6;
  font-weight:bold;
}

.yellow{background:#f3e2c5;}
.blue{background:#cfe0f5;}

.click{cursor:pointer;}

</style>

</head>

<body>

<!-- 🔵 Header -->
<div class="header">
  <div>課指組校園資源與活動管理系統</div>
  <div>
    <?= $_SESSION['user'] ?>
    <a href="logout.php"><button class="logout">登出</button></a>
  </div>
</div>

<!-- Tabs -->
<div class="tabs">
  <span class="tab">活動申請</span>
  <span class="tab active">器材借用</span>
  <span class="tab">場地申請</span>
  <span class="tab">場協登記</span>
</div>

<div class="container">

<!-- 上方 -->
<div class="top">
  <h2>器材借用一覽表</h2>

  <select>
    <option>2026 / 04 / 10</option>
  </select>

  <form method="GET" class="search-box">
    <input name="search" placeholder="搜尋" value="<?= $search ?>">
  </form>
</div>

<!-- 🟡 擴音設備 -->
<div class="table-custom">

<div class="cell header1">擴音設備</div>
<div class="cell header1">單位限借</div>
<div class="cell header1">可借用/總數</div>
<div class="cell header1">申請中</div>
<div class="cell header1">已借用</div>

<?php
$sql="SELECT * FROM equipment 
      WHERE category='擴音設備'
      AND name LIKE '%$search%'";

$result=$conn->query($sql);

while($row=$result->fetch_assoc()){
echo "
<div class='cell yellow click' onclick=\"location.href='detail.php?id={$row['id']}'\">
{$row['name']}
</div>
<div class='cell yellow'>{$row['limit_num']}</div>
<div class='cell yellow'>{$row['available']}/{$row['total']}</div>
<div class='cell yellow'>{$row['pending']}</div>
<div class='cell yellow'>{$row['borrowed']}</div>
";
}
?>

</div>

<!-- 🔵 場地設備 -->
<div class="table-custom">

<div class="cell header2">場地佈置設備</div>
<div class="cell header2">單位限借</div>
<div class="cell header2">可借用/總數</div>
<div class="cell header2">申請中</div>
<div class="cell header2">已借用</div>

<?php
$sql="SELECT * FROM equipment 
      WHERE category='場地佈置設備'
      AND name LIKE '%$search%'";

$result=$conn->query($sql);

while($row=$result->fetch_assoc()){
echo "
<div class='cell blue click' onclick=\"location.href='detail.php?id={$row['id']}'\">
{$row['name']}
</div>
<div class='cell blue'>{$row['limit_num']}</div>
<div class='cell blue'>{$row['available']}/{$row['total']}</div>
<div class='cell blue'>{$row['pending']}</div>
<div class='cell blue'>{$row['borrowed']}</div>
";
}
?>

</div>

</div>

</body>
</html>

