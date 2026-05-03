<?php
if (session_status() === PHP_SESSION_NONE) {
    session_start();
}

?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>About Us - PrintKart</title>
    <script src="https://cdn.tailwindcss.com"></script>
    <script defer src="https://unpkg.com/alpinejs@3.x.x/dist/cdn.min.js"></script>
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/animate.css/4.1.1/animate.min.css"/>
</head>
<body class="bg-slate-50 font-sans text-gray-900">

    <?php include 'navbar.php'; ?>

    <main class="max-w-7xl mx-auto px-4 py-16">
        <!-- HEADER -->
        <div class="text-center mb-16 animate__animated animate__fadeIn">
            <h1 class="text-5xl font-black text-gray-900 mb-4">About PrintKart</h1>
            <p class="text-gray-500 text-lg">Your trusted partner in premium printing and customization services</p>
        </div>

        <!-- OUR STORY & STATS -->
        <div class="bg-white rounded-[2.5rem] p-8 md:p-12 shadow-sm border border-gray-100 flex flex-col lg:flex-row gap-12 mb-16 animate__animated animate__fadeInUp">
            <div class="lg:w-3/5 space-y-6">
                <h2 class="text-3xl font-bold text-gray-900">Our Story</h2>
                <p class="text-gray-600 leading-relaxed">
                    Founded in 2026, PrintKart has quickly moved to the forefront of premium printing and customization services in India. What started as a passion for quality design has grown into a dedicated team serving businesses and individuals nationwide.
                </p>
                <p class="text-gray-600 leading-relaxed">
                    Our commitment to quality, innovation, and customer satisfaction is the cornerstone of our success. We combine modern craftsmanship with cutting-edge technology to deliver exceptional results every time.
                </p>
                <p class="text-gray-600 leading-relaxed">
                    Today, we’re proud to be the emerging printing partner for businesses of all sizes, offering everything from business cards to large format banners and customized corporate gifts.
                </p>
            </div>
            
            <div class="lg:w-2/5 grid grid-cols-2 gap-4">
                <div class="bg-gradient-to-br from-blue-700 to-indigo-600 p-6 rounded-3xl text-white text-center shadow-lg shadow-blue-100">
                    <p class="text-3xl font-black">100+</p>
                    <p class="text-xs opacity-80 font-medium uppercase tracking-wider">Happy Clients</p>
                </div>
                <div class="bg-gradient-to-br from-blue-600 to-blue-400 p-6 rounded-3xl text-white text-center shadow-lg shadow-blue-100">
                    <p class="text-3xl font-black">250+</p>
                    <p class="text-xs opacity-80 font-medium uppercase tracking-wider">Projects Done</p>
                </div>
                <div class="bg-gradient-to-br from-indigo-500 to-purple-500 p-6 rounded-3xl text-white text-center shadow-lg shadow-indigo-100">
                    <p class="text-3xl font-black">Fresh</p>
                    <p class="text-xs opacity-80 font-medium uppercase tracking-wider">Startup Vibe</p>
                </div>
                <div class="bg-gradient-to-br from-blue-800 to-indigo-900 p-6 rounded-3xl text-white text-center shadow-lg shadow-blue-200">
                    <p class="text-3xl font-black">15+</p>
                    <p class="text-xs opacity-80 font-medium uppercase tracking-wider">Team Members</p>
                </div>
            </div>
        </div>

        <!-- MISSION & VISION -->
        <div class="grid md:grid-cols-2 gap-8 mb-24">
            <!-- Mission -->
            <div class="bg-white p-10 rounded-[2.5rem] shadow-sm border border-gray-100 hover:shadow-md transition-shadow animate__animated animate__fadeInLeft">
                <div class="w-12 h-12 bg-orange-100 rounded-2xl flex items-center justify-center mb-6">
                    <span class="text-2xl">🎯</span>
                </div>
                <h3 class="text-2xl font-bold mb-4">Our Mission</h3>
                <p class="text-gray-500 leading-relaxed">
                    To empower businesses and individuals by providing premium printing and customization services that exceed expectations. We strive to make professional quality printing accessible, affordable, and hassle-free for everyone.
                </p>
            </div>
            <!-- Vision -->
            <div class="bg-white p-10 rounded-[2.5rem] shadow-sm border border-gray-100 hover:shadow-md transition-shadow animate__animated animate__fadeInRight">
                <div class="w-12 h-12 bg-blue-100 rounded-2xl flex items-center justify-center mb-6">
                    <span class="text-2xl">👁️</span>
                </div>
                <h3 class="text-2xl font-bold mb-4">Our Vision</h3>
                <p class="text-gray-500 leading-relaxed">
                    To become India's most trusted and innovative printing brand, known for exceptional quality, customer service, and sustainable practices. We envision a future where every business has access to world-class printing solutions.
                </p>
            </div>
        </div>

        <!-- OUR VALUES -->
        <div class="text-center mb-12">
            <h2 class="text-4xl font-black text-gray-900">Our Values</h2>
        </div>

        <div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-4 gap-6 animate__animated animate__fadeInUp">
            <!-- Value 1 -->
            <div class="bg-white p-8 rounded-3xl shadow-sm border border-gray-50 text-center group hover:bg-blue-700 transition-all duration-500">
                <div class="text-3xl mb-4 group-hover:scale-110 transition-transform">🏅</div>
                <h4 class="font-bold mb-2 group-hover:text-white">Quality First</h4>
                <p class="text-sm text-gray-400 group-hover:text-blue-100">We never compromise on quality. Every product meets our stringent standards.</p>
            </div>
            <!-- Value 2 -->
            <div class="bg-white p-8 rounded-3xl shadow-sm border border-gray-50 text-center group hover:bg-blue-700 transition-all duration-500">
                <div class="text-3xl mb-4 group-hover:scale-110 transition-transform">⚡</div>
                <h4 class="font-bold mb-2 group-hover:text-white">Fast Delivery</h4>
                <p class="text-sm text-gray-400 group-hover:text-blue-100">Quick turnaround times without sacrificing quality or attention to detail.</p>
            </div>
            <!-- Value 3 -->
            <div class="bg-white p-8 rounded-3xl shadow-sm border border-gray-50 text-center group hover:bg-blue-700 transition-all duration-500">
                <div class="text-3xl mb-4 group-hover:scale-110 transition-transform">🤝</div>
                <h4 class="font-bold mb-2 group-hover:text-white">Customer Focused</h4>
                <p class="text-sm text-gray-400 group-hover:text-blue-100">Your satisfaction is our priority. We go above and beyond for every client.</p>
            </div>
            <!-- Value 4 -->
            <div class="bg-white p-8 rounded-3xl shadow-sm border border-gray-50 text-center group hover:bg-blue-700 transition-all duration-500">
                <div class="text-3xl mb-4 group-hover:scale-110 transition-transform">💡</div>
                <h4 class="font-bold mb-2 group-hover:text-white">Innovation</h4>
                <p class="text-sm text-gray-400 group-hover:text-blue-100">Leveraging the latest technology and techniques in printing and customization.</p>
            </div>
        </div>
    </main>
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