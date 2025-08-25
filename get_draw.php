<?php
include 'db.php';
$result = $conn->query("SELECT * FROM draws WHERE status='active' ORDER BY draw_time DESC LIMIT 1");
if ($row = $result->fetch_assoc()) {
    echo json_encode(['numbers' => $row['numbers']]);
} else {
    echo json_encode(['numbers' => '']);
}
