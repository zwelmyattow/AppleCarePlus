<?php
$cartCount = 0;

if (isset($_SESSION['id'])) {
    $userId = $_SESSION['id'];
    $conn = new mysqli("localhost", "root", "", "applecareplus");

    if (!$conn->connect_error) {
        $stmt = $conn->prepare("SELECT SUM(quantity) AS total FROM cart_items WHERE user_id = ?");
        $stmt->bind_param("i", $userId);
        $stmt->execute();
        $stmt->bind_result($total);
        $stmt->fetch();
        $cartCount = $total ?? 0;
        $stmt->close();
        $conn->close();
    }
}
?>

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

        <nav class="flex items-center gap-2 hidden md:flex">
            <a href="servicing_prices_admin.php" class="px-4 py-1 rounded transition-all duration-200 hover:bg-gray-100 hover:text-black font-medium text-sm tracking-wide">Services</a>
            <a href="protection_plan_admin.php" class="px-4 py-1 rounded transition-all duration-200 hover:bg-gray-100 hover:text-black font-medium text-sm tracking-wide">Protection Plans</a>
            <a href="admin_contact_us.php" class="px-4 py-1 rounded transition-all duration-200 hover:bg-gray-100 hover:text-black font-medium text-sm tracking-wide">Contact</a>
            <!-- My Bag (always show) -->
            <a href="cart_admin.php" class="relative px-3 py-1 rounded hover:bg-white hover:text-black transition flex items-center space-x-1">
                <i class="fa-solid fa-bag-shopping"></i> <span>Bag</span>
                <?php if ($cartCount > 0): ?>
                    <span class="bg-red-600 text-white text-xs rounded-full px-2 ml-1"><?php echo $cartCount; ?></span>
                <?php endif; ?>
            </a>
            <div class="relative ml-2">
                <button onclick="toggleDropdown()" class="flex items-center px-4 py-1 border border-gray-300 bg-black text-white rounded-full transition-all duration-200 hover:bg-gray-100 hover:text-black font-medium text-sm shadow-sm focus:outline-none">
                    Switch Page
                    <svg class="ml-2 w-4 h-4 text-gray-400" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" d="M9 5l7 7-7 7" />
                    </svg>
                </button>
                <div id="adminDropdown" class="absolute right-0 mt-2 bg-white text-black rounded-xl shadow-2xl hidden z-50 min-w-[180px] border border-gray-200 overflow-hidden">
                    <button onclick="showLoadingAndRedirect3('profile_admin.php')" class="block w-full text-left px-5 py-2 hover:bg-gray-100 font-normal text-sm">Profile</button>
                    <button onclick="window.location.href='user_profile_admin.php'" class="block w-full text-left px-5 py-2 hover:bg-gray-100 font-normal text-sm">My Plans</button>
                    <button onclick="window.location.href='user_repair_admin.php'" class="block w-full text-left px-5 py-2 hover:bg-gray-100 font-normal text-sm">My Repairs</button>
                    <button onclick="window.location.href='my_orders_admin.php'" class="block w-full text-left px-5 py-2 hover:bg-gray-100 font-normal text-sm">My Orders</button>
                    <div class="border-t border-gray-200 my-1"></div>
                    <button onclick="showLoadingAndRedirect('admin_dashboard.php')" class="block w-full text-left px-5 py-2 hover:bg-gray-100 font-normal text-sm">Admin Page</button>


                    <button onclick="showLoadingAndRedirect2('logout.php')" class="block w-full text-left px-5 py-2 hover:bg-red-50 text-red-500 font-normal text-sm">Logout</button>

                    <div class="flex justify-center items-center gap-1 px-4 py-2 bg-[#f5f5f7] rounded-full mt-2 mb-2">
                        <a href="set_language.php?lang=en"
                            class="px-3 py-1 rounded-full text-xs font-semibold transition-colors duration-200
                               <?php echo ($lang === 'en') ? 'bg-[#e5e5e5] text-[#06c]' : 'text-[#333] hover:bg-[#e5e5e5] hover:text-[#06c]'; ?>">
                            EN
                        </a>
                        <span class="text-gray-400">|</span>
                        <a href="set_language.php?lang=mm"
                            class="px-3 py-1 rounded-full text-xs font-semibold transition-colors duration-200
                               <?php echo ($lang === 'mm') ? 'bg-[#e5e5e5] text-[#06c]' : 'text-[#333] hover:bg-[#e5e5e5] hover:text-[#06c]'; ?>">
                            မြန်မာ
                        </a>
                    </div>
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
    <nav id="mobileNav" class="md:hidden flex flex-col bg-black w-full absolute top-full left-0 z-40  space-y-2">
        <a href="servicing_prices_admin.php" class="px-6 py-2 rounded hover:bg-white hover:text-black transition text-left">Services</a>
        <a href="protection_plan_admin.php" class="px-6 py-2 rounded hover:bg-white hover:text-black transition text-left">Protection Plans</a>
        <a href="admin_contact_us.php" class="px-6 py-2 rounded hover:bg-white hover:text-black transition text-left">Contact</a>
        <hr class="border-gray-700 my-2">
        <button onclick="showLoadingAndRedirect3('profile_admin.php')" class="px-6 py-2 rounded hover:bg-white hover:text-black transition text-left w-full text-left">Profile</button>
        <a href="cart_admin.php" class="px-6 py-2 rounded hover:bg-white hover:text-black transition text-left">My Bag</a>
        <a href="user_profile_admin.php" class="px-6 py-2 rounded hover:bg-white hover:text-black transition text-left">My Plans</a>
        <a href="user_repair_admin.php" class="px-6 py-2 rounded hover:bg-white hover:text-black transition text-left">My Repairs</a>
        <a href="my_orders_admin.php" class="px-6 py-2 rounded hover:bg-white hover:text-black transition text-left">My Orders</a>
        <hr class="border-gray-700 my-2">
        <button onclick="showLoadingAndRedirect('admin_dashboard.php')" class="px-6 py-2 rounded hover:bg-white hover:text-black transition text-left w-full text-left">Admin Page</button>
        <button onclick="showLoadingAndRedirect2('logout.php')" class="px-6 py-2 rounded hover:bg-red-100 hover:text-red-500 transition text-left w-full text-left">Logout</button>

        <div class="flex justify-center items-center gap-2 px-4 py-3 bg-[#f5f5f7] rounded-full mt-2 mb-2">
            <a href="set_language.php?lang=en"
                class="px-3 py-1 rounded-full text-xs font-semibold transition-colors duration-200
               <?php echo ($lang === 'en') ? 'bg-[#e5e5e5] text-[#06c]' : 'text-[#333] hover:bg-[#e5e5e5] hover:text-[#06c]'; ?>">
                EN
            </a>
            <span class="text-gray-400">|</span>
            <a href="set_language.php?lang=mm"
                class="px-3 py-1 rounded-full text-xs font-semibold transition-colors duration-200
               <?php echo ($lang === 'mm') ? 'bg-[#e5e5e5] text-[#06c]' : 'text-[#333] hover:bg-[#e5e5e5] hover:text-[#06c]'; ?>">
                မြန်မာ
            </a>
        </div>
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