<?php include 'db.php'; ?>

<!DOCTYPE html>
<html>
<head>
<meta charset="UTF-8">

<link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
<script src="https://code.jquery.com/jquery-3.6.0.min.js"></script>

<style>
.calendar-day{
  width:60px;
  height:60px;
  display:inline-flex;
  justify-content:center;
  align-items:center;
  margin:5px;
  border:1px solid #ccc;
  cursor:pointer;
}

.active-day{
  background:orange;
  color:white;
  border-radius:50%;
}
</style>

</head>

<body>

<div class="container mt-4">

<h3>場地行事曆</h3>

<!-- 📅 日曆 -->
<div id="calendar"></div>

<hr>

<!-- 📋 當日資料 -->
<h5>當日借用</h5>
<div id="result"></div>

<!-- ➕ 新增 -->
<h5 class="mt-3">新增借用</h5>

<input id="club" class="form-control mb-2" placeholder="社團">
<input id="time" class="form-control mb-2" placeholder="時間 (10:00-12:00)">
<input id="purpose" class="form-control mb-2" placeholder="用途">

<button class="btn btn-primary" onclick="add()">新增</button>

</div>

<script>

let selectedDate = "";

/* 🔥 產生日曆 */
function generateCalendar(){
  let html="";
  for(let i=1;i<=30;i++){
    html+=`<div class="calendar-day" onclick="selectDay(${i},this)">${i}</div>`;
  }
  $("#calendar").html(html);
}

generateCalendar();

/* 📅 點擊日期 */
function selectDay(day,el){
  $(".calendar-day").removeClass("active-day");
  $(el).addClass("active-day");

  selectedDate = "2026-04-" + String(day).padStart(2,"0");

  loadData();
}

/* 📋 載入資料 */
function loadData(){
  $.get("calendar_fetch.php",{date:selectedDate},function(data){
    $("#result").html(data);
  });
}

/* ➕ 新增 */
function add(){
  let club=$("#club").val();
  let time=$("#time").val();
  let purpose=$("#purpose").val();

  $.post("calendar_add.php",{
    date:selectedDate,
    club:club,
    time:time,
    purpose:purpose
  },function(){
    loadData();
  });
}

</script>

</body>
</html>