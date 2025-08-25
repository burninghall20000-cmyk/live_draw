<?php include 'admin/includes/db.php'; ?>
<!DOCTYPE html>
<html>
<head>
    <title>Tentang Kami | Hongkong Pools</title>
<link href="https://fonts.googleapis.com/css2?family=Poppins:wght@400;600&display=swap" rel="stylesheet">
<link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
    <style>
        body {
            font-family: 'Poppins', sans-serif;
            margin: 0;
            background: linear-gradient(to bottom right, #0f2027, #203a43, #2c5364);
            color: #fff;
        }

        header {
            background: #111;
            padding: 30px 0;
            text-align: center;
        }

        header h1 {
            margin: 0;
            font-size: 36px;
            color: #ffcc00;
        }

        nav {
            background: #1a1a1a;
            display: flex;
            justify-content: center;
            box-shadow: 0 2px 8px rgba(0,0,0,0.5);
        }

        nav a {
            color: #eee;
            padding: 15px 25px;
            text-decoration: none;
            font-weight: bold;
            transition: all 0.3s ease;
        }

        nav a:hover, nav a.active {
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
        h2 {
            font-size: 28px;
            color: #ffcc00;
            margin-bottom: 40px;
        }

        table {
            width: 90%;
            max-width: 900px;
            margin: auto;
            border-collapse: collapse;
            border-radius: 12px;
            overflow: hidden;
            background-color: rgba(255, 255, 255, 0.1);
            backdrop-filter: blur(10px);
            box-shadow: 0 8px 30px rgba(0,0,0,0.4);
        }

        th, td {
            padding: 14px;
            text-align: center;
            font-size: 14px;
            color: #fff;
        }

        th {
            background-color: rgba(0,0,0,0.5);
            color: #ffcc00;
            font-size: 16px;
        }

        tr:nth-child(even) {
            background-color: rgba(255, 255, 255, 0.05);
        }
        em {
            color: #ccc;
        }

        @media screen and (max-width: 768px) {
            nav {
                flex-direction: column;
                align-items: center;
            }
            .balls {
                gap: 4px;
            }
        }
        footer {
            background: #111;
            padding: 60px 20px;
            color: #ccc;
        }
        footer .container {
            max-width: 1200px;
            margin: auto;
            display: flex;
            flex-wrap: wrap;
            gap: 40px;
            justify-content: space-between;
        }
        footer h4 {
            color: #ffcc00;
            margin-bottom: 15px;
        }
        footer p, footer a {
            font-size: 14px;
            line-height: 1.6;
            color: #ccc;
        }
        footer a {
            text-decoration: underline;
            color: #ffcc00;
        }
        footer a:hover {
            color: white;
        }
        .copyright {
            text-align: center;
            background: #000;
            padding: 20px;
            font-size: 14px;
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
    </style>
</head>
<body>

<header>
    <h1>About Us</h1>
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
<div class="background-wrapper">
    <div class="about-container">
        <h2>Tentang Hongkong Pools</h2>
        <p>
            <span class="highlight">Hongkong Pools</span> adalah situs resmi yang menyajikan <strong>live draw HK tercepat dan paling akurat</strong> setiap hari. Kami berkomitmen memberikan informasi hasil undian langsung dan terpercaya bagi para pengunjung setia kami.
        </p>
        <p>
            Berdiri sejak tahun <strong>2000</strong>, kami telah melayani ribuan pengguna yang mempercayakan informasi togel Hongkong secara real-time melalui sistem yang <span class="highlight">otomatis, aman, dan transparan</span>.
        </p>
        <p>
            Kami terus meningkatkan teknologi dan kualitas layanan agar Anda bisa mengakses <strong>hasil result HK hari ini</strong> dengan mudah dan cepat di berbagai perangkat.
        </p>
        <p>
            Untuk kritik, saran, atau kerja sama, silakan kunjungi halaman <a href="kontak.php" style="color: #ffcc00;">Kontak Kami</a>.
        </p>
    </div>
</div>
</main>

<?php include 'admin/includes/footer.php'; ?>
</body>
</html>
