<?php
// Database connection
$conn = mysqli_connect("localhost", "root", "", "luxury_printing");

if (!$conn) {
    die("Connection failed: " . mysqli_connect_error());
}
session_start();

$product_id = $_GET['id'] ?? 1; // Default to 1 if no ID is passed
$sql = "SELECT * FROM products WHERE id = $product_id";
$result = mysqli_query($conn, $sql);
$product = mysqli_fetch_assoc($result);

if (!$product) {
    echo "Product not found.";
    exit;
}
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title><?= $product['name'] ?> - PrintLuxe</title>
    <script src="https://cdn.tailwindcss.com"></script>
    <script defer src="https://unpkg.com/alpinejs@3.x.x/dist/cdn.min.js"></script>
    <style>
        /* Image Zoom Effect */
        .zoom-container { overflow: hidden; border-radius: 1.5rem; }
        .zoom-container img { transition: transform 0.5s ease; cursor: zoom-in; }
        .zoom-container:hover img { transform: scale(1.5); }
    </style>
</head>
<body class="bg-gray-50">

    <?php include 'navbar.php'; ?>

    <main class="max-w-7xl mx-auto px-6 py-10">
        <!-- Back Link -->
        <a href="products.php" class="text-gray-500 hover:text-blue-700 mb-6 inline-block">← Back to Products</a>

        <div class="grid grid-cols-1 md:grid-cols-2 gap-12 items-start">
            
            <!-- Left: Product Image with Zoom -->
            <div class="zoom-container bg-white shadow-sm border border-gray-100">
                <img src="<?= strpos($product['image'], 'http') === 0 ? $product['image'] : 'uploads/' . $product['image'] ?>" alt="<?= $product['name'] ?>" class="w-full h-auto">
            </div>

            <!-- Right: Product Info -->
            <div class="space-y-6">
                <div>
                    <span class="bg-green-100 text-green-700 text-xs px-3 py-1 rounded-full font-bold">In Stock</span>
                    <span class="bg-blue-100 text-blue-700 text-xs px-3 py-1 rounded-full font-bold ml-2">Customizable</span>
                    <h1 class="text-4xl font-extrabold text-gray-900 mt-4"><?= $product['name'] ?></h1>
                    <p class="text-yellow-500 mt-2">★★★★★ <span class="text-gray-400 text-sm ml-2">(124 reviews)</span></p>
                </div>

                <p class="text-gray-600 leading-relaxed"><?= $product['description'] ?></p>

                <!-- Pricing Card -->
                <div class="bg-white p-8 rounded-3xl border border-gray-100 shadow-sm">
                    <div class="flex items-baseline space-x-2">
                        <span class="text-3xl font-black text-blue-700">₹<?= number_format($product['price'], 2) ?></span>
                        <span class="text-gray-400 text-sm">starting from</span>
                    </div>
                    
                    <div class="flex gap-4 mt-6">
                        <button onclick="showComingSoon()" class="flex-1 bg-blue-700 text-white font-bold py-4 rounded-xl hover:bg-blue-800 transition">
                            Customize Now
                        </button>
                        <!-- Reusing your Add to Cart Logic -->
                        <form action="add_to_cart.php" method="POST" class="flex-1">
                            <input type="hidden" name="product_id" value="<?= $product['id'] ?>">
                            <input type="hidden" name="name" value="<?= $product['name'] ?>">
                            <input type="hidden" name="price" value="<?= $product['price'] ?>">
                            <input type="hidden" name="image" value="<?= $product['image'] ?>">
                            <button type="submit" class="w-full border-2 border-gray-200 text-gray-800 font-bold py-4 rounded-xl hover:bg-gray-50 transition flex items-center justify-center gap-2">
                                🛒 Add to Cart
                            </button>
                        </form>
                    </div>
                </div>

                <!-- Features Grid -->
                <div class="bg-white p-6 rounded-3xl border border-gray-100 grid grid-cols-2 gap-4">
                    <div class="flex items-center text-sm text-gray-700">✅ Premium materials</div>
                    <div class="flex items-center text-sm text-gray-700">✅ Fast turnaround</div>
                    <div class="flex items-center text-sm text-gray-700">✅ Free assistance</div>
                    <div class="flex items-center text-sm text-gray-700">✅ Satisfaction guaranteed</div>
                </div>

                <!-- Help Box -->
                <div class="bg-gray-100 p-6 rounded-3xl">
                    <h4 class="font-bold text-gray-900">Need Help?</h4>
                    <p class="text-sm text-gray-500 mb-4">Our team is here to assist with bulk orders.</p>
                    <a href="about.php" class="bg-white text-gray-900 px-6 py-2 rounded-lg font-bold shadow-sm hover:bg-gray-50 transition">About Us</a>
                </div>
            </div>
        </div>

        <!-- Related Products Section -->
        <section class="mt-20">
            <h2 class="text-2xl font-bold mb-8">Related Products</h2>
            <div class="grid grid-cols-2 md:grid-cols-4 gap-6">
                <!-- Fetch other products from DB here using a loop -->
                <?php
                $rel_sql = "SELECT * FROM products WHERE id != $product_id LIMIT 4";
                $rel_res = mysqli_query($conn, $rel_sql);
                while($rel = mysqli_fetch_assoc($rel_res)): ?>
                    <a href="product-details.php?id=<?= $rel['id'] ?>" class="group">
                        <div class="bg-gray-100 h-48 rounded-2xl mb-3 overflow-hidden">
                            <img src="<?= strpos($rel['image'], 'http') === 0 ? $rel['image'] : 'uploads/' . $rel['image'] ?>" class="w-full h-full object-cover group-hover:scale-105 transition">
                        </div>
                        <h4 class="font-bold text-gray-800"><?= $rel['name'] ?></h4>
                        <p class="text-blue-700 font-bold">₹<?= $rel['price'] ?></p>
                    </a>
                <?php endwhile; ?>
            </div>
        </section>
    </main>

    <!-- Coming Soon Modal -->
    <div id="comingSoonModal" class="hidden fixed inset-0 bg-black/50 flex items-center justify-center z-50 p-4">
        <div class="bg-white rounded-3xl p-8 max-w-sm w-full text-center shadow-2xl">
            <h3 class="text-2xl font-bold mb-2">Customize Soon</h3>
            <p class="text-gray-500 mb-6">Customization options are coming soon. Stay tuned!</p>
            <button onclick="hideComingSoon()" class="w-full bg-blue-700 text-white py-3 rounded-xl font-bold">OK</button>
        </div>
    </div>

    <script>
        function showComingSoon() {
            document.getElementById('comingSoonModal').classList.remove('hidden');
        }
        function hideComingSoon() {
            document.getElementById('comingSoonModal').classList.add('hidden');
        }
    </script>
</body>
</html>