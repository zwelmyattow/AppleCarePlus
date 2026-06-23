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
    <title>Privacy Policy - AppleCare+</title>
    <link rel="icon" type="image/x-icon" href="Pic/AppleCarePlusLogo.jpg">
    <link href="https://cdn.jsdelivr.net/npm/tailwindcss@2.2.19/dist/tailwind.min.css" rel="stylesheet">
</head>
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

    html {
        scroll-behavior: smooth;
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
</style>

<body class="bg-white text-black font-sans">
    <?php include 'nav_bar_for_login_page.php'; ?>

    <div class="max-w-3xl mx-auto px-6 py-14 bg-white rounded-xl shadow-lg border border-gray-200 mb-6 mt-6  fade-in bg-white text-black font-sans leading-relaxed tracking-wide">
        <h1 class="text-4xl font-semibold mb-8 text-gray-900 text-center tracking-tight font-sfprodisplay"><?php echo $lang_data['privacy_policy_title']; ?></h1>

        <p class="mb-6 text-lg text-gray-700 font-sfprotext"><?php echo $lang_data['privacy_policy_content']; ?></p>
        <hr class="my-8 border-t border-gray-300" />

        <h2 class="text-2xl font-semibold mt-10 mb-3 text-gray-900 font-sfprodisplay"><?php echo $lang_data['privacy_policy_1_title']; ?></h2>
        <p class="mb-5 text-gray-700 font-sfprotext"><?php echo $lang_data['privacy_policy_1_content']; ?></p>

        <h2 class="text-2xl font-semibold mt-10 mb-3 text-gray-900 font-sfprodisplay"><?php echo $lang_data['privacy_policy_2_title']; ?></h2>
        <p class="mb-5 text-gray-700 font-sfprotext"><?php echo $lang_data['privacy_policy_2_content']; ?></p>

        <h2 class="text-2xl font-semibold mt-10 mb-3 text-gray-900 font-sfprodisplay"><?php echo $lang_data['privacy_policy_3_title']; ?></h2>
        <p class="mb-5 text-gray-700 font-sfprotext"><?php echo $lang_data['privacy_policy_3_content']; ?></p>

        <h2 class="text-2xl font-semibold mt-10 mb-3 text-gray-900 font-sfprodisplay"><?php echo $lang_data['privacy_policy_4_title']; ?></h2>
        <p class="mb-5 text-gray-700 font-sfprotext"><?php echo $lang_data['privacy_policy_4_content']; ?></p>

        <h2 class="text-2xl font-semibold mt-10 mb-3 text-gray-900 font-sfprodisplay"><?php echo $lang_data['privacy_policy_5_title']; ?></h2>
        <p class="mb-5 text-gray-700 font-sfprotext"><?php echo $lang_data['privacy_policy_5_content']; ?></p>

        <h2 class="text-2xl font-semibold mt-10 mb-3 text-gray-900 font-sfprodisplay"><?php echo $lang_data['privacy_policy_6_title']; ?></h2>
        <p class="mb-5 text-gray-700 font-sfprotext"><?php echo $lang_data['privacy_policy_6_content']; ?></p>

        <h2 class="text-2xl font-semibold mt-10 mb-3 text-gray-900 font-sfprodisplay"><?php echo $lang_data['privacy_policy_7_title']; ?></h2>
        <p class="mb-5 text-gray-700 font-sfprotext"><?php echo $lang_data['privacy_policy_7_content']; ?></p>

        <h2 class="text-2xl font-semibold mt-10 mb-3 text-gray-900 font-sfprodisplay"><?php echo $lang_data['privacy_policy_8_title']; ?></h2>
        <p class="mb-2 text-gray-700 font-sfprotext"><?php echo $lang_data['privacy_policy_8_content2']; ?></p>
    </div>
    <style>
        @font-face {
            font-family: 'SF Pro Display';
            src: local('SF Pro Display'), url('https://fonts.cdnfonts.com/s/16250/SFProDisplay-Regular.woff') format('woff');
        }

        @font-face {
            font-family: 'SF Pro Text';
            src: local('SF Pro Text'), url('https://fonts.cdnfonts.com/s/16250/SFProText-Regular.woff') format('woff');
        }

        .font-sfprodisplay {
            font-family: 'SF Pro Display', -apple-system, BlinkMacSystemFont, 'Segoe UI', Roboto, Arial, sans-serif;
        }

        .font-sfprotext {
            font-family: 'SF Pro Text', -apple-system, BlinkMacSystemFont, 'Segoe UI', Roboto, Arial, sans-serif;
        }
    </style>
    <a id="backToTop" href="#top"
        class="hidden fixed bottom-4 right-4 bg-black text-white p-3 rounded-full shadow-md hover:bg-gray-800 transition">
        <svg xmlns="http://www.w3.org/2000/svg" class="w-6 h-6" fill="none"
            viewBox="0 0 24 24" stroke="currentColor" stroke-width="2">
            <path stroke-linecap="round" stroke-linejoin="round" d="M5 15l7-7 7 7" />
        </svg>
    </a>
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
            <form id="signUpForm" class="hidden opacity-0 scale-95 transition-all duration-300" action="signup_process_accessories.php" method="POST">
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
        <div class="text-center font-semibold animate-pulse">Processing...</div>
    </div>

    <!-- Footer (Apple-style) -->
    <?php include 'footer_homepage.php'; ?>

    <?php include 'chatbot.php'; ?>
</body>
<script>
    const backToTopBtn = document.getElementById("backToTop");

    window.addEventListener("scroll", () => {
        if (window.scrollY > 300) {
            backToTopBtn.classList.remove("hidden");
        } else {
            backToTopBtn.classList.add("hidden");
        }
    });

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
</script>

</html>