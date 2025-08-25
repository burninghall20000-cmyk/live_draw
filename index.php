<?php include 'admin/includes/db.php'; ?>
<!DOCTYPE html>
<html>
  <head>
    <title>Live Draw HK Pools 4D</title>
    <link href="https://fonts.googleapis.com/css2?family=Poppins:wght@400;600&display=swap" rel="stylesheet">
    <link href="https://fonts.googleapis.com/css2?family=Orbitron:wght@500&display=swap" rel="stylesheet">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.0/css/all.min.css">
    <script src="https://cdn.jsdelivr.net/npm/canvas-confetti@1.6.0/dist/confetti.browser.min.js"></script>

    <style>
      * {
        margin: 0;
        padding: 0;
        box-sizing: border-box;
      }

      body {
        font-family: 'Poppins', sans-serif;
        background: linear-gradient(to bottom, #000000, #1f1f1f);
        color: white;
      }

      header {
        background: #0f0f0f;
        padding: 30px 20px;
        text-align: center;
        box-shadow: 0 2px 10px rgba(0, 0, 0, 0.5);
      }

      header h1 {
        font-size: 36px;
        color: #ffcc00;
      }

      nav {
        display: flex;
        justify-content: center;
        background: #1a1a1a;
        box-shadow: inset 0 -1px 0 rgba(255, 255, 255, 0.1);
      }

      .nav-container {
        display: flex;
        justify-content: center;
        flex-wrap: wrap;
        max-width: 1000px;
        margin: 0 auto;
        padding: 10px 0;
    }

    .nav-container a {
        display: flex;
        align-items: center;
        gap: 8px;
    }

    .nav-container i {
        font-size: 16px;
    }

      nav a {
        color: #fff;
        padding: 15px 25px;
        text-decoration: none;
        font-weight: 600;
        transition: background 0.3s;
      }

      nav a:hover,
      nav a.active {
        background: #ffcc00;
        color: #000;
      }

      main {
        padding: 40px 20px;
        text-align: center;
        background-image: url('https://images.unsplash.com/photo-1506744038136-46273834b3fb?ixlib=rb-4.0.3&auto=format&fit=crop&w=1470&q=80');
        background-size: cover;
        background-position: center;
        background-repeat: no-repeat;
        position: relative;
        z-index: 0;
        color: white;
        /* overlay gelap + blur */
      }

      main::before {
        content: "";
        position: absolute;
        inset: 0;
        background: rgba(0, 0, 0, 0.6);
        backdrop-filter: blur(6px);
        z-index: -1;
        border-radius: 12px;
      }

      #countdown-box {
        margin: 30px auto;
        padding: 20px 25px;
        border-radius: 15px;
        background: linear-gradient(145deg, #1c1c1c, #2a2a2a);
        box-shadow: 0 0 20px rgba(255, 204, 0, 0.3);
        text-align: center;
        max-width: 400px;
        animation: pulseBorder 2s infinite alternate;
        transition: all 0.3s ease;
      }

      #countdown-box h2 {
        color: #ffcc00;
        font-family: 'Orbitron', sans-serif;
        font-size: 18px;
        /* lebih kecil */
        margin-bottom: 8px;
        letter-spacing: 0.5px;
      }

      #countdown {
        font-size: 28px;
        /* dari 36px jadi 28px */
        font-family: 'Orbitron', sans-serif;
        color: #ffffff;
        letter-spacing: 4px;
        text-shadow: 0 0 8px #000;
        animation: glow 1s infinite alternate;
      }

      #countdown-box p {
        color: #ffffff;
        font-family: 'Orbitron', sans-serif;
        font-size: 12px;
        /* dari 14px jadi 12px */
        margin-top: 6px;
      }

      @keyframes glow {
        from {
          text-shadow: 0 0 10px #ffcc00, 0 0 20px #ffcc00;
        }

        to {
          text-shadow: 0 0 20px #ffcc00, 0 0 40px #ffcc00;
        }
      }

      .black-section h1 {
        font-size: 28px;
        text-shadow: 0 0 20px #ffcc00;
        margin-bottom: 40px;
      }

      .prizes {
        display: flex;
        justify-content: center;
        flex-wrap: wrap;
        gap: 30px;
      }

      .prize {
        background: rgba(0, 0, 0, 0.6);
        padding: 20px 0 30px;
        border-radius: 18px;
        text-align: center;
        width: 270px;
        box-shadow: 0 0 25px #ffcc0080;
        transition: transform 0.3s ease, box-shadow 0.3s ease;
        cursor: default;
      }

      .prize:hover {
        transform: translateY(-8px);
        box-shadow: 0 0 40px #ffcc00cc, 0 0 60px #ffcc00cc;
      }

      .prize-label {
        font-weight: 700;
        font-size: 20px;
        margin-bottom: 20px;
        color: #ffcc00;
        text-shadow: 0 0 8px #ffcc00aa;
        display: block;
      }

      .balls {
        display: flex;
        justify-content: center;
        gap: 8px;
        flex-wrap: wrap;
      }

      .ball {
        width: 48px;
        height: 48px;
        border-radius: 50%;
        background: radial-gradient(circle at 30% 30%, #fff8dc, #d4af37);
        color: #000;
        font-weight: bold;
        font-size: 14px;
        display: flex;
        align-items: center;
        justify-content: center;
        box-shadow: 0 4px 8px rgba(0, 0, 0, 0.3), 0 0 5px #ffcc00cc;
        border: 1px solid #f1c40f;
        transition: transform 0.3s ease, box-shadow 0.3s ease;
      }

      .ball:hover {
        transform: scale(1.2);
        box-shadow: 0 8px 15px rgba(0, 0, 0, 0.4), 0 0 20px #ffcc00ee;
      }

    .ball.spin {
      animation: spin 0.3s infinite linear;
    }

    .ball.pop {
      animation: pop 0.4s ease;
    }

    @keyframes spin {
      0% { transform: rotate(0deg); }
      100% { transform: rotate(360deg); }
    }

    @keyframes pop {
      0% { transform: scale(1); }
      50% { transform: scale(1.3); }
      100% { transform: scale(1); }
    }

      .ball:hover {
        transform: scale(1.2);
        box-shadow: 0 8px 15px rgba(0, 0, 0, 0.4), 0 0 20px #ffcc00ee;
      }

      em {
        color: #ccc;
        font-style: normal;
        font-weight: 600;
        font-size: 18px;
      }

      .ball.spin::before {
        content: attr(data-spin);
        position: absolute;
        animation: spinNum 1s linear infinite;
        }

        @keyframes spinNum {
        0% { content: '0'; }
        10% { content: '1'; }
        20% { content: '2'; }
        30% { content: '3'; }
        40% { content: '4'; }
        50% { content: '5'; }
        60% { content: '6'; }
        70% { content: '7'; }
        80% { content: '8'; }
        90% { content: '9'; }
        100% { content: '0'; }
        }
        @keyframes shake {
        0%, 100% { transform: translateX(0); }
        25% { transform: translateX(-2px); }
        50% { transform: translateX(2px); }
        75% { transform: translateX(-1px); }
        }

        .ball.shake {
        animation: shake 0.4s ease-in-out;
        }

        .notif-toast {
        position: fixed;
        bottom: 20px;
        right: 20px;
        background: #222;
        color: #ffcc00;
        padding: 12px 18px;
        border-radius: 8px;
        box-shadow: 0 0 10px rgba(255,255,255,0.1);
        font-size: 16px;
        animation: fadein 0.5s ease;
      }
            @keyframes fadein {
        from { opacity: 0; transform: translateY(20px); }
        to { opacity: 1; transform: translateY(0); }
      }




    </style>
  </head>
  <body>
    <header>
      <h1>Hongkong Pools Draw Today</h1>
    </header>
    <nav>
  <div class="nav-container">
    <a href="index.php" class="<?= basename($_SERVER['PHP_SELF']) === 'index.php' ? 'active' : '' ?>">
      <i class="fas fa-bolt"></i>
      <span>Live Draw</span>
    </a>
    <a href="results.php" class="<?= basename($_SERVER['PHP_SELF']) === 'results.php' ? 'active' : '' ?>">
      <i class="fas fa-history"></i>
      <span>Hasil Undian</span>
    </a>
    <a href="last_result.php" class="<?= basename($_SERVER['PHP_SELF']) === 'last_result.php' ? 'active' : '' ?>">
      <i class="fas fa-chart-line"></i>
      <span>Statistik</span>
    </a>
    <a href="kontak.php" class="<?= basename($_SERVER['PHP_SELF']) === 'kontak.php' ? 'active' : '' ?>">
      <i class="fas fa-envelope"></i>
      <span>Kontak</span>
    </a>
    <a href="tentang-kami.php" class="<?= basename($_SERVER['PHP_SELF']) === 'tentang-kami.php' ? 'active' : '' ?>">
      <i class="fas fa-info-circle"></i>
      <span>Tentang Kami</span>
    </a>
  </div>
</nav>
<main>
  <div id="countdown-box">
    <h2>⏳ Countdown Menuju Result</h2>
    <div id="countdown"></div>
    <p>* Result Akhir (23:00 WIB)</p>
  </div>

  <div class="description"
       style="text-align: center; color: #ffffff; font-size: 18px; max-width: 800px; margin: 30px auto 50px; line-height: 1.8;">
    Selamat datang di 
    <strong style="color: #ffcc00">Hongkong Pools Live Draw</strong> — situs resmi penyajian hasil undian setiap hari
    dengan transparansi dan keakuratan tinggi.
    <br>
    Kami menampilkan hasil 
    <b>
      <span style="color: #ffcc00">Prize 1</span>, 
      <span style="color: #ffcc00">Prize 2</span>, dan 
      <span style="color: #ffcc00">Prize 3</span>
    </b> 
    secara real-time.
  </div>

  <section class="black-section" style="margin-top: 60px;">
    <h1>🎯 Live Draw Hari Ini</h1>
    <div class="prizes">
    <?php
      $today = date('Y-m-d');
      $prizes = [
        'prize1' => 'Prize 1',
        'prize2' => 'Prize 2',
        'prize3' => 'Prize 3'
      ];

      foreach ($prizes as $type => $label) {
        $stmt = $conn->prepare("
          SELECT * 
          FROM draws 
          WHERE draw_date = ? AND prize_type = ? 
          ORDER BY draw_time DESC 
          LIMIT 1
        ");
        $stmt->bind_param("ss", $today, $type);
        $stmt->execute();
        $result = $stmt->get_result();

        echo '<div class="prize">';
        echo '  <span class="prize-label">' . htmlspecialchars($label) . '</span>';

        if ($row = $result->fetch_assoc()) {
          $numbers = explode(',', $row['numbers']);
          echo '  <div class="balls">';
          foreach ($numbers as $num) {
            $num = trim($num);
            echo '    <div class="ball">' . htmlspecialchars($num) . '</div>';
          }
          echo '  </div>';
        } else {
          echo '  <em>Belum tersedia</em>';
        }

        echo '</div>';
      }
    ?>
    </div>
  </section>
</main>
   
    <script>
  function updateCountdown() {
    const now = new Date();

    // WIB offset (UTC+7)
    const wibOffset = 7 * 60;
    const utc = now.getTime() + (now.getTimezoneOffset() * 60000);
    const wibTime = new Date(utc + (wibOffset * 60000));

    // Target: hari ini jam 23:00 WIB
    const target = new Date(wibTime);
    target.setHours(23, 0, 0, 0);

    // Jika sudah lewat jam 23:00, target ke besok
    if (wibTime > target) {
      target.setDate(target.getDate() + 1);
    }

    const distance = target - wibTime;

    if (distance <= 0) {
      document.getElementById("countdown").innerHTML = "🎉 Waktu Hasil Akhir!";
      return;
    }

    const h = Math.floor((distance / (1000 * 60 * 60)) % 24);
    const m = Math.floor((distance / (1000 * 60)) % 60);
    const s = Math.floor((distance / 1000) % 60);

    const countdownText = `${h.toString().padStart(2, '0')}:${m.toString().padStart(2, '0')}:${s.toString().padStart(2, '0')}`;
    document.getElementById("countdown").innerHTML = countdownText;
  }

  setInterval(updateCountdown, 1000); // update setiap 1 detik
  updateCountdown(); // jalankan saat halaman pertama kali load
</script>
<script>
function animateBalls() {
  const balls = document.querySelectorAll(".ball");

  balls.forEach(ball => {
    const finalNumber = ball.textContent.trim();
    ball.textContent = '';
    ball.classList.add('spin');
    let count = 0;

    const animationSpeed = 60; // lebih cepat tapi smooth
    const totalShuffle = 25;   // lebih banyak shuffle

    const interval = setInterval(() => {
      ball.textContent = Math.floor(Math.random() * 10);
      count++;
      if (count >= totalShuffle) {
        clearInterval(interval);
        ball.textContent = finalNumber;
        ball.classList.remove('spin');
        ball.classList.add('pop'); // efek pop sesudah selesai
        setTimeout(() => ball.classList.remove('pop'), 400);
      }
    }, animationSpeed);
  });
}

window.addEventListener("load", animateBalls);
</script>
<script>
let lastResult = {prize1: '', prize2: '', prize3: ''};

function loadPrize() {
  fetch('get_prize.php')
    .then(res => res.json())
    .then(data => {
      data.forEach(item => {
        const id = 'prize' + item.prize;
        const el = document.getElementById(id);
        if (el && el.innerText !== item.result) {
          el.innerText = item.result;
          showNotification("🎉 Prize " + item.prize + " baru diumumkan: " + item.result);
        }
        lastResult[id] = item.result;
      });
    });
}

function showNotification(msg) {
  const toast = document.createElement("div");
  toast.className = "notif-toast";
  toast.innerText = msg;
  document.body.appendChild(toast);
  setTimeout(() => toast.remove(), 3000);
}
</script>
<?php include 'admin/includes/footer.php'; ?>
  </body>
</html>