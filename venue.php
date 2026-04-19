<?php include 'db.php'; ?>

<!DOCTYPE html>
<html>
<head>
<meta charset="UTF-8">

<link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
<script src="https://code.jquery.com/jquery-3.6.0.min.js"></script>

<style>
.calendar{
display:grid;
grid-template-columns:repeat(7,1fr);
gap:10px;
}
.day{
padding:15px;
background:#fff;
text-align:center;
cursor:pointer;
border-radius:10px;
}
.day:hover{background:#f1b64d;color:white}
.active{background:#f1b64d;color:white}
</style>

</head>

<body class="p-4">

<h2>場地申請</h2>

<div class="row">

<!-- 📅 左邊日曆 -->
<div class="col-md-6">

<div class="calendar" id="calendar"></div>

</div>

<!-- 📋 右邊資料 -->
<div class="col-md-6">

<h4 id="selectedDate">請選擇日期</h4>

<div id="dataBox"></div>

<br>
<button class="btn btn-primary" onclick="openForm()">我要申請</button>

</div>

</div>

<!-- Modal -->
<div class="modal fade" id="formModal">
<div class="modal-dialog">
<div class="modal-content p-3">

<h5>新增借用</h5>

<input id="club" class="form-control mb-2" placeholder="社團">
<input id="time" class="form-control mb-2" placeholder="時間(例:10:00-12:00)">

<button class="btn btn-success" onclick="submitData()">送出</button>

</div>
</div>
</div>

<script>

let selectedDate="";

// 🔥 生成日曆
function generateCalendar(){
  let html="";
  for(let i=1;i<=30;i++){
    html+=`<div class="day" onclick="selectDate(${i},this)">${i}</div>`;
  }
  $("#calendar").html(html);
}

generateCalendar();

// 🔥 點日期
function selectDate(day,el){
  $(".day").removeClass("active");
  $(el).addClass("active");

  selectedDate = "2026-04-"+String(day).padStart(2,'0');

  $("#selectedDate").text("日期："+selectedDate);

  loadData();
}

// 🔥 讀資料
function loadData(){
  $.get("fetch_venue.php",{date:selectedDate},function(data){
    $("#dataBox").html(data);
  });
}

// 開表單
function openForm(){
  $("#formModal").modal("show");
}

// 送出
function submitData(){
  let club=$("#club").val();
  let time=$("#time").val();

  $.post("add_venue.php",{
    date:selectedDate,
    club:club,
    time:time
  },function(){
    loadData();
    $("#formModal").modal("hide");
  });
}

</script>

<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>

</body>
</html>