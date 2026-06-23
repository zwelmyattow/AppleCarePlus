<?php
$lang = $_SESSION['lang'] ?? 'en';
$lang_data = include "lang/{$lang}.php";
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

        /* General hover style for logout button */
        .logout-btn:hover {
            background-color: #dc2626;
            /* Tailwind's red-600 */
            color: white;
            transition: all 0.3s ease;
        }
    }
</style>
<link href="https://cdn.jsdelivr.net/npm/tailwindcss@2.2.19/dist/tailwind.min.css" rel="stylesheet">
<link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.0/css/all.min.css" integrity="sha512-..." crossorigin="anonymous" referrerpolicy="no-referrer" />

<header class="bg-black text-white p-4 relative z-50">
    <div class="max-w-7xl mx-auto flex justify-between items-center">
        <h1 class="text-2xl font-semibold">
            <a href="LogedHomePage.php"><img src="Pic/AppleCare+.png" width="150px" alt="AppleCare+ Logo"></a>
        </h1>

        <!-- Desktop Nav - Apple Style -->
        <nav class="hidden md:flex items-center space-x-2 relative font-sans">
            <a href="servicing_prices_logged.php" class="px-5 py-2 rounded-full hover:bg-[#f5f5f7] hover:text-[#06c] hover:bg-white hover:text-black transition-colors duration-200 text-base font-medium flex items-center gap-2">
                <i class="fa-solid fa-screwdriver-wrench"></i> Services
            </a>
            <a href="protection_plan_logged.php" class="px-5 py-2 rounded-full hover:bg-[#f5f5f7] hover:text-[#06c] hover:bg-white hover:text-black transition-colors duration-200 text-base font-medium flex items-center gap-2">
                <i class="fa-solid fa-shield-halved"></i> Protection Plans
            </a>
            <a href="ContactUs.php" class="px-5 py-2 rounded-full hover:bg-[#f5f5f7] hover:text-[#06c] hover:bg-white hover:text-black transition-colors duration-200 text-base font-medium flex items-center gap-2">
                <i class="fa-solid fa-envelope"></i> Contact
            </a>
            <!-- My Cart (always show) -->
            <a href="cart_logged.php" class="px-5 py-2 rounded-full hover:bg-[#f5f5f7] hover:text-[#06c] hover:bg-white hover:text-black transition-colors duration-200 text-base font-medium flex items-center gap-2">
                <i class="fa-solid fa-bag-shopping"></i>
                <span>Bag</span>
                <?php if ($cartCount > 0): ?>
                    <span class="bg-red-600 text-white text-xs rounded-full px-2 ml-1"><?php echo $cartCount; ?></span>
                <?php endif; ?>
            </a>

            <?php if (isset($_SESSION['role']) && $_SESSION['role'] === 'admin'): ?>
                <a href="admin_dashboard.php" class="px-5 py-2 rounded-full border border-[#06c] text-[#06c] hover:bg-[#eaf1fb] hover:text-[#0051a8] transition-colors duration-200 text-base font-medium flex items-center gap-2">
                    <i class="fa-solid fa-user-shield"></i> Admin Dashboard
                </a>
                <button onclick="showLoadingAndRedirect('HomePage.php')" class="px-5 py-2 rounded-full hover:bg-[#b71c1c] hover:text-white transition-colors duration-200 text-base font-medium flex items-center gap-2">
                    <i class="fa-solid fa-right-from-bracket"></i> Logout
                </button>
            <?php elseif (isset($_SESSION['username'])): ?>
                <div id="accountDropdownWrapper" class="relative">
                    <button onclick="toggleDropdown()" class="hover:bg-white hover:text-black px-5 py-2 rounded-full border border-[#d1d5db] flex items-center gap-2 hover:bg-[#f5f5f7] hover:text-[#06c] transition-colors duration-200 text-base font-medium">
                        <svg xmlns="http://www.w3.org/2000/svg" class="w-5 h-5" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2">
                            <path stroke-linecap="round" stroke-linejoin="round" d="M5.121 17.804A13.937 13.937 0 0112 15c2.5 0 4.847.735 6.879 2.004M15 10a3 3 0 11-6 0 3 3 0 016 0z" />
                        </svg>
                        <span><?php echo htmlspecialchars($_SESSION['username']); ?></span>
                        <i class="fa-solid fa-chevron-down text-xs"></i>
                    </button>
                    <div id="accountDropdown" class="absolute right-0 mt-2 w-44 bg-white text-black  rounded-xl shadow-lg hidden z-50 overflow-hidden">
                        <button onclick="window.location.href='profile_test.php'" class="block w-full text-left px-5 py-3 hover:bg-gray-200 flex items-center gap-2"><i class="fa-solid fa-address-card"></i> Profile</button>
                        <button onclick="window.location.href='user_profile.php'" class="block w-full text-left px-5 py-3 hover:bg-gray-200 flex items-center gap-2"><i class="fa-solid fa-user-shield"></i> My Plans</button>
                        <button onclick="window.location.href='user_repair_logged.php'" class="block w-full text-left px-5 py-3 hover:bg-gray-200 flex items-center gap-2"><i class="fa-solid fa-screwdriver-wrench"></i> Repairs</button>
                        <button onclick="window.location.href='my_orders.php'" class="block w-full text-left px-5 py-3 hover:bg-gray-200 flex items-center gap-2"><i class="fa-solid fa-cube"></i> Orders</button>
                        <button onclick="showLoadingAndRedirect('HomePage.php')" class="block w-full text-left px-5 py-3 hover:bg-[#b71c1c] hover:text-red-600 flex items-center gap-2"><i class="fa-solid fa-right-from-bracket"></i> Logout</button>
                        <div class="flex justify-center items-center gap-1 px-4 py-2 bg-[#f5f5f7] rounded-full mt-2 mb-2">
                            <a href="set_language.php?lang=en"
                                class="px-3 py-1 rounded-full text-xs font-semibold transition-colors duration-200
                                       <?php echo ($lang === 'en') ? 'bg-[#e5e5e5] text-[#06c]' : 'text-[#333]'; ?> hover:bg-black hover:text-white mr-2">
                                EN
                            </a>
                            <span class="text-gray-400">|</span>
                            <a href="set_language.php?lang=mm"
                                class="px-3 py-1 rounded-full text-xs font-semibold transition-colors duration-200
                                       <?php echo ($lang === 'mm') ? 'bg-[#e5e5e5] text-[#06c]' : 'text-[#333]'; ?> hover:bg-black hover:text-white ml-2">
                                မြန်မာ
                            </a>
                        </div>
                    </div>
                </div>
            <?php else: ?>
                <div id="accountDropdownWrapper" class="relative">
                    <button onclick="toggleDropdown()" class="px-5 py-2 rounded-full border border-[#d1d5db] flex items-center gap-2 hover:bg-[#f5f5f7] hover:text-[#06c] transition-colors duration-200 text-base font-medium">
                        <svg xmlns="http://www.w3.org/2000/svg" class="w-5 h-5" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2">
                            <path stroke-linecap="round" stroke-linejoin="round" d="M5.121 17.804A13.937 13.937 0 0112 15c2.5 0 4.847.735 6.879 2.004M15 10a3 3 0 11-6 0 3 3 0 016 0z" />
                        </svg>
                        <span>Account</span>
                        <i class="fa-solid fa-chevron-down text-xs"></i>
                    </button>
                    <div id="accountDropdown" class="absolute right-0 mt-2 w-44 bg-white text-black rounded-xl shadow-lg hidden z-50 overflow-hidden">
                        <button onclick="toggleLoginModal()" class="block w-full text-left px-5 py-3 hover:bg-[#f5f5f7]">Login</button>
                        <button onclick="toggleLoginModal(); setTimeout(() => toggleForm(), 300);" class="block w-full text-left px-5 py-3 hover:bg-[#f5f5f7]">Sign Up</button>
                    </div>
                </div>
            <?php endif; ?>
        </nav>


        <!-- Hamburger Icon -->
        <button class="hamburger md:hidden" onclick="toggleMenu()" id="hamburgerBtn" aria-label="Toggle navigation">
            <span></span>
            <span></span>
            <span></span>
        </button>
    </div>

    <!-- Mobile Nav - Apple Style -->
    <nav id="mobileNav" class="md:hidden flex flex-col bg-white w-full absolute top-full left-0 z-50 text-black shadow-2xl rounded-b-2xl overflow-y-auto font-sans">
        <a href="servicing_prices_logged.php" class="px-8 py-4 border-b border-[#e5e5e5] hover:bg-[#f5f5f5] hover:text-[#00b894] transition-colors duration-200 text-lg font-semibold font-medium flex items-center gap-3">
            <i class="fa-solid fa-screwdriver-wrench"></i> Services
        </a>
        <a href="protection_plan_logged.php" class="px-8 py-4 border-b border-[#e5e5e5] hover:bg-[#f5f5f5] hover:text-[#00b894] transition-colors duration-200 text-lg font-semibold flex items-center gap-3">
            <i class="fa-solid fa-shield-halved"></i> Protection Plans
        </a>
        <a href="ContactUs.php" class="px-8 py-4 border-b border-[#e5e5e5] hover:bg-[#f5f5f5] hover:text-[#00b894] transition-colors duration-200 text-lg font-semibold flex items-center gap-3">
            <i class="fa-solid fa-envelope"></i> Contact
        </a>
        <?php if (isset($_SESSION['role']) && $_SESSION['role'] === 'admin'): ?>
            <a href="admin_dashboard.php" class="px-8 py-4 border-b border-[#e5e5e5] hover:bg-[#f5f5f5] hover:text-[#27ae60] transition-colors duration-200 text-lg font-semibold flex items-center gap-3">
                <i class="fa-solid fa-user-shield"></i> Admin Dashboard
            </a>
            <button onclick="showLoadingAndRedirect('HomePage.php')" class="px-8 py-4 text-left border-b border-[#e5e5e5] hover:bg-[#b71c1c] hover:text-white transition-colors duration-200 text-lg font-semibold flex items-center gap-3 w-full">
                <i class="fa-solid fa-right-from-bracket"></i> <span class="truncate">Logout</span>
            </button>
        <?php elseif (isset($_SESSION['username'])): ?>
            <a href="profile_test.php" class="px-8 py-4 border-b border-[#e5e5e5] hover:bg-[#f5f5f5] hover:text-[#00b894] transition-colors duration-200 text-lg font-semibold flex items-center gap-3">
                <i class="fa-solid fa-address-card"></i> Profile
            </a>
            <a href="cart_logged.php" class="px-8 py-4 border-b border-[#e5e5e5] hover:bg-[#f5f5f5] hover:text-[#00b894] transition-colors duration-200 text-lg font-semibold flex items-center gap-3">
                <i class="fa-solid fa-bag-shopping"></i> My Bag
                <?php if ($cartCount > 0): ?>
                    <span class="ml-2 bg-red-600 text-white text-xs rounded-full px-2"><?php echo $cartCount; ?></span>
                <?php endif; ?>
            </a>
            <button onclick="showLoadingAndRedirect('HomePage.php')" class="px-8 py-4 text-left border-b border-[#e5e5e5] hover:bg-[#b71c1c] hover:text-white transition-colors duration-200 text-lg font-semibold flex items-center gap-3 w-full">
                <i class="fa-solid fa-right-from-bracket"></i> <span class="truncate">Logout</span>
            </button>
        <?php else: ?>
            <a href="cart_logged.php" class="px-8 py-4 border-b border-[#e5e5e5] hover:bg-[#f5f5f5] hover:text-[#00b894] transition-colors duration-200 text-lg font-semibold flex items-center gap-3">
                <i class="fa-solid fa-cart-shopping"></i> My Cart
                <?php if ($cartCount > 0): ?>
                    <span class="ml-2 bg-red-600 text-white text-xs rounded-full px-2"><?php echo $cartCount; ?></span>
                <?php endif; ?>
            </a>
            <button onclick="toggleLoginModal()" class="px-8 py-4 text-left border-b border-[#e5e5e5] hover:bg-[#f5f5f5] hover:text-[#00b894] transition-colors duration-200 text-lg font-medium flex items-center gap-3 w-full">
                <i class="fa-solid fa-right-to-bracket"></i> Login
            </button>
            <button onclick="toggleLoginModal(); setTimeout(() => toggleForm(), 300);" class="px-8 py-4 text-left border-b border-[#e5e5e5] hover:bg-[#f5f5f5] hover:text-[#00b894] transition-colors duration-200 text-lg font-medium flex items-center gap-3 w-full">
                <i class="fa-solid fa-user-plus"></i> Sign Up
            </button>
        <?php endif; ?>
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

<!-- Overlay for mobile nav -->
<div id="overlay" class="fixed inset-0 bg-black bg-opacity-40 backdrop-blur-sm z-40 hidden md:hidden" onclick="toggleMenu()"></div>


<!-- Scripts -->
<script>
    function toggleMenu() {
        const navMenu = document.getElementById('mobileNav');
        const hamburger = document.getElementById('hamburgerBtn');
        const overlay = document.getElementById('overlay');

        navMenu.classList.toggle('show');
        hamburger.classList.toggle('active');
        overlay.classList.toggle('show');

        // Update aria-expanded
        const expanded = hamburger.classList.contains('active');
        hamburger.setAttribute('aria-expanded', expanded);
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

    window.addEventListener('click', function(e) {
        const dropdown = document.getElementById("accountDropdown");
        if (!dropdown.contains(e.target) && !e.target.closest('#accountDropdownWrapper')) {
            dropdown.classList.add("hidden");
        }
    });
</script>