<?php
include 'db.php';
$result = mysqli_query($conn, "SELECT * FROM students");
?>

<!DOCTYPE html>
<html>
<head>
    <title>Documents</title>
    <style>
        table { border-collapse: collapse; width: 100%; }
        th, td { border: 1px solid black; padding: 8px; }
        th { background-color: #eee; }
        .btn {
            padding: 8px 12px;
            margin: 5px;
            background-color: #4CAF50;
            color: white;
            text-decoration: none;
            border-radius: 5px;
        }
    </style>
</head>
<body>

<h2>Students Table</h2>

<table>
<tr>
    <th>ID</th>
    <th>Name</th>
    <th>Age</th>
    <th>Grade</th>
    <th>Course</th>
</tr>

<?php while ($row = mysqli_fetch_assoc($result)) { ?>
<tr>
    <td><?= $row['id'] ?></td>
    <td><?= $row['name'] ?></td>
    <td><?= $row['age'] ?></td>
    <td><?= $row['grade'] ?></td>
    <td><?= $row['course'] ?></td>
</tr>
<?php } ?>

</table>

<h3>SQL Functions</h3>

<a class="btn" href="count.php">COUNT()</a>
<a class="btn" href="avg.php">AVG()</a>
<a class="btn" href="max.php">MAX()</a>
<a class="btn" href="min.php">MIN()</a>
<a class="btn" href="upper.php">UPPER()</a>

</body>
</html>
