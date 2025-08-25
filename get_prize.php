<?php
include 'db.php'; // koneksi DB

$query = mysqli_query($conn, "SELECT * FROM prize_draw ORDER BY prize ASC");
$results = [];
while ($row = mysqli_fetch_assoc($query)) {
    $results[] = $row;
}
echo json_encode($results);
?>
