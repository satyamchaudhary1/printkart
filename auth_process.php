<?php
session_start();
require 'db_config.php';

if ($_SERVER["REQUEST_METHOD"] == "POST") {
    $mobile = $_POST['mobile'];
    $pass = $_POST['password'];

    try {
        $stmt = $conn->prepare("SELECT id, fullname, password FROM users WHERE mobile = ?");
        $stmt->bind_param("s", $mobile);
        $stmt->execute();
        $result = $stmt->get_result();

        if ($result->num_rows === 1) {
            $user = $result->fetch_assoc();
            
            if (password_verify($pass, $user['password'])) {
                $_SESSION['user_id'] = $user['id'];
                $_SESSION['user'] = $user['fullname'];
                header("Location: index.php");
                exit();
            } else {
                header("Location: login.php?error=wrong_password");
                exit();
            }
        } else {
            // Frontend error: User not registered
            header("Location: login.php?error=not_registered");
            exit();
        }
    } catch (Exception $e) {
        die("Database Error: " . $e->getMessage());
    }
}
?>