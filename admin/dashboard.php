<?php
include 'includes/db.php';
session_start();

// Cek login
if (!isset($_SESSION['admin'])) {
    header("Location: login.php");
    exit;
}

$adminName = $_SESSION['admin'];
$error = '';
$success = false;
$editData = null;
$editId = null;

date_default_timezone_set('Asia/Jakarta');
$nowDate = date('Y-m-d');
$nowTime = date('H:i');

// CSRF Token
if (!isset($_SESSION['csrf_token'])) {
    $_SESSION['csrf_token'] = bin2hex(random_bytes(32));
}

// Proses submit manual (tambah, edit, delete)
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    // Proses Delete
    if (isset($_POST['delete_id'], $_POST['csrf_token']) && hash_equals($_SESSION['csrf_token'], $_POST['csrf_token'])) {
        $deleteId = (int)$_POST['delete_id'];
        $stmt = $conn->prepare("DELETE FROM draws WHERE id = ?");
        $stmt->bind_param("i", $deleteId);
        if ($stmt->execute()) {
            $_SESSION['success'] = "Data berhasil dihapus.";
            header("Location: " . $_SERVER['PHP_SELF']);
            exit;
        } else {
            $error = "Gagal menghapus data.";
        }
        $stmt->close();
    }

    // Proses Tambah/Edit Manual
    if (isset($_POST['manual'], $_POST['csrf_token']) && hash_equals($_SESSION['csrf_token'], $_POST['csrf_token'])) {
        $draw_date = $_POST['draw_date'] ?? '';
        $draw_time = $_POST['draw_time'] ?? '';
        $prize_type = $_POST['prize_type'] ?? '';
        $num1 = trim($_POST['num1'] ?? '');
        $num2 = trim($_POST['num2'] ?? '');
        $num3 = trim($_POST['num3'] ?? '');
        $num4 = trim($_POST['num4'] ?? '');
        $numbers = "$num1,$num2,$num3,$num4";

        // Validasi angka
        foreach ([$num1, $num2, $num3, $num4] as $n) {
            if (!ctype_digit($n) || strlen($n) > 2 || strlen($n) === 0) {
                $error = "Setiap angka harus berupa angka 1–2 digit.";
                break;
            }
        }

        if (!$error) {
            if (!empty($_POST['id'])) {
                // Update data
                $id = (int)$_POST['id'];
                $stmt = $conn->prepare("UPDATE draws SET draw_date=?, draw_time=?, prize_type=?, numbers=? WHERE id=?");
                $stmt->bind_param("ssssi", $draw_date, $draw_time, $prize_type, $numbers, $id);
                if ($stmt->execute()) {
                    $_SESSION['success'] = "Data berhasil diupdate.";
                    header("Location: " . $_SERVER['PHP_SELF']);
                    exit;
                } else {
                    $error = "Gagal update data.";
                }
                $stmt->close();
            } else {
                // Cek apakah prize_type sudah ada untuk tanggal yang sama
                $stmtCheck = $conn->prepare("SELECT id FROM draws WHERE draw_date = ? AND prize_type = ?");
                $stmtCheck->bind_param("ss", $draw_date, $prize_type);
                $stmtCheck->execute();
                $stmtCheck->store_result();
                
                if ($stmtCheck->num_rows > 0) {
                    $error = "Prize ini sudah dikeluarkan untuk tanggal tersebut.";
                } else {
                    // Insert data baru
                    $stmt = $conn->prepare("INSERT INTO draws (draw_date, draw_time, prize_type, numbers, status) VALUES (?, ?, ?, ?, 'finished')");
                    $stmt->bind_param("ssss", $draw_date, $draw_time, $prize_type, $numbers);
                    if ($stmt->execute()) {
                        $_SESSION['success'] = "Data berhasil disimpan.";
                        header("Location: " . $_SERVER['PHP_SELF']);
                        exit;
                    } else {
                        $error = "Gagal menyimpan data.";
                    }
                    $stmt->close();
                }
                $stmtCheck->close();
            }
        }
    }
}

// Ambil data untuk edit
if (isset($_GET['edit_id'])) {
    $editId = (int)$_GET['edit_id'];
    $stmt = $conn->prepare("SELECT * FROM draws WHERE id = ?");
    $stmt->bind_param("i", $editId);
    $stmt->execute();
    $result = $stmt->get_result();
    if ($result->num_rows > 0) {
        $editData = $result->fetch_assoc();
    }
    $stmt->close();
}

// Filter pencarian dan tanggal
$searchDate = $_GET['search_date'] ?? '';
$search = trim($_GET['search'] ?? '');
$conditions = [];

if (!empty($searchDate)) {
    $safeDate = $conn->real_escape_string($searchDate);
    $conditions[] = "draw_date = '$safeDate'";
}
if (!empty($search)) {
    $safeSearch = $conn->real_escape_string($search);
    $conditions[] = "(prize_type LIKE '%$safeSearch%' OR numbers LIKE '%$safeSearch%')";
}

$whereClause = count($conditions) > 0 ? "WHERE " . implode(' AND ', $conditions) : '';

// Pagination
$limit = 10;
$page = isset($_GET['page']) && $_GET['page'] > 0 ? (int)$_GET['page'] : 1;
$offset = ($page - 1) * $limit;

// Hitung total data
$countRes = $conn->query("SELECT COUNT(*) as total FROM draws $whereClause");
$totalRows = $countRes->fetch_assoc()['total'] ?? 0;
$totalPages = ceil($totalRows / $limit);

// Ambil data berdasarkan halaman dan filter
$query = "SELECT * FROM draws $whereClause ORDER BY draw_date DESC, draw_time DESC LIMIT $limit OFFSET $offset";
$dataResult = $conn->query($query);

// Tampilkan notifikasi sukses dan error
if (isset($_SESSION['success'])) {
    $success = $_SESSION['success'];
    unset($_SESSION['success']);
}
?>
<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8" />
    <meta name="viewport" content="width=device-width, initial-scale=1.0" />
    <title>Dashboard Admin - Data Prize</title>
    <!-- Google Fonts: Poppins -->
    <link href="https://fonts.googleapis.com/css2?family=Poppins:wght@300;400;500;600;700&display=swap" rel="stylesheet" />
    <!-- CSS Styles -->
    <link rel="stylesheet" href="style.css" />
    <!-- Font Awesome -->
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css" />
    <!-- Animate.css -->
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/animate.css/4.1.1/animate.min.css" />
    <!-- SweetAlert2 -->
    <script src="https://cdn.jsdelivr.net/npm/sweetalert2@11"></script>
</head>
<body>
    <!-- Header -->
    <header class="header">
        <div class="title">
            <i class="fa fa-trophy"></i> Admin Dashboard - Data Prize Lottery
        </div>
        <a href="logout.php" class="logout" title="Logout">
            <i class="fa fa-sign-out-alt"></i> Logout (<?php echo htmlspecialchars($adminName); ?>)
        </a>
    </header>

    <div class="main-container">
        <!-- Sidebar Form Input/Edit -->
        <aside class="sidebar">
            <div class="sidebar-title">
                <i class="fa fa-edit"></i>
                <?php echo $editData ? "Edit Data Prize" : "Input Data Prize"; ?>
            </div>
            <div class="form-card">
                <?php if ($error): ?>
                    <div class="alert alert-error"><?php echo htmlspecialchars($error); ?></div>
                <?php elseif ($success): ?>
                    <div class="alert alert-success"><?php echo htmlspecialchars($success); ?></div>
                <?php endif; ?>

                <form method="POST" action="">
                    <input type="hidden" name="csrf_token" value="<?php echo $_SESSION['csrf_token']; ?>" />
                    <?php if ($editData): ?>
                        <input type="hidden" name="id" value="<?php echo $editData['id']; ?>" />
                    <?php endif; ?>

                    <div class="form-group">
                        <label for="draw_date">Tanggal Draw</label>
                        <input type="date" id="draw_date" name="draw_date" required
                            value="<?php echo htmlspecialchars($editData['draw_date'] ?? $nowDate); ?>"
                            class="form-control" />
                    </div>

                    <div class="form-group">
                        <label for="draw_time">Waktu Draw</label>
                        <input type="time" id="draw_time" name="draw_time" required
                            value="<?php echo htmlspecialchars($editData['draw_time'] ?? $nowTime); ?>"
                            class="form-control" />
                    </div>

                    <div class="form-group">
                        <label for="prize_type">Jenis Prize</label>
                        <select name="prize_type" id="prize_type" required class="form-control">
                            <?php
                            $types = ['prize1' => 'Prize 1', 'prize2' => 'Prize 2', 'prize3' => 'Prize 3'];
                            $selectedType = $editData['prize_type'] ?? '';
                            foreach ($types as $key => $label) {
                                $sel = $selectedType === $key ? 'selected' : '';
                                echo "<option value=\"$key\" $sel>$label</option>";
                            }
                            ?>
                        </select>
                    </div>

                    <div class="form-group">
                        <label>Nomor Prize (4 angka, tiap angka 1-2 digit)</label>
                        <div class="number-grid">
                            <?php
                            $nums = ['', '', '', ''];
                            if ($editData && !empty($editData['numbers'])) {
                                $nums = explode(',', $editData['numbers']);
                                while (count($nums) < 4) $nums[] = '';
                            }
                            for ($i = 0; $i < 4; $i++): ?>
                                <input type="text" name="num<?php echo $i + 1; ?>" maxlength="2" pattern="\d{1,2}" required
                                    value="<?php echo htmlspecialchars($nums[$i] ?? ''); ?>" />
                            <?php endfor; ?>
                        </div>
                    </div>

                    <button type="submit" name="manual" class="btn-submit">
                        <?php echo $editData ? "Update Data" : "Simpan Data"; ?>
                    </button>

                    <?php if ($editData): ?>
                        <button type="button" class="btn-cancel" onclick="window.location='dashboard.php'">Batal Edit</button>
                    <?php endif; ?>
                </form>
            </div>
        </aside>

        <!-- Content Timeline & Filter -->
        <section class="content">
            <!-- Filter Bar -->
            <form method="GET" class="filter-bar">
                <input type="date" name="search_date" value="<?php echo htmlspecialchars($searchDate); ?>" />
                <input type="text" name="search" placeholder="Cari prize_type atau angka..." value="<?php echo htmlspecialchars($search); ?>" />
                <button type="submit"><i class="fa fa-search"></i> Cari</button>
            </form>
          <div class="prize-grid">
                <?php
                $groupedData = [];
                while ($row = $dataResult->fetch_assoc()) {
                    $groupedData[$row['draw_date']][] = $row;
                }

                foreach ($groupedData as $date => $prizes):
                    usort($prizes, function ($a, $b) {
                        $order = ['prize1' => 1, 'prize2' => 2, 'prize3' => 3];
                        return $order[$a['prize_type']] <=> $order[$b['prize_type']];
                    });

                    $formattedDate = date('d F Y', strtotime($date));
                    $dayName = date('l', strtotime($date));
                ?>
                    <div class="date-card">
                        <div class="date-header">
                            <h3><?php echo $dayName . ', ' . $formattedDate; ?></h3>
                            <small><?php echo count($prizes); ?> prize(s)</small>
                        </div>
                        <div class="prize-list">
                            <?php foreach ($prizes as $prize): ?>
                                <div class="prize-box">
                                    <div class="prize-box-header">
                                        <strong><?php echo strtoupper(htmlspecialchars($prize['prize_type'])); ?></strong>
                                        <span class="draw-time"><?php echo htmlspecialchars($prize['draw_time']); ?></span>
                                    </div>
                                    <div class="prize-numbers">
                                        <?php
                                        $numbers = explode(',', $prize['numbers']);
                                        foreach ($numbers as $num): ?>
                                            <span class="num-pill"><?php echo htmlspecialchars((int)$num); ?></span>
                                        <?php endforeach; ?>
                                    </div>
                                    <div class="prize-actions">
                                        <a href="dashboard.php?edit_id=<?php echo $prize['id']; ?>" class="btn-mini btn-primary"><i class="fa fa-edit"></i></a>
                                        <form method="POST" action="" style="display:inline;" onsubmit="return confirm('Yakin ingin hapus data ini?');">
                                            <input type="hidden" name="delete_id" value="<?php echo $prize['id']; ?>" />
                                            <input type="hidden" name="csrf_token" value="<?php echo $_SESSION['csrf_token']; ?>" />
                                            <button type="submit" name="delete" class="btn-mini btn-danger"><i class="fa fa-trash-alt"></i></button>
                                        </form>
                                    </div>
                                </div>
                            <?php endforeach; ?>
                        </div>
                    </div>
                <?php endforeach; ?>
            </div>

            <!-- Prize Timeline -->
            <?php if ($totalRows > 0): ?>
                <div class="prize-timeline">
                    <?php
                    $groupedData = [];
                    while ($row = $dataResult->fetch_assoc()) {
                        $groupedData[$row['draw_date']][] = $row;
                    }

                    foreach ($groupedData as $date => $prizes):
                        usort($prizes, function ($a, $b) {
                            $order = ['prize1' => 1, 'prize2' => 2, 'prize3' => 3];
                            return $order[$a['prize_type']] <=> $order[$b['prize_type']];
                        });

                        $formattedDate = date('d F Y', strtotime($date));
                        $dayName = date('l', strtotime($date));
                    ?>
                        <div class="timeline-item">
                            <div class="timeline-header">
                                <div><?php echo $dayName; ?>, <?php echo $formattedDate; ?></div>
                                <div class="timeline-date"><?php echo count($prizes); ?> prize(s)</div>
                            </div>
                            <div class="timeline-body">
                                <?php foreach ($prizes as $prize): ?>
                                    <div class="prize-card">
                                        <div class="prize-title">
                                            <?php echo htmlspecialchars(strtoupper($prize['prize_type'])); ?>
                                            <span class="prize-time"><?php echo htmlspecialchars($prize['draw_time']); ?></span>
                                        </div>
                                        <div class="prize-numbers">
                                            <?php
                                            $numbers = explode(',', $prize['numbers']);
                                            foreach ($numbers as $num): ?>
                                                <div class="number-badge"><?php echo htmlspecialchars((int)$num); ?></div>
                                            <?php endforeach; ?>
                                        </div>
                                        <div class="prize-actions">
                                            <a href="dashboard.php?edit_id=<?php echo $prize['id']; ?>" class="btn-primary" title="Edit Data">
                                                <i class="fa fa-edit"></i> Edit
                                            </a>
                                            <form method="POST" action="" style="display:inline;" onsubmit="return confirm('Yakin ingin hapus data ini?');">
                                                <input type="hidden" name="delete_id" value="<?php echo $prize['id']; ?>" />
                                                <input type="hidden" name="csrf_token" value="<?php echo $_SESSION['csrf_token']; ?>" />
                                                <button type="submit" name="delete" class="btn-danger" title="Hapus Data">
                                                    <i class="fa fa-trash-alt"></i> Hapus
                                                </button>
                                            </form>
                                        </div>
                                    </div>
                                <?php endforeach; ?>
                            </div>
                        </div>
                    <?php endforeach; ?>
                </div>

                <!-- Pagination -->
                <div class="pagination">
                    <?php if ($page > 1): ?>
                        <a href="?page=<?php echo $page - 1; ?>&search_date=<?php echo urlencode($searchDate); ?>&search=<?php echo urlencode($search); ?>">&laquo; Prev</a>
                    <?php endif; ?>

                    <?php for ($p = 1; $p <= $totalPages; $p++): ?>
                        <?php if ($p == $page): ?>
                            <span class="active"><?php echo $p; ?></span>
                        <?php else: ?>
                            <a href="?page=<?php echo $p; ?>&search_date=<?php echo urlencode($searchDate); ?>&search=<?php echo urlencode($search); ?>"><?php echo $p; ?></a>
                        <?php endif; ?>
                    <?php endfor; ?>

                    <?php if ($page < $totalPages): ?>
                        <a href="?page=<?php echo $page + 1; ?>&search_date=<?php echo urlencode($searchDate); ?>&search=<?php echo urlencode($search); ?>">Next &raquo;</a>
                    <?php endif; ?>
                </div>
            <?php else: ?>
                <div class="no-data">Tidak ada data prize lottery yang ditemukan.</div>
            <?php endif; ?>
        </section>
    </div>

    <!-- Auto-scroll ke form jika sedang edit -->
    <script>
        const url = new URL(window.location.href);
        if (url.searchParams.has("edit_id")) {
            document.querySelector('.sidebar .sidebar-title').scrollIntoView({ behavior: 'smooth' });
        }
    </script>
</body>

</html>
