<?php
session_start();
$lang = $_SESSION['lang'] ?? 'en';
$lang_data = include "lang/{$lang}.php";
include 'AppleCarePlusdb.php';
$isFriday = (date('N') == 5); // 5 = Friday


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


<head>
    <meta charset="UTF-8" />
    <meta name="viewport" content="width=device-width, initial-scale=1.0" />
    <title>AppleCare+</title>
    <link rel="icon" type="image/x-icon" href="Pic/AppleCarePlusLogo.jpg">
    <link href="https://cdn.jsdelivr.net/npm/tailwindcss@2.2.19/dist/tailwind.min.css" rel="stylesheet">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.0/css/all.min.css">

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
    </style>
</head>

<body id="top">

    <?php include('nav_bar_for_accessories_admin.php') ?>
    <?php if ($isFriday): ?>
        <div class="bg-yellow-300 text-black text-center py-4 font-bold text-lg shadow mb-4">
            🎉 Friday Promotion: Get 10% off all accessories! 🎉
        </div>
    <?php endif; ?>
    <section id="filter" class="py-16 bg-gray-100 fade-in bg-white text-black font-sans leading-relaxed tracking-wide">
        <div class="max-w-6xl mx-auto text-center px-4">
            <h3 class="text-3xl font-bold mb-10 text-gray-800">Apple Accessories</h3>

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
                        <a href="accessories_admin.php"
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
                onclick="window.location.href='accessories_admin.php';"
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

    <div id="loadingOverlay"
        class="fixed inset-0 bg-black bg-opacity-80 flex flex-col items-center justify-center text-white text-2xl hidden z-50 space-y-4">
        <div class="animate-spin rounded-full h-12 w-12 border-t-4 border-white"></div>
        <div>Switching to Admin Page ...</div>
    </div>
    <div id="loadingOverlay2"
        class="fixed inset-0 bg-black bg-opacity-80 flex flex-col items-center justify-center text-white text-2xl hidden z-50 space-y-4">
        <div class="animate-spin rounded-full h-12 w-12 border-t-4 border-white"></div>
        <div>Logging Out ...</div>
    </div>
    <div id="loadingOverlay3"
        class="fixed inset-0 bg-black bg-opacity-80 flex flex-col items-center justify-center text-white text-2xl hidden z-50 space-y-4">
        <div class="animate-spin rounded-full h-12 w-12 border-t-4 border-white"></div>
        <div>Switching to Profile Page ...</div>
    </div>


    <!-- JavaScript to toggle the menu -->
    <script>
        function filterCategory(category) {
            const form = document.createElement('form');
            form.method = 'GET';
            form.action = 'accessories_admin.php';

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
    <?php if (isset($_SESSION['success_message'])): ?>
        <div id="toast-message" class="fixed bottom-6 right-6 z-50 max-w-xs bg-green-100 border border-green-400 text-green-700 px-4 py-3 rounded-lg shadow-lg transition-opacity duration-300 opacity-100">
            <div class="flex items-center justify-between">
                <span><?php echo htmlspecialchars($_SESSION['success_message']); ?></span>
                <button onclick="document.getElementById('toast-message').style.display='none'" class="ml-4 text-green-800 font-bold">&times;</button>
            </div>
        </div>
        <?php unset($_SESSION['success_message']); ?>
    <?php endif; ?>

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
                // Stock info (Apple style)
                echo $stock > 0
                    ? '<p class="text-xs text-green-600 font-medium mb-3">In Stock: ' . $stock . '</p>'
                    : '<p class="text-xs text-red-500 font-semibold mb-3">Out of Stock</p>';

                // Buttons (Apple style)
                echo '<div class="mt-auto flex flex-col gap-2 justify-center">';
                if (isset($_SESSION["id"])) {
                    if ($stock > 0) {
                        // Add to Bag form
                        echo '<form action="add_to_cart_admin.php" method="POST" class="flex flex-col gap-2 w-full justify-center" id="form-' . $id . '">';
                        echo '<input type="hidden" name="accessory_id" value="' . htmlspecialchars($id) . '">';
                        echo '<button type="submit" name="add_to_cart" class="py-2 px-4 rounded-full bg-black text-white font-semibold hover:bg-gray-900 transition w-full shadow">' . htmlspecialchars($lang_data['Add_to_Bag']) . '</button>';
                        echo '</form>';

                        // View Details (instead of View Cart)
                        echo '<a href="view_details_admin.php?id=' . $id . '" class="py-2 px-4 rounded-full bg-gray-100 text-black font-semibold hover:bg-gray-200 border border-gray-300 transition w-full text-center shadow">' . htmlspecialchars($lang_data['View_Details']) . '</a>';
                    } else {
                        echo '<button type="button" disabled class="py-2 px-4 rounded-full w-full bg-gray-200 text-gray-400 font-semibold cursor-not-allowed shadow">' . htmlspecialchars($lang_data['Add_to_Bag']) . '</button>';
                        echo '<button type="button" disabled class="py-2 px-4 rounded-full w-full bg-gray-200 text-gray-400 font-semibold cursor-not-allowed shadow">' . htmlspecialchars($lang_data['View_Details']) . '</button>';
                    }
                } else {
                    if ($stock > 0) {
                        echo '<button onclick="toggleLoginModal()" class="py-2 px-4 rounded-full bg-black text-white font-semibold hover:bg-gray-900 transition w-full shadow">' . htmlspecialchars($lang_data['Add_to_Bag']) . '</button>';
                        echo '<button onclick="toggleLoginModal()" class="py-2 px-4 rounded-full bg-gray-100 text-black font-semibold hover:bg-gray-200 border border-gray-300 transition w-full shadow">' . htmlspecialchars($lang_data['View_Details']) . '</button>';
                    } else {
                        echo '<button type="button" disabled class="py-2 px-4 rounded-full w-full bg-gray-200 text-gray-400 font-semibold cursor-not-allowed shadow">' . htmlspecialchars($lang_data['Add_to_Bag']) . '</button>';
                        echo '<button type="button" disabled class="py-2 px-4 rounded-full w-full bg-gray-200 text-gray-400 font-semibold cursor-not-allowed shadow">' . htmlspecialchars($lang_data['View_Details']) . '</button>';
                    }
                }
                echo '</div>'; // end button section
                echo '</div>'; // end accessory card
            }
        }
        ?>
    </div>


    <div id="loadingOverlay"
        class="fixed inset-0 bg-black bg-opacity-80 flex flex-col items-center justify-center text-white text-2xl hidden z-50 space-y-4">
        <div class="animate-spin rounded-full h-12 w-12 border-t-4 border-white"></div>
        <div>Logging out...</div>
    </div>
    <script>
        function changeColorImage(id, productKey, color) {
            const imageMap = {
                iphone13: {
                    black: "Pic/iPhone13-black.jpg",
                    red: "Pic/iPhone13-red.jpg"
                },
                wallet: {
                    brown: "Pic/leather_wallet_brown.webp",
                    black: "Pic/leather_wallet_black.jpg",
                    purple: "Pic/leather_wallet_purple.jpg"
                },
                magicmouse: {
                    white: "Pic/MagicMouse2-white.webp",
                    black: "Pic/MagicMouse2-black.webp"
                },
                magictrackpad: {
                    white: "Pic/MagicTrackPad-white.jpg",
                    black: "Pic/MagicTrackPad-black.jpg"
                },
                sportband: {
                    white: "Pic/sport-band-white.png",
                    rose: "Pic/sport-band-rose.webp",
                    black: "Pic/sport-band-black.png"
                }
            };

            // Change the product image
            const imageElement = document.getElementById(`product-image-${id}`);
            if (imageElement && imageMap[productKey] && imageMap[productKey][color]) {
                imageElement.src = imageMap[productKey][color];
            }

            // Update the color hidden inputs (for Add to Cart and View Cart forms)
            const colorInputAdd = document.getElementById(`color-input-${id}`);
            const colorInputBuyNow = document.getElementById(`color-input-buynow-${id}`);

            if (colorInputAdd) colorInputAdd.value = color;
            if (colorInputBuyNow) colorInputBuyNow.value = color;
        }
        setTimeout(() => {
            const toast = document.getElementById('toast-message');
            if (toast) toast.style.opacity = '0';
        }, 3000); // Hide after 3 seconds
    </script>
    </script>

</body>



<!-- Footer -->
<?php include('footer_admin.php'); ?>
<?php
include 'chatbot.php'; // Include chatbot functionality
?>

</html>