<?php
session_start();
include '../db.php';

if (!isset($_SESSION['admin'])) {
    header("Location: login.php");
    exit;
}

$success = false;
$error = '';

// Ubah status dari 'pending' ke 'finished' setelah 1 menit
$conn->query("UPDATE draws 
              SET status = 'finished' 
              WHERE status = 'pending' AND TIMESTAMPDIFF(SECOND, created_at, NOW()) >= 60");

if (isset($_POST['manual'])) {
    if (!isset($_POST['draw_date'], $_POST['draw_time'], $_POST['prize_type'])) {
        $error = "Data tanggal, waktu, dan jenis prize harus diisi.";
    } else {
        $draw_date = $_POST['draw_date'];
        $draw_time = $_POST['draw_time'];
        $prize_type = $_POST['prize_type'];

        $num1 = trim($_POST['num1']);
        $num2 = trim($_POST['num2']);
        $num3 = trim($_POST['num3']);
        $num4 = trim($_POST['num4']);

        foreach ([$num1, $num2, $num3, $num4] as $n) {
            if (!is_numeric($n) || strlen($n) > 1) {
                $error = "Setiap angka harus berupa angka minimal 1 digit";
                break;
            }
        }

        if (!$error) {
            $numbers = "$num1,$num2,$num3,$num4";

            $now = date('Y-m-d H:i:s');
            $stmt = $conn->prepare("INSERT INTO draws (draw_date, draw_time, prize_type, numbers, status, created_at)
                                    VALUES (?, ?, ?, ?, 'pending', ?)");

            if ($stmt) {
                $stmt->bind_param("sssss", $draw_date, $draw_time, $prize_type, $numbers, $now);
                $stmt->execute();

                if ($stmt->affected_rows > 0) {
                    $success = true;
                } else {
                    $error = "Gagal menyimpan data ke database.";
                }

                $stmt->close();
            } else {
                $error = "Gagal menyiapkan perintah database.";
            }
        }
    }
}
?>

<!DOCTYPE html>
<html>
<head>
    <title>Input Draw</title>
    <script src="https://cdn.jsdelivr.net/npm/sweetalert2@11"></script>
</head>
<body>

<script>
<?php if ($success): ?>
Swal.fire({
    icon: 'success',
    title: 'Berhasil!',
    text: 'Prize berhasil disimpan.',
    confirmButtonText: 'OK'
}).then(() => {
    window.location.href = 'dashboard.php';
});
<?php elseif (!empty($error)): ?>
Swal.fire({
    icon: 'error',
    title: 'Gagal!',
    text: <?= json_encode($error) ?>,
    confirmButtonText: 'Coba Lagi'
});
<?php endif; ?>
</script>

</body>
</html>
