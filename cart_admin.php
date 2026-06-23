<?php
session_start();
$lang = $_SESSION['lang'] ?? 'en';
$lang_data = include "lang/{$lang}.php";
require 'AppleCarePlusdb.php';

$isFriday = (date('N') == 5); // 5 = Friday

if (!isset($_SESSION['id'])) {
    header("Location: accessories_admin.php");
    exit();
}

$user_id = $_SESSION['id'];

try {
    $stmt = $conn->prepare("SELECT c.id as cart_id, a.id, a.name, a.price, a.image_url, c.quantity, a.is_promoted, a.discount_percent
                        FROM cart_items c
                        JOIN accessories a ON c.accessory_id = a.id
                        WHERE c.user_id = :user_id");

    $stmt->execute([':user_id' => $user_id]);
    $cartItems = $stmt->fetchAll(PDO::FETCH_ASSOC);

    $total = 0;
    foreach ($cartItems as $item) {
        $itemPrice = $item['price'];
        if ($isFriday) {
            $itemPrice *= 0.9; // 10% off
        }
        $total += $itemPrice * $item['quantity'];
    }
} catch (PDOException $e) {
    $error = "Error retrieving cart: " . $e->getMessage();
}
try {
    $recStmt = $conn->prepare("SELECT id, name, price, image_url FROM accessories WHERE id != :id ORDER BY RAND() LIMIT 8");
    $recStmt->execute([':id' => 0]); // 0 is a placeholder since we want random recommendations
    $recommendations = $recStmt->fetchAll(PDO::FETCH_ASSOC);
} catch (PDOException $e) {
    $recommendations = [];
}
?>
<!DOCTYPE html>
<html>

<head>
    <meta charset="UTF-8" />
    <meta name="viewport" content="width=device-width, initial-scale=1.0" />
    <title>AppleCare+</title>
    <link rel="icon" type="image/x-icon" href="Pic/AppleCarePlusLogo.jpg">
    <link href="https://cdn.jsdelivr.net/npm/tailwindcss@2.2.19/dist/tailwind.min.css" rel="stylesheet">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.0/css/all.min.css" integrity="sha512-..." crossorigin="anonymous" referrerpolicy="no-referrer" />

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

        html {
            scroll-behavior: smooth;
        }
    </style>
</head>

<body class="flex flex-col min-h-screen">
    <?php include('nav_bar_for_cart_admin.php'); ?>
    <?php if ($isFriday): ?>
        <div class="bg-yellow-300 text-black text-center py-4 font-bold text-lg shadow">
            <?php echo $lang_data['promotion_title']; ?>
        </div>
    <?php endif; ?>
    <div class="flex-grow w-full ">
        <div class="max-w-5xl mx-auto px-4 sm:px-6 lg:px-8 py-10">
            <div class="mb-8">
                <a href="accessories_admin.php" class="inline-flex items-center text-sm font-semibold hover:text-black text-white bg-black hover:bg-gray-200 transition-colors px-5 py-2 rounded-full shadow-sm border border-gray-300">
                    <svg class="w-4 h-4 mr-2" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" d="M15 19l-7-7 7-7" />
                    </svg>
                    <?php echo $lang_data['Back_to_accessories']; ?>
                </a>
            </div>
            <h1 class="text-3xl font-semibold text-gray-800 mb-8 text-center sm:text-left"><i class="fa-solid fa-bag-shopping"></i> <?php echo $lang_data['your_bag']; ?></h1>

            <?php if (isset($error)): ?>
                <div class="bg-red-100 border border-red-400 text-red-700 px-4 py-3 rounded mb-4">
                    <?php echo htmlspecialchars($error); ?>
                </div>
            <?php endif; ?>

            <?php if (empty($cartItems)): ?>
                <p class="text-center text-gray-500"><?php echo $lang_data['your_bag_empty']; ?></p>
            <?php else: ?>
                <div class="space-y-6 fade-in bg-white text-black font-sans leading-relaxed tracking-wide">
                    <?php foreach ($cartItems as $item): ?>
                        <?php
                        $originalPrice = $item['price'];
                        $discountPercent = 0;
                        if (!empty($item['is_promoted']) && $item['is_promoted'] == 1) {
                            $discountPercent += (int)$item['discount_percent'];
                        }
                        if ($isFriday) {
                            $discountPercent += 10;
                        }

                        $displayPrice = $originalPrice;
                        if ($discountPercent > 0) {
                            $displayPrice = $originalPrice * (1 - $discountPercent / 100);
                        }
                        ?>
                        <!-- Then show -->
                        <?php if ($discountPercent > 0): ?>
                            <p class="text-gray-500">
                                <span class="line-through text-gray-400 mr-2">$<?= number_format($originalPrice, 2) ?></span>
                                <span class="text-green-600 font-bold">$<?= number_format($displayPrice, 2) ?></span>
                            </p>
                        <?php else: ?>
                            <p class="text-gray-500">$<?= number_format($originalPrice, 2) ?></p>
                        <?php endif; ?>

                        <?php
                        $originalPrice = $item['price'];
                        $isPromoted = isset($item['is_promoted']) && $item['is_promoted'] == 1;
                        $discountPercent = $isPromoted ? (int)$item['discount_percent'] : 0;

                        if ($isFriday) {
                            $discountPercent += 10; // Optional stacking
                        }

                        $displayPrice = $originalPrice;
                        if ($discountPercent > 0) {
                            $displayPrice = $originalPrice - ($originalPrice * $discountPercent / 100);
                        }
                        ?>

                        <div class="bg-white shadow-md rounded-xl p-5 flex flex-col sm:flex-row items-center gap-5 transition hover:shadow-lg">
                            <img src="<?php echo htmlspecialchars($item['image_url']); ?>" alt="<?php echo htmlspecialchars($item['name']); ?>"
                                class="w-28 h-28 object-contain rounded-md" />

                            <div class="flex-1 w-full">
                                <div class="flex justify-between items-start flex-wrap gap-2">
                                    <div>
                                        <h2 class="text-lg font-medium text-gray-800"><?php echo htmlspecialchars($item['name']); ?></h2>
                                        <?php if ($discountPercent > 0): ?>
                                            <p class="text-gray-500">
                                                <span class="line-through text-gray-400 mr-2">$<?php echo number_format($originalPrice, 2); ?></span>
                                                <span class="text-green-600 font-bold">$<?php echo number_format($displayPrice, 2); ?></span>
                                            </p>
                                        <?php else: ?>
                                            <p class="text-gray-500">$<?php echo number_format($originalPrice, 2); ?></p>
                                        <?php endif; ?>

                                    </div>
                                    <p class="text-right font-semibold text-gray-700">
                                        $<?php echo number_format($displayPrice * $item['quantity'], 2); ?>
                                    </p>
                                </div>
                                <!-- ...existing forms/buttons... -->
                                <div class="flex flex-col sm:flex-row gap-2 w-full sm:w-auto items-center">
                                    <form action="update_cart_admin.php" method="POST" class="flex items-center gap-2 w-full sm:w-auto">
                                        <input type="hidden" name="cart_id" value="<?php echo $item['cart_id']; ?>">
                                        <input type="number" name="quantity" value="<?php echo $item['quantity']; ?>"
                                            min="1" max="100"
                                            class="w-full sm:w-20 border-gray-300 rounded-md px-2 py-1 shadow-sm text-center text-sm">
                                        <button type="submit" name="update"
                                            class="bg-blue-600 text-white px-4 py-1.5 rounded-md text-sm hover:bg-blue-700 transition w-full sm:w-auto">
                                            Update
                                        </button>
                                    </form>
                                    <form action="remove_from_cart_admin.php" method="POST"
                                        onsubmit="return confirm('Are you sure you want to remove this item from your cart?');"
                                        class="w-full sm:w-auto">
                                        <input type="hidden" name="cart_id" value="<?php echo $item['cart_id']; ?>">
                                        <button type="submit" name="remove"
                                            class="bg-red-500 text-white px-4 py-1.5 rounded-md text-sm hover:bg-red-600 transition w-full">
                                            Remove
                                        </button>
                                    </form>
                                </div>
                            </div>
                        </div>
                    <?php endforeach; ?>
                </div>
                <div class="mt-10 text-right space-y-4">
                    <p class="text-2xl font-bold text-gray-800">Total: $<?php echo number_format($total, 2); ?></p>
                    <div class="flex flex-col sm:flex-row justify-end gap-4">
                        <a href="checkout_admin.php"
                            class="bg-black text-white px-6 py-2 rounded-md hover:bg-green-700 transition text-center">
                            <?php echo $lang_data['Proceed_to_checkout']; ?>
                        </a>
                        <form action="delete_all_cart_admin.php" method="POST" onsubmit="return confirm('<?php echo $lang_data['are_you_sure']; ?>');">
                            <button type="submit"
                                class="bg-red-600 text-white px-6 py-2 rounded-md hover:bg-red-800 transition w-full sm:w-auto">
                                <?php echo $lang_data['delete_all']; ?>
                            </button>
                        </form>
                    </div>
                </div>
            <?php endif; ?>
        </div>

        <?php
        // Ensure $isFriday is available here (in case this section is reused elsewhere)
        $isFriday = (date('N') == 5); // 5 = Friday
        ?>
        <?php if ($recommendations): ?>
            <div class="max-w-4xl mx-auto mb-20 fade-in px-2">
                <h2 class="text-2xl font-semibold mb-4 text-gray-900 text-center sm:text-left"><?php echo $lang_data['you_may_also_like']; ?></h2>
                <div class="grid grid-cols-1 xs:grid-cols-2 sm:grid-cols-2 md:grid-cols-3 lg:grid-cols-4 gap-4 sm:gap-6">
                    <?php foreach ($recommendations as $rec): ?>
                        <a href="view_details_admin.php?id=<?= $rec['id'] ?>" class="block bg-white rounded-2xl shadow hover:shadow-lg transition p-3 sm:p-4 text-center border border-gray-100">
                            <img src="/<?= htmlspecialchars($rec['image_url']) ?>" alt="<?= htmlspecialchars($rec['name']) ?>" class="mx-auto mb-2 sm:mb-3 rounded-xl w-24 h-24 sm:w-28 sm:h-28 object-contain">
                            <div class="font-medium text-gray-900 truncate text-sm sm:text-base"><?= htmlspecialchars($rec['name']) ?></div>
                            <div class="text-base sm:text-lg font-semibold text-gray-700 mt-1">
                                <?php if ($isFriday): ?>
                                    <span class="line-through text-gray-400 mr-2">$<?= number_format($rec['price'], 2) ?></span>
                                    <span class="text-green-600 font-bold">$<?= number_format($rec['price'] * 0.9, 2) ?></span>
                                <?php else: ?>
                                    $<?= number_format($rec['price'], 2) ?>
                                <?php endif; ?>
                            </div>
                        </a>
                    <?php endforeach; ?>
                </div>
            </div>
        <?php endif; ?>
    </div>
    <!-- Back to Top Button -->
    <a id="backToTop" href="#top" class="hidden fixed bottom-4 right-4 bg-black text-white p-3 rounded-full shadow-md hover:bg-gray-800 transition">
        <svg xmlns="http://www.w3.org/2000/svg" class="w-6 h-6" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2">
            <path stroke-linecap="round" stroke-linejoin="round" d="M5 15l7-7 7 7" />
        </svg>
    </a>
    <!-- Footer -->
    <?php include 'footer_admin.php'; ?>

    <?php
    include 'chatbot.php'; // Include chatbot functionality
    ?>
</body>
<script>
    // Show back to top button on scroll
    window.addEventListener("scroll", () => {
        if (window.scrollY > 200) {
            backToTop.classList.remove("hidden");
        } else {
            backToTop.classList.add("hidden");
        }
    });
</script>



</html>