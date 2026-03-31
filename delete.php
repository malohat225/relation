<?php
require "config.php";
$id = $_GET['id'];

mysqli_query($conn, "DELETE FROM student_password WHERE student_id=$id");
mysqli_query($conn, "DELETE FROM students WHERE id=$id");

header("Location: read.php");
?>