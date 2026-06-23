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


<!-- Header -->
<header class="fixed top-0 w-full bg-black text-white p-4 relative z-50">
    <div class="max-w-7xl mx-auto flex justify-between items-center">
        <h1 class="text-2xl font-semibold" id="imgforlogo">
            <a href="">
                <img src="Pic/AppleCare+.png" width="150px" alt="AppleCare">
            </a>
        </h1>

        <nav class="space-x-4 nav-menu hidden md:flex items-center">
            <a href="#plans" class="px-3 py-1 rounded hover:bg-white hover:text-black hover:scale-105 transition-all duration-300">Notification</a>
            <button onclick="showLoadingAndRedirect('AC+_for_admin.php')" class="px-3 py-1 border border-white rounded hover:bg-white hover:text-black transition-all duration-300">
                Main Page <i class="fa-solid fa-arrow-right"></i>
            </button>
        </nav>

        <!-- Hamburger Icon (Mobile only) -->
        <button class="hamburger md:hidden" onclick="toggleMenu()" id="hamburgerBtn" aria-label="Toggle navigation">
            <span></span>
            <span></span>
            <span></span>
        </button>
    </div>

    <!-- Mobile Nav -->
    <nav id="mobileNav" class="md:hidden flex-col bg-black w-full absolute top-full left-0 z-40">
        <a href="#plans" class="px-4 py-1 rounded border-b border-gray-700 hover:bg-white hover:text-black transition">Notification</a>

        <button onclick="showLoadingAndRedirect('AC+_for_admin.php')" class="px-4 py-1 rounded border-b border-gray-700 hover:bg-white hover:text-black transition">Main Page <i class="fa-solid fa-arrow-right"></i></button>
    </nav>
</header>

<div id="loadingOverlay"
    class="fixed inset-0 bg-black bg-opacity-80 flex flex-col items-center justify-center text-white text-2xl hidden z-50 space-y-4">
    <div class="animate-spin rounded-full h-12 w-12 border-t-4 border-white"></div>
    <div>Switching to Main Page ...</div>
</div>

<!-- Mobile Overlay -->
<div id="overlay" class="fixed inset-0 bg-black bg-opacity-40 backdrop-blur-sm z-30 hidden md:hidden" onclick="toggleMenu()"></div>

<!-- Script -->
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
        const confirmLogout = confirm("You are about to switch to Main Page.");
        if (confirmLogout) {
            const overlay = document.getElementById("loadingOverlay");
            if (overlay) overlay.classList.remove("hidden");

            setTimeout(() => {
                window.location.href = targetUrl;
            }, 1200);
        }
    }
</script>