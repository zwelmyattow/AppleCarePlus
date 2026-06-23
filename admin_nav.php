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

<header class="bg-black text-white p-4">
        <div class="max-w-7xl mx-auto flex justify-between items-center">
            <h1 class="text-2xl font-semibold">
                <a href="admin_dashboard.php">
                    <img src="Pic/AppleCare+.png" width="150px" alt="AppleCare">
                </a>
            </h1>
            <nav class="space-x-4 nav-menu">
                <a href="#services" class="px-3 py-1 rounded transition-all duration-300 hover:bg-white hover:text-black">User Management</a>
                <a href="#plans" class="px-3 py-1 rounded transition-all duration-300 hover:bg-white hover:text-black hover:scale-105">Dashboard</a>
                <a href="ContactUs.php" class="px-3 py-1 rounded transition-all duration-300 hover:bg-white hover:text-black hover:scale-105">Add Product</a>
                <button onclick="showLoadingAndRedirect('LogedHomePage.php')" class="px-3 py-1 border border-white rounded hover:bg-white hover:text-black transition-all duration-300">
                    Back to Main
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

        <!-- Mobile Nav -->
        <nav id="mobileNav" class="md:hidden flex-col bg-black w-full absolute top-full left-0 z-40">
        <a href="#services" class="px-4 py-3 border-b border-gray-700 hover:bg-white hover:text-black transition">Services</a>
        <a href="#plans" class="px-4 py-3 border-b border-gray-700 hover:bg-white hover:text-black transition">Protection Plans</a>
        <a href="admin_contact_us.php" class="px-4 py-3 border-b border-gray-700 hover:bg-white hover:text-black transition">Contact</a>
        <button onclick="showLoadingAndRedirect('admin_user_manage.php')" class="px-4 py-3 border-b border-gray-700 hover:bg-white hover:text-black transition">Admin Page</button>
        <button onclick="showLoadingAndRedirect2('logout.php')" class="px-4 py-3 border-b border-gray-700 hover:bg-white hover:text-red-500 transition">Logout</button>
    </nav>
</header>

<!-- Background Overlay -->
<div id="overlay" class="fixed inset-0 bg-black bg-opacity-40 backdrop-blur-sm z-30 hidden md:hidden" onclick="toggleMenu()"></div>

<!-- Script Section -->
<script>
    function toggleMenu() {
        const navMenu = document.getElementById('mobileNav');
        const hamburger = document.getElementById('hamburgerBtn');
        const overlay = document.getElementById('overlay');

        navMenu.classList.toggle('show');
        hamburger.classList.toggle('active');
        overlay.classList.toggle('show');
    }

    function toggleDropdown() {
        const dropdown = document.getElementById("adminDropdown");
        dropdown.classList.toggle("hidden");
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

    window.addEventListener('click', function(e) {
        const dropdown = document.getElementById("adminDropdown");
        const button = e.target.closest("button");
        if (!dropdown.contains(e.target) && (!button || !button.textContent.includes("Switch Page"))) {
            dropdown.classList.add("hidden");
        }
    });
</script>