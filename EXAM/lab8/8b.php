<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <title>Sort Student Records</title>
    <style>
        body { font-family: Arial, sans-serif; text-align: center; margin-top: 20px; }
        table { margin: auto; border-collapse: collapse; width: 80%; }
        th, td { padding: 10px; border: 1px solid #ddd; }
        th { background-color: #f4f4f4; }
    </style>
</head>
<body>
    <h1>Sorted Student Records</h1>
    <table>
        <tr>
            <th>ID</th>
            <th>Name</th>
            <th>Grade</th>
        </tr>
       <?php
$conn = new mysqli("localhost", "root", "", "students124");
$result = $conn->query("SELECT * FROM students124 ORDER BY name ASC");
foreach ($result as $row) {
    echo "<tr>
            <td>$row[id]</td>
            <td>$row[name]</td>
            <td>$row[grade]</td>
          </tr>";
}
$conn->close();
?>
    </table>
</body>
</html>





CREATE DATABASE students124;

USE students124;

CREATE TABLE students124 (
    id INT PRIMARY KEY,
    name VARCHAR(100),
    grade VARCHAR(10)
);

INSERT INTO students124 VALUES
(1, 'Rahul', 'A'),
(2, 'Manish', 'B'),
(3, 'Sneha', 'A+'),
(4, 'Arjun', 'C');