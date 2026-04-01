<?php
require "config.php";

$sql = "SELECT students.name, class.class_name, student_password.password, subjects.subject_name
        FROM students
        JOIN class ON students.class_id = class.id
        JOIN student_password ON students.id = student_password.student_id
        JOIN student_subject ON students.id = student_subject.student_id
        JOIN subjects ON student_subject.subject_id = subjects.id";

$result = mysqli_query($conn, $sql);

echo "<h2>Full Student Info</h2>";

echo "<table border='1' cellpadding='10'>";
echo "<tr>
        <th>Name</th>
        <th>Class</th>
        <th>Password</th>
        <th>Subject</th>
      </tr>";

while($row = mysqli_fetch_assoc($result)){
    echo "<tr>";
    echo "<td>".$row['name']."</td>";
    echo "<td>".$row['class_name']."</td>";
    echo "<td>".$row['password']."</td>";
    echo "<td>".$row['subject_name']."</td>";
    echo "</tr>";
}

echo "</table>";
?>