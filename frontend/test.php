<?php
include 'db.php';
$r = $conn->query('SELECT * FROM Restaurants');
if ($r) {
    echo "Connected! Rows: " . $r->num_rows;
} else {
    echo "Query Error: " . $conn->error;
}
?>
