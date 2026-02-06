<?php
include 'db.php';

$result = mysqli_query($conn, "SELECT UPPER(name) AS upper_name FROM students");

echo "<h2>UPPER() Function</h2>";

while ($row = mysqli_fetch_assoc($result)) {
    echo $row['upper_name'] . "<br>";
}

echo "<br><a href='index.php'>Back to Index</a>";
?>
