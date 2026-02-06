<?php
include 'db.php';

$result = mysqli_query($conn, "SELECT AVG(grade) AS average FROM students");
$row = mysqli_fetch_assoc($result);

echo "<h2>AVG() Function</h2>";
echo "<p>Average Grade: <strong>" . round($row['average'], 2) . "</strong></p>";
echo "<a href='index.php'>Back to Index</a>";
?>
