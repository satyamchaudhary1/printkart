<?php
// 1. Initialize session and check login
if (session_status() === PHP_SESSION_NONE) {
    session_start();
}

// Security Check: Redirect if not logged in
if (!isset($_SESSION['user'])) {
    echo "<script>alert('Please login to checkout'); window.location='login.php';</script>";
    exit();
}

// 2. Calculate Total if not already set (Safety Net)
$grand_total = 0;
if (isset($_SESSION['cart']) && !empty($_SESSION['cart'])) {
    foreach ($_SESSION['cart'] as $item) {
        $grand_total += ($item['price'] * $item['qty']);
    }
    $_SESSION['total_amount'] = $grand_total; // Store it for place_order.php
} else {
    // If cart is empty, send them back to products
    header("Location: products.php");
    exit();
}

include 'navbar.php';
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Checkout - PrintKart</title>
    <script src="https://cdn.tailwindcss.com"></script>
    <script defer src="https://unpkg.com/alpinejs@3.x.x/dist/cdn.min.js"></script>
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/animate.css/4.1.1/animate.min.css"/>
</head>
<body class="bg-slate-50 font-sans text-gray-900">

<main class="max-w-6xl mx-auto px-4 py-12">
    <div class="mb-10 animate__animated animate__fadeIn">
        <h1 class="text-4xl font-black tracking-tight">Checkout</h1>
        <p class="text-gray-500 mt-2 font-medium">Verify your details and finalize your order.</p>
    </div>
    
    <form action="place_order.php" method="POST" class="grid lg:grid-cols-3 gap-10">
        <!-- LEFT COLUMN: INPUTS -->
        <div class="lg:col-span-2 space-y-8 animate__animated animate__fadeInLeft">
            
            <!-- Delivery Info -->
            <div class="bg-white p-8 rounded-[2.5rem] shadow-sm border border-gray-100">
                <div class="flex items-center gap-4 mb-8">
                    <div class="bg-blue-600 text-white w-8 h-8 rounded-full flex items-center justify-center font-bold">1</div>
                    <h3 class="text-xl font-bold">Delivery Information</h3>
                </div>
                
                <div class="grid grid-cols-1 md:grid-cols-2 gap-6">
                    <!-- Pincode First for Auto-fill -->
                    <div>
                        <label class="text-xs font-bold text-gray-400 uppercase ml-2 mb-2 block">Pincode</label>
                        <input type="text" name="pincode" id="pincode" maxlength="6" placeholder="Enter 6-digit Pincode" 
                               onkeyup="fetchAddress(this.value)"
                               class="w-full p-4 bg-gray-50 rounded-2xl border border-gray-100 outline-none focus:ring-4 focus:ring-blue-50 focus:border-blue-500 transition-all font-bold" required>
                        <span id="pincode-loader" class="text-[10px] text-blue-600 ml-2 hidden">Fetching details...</span>
                    </div>

                    <div>
                        <label class="text-xs font-bold text-gray-400 uppercase ml-2 mb-2 block">City</label>
                        <input type="text" name="city" id="city" placeholder="City" 
                               class="w-full p-4 bg-gray-100 rounded-2xl border border-gray-100 outline-none cursor-not-allowed" readonly required>
                    </div>

                    <div class="md:col-span-2">
                        <label class="text-xs font-bold text-gray-400 uppercase ml-2 mb-2 block">Full Street Address</label>
                        <input type="text" name="address" placeholder="House No, Building, Area" 
                               class="w-full p-4 bg-gray-50 rounded-2xl border border-gray-100 outline-none focus:ring-4 focus:ring-blue-50 focus:border-blue-500 transition-all" required>
                    </div>

                    <div class="md:col-span-2">
                        <label class="text-xs font-bold text-gray-400 uppercase ml-2 mb-2 block">State (Auto-filled)</label>
                        <input type="text" name="state" id="state" placeholder="State" 
                               class="w-full p-4 bg-gray-100 rounded-2xl border border-gray-100 outline-none cursor-not-allowed" readonly required>
                    </div>
                </div>
            </div>

            <!-- Payment Method -->
            <div class="bg-white p-8 rounded-[2.5rem] shadow-sm border border-gray-100">
                <div class="flex items-center gap-4 mb-8">
                    <div class="bg-blue-600 text-white w-8 h-8 rounded-full flex items-center justify-center font-bold">2</div>
                    <h3 class="text-xl font-bold">Payment Method</h3>
                </div>

                <div class="space-y-4">
                    <label class="flex items-center gap-4 p-5 border-2 border-blue-600 bg-blue-50 rounded-3xl cursor-pointer transition-all shadow-md shadow-blue-100">
                        <input type="radio" name="pay" value="cod" checked class="w-5 h-5 accent-blue-700">
                        <div>
                            <span class="font-bold block text-blue-700">Cash on Delivery (COD)</span>
                            <span class="text-xs text-blue-600/70">Pay ₹<?= number_format($grand_total) ?> at your doorstep</span>
                        </div>
                    </label>
                    <p class="text-xs text-gray-400 ml-4 italic">* Online payments are currently under maintenance.</p>
                </div>
            </div>
        </div>

        <!-- RIGHT COLUMN: SUMMARY -->
        <div class="lg:col-span-1 animate__animated animate__fadeInRight">
            <div class="bg-white p-8 rounded-[2.5rem] shadow-xl shadow-blue-900/5 border border-blue-50 sticky top-24">
                <h3 class="text-xl font-bold mb-6">Order Summary</h3>
                
                <div class="space-y-4 mb-8">
                    <div class="flex justify-between text-gray-500">
                        <span>Items Total</span>
                        <span class="font-bold text-gray-900">₹<?= number_format($grand_total) ?></span>
                    </div>
                    <div class="flex justify-between text-gray-500">
                        <span>Delivery Fee</span>
                        <span class="text-green-600 font-bold">FREE</span>
                    </div>
                    <div class="border-t border-dashed border-gray-200 pt-4 flex justify-between items-center">
                        <span class="font-bold text-lg">Total Amount</span>
                        <span class="text-3xl font-black text-blue-700">₹<?= number_format($grand_total) ?></span>
                    </div>
                </div>

                <button type="submit" 
                        class="w-full bg-blue-700 text-white font-bold py-5 rounded-2xl shadow-lg shadow-blue-200 hover:bg-blue-800 hover:-translate-y-1 active:scale-95 transition-all text-lg flex items-center justify-center gap-3">
                    <span>Place Order Now</span>
                </button>
                
                <div class="mt-6 flex items-center justify-center gap-2 text-[10px] text-gray-400 font-bold uppercase tracking-widest">
                    <svg xmlns="http://www.w3.org/2000/svg" class="h-4 w-4" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 12l2 2 4-4m5.618-4.016A11.955 11.955 0 0112 2.944a11.955 11.955 0 01-8.618 3.04A12.02 12.02 0 003 9c0 5.591 3.824 10.29 9 11.622 5.176-1.332 9-6.03 9-11.622 0-1.042-.133-2.052-.382-3.016z" />
                    </svg>
                    100% Secure Checkout
                </div>
            </div>
        </div>
    </form>
</main>

<script>
    // PINCODE AUTO-FILL FUNCTION
    async function fetchAddress(pincode) {
        const cityInput = document.getElementById('city');
        const stateInput = document.getElementById('state');
        const loader = document.getElementById('pincode-loader');

        if (pincode.length === 6) {
            loader.classList.remove('hidden');
            try {
                const response = await fetch(`https://api.postalpincode.in/pincode/${pincode}`);
                const data = await response.json();

                if (data[0].Status === "Success") {
                    const details = data[0].PostOffice[0];
                    cityInput.value = details.District;
                    stateInput.value = details.State;
                    cityInput.classList.remove('bg-gray-100');
                    stateInput.classList.remove('bg-gray-100');
                } else {
                    alert("Invalid Pincode! Please check again.");
                    cityInput.value = "";
                    stateInput.value = "";
                }
            } catch (error) {
                console.error("Error fetching pincode:", error);
            } finally {
                loader.classList.add('hidden');
            }
        }
    }
</script>

</body>
</html>