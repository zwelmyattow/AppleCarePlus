    <style>
        #sidebar {
            transform: translateX(-100%);
            transition: transform 0.3s ease;
        }

        #sidebar.active {
            transform: translateX(0);
        }

        #sidebarOverlay.show {
            display: block;
        }

        #sidebarOverlay {
            display: none;
        }
    </style>


    <!-- Toggle Button (Visible on all screen sizes) -->


    <!-- Sidebar Overlay for mobile -->
    <div id="sidebarOverlay" class="fixed inset-0 bg-black bg-opacity-40 z-30 md:hidden" onclick="closeSidebar()"></div>

    <!-- Sidebar -->
    <div id="sidebar"
        class="bg-black text-white w-64 h-screen fixed top-0 left-0 z-40 flex flex-col p-4">
            <div class="fixed top-4 left-4 z-50">
        <button id="sidebarToggle" class="text-white bg-black p-2 rounded text-2xl">
            <i class="fas fa-bars"></i>
        </button>
    </div>

        <!-- Logo (invisible if needed) -->
        <div class="invisible">
            <img src="Pic/AppleCare+.png" width="150px" alt="AppleCare">
        </div>

        <!-- Navigation -->
        <nav class="flex flex-col space-y-4 mt-4">
            <a href="dashboard.php" class="hover:bg-gray-700 p-2 rounded transition">Dashboard</a>
            <a href="add_product.php" class="hover:bg-gray-700 p-2 rounded transition">Add Product</a>
            <a href="product_table.php" class="hover:bg-gray-700 p-2 rounded transition">Product Table</a>
            <a href="user_management.php" class="p-2 rounded transition bg-white text-black">User Table</a>
        </nav>

        <!-- Close Button -->
        <button onclick="closeSidebar()" class="mt-auto text-white text-2xl hover:text-red-500 transition self-end">
            <i class="fas fa-times"></i>
        </button>
    </div>

    <!-- Script -->
    <script>
        const toggleBtn = document.getElementById('sidebarToggle');
        const sidebar = document.getElementById('sidebar');
        const overlay = document.getElementById('sidebarOverlay');

        function openSidebar() {
            sidebar.classList.add('active');
            overlay.classList.add('show');
        }

        function closeSidebar() {
            sidebar.classList.remove('active');
            overlay.classList.remove('show');
        }

        toggleBtn?.addEventListener('click', () => {
            if (sidebar.classList.contains('active')) {
                closeSidebar();
            } else {
                openSidebar();
            }
        });

        window.addEventListener('DOMContentLoaded', () => {
            if (window.innerWidth >= 769) {
                sidebar.classList.add('active');
            }
        });
    </script>
