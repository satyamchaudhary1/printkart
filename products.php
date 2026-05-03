<?php
// 1. Session and Database Initialization
if (session_status() === PHP_SESSION_NONE) {
    session_start();
}

// Database connection
$conn = mysqli_connect("localhost", "root", "", "luxury_printing");

if (!$conn) {
    die("Connection failed: " . mysqli_connect_error());
}

// 2. Filter & Search Logic
$category_filter = isset($_GET['cat']) ? mysqli_real_escape_string($conn, $_GET['cat']) : '';
$search_query = isset($_GET['search']) ? mysqli_real_escape_string($conn, $_GET['search']) : '';

// Constructing the WHERE clause dynamically
$conditions = [];
if ($category_filter) {
    $conditions[] = "category = '$category_filter'";
}
if ($search_query) {
    $conditions[] = "(name LIKE '%$search_query%' OR description LIKE '%$search_query%')";
}

$where_sql = !empty($conditions) ? "WHERE " . implode(" AND ", $conditions) : "";
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Our Products - PrintKart</title>
    <script src="https://cdn.tailwindcss.com"></script>
    <script defer src="https://unpkg.com/alpinejs@3.x.x/dist/cdn.min.js"></script>
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/animate.css/4.1.1/animate.min.css"/>
    <style>
        .line-clamp-2 {
            display: -webkit-box;
            -webkit-line-clamp: 2;
            -webkit-box-orient: vertical;  
            overflow: hidden;
        }
        [x-cloak] { display: none !important; }
    </style>
</head>
<body class="bg-slate-50 font-sans text-gray-900">

    <!-- NAVIGATION SECTION -->
    <?php include 'navbar.php'; ?>

    <main class="max-w-7xl mx-auto px-4 py-12">
        
        <!-- SEARCH BAR SECTION -->
        <div class="max-w-2xl mx-auto mb-12 animate__animated animate__fadeInDown">
            <form action="products.php" method="GET" class="relative group">
                <?php if($category_filter): ?>
                    <input type="hidden" name="cat" value="<?= htmlspecialchars($category_filter) ?>">
                <?php endif; ?>
                
                <input type="text" name="search" value="<?= htmlspecialchars($search_query) ?>" 
                       placeholder="Search for visiting cards, mugs, t-shirts..." 
                       class="w-full pl-14 pr-6 py-4 bg-white border border-gray-200 rounded-2xl shadow-sm focus:ring-4 focus:ring-blue-100 focus:border-blue-500 outline-none transition-all text-lg">
                <div class="absolute left-5 top-1/2 -translate-y-1/2 text-gray-400 group-focus-within:text-blue-600 transition-colors">
                    <svg xmlns="http://www.w3.org/2000/svg" class="h-6 w-6" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M21 21l-6-6m2-5a7 7 0 11-14 0 7 7 0 0114 0z" />
                    </svg>
                </div>
                <button type="submit" class="absolute right-3 top-1/2 -translate-y-1/2 bg-blue-700 text-white px-5 py-2 rounded-xl font-bold hover:bg-blue-800 transition-all">
                    Search
                </button>
            </form>
            <?php if($search_query): ?>
                <p class="mt-3 text-sm text-gray-500 px-2">Results for: <span class="font-bold text-blue-700">"<?= htmlspecialchars($search_query) ?>"</span> 
                <a href="products.php<?= $category_filter ? "?cat=".urlencode($category_filter) : "" ?>" class="ml-2 text-red-500 hover:underline">Clear Search</a></p>
            <?php endif; ?>
        </div>

        <div class="flex flex-col md:flex-row gap-8">
            <!-- SIDEBAR SECTION -->
            <aside class="w-full md:w-64 flex-shrink-0 animate__animated animate__fadeInLeft">
                <div class="bg-white rounded-3xl p-6 shadow-sm border border-gray-100 sticky top-24">
                    <h3 class="text-lg font-bold text-gray-900 mb-6 px-2 border-l-4 border-blue-600 pl-4">Categories</h3>
                    <ul class="space-y-2">
                        <li>
                            <a href="products.php" class="<?= $category_filter == '' ? 'bg-blue-600 text-white shadow-md shadow-blue-100' : 'text-gray-600 hover:bg-gray-50' ?> block px-4 py-3 rounded-xl font-medium transition">All Products</a>
                        </li>
                        <?php
                        $cat_sql = "SELECT * FROM categories";
                        $cat_res = mysqli_query($conn, $cat_sql);
                        if ($cat_res && mysqli_num_rows($cat_res) > 0):
                            while($cat = mysqli_fetch_assoc($cat_res)): 
                        ?>
                            <li>
                                <a href="products.php?cat=<?= urlencode($cat['name']) ?><?= $search_query ? "&search=".urlencode($search_query) : "" ?>" 
                                   class="<?= $category_filter == $cat['name'] ? 'bg-blue-600 text-white shadow-md shadow-blue-100' : 'text-gray-600 hover:bg-gray-50' ?> block px-4 py-3 rounded-xl font-medium transition">
                                    <?= htmlspecialchars($cat['name']) ?>
                                </a>
                            </li>
                        <?php endwhile; endif; ?>
                    </ul>
                </div>
            </aside>

            <!-- PRODUCT GRID AREA -->
            <div class="flex-1">
                <div class="mb-6 flex justify-between items-center px-2">
                    <?php
                    $count_query = "SELECT count(*) as total FROM products $where_sql";
                    $count_res = mysqli_query($conn, $count_query);
                    $total_products = ($count_res) ? mysqli_fetch_assoc($count_res)['total'] : 0;
                    ?>
                    <p class="text-gray-500 font-medium">Showing <span class="text-gray-900"><?= $total_products ?></span> items</p>
                </div>

                <div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-3 gap-8">
                    <?php
                    $sql = "SELECT * FROM products $where_sql ORDER BY id DESC";
                    $result = mysqli_query($conn, $sql);

                    if ($result && mysqli_num_rows($result) > 0):
                        $delay = 0.1;
                        while($p = mysqli_fetch_assoc($result)): 
                    ?>
                        <div class="group bg-white rounded-[2rem] overflow-hidden border border-gray-100 hover:shadow-2xl transition-all duration-500 animate__animated animate__fadeInUp" style="animation-delay: <?= $delay ?>s">
                            <div class="relative h-64 overflow-hidden bg-gray-50">
                                <a href="product-details.php?id=<?= $p['id'] ?>">
                                    <img src="<?= strpos($p['image'], 'http') === 0 ? htmlspecialchars($p['image']) : 'uploads/' . htmlspecialchars($p['image']) ?>" 
                                         class="w-full h-full object-cover group-hover:scale-110 transition-transform duration-700"
                                         alt="<?= htmlspecialchars($p['name']) ?>">
                                </a>
                            </div>

                            <div class="p-6">
                                <h3 class="text-xl font-bold text-gray-900 mb-2"><a href="product-details.php?id=<?= $p['id'] ?>" class="hover:text-blue-700 transition"><?= htmlspecialchars($p['name']) ?></a></h3>
                                <p class="text-gray-500 text-sm mb-6 line-clamp-2 leading-relaxed"><?= htmlspecialchars($p['description']) ?></p>

                                <div class="flex justify-between items-center">
                                    <span class="text-2xl font-black text-blue-700">₹<?= number_format($p['price']) ?></span>
                                    
                                    <!-- ADD TO CART FORM -->
                                    <form action="add_to_cart.php" method="POST">
                                        <input type="hidden" name="product_id" value="<?= $p['id'] ?>">
                                        <input type="hidden" name="name" value="<?= htmlspecialchars($p['name']) ?>">
                                        <input type="hidden" name="price" value="<?= $p['price'] ?>">
                                        <input type="hidden" name="image" value="<?= htmlspecialchars($p['image']) ?>">
                                        
                                        <button type="submit" class="bg-blue-700 hover:bg-blue-800 text-white font-bold px-5 py-2.5 rounded-xl transition-all shadow-lg shadow-blue-100 active:scale-95 flex items-center gap-2">
                                            <span>Add</span>
                                            <svg xmlns="http://www.w3.org/2000/svg" class="h-5 w-5" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                                              <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 4v16m8-8H4" />
                                            </svg>
                                        </button>
                                    </form>
                                </div>
                            </div>
                        </div>
                    <?php 
                        $delay += 0.05; 
                        endwhile; 
                    else: ?>
                        <div class="col-span-full py-24 text-center bg-white rounded-[3rem] border-2 border-dashed border-gray-100">
                            <h3 class="text-xl font-bold text-gray-900 mb-1">No Data Available</h3>
                            <p class="text-gray-400">We couldn't find matches for your request.</p>
                            <a href="products.php" class="mt-6 inline-block text-blue-600 font-bold hover:underline">View all products instead &rarr;</a>
                        </div>
                    <?php endif; ?>
                </div>
            </div>
        </div>
    </main>

    <!-- FOOTER SECTION -->
    <footer class="bg-gray-900 text-white pt-20 pb-10 px-6 md:px-20">
        <div class="grid grid-cols-1 md:grid-cols-4 gap-12 border-b border-gray-800 pb-12">
            <div class="space-y-4">
                <div class="flex items-center gap-2">
                    <div class="bg-blue-600 p-2 rounded-lg font-bold">PK</div>
                    <span class="text-2xl font-extrabold">PrintKart</span>
                </div>
                <p class="text-gray-400 text-sm leading-relaxed">India's leading destination for premium custom printing.</p>
            </div>
            <div>
                <h4 class="font-bold mb-6">Explore</h4>
                <ul class="text-gray-400 space-y-3 text-sm">
                    <li><a href="products.php" class="hover:text-white transition">Business Cards</a></li>
                    <li><a href="products.php" class="hover:text-white transition">Marketing Materials</a></li>
                </ul>
            </div>
            <div>
                <h4 class="font-bold mb-6">Support</h4>
                <ul class="text-gray-400 space-y-3 text-sm">
                    <li><a href="#" class="hover:text-white transition">Track Order</a></li>
                    <li><a href="#" class="hover:text-white transition">Contact Us</a></li>
                </ul>
            </div>
            <div>
                <h4 class="font-bold mb-6">Newsletter</h4>
                <div class="flex gap-2">
                    <input type="text" placeholder="Email" class="bg-gray-800 border-none rounded-xl px-4 py-3 text-sm w-full outline-none focus:ring-2 focus:ring-blue-600">
                    <button class="bg-blue-600 p-3 rounded-xl font-bold">Go</button>
                </div>
            </div>
        </div>
        <p class="text-center text-gray-500 text-xs mt-10">© 2026 PrintKart. Built for Satyam.</p>
    </footer>

    <?php mysqli_close($conn); ?>
</body>
</html>