<!-- sitemap.php -->
<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
        <link rel="icon" type="image/x-icon" href="Pic/AppleCarePlusLogo.jpg">

    <title>Site Map | AppleCare+</title>
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <link href="https://cdn.jsdelivr.net/npm/tailwindcss@2.2.19/dist/tailwind.min.css" rel="stylesheet">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/5.15.4/css/all.min.css">
    <link rel="stylesheet" href="https://fonts.googleapis.com/css?family=SF+Pro+Display:400,500,700&display=swap">
    <style>
        body,
        .font-sans {
            font-family: 'SF Pro Display', -apple-system, BlinkMacSystemFont, 'Segoe UI', Roboto, Arial, sans-serif !important;
        }

        /* Smooth fade-in */
        .fade-in {
            animation: fadeIn 0.6s ease-in-out both;
        }

        @keyframes fadeIn {
            from {
                opacity: 0;
                transform: translateY(10px);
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

<body class="text-black font-sans">
    <?php include('nav_bar_for_login_page.php') ?>

    <div class="max-w-6xl mx-auto px-4 py-12">
        <h1 class="text-3xl font-bold mb-8 border-b border-gray-700 pb-2">AppleCare+ Site Map</h1>
        <div class="grid grid-cols-1 md:grid-cols-3 gap-10 fade-in bg-white text-black font-sans leading-relaxed tracking-wide">

            <!-- Shop and Learn -->
            <div>
                <h2 class="text-xl font-semibold mb-4">Shop and Learn</h2>
                <ul class="space-y-2">
                    <li><a href="HomePage.php" class="hover:underline text-blue-600">Home</a></li>
                    <li><a href="HomePage.php" class="hover:underline text-blue-600">Book</a></li>
                    <li><a href="accessories.php" class="hover:underline text-blue-600">Accessories</a></li>
                    <li><a href="servicing_prices.php" class="hover:underline text-blue-600">Servicing Prices</a></li>
                    <li><a href="protection_plan.php" class="hover:underline text-blue-600">Protection Plans</a></li>
                    <li><a href="HomePage.php#stores" class="hover:underline text-blue-600">Service Centers</a></li>
                    <li><a href="ContactUs2.php" class="hover:underline text-blue-600">Contact Us</a></li>
                </ul>
            </div>

            <!-- Account -->
            <div>
                <h2 class="text-xl font-semibold mb-4">Account</h2>
                <ul class="space-y-2">
                    <li><a href="#" onclick="toggleLoginModal()" class="hover:underline text-blue-600">Login</a></li>
                    <li><a href="#" onclick="toggleLoginModal();toggleForm();" class="hover:underline text-blue-600">Sign Up</a></li>
                </ul>
            </div>

            <!-- Support & Legal -->
            <div>
                <h2 class="text-xl font-semibold mb-4">Support & Legal</h2>
                <ul class="space-y-2">
                    <li><a href="faq.php" class="hover:underline text-blue-600">FAQ</a></li>
                    <li><a href="ContactUs2.php" class="hover:underline text-blue-600">Customer Service</a></li>
                    <li><a href="terms_and_conditions.php" class="hover:underline text-blue-600">Terms &amp; Conditions</a></li>
                    <li><a href="privacy.php" class="hover:underline text-blue-600">Privacy Policy</a></li>
                </ul>
            </div>
        </div>

        <div class="mt-12 border-t border-black pt-6 text-sm text-black text-center">
            &copy; 2025 AppleCare+. All rights reserved.
        </div>
    </div>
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
</body>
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
</script>

</html>