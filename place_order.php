<?php
if (session_status() === PHP_SESSION_NONE) {
    session_start();
}

// Database connection
$conn = mysqli_connect("localhost", "root", "", "luxury_printing");

if (!$conn) {
    die("Connection failed: " . mysqli_connect_error());
}

// 1. Check if user is logged in and cart isn't empty
if (!isset($_SESSION['user_id']) || empty($_SESSION['cart'])) {
    header("Location: index.php");
    exit();
}

// 2. Get user details
$user_id = $_SESSION['user_id'];
$user_query = "SELECT fullname, mobile FROM users WHERE id = $user_id";
$user_result = mysqli_query($conn, $user_query);

if (!$user_result) {
    die("Error fetching user: " . mysqli_error($conn));
}

$user = mysqli_fetch_assoc($user_result);

if (!$user) {
    die("User not found");
}

// 3. Prepare order data
$items = json_encode($_SESSION['cart']);
$total = isset($_SESSION['total_amount']) ? $_SESSION['total_amount'] : 0;
$pincode = mysqli_real_escape_string($conn, $_POST['pincode'] ?? '');
$city = mysqli_real_escape_string($conn, $_POST['city'] ?? '');
$address = mysqli_real_escape_string($conn, $_POST['address'] ?? '');
$state = mysqli_real_escape_string($conn, $_POST['state'] ?? '');
$payment_method = mysqli_real_escape_string($conn, $_POST['pay'] ?? 'cod');
$fullname = mysqli_real_escape_string($conn, $user['fullname']);
$mobile = mysqli_real_escape_string($conn, $user['mobile']);

// 4. Insert order into database
$insert_sql = "INSERT INTO orders (user_id, items, total, name, phone, address, pincode, city, state, payment_method) 
               VALUES ($user_id, '$items', $total, '$fullname', '$mobile', '$address', '$pincode', '$city', '$state', '$payment_method')";

if (mysqli_query($conn, $insert_sql)) {
    // Clear cart
    unset($_SESSION['cart']);
    unset($_SESSION['total_amount']);
} else {
    die("Error placing order: " . mysqli_error($conn));
}

mysqli_close($conn);
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Order Success - PrintKart</title>
    <script src="https://cdn.tailwindcss.com"></script>
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/animate.css/4.1.1/animate.min.css"/>
</head>
<body class="bg-slate-50 flex items-center justify-center min-h-screen p-4">

    <!-- SUCCESS POPUP CARD -->
    <div class="bg-white w-full max-w-md rounded-[3rem] shadow-2xl shadow-blue-900/10 overflow-hidden animate__animated animate__zoomIn animate__faster">
        
        <!-- Animated Icon Section -->
        <div class="bg-emerald-50 p-10 flex flex-col items-center text-center">
            <div class="relative">
                <!-- Outer Pulse Rings -->
                <div class="absolute inset-0 bg-emerald-200 rounded-full animate-ping opacity-20"></div>
                
                <div class="relative w-24 h-24 bg-white rounded-full shadow-sm flex items-center justify-center">
                    <svg xmlns="http://www.w3.org/2000/svg" class="h-12 w-12 text-emerald-500 animate__animated animate__bounceIn animate__delay-1s" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="3" d="M5 13l4 4L19 7" />
                    </svg>
                </div>
            </div>
            
            <h2 class="text-3xl font-black text-slate-900 mt-8 italic tracking-tight">Success!</h2>
            <p class="text-slate-500 font-medium mt-2">Your order has been placed successfully. Get ready for some premium prints!</p>
        </div>
        
        <!-- Action Buttons -->
        <div class="p-8 space-y-3">
            <a href="myorders.php" 
               class="block w-full py-5 bg-slate-900 text-white text-center rounded-2xl font-black text-xs uppercase tracking-widest hover:bg-blue-600 active:scale-95 transition-all shadow-xl shadow-slate-200">
                View My Orders
            </a>
            
            <a href="index.php" 
               class="block w-full py-5 bg-white text-slate-400 text-center rounded-2xl font-bold text-sm hover:text-slate-600 hover:bg-slate-50 transition-all">
                Continue Shopping
            </a>
        </div>

        <!-- Footer Decoration -->
        <div class="bg-slate-50 px-8 py-4 flex justify-center border-t border-slate-100">
            <div class="flex gap-1">
                <div class="w-1 h-1 rounded-full bg-slate-200"></div>
                <div class="w-1 h-1 rounded-full bg-slate-200"></div>
                <div class="w-1 h-1 rounded-full bg-slate-200"></div>
            </div>
        </div>
    </div>

</body>
</html>