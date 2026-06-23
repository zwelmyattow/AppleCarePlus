<?php
session_start();
include 'AppleCarePlusdb.php';
$isFriday = (date('N') == 5); // 5 = Friday
$lang = $_SESSION['lang'] ?? 'en';
$lang_data = include "lang/{$lang}.php";


// Input sanitization
$search = isset($_GET['search']) ? trim($_GET['search']) : '';
$sort = $_GET['sort'] ?? 'default';
$filter_category = $_GET['category'] ?? 'all';

$sql = "SELECT * FROM accessories WHERE 1"; // Always true starter
$params = [];

// 🔍 Search Filter
if (!empty($search)) {
    $sql .= " AND (name LIKE :search OR description LIKE :search)";
    $params['search'] = '%' . $search . '%';
}

// 🟦 Category Filter (IMPORTANT: Add this before sorting)
if ($filter_category !== 'all') {
    $sql .= " AND category = :category";
    $params['category'] = $filter_category;
}
// 💡 In Stock Only Filter
if (isset($_GET['in_stock']) && $_GET['in_stock'] == '1') {
    $sql .= " AND stock_quantity > 0";
}

// 💰 Price Range Filter
$min_price = isset($_GET['min_price']) && is_numeric($_GET['min_price']) ? $_GET['min_price'] : null;
$max_price = isset($_GET['max_price']) && is_numeric($_GET['max_price']) ? $_GET['max_price'] : null;

if ($min_price !== null) {
    $sql .= " AND price >= :min_price";
    $params['min_price'] = $min_price;
}
if ($max_price !== null) {
    $sql .= " AND price <= :max_price";
    $params['max_price'] = $max_price;
}

// 🧠 Auto sort by lowest price if a price filter is used but no sort is explicitly selected
if (($min_price !== null || $max_price !== null) && $sort === 'default') {
    $sort = 'price_asc';
}

// 🔽 Sorting (AFTER all filters)
switch ($sort) {
    case 'price_asc':
        $sql .= " ORDER BY price ASC";
        break;
    case 'price_desc':
        $sql .= " ORDER BY price DESC";
        break;
    case 'date_newest':
        $sql .= " ORDER BY created_at DESC";
        break;
    case 'date_oldest':
        $sql .= " ORDER BY created_at ASC";
        break;
    default:
        $sql .= " ORDER BY id DESC"; // fallback
        break;
}
// Fetch distinct categories for the category filter dropdown
$categoryStmt = $conn->query("SELECT DISTINCT category FROM accessories ORDER BY category ASC");
$categories = $categoryStmt->fetchAll(PDO::FETCH_COLUMN);


// ✅ Execute query
$stmt = $conn->prepare($sql);
$stmt->execute($params);
$accessories = $stmt->fetchAll(PDO::FETCH_ASSOC);


?>



<!DOCTYPE html>
<html>

<head>
    <meta charset="UTF-8" />
    <meta name="viewport" content="width=device-width, initial-scale=1.0" />
    <meta name="description" content="AppleCare+ is a trusted E-Commerce platform in Myanmar that offers official Apple accessories, repair bookings, and protection plans." />
    <meta name="robots" content="index, follow">
    <title>Apple Authorized Accessories | AppleCare+</title>
    <link rel="icon" type="image/x-icon" href="Pic/AppleCarePlusLogo.jpg">
    <link href="https://cdn.jsdelivr.net/npm/tailwindcss@2.2.19/dist/tailwind.min.css" rel="stylesheet">
    <style>
        .fade-in {
            animation: fadeIn 1.2s cubic-bezier(0.4, 0, 0.2, 1) both;
        }

        @keyframes fadeIn {
            from {
                opacity: 0;
                transform: translateY(20px) scale(0.98);
            }

            to {
                opacity: 1;
                transform: translateY(0) scale(1);
            }
        }

        /* Responsive nav styles for mobile */
        @media (max-width: 768px) {
            .nav-links {
                display: none;
                position: absolute;
                top: 100%;
                left: 0;
                background-color: black;
                width: 100%;
                text-align: center;
                z-index: 10;
            }

            .nav-links a {
                padding: 12px;
                border-top: 1px solid white;
                display: block;
                color: white;
            }

            .nav-links.show {
                display: block;
            }

            .hamburger {
                display: block;
                background-color: transparent;
                border: none;
                cursor: pointer;
            }

            .hamburger span {
                display: block;
                width: 25px;
                height: 3px;
                margin: 5px auto;
                background-color: white;
                transition: 0.3s;
            }
        }

        html {
            scroll-behavior: smooth;
        }

        /* Smooth transition for modal visibility */
        #loginModal {
            transition: opacity 0.3s ease, transform 0.3s ease;
        }

        /* Ensure the modal box has a consistent width */
        .modal-box {
            width: 100%;
            max-width: 400px;
            /* Set a fixed max width for consistency */
            padding: 20px;
            /* Padding for spacing */
        }

        /* Ensure both forms have the same width and padding */
        #loginForm,
        #signUpForm {
            width: 100%;
            padding: 20px;
            /* Same padding for both forms */
        }

        /* Set the same visibility transition for both forms */
        #loginForm,
        #signUpForm {
            transition: opacity 0.3s ease, transform 0.3s ease;
        }

        .scale-95 {
            transform: scale(0.95);
        }

        .scale-100 {
            transform: scale(1);
        }

        .opacity-100 {
            opacity: 1;
        }

        /* Underline hover effect for toggle text */
        #toggleText button {
            position: relative;
            display: inline-block;
            text-decoration: none;
            font-weight: bold;
        }

        /* Underline effect with bounce */
        #toggleText button::after {
            content: "";
            position: absolute;
            bottom: -2px;
            left: 0;
            width: 100%;
            height: 2px;
            background-color: black;
            transform: scaleX(0);
            /* Initial state: not visible */
            transform-origin: bottom right;
            transition: transform 0.3s ease-out;
        }

        /* Apply underline on hover with bounce */
        #toggleText button:hover::after {
            transform: scaleX(1);
            /* Make the line full width */
            transform-origin: bottom left;
            /* Origin shift for smooth animation */
            animation: bounce 0.4s ease;
        }

        /* Keyframes for the bounce effect */
        @keyframes bounce {
            0% {
                transform: scaleX(0.5);
                /* Start with the line smaller */
            }

            50% {
                transform: scaleX(1.2);
                /* Make the line a bit larger for bounce */
            }

            100% {
                transform: scaleX(1);
                /* End at full size */
            }
        }

        .accessory {
            height: 100%;
            display: flex;
            flex-direction: column;
        }
    </style>
</head>

<body id="top">

    <?php include('nav_bar_for_accessories.php') ?>
    <?php if ($isFriday): ?>
        <div class="bg-yellow-300 text-black text-center py-4 font-bold text-lg shadow">
            <?= htmlspecialchars(string: $lang_data['promotion_title']) ?>
        </div>
    <?php endif; ?>
    <section id="filter" class="py-16 bg-gray-100 fade-in bg-white text-black font-sans leading-relaxed tracking-wide">
        <div class="max-w-6xl mx-auto text-center px-4">
            <h3 class="text-3xl font-bold mb-10 text-gray-800">Apple Accessories</h3>

            <!-- Accessory Filter Section -->
            <div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-3 gap-6 mb-5 px-4">

                <!-- Apple Watch Accessories Filter -->
                <div onclick="filterCategory('accessory')"
                    class="group bg-white p-5 rounded-2xl shadow-md hover:shadow-xl transition duration-300 text-center cursor-pointer">
                    <img src="Pic/sport-band-white.png" alt="Apple Watch Accessories"
                        class="w-full h-44 object-contain mb-3 rounded-md transition-transform duration-300 group-hover:scale-105">
                    <h4 class="text-lg font-semibold text-gray-800">Apple Watch Accessories</h4>
                    <p class="text-sm text-gray-500">Bands, Chargers & More</p>
                </div>

                <!-- Phone Case Filter -->
                <div onclick="filterCategory('case')"
                    class="group bg-white p-5 rounded-2xl shadow-md hover:shadow-xl transition duration-300 text-center cursor-pointer">
                    <img src="Pic/case.jpg" alt="Phone Cases"
                        class="w-full h-44 object-contain mb-3 rounded-md transition-transform duration-300 group-hover:scale-105">
                    <h4 class="text-lg font-semibold text-gray-800">Phone Cases</h4>
                    <p class="text-sm text-gray-500">Clear, Matte, MagSafe Cases</p>
                </div>

                <!-- MagSafe Filter -->
                <div onclick="filterCategory('magsafe')"
                    class="group bg-white p-5 rounded-2xl shadow-md hover:shadow-xl transition duration-300 text-center cursor-pointer">
                    <img src="Pic/magsafe.png" alt="MagSafe Accessories"
                        class="w-full h-44 object-contain mb-3 rounded-md transition-transform duration-300 group-hover:scale-105">
                    <h4 class="text-lg font-semibold text-gray-800">MagSafe Accessories</h4>
                    <p class="text-sm text-gray-500">MagSafe Chargers & Mounts</p>
                </div>

            </div>


            <!-- Apple Style Search + Sort Form -->
            <form method="GET" class="mt-10 w-full max-w-3xl mx-auto px-4">
                <div class="flex flex-col gap-6">

                    <!-- Search Row: input + buttons -->
                    <div class="flex flex-col sm:flex-row gap-3 w-full items-center">
                        <!-- Search Input -->
                        <div class="relative flex-grow">
                            <input
                                type="text"
                                name="search"
                                placeholder="Search accessories"
                                value="<?php echo htmlspecialchars($search); ?>"
                                class="flex-grow w-full px-6 py-3 border border-gray-200 rounded-2xl bg-gray-50 focus:outline-none focus:ring-2 focus:ring-blue-500 shadow-sm transition text-gray-900 placeholder-gray-400 font-medium text-base"
                                style="font-family: -apple-system, BlinkMacSystemFont, 'San Francisco', 'Segoe UI', Roboto, 'Helvetica Neue', Arial, 'Liberation Sans', sans-serif;" />
                            <span class="absolute right-4 top-1/2 transform -translate-y-1/2 text-gray-400 pointer-events-none text-xl">⌕</span>
                        </div>

                        <!-- Search Button -->
                        <button type="submit"
                            class="w-full sm:w-auto px-6 py-3 bg-black text-white font-semibold rounded-2xl hover:bg-gray-900 transition text-center shadow"
                            style="font-family: -apple-system, BlinkMacSystemFont, 'San Francisco', 'Segoe UI', Roboto, 'Helvetica Neue', Arial, 'Liberation Sans', sans-serif;">
                            Search
                        </button>

                        <!-- Reset Button -->
                        <a href="accessories.php"
                            class="w-full sm:w-auto px-6 py-3 bg-gray-100 text-gray-800 font-medium rounded-2xl hover:bg-gray-200 transition text-center border border-gray-200 shadow"
                            style="font-family: -apple-system, BlinkMacSystemFont, 'San Francisco', 'Segoe UI', Roboto, 'Helvetica Neue', Arial, 'Liberation Sans', sans-serif;">
                            Reset
                        </a>
                    </div>

                    <div class="flex flex-col sm:flex-row gap-4 mb-2 px-2 sm:px-0">
                        <!-- Sort Dropdown -->
                        <div class="flex-grow sm:flex-grow-0 sm:w-64">
                            <select name="sort"
                                onchange="this.form.submit()"
                                class="w-full px-4 py-3 border border-gray-200 rounded-2xl bg-gray-50 text-base focus:outline-none focus:ring-2 focus:ring-blue-500 transition font-medium text-gray-900"
                                style="font-family: -apple-system, BlinkMacSystemFont, 'San Francisco', 'Segoe UI', Roboto, 'Helvetica Neue', Arial, 'Liberation Sans', sans-serif;">
                                <option value="default" <?php if ($sort == 'default') echo 'selected'; ?>>Default</option>
                                <option value="price_asc" <?php if ($sort == 'price_asc') echo 'selected'; ?>>Price: Low to High</option>
                                <option value="price_desc" <?php if ($sort == 'price_desc') echo 'selected'; ?>>Price: High to Low</option>
                                <option value="date_newest" <?php if ($sort == 'date_newest') echo 'selected'; ?>>Newest First</option>
                                <option value="date_oldest" <?php if ($sort == 'date_oldest') echo 'selected'; ?>>Oldest First</option>
                            </select>
                        </div>

                        <!-- Category Filter Dropdown -->
                        <div class="flex-grow sm:flex-grow-0 sm:w-64">
                            <select name="category" onchange="this.form.submit()"
                                class="w-full px-4 py-3 border border-gray-200 rounded-2xl bg-gray-50 text-base focus:outline-none focus:ring-2 focus:ring-blue-500 transition font-medium text-gray-900"
                                style="font-family: -apple-system, BlinkMacSystemFont, 'San Francisco', 'Segoe UI', Roboto, 'Helvetica Neue', Arial, 'Liberation Sans', sans-serif;">
                                <option value="all" <?php if ($filter_category == 'all') echo 'selected'; ?>>All Categories</option>
                                <?php foreach ($categories as $cat): ?>
                                    <option value="<?= htmlspecialchars($cat) ?>" <?php if ($filter_category == $cat) echo 'selected'; ?>>
                                        <?= htmlspecialchars(ucwords(str_replace('_', ' ', $cat))) ?>
                                    </option>
                                <?php endforeach; ?>
                            </select>
                        </div>
                        <!-- In Stock Only Checkbox -->
                        <label class="inline-flex items-center mt-2 ml-2 cursor-pointer">
                            <input type="checkbox" name="in_stock" value="1"
                                <?php if (isset($_GET['in_stock']) && $_GET['in_stock'] == '1') echo 'checked'; ?>
                                class="form-checkbox h-5 w-5 text-green-600"
                                onchange="this.form.submit()">
                            <span class="ml-2 text-gray-700 font-medium">Show In Stock Only</span>
                        </label>
                    </div>

                    <!-- Price Range and In Stock Only -->
                    <div class="mt-2">
                        <label class="block text-left font-semibold text-gray-700 mb-1 text-base" style="font-family: -apple-system, BlinkMacSystemFont, 'San Francisco', 'Segoe UI', Roboto, 'Helvetica Neue', Arial, 'Liberation Sans', sans-serif;">Price Range</label>
                        <div class="flex flex-col sm:flex-row gap-3 w-full items-center">
                            <input
                                type="number"
                                name="min_price"
                                placeholder="Min"
                                value="<?php echo isset($_GET['min_price']) ? htmlspecialchars($_GET['min_price']) : ''; ?>"
                                class="flex-grow px-5 py-3 border border-gray-200 rounded-2xl bg-gray-50 focus:outline-none focus:ring-2 focus:ring-blue-500 shadow-sm transition text-gray-900 placeholder-gray-400 font-medium text-base"
                                style="font-family: -apple-system, BlinkMacSystemFont, 'San Francisco', 'Segoe UI', Roboto, 'Helvetica Neue', Arial, 'Liberation Sans', sans-serif;" />

                            <input
                                type="number"
                                name="max_price"
                                placeholder="Max"
                                value="<?php echo isset($_GET['max_price']) ? htmlspecialchars($_GET['max_price']) : ''; ?>"
                                class="flex-grow px-5 py-3 border border-gray-200 rounded-2xl bg-gray-50 focus:outline-none focus:ring-2 focus:ring-blue-500 shadow-sm transition text-gray-900 placeholder-gray-400 font-medium text-base"
                                style="font-family: -apple-system, BlinkMacSystemFont, 'San Francisco', 'Segoe UI', Roboto, 'Helvetica Neue', Arial, 'Liberation Sans', sans-serif;" />
                            <!-- Filter Button -->
                            <div>
                                <button type="submit"
                                    class="w-full sm:w-auto px-6 py-3 bg-black text-white font-semibold rounded-2xl hover:bg-gray-900 transition shadow"
                                    style="font-family: -apple-system, BlinkMacSystemFont, 'San Francisco', 'Segoe UI', Roboto, 'Helvetica Neue', Arial, 'Liberation Sans', sans-serif;">
                                    Filter
                                </button>
                            </div>
                        </div>

                    </div>
                </div>
            </form>
            <!-- Show All Button -->
            <button
                onclick="window.location.href='accessories.php';"
                class="mt-10 px-7 py-2.5 bg-black text-white font-medium rounded-full shadow hover:bg-gray-900 hover:scale-105 transform transition duration-300 text-base"
                style="font-family: -apple-system, BlinkMacSystemFont, 'San Francisco', 'Segoe UI', Roboto, 'Helvetica Neue', Arial, 'Liberation Sans', sans-serif;">
                Show All Accessories
            </button>
        </div>
    </section>




    <a id="backToTop" href="#top"
        class="hidden fixed bottom-4 right-4 bg-black text-white p-3 rounded-full shadow-md hover:bg-gray-800 transition z-50">
        <svg xmlns="http://www.w3.org/2000/svg" class="w-6 h-6" fill="none"
            viewBox="0 0 24 24" stroke="currentColor" stroke-width="2">
            <path stroke-linecap="round" stroke-linejoin="round" d="M5 15l7-7 7 7" />
        </svg>
    </a>


    <!-- JavaScript to toggle the menu -->
    <script>
        function filterCategory(category) {
            const form = document.createElement('form');
            form.method = 'GET';
            form.action = 'accessories.php';

            const categoryInput = document.createElement('input');
            categoryInput.type = 'hidden';
            categoryInput.name = 'category';
            categoryInput.value = category;

            form.appendChild(categoryInput);
            document.body.appendChild(form);
            form.submit();
        }

        function filterAccessories(type) {
            const allAccessories = document.querySelectorAll('.accessory');

            allAccessories.forEach(item => {
                const category = item.getAttribute('data-category').toLowerCase();

                // Logic for each filter
                if (type === 'protector') {
                    item.style.display = (category === 'protector') ? 'block' : 'none';
                } else if (type === 'phone') {
                    item.style.display = (category === 'case' || category === 'magsafe') ? 'block' : 'none';
                } else if (type === 'magsafe') {
                    item.style.display = (category === 'magsafe' || category === 'charger') ? 'block' : 'none';
                } else if (type === 'all') {
                    item.style.display = 'block';
                }

            });
        }
        const backToTop = document.getElementById('backToTop');

        window.addEventListener('scroll', () => {
            if (window.scrollY > 300) {
                backToTop.classList.remove('hidden');
            } else {
                backToTop.classList.add('hidden');
            }
        });
    </script>
    <div id="accessories-grid" class="grid gap-8 px-4 py-12 sm:grid-cols-2 md:grid-cols-3 lg:grid-cols-4 [grid-auto-rows:1fr] bg-gradient-to-b from-gray-100 to-gray-200">
        <?php
        // Define how many days an item is considered "new"
        $newDays = 7;
        $now = new DateTime();

        if (empty($accessories)) {
            echo '<div class="col-span-full text-center text-gray-500 text-lg font-medium py-16">No accessories found.</div>';
        } else {
            foreach ($accessories as $row) {
                $stock = isset($row['stock_quantity']) ? (int)$row['stock_quantity'] : 0;
                $id = $row["id"];
                $name = $row["name"];

                // Determine if the item is "new"
                $isNew = false;
                if (!empty($row['created_at'])) {
                    $createdAt = new DateTime($row['created_at']);
                    $interval = $now->diff($createdAt);
                    if ($interval->days <= $newDays) {
                        $isNew = true;
                    }
                }

                // Discount logic
                $originalPrice = $row["price"];
                $isPromoted = isset($row['is_promoted']) && $row['is_promoted'] == 1;
                $discountPercent = $isPromoted ? $row['discount_percent'] : 0;
                if ($isFriday) {
                    $discountPercent += 10;
                }
                $hasDiscount = $discountPercent > 0;
                $discountedPrice = $hasDiscount ? $originalPrice - ($originalPrice * $discountPercent / 100) : $originalPrice;

                echo '<div class="accessory bg-white rounded-3xl p-6 shadow-lg hover:shadow-2xl transition-shadow duration-300 text-center flex flex-col h-[480px] border border-gray-100 group" data-category="' . htmlspecialchars($row["category"]) . '">';

                // Image block with badges
                echo '<div class="relative">';

                // Image
                if ($name === "Apple iPhone 13 Silicone Case") {
                    echo '<img id="product-image-' . $id . '" src="Pic/iPhone13-black.jpg" alt="Apple iPhone 13 Silicone Case" class="w-full h-48 object-contain mx-auto transition-transform duration-300 group-hover:scale-105">';
                } elseif ($name === "iPhone Leather Wallet with MagSafe") {
                    echo '<img id="product-image-' . $id . '" src="Pic/leather_wallet_brown.webp" alt="Apple Leather Wallet" class="w-full h-48 object-contain mx-auto transition-transform duration-300 group-hover:scale-105">';
                } elseif ($name === "Magic Mouse 2") {
                    echo '<img id="product-image-' . $id . '" src="Pic/MagicMouse2-white.webp" alt="Magic Mouse 2" class="w-full h-48 object-contain mx-auto transition-transform duration-300 group-hover:scale-105">';
                } elseif ($name === "Magic Trackpad") {
                    echo '<img id="product-image-' . $id . '" src="Pic/MagicTrackPad-white.jpg" alt="Magic Trackpad" class="w-full h-48 object-contain mx-auto transition-transform duration-300 group-hover:scale-105">';
                } elseif ($name === "Apple Watch Sport Band") {
                    echo '<img id="product-image-' . $id . '" src="Pic/sport-band-white.png" alt="Apple Watch Sport Band" class="w-full h-48 object-contain mx-auto transition-transform duration-300 group-hover:scale-105">';
                } else {
                    echo '<img src="' . htmlspecialchars($row["image_url"]) . '" alt="' . htmlspecialchars($row["name"]) . '" class="w-full h-48 object-contain mx-auto transition-transform duration-300 group-hover:scale-105">';
                }

                // Discount badge (top-left)
                if ($hasDiscount) {
                    echo '<div class="absolute top-2 left-2 bg-red-600 text-white text-xs font-bold px-2 py-1 rounded-full shadow-md z-10">-' . intval($discountPercent) . '%</div>';
                }

                // New badge (top-right)
                if ($isNew) {
                    echo '<div class="absolute top-2 right-2 flex items-center gap-1 bg-white/80 border border-gray-300 rounded-full px-3 py-1 text-xs font-semibold text-gray-900 shadow backdrop-blur-sm" style="font-family: -apple-system, BlinkMacSystemFont, \'San Francisco\', \'Segoe UI\', Roboto, \'Helvetica Neue\', Arial, \'Liberation Sans\', sans-serif;">
                        <span class="inline-block w-2 h-2 bg-green-500 rounded-full mr-1"></span>
                        New
                    </div>';
                }

                echo '</div>'; // End of relative

                // Product info
                echo '<h3 class="text-xl font-semibold mb-2 text-gray-900 leading-tight">' . htmlspecialchars($name) . '</h3>';
                echo '<div class="flex-grow"><p class="text-base text-gray-600 mb-4">' . htmlspecialchars($row["description"]) . '</p></div>';

                // Price
                echo '<p class="text-gray-900 font-bold mb-2 text-lg">';
                if ($hasDiscount) {
                    echo '<span class="line-through text-gray-400 mr-2">$' . number_format($originalPrice, 2) . '</span>';
                    echo '<span class="text-green-600">$' . number_format($discountedPrice, 2) . '</span>';
                } else {
                    echo '$' . number_format($originalPrice, 2);
                }
                echo '</p>';


                // Stock
                if ($stock > 0) {
                    echo '<p class="text-xs text-gray-500 mb-4">In Stock: <span class="font-medium text-green-600">' . $stock . '</span></p>';
                } else {
                    echo '<p class="text-xs text-red-500 font-medium mb-4">Out of Stock</p>';
                }

                // Buttons
                echo '<div class="mt-auto flex flex-col gap-2 justify-center">';
                if (isset($_SESSION["user_id"])) {
                    if ($stock > 0) {
                        echo '<form action="add_to_cart.php" method="POST" class="flex flex-col gap-2 w-full justify-center">';
                        echo '<input type="hidden" name="accessory_id" value="' . htmlspecialchars($row["id"]) . '">';
                        echo '<button type="submit" name="add_to_cart" class="py-2 px-4 rounded-full bg-black text-white font-medium hover:bg-gray-900 transition-all duration-200 shadow-sm">' . htmlspecialchars($lang_data['Add_to_Bag']) . '</button>';
                        echo '<a href="view_details.php?id=' . urlencode($row["id"]) . '" class="text-center py-2 px-4 rounded-full bg-white text-black border border-black font-medium hover:bg-gray-100 transition-all duration-200 shadow-sm">' . htmlspecialchars($lang_data['View_Details']) . '</a>';
                        echo '</form>';
                    } else {
                        echo '<form action="#" class="flex flex-col gap-2 w-full justify-center">';
                        echo '<button type="button" disabled class="py-2 px-4 rounded-full bg-gray-300 text-gray-500 font-medium cursor-not-allowed">' . htmlspecialchars($lang_data['Add_to_Bag']) . '</button>';
                        echo '<button type="button" disabled class="py-2 px-4 rounded-full bg-gray-300 text-gray-500 font-medium cursor-not-allowed">' . htmlspecialchars($lang_data['View_Details']) . '</button>';
                        echo '</form>';
                    }
                } else {
                    if ($stock > 0) {
                        echo '<button onclick="notifyAndShowLogin()" class="py-2 px-4 rounded-full bg-black text-white font-medium hover:bg-gray-900 transition-all duration-200 shadow-sm">' . htmlspecialchars($lang_data['Add_to_Bag']) . '</button>';
                        echo '<a href="view_details.php?id=' . urlencode($row["id"]) . '" class="text-center py-2 px-4 rounded-full bg-white text-black border border-black font-medium hover:bg-gray-100 transition-all duration-200 shadow-sm">' . htmlspecialchars($lang_data['View_Details']) . '</a>';
                    } else {
                        echo '<button type="button" disabled class="py-2 px-4 rounded-full bg-gray-300 text-gray-500 font-medium cursor-not-allowed">' . htmlspecialchars($lang_data['Add_to_Bag']) . '</button>';
                        echo '<button type="button" disabled class="py-2 px-4 rounded-full bg-gray-300 text-gray-500 font-medium cursor-not-allowed">' . htmlspecialchars($lang_data['View_Details']) . '</button>';
                    }
                }
                echo '</div>'; // End button container
                echo '</div>'; // End accessory card

            }
        }
        ?>
    </div>
    <?php
    include 'chatbot.php'; // Include chatbot functionality
    ?>
    <!-- Modal (Login & Sign Up Toggle) -->
    <div id="loginModal" class="fixed inset-0 bg-black bg-opacity-40 backdrop-blur-sm flex items-center justify-center z-50 hidden">
        <div class="bg-white text-black p-8 rounded shadow-lg w-full max-w-md relative modal-box transition-all duration-300 scale-100 opacity-100"><button onclick="toggleLoginModal()" class="absolute top-2 right-2 text-xl font-bold">&times;</button>
            <h2 id="modalTitle" class="text-2xl font-semibold mb-6 text-center transition-opacity duration-500">Login to AppleCare+</h2>

            <!-- Login Form -->
            <form id="loginForm" action="login_process_accessories.php" method="POST" class="transition-all duration-300 opacity-100 scale-100">
                <label class="block mb-4">
                    <span class="block mb-1">Email</span>
                    <input type="email" name="email" class="w-full px-4 py-2 rounded border border-gray-300 focus:outline-none focus:ring-2 focus:ring-black" required>
                </label>
                <label class="block mb-6">
                    <span class="block mb-1">Password</span>
                    <input type="password" name="password" class="w-full px-4 py-2 rounded border border-gray-300 focus:outline-none focus:ring-2 focus:ring-black" required>
                </label>
                <button id="loginBtn" type="submit" class="w-full bg-black text-white py-2 rounded transition-all duration-300 hover:bg-gray-800 hover:scale-105 flex items-center justify-center gap-2">
                    <span class="login-text">Login</span>
                    <svg class="hidden spinner w-5 h-5 animate-spin" xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24">
                        <circle class="opacity-25" cx="12" cy="12" r="10" stroke="white" stroke-width="4"></circle>
                        <path class="opacity-75" fill="white" d="M4 12a8 8 0 018-8v4l3-3-3-3v4a8 8 0 100 16v-4l-3 3 3 3v-4a8 8 0 01-8-8z"></path>
                    </svg>
                </button>


            </form>

            <!-- Sign Up Form -->
            <form id="signUpForm" class="hidden opacity-0 scale-95 transition-all duration-300" action="signup_process_accessories.php" method="POST">
                <label class="block mb-4">
                    <span class="block mb-1">Full Name</span>
                    <input type="text" name="fullname" class="w-full px-4 py-2 rounded border border-gray-300 focus:outline-none focus:ring-2 focus:ring-black" required>
                </label>
                <label class="block mb-4">
                    <span class="block mb-1">Email</span>
                    <input type="email" name="email" class="w-full px-4 py-2 rounded border border-gray-300 focus:outline-none focus:ring-2 focus:ring-black" required>
                </label>
                <label class="block mb-6">
                    <span class="block mb-1">Password</span>
                    <input type="password" name="password" class="w-full px-4 py-2 rounded border border-gray-300 focus:outline-none focus:ring-2 focus:ring-black" required>
                </label>
                <button id="signupBtn" type="submit" class="w-full bg-black text-white py-2 rounded transition-all duration-300 hover:bg-gray-800 hover:scale-105 flex items-center justify-center gap-2">
                    <span class="signup-text">Sign Up</span>
                    <svg class="hidden spinner w-5 h-5 animate-spin" xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24">
                        <circle class="opacity-25" cx="12" cy="12" r="10" stroke="white" stroke-width="4"></circle>
                        <path class="opacity-75" fill="white" d="M4 12a8 8 0 018-8v4l3-3-3-3v4a8 8 0 100 16v-4l-3 3 3 3v-4a8 8 0 01-8-8z"></path>
                    </svg>
                </button>
            </form>
            <div id="loginMessage" class="mt-4 text-sm text-red-600 text-center"></div>

            <!-- Toggle between Login and Sign Up -->
            <p id="toggleText" class="mt-4 text-sm text-center">Don't have an account? <button type="button" onclick="toggleForm()" class="underline hover:text-gray-500">Sign Up</button></p>
        </div>
    </div>
    <!-- Full-Screen Loading Spinner -->
    <div id="fullLoader" class="fixed inset-0 bg-black bg-opacity-80 flex flex-col items-center justify-center text-white text-2xl hidden z-50 space-y-4">
        <svg class="animate-spin h-12 w-12 text-white" xmlns="http://www.w3.org/2000/svg" fill="none"
            viewBox="0 0 24 24">
            <circle class="opacity-25" cx="12" cy="12" r="10" stroke="currentColor"
                stroke-width="4"></circle>
            <path class="opacity-75" fill="currentColor"
                d="M4 12a8 8 0 018-8V0C5.373 0 0 5.373 0 12h4z"></path>
        </svg>
        <div class="text-center font-semibold animate-pulse">Processing...</div>
    </div>

    <!-- Footer -->
    <?php include('footer_homepage.php'); ?>
    <script>
        function toggleLoginModal() {
            const modal = document.getElementById('loginModal');
            const modalBox = modal.querySelector('.modal-box');

            if (modal.classList.contains('hidden')) {
                modal.classList.remove('hidden'); // Show modal
                setTimeout(() => {
                    modalBox.classList.remove('scale-95', 'opacity-0');
                    modalBox.classList.add('scale-100', 'opacity-100');
                }, 10); // Wait a bit for CSS transition
            } else {
                modalBox.classList.remove('scale-100', 'opacity-100');
                modalBox.classList.add('scale-95', 'opacity-0');
                setTimeout(() => {
                    modal.classList.add('hidden'); // Hide modal after animation

                    // Clear the message after modal closes
                    const messageDiv = document.getElementById('loginMessage');
                    if (messageDiv) messageDiv.textContent = '';
                }, 300); // Match duration with CSS
            }
        }

        function toggleForm() {
            const loginForm = document.getElementById('loginForm');
            const signUpForm = document.getElementById('signUpForm');
            const modalTitle = document.getElementById('modalTitle');
            const toggleText = document.getElementById('toggleText');

            const isLoginVisible = !loginForm.classList.contains('hidden');

            if (isLoginVisible) {
                loginForm.classList.add('opacity-0');
                setTimeout(() => {
                    loginForm.classList.add('hidden');
                    signUpForm.classList.remove('hidden');
                    signUpForm.classList.add('opacity-0');
                    setTimeout(() => {
                        signUpForm.classList.remove('opacity-0');
                    }, 50);
                    modalTitle.textContent = 'Signup to AppleCare+';
                }, 300);
            } else {
                signUpForm.classList.add('opacity-0');
                setTimeout(() => {
                    signUpForm.classList.add('hidden');
                    loginForm.classList.remove('hidden');
                    loginForm.classList.add('opacity-0');
                    setTimeout(() => {
                        loginForm.classList.remove('opacity-0');
                    }, 50);
                    modalTitle.textContent = 'Login to AppleCare+';
                }, 300);
            }

            toggleText.innerHTML = isLoginVisible ?
                `Already have an account? <button type="button" onclick="toggleForm()" class="underline hover:text-gray-500">Login</button>` :
                `Don't have an account? <button type="button" onclick="toggleForm()" class="underline hover:text-gray-500">Sign Up</button>`;
        }



        // Add this to listen for form submissions
        document.getElementById('loginForm').addEventListener('submit', function(e) {
            const loginBtn = document.getElementById('loginBtn');
            loginBtn.disabled = true;
            loginBtn.querySelector('.login-text').textContent = 'Logging in...';
            loginBtn.querySelector('.spinner').classList.remove('hidden');
        });

        document.getElementById('signUpForm').addEventListener('submit', function(e) {
            const signupBtn = document.getElementById('signupBtn');
            signupBtn.disabled = true;
            signupBtn.querySelector('.signup-text').textContent = 'Signing up...';
            signupBtn.querySelector('.spinner').classList.remove('hidden');
        });
        const fullLoader = document.getElementById('fullLoader');

        document.getElementById('loginForm').addEventListener('submit', function(e) {
            e.preventDefault(); // Stop default form submission
            fullLoader.classList.remove('hidden');

            // Delay actual submission
            setTimeout(() => {
                this.submit();
            }, 1000); // 1000ms = 1 second
        });

        document.getElementById('signUpForm').addEventListener('submit', function(e) {
            e.preventDefault();
            fullLoader.classList.remove('hidden');

            setTimeout(() => {
                this.submit();
            }, 1000);
        });
        const backToTopBtn = document.getElementById("backToTop");

        window.addEventListener("scroll", () => {
            if (window.scrollY > 300) {
                backToTopBtn.classList.remove("hidden");
            } else {
                backToTopBtn.classList.add("hidden");
            }
        });

        function checkLoginAndPrompt() {
            // You can use alert() or better, a small popup div or toast notification if you want a nicer UI.
            alert("<?php echo htmlspecialchars($lang_data['must_login_to']); ?>");
            toggleLoginModal();
        }

        function notifyAndShowLogin() {
            toggleLoginModal(); // Show the login modal

            const messageDiv = document.getElementById('loginMessage');
            messageDiv.textContent = '<?php echo htmlspecialchars($lang_data['must_login_to']); ?>';
        }

        function notifyAndShowLogin() {
            toggleLoginModal(); // Show the login modal

            const messageDiv = document.getElementById('loginMessage');
            if (messageDiv) {
                messageDiv.textContent = '<?php echo htmlspecialchars($lang_data['must_login_to']); ?>';
            }
        }
    </script>
    <div id="toast" class="fixed bottom-4 right-4 bg-black text-white px-4 py-2 rounded shadow-lg opacity-0 pointer-events-none transition-opacity duration-300">
        <?php echo htmlspecialchars($lang_data['must_login_to']); ?>
    </div>

</body>





</html>