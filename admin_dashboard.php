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
            <button onclick="showLoadingAndRedirect('AC+_for_admin.php')" class="flex items-center w-full px-6 py-3 border-b border-gray-100 hover:bg-gray-100 text-gray-900 font-medium transition">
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
            <a href="admin_dashboard.php" class="p-2 rounded transition bg-white text-black font-semibold shadow">
                <i class="fa-solid fa-table-columns"></i> Dashboard
            </a>

            <!-- Hover Effects Applied -->
            <a href="add_product.php" class="p-2 rounded transition transform hover:scale-105 hover:bg-white hover:text-black">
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
    <div id="mainContent" class="p-4 pt-6 md:ml-64 transition-all duration-300 mb-6">
        <div class="overflow-x-auto bg-white rounded-lg shadow p-6 mt-4 mb-16">
            <?php
            require_once("AppleCarePlusdb.php");
            $stmt = $conn->prepare("SELECT COUNT(*) AS total_users FROM users");
            $stmt->execute();
            $totalUsersRow = $stmt->fetch();
            $totalUsers = $totalUsersRow['total_users'];

            $stmt = $conn->prepare("SELECT COUNT(*) AS total_admins FROM users WHERE role = 'admin'");
            $stmt->execute();
            $totalAdminsRow = $stmt->fetch();
            $totalAdmins = $totalAdminsRow['total_admins'];

            $stmt = $conn->prepare("SELECT COUNT(*) AS active_users FROM users WHERE last_activity > NOW() - INTERVAL 30 MINUTE");
            $stmt->execute();
            $activeUsersRow = $stmt->fetch();
            $activeUsers = $activeUsersRow['active_users'];
            ?>

            <h1 class="text-3xl font-bold mb-8 text-gray-900 tracking-tight">AppleCare+ Dashboard</h1>

            <div class="bg-gradient-to-r from-blue-500 to-blue-700 text-white p-6 rounded-xl shadow-lg flex items-center justify-between hover:scale-105 transition-transform duration-300">
                <div class="grid grid-cols-1 sm:grid-cols-3 gap-4">
                    <!-- Total Users -->
                    <div class="flex items-center justify-between bg-white p-4 rounded-xl shadow hover:shadow-md transition">
                        <div>
                            <h2 class="text-sm font-medium text-gray-500">Total Users</h2>
                            <p class="text-2xl font-bold text-gray-800"><?php echo $totalUsers; ?></p>
                        </div>
                        <div class="text-indigo-500 text-3xl">
                            <i class="fa-solid fa-users"></i>
                        </div>
                    </div>

                    <!-- Total Admins -->
                    <div class="flex items-center justify-between bg-white p-4 rounded-xl shadow hover:shadow-md transition">
                        <div>
                            <h2 class="text-sm font-medium text-gray-500">Total Admins</h2>
                            <p class="text-2xl font-bold text-blue-600"><?php echo $totalAdmins; ?></p>
                        </div>
                        <div class="text-blue-600 text-3xl">
                            <i class="fa-solid fa-user-shield"></i>
                        </div>
                    </div>

                    <!-- Active Users -->
                    <div class="flex items-center justify-between bg-white p-4 rounded-xl shadow hover:shadow-md transition">
                        <div>
                            <h2 class="text-sm font-medium text-gray-500">Active Users</h2>
                            <p class="text-2xl font-bold text-green-600"><?php echo $activeUsers; ?></p>
                        </div>
                        <div class="text-green-600 text-3xl">
                            <i class="fa-solid fa-user-check"></i>
                        </div>
                    </div>
                </div>
            </div>
            <?php
            // Total accessories
            $stmt = $conn->prepare("SELECT COUNT(*) AS total_accessories FROM accessories");
            $stmt->execute();
            $totalAccessoriesRow = $stmt->fetch();
            $totalAccessories = $totalAccessoriesRow['total_accessories'];
            $stmt = $conn->prepare("SELECT COUNT(*) AS total_accessories FROM accessories");
            $stmt->execute();
            $totalAccessories = $stmt->fetch()['total_accessories'];

            // Total Orders
            $stmt = $conn->prepare("SELECT COUNT(*) AS total_orders FROM orders");
            $stmt->execute();
            $totalOrders = $stmt->fetch()['total_orders'];

            // Total Repair Bookings
            $stmt = $conn->prepare("SELECT COUNT(*) AS total_repairs FROM repairs");
            $stmt->execute();
            $totalRepairs = $stmt->fetch()['total_repairs'];

            // Total Purchased Protection Plans
            $stmt = $conn->prepare("SELECT COUNT(*) AS total_protection_plans FROM user_protection_plan");
            $stmt->execute();
            $totalProtectionPlans = $stmt->fetch()['total_protection_plans'];

            // Total Revenue from all orders
            $stmt = $conn->prepare("SELECT SUM(total_price) AS total_revenue FROM orders WHERE status IN ('Completed', 'Shipped')");
            $stmt->execute();
            $totalRevenueRow = $stmt->fetch();
            $totalRevenue = $totalRevenueRow['total_revenue'] ?? 0;
            // All Used Payment Methods (Ranked)
            $stmt = $conn->prepare("SELECT payment_method, COUNT(*) AS method_count 
                        FROM orders 
                        WHERE payment_method IS NOT NULL AND payment_method != ''
                        GROUP BY payment_method 
                        ORDER BY method_count DESC");
            $stmt->execute();
            $allPaymentMethods = $stmt->fetchAll(PDO::FETCH_ASSOC);

            // Get order status counts
            $stmt = $conn->query("SELECT status, COUNT(*) as count FROM orders GROUP BY status");
            $statusCounts = [];
            while ($row = $stmt->fetch(PDO::FETCH_ASSOC)) {
                $statusCounts[$row['status']] = $row['count'];
            }

            // Accessories by category
            $stmt = $conn->prepare("SELECT category, COUNT(*) as count FROM accessories GROUP BY category");
            $stmt->execute();
            $accessoryCounts = $stmt->fetchAll(PDO::FETCH_ASSOC);
            ?>
            <!-- Total Revenue -->
            <div class="flex items-center justify-between bg-green-600 text-white p-4 rounded-xl shadow hover:shadow-md transition mt-6">
                <div>
                    <h2 class="text-sm font-medium text-white">Total Revenue</h2>
                    <p class="text-2xl font-bold text-white">$<?php echo number_format($totalRevenue, 2); ?></p>
                </div>
                <div class="text-white text-3xl">
                    <i class="fa-solid fa-dollar-sign"></i>
                </div>
            </div>
            <div class="grid grid-cols-1 sm:grid-cols-4 gap-4 mt-6">
                <!-- Total Accessories -->
                <div class="flex items-center justify-between bg-blue-600 text-white p-4 rounded-xl shadow hover:shadow-md transition">
                    <div>
                        <h2 class="text-sm font-medium text-white">Total Accessories</h2>
                        <p class="text-2xl font-bold text-white"><?php echo $totalAccessories; ?></p>
                    </div>
                    <div class="text-white text-3xl">
                        <i class="fa-solid fa-boxes-stacked"></i>
                    </div>
                </div>

                <!-- Dynamic Category Boxes -->
                <?php
                // Color and icon mapping per category (customize as needed)
                $categoryStyles = [
                    'Audio' => ['color' => 'text-purple-600', 'icon' => 'fa-headphones'],
                    'Cable' => ['color' => 'text-yellow-500', 'icon' => 'fa-usb'],
                    'Case' => ['color' => 'text-pink-600', 'icon' => 'fa-mobile-screen-button'],
                    'Charger' => ['color' => 'text-blue-600', 'icon' => 'fa-bolt'],
                    'Keyboard' => ['color' => 'text-green-600', 'icon' => 'fa-keyboard'],
                    'Magsafe' => ['color' => 'text-indigo-600', 'icon' => 'fa-magnet'],
                    'Mosue' => ['color' => 'text-gray-600', 'icon' => 'fa-computer-mouse'],
                    'Protector' => ['color' => 'text-green-600', 'icon' => 'fa-shield-halved'],
                    'Stylus' => ['color' => 'text-red-500', 'icon' => 'fa-pen'],
                    'Trackpad' => ['color' => 'text-teal-500', 'icon' => 'fa-hand-pointer']
                ];

                foreach ($accessoryCounts as $item):
                    $cat = ucfirst(strtolower($item['category']));
                    $count = $item['count'];
                    $style = $categoryStyles[$cat] ?? ['color' => 'text-gray-500', 'icon' => 'fa-box'];

                    echo '
        <div class="flex items-center justify-between bg-white p-4 rounded-xl shadow hover:shadow-md transition">
            <div>
                <h2 class="text-sm font-medium text-gray-500">' . htmlspecialchars($cat) . '</h2>
                <p class="text-2xl font-bold ' . $style['color'] . '">' . htmlspecialchars($count) . '</p>
            </div>
            <div class="' . $style['color'] . ' text-3xl">
                <i class="fa-solid ' . $style['icon'] . '"></i>
            </div>
        </div>';
                endforeach;
                ?>
            </div>
            <!-- All Used Payment Methods -->
            <div class="bg-white rounded-xl shadow p-6 mt-10">
                <h2 class="text-xl font-semibold mb-4 text-gray-800">Used Payment Methods (Ranked)</h2>
                <div class="grid grid-cols-1 sm:grid-cols-2 md:grid-cols-3 gap-4">
                    <?php
                    $rank = 1;
                    foreach ($allPaymentMethods as $method):
                    ?>
                        <div class="flex items-center justify-between bg-gray-100 p-4 rounded-lg shadow hover:shadow-md transition">
                            <div>
                                <h3 class="text-lg font-semibold text-gray-700">#<?php echo $rank++; ?> - <?php echo htmlspecialchars($method['payment_method']); ?></h3>
                                <p class="text-sm text-gray-500"><?php echo $method['method_count']; ?> orders</p>
                            </div>
                            <div class="text-indigo-500 text-2xl">
                                <i class="fa-solid fa-wallet"></i>
                            </div>
                        </div>
                    <?php endforeach; ?>
                </div>
            </div>

            <div class="grid grid-cols-1 sm:grid-cols-2 md:grid-cols-4 gap-4 mt-6">
                <!-- Total Orders -->
                <div class="flex items-center justify-between bg-indigo-600 text-white p-4 rounded-xl shadow hover:shadow-md transition">
                    <div>
                        <h2 class="text-sm font-medium text-white">Total Orders</h2>
                        <p class="text-2xl font-bold text-white"><?php echo $totalOrders; ?></p>
                    </div>
                    <div class="text-white text-3xl">
                        <i class="fa-solid fa-cart-shopping"></i>
                    </div>
                </div>

                <!-- Total Repair Bookings -->
                <div class="flex items-center justify-between bg-red-600 text-white p-4 rounded-xl shadow hover:shadow-md transition">
                    <div>
                        <h2 class="text-sm font-medium text-white">Total Repair Bookings</h2>
                        <p class="text-2xl font-bold text-white"><?php echo $totalRepairs; ?></p>
                    </div>
                    <div class="text-white text-3xl">
                        <i class="fa-solid fa-screwdriver-wrench"></i>
                    </div>
                </div>
                <!-- Purchased Protection Plans -->
                <div class="flex items-center justify-between bg-white p-4 rounded-xl shadow hover:shadow-md transition">
                    <div>
                        <h2 class="text-sm font-medium text-gray-500">Protection Plans</h2>
                        <p class="text-2xl font-bold text-red-600"><?php echo $totalProtectionPlans; ?></p>
                    </div>
                    <div class="text-red-600 text-3xl">
                        <i class="fa-solid fa-shield-heart"></i>
                    </div>
                </div>
            </div>
            <!-- Order Status Chart (Bar Chart) -->
            <div class="bg-white rounded-xl shadow p-4 mt-8 max-w-xl mx-auto ml-7">
                <h2 class="text-lg font-semibold mb-2 text-gray-800 text-center">Order Status Overview</h2>
                <canvas id="orderStatusChart" width="400" height="220" style="max-width:400px;max-height:220px;"></canvas>
            </div>
            <div class="grid grid-cols-2 sm:grid-cols-3 md:grid-cols-5 gap-4 mt-8">
                <?php
                $statusColors = [
                    'Pending' => 'bg-yellow-100 text-yellow-800 border-yellow-300',
                    'Processing' => 'bg-blue-100 text-blue-800 border-blue-300',
                    'Shipped' => 'bg-indigo-100 text-indigo-800 border-indigo-300',
                    'Completed' => 'bg-green-100 text-green-800 border-green-300',
                    'Cancelled' => 'bg-red-100 text-red-800 border-red-300',
                ];
                $statusIcons = [
                    'Pending' => 'fa-hourglass-half',
                    'Processing' => 'fa-gears',
                    'Shipped' => 'fa-truck-fast',
                    'Completed' => 'fa-circle-check',
                    'Cancelled' => 'fa-circle-xmark',
                ];
                $allStatuses = ['Completed', 'Pending', 'Processing', 'Shipped', 'Cancelled'];
                foreach ($allStatuses as $status):
                    $count = $statusCounts[$status] ?? 0;
                    $color = $statusColors[$status] ?? 'bg-gray-200 text-gray-700 border-gray-300';
                    $icon = $statusIcons[$status] ?? 'fa-box';
                ?>
                    <div class="mb-6 flex flex-col items-center justify-center p-5 rounded-xl shadow border-2 <?php echo $color; ?> hover:scale-105 transition-transform duration-200">
                        <span class="mb-2 text-3xl">
                            <i class="fa-solid <?php echo $icon; ?>"></i>
                        </span>
                        <span class="text-lg font-semibold tracking-wide"><?php echo $status; ?></span>
                        <span class="text-2xl font-bold mt-1"><?php echo $count; ?></span>
                    </div>
                <?php endforeach; ?>

            </div>




            </main>
        </div>
    </div> <!-- End of #mainContent and main dashboard content -->

    <!-- Footer: Place this just before </body> -->
    <footer class="w-full bg-black text-white text-center p-4 text-sm mt-10">
        &copy; <?php echo date("Y"); ?> AppleCare+ Admin Panel. All rights reserved.
    </footer>

</body>

</html>
<script src="https://cdn.jsdelivr.net/npm/chart.js"></script>




<!-- Back to Top Button -->
<a id="backToTop" href="#top" class="hidden fixed bottom-4 right-4 bg-black text-white p-3 rounded-full shadow-md hover:bg-gray-800 transition">
    <svg xmlns="http://www.w3.org/2000/svg" class="w-6 h-6" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2">
        <path stroke-linecap="round" stroke-linejoin="round" d="M5 15l7-7 7 7" />
    </svg>
</a>
<script>
    // Prepare PHP data for JS
    const statusLabels = <?php echo json_encode($allStatuses); ?>;
    const statusData = <?php
                        $data = [];
                        foreach ($allStatuses as $s) {
                            $data[] = isset($statusCounts[$s]) ? (int)$statusCounts[$s] : 0;
                        }
                        echo json_encode($data);
                        ?>;
    const statusColors = [
        '#facc15', // Pending (yellow)
        '#3b82f6', // Processing (blue)
        '#6366f1', // Shipped (indigo)
        '#22c55e', // Completed (green)
        '#ef4444' // Cancelled (red)
    ];

    // Draw the chart as a bar chart
    const ctx = document.getElementById('orderStatusChart').getContext('2d');
    new Chart(ctx, {
        type: 'bar',
        data: {
            labels: statusLabels,
            datasets: [{
                label: 'Orders',
                data: statusData,
                backgroundColor: statusColors,
                borderColor: statusColors,
                borderWidth: 1
            }]
        },
        options: {
            responsive: true,
            plugins: {
                legend: {
                    display: false
                }
            },
            scales: {
                y: {
                    beginAtZero: true,
                    ticks: {
                        precision: 0
                    }
                }
            }
        }
    });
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
</div>

</body>

</html>