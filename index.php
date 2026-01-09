<?php include "db.php"; ?>
<!DOCTYPE html>
<html>
<head>
    <title>Lost & Found Management</title>
    <link rel="stylesheet" href="style.css">
    <script src="script.js"></script>
</head>
<body>

<h1>Lost & Found Management System</h1>

<h2>Add Owner</h2>
<form action="add_owner.php" method="POST" onsubmit="return validateForm()">
    <input type="text" name="full_name" placeholder="Full Name">
    <input type="text" name="contact" placeholder="Contact">
    <button type="submit">Add Owner</button>
</form>

<h2>Add Item</h2>
<form action="add_item.php" method="POST" onsubmit="return validateForm()">
    <input type="text" name="item_name" placeholder="Item Name">
    <input type="text" name="description" placeholder="Description">
    <button type="submit">Add Item</button>
</form>

<h2>Add Found Item</h2>
<form action="add_found.php" method="POST" onsubmit="return validateForm()">
    <select name="item_id">
        <option value="">Select Item</option>
        <?php
        $items = mysqli_query($conn, "SELECT * FROM items");
        while($row = mysqli_fetch_assoc($items)){
            echo "<option value='{$row['id']}'>{$row['item_name']}</option>";
        }
        ?>
    </select>
    <input type="text" name="location_found" placeholder="Location Found">
    <input type="date" name="date_found">
    <button type="submit">Add Found Item</button>
</form>

<h2>Claim Item</h2>
<form action="claim_item.php" method="POST" onsubmit="return validateForm()">
    <select name="owner_id">
        <option value="">Select Owner</option>
        <?php
        $owners = mysqli_query($conn, "SELECT * FROM owners");
        while($row = mysqli_fetch_assoc($owners)){
            echo "<option value='{$row['id']}'>{$row['full_name']}</option>";
        }
        ?>
    </select>
    <select name="found_item_id">
        <option value="">Select Found Item</option>
        <?php
        $found_items = mysqli_query($conn, "SELECT f.id, i.item_name FROM found_items f JOIN items i ON f.item_id=i.id");
        while($row = mysqli_fetch_assoc($found_items)){
            echo "<option value='{$row['id']}'>{$row['item_name']}</option>";
        }
        ?>
    </select>
    <input type="date" name="claim_date">
    <button type="submit">Claim Item</button>
</form>

<h2>Found Items</h2>
<table>
    <tr>
        <th>Item</th>
        <th>Location</th>
        <th>Date Found</th>
        <th>Action</th>
    </tr>
<?php
$query = "SELECT f.id, i.item_name, f.location_found, f.date_found
          FROM found_items f
          JOIN items i ON f.item_id = i.id";
$result = mysqli_query($conn, $query);
while($row = mysqli_fetch_assoc($result)){
    echo "<tr>
            <td>{$row['item_name']}</td>
            <td>{$row['location_found']}</td>
            <td>{$row['date_found']}</td>
            <td><a href='delete_found.php?id={$row['id']}'>Delete</a></td>
          </tr>";
}
?>
</table>

<h2>Claims</h2>
<table>
    <tr>
        <th>Owner</th>
        <th>Item</th>
        <th>Claim Date</th>
    </tr>
<?php
$query2 = "SELECT c.id, o.full_name AS owner, i.item_name, c.claim_date
           FROM claims c
           JOIN owners o ON c.owner_id = o.id
           JOIN found_items f ON c.found_item_id = f.id
           JOIN items i ON f.item_id = i.id";
$result2 = mysqli_query($conn, $query2);
while($row = mysqli_fetch_assoc($result2)){
    echo "<tr>
            <td>{$row['owner']}</td>
            <td>{$row['item_name']}</td>
            <td>{$row['claim_date']}</td>
          </tr>";
}
?>
</table>

</body>
</html>
