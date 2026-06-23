<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8" />
    <meta name="viewport" content="width=device-width, initial-scale=1.0" />
    <title>AppleCare+</title>
    <link rel="icon" type="image/x-icon" href="Pic/AppleCarePlusLogo.jpg">
    <link href="https://cdn.jsdelivr.net/npm/tailwindcss@2.2.19/dist/tailwind.min.css" rel="stylesheet">
    <style>
        .hamburger span {
            display: block;
            width: 30px;
            height: 4px;
            background-color: white;
            margin: 6px 0;
            transition: all 0.3s ease;
        }

        .hamburger.active span:nth-child(1) {
            transform: rotate(-45deg);
            position: relative;
            top: 10px;
        }

        .hamburger.active span:nth-child(2) {
            opacity: 0;
        }

        .hamburger.active span:nth-child(3) {
            transform: rotate(45deg);
            position: relative;
            top: -10px;
        }

        @media (max-width: 768px) {
            #mobileNav {
                max-height: 0;
                overflow: hidden;
                transition: max-height 0.4s ease;
            }

            #mobileNav.show {
                max-height: 500px;
                /* enough to show all nav items */
            }

            #overlay {
                display: none;
            }

            #overlay.show {
                display: block;
            }
        }
    </style>
</head>

<body class="relative">

    <!-- Header -->
    <header class="bg-black text-white p-4 relative z-50">
        <div class="max-w-7xl mx-auto flex justify-between items-center">
            <h1 class="text-2xl font-semibold">
                <a href="LogedHomePage.php"><img src="Pic/AppleCare+.png" width="150px" /></a>
            </h1>
            <!-- Desktop Nav -->
            <nav class="hidden md:flex space-x-4">
                <a href="#services" class="px-3 py-1 rounded hover:bg-white hover:text-black transition">Services</a>
                <a href="#plans" class="px-3 py-1 rounded hover:bg-white hover:text-black transition">Protection Plans</a>
                <a href="ContactUs.php" class="px-3 py-1 rounded hover:bg-white hover:text-black transition">Contact</a>
                <button onclick="showLoadingAndRedirect('HomePage.php')"
                    class="px-3 py-1 border border-white rounded hover:bg-red-600 hover:text-white transition">Logout</button>
            </nav>

            <!-- Hamburger -->
            <button class="hamburger md:hidden" onclick="toggleMenu()" id="hamburgerBtn">
                <span></span>
                <span></span>
                <span></span>
            </button>
        </div>

        <!-- Mobile Nav -->
        <nav id="mobileNav" class="md:hidden flex-col bg-black w-full absolute top-full left-0 z-50">
            <a href="#services" class="px-4 py-3 border-b border-gray-700 hover:bg-white hover:text-black transition">Services</a>
            <a href="#plans" class="px-4 py-3 border-b border-gray-700 hover:bg-white hover:text-black transition">Protection Plans</a>
            <a href="ContactUs.php" class="px-4 py-3 border-b border-gray-700 hover:bg-white hover:text-black transition">Contact</a>
            <button onclick="showLoadingAndRedirect('HomePage.php')"
                class="px-4 py-3 text-left border-b border-gray-700 hover:bg-red-600 hover:text-white transition">Logout</button>
        </nav>
    </header>


    
    <!-- Background Blur Overlay -->
    <div id="overlay"
        class="fixed inset-0 bg-black bg-opacity-40 backdrop-blur-sm z-40 hidden md:hidden"
        onclick="toggleMenu()"></div>

    <!-- Back to Top Button -->
    <a id="backToTop" href="#top"
        class="hidden fixed bottom-4 right-4 bg-black text-white p-3 rounded-full shadow-md hover:bg-gray-800 transition z-50">
        <svg xmlns="http://www.w3.org/2000/svg" class="w-6 h-6" fill="none" viewBox="0 0 24 24" stroke="currentColor"
            stroke-width="2">
            <path stroke-linecap="round" stroke-linejoin="round" d="M5 15l7-7 7 7" />
        </svg>
    </a>

    <!-- Footer -->
    <footer class="bg-black text-white text-center p-4 mt-10">
        <p>&copy; 2025 AppleCare+. All rights reserved.</p>
    </footer>

    <!-- Loading Overlay -->
    <div id="loadingOverlay"
        class="fixed inset-0 bg-black bg-opacity-80 flex flex-col items-center justify-center text-white text-2xl hidden z-50 space-y-4">
        <div class="animate-spin rounded-full h-12 w-12 border-t-4 border-white"></div>
        <div>Logging out...</div>
    </div>

    <script>
        function toggleMenu() {
            const navMenu = document.getElementById('mobileNav');
            const hamburger = document.getElementById('hamburgerBtn');
            const overlay = document.getElementById('overlay');

            navMenu.classList.toggle('show');
            hamburger.classList.toggle('active');
            overlay.classList.toggle('show');
        }

        function showLoadingAndRedirect(targetUrl) {
            const confirmLogout = confirm("Are you sure you want to logout?");
            if (confirmLogout) {
                const overlay = document.getElementById("loadingOverlay");
                overlay.classList.remove("hidden");

                setTimeout(() => {
                    window.location.href = targetUrl;
                }, 1200);
            }
        }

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