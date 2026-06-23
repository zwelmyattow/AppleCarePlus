<?php
// Include your database connection
include 'AppleCarePlusdb.php'; // defines $conn
if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_POST['mark_read_id'])) {
    $markId = (int) $_POST['mark_read_id'];
    $updateStmt = $conn->prepare("UPDATE contact_form SET is_read = 1 WHERE id = :id");
    $updateStmt->execute(['id' => $markId]);
    // Refresh the page after marking as read to update the table
    header("Location: " . $_SERVER['REQUEST_URI']);
    exit;
}


// Initialize variables
$search = $_GET['search'] ?? '';
$sql = "SELECT * FROM contact_form";
$params = [];

// If search is provided, add WHERE condition
if (!empty($search)) {
    $sql .= " WHERE name LIKE :search OR email LIKE :search OR device LIKE :search OR message LIKE :search";
    $params['search'] = '%' . $search . '%';
}

// Fetch unread messages count using $conn
$stmt = $conn->query("SELECT COUNT(*) AS unread_count FROM contact_form WHERE is_read = 0");
$unread = $stmt->fetch(PDO::FETCH_ASSOC);
$unreadCount = $unread['unread_count'] ?? 0;

// Fetch messages (after search filter)
$sql .= " ORDER BY submitted_at DESC";
$stmt = $conn->prepare($sql);
$stmt->execute($params);
$messages = $stmt->fetchAll(PDO::FETCH_ASSOC);
?>
<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8" />
    <meta name="viewport" content="width=device-width, initial-scale=1.0" />
    <link rel="icon" type="image/x-icon" href="Pic/AppleCarePlusLogo.jpg">
    <link href="https://cdn.jsdelivr.net/npm/tailwindcss@2.2.19/dist/tailwind.min.css" rel="stylesheet">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.0/css/all.min.css">
    <title>AppleCare+ Admin Dashboard</title>
    <style>
        /* Make the navbar fixed at the top */
        header {
            position: fixed;
            top: 0;
            left: 0;
            width: 100%;
            z-index: 50;
            background-color: black;
            /* Ensure background color for visibility */
            padding: 1rem 0;
            /* Add some padding to the navbar */
        }

        body {
            margin-top: 50px;
            /* Adjust this value according to the navbar height */
        }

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

        #mainContent {
            min-height: 100vh;
            /* Ensure the main content takes at least the full height of the viewport */
        }

        tbody tr {
            min-height: 50px;
            /* Minimum height for each table row */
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

        /* Main content area styles */
        .main-content {
            margin-top: 90px;
            /* Initially no left margin */
            padding: 20px;
            background-color: rgb(255, 255, 255);
            transition: margin-left 0.3s ease, width 0.3s ease;
        }

        /* Main content should adjust when sidebar is active */
        .main-content.sidebar-active {
            margin-left: 16rem;
            /* Adjust this value based on the width of your sidebar */
            transition: margin-left 0.3s ease;
        }


        /* Add styles for the form */
        .accessory-form {
            max-width: 900px;
            /* Restrict the width of the form */
            margin: 0 auto;
            /* Center the form */
            padding: 20px;
            background-color: rgb(233, 233, 233);
            /* Light background for the form */
            border-radius: 8px;
            /* Rounded corners */
            box-shadow: 0 2px 10px rgba(0, 0, 0, 0.1);
            /* Subtle shadow */
        }

        .form-label {
            font-size: 16px;
            margin-bottom: 8px;
            display: block;
        }

        .form-input,
        .form-textarea {
            width: 100%;
            padding: 8px;
            margin-bottom: 15px;
            /* Adds space between inputs */
            border: 1px solid #ddd;
            border-radius: 4px;
        }

        .form-textarea {
            resize: vertical;
            min-height: 55px;
        }

        .price-stock-container {
            display: flex;
            justify-content: space-between;
            gap: 20px;
        }

        .price-container,
        .stock-container {
            flex: 1;
        }

        .submit-button {
            width: 100%;
            padding: 12px;
            color: white;
            font-size: 16px;
            border: none;
            border-radius: 4px;
            cursor: pointer;
        }

        .submit-button:hover {
            background-color: rgb(0, 0, 0);
        }

        .submit-button:active {
            background-color: #3e8e41;
        }

        .styled-select {
            appearance: none;
            /* Remove default arrow in most browsers */
            background: white url("data:image/svg+xml,%3Csvg fill='none' stroke='%23999' stroke-width='2' viewBox='0 0 24 24' xmlns='http://www.w3.org/2000/svg'%3E%3Cpath stroke-linecap='round' stroke-linejoin='round' d='M19 9l-7 7-7-7'%3E%3C/path%3E%3C/svg%3E") no-repeat right 0.75rem center / 1em 1em;
            cursor: pointer;
        }

        .styled-select:hover {
            border-color: #2563eb;
            /* Tailwind's blue-600 */
        }

        .styled-select:focus {
            border-color: #2563eb;
            box-shadow: 0 0 0 3px rgba(59, 130, 246, 0.4);
            /* blue glow */
            outline: none;
        }
    </style>
</head>

<body class="bg-gray-100 text-gray-800">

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

            <!-- Nav Menu (absolute right, Apple style) -->
            <nav class="absolute right-4 hidden md:flex items-center space-x-3 nav-menu">
                <!-- Notifications (Apple style) -->
                <a href="customer_message.php" class="relative flex items-center px-4 py-1 rounded-full hover:bg-gray-200 hover:text-black transition-all duration-200 font-medium text-base">
                    <i class="fa-solid fa-bell mr-1"></i>
                    Notifications
                    <?php if ($unreadCount > 0): ?>
                        <span class="absolute top-0 right-0 bg-red-600 text-white text-xs font-semibold rounded-full px-1.5 border-2 border-white shadow mr-4" style="transform: translate(60%,-40%);">
                            <?= $unreadCount ?>
                        </span>
                    <?php endif; ?>
                </a>

                <!-- Switch Page Dropdown (Apple style) -->
                <div class="relative">
                    <button onclick="toggleDropdown()" class="flex items-center px-4 py-1 rounded-full border border-gray-300 bg-white text-black hover:bg-gray-200 transition-all duration-200 font-medium text-base shadow-sm">
                        <span class="mr-1"><i class="fa-solid fa-arrow-right-arrow-left mr-1"></i>Switch Page</span>
                        <i class="fa-solid fa-chevron-down text-xs"></i>
                    </button>
                    <div id="adminDropdown" class="absolute right-0 mt-2 bg-white text-black rounded-xl shadow-2xl hidden z-50 min-w-[180px] border border-gray-200 overflow-hidden">
                        <button onclick="showLoadingAndRedirect3('profile_admin.php')" class="block w-full text-left px-5 py-2 hover:bg-gray-100 transition">
                            <i class="fa-solid fa-user mr-2 text-gray-600"></i>Profile
                        </button>
                        <button onclick="showLoadingAndRedirect('AC+_for_admin.php')" class="block w-full text-left px-5 py-2 hover:bg-gray-100 transition">
                            <i class="fa-solid fa-house mr-2 text-blue-600"></i>Main Page
                        </button>
                        <button onclick="showLoadingAndRedirect2('logout.php')" class="block w-full text-left px-5 py-2 hover:bg-red-100 text-red-500 transition">
                            <i class="fa-solid fa-arrow-right-from-bracket mr-2"></i>Logout
                        </button>
                    </div>
                </div>
            </nav>

            <!-- Mobile Hamburger Icon -->
            <button class="hamburger md:hidden absolute right-4" onclick="toggleMenu()" id="hamburgerBtn" aria-label="Toggle navigation">
                <span></span>
                <span></span>
                <span></span>
            </button>
        </div>

        <!-- Mobile Nav (Apple Style) -->
        <nav id="mobileNav" class="md:hidden flex-col bg-white w-full absolute top-full left-0 z-40 shadow-lg rounded-b-xl border-t border-gray-200">
            <a href="customer_message.php" class="relative flex items-center px-6 py-3 border-b border-gray-100 hover:bg-gray-100 text-gray-900 font-medium transition">
                <i class="fa-solid fa-bell mr-3 text-gray-700"></i> Notifications
                <?php if ($unreadCount > 0): ?>
                    <span class="absolute top-2 right-6 bg-red-600 text-white text-xs font-semibold rounded-full px-2 py-0.5 shadow">
                        <?= $unreadCount ?>
                    </span>
                <?php endif; ?>
            </a>
            <button onclick="showLoadingAndRedirect3('profile_test.php')" class="flex items-center w-full px-6 py-3 border-b border-gray-100 hover:bg-gray-100 text-gray-900 font-medium transition">
                <i class="fa-solid fa-user mr-3 text-gray-700"></i> Profile
            </button>
            <button onclick="showLoadingAndRedirect('admin_user_manage.php')" class="flex items-center w-full px-6 py-3 border-b border-gray-100 hover:bg-gray-100 text-gray-900 font-medium transition">
                <i class="fa-solid fa-house mr-2 text-blue-600"></i>Main Page
            </button>
            <button onclick="showLoadingAndRedirect2('logout.php')" class="flex items-center w-full px-6 py-3 hover:bg-gray-100 text-red-600 font-medium transition">
                <i class="fa-solid fa-arrow-right-from-bracket mr-3 text-red-500"></i> Logout
            </button>
        </nav>
    </header>

    <!-- Background Overlay -->
    <div id="overlay" class="fixed inset-0 bg-black bg-opacity-40 backdrop-blur-sm z-30 hidden md:hidden" onclick="toggleMenu()"></div>


    <!-- Loading Overlay -->
    <div id="loadingOverlay" class="fixed inset-0 bg-black bg-opacity-80 flex flex-col items-center justify-center text-white text-2xl hidden z-50 space-y-4">
        <div class="animate-spin rounded-full h-12 w-12 border-t-4 border-white"></div>
        <div>Switching to Main Page ...</div>
    </div>
    <div id="loadingOverlay2" class="fixed inset-0 bg-black bg-opacity-80 flex flex-col items-center justify-center text-white text-2xl hidden z-50 space-y-4">
        <div class="animate-spin rounded-full h-12 w-12 border-t-4 border-white"></div>
        <div>Logging Out ...</div>
    </div>
    <div id="loadingOverlay3" class="fixed inset-0 bg-black bg-opacity-80 flex flex-col items-center justify-center text-white text-2xl hidden z-50 space-y-4">
        <div class="animate-spin rounded-full h-12 w-12 border-t-4 border-white"></div>
        <div>Switching to Profile Page ...</div>
    </div>
    <div id="sidebarOverlay" class="inset-0 bg-black bg-opacity-0 z-30 hidden md:hidden" onclick="closeSidebar()"></div>

    <!-- Mobile Overlay -->
    <div id="mobileOverlay" class="fixed inset-0 bg-black bg-opacity-40 backdrop-blur-sm z-30 hidden md:hidden" onclick="toggleMenu()"> </div>

    <!-- Sidebar -->
    <div id="sidebar" class="bg-black text-white w-64 h-screen fixed top-0 left-0 z-40 flex flex-col p-4">
        <!-- Sidebar Toggle Button for mobile -->


        <!-- Logo (invisible if needed) -->
        <div class="invisible">
            <img src="Pic/AppleCare+.png" width="150px" alt="AppleCare">
        </div>

        <!-- Sidebar Navigation -->
        <nav class="flex flex-col space-y-4 mt-14">
            <!-- Active/Selected Link -->
            <a href="admin_dashboard.php" class="p-2 rounded transition transform hover:scale-105 hover:bg-white hover:text-black">
                <i class="fa-solid fa-table-columns"></i> Dashboard
            </a>

            <!-- Hover Effects Applied -->
            <a href="add_product.php" class="p-2 rounded transition bg-white text-black font-semibold shadow">
                <i class="fa-solid fa-square-plus"></i> Add Product
            </a>

            <a href="product_table.php" class="p-2 rounded transition transform hover:scale-105 hover:bg-white hover:text-black">
                <i class="fa-solid fa-table"></i> Product Table
            </a>

            <a href="admin_user_table.php" class="p-2 rounded transition transform hover:scale-105 hover:bg-white hover:text-black">
                <i class="fa-solid fa-users"></i> User Table
            </a>
            <a href="admin_order_table.php" class="p-2 rounded transition transform hover:scale-105 hover:bg-white hover:text-black">
                <i class="fa-solid fa-cube"></i> Order Table
            </a>
            <a href="admin_protection_plan_view.php" class="p-2 rounded transition transform hover:scale-105 hover:bg-white hover:text-black">
                <i class="fa-solid fa-user-shield"></i> Protection Plan
            </a>
            <a href="admin_repairs.php" class="p-2 rounded transition transform hover:scale-105 hover:bg-white hover:text-black">
                <i class="fa-solid fa-toolbox"></i> Repair Booking
            </a>
                        <a href="admin_customer_review.php" class="p-2 rounded transition transform hover:scale-105 hover:bg-white hover:text-black">
                <i class="fa-solid fa-note-sticky"></i> Customer Reviews
            </a>
        </nav>


    </div>

    <!-- Main Content Area -->
    <div class="main-content mb-20">
        <!-- ✅ FORM START -->
        <form action="process_add_accessory.php" method="POST" enctype="multipart/form-data" class="accessory-form space-y-6 text-base bg-white shadow-2xl rounded-2xl border border-gray-200 p-10 max-w-xl mx-auto">

            <!-- ✅ SUCCESS OR ERROR MESSAGE (compact size) -->
            <?php if (isset($_GET['success'])): ?>
                <div class="success-message bg-green-50 text-green-700 border border-green-200 rounded-lg text-base p-3 mb-2 flex items-center gap-2">
                    <i class="fa-solid fa-check-circle text-green-500"></i>
                    Accessory added successfully!
                </div>
            <?php elseif (isset($_GET['error']) && $_GET['error'] === 'upload'): ?>
                <div class="error-message bg-red-50 text-red-700 border border-red-200 rounded-lg text-base p-3 mb-2 flex items-center gap-2">
                    <i class="fa-solid fa-xmark-circle text-red-500"></i>
                    Failed to upload image.
                </div>
            <?php elseif (isset($_GET['error']) && $_GET['error'] === 'db'): ?>
                <div class="error-message bg-red-50 text-red-700 border border-red-200 rounded-lg text-base p-3 mb-2 flex items-center gap-2">
                    <i class="fa-solid fa-xmark-circle text-red-500"></i>
                    Failed to insert accessory into database.
                </div>
            <?php endif; ?>

            <h1 class="text-3xl font-semibold mb-8 text-gray-900 tracking-tight flex items-center gap-3">
                <i class="fa-solid fa-square-plus text-blue-600"></i>
                Add Products to Accessories
            </h1>

            <!-- Name Field -->
            <div>
                <label for="name" class="form-label block mb-2 text-gray-800 font-medium">Name</label>
                <input type="text" name="name" id="name" class="form-input w-full px-4 py-2 text-base border border-gray-300 rounded-lg focus:ring-2 focus:ring-blue-500 focus:border-blue-500 transition" required placeholder="Enter accessory name">
            </div>

            <!-- Description Field -->
            <div>
                <label for="description" class="form-label block mb-2 text-gray-800 font-medium">Description</label>
                <textarea name="description" id="description" class="form-textarea w-full px-4 py-2 text-base border border-gray-300 rounded-lg focus:ring-2 focus:ring-blue-500 focus:border-blue-500 transition resize-none" required placeholder="Provide a brief description"></textarea>
            </div>

            <!-- Category Field -->
            <div>
                <label for="category" class="form-label block mb-2 text-gray-800 font-medium">Category</label>
                <select name="category" id="category" class="styled-select w-full px-4 py-2 text-base border border-gray-300 rounded-lg shadow-sm focus:outline-none focus:ring-2 focus:ring-blue-500 focus:border-blue-500 transition" required>
                    <option value="" disabled selected>Select category</option>
                    <option value="Accessory">Accessory</option>

                    <option value="Audio">Audio</option>
                    <option value="Cable">Cable</option>
                    <option value="Case">Case</option>
                    <option value="Charger">Charger</option>
                    <option value="Keyboard">Keyboard</option>
                    <option value="Magsafe">Magsafe</option>
                    <option value="Mouse">Mouse</option>
                    <option value="Protector">Protector</option>
                    <option value="Stylus">Stylus</option>
                    <option value="Trackpad">Trackpad</option>
                </select>
            </div>

            <!-- Price and Stock Quantity Fields -->
            <div class="flex flex-col md:flex-row gap-6">
                <div class="flex-1">
                    <label for="price" class="form-label block mb-2 text-gray-800 font-medium">Price</label>
                    <input type="number" step="0.01" name="price" id="price" class="form-input w-full px-4 py-2 text-base border border-gray-300 rounded-lg focus:ring-2 focus:ring-blue-500 focus:border-blue-500 transition" required placeholder="Enter price">
                </div>
                <div class="flex-1">
                    <label for="stock_quantity" class="form-label block mb-2 text-gray-800 font-medium">Stock Quantity</label>
                    <input type="number" name="stock_quantity" id="stock_quantity" class="form-input w-full px-4 py-2 text-base border border-gray-300 rounded-lg focus:ring-2 focus:ring-blue-500 focus:border-blue-500 transition" required placeholder="Enter stock quantity">
                </div>
            </div>

            <!-- Image Upload -->
            <div>
                <label for="image" class="form-label block mb-2 text-gray-800 font-medium flex items-center gap-2">
                    <i class="fa-solid fa-image text-blue-500"></i> Image
                </label>
                <input type="file" name="image" id="image" class="form-input w-full px-4 py-2 text-base border border-gray-300 rounded-lg focus:ring-2 focus:ring-blue-500 focus:border-blue-500 transition bg-gray-50" accept="image/*" required>
            </div>

            <!-- Submit Button -->
            <button type="submit" class="submit-button w-full bg-black text-white px-6 py-3 rounded-lg font-semibold text-base hover:bg-gray-900 transition mt-4 shadow">
                Add Accessory
            </button>
        </form>
    </div>



    <!-- Back to Top Button -->
    <a id="backToTop" href="#top" class="hidden fixed bottom-4 right-4 bg-black text-white p-3 rounded-full shadow-md hover:bg-gray-800 transition">
        <svg xmlns="http://www.w3.org/2000/svg" class="w-6 h-6" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2">
            <path stroke-linecap="round" stroke-linejoin="round" d="M5 15l7-7 7 7" />
        </svg>
    </a>

    </div> <!-- End of #mainContent and main dashboard content -->

    <!-- Footer: Place this just before </body> -->
    <footer class=" bottom-0 w-full bg-black text-white text-center p-4 text-sm pt-30">
        &copy; <?php echo date("Y"); ?> AppleCare+ Admin Panel. All rights reserved.
    </footer>
</body>

</html>
<script>
    setTimeout(() => {
        const successMsg = document.querySelector('.success-message');
        const errorMsg = document.querySelector('.error-message');
        if (successMsg) successMsg.style.display = 'none';
        if (errorMsg) errorMsg.style.display = 'none';
    }, 3000);
    // Toggle mobile menu visibility when hamburger icon is clicked
    function toggleMenu() {
        const mobileNav = document.getElementById('mobileNav');
        const hamburgerBtn = document.getElementById('hamburgerBtn');
        const overlay = document.getElementById('overlay');

        mobileNav.classList.toggle('show'); // Toggle mobile nav visibility
        overlay.classList.toggle('show'); // Show overlay for closing the menu

        // Toggle the hamburger icon animation
        hamburgerBtn.classList.toggle('active');
    }

    function toggleDropdown() {
        const dropdown = document.getElementById("adminDropdown");
        dropdown.classList.toggle("hidden");
    }
    window.addEventListener('click', function(e) {
        const dropdown = document.getElementById("adminDropdown");
        const button = e.target.closest("button");
        if (!dropdown.contains(e.target) && (!button || !button.textContent.includes("Switch Page"))) {
            dropdown.classList.add("hidden");
        }
    });
    const toggleBtn = document.getElementById('sidebarToggle');
    const sidebar = document.getElementById('sidebar');
    const sidebarOverlay = document.getElementById('sidebarOverlay');
    const mainContent = document.getElementById('mainContent');
    const backToTop = document.getElementById("backToTop");

    // Function to open sidebar
    function openSidebar() {
        sidebar.classList.add('active');
        sidebarOverlay.classList.add('show');
        mainContent.classList.add('sidebar-active'); // Add this class to shift the form when the sidebar is open
    }

    // Function to close sidebar
    function closeSidebar() {
        sidebar.classList.remove('active');
        sidebarOverlay.classList.remove('show');
        mainContent.classList.remove('sidebar-active');
    }

    toggleBtn.addEventListener('click', function() {
        if (sidebar.classList.contains('active')) {
            closeSidebar();
        } else {
            openSidebar();
        }
    });

    // Function to toggle sidebar visibility
    function toggleSidebar() {
        sidebar.classList.toggle('active');
        sidebarOverlay.classList.toggle('show');
        mainContent.classList.toggle('sidebar-active'); // Toggle the class here
    }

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


    // Show back to top button on scroll
    window.addEventListener("scroll", () => {
        if (window.scrollY > 200) {
            backToTop.classList.remove("hidden");
        } else {
            backToTop.classList.add("hidden");
        }
    });

    function showLoadingAndRedirect(pageUrl) {
        // Show the loading overlay
        document.getElementById('loadingOverlay').classList.remove('hidden');

        // After a short delay, redirect to the new page
        setTimeout(function() {
            window.location.href = pageUrl; // Redirect to the page
        }, 2000); // Wait 2 seconds (adjust as necessary)
    }


    function showLoadingAndRedirect(targetUrl) {
        const confirmLogout = confirm("You are about to enter Main page.");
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
</script>
</div>


</body>

</html>