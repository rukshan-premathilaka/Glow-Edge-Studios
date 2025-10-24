<?php

use controller\Booking;
use controller\Portfolio;
use controller\Service;
use controller\User;
use middleware\Auth;
use middleware\CsrfToken;

$csrf = new CsrfToken();
$booking = new Booking();
$portfolio = new Portfolio();
$user = new User();
$auth = new Auth();
$services = new Service();

?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Our Services | LOGO</title>
    <link rel="stylesheet" href="/public/css/tailwindcss/output.css">
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@400;500;600;700;800&display=swap" rel="stylesheet">
    <?php echo $csrf->getScriptTag()?>

    <style>
        /* Custom CSS (or in a <style> block) */
        #bookingModal.active {
            display: flex !important; /* Forces the modal to show */
        }

        /* You might need this if the modal body itself is hidden */
        #bookingModal {
            /* Ensure the default state is display: none; */
            display: none;
        }
        /* Add this CSS rule */
        #bookingModal:not(.hidden) {
            display: flex !important;
        }
    </style>
</head>
<body class="bg-gray-50 text-gray-800">
<header class="bg-white shadow-md sticky top-0 z-50">
    <nav class="container mx-auto px-6 py-4 flex justify-between items-center">
        <a href="/home" class="text-2xl font-bold brand-text">
            <img src="/public/assets/ui/LOGO.png" alt="Logo" class="w-auto h-12">
        </a>

        <div class="lg:hidden">
            <button id="menu-btn" class="text-gray-800 focus:outline-none">
                <svg class="w-6 h-6" fill="none" stroke="currentColor" viewBox="0 0 24 24" xmlns="http://www.w3.org/2000/svg">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M4 6h16M4 12h16m-7 6h7"></path>
                </svg>
            </button>
        </div>

        <div class="hidden lg:flex items-center space-x-6">
            <a href="/home" class="text-gray-600 hover:brand-text transition-all-300">Home</a>
            <a href="/services" class="brand-text font-semibold transition-all-300">Services</a>
            <a href="/home#portfolio" class="text-gray-600 hover:brand-text transition-all-300">Portfolio</a>
            <a href="/home#testimonials" class="text-gray-600 hover:brand-text transition-all-300">About Us</a>
            <a href="#" class="text-gray-600 hover:brand-text transition-all-300">Contact Us</a>
        </div>

        <div class="hidden lg:flex items-center space-x-4">
            <?php if (!$auth->isLoggedIn()): ?>
                <a href="/user/login" class="text-gray-600 hover:brand-text transition-all-300">Sign In</a>
                <a href="/user/signup" class="brand-bg text-white px-4 py-2 rounded-lg hover:opacity-90 transition-all-300 shadow-sm">Sign Up</a>
            <?php else: ?>
                <?php if ($auth->isAdminLoggedIn()): ?>
                    <a href="/admin/dashboard" class="border-2 border-gray-300 text-gray-600 px-4 py-2 rounded-lg hover:opacity-90 transition-all-300">Admin Dashboard</a>
                <?php endif; ?>
                <a href="/user/my_booking" class="brand-bg text-white px-4 py-2 rounded-lg hover:opacity-90 transition-all-300 shadow-sm">Dashboard</a>
                <div style="width: 50px; height: 50px; border-radius: 50%; overflow: hidden;">
                    <img src="<?php echo $user->getProfilePic(); ?>"
                         alt="Profile pic"
                         style="width: 100%; height: 100%; object-fit: cover;">
                </div>
            <?php endif; ?>
        </div>
    </nav>

    <div id="mobile-menu" class="hidden lg:hidden bg-white px-6 pb-4 space-y-2">
        <a href="/home" class="block text-gray-600 hover:brand-text transition-all-300 py-2">Home</a>
        <a href="/services" class="block brand-text font-semibold transition-all-300 py-2">Services</a>
        <a href="/home#portfolio" class="block text-gray-600 hover:brand-text transition-all-300 py-2">Portfolio</a>
        <a href="/home#testimonials" class="block text-gray-600 hover:brand-text transition-all-300 py-2">About Us</a>
        <a href="#" class="block text-gray-600 hover:brand-text transition-all-300 py-2">Contact Us</a>
        <hr>
        <?php if (!$auth->isLoggedIn()): ?>
            <a href="/user/login" class="block text-gray-600 hover:brand-text transition-all-300 py-2">Sign In</a>
            <a href="/user/signup" class="block brand-bg text-white px-4 py-2 rounded-lg hover:opacity-90 transition-all-300 text-center">Sign Up</a>
        <?php else: ?>
            <div class="flex items-center space-x-4 pt-2">
                <div style="width: 40px; height: 40px; border-radius: 50%; overflow: hidden; flex-shrink: 0;">
                    <img src="<?php echo $user->getProfilePic(); ?>"
                         alt="Profile pic"
                         style="width: 100%; height: 100%; object-fit: cover;">
                </div>
                <a href="/user/my_booking" class="brand-bg text-white px-4 py-2 rounded-lg hover:opacity-90 transition-all-300 shadow-sm block w-full text-center">Dashboard</a>
            </div>
            <?php if ($auth->isAdminLoggedIn()): ?>
                <a href="/admin/dashboard" class="block border-2 border-gray-300 text-gray-600 px-4 py-2 rounded-lg hover:opacity-90 transition-all-300 text-center mt-2">Admin Dashboard</a>
            <?php endif; ?>
        <?php endif; ?>
    </div>
</header>

<main>
    <!--  Services section  -->
    <section class="bg-gray-100 py-16 ">
        <div class="container mx-auto px-6 text-center">
            <h1 class="text-5xl font-extrabold text-gray-900">
                Explore Our <span class="brand-text">Creative Services</span>
            </h1>
            <p class="mt-4 max-w-3xl mx-auto text-xl text-gray-600">
                From breathtaking photography to impactful graphic design, we offer the perfect solution to visualize your ideas and capture your most important moments.
            </p>
        </div>
    </section>

    <!-- Services Section -->
    <section id="services" class="py-20 bg-gray-50">
        <div class="container mx-auto px-6">
            <div class="text-center mb-12">
                <h2 class="text-4xl font-bold text-gray-900">Our Services</h2>
                <p class="text-gray-600 mt-4 max-w-2xl mx-auto">We offer a full suite of creative services to help you achieve your goals.</p>
            </div>
            <!-- Services Grid -->
            <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-3 gap-8">



                <?php foreach ($services->getall() as $service): ?>
                    <div class="bg-white rounded-lg shadow-lg overflow-hidden transform hover:-translate-y-2 transition-all-300">
                        <img src="/public/assets/upload/<?php echo htmlspecialchars($service['image']); ?>" onerror="this.onerror=null; this.src='<?php echo htmlspecialchars($service['image']); ?>';" alt="<?php echo htmlspecialchars($service['title']); ?>" class="w-full h-48 object-cover">
                        <div class="p-6">
                            <h3 class="text-xl font-semibold mb-2"><?php echo htmlspecialchars($service['title']); ?></h3>
                            <p class="text-gray-600 mb-4"><?php echo htmlspecialchars($service['description']); ?></p>
                            <p class="text-gray-800 font-bold mb-4">Price: LKR <?php echo htmlspecialchars($service['price']); ?></p>
                            <button onclick="getBookingData(this)"
                                    data-service-id="<?php echo htmlspecialchars($service['services_id']); ?>"
                                    class="book-now-btn w-full brand-bg text-white py-2 rounded-lg hover:opacity-90 transition-all-300">
                                Book Now
                            </button>
                        </div>
                    </div>
                <?php endforeach; ?>

            </div>
        </div>
    </section>
</main>

<footer class="brand-bg text-white">
    <div class="container mx-auto px-6 py-12">
        <div class="grid grid-cols-1 md:grid-cols-4 gap-8">
            <div>
                <h3 class="text-xl font-bold mb-4">LOGO</h3>
                <p class="text-gray-300">Creative services to help you achieve your goals.</p>
            </div>
            <div>
                <h3 class="font-semibold mb-4">Quick Links</h3>
                <ul class="space-y-2">
                    <li><a href="/home" class="text-gray-300 hover:text-white transition-all-300">Home</a></li>
                    <li><a href="/services" class="text-gray-300 hover:text-white transition-all-300">Services</a></li>
                    <li><a href="/home#portfolio" class="text-gray-300 hover:text-white transition-all-300">Portfolio</a></li>
                    <li><a href="/home#testimonials" class="text-gray-300 hover:text-white transition-all-300">Testimonials</a></li>
                </ul>
            </div>
            <div>
                <h3 class="font-semibold mb-4">Follow Us</h3>
                <div class="flex space-x-4">
                    <a href="#" class="text-gray-300 hover:text-white transition-all-300">
                        <svg class="w-6 h-6" fill="currentColor" viewBox="0 0 24 24" aria-hidden="true"><path fill-rule="evenodd" d="M22 12c0-5.523-4.477-10-10-10S2 6.477 2 12c0 4.991 3.657 9.128 8.438 9.878v-6.987h-2.54V12h2.54V9.797c0-2.506 1.492-3.89 3.777-3.89 1.094 0 2.238.195 2.238.195v2.46h-1.26c-1.243 0-1.63.771-1.63 1.562V12h2.773l-.443 2.89h-2.33v6.988C18.343 21.128 22 16.991 22 12z" clip-rule="evenodd" /></svg>
                    </a>
                    <a href="#" class="text-gray-300 hover:text-white transition-all-300">
                        <svg class="w-6 h-6" fill="currentColor" viewBox="0 0 24 24" aria-hidden="true"><path d="M8.29 20.251c7.547 0 11.675-6.253 11.675-11.675 0-.178 0-.355-.012-.53A8.348 8.348 0 0022 5.92a8.19 8.19 0 01-2.357.646 4.118 4.118 0 001.804-2.27 8.224 8.224 0 01-2.605.996 4.107 4.107 0 00-6.993 3.743 11.65 11.65 0 01-8.457-4.287 4.106 4.106 0 001.27 5.477A4.072 4.072 0 012.8 9.71v.052a4.105 4.105 0 003.292 4.022 4.095 4.095 0 01-1.853.07 4.108 4.108 0 003.834 2.85A8.233 8.233 0 012 18.407a11.616 11.616 0 006.29 1.84" /></svg>
                    </a>
                    <a href="#" class="text-gray-300 hover:text-white transition-all-300">
                        <svg class="w-6 h-6" fill="currentColor" viewBox="0 0 24 24" aria-hidden="true"><path fill-rule="evenodd" d="M12.315 2c2.43 0 2.784.013 3.808.06 1.064.049 1.791.218 2.427.465a4.902 4.902 0 011.772 1.153 4.902 4.902 0 011.153 1.772c.247.636.416 1.363.465 2.427.048 1.024.06 1.378.06 3.808s-.012 2.784-.06 3.808c-.049 1.064-.218 1.791-.465 2.427a4.902 4.902 0 01-1.153 1.772 4.902 4.902 0 01-1.772 1.153c-.636.247-1.363.416-2.427.465-1.024.048-1.378.06-3.808.06s-2.784-.013-3.808-.06c-1.064-.049-1.791-.218-2.427-.465a4.902 4.902 0 01-1.772-1.153 4.902 4.902 0 01-1.153-1.772c-.247-.636-.416-1.363-.465-2.427-.048-1.024-.06-1.378-.06-3.808s.012-2.784.06-3.808c.049-1.064.218-1.791.465-2.427a4.902 4.902 0 011.153-1.772A4.902 4.902 0 016.345 2.525c.636-.247 1.363-.416 2.427-.465C9.793 2.013 10.147 2 12.315 2zm0 1.623c-2.403 0-2.73.01-3.685.053-.934.042-1.558.196-2.095.396a3.287 3.287 0 00-1.18 1.18c-.2.537-.354 1.16-.396 2.095-.043.955-.053 1.282-.053 3.685s.01 2.73.053 3.685c.042.934.196 1.558.396 2.095a3.287 3.287 0 001.18 1.18c.537.2 1.16.354 2.095.396.955.043 1.282.053 3.685.053s2.73-.01 3.685-.053c.934-.042 1.558-.196 2.095-.396a3.287 3.287 0 001.18-1.18c.2-.537.354-1.16.396-2.095.043-.955.053-1.282.053-3.685s-.01-2.73-.053-3.685c-.042-.934-.196-1.558-.396-2.095a3.287 3.287 0 00-1.18-1.18c-.537-.2-1.16-.354-2.095-.396-.955-.043-1.282-.053-3.685-.053zM12 8.118a3.882 3.882 0 100 7.764 3.882 3.882 0 000-7.764zM12 14.3a2.3 2.3 0 110-4.6 2.3 2.3 0 010 4.6zm4.965-8.21a1.2 1.2 0 100 2.4 1.2 1.2 0 000-2.4z" clip-rule="evenodd" /></svg>
                    </a>
                </div>
            </div>
            <div>
                <h3 class="font-semibold mb-4">Contact Us</h3>
                <p class="text-gray-300">123 Creative Lane<br>Design City, DC 12345<br>contact@logo.com</p>
            </div>
        </div>
        <div class="mt-8 border-t border-gray-700 pt-8 text-center text-gray-400">
            <p>&copy; 2024 LOGO. All rights reserved.</p>
        </div>
    </div>
</footer>

<!-- Booking Modal -->
<div id="bookingModal" class="hidden fixed inset-0 bg-black/65 bg-opacity-50 flex items-center justify-center z-50">
    <div class="bg-white p-6 rounded-lg w-full max-w-lg relative">
        <button type="button" class="absolute top-2 right-2 text-gray-600 hover:text-gray-900" onclick="closeBookingModal()">✕</button>

        <h2 id="modalTitle" class=" text-2xl font-bold mb-2"></h2>
        <p id="modalDescription" class=" text-gray-700 mb-2"></p>
        <p id="modalPrice" class=" text-lg font-semibold mb-4"></p>

        <form id="bookingForm" action="/user/booking/create" method="POST">
            <input type="hidden" id="service_id" name="service_id" value="">
            <textarea name="client_message" id="client_message" rows="4" placeholder="Your message" class="w-full border p-2 rounded mb-4"></textarea>
            <button type="submit" class="bg-blue-600 text-white px-4 py-2 rounded">Confirm Booking</button>
        </form>
    </div>
</div>





<script type="module" src="/public/js/user/booking.js" ></script>
<script type="module" src="/public/js/home/home.js"></script>
</body>
</html>
