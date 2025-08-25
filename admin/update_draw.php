<?php
session_start();  // Tambahkan ini agar session bisa digunakan

include '../db.php';

if (!isset($_SESSION['admin'])) {
    header("Location: login.php");
    exit;
}

if (isset($_POST['id'])) {
    $id = $_POST['id'];
    $num1 = trim($_POST['num1']);
    $num2 = trim($_POST['num2']);
    $num3 = trim($_POST['num3']);
    $num4 = trim($_POST['num4']);
    $numbers = "$num1,$num2,$num3,$num4";

    $stmt = $conn->prepare("UPDATE draws SET numbers = ? WHERE id = ? AND status = 'pending'");
    $stmt->bind_param("si", $numbers, $id);
    if ($stmt->execute()) {
        echo "Berhasil diupdate.";
    } else {
        echo "Gagal update.";
    }
}
?>