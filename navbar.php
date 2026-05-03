<!-- 
  PRINTKART NAVBAR 
  Dependencies: Alpine.js (for mobile menu), Tailwind CSS 
-->
<div x-data="{ mobileMenu: false }">
    <!-- Top Info Bar -->
    <div class="bg-blue-900 text-white text-[10px] md:text-xs py-2 px-4 md:px-10 flex justify-between items-center">
        <div>📞 +91 98765 43210 | 📧 info@printkart.com</div>
        <div class="hidden sm:block">Flat 20% OFF on Bulk Orders!</div>
    </div>

    <!-- Main Navigation -->
    <nav class="bg-white py-4 px-6 md:px-10 flex justify-between items-center shadow-md sticky top-0 z-50">
        
        <!-- Logo -->
        <a href="index.php" class="flex items-center gap-2">
            <div class="bg-blue-700 p-2 rounded-lg text-white font-bold">PK</div>
            <span class="text-xl font-black text-gray-800">PrintKart</span>
        </a>

        <!-- Desktop Links (Relative Paths) -->
        <div class="hidden md:flex items-center gap-8 text-gray-600 font-semibold">
            <a href="index.php" class="hover:text-blue-600 transition">Home</a>
            <a href="products.php" class="hover:text-blue-600 transition">Products</a>
            <a href="services.php" class="hover:text-blue-600 transition">Services</a>
            <a href="about.php" class="hover:text-blue-600 transition">About</a>
        </div>

        <!-- Right Side Icons & Auth -->
        <div class="flex items-center gap-4">
            <!-- Cart Icon -->
            <a href="cart.php" class="relative p-2 text-gray-600 hover:text-blue-600">
                <svg xmlns="http://www.w3.org/2000/svg" class="h-6 w-6" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M3 3h2l.4 2M7 13h10l4-8H5.4M7 13L5.4 5M7 13l-2.293 2.293c-.63.63-.184 1.707.707 1.707H17m0 0a2 2 0 100 4 2 2 0 000-4zm-8 2a2 2 0 11-4 0 2 2 0 014 0z" />
                </svg>
                <span class="absolute top-0 right-0 bg-red-500 text-white text-[10px] px-1.5 rounded-full font-bold">
                    <?= isset($_SESSION['cart']) ? count($_SESSION['cart']) : 0 ?>
                </span>
            </a>

            <?php if(isset($_SESSION['user'])): ?>
                <!-- My Orders Icon (LoggedIn Only) -->
                <a href="myorders.php" class="hidden sm:block p-2 text-gray-600 hover:text-blue-600" title="My Orders">
                    <svg xmlns="http://www.w3.org/2000/svg" class="h-6 w-6" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M16 11V7a4 4 0 00-8 0v4M5 9h14l1 12H4L5 9z" />
                    </svg>
                </a>
                <div class="hidden sm:flex flex-col items-end leading-none">
                    <span class="text-xs font-bold text-gray-700">Hi, <?= htmlspecialchars($_SESSION['user']) ?></span>
                    <a href="logout.php" class="text-[10px] text-red-500 hover:underline">Logout</a>
                </div>
            <?php else: ?>
                <a href="login.php" class="hidden sm:block text-sm font-bold text-gray-600">Login</a>
                <a href="signup.php" class="hidden sm:block bg-blue-700 text-white text-xs font-bold px-4 py-2 rounded-lg hover:bg-blue-800 transition">Sign Up</a>
            <?php endif; ?>

            <!-- Mobile Menu Toggle -->
            <button @click="mobileMenu = true" class="md:hidden p-2 text-gray-600">
                <svg xmlns="http://www.w3.org/2000/svg" class="h-7 w-7" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2.5" d="M4 6h16M4 12h16M4 18h16" />
                </svg>
            </button>
        </div>
    </nav>

    <!-- MOBILE SIDEBAR PANEL -->
    <div x-show="mobileMenu" 
         x-transition:enter="transition ease-out duration-300"
         x-transition:enter-start="translate-x-full"
         x-transition:enter-end="translate-x-0"
         x-transition:leave="transition ease-in duration-200"
         x-transition:leave-start="translate-x-0"
         x-transition:leave-end="translate-x-full"
         class="fixed inset-y-0 right-0 w-[280px] bg-white z-[70] shadow-2xl flex flex-col md:hidden">
        
        <div class="p-6 border-b flex justify-between items-center">
            <span class="text-xl font-black text-blue-700">Menu</span>
            <button @click="mobileMenu = false" class="p-2 text-gray-400">
                <svg xmlns="http://www.w3.org/2000/svg" class="h-6 w-6" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2.5" d="M6 18L18 6M6 6l12 12" />
                </svg>
            </button>
        </div>

        <div class="flex flex-col p-4 gap-2">
            <a href="index.php" class="p-4 font-bold text-gray-700 hover:bg-blue-50 rounded-xl transition">🏠 Home</a>
            <a href="products.php" class="p-4 font-bold text-gray-700 hover:bg-blue-50 rounded-xl transition">📦 Products</a>
            <a href="services.php" class="p-4 font-bold text-gray-700 hover:bg-blue-50 rounded-xl transition">🛠️ Services</a>
            
            <?php if(isset($_SESSION['user'])): ?>
                <a href="myorders.php" class="p-4 font-bold text-gray-700 hover:bg-blue-50 rounded-xl transition">🛍️ My Orders</a>
            <?php endif; ?>

            <a href="about.php" class="p-4 font-bold text-gray-700 hover:bg-blue-50 rounded-xl transition">ℹ️ About Us</a>

            <div class="mt-4 pt-4 border-t">
                <?php if(!isset($_SESSION['user'])): ?>
                    <a href="login.php" class="block w-full text-center py-3 font-bold text-gray-600">Login</a>
                    <a href="signup.php" class="block w-full bg-blue-700 text-white text-center font-bold py-4 rounded-2xl">Join Free</a>
                <?php else: ?>
                    <p class="text-center text-xs text-gray-400 mb-2">User: <?= htmlspecialchars($_SESSION['user']) ?></p>
                    <a href="logout.php" class="block text-center text-red-500 font-bold">Logout</a>
                <?php endif; ?>
            </div>
        </div>
    </div>

    <!-- Background Overlay for Mobile Menu -->
    <div x-show="mobileMenu" @click="mobileMenu = false" class="fixed inset-0 bg-black/50 z-[60] md:hidden"></div>
</div>