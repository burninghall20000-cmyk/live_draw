<?php include 'admin/includes/db.php'; ?>
<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <title>Hasil Undian Hongkong Pools</title>
    <link href="https://fonts.googleapis.com/css2?family=Poppins:wght@300;600&display=swap" rel="stylesheet">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.0/css/all.min.css">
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

main h2 {
  margin-bottom: 30px;
  font-size: 26px;
  color: #ffcc00;
  text-shadow: 0 0 10px #ffcc00aa;
}

form input[type="date"] {
  padding: 8px 14px;
  border-radius: 6px;
  border: 1px solid #888;
  background: #222;
  color: white;
  font-size: 14px;
  margin-right: 10px;
}

form button {
  padding: 8px 18px;
  background: #ffcc00;
  border: none;
  border-radius: 6px;
  font-weight: bold;
  cursor: pointer;
  color: black;
  transition: background 0.3s;
}

form button:hover {
  background: #e6b800;
}

table {
  width: 100%;
  max-width: 1000px;
  margin: 0 auto;
  border-collapse: collapse;
  background: rgba(0, 0, 0, 0.5);
  border-radius: 10px;
  overflow: hidden;
}

table th, table td {
  padding: 14px;
  border: 1px solid #444;
  text-align: center;
  font-size: 14px;
}

table th {
  background-color: rgba(0, 0, 0, 0.5);
    color: #ffcc00;
    font-size: 16px;
}

table tr:nth-child(even) {
  background: rgba(255, 255, 255, 0.05);
}

.balls {
  display: flex;
  justify-content: center;
  gap: 6px;
  flex-wrap: wrap;
}

.ball {
  width: 36px;
  height: 36px;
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

.pagination {
  text-align: center;
  margin: 30px 0;
}

.pagination a {
  display: inline-block;
  padding: 8px 14px;
  margin: 0 4px;
  border-radius: 5px;
  background: #2a2a2a;
  color: #fff;
  text-decoration: none;
  font-weight: bold;
  transition: all 0.3s;
}

.pagination a:hover {
  background: #ffcc00;
  color: #000;
}

.pagination a.active {
  background: #ffcc00;
  color: #000;
  pointer-events: none;
}

.pagination .ellipsis {
  display: inline-block;
  padding: 8px 10px;
  color: #ccc;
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
    <h2 class="hasil-lottery" style="text-align: center;">Daftar Hasil Lottery</h2>

    <form method="get" style="margin-bottom: 30px; text-align: center;">
        <input type="date" name="filter_date" value="<?= isset($_GET['filter_date']) ? htmlspecialchars($_GET['filter_date']) : '' ?>">
        <button type="submit">Filter</button>
    </form>

    <table class="table table-striped table-bordered text-center align-middle">
    <thead class="table-dark">
        <tr>
            <th>Tanggal</th>
            <th>Hari</th>
            <th>Prize 1</th>
            <th>Prize 2</th>
            <th>Prize 3</th>
        </tr>
    </thead>
    <tbody>
        <?php
        $limit = 7;
        $page = isset($_GET['page']) ? max(1, intval($_GET['page'])) : 1;
        $offset = ($page - 1) * $limit;

        // Filter tanggal jika ada
        $filter = "";
        if (!empty($_GET['filter_date'])) {
            $filterDate = $conn->real_escape_string($_GET['filter_date']);
            $filter = "WHERE draw_date = '$filterDate'";
        }

        // Hitung total halaman
        $countRes = $conn->query("SELECT COUNT(DISTINCT draw_date) AS total FROM draws $filter");
        $totalRows = $countRes->fetch_assoc()['total'];
        $totalPages = ceil($totalRows / $limit);

        // Ambil data draw
        $result = $conn->query("
            SELECT DISTINCT draw_date 
            FROM draws 
            $filter 
            ORDER BY draw_date DESC 
            LIMIT $limit OFFSET $offset
        ");

        while ($row = $result->fetch_assoc()):
            $draw_date = $row['draw_date'];

            if ($draw_date) {
                $timestamp = strtotime($draw_date);
                $formatted_date = date('d-m-Y', $timestamp);
                $day = date('l', $timestamp);
            } else {
                $formatted_date = '-';
                $day = '-';
            }
        ?>
        <tr>
            <td><?= $formatted_date ?></td>
            <td><?= $day ?></td>

            <?php
            foreach (['prize1', 'prize2', 'prize3'] as $type):
                $stmt = $conn->prepare("
                    SELECT numbers 
                    FROM draws 
                    WHERE draw_date = ? AND prize_type = ? 
                    ORDER BY draw_time DESC 
                    LIMIT 1
                ");
                $stmt->bind_param("ss", $draw_date, $type);
                $stmt->execute();
                $res2 = $stmt->get_result();

                if ($res2 && $res2->num_rows > 0):
                    $r = $res2->fetch_assoc();
                    $nums = explode(",", $r['numbers']);
                ?>
                <td>
                    <div class="balls d-flex justify-content-center flex-wrap gap-1">
                        <?php foreach ($nums as $n): ?>
                            <div class="ball"><?= trim($n) ?></div>
                        <?php endforeach; ?>
                    </div>
                </td>
                <?php else: ?>
                <td><em>-</em></td>
                <?php endif;

                $stmt->close();
            endforeach;
            ?>
        </tr>
        <?php endwhile; ?>
    </tbody>
</table>

    <div class="pagination">
        <?php
        $max_links = 7;
        $half = floor($max_links / 2);
        $baseUrl = '?';
        if (!empty($_GET['filter_date'])) {
            $baseUrl .= 'filter_date=' . urlencode($_GET['filter_date']) . '&';
        }

        if ($page > 1) echo '<a href="'.$baseUrl.'page='.($page - 1).'">&laquo;</a>';

        if ($totalPages <= $max_links) {
            $start = 1; $end = $totalPages;
        } elseif ($page <= $half + 1) {
            $start = 1; $end = $max_links;
        } elseif ($page >= $totalPages - $half) {
            $start = $totalPages - $max_links + 1; $end = $totalPages;
        } else {
            $start = $page - $half; $end = $page + $half;
        }

        if ($start > 1) {
            echo '<a href="'.$baseUrl.'page=1">1</a>';
            if ($start > 2) echo '<span class="ellipsis">...</span>';
        }

        for ($i = $start; $i <= $end; $i++) {
            $active = $i == $page ? ' class="active"' : '';
            echo "<a href='{$baseUrl}page=$i'$active>$i</a>";
        }

        if ($end < $totalPages) {
            if ($end < $totalPages - 1) echo '<span class="ellipsis">...</span>';
            echo '<a href="'.$baseUrl.'page='.$totalPages.'">'.$totalPages.'</a>';
        }

        if ($page < $totalPages) echo '<a href="'.$baseUrl.'page='.($page + 1).'">&raquo;</a>';
        ?>
    </div>
</main>
<?php include 'admin/includes/footer.php'; ?>
</body>
</html>