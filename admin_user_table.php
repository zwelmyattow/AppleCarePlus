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
    <title>AppleCare+ Admin User Table</title>
    <link href="https://cdn.jsdelivr.net/npm/tailwindcss@2.2.19/dist/tailwind.min.css" rel="stylesheet">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.0/css/all.min.css">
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

        html {
            scroll-behavior: smooth;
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
            <!-- Active/Selected Link -->
            <a href="admin_dashboard.php" class="p-2 rounded transition transform hover:scale-105 hover:bg-white hover:text-black">
                <i class="fa-solid fa-table-columns"></i> Dashboard
            </a>

            <!-- Hover Effects Applied -->
            <a href="add_product.php" class="p-2 rounded transition transform hover:scale-105 hover:bg-white hover:text-black">
                <i class="fa-solid fa-square-plus"></i> Add Product
            </a>

            <a href="product_table.php" class="p-2 rounded transition transform hover:scale-105 hover:bg-white hover:text-black">
                <i class="fa-solid fa-table"></i> Product Table
            </a>

            <a href="admin_user_table.php" class="p-2 rounded transition bg-white text-black font-semibold shadow">
                <i class="fa-solid fa-users"></i> User Table
            </a>
            <a href="admin_order_table.php" class="p-2 rounded transition transform hover:scale-105 hover:bg-white hover:text-black">
                <i class="fa-solid fa-cube"></i> Order Table
            </a>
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
    <div id="mainContent" class="p-4 pt-6 md:ml-64 transition-all duration-300 mb-6">
        <div class="overflow-x-auto bg-white rounded-lg shadow p-4">
            <?php
            require_once("AppleCarePlusdb.php");
            $protectedEmails = [
                'zwelmyattow2.0@gmail.com',
                'admin@example.com',
                'support@applecareplus.com',
                'akm@gmail.com',
                'life@gmail.com',
                'zmt@gmail.com'
            ];


            // Handle role update
            if ($_SERVER['REQUEST_METHOD'] === 'POST') {
                try {
                    if (isset($_POST['update_role_id']) && isset($_POST['role'])) {
                        $userId = $_POST['update_role_id'];
                        $newRole = $_POST['role'];

                        // Get email of the user trying to be updated
                        $stmt = $conn->prepare("SELECT email FROM users WHERE id = :id");
                        $stmt->bindParam(':id', $userId);
                        $stmt->execute();
                        $userEmail = $stmt->fetchColumn();

                        if (in_array($userEmail, $protectedEmails)) {
                            echo '<div class="alert-auto-close bg-yellow-100 text-yellow-800 p-2 rounded mb-2">This user cannot be updated.</div>';
                        } else {
                            $stmt = $conn->prepare("UPDATE users SET role = :role WHERE id = :id");
                            $stmt->bindParam(':role', $newRole);
                            $stmt->bindParam(':id', $userId);
                            $stmt->execute();
                            echo '<div class="alert-auto-close bg-green-100 text-green-800 p-2 rounded mb-2">Role updated successfully!</div>';
                        }
                    }
                    if (isset($_POST['delete_user_id'])) {
                        $deleteId = $_POST['delete_user_id'];

                        // Get email of the user trying to be deleted
                        $stmt = $conn->prepare("SELECT email FROM users WHERE id = :id");
                        $stmt->bindParam(':id', $deleteId);
                        $stmt->execute();
                        $userEmail = $stmt->fetchColumn();

                        if (in_array($userEmail, $protectedEmails)) {
                            echo '<p class="text-yellow-600">This user cannot be deleted.</p>';
                        } else {
                            $stmt = $conn->prepare("DELETE FROM users WHERE id = :id");
                            $stmt->bindParam(':id', $deleteId);
                            $stmt->execute();
                            echo '<p class="text-red-500">User deleted successfully!</p>';
                        }
                    }
                } catch (PDOException $e) {
                    echo '<p class="text-red-500">Error: ' . htmlspecialchars($e->getMessage()) . '</p>';
                }
            }
            // Fetch all users
            $stmt = $conn->query("SELECT id, username, email, role, created_at FROM users");
            $users = $stmt->fetchAll(PDO::FETCH_ASSOC);
            ?>
            <div class="max-w-7xl mx-auto bg-white p-6 rounded-xl shadow-md">

                <h1 class="text-3xl font-bold mb-8 text-gray-900 tracking-tight">AppleCare+ User Role Management</h1>
                <form method="GET" class="mb-4 flex flex-col sm:flex-row gap-3 sm:items-center">
                    <input type="text" name="search" placeholder="Search by username or email..."
                        value="<?= htmlspecialchars($_GET['search'] ?? '') ?>"
                        class="border border-gray-300 rounded px-4 py-2 w-full sm:w-64 focus:outline-none focus:ring-2 focus:ring-black" />
                    <!-- Search Button -->
                    <div class="flex flex-wrap gap-2">
                        <!-- Search Button -->
                        <button type="submit" class="w-32 bg-black text-white py-2 rounded hover:bg-gray-800 transition flex justify-center items-center gap-1">
                            <i class="fa fa-search"></i> Search
                        </button>

                        <!-- Reset Button -->
                        <button type="reset" onclick="window.location.href='?';" class="w-32 bg-blue-500 text-white py-2 rounded hover:bg-red-600 transition flex justify-center items-center gap-1">
                            <i class="fa-solid fa-eraser"></i> Reset
                        </button>
                    </div>


                    <?php
                    $search = $_GET['search'] ?? '';
                    if (!empty($search)) {
                        $stmt = $conn->prepare("SELECT id, username, email, role, created_at FROM users 
            WHERE username LIKE :search OR email LIKE :search");
                        $likeSearch = "%$search%";
                        $stmt->bindParam(':search', $likeSearch);
                        $stmt->execute();
                    } else {
                        $stmt = $conn->query("SELECT id, username, email, role, created_at FROM users");
                    }
                    $users = $stmt->fetchAll(PDO::FETCH_ASSOC);
                    ?>
                </form>

                <div class="overflow-x-auto">
                    <table class="min-w-full table-auto border-collapse border border-gray-300">
                        <thead>
                            <tr class="bg-gray-200 text-gray-700">
                                <th class="p-3 text-left">Username</th>
                                <th class="p-3 text-left">Email</th>
                                <th class="p-3 text-left">Role</th>
                                <th class="p-3 text-left">Created At</th>
                                <th class="p-3 text-left">Actions</th>
                            </tr>
                        </thead>
                        <tbody>
                            <?php foreach ($users as $user): ?>
                                <tr class="border-t border-gray-200 hover:bg-gray-50">
                                    <!-- Username Column -->
                                    <td class="p-3"><?= htmlspecialchars($user['username']) ?></td>

                                    <!-- Email Column -->
                                    <td class="p-3"><?= htmlspecialchars($user['email']) ?></td>

                                    <!-- Role Column -->
                                    <td class="p-3"><?= htmlspecialchars($user['role']) ?></td>

                                    <!-- Created At Column -->
                                    <td class="p-3"><?= htmlspecialchars($user['created_at']) ?></td>

                                    <!-- Actions Column -->
                                    <td class="p-3">
                                        <?php if (!in_array($user['email'], $protectedEmails)): ?>
                                            <div class="flex flex-col md:flex-row gap-2">
                                                <!-- Update Role Form -->
                                                <form method="POST" class="flex flex-col sm:flex-row gap-2">
                                                    <input type="hidden" name="update_role_id" value="<?= $user['id'] ?>">
                                                    <select name="role" class="border rounded px-2 py-1">
                                                        <option value="Admin" <?= $user['role'] === 'Admin' ? 'selected' : '' ?>>Admin</option>
                                                        <option value="User" <?= $user['role'] === 'User' ? 'selected' : '' ?>>User</option>
                                                    </select>
                                                    <button type="submit" class="bg-black hover:bg-blue-600 text-white px-3 py-1 rounded">
                                                        <i class="fa-solid fa-arrow-up-from-bracket"></i> Update
                                                    </button>
                                                </form>

                                                <!-- Delete User Form -->
                                                <form method="POST" onsubmit="return confirm('Are you sure you want to delete this user?');">
                                                    <input type="hidden" name="delete_user_id" value="<?= $user['id'] ?>">
                                                    <button type="submit" class="bg-red-500 hover:bg-red-600 text-white px-3 py-1 rounded">
                                                        <i class="fa-solid fa-trash"></i> Delete
                                                    </button>
                                                </form>
                                            </div>
                                        <?php else: ?>
                                            <span class="text-gray-500 italic">Protected User</span>
                                        <?php endif; ?>
                                    </td>
                                </tr>
                            <?php endforeach; ?>
                        </tbody>

                    </table>
                </div>
            </div>

        </div>
    </div>

    <!-- Back to Top Button -->
    <a id="backToTop" href="#top" class="hidden fixed bottom-4 right-4 bg-black text-white p-3 rounded-full shadow-md hover:bg-gray-800 transition">
        <svg xmlns="http://www.w3.org/2000/svg" class="w-6 h-6" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2">
            <path stroke-linecap="round" stroke-linejoin="round" d="M5 15l7-7 7 7" />
        </svg>
    </a>

    <footer class="bg-black text-white text-sm text-center py-4 mt-auto">
    &copy; <?php echo date("Y"); ?> AppleCare+ Admin Panel. All rights reserved.
    </footer>    <script>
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
        // Wait for DOM to load
        document.addEventListener('DOMContentLoaded', function() {
            // Select the alert
            const alertBox = document.querySelector('.alert-auto-close');

            if (alertBox) {
                // Auto-close after 3 seconds (3000 ms)
                setTimeout(() => {
                    alertBox.style.opacity = '0';
                    alertBox.style.transition = 'opacity 0.5s ease';

                    // Remove from DOM after fade out
                    setTimeout(() => {
                        alertBox.remove();
                    }, 500);
                }, 3000);
            }
        });
    </script>



</body>

</html>