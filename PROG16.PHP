<?php
// Connect to MySQL
$conn = new mysqli("localhost", "root", "");
if ($conn->connect_error) {
    die("Connection failed: " . $conn->connect_error);
}
// Create database
$conn->query("CREATE DATABASE IF NOT EXISTS college");
// Select database
$conn->select_db("college");
// Create table
$sql = "CREATE TABLE IF NOT EXISTS student (
    id INT PRIMARY KEY,
    name VARCHAR(30),
    mark INT
)";
$conn->query($sql);
// Insert student records
$sql = "INSERT IGNORE INTO student VALUES
(1, 'Anu', 85),
(2, 'Rahul', 90),
(3, 'Meera', 95),
(4,'Bisma',56),
(5,'Rasha',98),
(6,'Linsha',98)";
$conn->query($sql);
// Retrieve records
$sql = "SELECT * FROM student";
$result = $conn->query($sql);
?>
<!DOCTYPE html>
<html>
<head>
    <title>Student Details</title>
    <style>
        body {
            font-family: Arial;
            background-color: #F5EFE6;
            text-align: center;
            padding: 30px;
        }
        h2 {
            color: #493729;
            margin-bottom: 25px;
        }
        table {
            margin: auto;
            border-collapse: collapse;
            width: 60%;
            background-color: #FFFCF7;
        }
        th {
            background-color: #725744;
            color: white;
            padding: 12px;
        }
        td {
            padding: 10px;
            color: #493729;
        }
        tr:nth-child(even) {
            background-color: #F0E6D9;
        }
        tr:hover {
            background-color: #E5D5C2;
        }
    </style>
</head>
<body>
    <h2>Student Details</h2>
    <table border="1">
        <tr>
            <th>ID</th>
            <th>Name</th>
            <th>Mark</th>
        </tr>
        <?php
        while ($row = $result->fetch_assoc()) {
        ?>
        <tr>
            <td><?php echo $row['id']; ?></td>
            <td><?php echo $row['name']; ?></td>
            <td><?php echo $row['mark']; ?></td>
        </tr>
        <?php
        }
        ?>
    </table>
</body>
</html>
<?php
// Close connection
$conn->close();
?>
