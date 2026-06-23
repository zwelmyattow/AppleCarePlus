<!DOCTYPE html>
<html lang="en">

<head>
  <meta charset="UTF-8" />
  <meta name="viewport" content="width=device-width, initial-scale=1.0" />
  <title>AppleCare+</title>
  <link rel="icon" type="image/x-icon" href="Pic/AppleCarePlusLogo.jpg">
  <link href="https://cdn.jsdelivr.net/npm/tailwindcss@2.2.19/dist/tailwind.min.css" rel="stylesheet">
  <style>
    html {
      scroll-behavior: smooth;
    }

    /* Navbar hamburger toggle styles */
    @media (max-width: 768px) {
      .nav-menu {
        display: none;
      }

      .nav-menu.active {
        display: block;
      }

      .hamburger {
        display: block;
      }
    }

    @media (min-width: 768px) {
      .hamburger {
        display: none;
      }
    }

    .hamburger span {
      display: block;
      width: 25px;
      height: 3px;
      background-color: white;
      margin: 5px 0;
      transition: all 0.3s ease;
    }

    .hamburger.active span:nth-child(1) {
      transform: rotate(-45deg);
      position: relative;
      top: 8px;
    }

    .hamburger.active span:nth-child(2) {
      opacity: 0;
    }

    .hamburger.active span:nth-child(3) {
      transform: rotate(45deg);
      position: relative;
      top: -8px;
    }
  </style>
</head>

<body>

  <!-- Include navbar -->
  <?php include('nav_bar_for_all.php'); ?>

  <!-- Footer -->
  <footer class="bg-black text-white text-center p-4 mt-10">
    <p>&copy; 2025 AppleCare+. All rights reserved.</p>
  </footer>

  <!-- Loading overlay (e.g., for logout animation) -->
  <div id="loadingOverlay" class="fixed inset-0 bg-black bg-opacity-80 flex flex-col items-center justify-center text-white text-2xl hidden z-50 space-y-4">
    <div class="animate-spin rounded-full h-12 w-12 border-t-4 border-white"></div>
    <div>Logging out...</div>
  </div>

  <!-- Back to top button (optional, requires #backToTop element if used) -->
  <a id="backToTop" href="#top" class="hidden fixed bottom-4 right-4 bg-black text-white p-3 rounded-full shadow-md hover:bg-gray-800 transition">
    <svg xmlns="http://www.w3.org/2000/svg" class="w-6 h-6" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2">
      <path stroke-linecap="round" stroke-linejoin="round" d="M5 15l7-7 7 7" />
    </svg>
  </a>

  <!-- JavaScript -->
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
