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
        }

        #overlay {
            display: none;
            backdrop-filter: blur(5px);
            /* Apply blur directly */
        }

        #overlay.show {
            display: block;
            backdrop-filter: blur(5px);
            /* Apply blur when the overlay is shown */
            z-index: 30;
            /* Ensure it's on top */
        }

    }
</style>

<!-- Header -->
<header class="bg-black text-white p-4 relative z-50 backdrop-blur-sm">
    <div class="max-w-7xl mx-auto flex justify-between items-center w-full">
        <h1 class="text-2xl font-semibold">
            <a href="AC+_for_admin.php">
                <img src="Pic/AppleCare+.png" width="150px" alt="AppleCare">
            </a>
        </h1>

        <nav class="space-x-4 nav-menu flex items-center gap-4 hidden md:flex">
            <a href="servicing_prices_admin.php" class="px-3 py-1 rounded transition-all duration-300 hover:bg-white hover:text-black">Services</a>
            <a href="protection_plan_admin.php" class="px-3 py-1 rounded transition-all duration-300 hover:bg-white hover:text-black hover:scale-105">Protection Plans</a>
            <a href="admin_contact_us.php" class="px-3 py-1 rounded transition-all duration-300 hover:bg-white hover:text-black hover:scale-105">Contact</a>

            <div class="relative">
                <button onclick="toggleDropdown()" class="px-3 py-1 border border-white rounded transition-all duration-300 hover:bg-white hover:text-black hover:scale-105">
                    Switch Page <i class="fa-solid fa-arrow-right"></i>
                </button>
                <div id="adminDropdown" class="absolute right-0 mt-2 bg-white text-black rounded shadow-lg hidden z-50 min-w-[160px]">
                    <button onclick="showLoadingAndRedirect3('profile_admin.php')" class="block w-full text-left px-4 py-2 hover:bg-gray-200">Profile</button>
                    <button onclick="window.location.href='cart_admin.php'" class="block w-full text-left px-4 py-2 hover:bg-gray-200 no-scale">My Cart </button>
                    <button onclick="window.location.href='user_profile_admin.php'" class="block w-full text-left px-4 py-2 hover:bg-gray-200 no-scale">My Plans </button>


                    <button onclick="showLoadingAndRedirect('admin_dashboard.php')" class="block w-full text-left px-4 py-2 hover:bg-gray-200">Admin Page</button>
                    <button onclick="showLoadingAndRedirect2('logout.php')" class="block w-full text-left px-4 py-2 hover:bg-red-100 text-red-500">Logout</button>
                </div>
            </div>
        </nav>

        <!-- Hamburger Icon (Visible on Mobile) -->
        <button class="hamburger md:hidden" onclick="toggleMenu()" id="hamburgerBtn" aria-label="Toggle navigation">
            <span></span>
            <span></span>
            <span></span>
        </button>
    </div>

    <!-- Mobile Nav -->
    <nav id="mobileNav" class="md:hidden flex-col bg-black w-full absolute top-full left-0 z-40">
        <a href="servicing_prices_admin.php" class="px-4 py-1 rounded border-b border-gray-700 hover:bg-white hover:text-black transition">Services</a>
        <a href="protection_plan_admin.php" class="px-4 py-1 rounded border-b border-gray-700 hover:bg-white hover:text-black transition">Protection Plans</a>
        <a href="admin_contact_us.php" class="px-4 py-1 rounded border-b border-gray-700 hover:bg-white hover:text-black transition">Contact</a>
        <button onclick="showLoadingAndRedirect3('profile_admin.php')" class="px-4 py-1 rounded border-b border-gray-700 hover:bg-white hover:text-black transition">Profile</button><br>
        <a href="cart_admin.php" class="relative text-white hover:text-blue-500 ml-4">
            My Cart

        </a>
                <a href="user_profile_admin.php" class="relative text-white hover:text-blue-500 ml-8">
            My Plans

        </a>
        <button onclick="showLoadingAndRedirect('admin_dashboard.php')" class="ml-4 px-4 py-1 rounded border-b border-gray-700 hover:bg-white hover:text-black transition">Admin Page</button>
        <button onclick="showLoadingAndRedirect2('logout.php')" class="ml-8 px-4 py-1 rounded border-b border-gray-700 hover:bg-white hover:text-black transition">Logout</button>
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

    function showLoadingAndRedirect3(targetUrl) {
        const confirmLogout = confirm("You are about to see your Profile!");
        if (confirmLogout) {
            const overlay = document.getElementById("loadingOverlay3");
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