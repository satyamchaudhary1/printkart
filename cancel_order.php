<?php
if (session_status() === PHP_SESSION_NONE) {
    session_start();
}

// Check if user is logged in
if (!isset($_SESSION['user'])) {
    die("Unauthorized access.");
}

// Database Connection
$conn = mysqli_connect("localhost", "root", "", "luxury_printing");

if ($_SERVER['REQUEST_METHOD'] == 'POST' && isset($_POST['order_id'])) {
    $order_id = (int)$_POST['order_id'];
    $reason = mysqli_real_escape_string($conn, $_POST['reason']);
    $user_id = $_SESSION['user_id'];
    
    // Update order status in database
    $sql = "UPDATE orders SET status='Cancelled', cancel_reason='$reason' WHERE id=$order_id AND user_id=$user_id";
    
    if (mysqli_query($conn, $sql)) {
        echo "<script>alert('Order Cancelled Successfully'); window.location='myorders.php';</script>";
    } else {
        echo "<script>alert('Error cancelling order'); window.location='myorders.php';</script>";
    }
}
?>