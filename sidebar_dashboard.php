<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8" />
    <meta name="viewport" content="width=device-width, initial-scale=1.0" />
    <link rel="icon" type="image/x-icon" href="Pic/AppleCarePlusLogo.jpg">
    <link href="https://cdn.jsdelivr.net/npm/tailwindcss@2.2.19/dist/tailwind.min.css" rel="stylesheet">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.0/css/all.min.css">
    <style>


        @media (max-width: 768px) {
            #mobileNav {
                max-height: 0;
                overflow: hidden;
                transition: max-height 0.4s ease;
            }

            #mobileNav.show {
                max-height: 500px;
            }
        }

        /* Sidebar Styles */
        #sidebar {
            transform: translateX(-100%);
            transition: transform 0.3s ease;
        }

        #sidebar.active {
            transform: translateX(0);
        }

        #sidebarOverlay {
            display: none;
        }

        #sidebarOverlay.show {
            display: block;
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
    </style>
</head>

<body class="bg-gray-100 text-gray-800">
    <!-- Background Overlay -->
    <div id="overlay" class="fixed inset-0 bg-black bg-opacity-40 backdrop-blur-sm z-30 hidden md:hidden" onclick="toggleMenu()"></div>

    <div id="sidebarOverlay" class="inset-0 bg-black bg-opacity-0 z-30 hidden md:hidden" onclick="closeSidebar()"></div>

    <!-- Mobile Overlay -->
    <div id="overlay" class="fixed inset-0 bg-black bg-opacity-40 backdrop-blur-sm z-30 hidden md:hidden" onclick="toggleMenu()"> </div>

    <!-- Sidebar -->
    <div id="sidebar" class="bg-black text-white w-64 h-screen fixed top-0 left-0 z-40 flex flex-col p-4">
        <!-- Sidebar Toggle Button for mobile -->


        <!-- Logo (invisible if needed) -->
        <div class="invisible">
            <img src="Pic/AppleCare+.png" width="150px" alt="AppleCare">
        </div>

        <!-- Sidebar Navigation -->
        <nav class="flex flex-col space-y-4 mt-14">
            <a href="admin_dashboard.php" class="hover:bg-white hover:text-black p-2 rounded transition"><i class="fa-solid fa-table-columns"></i> Dashboard</a>
            <a href="add_product.php" class="hover:bg-white hover:text-black p-2 rounded transition"><i class="fa-solid fa-square-plus"></i> Add Product</a>
            <a href="product_table.php" class="hover:bg-white hover:text-black p-2 rounded transition"> <i class="fa-solid fa-table"></i> Product Table</a>
            <a href="admin_user_table.php" class="p-2 rounded transition bg-white text-black"><i class="fa-solid fa-users"></i> User Table</a>
        </nav>

    </div>
            <!-- Back to Top Button -->
            <a id="backToTop" href="#top" class="hidden fixed bottom-4 right-4 bg-black text-white p-3 rounded-full shadow-md hover:bg-gray-800 transition">
                <svg xmlns="http://www.w3.org/2000/svg" class="w-6 h-6" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2">
                    <path stroke-linecap="round" stroke-linejoin="round" d="M5 15l7-7 7 7" />
                </svg>
            </a>
            <script>
                const toggleBtn = document.getElementById('sidebarToggle');
                const sidebar = document.getElementById('sidebar');
                const sidebarOverlay = document.getElementById('sidebarOverlay');
                const mainContent = document.getElementById('mainContent');
                const backToTop = document.getElementById("backToTop");

                // Function to open sidebar
                function openSidebar() {
                    sidebar.classList.add('active');
                    sidebarOverlay.classList.add('show');
                    mainContent.classList.remove('ml-0');
                    mainContent.classList.add('md:ml-64');

                    // Automatically close sidebar after 5 seconds on mobile (adjust as needed)
                    if (window.innerWidth <= 768) {
                        setTimeout(() => {
                            closeSidebar();
                        }, 5000); // Auto close after 5 seconds
                    }
                }

                // Function to close sidebar
                function closeSidebar() {
                    sidebar.classList.remove('active');
                    sidebarOverlay.classList.remove('show');
                    mainContent.classList.remove('md:ml-64');
                    mainContent.classList.add('ml-0');
                }

                // Toggle sidebar on button click
                toggleBtn?.addEventListener('click', () => {
                    const isActive = sidebar.classList.contains('active');
                    if (isActive) {
                        closeSidebar();
                    } else {
                        openSidebar();
                    }
                });

                // Close sidebar when overlay is clicked
                sidebarOverlay?.addEventListener('click', (event) => {
                    if (event.target === sidebarOverlay) {
                        closeSidebar();
                    }
                });

                // Close sidebar if clicked anywhere outside the sidebar (only on mobile)
                document.addEventListener('click', function(event) {
                    if (window.innerWidth <= 768) { // Only run on mobile
                        // Check if the clicked element is not the sidebar or the toggle button
                        if (!sidebar.contains(event.target) && !toggleBtn.contains(event.target)) {
                            closeSidebar();
                        }
                    }
                });
                // Make the sidebar visible on desktop page load
                window.addEventListener('load', () => {
                    if (window.innerWidth > 768) {
                        // Ensure the sidebar is visible on desktop by adding the 'active' class
                        sidebar.classList.add('active');
                        sidebarOverlay.classList.add('show');
                        mainContent.classList.remove('ml-0');
                        mainContent.classList.add('md:ml-64');
                    }
                });

            </script>



</body>

</html>