<?php
require "config.php";
$id = $_GET['id'];

if(isset($_POST['submit'])){
    $name = $_POST['name'];
    $class_id = $_POST['class_id'];
    $password = password_hash($_POST['password'], PASSWORD_DEFAULT);

    mysqli_query($conn, "UPDATE students SET name='$name', class_id=$class_id WHERE id=$id");
    mysqli_query($conn, "UPDATE student_password SET password='$password' WHERE student_id=$id");

    header("Location: read.php");
}

$student = mysqli_fetch_assoc(mysqli_query($conn, "SELECT * FROM students WHERE id=$id"));
$student_pass = mysqli_fetch_assoc(mysqli_query($conn, "SELECT * FROM student_password WHERE student_id=$id"));
?>

<form method="post">
    Name: <input type="text" name="name" value="<?php echo $student['name']; ?>" required><br>
    Class: 
    <select name="class_id">
        <?php
        $classes = mysqli_query($conn, "SELECT * FROM class");
        while($c = mysqli_fetch_assoc($classes)){
            $selected = $c['id']==$student['class_id'] ? "selected" : "";
            echo "<option value='".$c['id']."' $selected>".$c['class_name']."</option>";
        }
        ?>
    </select><br>
    Password: <input type="password" name="password" required><br>
    <input type="submit" name="submit" value="Update Student">
</form>