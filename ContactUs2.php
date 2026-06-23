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
    <title>Contact Us | AppleCare+</title>
    <link rel="icon" type="image/x-icon" href="Pic/AppleCarePlusLogo.jpg">
    <link href="https://cdn.jsdelivr.net/npm/tailwindcss@2.2.19/dist/tailwind.min.css" rel="stylesheet">
 <style>
        .fade-in {
            animation: fadeIn 1.2s cubic-bezier(0.4, 0, 0.2, 1) both;
        }

        @keyframes fadeIn {
            from {
                opacity: 0;
                transform: translateY(20px) scale(0.98);
            }

            to {
                opacity: 1;
                transform: translateY(0) scale(1);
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


        /* Contact Section */
        .contact-section {
            padding: 20px;
            max-width: 650px;
            margin: 40px auto;
            background-color: #fff;
            box-shadow: 0 0 10px rgba(0, 0, 0, 0.1);
            border-radius: 8px;
        }

        .contact-section p {
            margin-bottom: 20px;
        }

        /* Contact Form */
        .contact-form form {
            display: flex;
            flex-direction: column;
        }

        .contact-form label {
            margin: 10px 0 5px;
            font-weight: bold;
        }

        .contact-form input,
        .contact-form textarea {
            padding: 10px;
            margin-bottom: 15px;
            border: 1px solid #ccc;
            border-radius: 4px;
        }

        .contact-form textarea {
            resize: vertical;
        }

        .contact-form button {
            padding: 10px 20px;
            background-color: #007bff;
            color: white;
            border: none;
            border-radius: 4px;
            cursor: pointer;
            font-size: 1rem;
        }

        .contact-form button:hover {
            background-color: #0056b3;
        }

        /* Contact Details */
        .contact-details {
            margin-top: 40px;
        }

        .contact-details h3 {
            margin-bottom: 10px;
        }

        .contact-details p {
            margin: 5px 0;
        }

        /* Social Media Section */
        .social-media {
            display: flex;
            justify-content: center;
            gap: 20px;
            margin: 20px 0;
        }

        .social-media a {
            display: flex;
            align-items: center;
            justify-content: center;
            width: 40px;
            height: 40px;
            border-radius: 50%;
            background-color: #444;
            color: white;
            font-size: 20px;
            transition: background-color 0.3s ease;
        }

        .social-media a:hover {
            background-color: #007bff;
        }

        /* Additional styling for the icons */
        .social-media a i {
            pointer-events: none;
            /* Make sure the icon is clickable */
        }



        /* Minimal style for contact form */


        .contact-form form {
            display: flex;
            flex-direction: column;
        }

        .contact-form label {
            margin: 10px 0 5px;
            font-weight: bold;
            color: #333;
        }

        .contact-form input,
        .contact-form select,
        .contact-form textarea {
            padding: 10px;
            margin-bottom: 15px;
            border: 1px solid #ccc;
            border-radius: 4px;
            background-color: #f9f9f9;
            font-size: 1rem;
        }

        .contact-form button {
            padding: 10px 20px;
            background-color: rgb(0, 0, 0);
            color: white;
            border: none;
            border-radius: 4px;
            cursor: pointer;
            font-size: 1rem;
            transition: background-color 0.3s ease, color 0.3s ease;

        }

        .contact-form button:hover {
            background-color: rgb(54, 58, 63);
        }
    </style>
</head>

<body class="">

    <?php include('nav_bar_for_loged_contactus2_page.php') ?>

    <script>
        document.getElementById('messageForm').addEventListener('submit', function(event) {
            event.preventDefault(); // Stop the form from submitting immediately
            alert("<?= $lang_data['message_sent'] ?>"); // Show the message at the top
            this.submit(); // Now allow the form to submit
        });
    </script>
    <section class="contact-section fade-in bg-white text-black font-sans leading-relaxed tracking-wide">
        <p align="center"><?= $lang_data['contact_intro'] ?></p>
        <div class="contact-form">
            <form id="messageForm" action="contact_form2.php" method="POST">
                <label for="name"><?= $lang_data['full_name'] ?>:</label>
                <input type="text" id="name" name="name" required placeholder="<?= $lang_data['placeholder_name'] ?>">

                <label for="email"><?= $lang_data['email'] ?>:</label>
                <input type="email" id="email" name="email" required placeholder="<?= $lang_data['placeholder_email'] ?>">

                <label for="gender"><?= $lang_data['gender'] ?>:</label>
                <select id="gender" name="gender" required>
                    <option value="male"><?= $lang_data['male'] ?></option>
                    <option value="female"><?= $lang_data['female'] ?></option>
                    <option value="other"><?= $lang_data['other'] ?></option>
                </select>

                <label for="age"><?= $lang_data['age'] ?>:</label>
                <input type="number" id="age" name="age" required placeholder="<?= $lang_data['placeholder_age'] ?>">

                <label for="device"><?= $lang_data['device'] ?>:</label>
                <input type="text" id="device" name="device" required placeholder="<?= $lang_data['placeholder_device'] ?>">

                <label for="message"><?= $lang_data['message'] ?>:</label>
                <textarea id="message" name="message" rows="4" required placeholder="<?= $lang_data['placeholder_message'] ?>"></textarea>

                <button type="submit" class="submit-btn"><?= $lang_data['submit'] ?></button>
            </form>
        </div>
        <!-- Social Media Section with Font Awesome Icons -->
        <section class="social-media flex justify-center gap-6 mt-8">
            <a href="https://t.me/applecareplus_support" target="_blank"
                class="flex items-center justify-center w-10 h-10 rounded-full bg-blue-100 hover:bg-blue-200 shadow transition"
                title="Telegram">
                <i class="fab fa-telegram-plane text-2xl"></i>
            </a>
            <a href="https://www.tiktok.com/@applecareplus" target="_blank"
                class="flex items-center justify-center w-10 h-10 rounded-full bg-black hover:bg-gray-800 shadow transition"
                title="TikTok">
                <i class="fab fa-tiktok text-white text-2xl"></i>
            </a>
            <a href="mailto:support@applecareplus.com"
                class="flex items-center justify-center w-10 h-10 rounded-full bg-red-100 hover:bg-red-200 shadow transition"
                title="Email">
                <i class="fas fa-envelope text-red-500 text-2xl"></i>
            </a>
        </section>
    </section>
    <a id="backToTop" href="#top"
        class="hidden fixed bottom-4 right-4 bg-black text-white p-3 rounded-full shadow-md hover:bg-gray-800 transition">
        <svg xmlns="http://www.w3.org/2000/svg" class="w-6 h-6" fill="none"
            viewBox="0 0 24 24" stroke="currentColor" stroke-width="2">
            <path stroke-linecap="round" stroke-linejoin="round" d="M5 15l7-7 7 7" />
        </svg>
    </a>



    <!-- Store Locations List -->
    <?php include 'stores.php'; ?>


    <!-- Footer -->
    <?php include 'footer_homepage.php'; ?>
    <?php
    include 'chatbot.php'; // Include chatbot functionality
    ?>


    <div id="loadingOverlay"
        class="fixed inset-0 bg-black bg-opacity-80 flex flex-col items-center justify-center text-white text-2xl hidden z-50 space-y-4">
        <div class="animate-spin rounded-full h-12 w-12 border-t-4 border-white"></div>
        <div>Logging out...</div>
    </div>



    <!-- Modal (Login & Sign Up Toggle) -->
    <div id="loginModal" class="fixed inset-0 bg-black bg-opacity-40 backdrop-blur-sm flex items-center justify-center z-50 hidden">
        <div class="bg-white text-black p-8 rounded shadow-lg w-full max-w-md relative modal-box transition-all duration-300 scale-100 opacity-100"><button onclick="toggleLoginModal()" class="absolute top-2 right-2 text-xl font-bold">&times;</button>
            <h2 id="modalTitle" class="text-2xl font-semibold mb-6 text-center transition-opacity duration-500">Login to AppleCare+</h2>

            <!-- Login Form -->
            <form id="loginForm" action="login_process_contact.php" method="POST" class="transition-all duration-300 opacity-100 scale-100">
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
            <form id="signUpForm" class="hidden opacity-0 scale-95 transition-all duration-300" action="signup_process_contact.php" method="POST">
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