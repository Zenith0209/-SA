<head>
    <style>
    /* 主要內容 */
    
    h2 {
        text-align: center;
        margin-bottom: 20px;
        color: #6b705c; /* 莫蘭迪綠褐 */
    }

    .week-info {
        text-align: center;
        margin-bottom: 20px;
        color: #6b705c;
        font-size: 17px;
    }

    /* 月曆標頭 */
    .calendar-header {
        display: grid;
        grid-template-columns: repeat(7, 1fr);
        text-align: center;
        margin-bottom: 8px;
        color: #6d6875; /* 莫蘭迪霧紫灰 */
        font-weight: bold;
    }

    /* 月曆日期格 */
    .calendar {
        display: grid;
        grid-template-columns: repeat(7, 1fr);
        gap: 10px;
        margin-bottom: 25px;
    }

    .calendar div {
        padding: 12px 0;
        text-align: center;
        border-radius: 10px;
        background-color: #e8e4e1; /* 淡灰米色 */
        color: #4f4a49;
        cursor: pointer;
        transition: all 0.2s ease;
        user-select: none;
    }

    .calendar div:hover {
        background-color: #c9c9b6; /* 莫蘭迪卡其 */
        transform: translateY(-3px);
    }

    .calendar .selected {
        background-color: #a39897; /* 莫蘭迪霧粉褐 */
        color: white;
        font-weight: bold;
        box-shadow: 0 3px 6px rgba(0,0,0,0.15);
    }

    /* 時段表格 */
    table {
        width: 100%;
        border-collapse: collapse;
        margin-top: 15px;
        background-color: #fff;
        border-radius: 8px;
        overflow: hidden;
        box-shadow: 0 2px 8px rgba(0,0,0,0.05);
    }

    th, td {
        border: 1px solid #ddd;
        padding: 12px;
        text-align: center;
    }

    th {
        background-color: #b0c4b1; /* 導覽列一致色 */
        color: white;
        font-weight: 600;
    }

    td a {
        text-decoration: none;
        font-weight: bold;
        display: block;
    }

    .available a {
        color: #6b705c; /* 莫蘭迪綠褐可點 */
    }

    .available a:hover {
        color: #d4b5a3; /* 奶茶 hover */
    }

    .booked {
        background-color: #c3baba;
        color: #8a8484;
        cursor: not-allowed;
    }

    .my-booking a {
        color: #9c6644; /* 暖褐色（我的預約） */
    }

    @media (max-width: 768px) {
        .calendar div { padding: 8px 0; font-size: 14px; }
        th, td { font-size: 13px; padding: 6px; }
    }
  </style>
  <!-- =======================================================
  * Template Name: College
  * Template URL: https://bootstrapmade.com/college-bootstrap-education-template/
  * Updated: Jun 19 2025 with Bootstrap v5.3.6
  * Author: BootstrapMade.com
  * License: https://bootstrapmade.com/license/
  ======================================================== -->
</head>


  <main class="main">

    <div class="container">
        <h2>研討室使用一覽表</h2>
        <div class="month-selector" style="text-align:center; margin-bottom:20px;">
          <label for="monthSelect"><h5 style="margin-bottom: 20px; color: #6b705c;">選擇月份：</h5></label>
          <select id="monthSelect"></select>
        </div>
        <div class="week-info" id="weekInfo">第 44 週：2025/10/26 - 2025/11/1</div>

        <div class="calendar-header">
            <div>日</div><div>一</div><div>二</div><div>三</div><div>四</div><div>五</div><div>六</div>
        </div>

        <div class="calendar" id="calendar"></div>

        <table id="timeTable">
            <thead>
                <tr>
                    <th>時段</th>
                    <th>研討室 A</th>
                    <th>研討室 B</th>
                    <th>研討室 C</th>
                </tr>
            </thead>
            <tbody></tbody>
        </table>
    </div>

    <script>
      const calendar = document.getElementById("calendar");
      const weekInfo = document.getElementById("weekInfo");
      const timeTable = document.getElementById("timeTable").getElementsByTagName("tbody")[0];
      const monthSelect = document.getElementById("monthSelect");

      const monthNames = ["1月","2月","3月","4月","5月","6月","7月","8月","9月","10月","11月","12月"];
      for(let m=0; m<12; m++){
          const option = document.createElement("option");
          option.value = m;
          option.textContent = monthNames[m];
          monthSelect.appendChild(option);
      }

      let selectedDate = null;

      // 週計算基準：第 1 週從 2024/12/29 開始
      const firstWeekStart = new Date(2024, 11, 29); // 注意：月份 0-indexed

      function generateCalendar(year, month){
        calendar.innerHTML = ""; // 清空日曆
        const firstDay = new Date(year, month, 1);
        const daysInMonth = new Date(year, month+1, 0).getDate();
        const startWeekDay = firstDay.getDay(); // 0(日)~6(六)

        // 前置空白格
        for(let i=0; i<startWeekDay; i++){
            const emptyDiv = document.createElement("div");
            calendar.appendChild(emptyDiv);
        }

        for(let d=1; d<=daysInMonth; d++){
            const dateDiv = document.createElement("div");
            const dateObj = new Date(year, month, d);
            const dateStr = `${year}/${month+1}/${d}`;
            dateDiv.textContent = d;
            dateDiv.dataset.date = dateStr;

            dateDiv.addEventListener("click", function(){
                document.querySelectorAll(".calendar div").forEach(e=>e.classList.remove("selected"));
                this.classList.add("selected");
                selectedDate = this.dataset.date;

                // 計算週數
                const diffDays = Math.floor((dateObj - firstWeekStart) / (1000*60*60*24));
                const weekNum = Math.floor(diffDays / 7) + 1;

                const startWeek = new Date(firstWeekStart);
                startWeek.setDate(firstWeekStart.getDate() + (weekNum-1)*7);
                const endWeek = new Date(startWeek);
                endWeek.setDate(startWeek.getDate() + 6);

                weekInfo.textContent = `第 ${weekNum} 週：${startWeek.getFullYear()}/${startWeek.getMonth()+1}/${startWeek.getDate()} - ${endWeek.getFullYear()}/${endWeek.getMonth()+1}/${endWeek.getDate()}`;

                // 時段表格生成
                const times = ["08:00-09:00","09:00-10:00","10:00-11:00","11:00-12:00","13:00-14:00","14:00-15:00","15:00-16:00"];
                const rooms = ["A","B","C"];
                timeTable.innerHTML = "";
                times.forEach(time=>{
                    const tr = document.createElement("tr");
                    const tdTime = document.createElement("td");
                    tdTime.textContent = time;
                    tr.appendChild(tdTime);

                    rooms.forEach(room => {
                      const tdRoom = document.createElement("td");
                      if (Math.random() < 0.3) {
                          tdRoom.className = "booked";
                          tdRoom.textContent = "無法預約";
                      } else {
                          tdRoom.className = "available";
                          const a = document.createElement("a");
                          a.href = "#"; // 不連到 reserve.html
                          a.textContent = "可預約";
                          a.addEventListener("click", function (e) {
                              e.preventDefault(); // 防止跳轉
                              alert("需先登入使用者帳號才能預約");
                          });
                          tdRoom.appendChild(a);
                      }
                      tr.appendChild(tdRoom);
                    });
                    timeTable.appendChild(tr);
                });
            });
          calendar.appendChild(dateDiv);
        }
      }

      // 初始顯示 11 月
      monthSelect.value = 10; // 11月 index 10
      generateCalendar(2025, 10);

      // 切換月份事件
      monthSelect.addEventListener("change", function(){
          const month = parseInt(this.value);
          generateCalendar(2025, month);
          weekInfo.textContent = "";
          selectedDate = null;
          timeTable.innerHTML = "";
      });

    </script>

    <br>
    <br>

  </main>
