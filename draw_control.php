<?php
include 'db.php';

if (isset($_POST['start'])) {
    $numbers = $_POST['numbers'];
    $stmt = $conn->prepare("INSERT INTO draws (draw_time, numbers, status) VALUES (NOW(), ?, 'active')");
    $stmt->bind_param("s", $numbers);
    $stmt->execute();
    echo "Draw started.";
}

if (isset($_POST['stop'])) {
    $conn->query("UPDATE draws SET status='finished' WHERE status='active'");
    echo "Draw stopped.";
}

if (isset($_POST['reset'])) {
    $conn->query("DELETE FROM draws WHERE status != 'finished'");
    echo "Draw reset.";
}
?>
<a href="./dashboard.php">Back</a>
