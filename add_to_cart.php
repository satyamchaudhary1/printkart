<?php
session_start();
file_put_contents('debug.log', print_r($_POST, true), FILE_APPEND);
if (isset($_POST['product_id'])) {
    $id = (int)$_POST['product_id'];
    $name = $_POST['name'];
    $price = $_POST['price'];
    $image = $_POST['image'];

    $item = [
        'id' => $id,
        'name' => $name,
        'price' => $price,
        'image' => $image,
        'qty' => 1
    ];

    if (!isset($_SESSION['cart'])) { $_SESSION['cart'] = []; }

    // Check if already in cart
    $found = false;
    foreach ($_SESSION['cart'] as &$p) {
        if ($p['id'] == $id) {
            $p['qty']++;
            $found = true;
            break;
        }
    }

    if (!$found) { $_SESSION['cart'][] = $item; }
    session_write_close();
    header("Location: cart.php");
    exit();
}
?>