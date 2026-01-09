<?php
include "db.php";

$item_id = $_POST['item_id'];
$location_found = $_POST['location_found'];
$date_found = $_POST['date_found'];

mysqli_query($conn, "INSERT INTO found_items (item_id, location_found, date_found) VALUES ('$item_id', '$location_found', '$date_found')");

header("Location: index.php");
?>
