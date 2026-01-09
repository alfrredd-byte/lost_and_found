<?php
include "db.php";

if(isset($_GET['id'])){
    $id = intval($_GET['id']); // ensure it's a number

    // Delete any claims linked to this found item
    mysqli_query($conn, "DELETE FROM claims WHERE found_item_id = $id");

    // Then delete the found item
    $delete = mysqli_query($conn, "DELETE FROM found_items WHERE id = $id");

    if($delete){
        header("Location: index.php?msg=deleted");
    } else {
        header("Location: index.php?msg=error");
    }
    exit();
} else {
    header("Location: index.php?msg=error");
    exit();
}
?>
