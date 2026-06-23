<!-- nav_bar.php -->

<style>
  /* Mobile responsive nav */
  .nav-menu {
    display: none;
  }

  .nav-menu.active {
    display: block;
  }

  .hamburger {
    display: block;
    cursor: pointer;
  }

  .hamburger span {
    display: block;
    width: 25px;
    height: 3px;
    background-color: white;
    margin: 4px 0;
    transition: all 0.3s ease;
  }

  .hamburger.active span:nth-child(1) {
    transform: rotate(-45deg);
    position: relative;
    top: 6px;
  }

  .hamburger.active span:nth-child(2) {
    opacity: 0;
  }

  .hamburger.active span:nth-child(3) {
    transform: rotate(45deg);
    position: relative;
    top: -6px;
  }

  @media (min-width: 768px) {
    .nav-menu {
      display: flex !important;
    }

    .hamburger {
      display: none;
    }
  }
</style>

<?php
session_start();
$username = $_SESSION['username'] ?? 'Guest';
$role = $_SESSION['role'] ?? 'user'; // Assume role is either 'admin' or 'user'
?>
<header class="bg-black text-white p-4">
    <div class="max-w-7xl mx-auto flex justify-between items-center">
        <h1 class="text-2xl font-semibold">
            <a href="LogedHomePage.php">
                <img src="Pic/AppleCare+.png" width="150px" alt="AppleCare">
            </a>
        </h1>
        <nav class="space-x-4 nav-menu flex items-center gap-4">
            <a href="#services" class="px-3 py-1 rounded transition-all duration-300 hover:bg-white hover:text-black">Services</a>
            <a href="#plans" class="px-3 py-1 rounded transition-all duration-300 hover:bg-white hover:text-black hover:scale-105">Protection Plans</a>
            <a href="ContactUs.php" class="px-3 py-1 rounded transition-all duration-300 hover:bg-white hover:text-black hover:scale-105">Contact</a>

            <!-- Username Dropdown -->
            <div class="relative group">
                <button class="px-3 py-1 rounded border border-white hover:bg-white hover:text-black transition-all duration-300">
                    <?php echo htmlspecialchars($username); ?>
                </button>
                <div class="absolute right-0 mt-2 bg-white text-black rounded shadow-lg hidden group-hover:block z-50 min-w-[150px]">
                    <a href="profile.php" class="block px-4 py-2 hover:bg-gray-200">Profile</a>
                    <?php if ($role === 'admin') : ?>
                        <a href="dashboard.php" class="block px-4 py-2 hover:bg-gray-200">Go to Dashboard</a>
                        <a href="logout.php" class="block px-4 py-2 hover:bg-gray-200">Logout</a>
                    <?php endif; ?>
                </div>
            </div>
        </nav>

        <!-- Hamburger Icon for mobile -->
        <button class="hamburger block text-white" onclick="toggleMenu()">
            <span></span>
            <span></span>
            <span></span>
        </button>
    </div>
</header>


<script>
  function toggleMenu() {
    const navMenu = document.querySelector('.nav-menu');
    const hamburger = document.querySelector('.hamburger');
    navMenu.classList.toggle('active');
    hamburger.classList.toggle('active');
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
</script>
