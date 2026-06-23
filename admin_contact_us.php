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
    <title>AppleCare+</title>
    <link rel="icon" type="image/x-icon" href="Pic/AppleCarePlusLogo.jpg">
    <link href="https://cdn.jsdelivr.net/npm/tailwindcss@2.2.19/dist/tailwind.min.css" rel="stylesheet">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.0/css/all.min.css">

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



        h1,
        h3 {
            color: #333;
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

        .no-scale:hover {
            transform: none !important;
        }
    </style>
</head>


<body id="top">
    <!-- Message Alert -->
    <div id="submissionAlert" class="hidden bg-green-500 text-white text-center py-4 text-lg font-semibold">
        ✅ <?= $lang_data['message_sent'] ?>
    </div>



    <!-- Header -->

    <?php include('nav_bar_for_admin_contactus_page.php')  ?>

    <section class="contact-section fade-in bg-white text-gray-900 font-sfpro leading-relaxed tracking-wide shadow-lg rounded-xl border border-gray-200">
        <p class="text-center text-lg mb-8 font-medium"><?= $lang_data['contact_intro'] ?></p>
        <div class="contact-form">
            <form id="messageForm" action="contact_form.php" method="POST" class="space-y-6">
                <div>
                    <label for="name" class="block text-sm font-semibold mb-1"><?= $lang_data['full_name'] ?></label>
                    <input type="text" id="name" name="name" required placeholder="<?= $lang_data['placeholder_name'] ?>" class="w-full px-4 py-2 rounded-md border border-gray-300 bg-gray-50" />
                </div>
                <div>
                    <label for="email" class="block text-sm font-semibold mb-1"><?= $lang_data['email'] ?></label>
                    <input type="email" id="email" name="email" required placeholder="<?= $lang_data['placeholder_email'] ?>" class="w-full px-4 py-2 rounded-md border border-gray-300 bg-gray-50" />
                </div>
                <div>
                    <label for="gender" class="block text-sm font-semibold mb-1"><?= $lang_data['gender'] ?></label>
                    <select id="gender" name="gender" required class="w-full px-4 py-2 rounded-md border border-gray-300 bg-gray-50">
                        <option value="male"><?= $lang_data['male'] ?></option>
                        <option value="female"><?= $lang_data['female'] ?></option>
                        <option value="other"><?= $lang_data['other'] ?></option>
                    </select>
                </div>
                <div>
                    <label for="age" class="block text-sm font-semibold mb-1"><?= $lang_data['age'] ?></label>
                    <input type="number" id="age" name="age" required placeholder="<?= $lang_data['placeholder_age'] ?>" class="w-full px-4 py-2 rounded-md border border-gray-300 bg-gray-50" />
                </div>
                <div>
                    <label for="device" class="block text-sm font-semibold mb-1"><?= $lang_data['device'] ?></label>
                    <input type="text" id="device" name="device" required placeholder="<?= $lang_data['placeholder_device'] ?>" class="w-full px-4 py-2 rounded-md border border-gray-300 bg-gray-50" />
                </div>
                <div>
                    <label for="message" class="block text-sm font-semibold mb-1"><?= $lang_data['message'] ?></label>
                    <textarea id="message" name="message" rows="4" required placeholder="<?= $lang_data['placeholder_message'] ?>" class="w-full px-4 py-2 rounded-md border border-gray-300 bg-gray-50"></textarea>
                </div>
                <button type="submit" class="w-full py-2 rounded-md bg-black text-white font-semibold text-base shadow hover:bg-gray-900 transition">
                    <?= $lang_data['submit'] ?>
                </button>
            </form>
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
        </div>
    </section>

    <a id="backToTop" href="#top"
        class="hidden fixed bottom-4 right-4 bg-black text-white p-3 rounded-full shadow-md hover:bg-gray-800 transition">
        <svg xmlns="http://www.w3.org/2000/svg" class="w-6 h-6" fill="none"
            viewBox="0 0 24 24" stroke="currentColor" stroke-width="2">
            <path stroke-linecap="round" stroke-linejoin="round" d="M5 15l7-7 7 7" />
        </svg>
    </a>

    <!-- Store Locations Section -->
    <?php include('stores.php'); ?>

    <!-- Footer -->
    <?php include 'footer_admin.php'; ?>
    <?php
    include 'chatbot.php'; // Include chatbot functionality
    ?>


    <div id="loadingOverlay"
        class="fixed inset-0 bg-black bg-opacity-80 flex flex-col items-center justify-center text-white text-2xl hidden z-50 space-y-4">
        <div class="animate-spin rounded-full h-12 w-12 border-t-4 border-white"></div>
        <div>Switching to Admin Page ...</div>
    </div>
    <div id="loadingOverlay2"
        class="fixed inset-0 bg-black bg-opacity-80 flex flex-col items-center justify-center text-white text-2xl hidden z-50 space-y-4">
        <div class="animate-spin rounded-full h-12 w-12 border-t-4 border-white"></div>
        <div>Logging Out ...</div>
    </div>
    <div id="loadingOverlay3"
        class="fixed inset-0 bg-black bg-opacity-80 flex flex-col items-center justify-center text-white text-2xl hidden z-50 space-y-4">
        <div class="animate-spin rounded-full h-12 w-12 border-t-4 border-white"></div>
        <div>Switching to Profile Page ...</div>
    </div>

    <div id="successMessage" class="hidden text-center text-green-600 mt-4">
        <p>Your message was sent!</p>
    </div>

    <script>
        window.onload = function() {
            document.getElementById('messageForm').addEventListener('submit', function(event) {
                event.preventDefault(); // Stop the form from submitting
                alert("Your Message was sent");
                this.submit(); // Submit the form after the alert
            });
        }

        function showLoading() {
            document.getElementById("loadingMessage").style.display = "block";
        }

        function showLoadingAndRedirect(targetUrl) {
            const confirmLogout = confirm("You are about to enter Admin only page.");
            if (confirmLogout) {
                const overlay = document.getElementById("loadingOverlay");
                if (overlay) overlay.classList.remove("hidden");

                setTimeout(() => {
                    window.location.href = targetUrl;
                }, 1200);
            }
        }

        function showLoadingAndRedirect2(targetUrl) {
            const confirmLogout = confirm("You are about to Logout!");
            if (confirmLogout) {
                const overlay = document.getElementById("loadingOverlay2");
                if (overlay) overlay.classList.remove("hidden");

                setTimeout(() => {
                    window.location.href = targetUrl;
                }, 1200);
            }
        }

        // Optional: Close dropdown when clicking outside
        window.addEventListener('click', function(e) {
            const dropdown = document.getElementById("accountDropdown");
            const button = e.target.closest("button");
            if (!dropdown.contains(e.target) && (!button || button.innerText !== "Account")) {
                dropdown.classList.add("hidden");
            }
        });
        const backToTopBtn = document.getElementById("backToTop");

        window.addEventListener("scroll", () => {
            if (window.scrollY > 300) {
                backToTopBtn.classList.remove("hidden");
            } else {
                backToTopBtn.classList.add("hidden");
            }
        });

        function toggleDropdown() {
            const dropdown = document.getElementById("adminDropdown");
            dropdown.classList.toggle("hidden");
        }

        // Optional: Close dropdown when clicking outside
        document.addEventListener("click", function(e) {
            const button = document.querySelector("button[onclick='toggleDropdown()']");
            const dropdown = document.getElementById("adminDropdown");

            if (!button.contains(e.target) && !dropdown.contains(e.target)) {
                dropdown.classList.add("hidden");
            }
        });
    </script>
</body>

</html>