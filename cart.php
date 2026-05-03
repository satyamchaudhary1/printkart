<?php
// 1. Session Initialization
if (session_status() === PHP_SESSION_NONE) {
    session_start();
}

// 2. Logic to Update Quantity (Ajax or Direct)
if (isset($_GET['update_qty']) && isset($_GET['id'])) {
    $target_id = $_GET['id'];
    $new_qty = (int)$_GET['update_qty'];

    if ($new_qty > 0) {
        foreach ($_SESSION['cart'] as &$item) {
            if ($item['id'] == $target_id) {
                $item['qty'] = $new_qty;
                break;
            }
        }
    }
    header("Location: cart.php");
    exit();
}

// 3. Remove Item Logic
if (isset($_GET['remove'])) {
    $remove_id = $_GET['remove'];
    foreach ($_SESSION['cart'] as $key => $item) {
        if ($item['id'] == $remove_id) {
            unset($_SESSION['cart'][$key]);
            $_SESSION['cart'] = array_values($_SESSION['cart']);
            break;
        }
    }
    header("Location: cart.php");
    exit();
}

$total = 0;
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Your Cart - PrintKart</title>
    <script src="https://cdn.tailwindcss.com"></script>
    <script defer src="https://unpkg.com/alpinejs@3.x.x/dist/cdn.min.js"></script>
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/animate.css/4.1.1/animate.min.css"/>
    <style>
        [x-cloak] { display: none !important; }
    </style>
</head>
<body class="bg-slate-50 font-sans text-gray-900">

    <?php include 'navbar.php'; ?>

    <main class="max-w-7xl mx-auto px-4 py-8 md:py-12">
        <!-- Header -->
        <div class="flex flex-col md:flex-row justify-between items-center mb-10 gap-4">
            <div class="text-center md:text-left">
                <h1 class="text-3xl md:text-4xl font-black text-gray-900 tracking-tight">Shopping Cart</h1>
                <p class="text-gray-500 font-medium italic">Premium quality prints ready for checkout.</p>
            </div>
            <a href="products.php" class="bg-white px-6 py-3 rounded-2xl text-blue-700 font-bold border border-blue-50 shadow-sm hover:bg-blue-50 transition-all flex items-center gap-2">
                <svg class="h-5 w-5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M10 19l-7-7m0 0l7-7m-7 7h18" /></svg>
                Continue Shopping
            </a>
        </div>

        <?php if (!empty($_SESSION['cart'])): ?>
            <div class="grid lg:grid-cols-3 gap-8 md:gap-12">
                
                <!-- ITEMS COLUMN -->
                <div class="lg:col-span-2 space-y-6">
                    <?php foreach ($_SESSION['cart'] as $item): 
                        $subtotal = $item['price'] * $item['qty'];
                        $total += $subtotal;
                    ?>
                        <div class="bg-white p-5 md:p-8 rounded-[2.5rem] shadow-sm border border-gray-100 flex flex-col md:flex-row items-center gap-6 animate__animated animate__fadeInUp">
                            
                            <!-- Product Image -->
                            <div class="w-28 h-28 md:w-36 md:h-36 flex-shrink-0 bg-slate-50 rounded-[2rem] overflow-hidden border border-slate-100">
                                <img src="<?= strpos($item['image'], 'http') === 0 ? htmlspecialchars($item['image']) : 'uploads/' . htmlspecialchars($item['image']) ?>" class="w-full h-full object-cover">
                            </div>

                            <!-- Product Info -->
                            <div class="flex-1 text-center md:text-left">
                                <h3 class="text-xl font-bold text-gray-900"><?= htmlspecialchars($item['name']) ?></h3>
                                <p class="text-blue-600 font-black text-lg mt-1">₹<?= number_format($item['price']) ?></p>
                                
                                <!-- QUANTITY SELECTOR (FLIPKART STYLE) -->
                                <div class="mt-4 flex items-center justify-center md:justify-start gap-3" x-data="{ qty: <?= $item['qty'] ?> }">
                                    <button @click="if(qty > 1) { qty--; window.location='cart.php?id=<?= $item['id'] ?>&update_qty=' + qty }" 
                                            class="w-10 h-10 rounded-full border border-gray-200 flex items-center justify-center hover:bg-gray-50 active:scale-90 transition-all">
                                        <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M20 12H4" /></svg>
                                    </button>
                                    
                                    <span class="w-12 text-center font-black text-lg text-gray-800" x-text="qty"></span>
                                    
                                    <button @click="qty++; window.location='cart.php?id=<?= $item['id'] ?>&update_qty=' + qty" 
                                            class="w-10 h-10 rounded-full border border-gray-200 flex items-center justify-center hover:bg-gray-50 active:scale-90 transition-all">
                                        <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 4v16m8-8H4" /></svg>
                                    </button>
                                </div>
                            </div>

                            <!-- Subtotal & Remove -->
                            <div class="md:text-right flex flex-col items-center md:items-end gap-3 w-full md:w-auto pt-4 md:pt-0 border-t md:border-0 border-slate-50">
                                <span class="text-sm font-bold text-gray-400 uppercase tracking-widest">Subtotal</span>
                                <span class="text-2xl font-black text-gray-900">₹<?= number_format($subtotal) ?></span>
                                <a href="cart.php?remove=<?= $item['id'] ?>" class="text-rose-500 hover:bg-rose-50 px-4 py-2 rounded-xl text-xs font-bold transition-all flex items-center gap-2 border border-transparent hover:border-rose-100 mt-2">
                                    Remove Item
                                </a>
                            </div>
                        </div>
                    <?php endforeach; ?>
                </div>

                <!-- SUMMARY COLUMN -->
                <div class="lg:col-span-1">
                    <div class="bg-white p-8 rounded-[3rem] shadow-xl shadow-blue-900/5 border border-blue-50 sticky top-10">
                        <h2 class="text-2xl font-black mb-6 italic">Price Details</h2>
                        
                        <div class="space-y-4 mb-8 text-sm md:text-base">
                            <div class="flex justify-between text-gray-500">
                                <span>Price (<?= count($_SESSION['cart']) ?> items)</span>
                                <span>₹<?= number_format($total) ?></span>
                            </div>
                            <div class="flex justify-between text-gray-500">
                                <span>Delivery Charges</span>
                                <span class="text-emerald-600 font-bold tracking-tight">FREE</span>
                            </div>
                            <div class="h-px bg-slate-100 my-4"></div>
                            <div class="flex justify-between items-end">
                                <span class="text-gray-900 font-black text-lg">Total Amount</span>
                                <span class="text-3xl font-black text-blue-700 tracking-tighter">₹<?= number_format($total) ?></span>
                            </div>
                        </div>

                        <a href="checkout.php" class="block w-full bg-slate-900 text-white text-center font-black py-5 rounded-[2rem] shadow-lg shadow-blue-100 hover:bg-blue-600 active:scale-[0.98] transition-all text-sm uppercase tracking-widest">
                            Place Order
                        </a>
                    </div>
                </div>

            </div>
        <?php else: ?>
            <div class="bg-white rounded-[4rem] border-2 border-dashed border-gray-100 py-32 text-center">
                <h2 class="text-3xl font-black text-gray-300 italic mb-8">Cart is Empty</h2>
                <a href="products.php" class="bg-blue-700 text-white px-12 py-4 rounded-3xl font-bold shadow-lg shadow-blue-200 hover:bg-blue-800 transition-all">Start Shopping</a>
            </div>
        <?php endif; ?>
    </main>

</body>
</html>