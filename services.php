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
    <title>Our Services - PrintKart</title>
    <script src="https://cdn.tailwindcss.com"></script>
    <script defer src="https://unpkg.com/alpinejs@3.x.x/dist/cdn.min.js"></script>
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/animate.css/4.1.1/animate.min.css"/>
</head>
<body class="bg-slate-50 font-sans text-gray-900">

    <?php include 'navbar.php'; ?>

    <main class="max-w-7xl mx-auto px-4 py-16">
        <!-- HEADER -->
        <div class="text-center mb-20 animate__animated animate__fadeIn">
            <h1 class="text-5xl font-black text-gray-900 mb-4">Our Services</h1>
            <p class="text-gray-500 text-lg">Comprehensive printing and customization solutions for all your needs.</p>
        </div>

        <!-- SERVICE SECTIONS -->
        <div class="space-y-24">
            
            <!-- 1. Professional Printing -->
            <div class="flex flex-col md:flex-row items-center gap-12 animate__animated animate__fadeInUp">
                <div class="w-full md:w-1/2 overflow-hidden rounded-[2.5rem] shadow-xl">
                    <img src="https://images.unsplash.com/photo-1562654501-a0ccc0fc3fb1?auto=format&fit=crop&q=80&w=800" class="w-full h-[400px] object-cover hover:scale-105 transition-transform duration-700" alt="Printing">
                </div>
                <div class="w-full md:w-1/2 space-y-6">
                    <h2 class="text-3xl font-bold text-gray-900">Professional Printing Services</h2>
                    <p class="text-gray-500">State-of-the-art printing technology for all your needs.</p>
                    <ul class="space-y-3">
                        <li class="flex items-center gap-3 text-gray-700"><span class="text-green-500">✔</span> High-resolution offset & digital printing</li>
                        <li class="flex items-center gap-3 text-gray-700"><span class="text-green-500">✔</span> Wide format printing up to 20 feet</li>
                        <li class="flex items-center gap-3 text-gray-700"><span class="text-green-500">✔</span> Fast turnaround times</li>
                        <li class="flex items-center gap-3 text-gray-700"><span class="text-green-500">✔</span> Color matching & proofing</li>
                    </ul>
                    <a href="products.php" class="inline-block bg-blue-700 text-white px-8 py-3 rounded-xl font-bold shadow-lg shadow-blue-100 hover:bg-blue-800 transition">Explore Products</a>
                </div>
            </div>

            <!-- 2. Product Customization (Reversed) -->
            <div class="flex flex-col md:flex-row-reverse items-center gap-12 animate__animated animate__fadeInUp">
                <div class="w-full md:w-1/2 overflow-hidden rounded-[2.5rem] shadow-xl">
                    <img src="https://images.unsplash.com/photo-1527719327859-c6ce80353573?auto=format&fit=crop&q=80&w=800" class="w-full h-[400px] object-cover hover:scale-105 transition-transform duration-700" alt="Customization">
                </div>
                <div class="w-full md:w-1/2 space-y-6">
                    <h2 class="text-3xl font-bold text-gray-900">Product Customization</h2>
                    <p class="text-gray-500">Personalize any product with your unique design.</p>
                    <ul class="space-y-3">
                        <li class="flex items-center gap-3 text-gray-700"><span class="text-green-500">✔</span> Upload your own designs</li>
                        <li class="flex items-center gap-3 text-gray-700"><span class="text-green-500">✔</span> Professional design assistance</li>
                        <li class="flex items-center gap-3 text-gray-700"><span class="text-green-500">✔</span> Live preview before printing</li>
                        <li class="flex items-center gap-3 text-gray-700"><span class="text-green-500">✔</span> Multiple customization options</li>
                    </ul>
                    <a href="products.php" class="inline-block bg-blue-700 text-white px-8 py-3 rounded-xl font-bold shadow-lg shadow-blue-100 hover:bg-blue-800 transition">Explore Products</a>
                </div>
            </div>

            <!-- 3. Corporate Branding -->
            <div class="flex flex-col md:flex-row items-center gap-12 animate__animated animate__fadeInUp">
                <div class="w-full md:w-1/2 overflow-hidden rounded-[2.5rem] shadow-xl">
                    <img src="https://images.unsplash.com/photo-1570978541623-fe3fbe775696?crop=entropy&cs=tinysrgb&fit=max&fm=jpg&ixid=M3w3Nzg4Nzd8MHwxfHNlYXJjaHwxfHxwcmludGluZyUyMHByZXNzJTIwbWFjaGluZSUyMHByb2Zlc3Npb25hbHxlbnwxfHx8fDE3NzU0NzA1NTl8MA&ixlib=rb-4.1.0&q=80&w=1080">
                </div>
                <div class="w-full md:w-1/2 space-y-6">
                    <h2 class="text-3xl font-bold text-gray-900">Corporate Branding Solutions</h2>
                    <p class="text-gray-500">Complete branding packages for businesses.</p>
                    <ul class="space-y-3">
                        <li class="flex items-center gap-3 text-gray-700"><span class="text-green-500">✔</span> Logo design & brand identity</li>
                        <li class="flex items-center gap-3 text-gray-700"><span class="text-green-500">✔</span> Complete stationery packages</li>
                        <li class="flex items-center gap-3 text-gray-700"><span class="text-green-500">✔</span> Marketing collateral</li>
                        <li class="flex items-center gap-3 text-gray-700"><span class="text-green-500">✔</span> Consistent brand implementation</li>
                    </ul>
                    <a href="products.php" class="inline-block bg-blue-700 text-white px-8 py-3 rounded-xl font-bold shadow-lg shadow-blue-100 hover:bg-blue-800 transition">Explore Products</a>
                </div>
            </div>

            <!-- 4. Trophies & Awards (Reversed) -->
            <div class="flex flex-col md:flex-row-reverse items-center gap-12 animate__animated animate__fadeInUp">
                <div class="w-full md:w-1/2 overflow-hidden rounded-[2.5rem] shadow-xl">
                    <img src="https://images.unsplash.com/photo-1774853098231-434593177d51?crop=entropy&cs=tinysrgb&fit=max&fm=jpg&ixid=M3w3Nzg4Nzd8MHwxfHNlYXJjaHwxfHxjb3Jwb3JhdGUlMjBicmFuZGluZyUyMG9mZmljZSUyMHdvcmtzcGFjZXxlbnwxfHx8fDE3NzU0NzA1NTl8MA&ixlib=rb-4.1.0&q=80&w=1080" alt="Trophies">
                </div>
                <div class="w-full md:w-1/2 space-y-6">
                    <h2 class="text-3xl font-bold text-gray-900">Trophies & Awards</h2>
                    <p class="text-gray-500">Custom trophies for every achievement.</p>
                    <ul class="space-y-3">
                        <li class="flex items-center gap-3 text-gray-700"><span class="text-green-500">✔</span> Wide range of trophy styles</li>
                        <li class="flex items-center gap-3 text-gray-700"><span class="text-green-500">✔</span> Custom engraving services</li>
                        <li class="flex items-center gap-3 text-gray-700"><span class="text-green-500">✔</span> Medals & plaques available</li>
                        <li class="flex items-center gap-3 text-gray-700"><span class="text-green-500">✔</span> Bulk order discounts</li>
                    </ul>
                    <a href="products.php" class="inline-block bg-blue-700 text-white px-8 py-3 rounded-xl font-bold shadow-lg shadow-blue-100 hover:bg-blue-800 transition">Explore Products</a>
                </div>
            </div>
        </div>

        <!-- CTA SECTION -->
        <div class="mt-32 bg-gradient-to-r from-red-500 via-orange-500 to-orange-400 rounded-[3rem] p-12 text-center text-white shadow-2xl animate__animated animate__zoomIn">
            <h2 class="text-4xl font-black mb-4">Ready to Start Your Project?</h2>
            <p class="text-white/80 mb-8 max-w-xl mx-auto">Let our team of experts help you bring your vision to life with our premium services.</p>
            <div class="flex flex-wrap justify-center gap-4">
                <!-- <button class="bg-white text-orange-600 px-8 py-3 rounded-xl font-bold shadow-lg hover:bg-gray-50 transition">Get In Touch</button>
                <button class="bg-transparent border-2 border-white/30 text-white px-8 py-3 rounded-xl font-bold hover:bg-white/10 transition">Learn More</button> -->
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