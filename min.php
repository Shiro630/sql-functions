<?php
include 'db.php';

$result = mysqli_query($conn, "SELECT MIN(grade) AS lowest FROM students");
$row = mysqli_fetch_assoc($result);

echo "<h2>MIN() Function</h2>";
echo "<p>Lowest Grade: <strong>{$row['lowest']}</strong></p>";
echo "<a href='index.php'>Back to Index</a>";
?>
