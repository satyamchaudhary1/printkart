<?php
require 'db_config.php';

if ($_SERVER["REQUEST_METHOD"] == "POST") {
    $fullname = $_POST['fullname'];
    $mobile = $_POST['mobile'];
    $pass = $_POST['password'];

    $hashed_password = password_hash($pass, PASSWORD_DEFAULT);

    try {
        $check = $conn->prepare("SELECT mobile FROM users WHERE mobile = ?");
        $check->bind_param("s", $mobile);
        $check->execute();
        $result = $check->get_result();

        if ($result->num_rows > 0) {
            header("Location: signup.php?error=already_exists");
            exit();
        } else {
            $stmt = $conn->prepare("INSERT INTO users (fullname, mobile, password) VALUES (?, ?, ?)");
            $stmt->bind_param("sss", $fullname, $mobile, $hashed_password);
            
            if ($stmt->execute()) {
                // This triggers the "Thank You" popup in login.php
                header("Location: login.php?success=registered");
                exit();
            }
        }
    } catch (Exception $e) {
        die("Error: " . $e->getMessage());
    }
}
?>