<?php
include 'admin/includes/db.php';

if ($_SERVER['REQUEST_METHOD'] == 'POST') {
    $nama = htmlspecialchars($_POST['nama']);
    $email = htmlspecialchars($_POST['email']);
    $pesan = htmlspecialchars($_POST['pesan']);

    $stmt = $conn->prepare("INSERT INTO kontak (nama, email, pesan, tanggal) VALUES (?, ?, ?, NOW())");
    $stmt->bind_param("sss", $nama, $email, $pesan);
    $stmt->execute();

    echo "<script>alert('Pesan berhasil dikirim!'); window.location='kontak.php';</script>";
}
?>
