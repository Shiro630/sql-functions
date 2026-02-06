<?php
include 'db.php';

$result = mysqli_query($conn, "SELECT MAX(grade) AS highest FROM students");
$row = mysqli_fetch_assoc($result);

echo "<h2>MAX() Function</h2>";
echo "<p>Highest Grade: <strong>{$row['highest']}</strong></p>";
echo "<a href='index.php'>Back to Index</a>";
?>
