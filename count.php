<?php
include 'db.php';

$result = mysqli_query($conn, "SELECT COUNT(*) AS total FROM students");
$row = mysqli_fetch_assoc($result);

echo "<h2>COUNT() Function</h2>";
echo "<p>Total Students: <strong>{$row['total']}</strong></p>";
echo "<a href='index.php'>Back to Index</a>";
?>
