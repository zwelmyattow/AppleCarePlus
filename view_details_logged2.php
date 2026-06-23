<?php
include 'AppleCarePlusdb.php';
session_start();

if (!isset($_GET['id'])) {
    echo "No product selected.";
    exit;
}


$id = intval($_GET['id']);
$sql = "SELECT * FROM accessories WHERE id = :id";
$stmt = $conn->prepare($sql);
$stmt->execute(['id' => $id]);
$accessories = $stmt->fetch(PDO::FETCH_ASSOC);


if (!$accessories) {
    echo "Product not found.";
    exit;
}
$cartItem = null;
if (isset($_SESSION['id'])) {
    $user_id = $_SESSION['id'];
    $stmt = $conn->prepare("SELECT id, quantity FROM cart_items WHERE user_id = :user_id AND accessory_id = :accessory_id");
    $stmt->execute([
        ':user_id' => $user_id,
        ':accessory_id' => $accessories['id']
    ]);
    $cartItem = $stmt->fetch(PDO::FETCH_ASSOC);
}

?>

<!DOCTYPE html>
<html lang="en">

<head>
    <link rel="icon" type="image/x-icon" href="Pic/AppleCarePlusLogo.jpg">
    <title><?= htmlspecialchars($accessories['name']) ?> - Details</title>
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

        body {
            font-family: -apple-system, BlinkMacSystemFont, 'San Francisco', 'Helvetica Neue', Arial, sans-serif;
            background: linear-gradient(135deg, #f5f6fa 0%, #e9ebee 100%);
        }

        .apple-shadow {
            box-shadow: 0 12px 32px 0 rgba(0, 0, 0, 0.10), 0 1.5px 4px 0 rgba(0, 0, 0, 0.04);
        }

        .apple-btn {
            background: #000;
            color: #fff;
            transition: background 0.2s, box-shadow 0.2s, color 0.2s;
            box-shadow: 0 2px 8px rgba(0, 0, 0, 0.08);
        }

        .apple-btn:hover {
            background: #222;
            color: #fff;
            box-shadow: 0 4px 16px rgba(23, 23, 23, 0.15);
        }

        .apple-card {
            border-radius: 2rem;
            background: #fff;
            padding: 3rem 2.5rem;
        }

        .apple-label {
            letter-spacing: .04em;
            font-size: 0.95rem;
            color: #86868b;
        }

        .apple-price {
            font-size: 2.5rem;
            font-weight: 700;
            color: #1d1d1f;
            letter-spacing: -0.02em;
        }

        .apple-stock {
            font-size: 1rem;
            color: #86868b;
        }

        .apple-stock .out {
            color: #e53935;
            font-weight: 600;
        }

        html {
            scroll-behavior: smooth;
        }
    </style>
</head>

<body>
    <?php include 'nav_bar_for_loged_accessories.php'; ?>

    <div class="max-w-4xl mx-auto mt-20 mb-60 apple-card apple-shadow mb-4 fade-in bg-white text-black font-sans leading-relaxed tracking-wide px-3 sm:px-4">
        <div class="text-left mb-3">
            <a href="accessories_logged.php" class="inline-block bg-black hover:bg-gray-700 text-white font-medium text-base px-4 py-2 rounded-xl shadow transition-colors duration-150">
                ← Back to Accessories
            </a>
        </div>
        <div class="flex flex-col md:flex-row items-center gap-8">
            <div class="w-full md:w-1/2 flex justify-center">
                <div class="bg-gradient-to-br from-gray-100 to-gray-200 rounded-2xl p-4 flex items-center justify-center border border-gray-200 shadow-inner" style="min-width: 16rem; min-height: 16rem;">
                    <img src="/<?= htmlspecialchars($accessories['image_url']) ?>" alt="<?= htmlspecialchars($accessories['name']) ?>" class="rounded-xl w-56 h-56 object-contain drop-shadow-xl transition-transform duration-200 hover:scale-105">
                </div>
            </div>
            <div class="w-full md:w-1/2">
                <h1 class="text-3xl font-semibold mb-1 tracking-tight text-gray-900"><?= htmlspecialchars($accessories['name']) ?></h1>
                <div class="apple-label mb-2 uppercase tracking-widest"><?= htmlspecialchars($accessories['category']) ?></div>
                <div class="text-base text-gray-700 mb-5 leading-relaxed"><?= nl2br(htmlspecialchars($accessories['description'])) ?></div>
                <div class="apple-price mb-5 text-2xl">$<?= number_format($accessories['price'], 2) ?></div>
                <div class="apple-stock mb-4 flex items-center gap-2">
                    <span class="font-medium">Stock:</span>
                    <?= $accessories['stock_quantity'] > 0 ? '<span class="text-green-600 font-semibold">' . $accessories['stock_quantity'] . '</span>' : '<span class="out">Out of stock</span>' ?>
                </div>
                <?php if ($accessories['stock_quantity'] > 0): ?>
                    <form action="add_to_cart_logged.php" method="POST" class="flex items-center gap-3 mt-2" id="add-to-cart-form">
                        <input type="hidden" name="accessory_id" value="<?= $accessories['id'] ?>">
                        <input type="number" name="quantity" id="quantity-input" value="<?= $cartItem ? $cartItem['quantity'] : 1 ?>" min="1" max="<?= $accessories['stock_quantity'] ?>" class="border border-gray-300 p-1 w-16 rounded-lg focus:ring-2 focus:ring-blue-200 text-center text-base font-medium">
                        <button type="submit" name="add_to_cart" class="apple-btn px-5 py-1.5 text-white rounded-xl font-medium shadow text-base">
                            <?= $cartItem ? 'Update Cart' : 'Add to Bag' ?>
                        </button>
                    </form>
                    <?php if ($cartItem): ?>
                        <div class="mt-1 text-xs text-gray-600">
                            In your cart: <span class="font-semibold"><?= $cartItem['quantity'] ?></span>
                        </div>
                    <?php endif; ?>
                    <div class="mt-2">
                        <a href="cart_logged.php" class="text-blue-600 hover:underline text-sm font-medium transition-colors duration-150">Go to Cart</a>
                    </div>
                <?php else: ?>
                    <button class="apple-btn px-5 py-1.5 text-white rounded-xl font-medium shadow text-base opacity-50 cursor-not-allowed mt-2" disabled>Out of Stock</button>
                <?php endif; ?>
            </div>
        </div>
    </div>


    <?php if ($recommendations): ?>
        <div class="max-w-4xl mx-auto mb-20 fade-in">
            <h2 class="text-2xl font-semibold mb-4 text-gray-900">You may also like</h2>
            <div class="grid grid-cols-1 sm:grid-cols-2 md:grid-cols-4 gap-6">
                <?php foreach ($recommendations as $rec): ?>
                    <a href="view_details_logged2.php?id=<?= $rec['id'] ?>" class="block bg-white rounded-2xl shadow hover:shadow-lg transition p-4 text-center border border-gray-100">
                        <img src="/<?= htmlspecialchars($rec['image_url']) ?>" alt="<?= htmlspecialchars($rec['name']) ?>" class="mx-auto mb-3 rounded-xl w-28 h-28 object-contain">
                        <div class="font-medium text-gray-900 truncate"><?= htmlspecialchars($rec['name']) ?></div>
                        <div class="text-lg font-semibold text-gray-700 mt-1">$<?= number_format($rec['price'], 2) ?></div>
                    </a>
                <?php endforeach; ?>
            </div>
        </div>
    <?php endif; ?>
    <a id="backToTop" href="#top"
        class="hidden fixed bottom-4 right-4 bg-black text-white p-3 rounded-full shadow-md hover:bg-gray-800 transition">
        <svg xmlns="http://www.w3.org/2000/svg" class="w-5 h-5" fill="none"
            viewBox="0 0 24 24" stroke="currentColor" stroke-width="2">
            <path stroke-linecap="round" stroke-linejoin="round" d="M5 15l7-7 7 7" />
        </svg>
    </a>

    <?php include('footer_logged_homepage.php') ?>
    <?php include 'chatbot.php'; ?>
</body>
<script>
    const backToTopBtn = document.getElementById("backToTop");

    window.addEventListener("scroll", () => {
        if (window.scrollY > 300) {
            backToTopBtn.classList.remove("hidden");
        } else {
            backToTopBtn.classList.add("hidden");
        }
    });
</script>

</html>