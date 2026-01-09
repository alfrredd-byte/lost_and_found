<?php
include "db.php";

$item_name = $_POST['item_name'];
$description = $_POST['description'];

mysqli_query($conn, "INSERT INTO items (item_name, description) VALUES ('$item_name', '$description')");

header("Location: index.php");
?>
