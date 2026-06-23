<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8" />
    <meta name="viewport" content="width=device-width, initial-scale=1.0" />
    <title>AppleCare+</title>
    <link rel="icon" type="image/x-icon" href="Pic/AppleCarePlusLogo.jpg">
    <link href="https://cdn.jsdelivr.net/npm/tailwindcss@2.2.19/dist/tailwind.min.css" rel="stylesheet">
    <style>
        /* Fix for the services section alignment */
        .service-image {
            object-fit: cover;
            transition: transform 0.3s ease, opacity 0.3s ease;
        }


        /* When hovered, scale the image */
        .service-image:hover {
            transform: scale(1.1);
            /* Scales the image */
            opacity: 0.9;
            /* Optionally, you can also slightly fade the image on hover */
            animation: zoomIn 0.5s ease-in-out;
            /* Apply animation */
        }

        /* Hide the menu on smaller screens by default */
        @media (max-width: 768px) {
            .nav-menu {
                display: none;
            }

            .hamburger {
                display: block;
            }
        }

        /* Show the menu when active */
        .nav-menu.active {
            display: block;
        }

        /* Hide hamburger on larger screens */
        @media (min-width: 768px) {
            .hamburger {
                display: none;
            }
        }

        /* Hamburger icon transition animation */
        .hamburger span {
            display: block;
            width: 30px;
            height: 4px;
            background-color: white;
            margin: 6px 0;
            transition: all 0.3s ease;
        }

        /* Rotate the first bar when clicked */
        .hamburger.active span:nth-child(1) {
            transform: rotate(-45deg);
            position: relative;
            top: 10px;
        }

        /* Hide the middle bar when clicked */
        .hamburger.active span:nth-child(2) {
            opacity: 0;
        }

        /* Rotate the last bar when clicked */
        .hamburger.active span:nth-child(3) {
            transform: rotate(45deg);
            position: relative;
            top: -10px;
        }

        /* Fade In Animation */
        @keyframes fadeIn {
            from {
                opacity: 0;
                transform: translateY(20px);
            }

            to {
                opacity: 1;
                transform: translateY(0);
            }
        }

        /* Fade Out Animation */
        @keyframes fadeOut {
            from {
                opacity: 1;
                transform: translateY(0);
            }

            to {
                opacity: 0;
                transform: translateY(20px);
            }
        }

        /* Apply the fade-in effect */
        .fade-in {
            animation: fadeIn 0.5s ease-out forwards;
        }

        /* Apply the fade-out effect */
        .fade-out {
            animation: fadeOut 0.5s ease-in forwards;
        }

        /* Smooth transition for modal visibility */
        #loginModal {
            transition: opacity 0.3s ease, transform 0.3s ease;
        }

        /* Ensure the modal box has a consistent width */
        .modal-box {
            width: 100%;
            max-width: 400px;
            /* Set a fixed max width for consistency */
            padding: 20px;
            /* Padding for spacing */
        }

        /* Ensure both forms have the same width and padding */
        #loginForm,
        #signUpForm {
            width: 100%;
            padding: 20px;
            /* Same padding for both forms */
        }

        /* Set the same visibility transition for both forms */
        #loginForm,
        #signUpForm {
            transition: opacity 0.3s ease, transform 0.3s ease;
        }


        /* Hide the modal when it's not active */
        .hidden {
            display: none;
        }

        .scale-95 {
            transform: scale(0.95);
        }

        .scale-100 {
            transform: scale(1);
        }

        .opacity-100 {
            opacity: 1;
        }

        /* Underline hover effect for toggle text */
        #toggleText button {
            position: relative;
            display: inline-block;
            text-decoration: none;
            font-weight: bold;
        }

        /* Underline effect with bounce */
        #toggleText button::after {
            content: "";
            position: absolute;
            bottom: -2px;
            left: 0;
            width: 100%;
            height: 2px;
            background-color: black;
            transform: scaleX(0);
            /* Initial state: not visible */
            transform-origin: bottom right;
            transition: transform 0.3s ease-out;
        }

        /* Apply underline on hover with bounce */
        #toggleText button:hover::after {
            transform: scaleX(1);
            /* Make the line full width */
            transform-origin: bottom left;
            /* Origin shift for smooth animation */
            animation: bounce 0.4s ease;
        }

        /* Keyframes for the bounce effect */
        @keyframes bounce {
            0% {
                transform: scaleX(0.5);
                /* Start with the line smaller */
            }

            50% {
                transform: scaleX(1.2);
                /* Make the line a bit larger for bounce */
            }

            100% {
                transform: scaleX(1);
                /* End at full size */
            }
        }

        #fullLoader p {
            letter-spacing: 1px;
        }

        /* Protection Plans Section Hover Effect */
        #plans {
            background-color: rgb(234, 236, 238)
        }

        /* Find Our Service Centers Section Hover Effect */
        #stores {
            background-color: white;
            transition: background-color 0.3s ease;
        }

        #stores:hover {
            background-color: #f9fafb;
            /* Subtle hover color */
        }

        /* Add smooth transition for text and buttons */
        a:hover,
        .px-3:hover,
        .hover\:opacity-80:hover {
            transition: all 0.3s ease-in-out;
            transform: scale(1.05);
            /* Slightly increase scale */
        }

        a {
            transition: all 0.3s ease-in-out;
        }

        /* Smooth Button Hover Effect */
        a:hover {
            background-color: #000;
            /* Black for buttons */
            color: #fff;
        }

        #contact {
            background-color: rgb(234, 236, 238)
        }

        html {
            scroll-behavior: smooth;
        }
    </style>
</head>

<body class="">

    <header class="bg-black text-white p-4">
        <div class="max-w-7xl mx-auto flex justify-between items-center">
            <h1 class="text-2xl font-semibold">
                <a href="HomePage.php">
                    <img src="Pic/AppleCare+.png" width="150px" alt="AppleCare">
                </a>
            </h1>
            <nav class="space-x-4 nav-menu">
                <a href="#services" class="px-3 py-1 rounded transition-all duration-300 hover:bg-white hover:text-black">Services</a>
                <a href="#plans" class="px-3 py-1 rounded transition-all duration-300 hover:bg-white hover:text-black hover:scale-105">Protection Plans</a>
                <a href="ContactUs2.php" class="px-3 py-1 rounded transition-all duration-300 hover:bg-white hover:text-black hover:scale-105">Contact</a>

                <!-- Login Button -->
                <button onclick="toggleLoginModal()" class="px-3 py-1 border border-white rounded hover:bg-white hover:text-black transition-all duration-300">
                    Login
                </button>
            </nav>

            <!-- Hamburger Icon for mobile -->
            <button class="hamburger block text-white" onclick="toggleMenu()">
                <span></span>
                <span></span>
                <span></span>
            </button>
        </div>
    </header>

    <!-- Hero Section -->
    <section class="text-center py-20 bg-white">
        <h2 class="text-4xl font-bold mb-4">Professional Apple Product Services</h2>
        <p class="text-lg mb-8">Certified repairs. Genuine parts. Trusted Apple expertise.</p>
        <a href="#book" class="bg-black text-white px-6 py-3 rounded hover:opacity-80">Book a Repair</a>
    </section>

    <!-- Services Section -->
    <section id="services" class="py-16 bg-gray-100">
        <div class="max-w-6xl mx-auto text-center">
            <h3 class="text-3xl font-semibold mb-6">Our Services</h3>
            <div class="grid grid-cols-1 md:grid-cols-3 gap-8">
                <a href="iphone-repairs.php" class="block bg-white p-6 rounded shadow hover:shadow-lg transition">
                    <img src="Pic/iPhone-removebg-preview.png" alt="iPhone Repairs" class="service-image mb-4 rounded">
                    <h4 class="text-xl font-semibold mb-2">iPhone Repairs</h4>
                    <p>Screen, battery, and component replacement.</p>
                </a>

                <a href="macbook-services.php" class="block bg-white p-6 rounded shadow hover:shadow-lg transition">
                    <img src="Pic/mac-removebg-preview.png" alt="MacBook Services" class="service-image mb-4 rounded">
                    <h4 class="text-xl font-semibold mb-2">MacBook Services</h4>
                    <p>Keyboard, screen, and performance repairs.</p>
                </a>

                <a href="accessories_logged.php" class="block bg-white p-6 rounded shadow hover:shadow-lg transition">
                    <img src="Pic/appleaccessories-removebg-preview.png" alt="Accessories" class="service-image mb-4 rounded">
                    <h4 class="text-xl font-semibold mb-2">Accessories</h4>
                    <p>Chargers, earphones, and other Apple accessories support.</p>
                </a>
            </div>
        </div>
    </section>

    <!-- Plans Section -->
    <section id="plans" class="py-16 bg-white">
        <div class="max-w-6xl mx-auto text-center">
            <h3 class="text-3xl font-semibold mb-6">Protection Plans</h3>
            <p class="max-w-2xl mx-auto mb-8">Choose from our range of service plans designed to give your Apple products the best care and support.</p>
            <a href="#" class="text-black border border-black px-6 py-2 rounded hover:bg-black hover:text-white">Explore Plans</a>
        </div>
    </section>

    <!-- Store Locations Section -->
    <section id="stores" class="py-16 bg-white">
        <div class="max-w-6xl mx-auto text-center">
            <h3 class="text-3xl font-semibold mb-6">Find Our Service Centers</h3>
            <p class="mb-6">Visit us at any of our authorized AppleCare+ service locations across Myanmar.</p>

            <!-- Embedded Google Map -->
            <div class="w-full h-96">
                <iframe
                    class="w-full h-full rounded shadow"
                    src="https://www.google.com/maps/embed?pb=!1m18!1m12!1m3!1d3819.363264993104!2d96.15804807501493!3d16.80544608397771!2m3!1f0!2f0!3f0!3m2!1i1024!2i768!4f13.1!3m3!1m2!1s0x30c1ec93fd94fa1b%3A0x6b74f11438f5e1a0!2sSule%20Square!5e0!3m2!1sen!2smm!4v1712579932646!5m2!1sen!2smm"
                    allowfullscreen=""
                    loading="lazy"
                    referrerpolicy="no-referrer-when-downgrade">
                </iframe>
            </div>

            <!-- Store Locations List -->
            <div class="grid grid-cols-1 md:grid-cols-2 gap-6 mt-8 text-left">
                <!-- Location 1 -->
                <div class="p-4 border rounded shadow">
                    <h4 class="font-bold text-lg">Sule Square - Yangon</h4>
                    <p>No. 221, Sule Pagoda Rd, Yangon</p>
                    <p>Phone: 09-123456789</p>
                    <p>Open: 9AM - 5PM, Mon-Sat</p>
                </div>

                <!-- Location 2 -->
                <div class="p-4 border rounded shadow">
                    <h4 class="font-bold text-lg">Mandalay City Mall - Mandalay</h4>
                    <p>Corner of 26th St and 83rd St, Mandalay</p>
                    <p>Phone: 09-987654321</p>
                    <p>Open: 10AM - 6PM, Mon-Sun</p>
                </div>

                <!-- Location 3 -->
                <div class="p-4 border rounded shadow">
                    <h4 class="font-bold text-lg">Shwe Pyi Thar - Yangon</h4>
                    <p>Shwe Pyi Thar Township, Yangon</p>
                    <p>Phone: 09-555555555</p>
                    <p>Open: 9AM - 4PM, Mon-Sat</p>
                </div>

                <!-- Location 4 -->
                <div class="p-4 border rounded shadow">
                    <h4 class="font-bold text-lg">Naypyidaw - Naypyidaw</h4>
                    <p>Building 12, Naypyidaw City, Naypyidaw</p>
                    <p>Phone: 09-777777777</p>
                    <p>Open: 9AM - 5PM, Mon-Fri</p>
                </div>
            </div>
        </div>
    </section>


    <!-- Contact Section -->
    <section id="contact" class="py-16 bg-gray-100">
        <div class="max-w-4xl mx-auto text-center">
            <h3 class="text-3xl font-semibold mb-4">Get in Touch</h3>
            <p class="mb-6">Have questions? Need support? Contact our service centers across Myanmar.</p>
            <a href="ContactUs2.php" class="bg-black text-white px-6 py-2 rounded hover:opacity-80">Contact Us</a>
        </div>
    </section>
    <a id="backToTop" href="#top"
        class="hidden fixed bottom-4 right-4 bg-black text-white p-3 rounded-full shadow-md hover:bg-gray-800 transition">
        <svg xmlns="http://www.w3.org/2000/svg" class="w-6 h-6" fill="none"
            viewBox="0 0 24 24" stroke="currentColor" stroke-width="2">
            <path stroke-linecap="round" stroke-linejoin="round" d="M5 15l7-7 7 7" />
        </svg>
    </a>


    <!-- Footer -->
    <footer class="bg-black text-white text-center p-4">
        <p>&copy; 2025 AppleCare+. All rights reserved.</p>
    </footer>

    <!-- Modal (Login & Sign Up Toggle) -->
    <div id="loginModal" class="fixed inset-0 bg-black bg-opacity-40 backdrop-blur-sm flex items-center justify-center z-50 hidden">
        <div class="bg-white text-black p-8 rounded shadow-lg w-full max-w-md relative modal-box transition-all duration-300 scale-100 opacity-100"><button onclick="toggleLoginModal()" class="absolute top-2 right-2 text-xl font-bold">&times;</button>
            <h2 id="modalTitle" class="text-2xl font-semibold mb-6 text-center transition-opacity duration-500">Login to AppleCare+</h2>

            <!-- Login Form -->
            <form id="loginForm" action="login_process.php" method="POST" class="transition-all duration-300 opacity-100 scale-100">
                <label class="block mb-4">
                    <span class="block mb-1">Email</span>
                    <input type="email" name="email" class="w-full px-4 py-2 rounded border border-gray-300 focus:outline-none focus:ring-2 focus:ring-black" required>
                </label>
                <label class="block mb-6">
                    <span class="block mb-1">Password</span>
                    <input type="password" name="password" class="w-full px-4 py-2 rounded border border-gray-300 focus:outline-none focus:ring-2 focus:ring-black" required>
                </label>
                <button id="loginBtn" type="submit" class="w-full bg-black text-white py-2 rounded transition-all duration-300 hover:bg-gray-800 hover:scale-105 flex items-center justify-center gap-2">
                    <span class="login-text">Login</span>
                    <svg class="hidden spinner w-5 h-5 animate-spin" xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24">
                        <circle class="opacity-25" cx="12" cy="12" r="10" stroke="white" stroke-width="4"></circle>
                        <path class="opacity-75" fill="white" d="M4 12a8 8 0 018-8v4l3-3-3-3v4a8 8 0 100 16v-4l-3 3 3 3v-4a8 8 0 01-8-8z"></path>
                    </svg>
                </button>


            </form>

            <!-- Sign Up Form -->
            <form id="signUpForm" class="hidden opacity-0 scale-95 transition-all duration-300" action="signup_process.php" method="POST">
                <label class="block mb-4">
                    <span class="block mb-1">Full Name</span>
                    <input type="text" name="fullname" class="w-full px-4 py-2 rounded border border-gray-300 focus:outline-none focus:ring-2 focus:ring-black" required>
                </label>
                <label class="block mb-4">
                    <span class="block mb-1">Email</span>
                    <input type="email" name="email" class="w-full px-4 py-2 rounded border border-gray-300 focus:outline-none focus:ring-2 focus:ring-black" required>
                </label>
                <label class="block mb-6">
                    <span class="block mb-1">Password</span>
                    <input type="password" name="password" class="w-full px-4 py-2 rounded border border-gray-300 focus:outline-none focus:ring-2 focus:ring-black" required>
                </label>
                <button id="signupBtn" type="submit" class="w-full bg-black text-white py-2 rounded transition-all duration-300 hover:bg-gray-800 hover:scale-105 flex items-center justify-center gap-2">
                    <span class="signup-text">Sign Up</span>
                    <svg class="hidden spinner w-5 h-5 animate-spin" xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24">
                        <circle class="opacity-25" cx="12" cy="12" r="10" stroke="white" stroke-width="4"></circle>
                        <path class="opacity-75" fill="white" d="M4 12a8 8 0 018-8v4l3-3-3-3v4a8 8 0 100 16v-4l-3 3 3 3v-4a8 8 0 01-8-8z"></path>
                    </svg>
                </button>
            </form>
            <!-- Toggle between Login and Sign Up -->
            <p id="toggleText" class="mt-4 text-sm text-center">Don't have an account? <button type="button" onclick="toggleForm()" class="underline hover:text-gray-500">Sign Up</button></p>
        </div>
    </div>
    <!-- Full-Screen Loading Spinner -->
    <div id="fullLoader" class="fixed inset-0 bg-black bg-opacity-80 flex items-center justify-center z-50 hidden">
        <div class="text-center">
            <svg class="animate-spin h-12 w-12 text-white mx-auto mb-4" xmlns="http://www.w3.org/2000/svg" fill="none"
                viewBox="0 0 24 24">
                <circle class="opacity-25" cx="12" cy="12" r="10" stroke="currentColor"
                    stroke-width="4"></circle>
                <path class="opacity-75" fill="currentColor"
                    d="M4 12a8 8 0 018-8V0C5.373 0 0 5.373 0 12h4z"></path>
            </svg>
            <p class="text-white text-lg animate-pulse font-semibold">Processing...</p>
        </div>
    </div>
    <script>
        function toggleLoginModal() {
            const modal = document.getElementById('loginModal');
            const modalBox = modal.querySelector('.modal-box');

            if (modal.classList.contains('hidden')) {
                modal.classList.remove('hidden'); // Show modal
                setTimeout(() => {
                    modalBox.classList.remove('scale-95', 'opacity-0');
                    modalBox.classList.add('scale-100', 'opacity-100');
                }, 10); // Wait a bit for CSS transition
            } else {
                modalBox.classList.remove('scale-100', 'opacity-100');
                modalBox.classList.add('scale-95', 'opacity-0');
                setTimeout(() => {
                    modal.classList.add('hidden'); // Hide modal after animation
                }, 300); // Match duration with CSS
            }
        }

        function toggleForm() {
            const loginForm = document.getElementById('loginForm');
            const signUpForm = document.getElementById('signUpForm');
            const modalTitle = document.getElementById('modalTitle');
            const toggleText = document.getElementById('toggleText');

            const isLoginVisible = !loginForm.classList.contains('hidden');

            if (isLoginVisible) {
                loginForm.classList.add('opacity-0');
                setTimeout(() => {
                    loginForm.classList.add('hidden');
                    signUpForm.classList.remove('hidden');
                    signUpForm.classList.add('opacity-0');
                    setTimeout(() => {
                        signUpForm.classList.remove('opacity-0');
                    }, 50);
                    modalTitle.textContent = 'Signup to AppleCare+';
                }, 300);
            } else {
                signUpForm.classList.add('opacity-0');
                setTimeout(() => {
                    signUpForm.classList.add('hidden');
                    loginForm.classList.remove('hidden');
                    loginForm.classList.add('opacity-0');
                    setTimeout(() => {
                        loginForm.classList.remove('opacity-0');
                    }, 50);
                    modalTitle.textContent = 'Login to AppleCare+';
                }, 300);
            }

            toggleText.innerHTML = isLoginVisible ?
                `Already have an account? <button type="button" onclick="toggleForm()" class="underline hover:text-gray-500">Login</button>` :
                `Don't have an account? <button type="button" onclick="toggleForm()" class="underline hover:text-gray-500">Sign Up</button>`;
        }

        function toggleMenu() {
            const navMenu = document.querySelector('.nav-menu');
            const hamburger = document.querySelector('.hamburger');

            // Toggle active class for the menu
            navMenu.classList.toggle('active');

            // Toggle active class for hamburger
            hamburger.classList.toggle('active');
        }

        // Add this to listen for form submissions
        document.getElementById('loginForm').addEventListener('submit', function(e) {
            const loginBtn = document.getElementById('loginBtn');
            loginBtn.disabled = true;
            loginBtn.querySelector('.login-text').textContent = 'Logging in...';
            loginBtn.querySelector('.spinner').classList.remove('hidden');
        });

        document.getElementById('signUpForm').addEventListener('submit', function(e) {
            const signupBtn = document.getElementById('signupBtn');
            signupBtn.disabled = true;
            signupBtn.querySelector('.signup-text').textContent = 'Signing up...';
            signupBtn.querySelector('.spinner').classList.remove('hidden');
        });
        const fullLoader = document.getElementById('fullLoader');

        document.getElementById('loginForm').addEventListener('submit', function(e) {
            e.preventDefault(); // Stop default form submission
            fullLoader.classList.remove('hidden');

            // Delay actual submission
            setTimeout(() => {
                this.submit();
            }, 1000); // 1000ms = 1 second
        });

        document.getElementById('signUpForm').addEventListener('submit', function(e) {
            e.preventDefault();
            fullLoader.classList.remove('hidden');

            setTimeout(() => {
                this.submit();
            }, 1000);
        });
        const backToTopBtn = document.getElementById("backToTop");

        window.addEventListener("scroll", () => {
            if (window.scrollY > 300) {
                backToTopBtn.classList.remove("hidden");
            } else {
                backToTopBtn.classList.add("hidden");
            }
        });
    </script>
</body>

</html>