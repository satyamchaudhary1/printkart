<?php
// 1. SESSION MANAGEMENT
if (session_status() === PHP_SESSION_NONE) {
    session_start();
}
include 'navbar.php'; // Ensure this file sets up $conn properly
// 2. LOGIN CHECK (Match this with your login.php session variable)
if (!isset($_SESSION['user_id'])) { 
    header("Location: login.php");
    exit();
}

// 3. DATABASE CONNECTION
$conn = mysqli_connect("localhost", "root", "", "luxury_printing");
if (!$conn) {
    die("Connection failed: " . mysqli_connect_error());
}

// 4. FETCH ORDERS
$user_id = $_SESSION['user_id'];
// Added COALESCE or default checks to prevent 'undefined index' errors
$orders_query = "SELECT * FROM orders WHERE user_id = $user_id ORDER BY id DESC";
$orders_result = mysqli_query($conn, $orders_query);
$orders = [];

if ($orders_result && mysqli_num_rows($orders_result) > 0) {
    while ($row = mysqli_fetch_assoc($orders_result)) {
        // Handle JSON decoding safely
        $row['items'] = json_decode($row['items'], true) ?? []; 
        // Ensure status has a default value if column is empty
        $row['status'] = $row['status'] ?? 'Pending'; 
        $orders[] = $row;
    }
}

// include 'navbar.php'; // Only uncomment if the file exists
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>My Orders - PrintKart</title>
    <script src="https://cdn.tailwindcss.com"></script>
    <script defer src="https://unpkg.com/alpinejs@3.x.x/dist/cdn.min.js"></script>
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/animate.css/4.1.1/animate.min.css"/>
    <style>
        [x-cloak] { display: none !important; }
        .no-scrollbar::-webkit-scrollbar { display: none; }
    </style>
</head>
<body class="bg-slate-50 font-sans text-slate-900">

<main class="max-w-5xl mx-auto px-4 py-8 md:py-16" x-data="{ showCancelModal: false, activeOrderId: null }">
    
    <!-- Header Section -->
    <div class="flex flex-col md:flex-row md:items-end justify-between mb-10 gap-6 animate__animated animate__fadeIn">
        <div>
            <h1 class="text-4xl md:text-5xl font-black tracking-tight italic">My Orders</h1>
            <p class="text-slate-500 mt-2 font-medium">Track, manage, and view your order history.</p>
        </div>
        <div class="flex items-center gap-3 bg-white p-2 pr-6 rounded-full border border-slate-200 shadow-sm w-fit">
            <div class="w-10 h-10 bg-blue-600 rounded-full flex items-center justify-center text-white shadow-lg shadow-blue-200">
                <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M16 11V7a4 4 0 00-8 0v4M5 9h14l1 12H4L5 9z"></path></svg>
            </div>
            <span class="text-sm font-bold uppercase tracking-widest text-slate-400">
                <?= count($orders) ?> Orders
            </span>
        </div>
    </div>

    <!-- Orders List -->
    <div class="grid gap-8">
        <?php if(!empty($orders)): ?>
            <?php foreach($orders as $index => $order): 
                // Status Logic
                $status = $order['status'];
                $statusConfig = [
                    'Pending'   => ['color' => 'bg-amber-100 text-amber-700 border-amber-200', 'progress' => '10%'],
                    'Accepted'  => ['color' => 'bg-blue-100 text-blue-700 border-blue-200', 'progress' => '40%'],
                    'Shipped'   => ['color' => 'bg-indigo-100 text-indigo-700 border-indigo-200', 'progress' => '75%'],
                    'Delivered' => ['color' => 'bg-emerald-100 text-emerald-700 border-emerald-200', 'progress' => '100%'],
                    'Cancelled' => ['color' => 'bg-rose-100 text-rose-700 border-rose-200', 'progress' => '0%']
                ];
                $current = $statusConfig[$status] ?? $statusConfig['Pending'];
            ?>
            <div class="bg-white rounded-[2.5rem] md:rounded-[3.5rem] border border-slate-100 shadow-sm overflow-hidden animate__animated animate__fadeInUp" style="animation-delay: <?= $index * 0.1 ?>s">
                
                <!-- Order Top Bar -->
                <div class="p-6 md:p-8 border-b border-slate-50 flex flex-wrap justify-between items-center gap-4 bg-slate-50/50">
                    <div class="flex items-center gap-4">
                        <span class="text-xs font-black text-slate-300 uppercase tracking-[0.2em]">Ref: PK-<?= $order['id'] ?></span>
                        <span class="px-4 py-1.5 rounded-full text-[10px] font-black border <?= $current['color'] ?> uppercase tracking-wider">
                            <?= $status ?>
                        </span>
                    </div>
                    
                    <?php if($status !== 'Cancelled' && $status !== 'Delivered'): ?>
                        <button @click="showCancelModal = true; activeOrderId = '<?= $order['id'] ?>'" 
                                class="text-rose-500 hover:bg-rose-50 px-4 py-2 rounded-2xl text-xs font-bold transition-all flex items-center gap-2 border border-transparent hover:border-rose-100">
                            <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M6 18L18 6M6 6l12 12"></path></svg>
                            Cancel
                        </button>
                    <?php endif; ?>
                </div>

                <!-- Items & Tracking -->
                <div class="p-6 md:p-10 grid md:grid-cols-2 gap-10">
                    <!-- Products -->
                    <div class="space-y-6">
                        <?php foreach($order['items'] as $item): ?>
                        <div class="flex items-center gap-4 group">
                            <div class="relative w-20 h-20 flex-shrink-0">
                                <img src="<?= strpos($item['image'], 'http') === 0 ? $item['image'] : 'uploads/' . $item['image'] ?>" class="w-full h-full object-cover rounded-[1.5rem] bg-slate-50 border border-slate-100 shadow-sm group-hover:scale-105 transition-transform">
                                <span class="absolute -top-2 -right-2 bg-slate-900 text-white w-6 h-6 rounded-full flex items-center justify-center text-[10px] font-bold border-2 border-white"><?= $item['qty'] ?></span>
                            </div>
                            <div>
                                <h4 class="font-bold text-slate-900 line-clamp-1"><?= $item['name'] ?></h4>
                                <p class="text-blue-600 font-black text-sm mt-1">₹<?= number_format($item['price']) ?></p>
                            </div>
                        </div>
                        <?php endforeach; ?>
                    </div>

                    <!-- Visual Progress -->
                    <div class="flex flex-col justify-center border-t md:border-t-0 md:border-l border-slate-50 pt-8 md:pt-0 md:pl-10">
                        <?php if($status === 'Cancelled'): ?>
                            <div class="bg-rose-50 p-6 rounded-3xl border border-rose-100">
                                <p class="text-rose-600 text-sm font-bold">Order Cancelled</p>
                                <p class="text-rose-400 text-xs mt-1 italic">Reason: <?= $order['cancel_reason'] ?? 'Not specified' ?></p>
                            </div>
                        <?php else: ?>
                            <div class="space-y-4">
                                <div class="flex justify-between items-end mb-2">
                                    <span class="text-[10px] font-black text-slate-400 uppercase tracking-widest">Delivery Status</span>
                                    <span class="text-sm font-bold text-slate-900"><?= $current['progress'] ?></span>
                                </div>
                                <div class="h-3 w-full bg-slate-100 rounded-full overflow-hidden p-1">
                                    <div class="h-full bg-blue-600 rounded-full transition-all duration-1000 shadow-sm shadow-blue-200" style="width: <?= $current['progress'] ?>"></div>
                                </div>
                                <div class="flex justify-between text-[9px] font-black text-slate-400 uppercase tracking-tighter">
                                    <span>Ordered</span>
                                    <span>Packed</span>
                                    <span>Shipped</span>
                                    <span class="<?= $status === 'Delivered' ? 'text-emerald-500' : '' ?>">Arrived</span>
                                </div>
                            </div>
                        <?php endif; ?>
                    </div>
                </div>
            </div>
            <?php endforeach; ?>
        <?php else: ?>
            <!-- Empty State -->
            <div class="bg-white rounded-[4rem] py-20 px-6 text-center border-2 border-dashed border-slate-200 animate__animated animate__fadeIn">
                <div class="w-24 h-24 bg-slate-50 rounded-full flex items-center justify-center mx-auto mb-6 text-slate-300">
                    <svg class="w-12 h-12" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M16 11V7a4 4 0 00-8 0v4M5 9h14l1 12H4L5 9z"></path></svg>
                </div>
                <h3 class="text-2xl font-black text-slate-900 italic">No orders found</h3>
                <p class="text-slate-500 mt-2 max-w-xs mx-auto">Looks like you haven't printed anything yet. Let's change that!</p>
                <a href="index.php" class="inline-block mt-8 px-10 py-4 bg-slate-900 text-white rounded-3xl font-black text-sm uppercase tracking-widest hover:bg-blue-600 hover:-translate-y-1 transition-all shadow-xl shadow-slate-200">Go Shopping</a>
            </div>
        <?php endif; ?>
    </div>

    <!-- RESPONSIVE CANCELLATION MODAL -->
    <div x-show="showCancelModal" 
         class="fixed inset-0 z-[100] flex items-end md:items-center justify-center p-0 md:p-6" 
         x-cloak>
        
        <!-- Backdrop -->
        <div x-show="showCancelModal" 
             x-transition:enter="ease-out duration-300" x-transition:enter-start="opacity-0" x-transition:enter-end="opacity-100"
             x-transition:leave="ease-in duration-200" x-transition:leave-start="opacity-100" x-transition:leave-end="opacity-0"
             @click="showCancelModal = false"
             class="fixed inset-0 bg-slate-900/40 backdrop-blur-md"></div>

        <!-- Content Card -->
        <div x-show="showCancelModal" 
             x-transition:enter="transition ease-out duration-300 transform" 
             x-transition:enter-start="translate-y-full md:translate-y-0 md:scale-90 md:opacity-0" 
             x-transition:enter-end="translate-y-0 md:scale-100 md:opacity-100"
             x-transition:leave="transition ease-in duration-200 transform" 
             x-transition:leave-start="translate-y-0 md:scale-100 md:opacity-100" 
             x-transition:leave-end="translate-y-full md:translate-y-0 md:scale-90 md:opacity-0"
             class="relative bg-white w-full max-w-lg rounded-t-[3rem] md:rounded-[4rem] shadow-2xl overflow-hidden shadow-blue-900/20">
            
            <div class="w-12 h-1.5 bg-slate-100 rounded-full mx-auto mt-4 md:hidden"></div>

            <div class="p-8 md:p-12">
                <h3 class="text-3xl font-black text-slate-900 italic tracking-tight">Cancel Order?</h3>
                <p class="text-slate-500 text-sm mt-2 font-medium mb-8">Tell us why you want to cancel this order.</p>

                <form action="cancel_order.php" method="POST">
                    <input type="hidden" name="order_id" :value="activeOrderId">
                    
                    <div class="space-y-3 mb-10">
                        <?php 
                        $reasons = ["Found a cheaper price", "Incorrect item/size", "Delivery taking too long", "Changed my mind"];
                        foreach($reasons as $r): ?>
                        <label class="flex items-center gap-4 p-5 rounded-[2rem] border border-slate-50 hover:bg-slate-50 cursor-pointer transition-all group active:scale-[0.98]">
                            <input type="radio" name="reason" value="<?= $r ?>" class="w-5 h-5 accent-slate-900" required>
                            <span class="text-sm font-bold text-slate-600 group-hover:text-slate-900"><?= $r ?></span>
                        </label>
                        <?php endforeach; ?>
                    </div>

                    <div class="flex flex-col-reverse md:flex-row gap-4">
                        <button type="button" @click="showCancelModal = false" class="w-full md:flex-1 py-5 font-bold text-slate-400 hover:text-slate-600">Close</button>
                        <button type="submit" class="w-full md:flex-[1.5] py-5 bg-rose-600 text-white rounded-[2rem] font-black text-xs uppercase tracking-widest shadow-lg shadow-rose-100 hover:bg-rose-700 active:scale-95 transition-all">Confirm Cancel</button>
                    </div>
                </form>
            </div>
        </div>
    </div>
</main>

  <footer class="bg-gray-900 text-white pt-20 pb-10 px-6 md:px-20">
        <div class="grid grid-cols-1 md:grid-cols-4 gap-12 border-b border-gray-800 pb-12">
            <div class="space-y-4">
                <div class="flex items-center gap-2">
                    <div class="bg-blue-600 p-2 rounded-lg font-bold">PK</div>
                    <span class="text-2xl font-extrabold">PrintKart</span>
                </div>
                <p class="text-gray-400 text-sm leading-relaxed">India's leading destination for premium custom printing. We bring your vision to reality.</p>
            </div>
            <div>
                <h4 class="font-bold mb-6">Explore</h4>
                <ul class="text-gray-400 space-y-3 text-sm">
                    <li><a href="#" class="hover:text-white transition">Business Cards</a></li>
                    <li><a href="#" class="hover:text-white transition">Marketing Materials</a></li>
                    <li><a href="#" class="hover:text-white transition">Personalized Gifts</a></li>
                </ul>
            </div>
            <div>
                <h4 class="font-bold mb-6">Support</h4>
                <ul class="text-gray-400 space-y-3 text-sm">
                    <li><a href="#" class="hover:text-white transition">Track Order</a></li>
                    <li><a href="#" class="hover:text-white transition">Shipping Policy</a></li>
                    <li><a href="#" class="hover:text-white transition">Contact Us</a></li>
                </ul>
            </div>
            <div>
                <h4 class="font-bold mb-6">Newsletter</h4>
                <div class="flex gap-2">
                    <input type="text" placeholder="Email address" class="bg-gray-800 border-none rounded-xl px-4 py-3 text-sm w-full focus:ring-2 focus:ring-blue-600">
                    <button class="bg-blue-600 p-3 rounded-xl hover:bg-blue-700 transition font-bold">Go</button>
                </div>
            </div>
        </div>
        <p class="text-center text-gray-500 text-xs mt-10">© 2026 PrintKart. Built with ❤️ for Satyam.</p>
    </footer>


</body>
</html>