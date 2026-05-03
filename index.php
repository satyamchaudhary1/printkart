<?php
if (session_status() === PHP_SESSION_NONE) {
    session_start();
}

// Database connection for your luxury_printing project
$conn = mysqli_connect("localhost", "root", "", "luxury_printing");

if (!$conn) {
    die("Connection failed: " . mysqli_connect_error());
}
include 'navbar.php'; 
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <script src="https://cdn.tailwindcss.com"></script>
    <title>PrintKart | Premium Printing Services</title>
    <!-- Animate.css for entrance animations -->
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/animate.css/4.1.1/animate.min.css"/>
    <!-- Alpine.js for interactive components -->
    <script defer src="https://unpkg.com/alpinejs@3.x.x/dist/cdn.min.js"></script>
    <style>
        [x-cloak] { display: none !important; }
        .hover-card:hover { transform: translateY(-10px); }
    </style>
</head>


    <!-- Hero Section -->
    <section class="flex flex-col md:flex-row items-center px-6 md:px-20 py-12 md:py-24 bg-white overflow-hidden">
        <div class="md:w-1/2 space-y-6 animate__animated animate__fadeInLeft">
            <span class="inline-block bg-blue-100 text-blue-700 px-4 py-1 rounded-full text-xs font-bold uppercase tracking-wider">
                ✨ Premium Printing Services
            </span>
            <h1 class="text-4xl md:text-7xl font-extrabold text-gray-900 leading-tight">
                Bring Ideas to Life with <br>
                <span class="text-blue-700">Expert Printing</span>
            </h1>
            <p class="text-gray-500 text-lg md:pr-20">
                High-quality customized products delivered to your doorstep. From business cards to branded apparel.
            </p>
            <div class="flex flex-col sm:flex-row gap-4">
                <button class="bg-blue-700 text-white px-10 py-4 rounded-xl font-bold shadow-xl hover:bg-blue-800 transition transform hover:-translate-y-1">
                    <a href="products.php">Start Customizing</a>
                </button>
                <button class="border border-gray-300 px-10 py-4 rounded-xl font-bold hover:bg-gray-50 transition">
                     <a href="products.php">View Catalog </a>
                </button>
            </div>
        </div>
        
        <div class="md:w-1/2 flex justify-center mt-12 md:mt-0 animate__animated animate__zoomIn">
            <div class="relative">
                <div class="absolute -top-10 -left-10 w-72 h-72 bg-blue-400 rounded-full filter blur-[100px] opacity-20"></div>
                <img src="https://images.unsplash.com/photo-1718670013921-2f144aba173a?crop=entropy&cs=tinysrgb&fit=max&fm=jpg&ixid=M3w3Nzg4Nzd8MHwxfHNlYXJjaHwxfHxidXNpbmVzcyUyMGNhcmRzJTIwcHJpbnRpbmclMjBsdXh1cnl8ZW58MXx8fHwxNzc1NDcwNTU3fDA&ixlib=rb-4.1.0&q=80&w=1080" 
                     class="relative rounded-3xl shadow-2xl rotate-2 hover:rotate-0 transition-all duration-700 max-w-full" 
                     alt="Printing">
            </div>
        </div>
    </section>

    <!-- Categories Section -->
    <section class="py-20 px-6 md:px-10 bg-gray-50">
        <div class="text-center mb-12">
            <h2 class="text-3xl md:text-4xl font-bold text-gray-900">Explore Categories</h2>
            <div class="w-20 h-1 bg-blue-700 mx-auto mt-4 rounded-full"></div>
        </div>
        
        <div class="grid grid-cols-2 md:grid-cols-3 lg:grid-cols-6 gap-4 md:gap-6">
            <?php
            $categories = [
                ['name' => 'Visiting Cards', 'icon' => '📇'],
                ['name' => 'Banners', 'icon' => '🖼️'],
                ['name' => 'T-Shirts', 'icon' => '👕'],
                ['name' => 'Mugs', 'icon' => '☕'],
                ['name' => 'Stationery', 'icon' => '📄'],
                ['name' => 'Awards', 'icon' => '🏆']
            ];
            foreach ($categories as $cat): ?>
                <div class="p-8 bg-white border border-gray-100 rounded-3xl text-center hover:shadow-2xl transition-all duration-300 cursor-pointer hover-card">
                    <div class="text-4xl mb-4"><?= $cat['icon'] ?></div>
                    <h3 class="font-bold text-gray-800 text-sm"><?= $cat['name'] ?></h3>
                </div>
            <?php endforeach; ?>
        </div>
    </section>


<section class="py-16 px-10 bg-blue-50/50"> <div class="text-center mb-12"> <h2 class="text-4xl font-bold text-gray-900 mb-2">Why Choose PrintKart?</h2> <p class="text-gray-500">We combine premium quality with exceptional service</p> </div> <div class="grid md:grid-cols-4 gap-8"> <div class="bg-white p-8 rounded-2xl shadow-sm text-center"> <div class="w-12 h-12 bg-orange-100 text-orange-600 rounded-lg flex items-center justify-center mx-auto mb-4 text-2xl">✨</div> <h3 class="font-bold mb-2">High-Quality Prints</h3> <p class="text-gray-500 text-sm">Premium materials and advanced technology</p> </div> <div class="bg-white p-8 rounded-2xl shadow-sm text-center"> <div class="w-12 h-12 bg-blue-100 text-blue-600 rounded-lg flex items-center justify-center mx-auto mb-4 text-2xl">🚚</div> <h3 class="font-bold mb-2">Fast Delivery</h3> <p class="text-gray-500 text-sm">Quick turnaround times with nationwide shipping</p> </div> <div class="bg-white p-8 rounded-2xl shadow-sm text-center"> <div class="w-12 h-12 bg-purple-100 text-purple-600 rounded-lg flex items-center justify-center mx-auto mb-4 text-2xl">🎨</div> <h3 class="font-bold mb-2">Easy Customization</h3> <p class="text-gray-500 text-sm">Upload designs or use our templates</p> </div> <div class="bg-white p-8 rounded-2xl shadow-sm text-center"> <div class="w-12 h-12 bg-green-100 text-green-600 rounded-lg flex items-center justify-center mx-auto mb-4 text-2xl">👥</div> <h3 class="font-bold mb-2">Bulk Order Support</h3> <p class="text-gray-500 text-sm">Special pricing for large quantity orders</p> </div> </div> </section>

  <!-- Products Grid -->

<!-- Products Grid Section -->

<section class="py-12 px-4 md:py-20 md:px-10 bg-white">
    <div class="flex justify-between items-center mb-8 md:mb-12">
        <div>
            <h2 class="text-2xl md:text-3xl font-bold text-gray-900">Featured Products</h2>
            <div class="w-12 md:w-16 h-1 bg-blue-700 mt-2 rounded-full"></div>
        </div>
        <a href="products.php" class="text-blue-700 text-sm md:text-base font-bold hover:underline">View All &rarr;</a>
    </div>

    <!-- UI FIX: grid-cols-2 for mobile, lg:grid-cols-4 for desktop -->
    <div class="grid grid-cols-2 md:grid-cols-3 lg:grid-cols-4 gap-3 md:gap-8">
        <?php
        $sql = "SELECT id, name, description, price, image FROM products ORDER BY id DESC LIMIT 4";
        $result = mysqli_query($conn, $sql);

        if ($result && mysqli_num_rows($result) > 0):
            while($p = mysqli_fetch_assoc($result)): 
                // IMAGE LOGIC: Check if it is a cloud URL or local file
                $image_src = (strpos($p['image'], 'http') === 0) ? $p['image'] : "uploads/" . $p['image'];
        ?>
                
                <div class="group bg-white rounded-2xl md:rounded-3xl overflow-hidden border border-gray-100 hover:shadow-xl transition-all duration-300 flex flex-col">
                    <!-- Image Container -->
                    <div class="relative overflow-hidden h-40 md:h-64 bg-gray-50">
                        <a href="product-details.php?id=<?= $p['id'] ?>">
                            <img src="<?= htmlspecialchars($image_src) ?>" 
                                 class="w-full h-full object-cover group-hover:scale-110 transition-transform duration-500"
                                 alt="<?= htmlspecialchars($p['name']) ?>">
                        </a>
                    </div>
                    
                    <!-- Content Container -->
                    <div class="p-3 md:p-6 flex-grow">
                        <h3 class="font-bold text-sm md:text-lg text-gray-800 mb-1 line-clamp-1">
                            <a href="product-details.php?id=<?= $p['id'] ?>" class="hover:text-blue-700 transition">
                                <?= htmlspecialchars($p['name']) ?>
                            </a>
                        </h3>
                        <p class="hidden md:block text-gray-500 text-xs mb-4 line-clamp-2">
                            <?= htmlspecialchars($p['description']) ?>
                        </p>
                        
                        <div class="flex justify-between items-center mt-auto">
                            <span class="text-base md:text-xl font-black text-gray-900">₹<?= number_format($p['price'], 0) ?></span>

                            <!-- ADD TO CART FORM -->
                            <form action="add_to_cart.php" method="POST" class="add-to-cart-form">
                                <input type="hidden" name="product_id" value="<?= $p['id'] ?>">
                                <input type="hidden" name="name" value="<?= htmlspecialchars($p['name']) ?>">
                                <input type="hidden" name="price" value="<?= $p['price'] ?>">
                                <input type="hidden" name="image" value="<?= htmlspecialchars($p['image']) ?>">
                                <input type="hidden" name="qty" value="1">
                                
                                <button type="submit" class="bg-gray-900 text-white p-2 md:p-3 rounded-lg md:rounded-xl hover:bg-blue-700 transition active:scale-90 shadow-md">
                                    <svg xmlns="http://www.w3.org/2000/svg" class="h-4 w-4 md:h-5 md:w-5" viewBox="0 0 20 20" fill="currentColor">
                                        <path d="M3 1a1 1 0 000 2h1.22l.305 1.222a.997.997 0 00.01.042l1.358 5.43-.893.892C3.74 11.846 4.632 14 6.414 14H15a1 1 0 100-2H6.414l1-1H14a1 1 0 00.894-.553l3-6A1 1 0 0017 3H6.28l-.31-1.243A1 1 0 005 1H3zM16 16.5a1.5 1.5 0 11-3 0 1.5 1.5 0 013 0zM6.5 18a1.5 1.5 0 100-3 1.5 1.5 0 000 3z" />
                                    </svg>
                                </button>
                            </form>
                        </div>
                    </div>
                </div>
            <?php endwhile; 
        endif; ?>
    </div>
</section>

    <!-- Footer -->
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