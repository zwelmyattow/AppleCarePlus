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
                <i class="fa-solid fa-cart-shopping"></i> My Cart
            </a>
            <a href="user_profile.php" class="px-8 py-4 border-b border-[#e5e5e5] hover:bg-[#f5f5f5] hover:text-[#00b894] transition-colors duration-200 text-lg font-semibold flex items-center gap-3">
                <i class="fa-solid fa-user"></i> My Plans
            </a>

            <a href="user_repair_logged.php" class="px-8 py-4 border-b border-[#e5e5e5] hover:bg-[#f5f5f5] hover:text-[#00b894] transition-colors duration-200 text-lg font-semibold flex items-center gap-3">
                <i class="fa-solid fa-screwdriver-wrench"></i> My Repairs
            </a>
            <a href="my_orders.php" class="px-8 py-4 border-b border-[#e5e5e5] hover:bg-[#f5f5f5] hover:text-[#00b894] transition-colors duration-200 text-lg font-semibold flex items-center gap-3">
                <i class="fa-solid fa-box"></i> My Orders
            </a>
            <button onclick="showLoadingAndRedirect('HomePage.php')" class="px-8 py-4 text-left border-b border-[#e5e5e5] hover:bg-[#b71c1c] hover:text-white transition-colors duration-200 text-lg font-semibold flex items-center gap-3 w-full">
                <i class="fa-solid fa-right-from-bracket"></i> <span class="truncate">Logout</span>
            </button>
        <?php else: ?>
            <button onclick="toggleLoginModal()" class="px-8 py-4 text-left border-b border-[#e5e5e5] hover:bg-[#f5f5f5] hover:text-[#00b894] transition-colors duration-200 text-lg font-medium flex items-center gap-3 w-full">
                <i class="fa-solid fa-right-to-bracket"></i> Login
            </button>
            <button onclick="toggleLoginModal(); setTimeout(() => toggleForm(), 300);" class="px-8 py-4 text-left border-b border-[#e5e5e5] hover:bg-[#f5f5f5] hover:text-[#00b894] transition-colors duration-200 text-lg font-medium flex items-center gap-3 w-full">
                <i class="fa-solid fa-user-plus"></i> Sign Up
            </button>
        <?php endif; ?>
    </nav>