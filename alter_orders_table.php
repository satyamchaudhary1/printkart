<?php
$conn = mysqli_connect("localhost", "root", "", "luxury_printing");
if (!$conn) {
    die("Connection failed: " . mysqli_connect_error());
}

$sql = "ALTER TABLE orders ADD COLUMN cancel_reason TEXT";

if (mysqli_query($conn, $sql)) {
    echo "Column added successfully";
} else {
    echo "Error adding column: " . mysqli_error($conn);
}

mysqli_close($conn);
?>