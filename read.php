<?php
require "config.php";

$sql = "SELECT students.id, students.name, class.class_name, student_password.password
        FROM students
        JOIN class ON students.class_id = class.id
        JOIN student_password ON students.id = student_password.student_id";

$result = mysqli_query($conn, $sql);

echo "<a href='create.php'>Add New Student</a><br><br>";

echo "<table border='1' cellpadding='5'>";
echo "<tr><th>Name</th><th>Class</th><th>Password</th><th>Actions</th></tr>";

while ($row = mysqli_fetch_assoc($result)) {
    echo "<tr>";
    echo "<td>".$row['name']."</td>";
    echo "<td>".$row['class_name']."</td>";
    echo "<td>".$row['password']."</td>";
    echo "<td>
            <a href='update.php?id=".$row['id']."'>Edit</a> | 
            <a href='delete.php?id=".$row['id']."'>Delete</a>
          </td>";
    echo "</tr>";
}

echo "</table>";
?>