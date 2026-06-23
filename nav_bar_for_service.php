<link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.0/css/all.min.css" integrity="sha512-..." crossorigin="anonymous" referrerpolicy="no-referrer" />

<!-- Styles for Hamburger and Dropdown -->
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

<!-- Header/Navbar -->
<header class="bg-black text-white p-4 relative z-50">
    <div class="max-w-7xl mx-auto flex justify-between items-center">
        <h1 class="text-2xl font-semibold">
            <a href="HomePage.php"><img src="Pic/AppleCare+.png" width="150px" alt="AppleCare+ Logo"></a>
        </h1>

        <!-- Desktop Nav -->
        <nav class="hidden md:flex space-x-4 items-center relative">
            <a href="#services" class="px-3 py-1 rounded bg-white text-black hover:bg-white hover:text-black transition">Services</a>
            <a href="#plans" class="px-3 py-1 rounded hover:bg-white hover:text-black transition">Protection Plans</a>
            <a href="ContactUs2.php" class="px-3 py-1 rounded hover:bg-white hover:text-black transition">Contact</a>

            <?php if (isset($_SESSION['role']) && $_SESSION['role'] === 'admin'): ?>
                <a href="admin_dashboard.php" class="px-3 py-1 border border-white rounded hover:bg-white hover:text-green-600 transition">To Admin Dashboard</a>
            <?php elseif (isset($_SESSION['role']) && $_SESSION['role'] === 'user'): ?>
                <button onclick="showLoadingAndRedirect('HomePage.php')" class="px-3 py-1 border border-white rounded hover:bg-red-600 hover:text-white transition">Logout</button>
            <?php else: ?>
                <!-- Account Dropdown -->
                <div class="relative">
                    <button onclick="toggleDropdown()" class="px-3 py-1 border border-white rounded flex items-center space-x-2 hover:bg-white hover:text-black transition">
                        <svg xmlns="http://www.w3.org/2000/svg" class="w-5 h-5" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2">
                            <path stroke-linecap="round" stroke-linejoin="round" d="M5.121 17.804A13.937 13.937 0 0112 15c2.5 0 4.847.735 6.879 2.004M15 10a3 3 0 11-6 0 3 3 0 016 0z" />
                        </svg>
                        <span>Account</span>
                    </button>
                    <div id="accountDropdown" class="absolute right-0 mt-2 w-32 bg-white text-black rounded shadow-md hidden z-50">
                        <button onclick="toggleLoginModal()" class="block w-full text-left px-4 py-2 hover:bg-gray-200"> <i class="fa-solid fa-right-to-bracket"></i>   Login</button>
                        <button onclick="toggleLoginModal(); setTimeout(() => toggleForm(), 300);" class="block w-full text-left px-4 py-2 hover:bg-gray-200"><i class="fa-solid fa-user-plus"></i>   Sign Up</button>
                    </div>

                </div>
            <?php endif; ?>
        </nav>

        <!-- Hamburger Icon -->
        <button class="hamburger md:hidden" onclick="toggleMenu()" id="hamburgerBtn">
            <span></span>
            <span></span>
            <span></span>
        </button>
    </div>

    <!-- Mobile Nav -->
    <nav id="mobileNav" class="md:hidden flex-col bg-black w-full absolute top-full left-0 z-50">
        <a href="#services" class="px-4 py-1 rounded border-b border-gray-700 hover:bg-white hover:text-black transition">Services</a>
        <a href="#plans" class="px-4 py-1 rounded border-b border-gray-700 hover:bg-white hover:text-black transition">Protection Plans</a>
        <a href="ContactUs2.php" class="px-4 py-1 rounded border-b border-gray-700 hover:bg-white hover:text-black transition">Contact</a>

        <?php if (isset($_SESSION['role']) && $_SESSION['role'] === 'admin'): ?>
            <a href="admin_dashboard.php" class="px-4 py-3 border-b border-gray-700 hover:bg-white hover:text-green-600 transition">To Admin Dashboard</a>
        <?php elseif (isset($_SESSION['role']) && $_SESSION['role'] === 'user'): ?>
            <button onclick="showLoadingAndRedirect('HomePage.php')" class="px-4 py-3 text-left border-b border-gray-700 hover:bg-red-600 hover:text-white transition">Logout</button>
        <?php else: ?>
            <button onclick="toggleLoginModal()" class="px-4 py-1 rounded border-b border-gray-700 hover:bg-white hover:text-black transition">Login</button>
            <button onclick="toggleLoginModal(); setTimeout(() => toggleForm(), 300);" class="px-4 py-1 rounded border-b border-gray-700 hover:bg-white hover:text-black transition">Sign Up</button>
        <?php endif; ?>
    </nav>
</header>

<!-- Overlay for Mobile Nav -->
<div id="overlay" class="fixed inset-0 bg-black bg-opacity-40 backdrop-blur-sm z-40 hidden md:hidden" onclick="toggleMenu()"></div>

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
        const dropdown = document.getElementById("accountDropdown");
        dropdown.classList.toggle("hidden");
    }

    function showLoadingAndRedirect(targetUrl) {
        const confirmLogout = confirm("Are you sure you want to logout?");
        if (confirmLogout) {
            const overlay = document.getElementById("loadingOverlay");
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
</script>