<?php
include "db.php";

$full_name = $_POST['full_name'];
$contact = $_POST['contact'];

mysqli_query($conn, "INSERT INTO owners (full_name, contact) VALUES ('$full_name', '$contact')");

header("Location: index.php");
?>
