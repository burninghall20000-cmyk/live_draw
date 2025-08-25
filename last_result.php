<?php
error_reporting(E_ALL);
ini_set('display_errors', 1);
include 'admin/includes/db.php';
?>
<!DOCTYPE html>
<html>
<head>
  <meta charset="UTF-8">
  <title>Statistik Hasil - Hongkong Pools</title>
  <link href="https://fonts.googleapis.com/css2?family=Poppins:wght@400;600&display=swap" rel="stylesheet">
  <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">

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
      box-shadow: 0 2px 10px rgba(0,0,0,0.5);
      font-size: 28px;
      color: #ffcc00;
      font-weight: bold;
    }

    nav {
      background: #1a1a1a;
      box-shadow: inset 0 -1px 0 rgba(255,255,255,0.1);
      padding: 0 20px;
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
  padding: 15px 0;
}

.nav-container a {
  display: flex;
  align-items: center;
  gap: 8px;
  color: #fff;
  padding: 15px 25px;
  text-decoration: none;
  font-weight: 600;
  transition: background 0.3s;
}

.nav-container i {
  font-size: 16px;
}

.nav-container a:hover,
.nav-container a.active {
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

    h3 {
      color: #ffcc00;
      font-size: 28px;
      margin-bottom: 20px;
    }

    form {
      display: flex;
      justify-content: center;
      flex-wrap: wrap;
      gap: 10px;
      margin: 20px auto 30px;
    }
    input[type="text"], input[type="date"] {
      padding: 10px 16px;
      border-radius: 6px;
      border: none;
      font-size: 16px;
      width: 200px;
    }
    button, .reset-button {
      background: #ffcc00;
      color: #000;
      padding: 10px 20px;
      font-weight: bold;
      border-radius: 6px;
      cursor: pointer;
      border: none;
      text-decoration: none;
      transition: background 0.3s;
    }
    .reset-button {
      background: #666;
      color: #fff;
    }

    table {
      width: 100%;
      max-width: 960px;
      margin: auto;
      border-collapse: collapse;
      background: rgba(255, 255, 255, 0.05);
      color: #fff;
      box-shadow: 0 0 20px rgba(0,0,0,0.3);
      border-radius: 12px;
      overflow: hidden;
    }
    thead {
      background-color: rgba(0, 0, 0, 0.5);
      color: #ffcc00;
      font-size: 16px;
    }
    th, td {
      padding: 14px;
      text-align: center;
      border-bottom: 1px solid rgba(255,255,255,0.1);
    }

    .ball-container {
      display: flex;
      justify-content: center;
      gap: 8px;
      flex-wrap: wrap;
    }
    .ball {
      width: 50px;
      height: 50px;
      background: radial-gradient(circle at 30% 30%, #ffe, #ffcc00);
      color: #000;
      border-radius: 50%;
      font-weight: bold;
      font-size: 20px;
      display: flex;
      align-items: center;
      justify-content: center;
      box-shadow: 0 0 8px #ffcc00;
      transition: transform 0.2s;
    }
    .ball:hover {
      transform: scale(1.1);
    }

    .pagination {
      display: flex;
      justify-content: center;
      align-items: center;
      margin: 30px 0;
      gap: 8px;
      flex-wrap: wrap;
    }
    .pagination a {
      display: inline-block;
      padding: 8px 14px;
      background-color: rgba(255, 204, 0, 0.2);
      color: #ffcc00;
      font-weight: 600;
      border-radius: 6px;
      text-decoration: none;
      box-shadow: 0 0 6px rgba(255, 204, 0, 0.5);
      transition: background-color 0.3s, color 0.3s, transform 0.2s;
      user-select: none;
    }
    .pagination a:hover {
      background-color: #ffcc00;
      color: #000;
      transform: scale(1.1);
    }
    .pagination a.active,
    .pagination a[aria-current="page"] {
      background-color: #ffcc00;
      color: #000;
      font-weight: 700;
      cursor: default;
      box-shadow: 0 0 10px #ffcc00;
      transform: scale(1.15);
      pointer-events: none;
    }
    .pagination a.disabled {
      color: rgba(255, 204, 0, 0.4);
      background-color: transparent;
      cursor: default;
      box-shadow: none;
      pointer-events: none;
      transform: none;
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
  </style>
</head>
<body>

<header>
  Hongkong Pools - Statistik Hasil Undian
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
    <h3>10 Hasil Terakhir - PRIZE 1</h3>

    <form method="GET">
        <input type="text" name="period" placeholder="Masukkan Periode"
            value="<?= isset($_GET['period']) ? htmlspecialchars((string)$_GET['period']) : '' ?>">
        <input type="date" name="date"
            value="<?= isset($_GET['date']) ? htmlspecialchars((string)$_GET['date']) : '' ?>">
        <button type="submit">🔍 Filter</button>
        <a href="last_result.php" class="reset-button">🔁 Reset</a>
    </form>

    <div class="result-box">
    <?php
$period = isset($_GET['period']) ? trim($_GET['period']) : '';
$date = isset($_GET['date']) ? trim($_GET['date']) : '';
$page = isset($_GET['page']) && is_numeric($_GET['page']) ? (int)$_GET['page'] : 1;
$limit = 7;  // batas data per halaman
$offset = ($page - 1) * $limit;

// Query untuk menghitung total data sesuai filter
$sql_count = "SELECT COUNT(*) AS total FROM draws WHERE prize_type = 'prize1'";
if (!empty($period)) {
    $period_esc = $conn->real_escape_string($period);
    $sql_count .= " AND period = '$period_esc'";
}
if (!empty($date)) {
    $date_esc = $conn->real_escape_string($date);
    $sql_count .= " AND draw_date = '$date_esc'";
}

$count_result = $conn->query($sql_count);
$total_rows = 0;
if ($count_result) {
    $row = $count_result->fetch_assoc();
    $total_rows = (int)$row['total'];
}

$total_pages = ceil($total_rows / $limit);

// Query data utama dengan limit dan offset
$sql = "SELECT period, draw_date, numbers FROM draws WHERE prize_type = 'prize1'";
if (!empty($period)) {
    $sql .= " AND period = '$period_esc'";
}
if (!empty($date)) {
    $sql .= " AND draw_date = '$date_esc'";
}
$sql .= " ORDER BY draw_date DESC, draw_time DESC LIMIT $limit OFFSET $offset";

$result = $conn->query($sql);
?>

<?php if ($result && $result->num_rows > 0): ?>
<table>
    <thead>
        <tr>      
            <th>Date</th>
            <th>DAY</th>
            <th>Prize 1</th>
        </tr>
    </thead>
    <tbody>
        <?php while ($row = $result->fetch_assoc()):
            $date_val = date('d-m-Y', strtotime((string)($row['draw_date'] ?? '')));
            $day_val = date('l', strtotime((string)($row['draw_date'] ?? '')));
            $numbers = !empty($row['numbers']) ? explode(',', $row['numbers']) : [];
        ?>
        <tr>
            <td><?= $date_val ?></td>
            <td><?= $day_val ?></td>
            <td>
                <div class="ball-container">
                    <?php foreach ($numbers as $num): ?>
                        <div class="ball"><?= htmlspecialchars(trim((string)$num)) ?></div>
                    <?php endforeach; ?>
                </div>
            </td>
        </tr>
        <?php endwhile; ?>
    </tbody>
</table>
</div>

<!-- Pagination -->
<div class="pagination">
<div style="margin: 30px 0; text-align:center;">
</tbody>
</table>
</div>
<!-- Pagination -->
<div class="pagination">
<div style="margin: 30px 0; text-align:center;">
    <?php
    // Limit pagination links to 7 max
    $max_links = 7;
    $start = max(1, $page - intval($max_links / 2));
    $end = min($total_pages, $start + $max_links - 1);
    if ($end - $start + 1 < $max_links) {
        $start = max(1, $end - $max_links + 1);
    }
    $base_url = strtok($_SERVER["REQUEST_URI"], '?');
    parse_str($_SERVER['QUERY_STRING'], $query_params);
    // Previous link
    if ($page > 1) {
        $query_params['page'] = $page - 1;
        echo '<a href="' . $base_url . '?' . http_build_query($query_params) . '" style="margin-right:10px;">&laquo; Prev</a>';
    }
    // Page links
    for ($i = $start; $i <= $end; $i++) {
        $query_params['page'] = $i;
        $active_style = $i === $page ? 'font-weight:bold; color:#ffcc00;' : '';
        echo '<a href="' . $base_url . '?' . http_build_query($query_params) . '" style="margin: 0 5px; ' . $active_style . '">' . $i . '</a>';
    }
    // Next link
    if ($page < $total_pages) {
        $query_params['page'] = $page + 1;
        echo '<a href="' . $base_url . '?' . http_build_query($query_params) . '" style="margin-left:10px;">Next &raquo;</a>';
    }
    ?>
</div> 
<?php else: ?>
    <p class="no-result">⚠️ Belum ada hasil Prize 1 tersedia.</p>
<?php endif; ?>
    </div>

    
</main>

<?php include 'admin/includes/footer.php'; ?>

</body>
</html>