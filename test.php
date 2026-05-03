<?php
$conn = mysqli_connect("localhost", "root", "", "luxury_printing");
if (!$conn) {
    die("Connection failed: " . mysqli_connect_error());
}
$result = mysqli_query($conn, "SELECT COUNT(*) as count FROM products");
$row = mysqli_fetch_assoc($result);
echo "Product count: " . $row['count'];
?>