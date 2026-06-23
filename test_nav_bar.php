
<!-- Nav Styles -->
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
    }

    #overlay.show {
      display: block;
    }
  }
</style>

<!-- Header/Navbar -->
<header class="bg-black text-white p-4 relative z-50">
  <div class="max-w-7xl mx-auto flex justify-between items-center">
    <h1 class="text-2xl font-semibold">
      <a href="LogedHomePage.php"><img src="Pic/AppleCare+.png" width="150px" alt="AppleCare+ Logo"></a>
    </h1>

    <!-- Desktop Nav -->
    <nav class="hidden md:flex space-x-4">
      <a href="#services" class="px-3 py-1 rounded hover:bg-white hover:text-black transition">Services</a>
      <a href="#plans" class="px-3 py-1 rounded hover:bg-white hover:text-black transition">Protection Plans</a>
      <a href="ContactUs.php" class="px-3 py-1 rounded hover:bg-white hover:text-black transition">Contact</a>

      <?php if (isset($_SESSION['role']) && $_SESSION['role'] === 'admin'): ?>
        <a href="admin_dashboard.php" class="px-3 py-1 border border-white rounded hover:bg-white hover:text-green-600 transition">To Admin Dashboard</a>
      <?php else: ?>
        <button onclick="showLoadingAndRedirect('HomePage.php')" class="px-3 py-1 border border-white rounded hover:bg-red-600 hover:text-white transition">Logout</button>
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
    <a href="#services" class="px-4 py-3 border-b border-gray-700 hover:bg-white hover:text-black transition">Services</a>
    <a href="#plans" class="px-4 py-3 border-b border-gray-700 hover:bg-white hover:text-black transition">Protection Plans</a>
    <a href="ContactUs.php" class="px-4 py-3 border-b border-gray-700 hover:bg-white hover:text-black transition">Contact</a>

    <?php if (isset($_SESSION['role']) && $_SESSION['role'] === 'admin'): ?>
      <a href="admin_dashboard.php" class="px-4 py-3 text-left border-b border-gray-700 hover:bg-white hover:text-green-600 transition">To Admin Dashboard</a>
    <?php else: ?>
      <button onclick="showLoadingAndRedirect('HomePage.php')" class="px-4 py-3 text-left border-b border-gray-700 hover:bg-red-600 hover:text-white transition">Logout</button>
    <?php endif; ?>
  </nav>
</header>

<!-- Mobile Overlay -->
<div id="overlay" class="fixed inset-0 bg-black bg-opacity-40 backdrop-blur-sm z-40 hidden md:hidden" onclick="toggleMenu()"></div>

<!-- Toggle Script -->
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
      if (overlay) overlay.classList.remove("hidden");

      setTimeout(() => {
        window.location.href = targetUrl;
      }, 1200);
    }
  }
</script>
