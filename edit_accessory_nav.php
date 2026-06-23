
    <header class="bg-black text-white p-3 z-50">
        <div class="relative flex items-center justify-center">
            <!-- Sidebar Toggle (absolute left) -->
            <div class="absolute left-4 z-50">
                <button id="sidebarToggle" class="text-white bg-black p-2 rounded text-2xl">
                    <i class="fas fa-bars"></i>
                </button>
            </div>

            <!-- Centered Logo -->
            <h1 class="text-2xl font-semibold" id="imgforlogo">
                <a href="">
                    <img src="Pic/AppleCare+.png" width="180px" alt="AppleCare">
                </a>
            </h1>

            <!-- Nav Menu (absolute right) -->
            <nav class="absolute right-4 hidden md:flex items-center space-x-4 nav-menu">
                <a href="#plans" class="px-3 py-1 rounded hover:bg-white hover:text-black hover:scale-105 transition-all duration-300">N <i class="fa-solid fa-bell"></i> tifications</a>
                <div class="relative">
                    <button onclick="toggleDropdown()" class="px-3 py-1 border border-white rounded transition-all duration-300 hover:bg-white hover:text-black hover:scale-105">
                        Switch Page <i class="fa-solid fa-repeat"></i>
                    </button>
                    <div id="adminDropdown" class="absolute right-0 mt-2 bg-white text-black rounded shadow-lg hidden z-50 min-w-[160px]">
                        <button onclick="showLoadingAndRedirect3('profile_admin.php')" class="block w-full text-left px-4 py-2 hover:bg-gray-200">Profile</button>

                        <button onclick="showLoadingAndRedirect('AC+_for_admin.php')" class="block w-full text-left px-4 py-2 hover:bg-gray-200">Main Page</button>
                        <button onclick="showLoadingAndRedirect2('logout.php')" class="block w-full text-left px-4 py-2 hover:bg-red-100 text-red-500">Logout</button>

                    </div>
                </div>
            </nav>

            <!-- Mobile Hamburger Icon (absolute right, for small screens) -->
            <button class="hamburger md:hidden absolute right-4" onclick="toggleMenu()" id="hamburgerBtn" aria-label="Toggle navigation">
                <span></span>
                <span></span>
                <span></span>
            </button>
        </div>


        <!-- Mobile Nav -->
        <nav id="mobileNav" class="md:hidden flex-col bg-black w-full absolute top-full left-0 z-40">
            <a href="#plans" class="px-4 py-1 rounded border-b border-gray-700 hover:bg-white hover:text-black transition">N <i class="fa-solid fa-bell"></i> tifications</a>
            <button onclick="showLoadingAndRedirect3('profile_admin.php')" class="px-4 py-1 rounded border-b border-gray-700 hover:bg-white hover:text-black transition">Profile</button>

            <button onclick="showLoadingAndRedirect('AC+_for_admin.php')" class="px-4 py-1 rounded border-b border-gray-700 hover:bg-white hover:text-black transition">Main Page</button>
            <button onclick="showLoadingAndRedirect2('logout.php')" class="px-4 py-1 rounded border-b border-gray-700 hover:bg-white hover:text-black transition">Logout</button>
        </nav>
    </header>