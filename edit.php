<?php
include "db.php";

$id = $_GET['id'];

$result = mysqli_query($conn, "SELECT * FROM students WHERE id=$id");
$row = mysqli_fetch_assoc($result);

if (isset($_POST['update'])) {
    $name = $_POST['full_name'];
    $course = $_POST['course'];
    $year = $_POST['year_level'];

    mysqli_query($conn, "UPDATE students SET
        full_name='$name',
        course='$course',
        year_level='$year'
        WHERE id=$id");

    header("Location: index.php");
}
?>

<!DOCTYPE html>
<html>
<head>
    <title>Edit Student</title>
    <link rel="stylesheet" href="style.css">
</head>
<body>

<div class="container">
    <h2>Edit Student</h2>

    <form method="POST">
        <input type="text" name="full_name" value="<?php echo $row['full_name']; ?>">
        <input type="text" name="course" value="<?php echo $row['course']; ?>">
        <input type="text" name="year_level" value="<?php echo $row['year_level']; ?>">
        <button type="submit" name="update">Update Student</button>
    </form>
</div>

</body>
</html>
