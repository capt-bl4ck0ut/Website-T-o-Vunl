<?php 
  //load file LayoutTrangChu.php

use PHPMailer\PHPMailer\PHPMailer;

  $this->fileLayout = "LayoutTrangTrong.php";
 ?>
 <?php 
 if(isset($_POST["send"])) {
     
    //include required phpmailer files
    require 'includes/PHPMailer.php';
    require 'includes/SMTP.php';
    require 'includes/Exception.php';
    //
    // use PHPMailer\PHPMailer\PHPMailer;
    // use PHPMailer\PHPMailer\SMTP;
    // use PHPMailer\PHPMailer\Exception;
    //
    $mail = new PHPMailer();
    //
    $mail->isSMTP();
    $mail->Host = "smtp.gmail.com";
    $mail->SMTPAuth = "true";
    $mail->SMTPSecure = "tls";
    $mail->Port = "587";
    $mail->Username = "nguyenthilethu2001vn@gmail.com";
    $mail->Password = "AT160447";
    $mail->Subject = "DEALBOOK shop";
    $mail->setFrom("nguyenthilethu2001vn@gmail.com");
    $mail->Subject = $_POST["subject"];
    $mail->Body = $_POST["content"];
    $mail->addAddress($_POST["email"], 'Thu user');
    if($mail->Send()) {
        echo "Email Sent";
    }
    else {
        echo "Error";
    }
 }
 ?>
 <div class="container" style="margin-bottom: 34px;">
    <section class="breadcrumbbar">
        <div class="container">
            <ol class="breadcrumb mb-0 p-0 bg-transparent">
                <li class="breadcrumb-item"><a href="index.php">Trang chủ</a></li>
                <li class="breadcrumb-item active"><a href="#">
                Liên hệ
                </a></li>
            </ol>
        </div>
    </section>
   <div class="row gy-4" style="margin-top:26px;">
  <!-- MAP -->
  <div class="col-lg-7 col-md-12">
  </div>

  <div class="col-lg-5 col-md-12">
    <div class="shadow-sm" style="border:1px solid #eee; border-radius:16px; padding:22px;">
      <h3 style="margin:0 0 6px;">Nhà sách Mão</h3>
      <div style="font-size:14px; margin-bottom:8px;">
        <a href="https://www.nhasachmao.com" target="_blank" rel="noopener">www.nhasachmao.com</a>
      </div>
      <div style="color:#667085; font-size:14px; margin-bottom:12px;">Bookstore in Hanoi</div>

      <ul class="list-unstyled" style="margin:0; padding:0; font-size:15px;">
        <li style="margin-bottom:10px;">
          📍
          <a target="_blank" rel="noopener"
             href="https://www.google.com/maps/search/?api=1&query=Nh%C3%A0+s%C3%A1ch+M%C3%A3o%2C+%C4%90inh+L%E1%BB%85%2C+Ho%C3%A0n+Ki%E1%BA%BFm%2C+H%C3%A0+N%E1%BB%99i">
            gác 2 - tập thể số 5 - phố Đinh Lễ - Hoàn Kiếm, Hà Nội
          </a>
          <span style="color:#98a2b3;">• 8.6 km</span>
        </li>

        <li style="margin-bottom:10px;">
          ⏰ <span id="openStatus" style="font-weight:600;">Checking…</span>
          <span id="openMeta"></span>
          <a href="#hoursCollapse" data-bs-toggle="collapse" style="margin-left:6px;">More hours</a>
          <div id="hoursCollapse" class="collapse" style="margin-top:8px;">
            <table class="table table-sm mb-0" style="font-size:14px;">
              <tbody id="hoursTable"></tbody>
            </table>
          </div>
        </li>

        <li style="margin-bottom:10px;">
          ☎️ <a href="tel:+842438261625">+84 24 3826 1625</a>
        </li>
      </ul>

      <div style="margin-top:14px; display:flex; gap:8px; flex-wrap:wrap;">
      </div>
    </div>
  </div>
</div>

<!-- JSON-LD cho SEO LocalBusiness (tuỳ chọn) -->
<script type="application/ld+json">
{
  "@context": "https://schema.org",
  "@type": "BookStore",
  "name": "Nhà sách Mão",
  "url": "https://www.nhasachmao.com",
  "telephone": "+84 24 3826 1625",
  "address": {
    "@type": "PostalAddress",
    "streetAddress": "Gác 2 - tập thể số 5 - phố Đinh Lễ",
    "addressLocality": "Hoàn Kiếm",
    "addressRegion": "Hà Nội",
    "addressCountry": "VN"
  }
}
</script>

<script>
  // Chỉnh giờ shop tại đây (0=CN ... 6=Thứ Bảy)
  const storeHours = {
    0: [{s:"09:00", e:"17:00"}, {s:"18:00", e:"21:00"}],
    1: [{s:"09:00", e:"17:00"}, {s:"18:00", e:"21:00"}],
    2: [{s:"09:00", e:"17:00"}, {s:"18:00", e:"21:00"}],
    3: [{s:"09:00", e:"17:00"}, {s:"18:00", e:"21:00"}],
    4: [{s:"09:00", e:"17:00"}, {s:"18:00", e:"21:00"}],
    5: [{s:"09:00", e:"17:00"}, {s:"18:00", e:"21:00"}],
    6: [{s:"09:00", e:"17:00"}, {s:"18:00", e:"21:00"}],
  };

  function parseTimeToToday(hhmm, baseDate) {
    const [h, m] = hhmm.split(":").map(Number);
    const d = new Date(baseDate);
    d.setHours(h, m, 0, 0);
    return d;
  }

  function formatHM(d) {
    return d.toLocaleTimeString([], {hour: 'numeric', minute: '2-digit'});
  }

  function nextOpening(now) {
    // Hôm nay
    const day = now.getDay();
    const todaySlots = storeHours[day] || [];
    for (const slot of todaySlots) {
      const s = parseTimeToToday(slot.s, now);
      if (now < s) return s;
    }
    // Ngày tiếp theo trong 7 ngày
    for (let i = 1; i <= 7; i++) {
      const nd = new Date(now);
      nd.setDate(now.getDate() + i);
      const d = nd.getDay();
      const slots = storeHours[d] || [];
      if (slots.length) return parseTimeToToday(slots[0].s, nd);
    }
    return null;
  }

  function computeOpenState() {
    const now = new Date();
    const day = now.getDay();
    const slots = storeHours[day] || [];
    let open = false, currentClose = null, nextReopen = null;

    for (let i = 0; i < slots.length; i++) {
      const s = parseTimeToToday(slots[i].s, now);
      const e = parseTimeToToday(slots[i].e, now);
      if (now >= s && now < e) {
        open = true;
        currentClose = e;
        if (i + 1 < slots.length) {
          const nextS = parseTimeToToday(slots[i+1].s, now);
          nextReopen = nextS;
        }
        break;
      }
    }

    const statusEl = document.getElementById("openStatus");
    const metaEl = document.getElementById("openMeta");

    if (open) {
      statusEl.textContent = "Open";
      statusEl.style.color = "#17a34a";
      metaEl.innerHTML =
        ` – Closes ${formatHM(currentClose)}` +
        (nextReopen ? ` – Reopens ${formatHM(nextReopen)}` : "");
    } else {
      statusEl.textContent = "Closed";
      statusEl.style.color = "#d92d20";
      const nx = nextOpening(now);
      metaEl.innerHTML = nx ? ` – Opens ${formatHM(nx)}` : "";
    }
  }

  function renderHoursTable() {
    const tbody = document.getElementById("hoursTable");
    const dayNames = ["Sun","Mon","Tue","Wed","Thu","Fri","Sat"];
    const today = (new Date()).getDay();

    tbody.innerHTML = "";
    for (let d = 0; d < 7; d++) {
      const slots = storeHours[d] || [];
      const pretty = slots.length
        ? slots.map(x => `${x.s}–${x.e}`).join(", ")
        : "Closed";

      const tr = document.createElement("tr");
      tr.innerHTML = `
        <td style="width:90px; ${d===today?'font-weight:600;':''}">
          ${dayNames[d]} ${d===today?'<span style="color:#17a34a;">(today)</span>':''}
        </td>
        <td>${pretty}</td>
      `;
      tbody.appendChild(tr);
    }
  }

  computeOpenState();
  renderHoursTable();
</script>
<style>
  @media (max-width: 992px) { .ratio { height: 300px; } .ratio iframe{height:100%; width:100%;} }
</style>
 </div>