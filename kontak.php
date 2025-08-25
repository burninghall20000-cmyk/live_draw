<?php include 'admin/includes/db.php'; ?>
<!DOCTYPE html>
<html>
<head>
    <title>Kontak | Hongkong Pools</title>
    <link href="https://fonts.googleapis.com/css2?family=Poppins:wght@300;600&display=swap" rel="stylesheet">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.0/css/all.min.css">

    <style>
       body {
        font-family: 'Poppins', sans-serif;
        margin: 0;
        background: linear-gradient(to bottom right, #0f2027, #203a43, #2c5364);
        color: #fff;
        line-height: 1.6;
    }

    header {
        background: #111;
        padding: 30px 0;
        text-align: center;
        box-shadow: 0 2px 6px rgba(0,0,0,0.6);
    }

    header h1 {
        margin: 0;
        font-size: 38px;
        color: #ffcc00;
        letter-spacing: 1px;
    }

    nav {
        background: #1a1a1a;
        display: flex;
        justify-content: center;
        flex-wrap: wrap;
        box-shadow: 0 4px 10px rgba(0,0,0,0.5);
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
        color: #eee;
        padding: 16px 30px;
        text-decoration: none;
        font-weight: 600;
        transition: all 0.3s ease;
        font-size: 16px;
    }

    nav a:hover, nav a.active {
        background: #ffcc00;
        color: #000;
    }

    main {
        padding: 50px 20px;
        text-align: center;
        background-image: url('https://images.unsplash.com/photo-1506744038136-46273834b3fb?ixlib=rb-4.0.3&auto=format&fit=crop&w=1470&q=80');
        background-size: cover;
        background-position: center;
        position: relative;
        z-index: 0;
    }

    main::before {
        content: "";
        position: absolute;
        inset: 0;
        background: rgba(0, 0, 0, 0.55);
        backdrop-filter: blur(5px);
        z-index: -1;
    }

    .contact-container {
        display: flex;
        flex-wrap: wrap;
        gap: 30px;
        justify-content: center;
        max-width: 1200px;
        margin: auto;
    }

    .contact-box, .map-box {
        flex: 1 1 480px;
        background: rgba(255, 255, 255, 0.08);
        backdrop-filter: blur(10px);
        padding: 32px;
        border-radius: 18px;
        box-shadow: 0 10px 25px rgba(0,0,0,0.4);
        transition: transform 0.3s ease, box-shadow 0.3s ease;
    }

    .contact-box:hover, .map-box:hover {
        transform: translateY(-6px);
        box-shadow: 0 16px 40px rgba(255, 204, 0, 0.3);
    }

    .contact-box h2, .map-box h2 {
        color: #ffcc00;
        margin-bottom: 24px;
        font-size: 24px;
        letter-spacing: 0.5px;
    }

    label {
        display: block;
        margin-top: 18px;
        font-weight: 600;
        font-size: 15px;
    }

    input[type="text"],
    input[type="email"],
    textarea {
        width: 100%;
        padding: 14px;
        margin-top: 8px;
        border-radius: 10px;
        border: none;
        background: rgba(255, 255, 255, 0.12);
        color: #fff;
        font-size: 15px;
        transition: all 0.3s ease;
    }

    input::placeholder,
    textarea::placeholder {
        color: #ddd;
    }

    input:focus, textarea:focus {
        outline: none;
        background: rgba(255, 255, 255, 0.25);
        box-shadow: 0 0 10px #ffcc00, 0 0 4px #ffcc00 inset;
    }

    button {
        margin-top: 25px;
        width: 100%;
        padding: 16px;
        background-color: #ffcc00;
        color: #000;
        font-size: 18px;
        font-weight: bold;
        border: none;
        border-radius: 10px;
        cursor: pointer;
        transition: all 0.3s ease;
        box-shadow: 0 6px 15px rgba(255, 204, 0, 0.5);
    }

    button:hover {
        background-color: #e6b800;
        box-shadow: 0 10px 24px rgba(255, 204, 0, 0.6);
        transform: scale(1.02);
    }

    .map-iframe {
        width: 100%;
        height: 320px;
        border: 0;
        border-radius: 14px;
        box-shadow: 0 6px 18px rgba(0,0,0,0.4);
        transition: box-shadow 0.3s ease, transform 0.3s ease;
    }

    .map-iframe:hover {
        box-shadow: 0 10px 30px rgba(255, 204, 0, 0.5);
        transform: scale(1.01);
    }

    footer {
        background: #111;
        color: #aaa;
        text-align: center;
        padding: 20px;
        margin-top: 60px;
        font-size: 14px;
    }

    @media (max-width: 768px) {
        nav {
            flex-direction: column;
        }
        .contact-container {
            flex-direction: column;
            padding: 0 15px;
        }
    }
    </style>
</head>
<body>

<header>
    <h1>Hongkong Pools Live Draw</h1>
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
    <div class="contact-container">

        <!-- Kontak Form -->
        <div class="contact-box">
            <h2>Hubungi Kami</h2>
            <form method="POST" action="kirim_pesan.php">
                <label>Nama Lengkap</label>
                <input type="text" name="nama" required>

                <label>Email</label>
                <input type="email" name="email" required>

                <label>Pesan Anda</label>
                <textarea name="pesan" required></textarea>

                <button type="submit">Kirim Pesan</button>
            </form>
        </div>

        <!-- Google Map -->
        <div class="map-box">
            <h2>Lokasi Kantor Kami</h2>
            <iframe 
                class="map-iframe"
                src="https://www.google.com/maps/embed?pb=!1m18!1m12!1m3!1d3680.753776374124!2d114.19985021529114!3d22.32323988531064!2m3!1f0!2f0!3f0!3m2!1i1024!2i768!4f13.1!3m3!1m2!1s0x34040061a4897b1b%3A0x8f2f5bb62d178dd7!2sKowloon%20Bay!5e0!3m2!1sen!2shk!4v1624455889654!5m2!1sen!2shk" 
                allowfullscreen="" 
                loading="lazy">
            </iframe>
        </div>

    </div>
</main>

<?php include 'admin/includes/footer.php'; ?>

</body>
</html>
