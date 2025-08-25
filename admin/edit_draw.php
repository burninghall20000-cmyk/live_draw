<?php
session_start();  // Tambahkan ini agar session bisa digunakan

include '../db.php';

if (!isset($_SESSION['admin'])) {
    header("Location: login.php");
    exit;
}


$id = $_GET['id'];
$stmt = $conn->prepare("SELECT * FROM draws WHERE id = ? AND status = 'pending'");
$stmt->bind_param("i", $id);
$stmt->execute();
$result = $stmt->get_result();

if ($row = $result->fetch_assoc()) {
    $numbers = explode(",", $row['numbers']);
    ?>
    <form method="post" action="update_draw.php">
        <input type="hidden" name="id" value="<?= $row['id'] ?>">
        <label>Angka 1: <input name="num1" value="<?= $numbers[0] ?>"></label><br>
        <label>Angka 2: <input name="num2" value="<?= $numbers[1] ?>"></label><br>
        <label>Angka 3: <input name="num3" value="<?= $numbers[2] ?>"></label><br>
        <label>Angka 4: <input name="num4" value="<?= $numbers[3] ?>"></label><br>
        <button type="submit">Simpan Perubahan</button>
    </form>
    <?php
} else {
    echo "Data tidak dapat diedit (sudah lewat 1 menit atau status bukan pending).";
}
?>
