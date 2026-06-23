<?php
// Include your database connection
session_start();
include 'AppleCarePlusdb.php'; // defines $conn
$isFriday = (date('N') == 5); // 5 = Friday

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

            <a href="admin_user_table.php" class="p-2 rounded transition transform hover:scale-105 hover:bg-white hover:text-black">
                <i class="fa-solid fa-users"></i> User Table
            </a>
            <a href="admin_order_table.php" class="p-2 rounded transition bg-white text-black font-semibold shadow">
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
    <div id="mainContent" class="p-4 md:ml-64 transition-all duration-300">

        <div class="overflow-x-auto bg-white rounded-lg shadow p-3">

            <?php

            $whereClauses = [];
            $params = [];

            if (!empty($_GET['username'])) {
                $whereClauses[] = "users.username LIKE :username";
                $params[':username'] = "%" . $_GET['username'] . "%";
            }

            if (!empty($_GET['order_date'])) {
                $whereClauses[] = "DATE(orders.order_date) = :order_date";
                $params[':order_date'] = $_GET['order_date'];
            }

            if (!empty($_GET['status'])) {
                $whereClauses[] = "orders.status = :status";
                $params[':status'] = $_GET['status'];
            }
            if (!empty($_GET['payment_method'])) {
                $whereClauses[] = "orders.payment_method = :payment_method";
                $params[':payment_method'] = $_GET['payment_method'];
            }


            // Friday discount filter
            $fridayOnly = isset($_GET['friday_discount']) && $_GET['friday_discount'] === '1';
            if ($fridayOnly) {
                $whereClauses[] = "DAYOFWEEK(orders.order_date) = 6"; // 6 = Friday in MySQL (1=Sunday)
            }

            $whereSQL = $whereClauses ? "WHERE " . implode(" AND ", $whereClauses) : "";

            $sql = "SELECT
    orders.id AS order_id,
    users.username,
    GROUP_CONCAT(CONCAT(accessories.name, ' x', order_details.quantity) SEPARATOR '<br>') AS accessories_list,
SUM(order_details.quantity * 
    IF(accessories.is_promoted = 1 AND accessories.discount_percent > 0,
       accessories.price * (1 - accessories.discount_percent / 100),
       accessories.price)
) AS total_price,
    orders.order_date,
    orders.note,
    orders.status,
    orders.payment_method

        FROM orders
        JOIN users ON orders.user_id = users.id
        JOIN order_details ON orders.id = order_details.order_id
        JOIN accessories ON order_details.accessory_id = accessories.id
        $whereSQL
        GROUP BY orders.id, users.username, orders.order_date
        ORDER BY orders.order_date DESC";

            $stmt = $conn->prepare($sql);
            $stmt->execute($params);
            $orders = $stmt->fetchAll(PDO::FETCH_ASSOC);
            ?>

            <!-- Main container -->
            <div class="overflow-x-auto bg-white rounded-2xl shadow-lg p-6">
                <div class="max-w-6xl mx-auto font-sans" style="font-family: -apple-system, BlinkMacSystemFont, 'Segoe UI', Roboto, 'Helvetica Neue', sans-serif;">
                    <h1 class="text-3xl font-bold mb-8 text-gray-900 tracking-tight">All Orders</h1>
                    <?php if (isset($_SESSION['notification'])): ?>
                        <div class="alert-auto-close mb-6 bg-green-600 text-white px-6 py-3 rounded shadow-lg">
                            <?php echo htmlspecialchars($_SESSION['notification']); ?>
                        </div>
                        <?php unset($_SESSION['notification']); ?>
                    <?php endif; ?>
                    <form method="GET" class="mb-6 flex flex-wrap gap-4 items-center">
                        <input type="text" name="username" placeholder="Search by Username"
                            value="<?php echo isset($_GET['username']) ? htmlspecialchars($_GET['username']) : ''; ?>"
                            class="border rounded px-4 py-2 shadow-sm focus:outline-none focus:ring focus:border-blue-300" />

                        <input type="date" name="order_date"
                            value="<?php echo isset($_GET['order_date']) ? htmlspecialchars($_GET['order_date']) : ''; ?>"
                            class="border rounded px-4 py-2 shadow-sm focus:outline-none focus:ring focus:border-blue-300" />

                        <select name="payment_method"
                            class="border rounded px-4 py-2 shadow-sm focus:outline-none focus:ring focus:border-blue-300">
                            <option value="">All Payment Methods</option>
                            <?php
                            $methods = ['Cash on Delivery', 'Credit Card', 'Apple Pay', 'KBZ Pay', 'Wave Pay'];
                            foreach ($methods as $method) {
                                $selected = (isset($_GET['payment_method']) && $_GET['payment_method'] === $method) ? 'selected' : '';
                                echo "<option value=\"$method\" $selected>$method</option>";
                            }
                            ?>
                        </select>
                        <select name="status"
                            class="border rounded px-4 py-2 shadow-sm focus:outline-none focus:ring focus:border-blue-300">
                            <option value="">All Statuses</option>
                            <?php
                            $statuses = ['Pending', 'Processing', 'Shipped', 'Completed', 'Cancelled'];
                            foreach ($statuses as $status) {
                                $selected = (isset($_GET['status']) && $_GET['status'] === $status) ? 'selected' : '';
                                echo "<option value=\"$status\" $selected>$status</option>";
                            }
                            ?>
                        </select>



                        <!-- Friday Discount Filter -->
                        <label class="flex items-center gap-2">
                            <input type="checkbox" name="friday_discount" value="1"
                                <?php if ($fridayOnly) echo 'checked'; ?> />
                            <span class="text-sm">Friday Discount Only</span>
                        </label>

                        <div class="flex flex-wrap gap-2">
                            <button type="submit"
                                class="w-32 bg-black text-white py-2 rounded hover:bg-gray-800 transition flex justify-center items-center gap-1">
                                <i class="fa fa-search"></i> Search
                            </button>

                            <button type="reset" onclick="window.location.href='?';"
                                class="w-32 bg-blue-500 text-white py-2 rounded hover:bg-red-600 transition flex justify-center items-center gap-1">
                                <i class="fa-solid fa-eraser"></i> Reset
                            </button>
                        </div>
                    </form>

                    <div class="overflow-x-auto">
                        <table class="w-full bg-white border border-gray-200 rounded-xl shadow-sm overflow-hidden text-sm">
                            <thead class="bg-gray-100 text-gray-600 uppercase text-xs tracking-wider">
                                <tr>
                                    <th class="px-6 py-4 text-left border-gray-200 align-middle">Order ID</th>
                                    <th class="px-6 py-4 text-left border-gray-200 align-middle">Username</th>
                                    <th class="px-6 py-4 text-left border-gray-200 align-middle">Accessories</th>
                                    <th class="px-6 py-4 text-right border-gray-200 align-middle">Total Price</th>
                                    <th class="px-6 py-4 text-left border-gray-200 align-middle">Note</th>
                                    <th class="px-6 py-4 text-left border-gray-200 align-middle">Payment Method</th>

                                    <th class="px-6 py-4 text-left border-gray-200 align-middle">Order Date</th>
                                    <th class="px-6 py-4 text-left border-gray-200 align-middle">Status / Action</th>
                                </tr>
                            </thead>
                            <tbody class="text-gray-800">
                                <?php if ($orders): ?>
                                    <?php foreach ($orders as $row): ?>
                                        <tr class="hover:bg-gray-50 transition duration-200 border-t border-gray-100">
                                            <td class="px-6 py-4 font-semibold align-middle"><?php echo $row['order_id']; ?></td>
                                            <td class="px-6 py-4 align-middle"><?php echo htmlspecialchars($row['username']); ?></td>
                                            <td class="px-6 py-4 align-middle max-w-lg" title="<?php echo strip_tags($row['accessories_list']); ?>">
                                                <?php echo strip_tags($row['accessories_list'], '<br>'); ?>
                                            </td>
                                            <td class="px-6 py-4 text-right font-semibold align-middle text-green-600">
                                                <?php
                                                $orderIsFriday = (date('N', strtotime($row['order_date'])) == 5);
                                                if ($orderIsFriday):
                                                    $discountedTotal = $row['total_price'] * 0.9;
                                                ?>
                                                    <span class="line-through text-gray-400 mr-2">
                                                        $<?= number_format($row['total_price'], 2); ?>
                                                    </span>
                                                    <span class="text-green-700 font-bold">
                                                        $<?= number_format($discountedTotal, 2); ?>
                                                    </span>
                                                <?php else: ?>
                                                    $<?= number_format($row['total_price'], 2); ?>
                                                <?php endif; ?>

                                            </td>

                                            <td class="px-6 py-4 align-middle"><?php echo htmlspecialchars($row['note']); ?></td>
                                            <td class="px-6 py-4 align-middle"><?php echo htmlspecialchars($row['payment_method']); ?></td>

                                            <td class="px-6 py-4 align-middle"><?php echo date('M d, Y', strtotime($row['order_date'])); ?></td>
                                            <td class="px-6 py-4 align-middle">
                                                <div class="flex flex-col gap-2 md:flex-row md:items-center">
                                                    <!-- Update Status Form -->
                                                    <form method="POST" action="update_order_status.php" class="flex items-center gap-2">
                                                        <input type="hidden" name="order_id" value="<?php echo $row['order_id']; ?>">
                                                        <select name="status" class="border px-2 py-1 rounded text-sm">
                                                            <?php
                                                            $statuses = ['Pending', 'Processing', 'Shipped', 'Completed', 'Cancelled'];
                                                            foreach ($statuses as $status) {
                                                                $selected = ($row['status'] === $status) ? 'selected' : '';
                                                                echo "<option value=\"$status\" $selected>$status</option>";
                                                            }
                                                            ?>
                                                        </select>
                                                        <button type="submit"
                                                            class="text-white bg-green-600 hover:bg-green-700 px-3 py-1 rounded text-sm flex items-center gap-1"
                                                            title="Update Status">
                                                            <i class="fa fa-check"></i>
                                                        </button>
                                                    </form>
                                                    <!-- Delete Order Button -->
                                                    <form method="POST" action="delete_order.php"
                                                        onsubmit="return confirm('Are you sure you want to delete this order?');">
                                                        <input type="hidden" name="order_id" value="<?php echo $row['order_id']; ?>">
                                                        <button type="submit"
                                                            class="text-white bg-red-600 hover:bg-red-700 px-3 py-1 rounded text-sm flex items-center gap-1"
                                                            title="Delete Order">
                                                            <i class="fa fa-trash"></i>
                                                        </button>
                                                    </form>
                                                </div>
                                            </td>
                                        </tr>
                                    <?php endforeach; ?>
                                <?php else: ?>
                                    <tr>
                                        <td colspan="8" class="px-6 py-8 text-center text-gray-400 italic">No orders found.</td>
                                    </tr>
                                <?php endif; ?>
                            </tbody>
                        </table>
                    </div>
                </div>
            </div>
        </div>
    </div>

    <!-- Footer -->
    <footer class=" bottom-0 left-0 w-full bg-black text-white text-center p-4 text-sm">
        &copy; <?php echo date("Y"); ?> AppleCare+ Admin Panel. All rights reserved.
    </footer>

    <!-- Back to Top Button -->
    <a id="backToTop" href="#top" class="hidden fixed bottom-4 right-4 bg-black text-white p-3 rounded-full shadow-md hover:bg-gray-800 transition">
        <svg xmlns="http://www.w3.org/2000/svg" class="w-6 h-6" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2">
            <path stroke-linecap="round" stroke-linejoin="round" d="M5 15l7-7 7 7" />
        </svg>
    </a>
    <script>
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