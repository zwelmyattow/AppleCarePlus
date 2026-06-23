<?php
include_once('AppleCarePlusdb.php');
$accessory_id = $_GET['id'];
$success = false;

$sql = "SELECT * FROM accessories WHERE id = :id";
$stmt = $conn->prepare($sql);
$stmt->bindParam(':id', $accessory_id, PDO::PARAM_INT);
$stmt->execute();
$accessory = $stmt->fetch(PDO::FETCH_ASSOC);

if (!$accessory) {
    die('Accessory not found');
}

// ✅ Fetch categories for dropdown
$categories = [];
$cat_stmt = $conn->prepare("SELECT DISTINCT category FROM accessories ORDER BY category ASC");
$cat_stmt->execute();
$categories = $cat_stmt->fetchAll(PDO::FETCH_COLUMN);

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
            margin-left: 0;
            margin-top: 60px;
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
    </style>
</head>

<body class="bg-gray-100 text-gray-800">
    <?php include('edit_accessory_nav.php') ?>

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
        </nav>


    </div>

    <!-- Main Content Area -->
    <div class="main-content">
        <main id="mainContent" class="p-4 pt-6 md:ml-64 transition-all duration-300 mb-6">
            <div class="overflow-x-auto bg-white rounded-lg shadow p-4">
                <div class="bg-white p-6 rounded-lg shadow-md">
                    <?php
                    ob_start();  // Start output buffering

                    include('AppleCarePlusdb.php');

                    if (!isset($_GET['id'])) {
                        die('Accessory ID not specified');
                    }

                    $accessory_id = $_GET['id'];
                    $success = false;

                    $sql = "SELECT * FROM accessories WHERE id = :id";
                    $stmt = $conn->prepare($sql);
                    $stmt->bindParam(':id', $accessory_id, PDO::PARAM_INT);
                    $stmt->execute();
                    $accessory = $stmt->fetch(PDO::FETCH_ASSOC);

                    if (!$accessory) {
                        die('Accessory not found');
                    }

                    if ($_SERVER['REQUEST_METHOD'] === 'POST') {
                        $name = $_POST['name'];
                        $category = $_POST['category'];
                        $price = $_POST['price'];
                        $stock_quantity = $_POST['stock_quantity'];
                        $description = $_POST['description'];

                        // Handle image upload
                        $image_url = $accessory['image_url'];  // Keep existing image by default

                        if (isset($_FILES['image_file']) && $_FILES['image_file']['error'] === 0) {
                            $targetDir = "uploads/";
                            if (!is_dir($targetDir)) {
                                mkdir($targetDir, 0755, true);
                            }
                            $fileName = time() . '_' . basename($_FILES["image_file"]["name"]);
                            $targetPath = $targetDir . $fileName;

                            if (move_uploaded_file($_FILES["image_file"]["tmp_name"], $targetPath)) {
                                $image_url = $targetPath;
                            } else {
                                echo '<div class="text-red-500">Failed to upload image.</div>';
                            }
                        }

                        // Update the database
                        $update_sql = "UPDATE accessories SET name = :name, category = :category, price = :price, stock_quantity = :stock_quantity, image_url = :image_url, description = :description WHERE id = :id";
                        $update_stmt = $conn->prepare($update_sql);
                        $update_stmt->bindParam(':name', $name);
                        $update_stmt->bindParam(':category', $category);
                        $update_stmt->bindParam(':price', $price);
                        $update_stmt->bindParam(':stock_quantity', $stock_quantity);
                        $update_stmt->bindParam(':image_url', $image_url);
                        $update_stmt->bindParam(':description', $description);
                        $update_stmt->bindParam(':id', $accessory_id, PDO::PARAM_INT);
                        $update_stmt->execute();

                        // Update local accessory array for form repopulation
                        $accessory = [
                            'name' => $name,
                            'category' => $category,
                            'price' => $price,
                            'stock_quantity' => $stock_quantity,
                            'image_url' => $image_url,
                            'description' => $description
                        ];
                        $success = true;
                    }

                    ?>

                    <?php if ($success): ?>
                        <div id="successMessage" class="mb-4 p-4 bg-green-100 text-green-800 rounded border border-green-300 transition-opacity duration-500">
                            ✅ Accessory updated successfully.
                        </div>
                        <a href="product_table.php" class="inline-block bg-blue-500 text-white px-4 py-2 rounded hover:bg-blue-600 transition mb-6">
                            <i class="fa-solid fa-arrow-left"></i> Back to Product Table
                        </a>
                    <?php endif; ?>


                    <div class="bg-white p-6 rounded-lg shadow-md">
                        <h2 class="text-2xl font-semibold mb-4 text-gray-800">Edit Accessory</h2>

                        <form action="" method="POST" enctype="multipart/form-data" class="space-y-4">
                            <div class="space-y-2">
                                <label for="name" class="block text-gray-700">Name:</label>
                                <input type="text" name="name" id="name" class="w-full p-2 border border-gray-300 rounded" value="<?= htmlspecialchars($accessory['name']) ?>" required>
                            </div>
                            <!-- Add inside your form -->
                            <div class="space-y-2">
                                <label for="description" class="block text-gray-700">Description:</label>
                                <textarea name="description" id="description" rows="4" class="w-full p-2 border border-gray-300 rounded" required><?= htmlspecialchars($accessory['description']) ?></textarea>
                            </div>

                            <div class="space-y-2">
                                <label for="category" class="block text-gray-700">Category:</label>
                                <select name="category" id="category" class="w-full p-2 border border-gray-300 rounded" required>
                                    <option value="" disabled>Select a category</option>
                                    <?php foreach ($categories as $cat): ?>
                                        <option value="<?= htmlspecialchars($cat) ?>" <?= $cat == $accessory['category'] ? 'selected' : '' ?>>
                                            <?= htmlspecialchars($cat) ?>
                                        </option>
                                    <?php endforeach; ?>
                                </select>
                            </div>

                            <div class="space-y-2">
                                <label for="price" class="block text-gray-700">Price:</label>
                                <input type="number" step="0.01" name="price" id="price" class="w-full p-2 border border-gray-300 rounded" value="<?= htmlspecialchars($accessory['price']) ?>" required>
                            </div>
                            <div class="space-y-2">
                                <label for="stock_quantity" class="block text-gray-700">Stock Quantity:</label>
                                <input type="number" name="stock_quantity" id="stock_quantity" class="w-full p-2 border border-gray-300 rounded" value="<?= htmlspecialchars($accessory['stock_quantity']) ?>" required>
                            </div>
                            <div class="space-y-2">
                                <label for="image_file" class="block text-gray-700">Image:</label>
                                <input type="file" name="image_file" accept="image/*" class="block w-full text-sm text-gray-900 border border-gray-300 rounded-lg cursor-pointer focus:outline-none">
                                <p class="text-sm text-gray-500">Current: <?= htmlspecialchars($accessory['image_url']) ?></p>
                                <img src="<?= htmlspecialchars($accessory['image_url']) ?>" alt="Current Image" class="w-20 h-20 rounded object-cover">
                            </div>

                            <button type="submit" class="bg-blue-500 text-white px-4 py-2 rounded hover:bg-blue-600 transition">Save Changes</button>
                        </form>
                    </div>

                    <?php ob_end_flush(); ?>
                </div>
            </div>
        </main>
    </div>





    <!-- Back to Top Button -->
    <a id="backToTop" href="#top" class="hidden fixed bottom-4 right-4 bg-black text-white p-3 rounded-full shadow-md hover:bg-gray-800 transition">
        <svg xmlns="http://www.w3.org/2000/svg" class="w-6 h-6" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2">
            <path stroke-linecap="round" stroke-linejoin="round" d="M5 15l7-7 7 7" />
        </svg>
    </a>

    <!-- Footer -->
    <footer class="fixed bottom-0 left-0 w-full bg-black text-white text-center p-4">
        <p>&copy; 2025 AppleCare+. All rights reserved.</p>
    </footer>
    <script>
        document.addEventListener("DOMContentLoaded", function() {
            const successMessage = document.getElementById("successMessage");
            if (successMessage) {
                setTimeout(() => {
                    successMessage.style.opacity = "0";
                    setTimeout(() => successMessage.style.display = "none", 500); // After fade-out
                }, 3000); // Visible for 3 seconds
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