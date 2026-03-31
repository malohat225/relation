<?php
require "config.php";

if(isset($_POST['submit'])){
    $name = $_POST['name'];
    $class_id = $_POST['class_id'];
    $password = $_POST['password']; // plain text demo uchun

    // students qo'shish
    $sql1 = "INSERT INTO students (name, class_id) VALUES ('$name', $class_id)";
    if(mysqli_query($conn, $sql1)){
        $student_id = mysqli_insert_id($conn);
        // student_password qo'shish
        $sql2 = "INSERT INTO student_password (student_id, password) VALUES ($student_id, '$password')";
        mysqli_query($conn, $sql2);

        echo "Student qo'shildi! <a href='read.php'>Read Students</a>";
    } else {
        echo "Xatolik: " . mysqli_error($conn);
    }
}
?>

<form method="post">
    Name: <input type="text" name="name" required><br>
    Class: 
    <select name="class_id">
        <?php
        $classes = mysqli_query($conn, "SELECT * FROM class");
        while($c = mysqli_fetch_assoc($classes)){
            echo "<option value='".$c['id']."'>".$c['class_name']."</option>";
        }
        ?>
    </select><br>
    Password: <input type="text" name="password" required><br>
    <input type="submit" name="submit" value="Add Student">
</form>
