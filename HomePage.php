<?php
session_start();
$lang = $_SESSION['lang'] ?? 'en';
$lang_data = include "lang/{$lang}.php";
?>
<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8" />
    <meta name="viewport" content="width=device-width, initial-scale=1.0" />
    <meta name="description" content="AppleCare+ is a trusted E-Commerce platform in Myanmar that offers official Apple accessories, repair bookings, and protection plans." />
    <meta name="robots" content="index, follow">
    <title>AppleCare+ Myanmar – Official Apple Accessories & Repair Booking</title>
    <link rel="icon" type="image/x-icon" href="Pic/AppleCarePlusLogo.jpg">
    <link href="https://cdn.jsdelivr.net/npm/tailwindcss@2.2.19/dist/tailwind.min.css" rel="stylesheet">


    <style>
        .fade-in {
            animation: fadeIn 1.2s cubic-bezier(0.4, 0, 0.2, 1) both;
        }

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
        #services a:hover,
        .px-3:hover,
        .hover\:opacity-80:hover {
            transition: all 0.3s ease-in-out;
            transform: scale(1.05);
            /* Slightly increase scale */
        }

        #services a {
            transition: all 0.3s ease-in-out;
        }

        /* Smooth Button Hover Effect */
        #services a:hover {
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

        button.no-scale-hover:hover {
            transform: none !important;
        }
    </style>
</head>

<body class="">
    <?php include('nav_bar_for_login_page.php') ?>
    <div class="fade-in bg-white text-black font-sans leading-relaxed tracking-wide">
        <!-- Hero Section -->
        <section class="text-center py-20 bg-white">
            <h2 class="text-4xl font-bold mb-4"><?= $lang_data['headline_title']; ?></h2>
            <p class="text-lg mb-8"><?= $lang_data['headline_subtitle']; ?></p>

            <!-- Book Now Button -->
            <button onclick="showLoginAlertAndModal()" class="bg-black text-white px-6 py-3 rounded hover:opacity-80 no-scale-hover">
                <?= $lang_data['book_now']; ?>
            </button>
        </section>


        <!-- Services Section -->
        <?php include 'services_section.php'; ?>
        <!-- Accessories Section -->
        <section id="accessories" class="py-20 bg-gradient-to-b from-gray-50 to-white fade-in-up">
            <div class="max-w-6xl mx-auto text-center">
                <h3 class="text-4xl font-semibold mb-6 flex items-center justify-center gap-3 text-gray-900 tracking-tight font-apple">
                    <!-- Apple Icon -->
                    <svg class="w-7 h-7 fill-current text-black" viewBox="0 0 24 24" xmlns="http://www.w3.org/2000/svg">
                        <path d="M16.365 1.43c0 1.14-.93 2.62-2.08 2.62..."></path>
                        <path d="M20.13 15.25c-.04-3.22 2.63-4.76 2.75..."></path>
                        <path d="M15.29 4.13c.55-.67.92-1.6.82-2.53..."></path>
                    </svg>
                    <?= $lang_data['accessories_title']; ?>
                </h3>

                <p class="max-w-2xl mx-auto mb-10 text-lg text-gray-600 font-light font-apple">
                    <?= $lang_data['accessories_subtitle']; ?>
                </p>

                <div class="flex flex-wrap justify-center gap-10 mt-8">
                    <a href="accessories.php?category=MagSafe" class="group flex flex-col items-center w-44 p-6 bg-white rounded-2xl shadow hover:shadow-lg transition-all border border-gray-200 hover:border-gray-400 hover:-translate-y-1">
                        <img src="Pic/MT0H3_AV1.jpg" alt="MagSafe Charger" class="w-24 h-24 object-contain mb-3 transition-transform group-hover:scale-105" />
                        <span class="text-gray-900 font-medium text-base mt-2 font-apple"><?= $lang_data['cat_magsafe']; ?></span>
                    </a>
                    <a href="accessories.php?category=Case" class="group flex flex-col items-center w-44 p-6 bg-white rounded-2xl shadow hover:shadow-lg transition-all border border-gray-200 hover:border-gray-400 hover:-translate-y-1">
                        <img src="Pic/case.jpg" alt="Apple Case" class="w-24 h-24 object-contain mb-3 transition-transform group-hover:scale-105" />
                        <span class="text-gray-900 font-medium text-base mt-2 font-apple"><?= $lang_data['cat_case']; ?></span>
                    </a>
                    <a href="accessories.php?category=Cable" class="group flex flex-col items-center w-44 p-6 bg-white rounded-2xl shadow hover:shadow-lg transition-all border border-gray-200 hover:border-gray-400 hover:-translate-y-1">
                        <img src="Pic/MW5J3.jpg" alt="Apple Cable" class="w-24 h-24 object-contain mb-3 transition-transform group-hover:scale-105" />
                        <span class="text-gray-900 font-medium text-base mt-2 font-apple"><?= $lang_data['cat_cable']; ?></span>
                    </a>
                    <a href="accessories.php?category=Charger" class="group flex flex-col items-center w-44 p-6 bg-white rounded-2xl shadow hover:shadow-lg transition-all border border-gray-200 hover:border-gray-400 hover:-translate-y-1">
                        <img src="Pic/MU7W2_GEO_GB.jpg" alt="Apple Charger" class="w-24 h-24 object-contain mb-3 transition-transform group-hover:scale-105" />
                        <span class="text-gray-900 font-medium text-base mt-2 font-apple"><?= $lang_data['cat_charger']; ?></span>
                    </a>
                </div>

                <div class="flex justify-center mt-14">
                    <a href="accessories.php" class="inline-flex items-center gap-2 px-10 py-3 rounded-full border border-gray-900 text-gray-900 font-semibold bg-white hover:bg-gray-900 hover:text-white transition-all shadow hover:shadow-lg font-apple text-lg">
                        <i class="fa-solid fa-bag-shopping"></i>
                        <?= $lang_data['shop_accessories_btn']; ?>
                    </a>
                </div>
            </div>
            <style>
                .font-apple {
                    font-family: -apple-system, BlinkMacSystemFont, "Segoe UI", Roboto, Helvetica, Arial, sans-serif;
                    letter-spacing: -.01em;
                }
            </style>
        </section>



        <!-- Find Our Service Centers Section -->
        <?php include 'stores.php';
        $id = 'stores'; ?>


        <!-- Plans & Contact Section Side by Side -->
        <div class="max-w-6xl mx-auto grid grid-cols-1 md:grid-cols-2 gap-8 py-16 fade-in-up">
            <!-- Plans Section -->
            <section id="plans" class="bg-white rounded-lg shadow p-8 flex flex-col justify-center items-center">
                <h3 class="text-3xl font-semibold mb-6"><?= $lang_data['plans_title']; ?></h3>
                <p class="max-w-md mb-8 text-center font-light"><?= $lang_data['plans_description']; ?></p>
                <a href="protection_plan.php" class="text-black border border-black px-6 py-2 rounded hover:bg-black hover:text-white">
                    <?= $lang_data['explore_plans']; ?>
                </a>
            </section>


            <!-- Contact Section -->
            <section id="contact" class="bg-gray-100 rounded-lg shadow p-8 flex flex-col justify-center items-center">
                <h3 class="text-3xl font-semibold mb-4"><?= $lang_data['contact_title']; ?></h3>
                <p class="mb-6 text-center font-light"><?= $lang_data['contact_description']; ?></p>
                <a href="ContactUs2.php" class="bg-black text-white px-6 py-2 rounded hover:opacity-80">
                    <?= $lang_data['contact_button']; ?>
                </a>
            </section>

        </div>

    </div>
    <!-- Footer -->
    <?php include 'footer_homepage.php'; ?>
    <a id="backToTop" href="#top"
        class="hidden fixed bottom-4 right-4 bg-black text-white p-3 rounded-full shadow-md hover:bg-gray-800 transition">
        <svg xmlns="http://www.w3.org/2000/svg" class="w-6 h-6" fill="none"
            viewBox="0 0 24 24" stroke="currentColor" stroke-width="2">
            <path stroke-linecap="round" stroke-linejoin="round" d="M5 15l7-7 7 7" />
        </svg>
    </a>
    <style>
        @media (max-width: 767px) {
            .footer-links {
                transition: max-height 0.3s ease;
                overflow: hidden;
            }
        }

        .rotate-180 {
            transform: rotate(180deg);
        }
    </style></svg>
    <?php
    include 'chatbot.php'; // Include chatbot functionality
    ?>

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
    <div id="fullLoader" class="fixed inset-0 bg-black bg-opacity-80 flex flex-col items-center justify-center text-white text-2xl hidden z-50 space-y-4">
        <svg class="animate-spin h-12 w-12 text-white" xmlns="http://www.w3.org/2000/svg" fill="none"
            viewBox="0 0 24 24">
            <circle class="opacity-25" cx="12" cy="12" r="10" stroke="currentColor"
                stroke-width="4"></circle>
            <path class="opacity-75" fill="currentColor"
                d="M4 12a8 8 0 018-8V0C5.373 0 0 5.373 0 12h4z"></path>
        </svg>
        <div class="text-center font-semibold animate-pulse"><?= $lang_data['processing'] ?? 'Processing...'; ?></div>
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

        function checkLoginAndPrompt() {
            // You can use alert() or better, a small popup div or toast notification if you want a nicer UI.
            alert("You must login first to add to cart or buy.");
            toggleLoginModal();
        }

        function notifyAndShowLogin() {
            toggleLoginModal(); // Show the login modal

            const messageDiv = document.getElementById('loginMessage');
            messageDiv.textContent = 'You must login first.';
        }

        function showLoginAlertAndModal() {
            const alertBox = document.getElementById('custom-alert');
            alertBox.classList.remove('hidden');

            setTimeout(() => {
                alertBox.classList.add('hidden');
            }, 3000);

            toggleLoginModal(); // Show login popup
        }
    </script>
    <!-- Global Alert Box -->
    <div id="custom-alert" class="hidden fixed top-24 left-1/2 transform -translate-x-1/2 bg-red-100 border border-red-400 text-red-700 px-6 py-3 rounded shadow-lg w-[90%] max-w-md z-[9999]">
        <?= $lang_data['login_first_message'] ?? 'You must login first'; ?>
    </div>




</body>

</html>