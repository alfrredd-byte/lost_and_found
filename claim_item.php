<?php
include "db.php";

$owner_id = $_POST['owner_id'];
$found_item_id = $_POST['found_item_id'];
$claim_date = $_POST['claim_date'];

mysqli_query($conn, "INSERT INTO claims (owner_id, found_item_id, claim_date) VALUES ('$owner_id', '$found_item_id', '$claim_date')");

header("Location: index.php");
?>
