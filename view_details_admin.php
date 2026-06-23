<?php
session_start();
$lang = $_SESSION['lang'] ?? 'en';
$lang_data = include "lang/{$lang}.php";
include 'AppleCarePlusdb.php';
// Add this block at the top, after session_start()
$isFriday = (date('N') == 5); // 5 = Friday


if (!isset($_GET['id'])) {
    echo "No product selected.";
    exit;
}
$accessory_id = intval($_GET['id']);

$sql = "SELECT * FROM accessories WHERE id = :id";
$stmt = $conn->prepare($sql);
$stmt->execute(['id' => $accessory_id]);
$accessories = $stmt->fetch(PDO::FETCH_ASSOC);
// Fetch average rating and total number of reviews
$rating_stmt = $conn->prepare("SELECT ROUND(AVG(rating), 1) AS average_rating, COUNT(*) AS total_reviews FROM reviews WHERE accessory_id = ?");
$rating_stmt->execute([$accessory_id]);
$rating_data = $rating_stmt->fetch(PDO::FETCH_ASSOC);

$average_rating = $rating_data['average_rating'] ?? 0;
$total_reviews = $rating_data['total_reviews'] ?? 0;



$id = intval($_GET['id']);
$sql = "SELECT * FROM accessories WHERE id = :id";
$stmt = $conn->prepare($sql);
$stmt->execute(['id' => $id]);
$accessories = $stmt->fetch(PDO::FETCH_ASSOC);


if (!$accessories) {
    echo "Product not found.";
    exit;
}
// Fetch reviews for this accessory
$accessory_id = $_GET['id'];
$review_stmt = $conn->prepare("SELECT r.*, u.username FROM reviews r JOIN users u ON r.user_id = u.id WHERE r.accessory_id = ? ORDER BY r.created_at DESC");
$review_stmt->execute([$accessory_id]);
$reviews = $review_stmt->fetchAll();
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
// Fetch similar accessories (same category, exclude current)
$recStmt = $conn->prepare("SELECT id, name, price, image_url FROM accessories WHERE category = :category AND id != :id LIMIT 8");
if ($recStmt && $recStmt->execute([
    ':category' => $accessories['category'],
    ':id' => $accessories['id']
])) {
    $recommendations = $recStmt->fetchAll(PDO::FETCH_ASSOC);
} else {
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

    <style>
        html,
        body {
            font-family: -apple-system, BlinkMacSystemFont, "San Francisco", "Segoe UI", Roboto, "Helvetica Neue", Arial, "Liberation Sans", sans-serif;
        }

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
        <div class="bg-yellow-300 text-black text-center py-4 font-bold text-lg shadow">
            <?= htmlspecialchars($lang_data['promotion_title']) ?>
        </div>
    <?php endif; ?>

    <div class="max-w-4xl mx-auto mt-10 mb-20 px-4 sm:px-8 text-black font-sans border border-gray-200 rounded-3xl shadow-2xl pt-10 pb-10 bg-white/80 backdrop-blur fade-in">
        <div class="mb-8">
            <a href="accessories_admin.php" class="inline-flex items-center text-sm font-semibold text-gray-900 bg-gray-100 hover:bg-gray-200 transition-colors px-5 py-2 rounded-full shadow-sm border border-gray-300">
                <svg class="w-4 h-4 mr-2" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" d="M15 19l-7-7 7-7" />
                </svg>
                <?= htmlspecialchars($lang_data['Back_to_accessories']) ?>
            </a>
        </div>
        <div class="flex flex-col md:flex-row gap-12 items-center md:items-start">
            <!-- Image Section -->
            <div class="w-full md:w-1/2 flex justify-center">
                <div class="bg-gradient-to-br from-gray-100 to-gray-200 rounded-2xl p-8 border border-gray-200 shadow-inner min-w-[18rem] min-h-[18rem] flex items-center justify-center">
                    <img src="/<?= htmlspecialchars($accessories['image_url']) ?>" alt="<?= htmlspecialchars($accessories['name']) ?>" class="w-64 h-64 object-contain rounded-xl drop-shadow-lg transition-transform duration-300 hover:scale-105">
                </div>
            </div>

            <!-- Info Section -->
            <div class="w-full md:w-1/2">
                <?php $isFriday = (date('N') == 5); // 5 = Friday 
                ?>
                <h1 class="text-4xl font-semibold tracking-tight text-gray-900 mb-3 leading-tight"><?= htmlspecialchars($accessories['name']) ?></h1>
                <div class="uppercase text-xs text-gray-500 tracking-widest mb-6"><?= htmlspecialchars($accessories['category']) ?></div>

                <p class="text-lg text-gray-700 leading-relaxed mb-8"><?= nl2br(htmlspecialchars($accessories['description'])) ?></p>

                <div class="text-3xl font-semibold text-gray-900 mb-6">
                    <?php
                    $isPromoted = isset($accessories['is_promoted']) && $accessories['is_promoted'] == 1;
                    $discountPercent = $isPromoted ? $accessories['discount_percent'] : 0;

                    // Optional: stack Friday discount
                    if ($isFriday) {
                        $discountPercent += 10;
                    }

                    if ($discountPercent > 0):
                        $discountedPrice = $accessories['price'] - ($accessories['price'] * $discountPercent / 100);
                    ?>
                        <span class="line-through text-gray-400 mr-2">$<?= number_format($accessories['price'], 2) ?></span>
                        <span class="text-green-600 font-bold">$<?= number_format($discountedPrice, 2) ?></span>
                    <?php else: ?>
                        $<?= number_format($accessories['price'], 2) ?>
                    <?php endif; ?>

                </div>

                <div class="flex items-center text-base text-gray-700 mb-6">
                    <span class="font-medium mr-2">Stock:</span>
                    <?= $accessories['stock_quantity'] > 0
                        ? '<span class="text-green-600 font-semibold">' . $accessories['stock_quantity'] . '</span>'
                        : '<span class="text-red-500 font-semibold">Out of stock</span>' ?>
                </div>

                <?php if ($accessories['stock_quantity'] > 0): ?>
                    <form action="add_to_cart_admin.php" method="POST" class="flex items-center gap-4 mb-4">
                        <input type="hidden" name="accessory_id" value="<?= $accessories['id'] ?>">
                        <input type="number" name="quantity" id="quantity-input" value="<?= $cartItem ? $cartItem['quantity'] : 1 ?>" min="1" max="<?= $accessories['stock_quantity'] ?>" class="w-20 text-center text-lg font-medium border border-gray-300 rounded-lg p-2 focus:outline-none focus:ring-2 focus:ring-blue-400 bg-gray-50 shadow-inner">
                        <button type="submit" name="add_to_cart" class="bg-black hover:bg-gray-900 text-white text-base font-semibold px-7 py-2 rounded-full transition duration-200 shadow">
                            <?= $cartItem ? htmlspecialchars($lang_data['update_bag']) : htmlspecialchars($lang_data['Add_to_Bag']) ?>
                        </button>
                    </form>
                    <?php if ($cartItem): ?>
                        <div class="text-xs text-gray-500 mb-2">
                            In your cart: <span class="font-semibold"><?= $cartItem['quantity'] ?></span>
                        </div>
                    <?php endif; ?>
                    <a href="cart_admin.php" class="text-sm text-blue-600 hover:underline font-medium"><?= htmlspecialchars($lang_data['view_your_bag']) ?></a>
                <?php else: ?>
                    <button class="bg-gray-300 text-white text-base font-semibold px-7 py-2 rounded-full opacity-60 cursor-not-allowed shadow" disabled>Out of Stock</button>
                <?php endif; ?>

                <?php if ($total_reviews > 0): ?>
                    <div class="flex items-center gap-2 mt-4">
                        <div class="text-yellow-500 text-xl">
                            <?= str_repeat('★', floor($average_rating)) ?>
                            <?= str_repeat('☆', 5 - floor($average_rating)) ?>
                        </div>
                        <div class="text-gray-700 text-sm">
                            <?= $average_rating ?>/5 (<?= $total_reviews ?> reviews)
                        </div>
                    </div>
                <?php else: ?>
                    <div class="text-gray-500 text-sm mt-4">No reviews yet</div>
                <?php endif; ?>
                <!-- Show Reviews -->
                <button id="toggleReviewsBtn" class="mt-10 mb-4 bg-gray-100 hover:bg-gray-200 text-gray-800 text-sm font-semibold px-4 py-2 rounded-full border border-gray-300 transition-all shadow">
                    <?= htmlspecialchars($lang_data['show_customer_reviews']) ?>
                </button>

                <div id="reviewsSection" class="hidden">
                    <h3 class="text-xl font-bold mt-6 mb-4">Customer Reviews</h3>
                    <?php if ($reviews): ?>
                        <?php foreach ($reviews as $review): ?>
                            <div class="mb-4 p-4 bg-gray-100 rounded shadow">
                                <p class="text-sm text-gray-700"><strong><?= htmlspecialchars($review['username']) ?></strong> rated it <?= $review['rating'] ?>/5</p>
                                <p class="text-base"><?= nl2br(htmlspecialchars($review['comment'])) ?></p>
                                <p class="text-xs text-gray-400"><?= $review['created_at'] ?></p>
                            </div>
                        <?php endforeach; ?>
                    <?php else: ?>
                        <p class="text-gray-500">No reviews yet for this product.</p>
                    <?php endif; ?>
                    <?php if (isset($_SESSION['id'])): ?>
                        <form action="submit_review_admin.php" method="POST" class="mt-6 space-y-4">
                            <input type="hidden" name="accessory_id" value="<?= $accessory_id ?>">
                            <label for="rating" class="block font-medium">Rating (1 to 5):</label>
                            <select name="rating" id="rating" class="w-full p-2 border rounded" required>
                                <option value="">Choose rating</option>
                                <?php for ($i = 5; $i >= 1; $i--): ?>
                                    <option value="<?= $i ?>"><?= $i ?></option>
                                <?php endfor; ?>
                            </select>

                            <label for="comment" class="block font-medium">Comment:</label>
                            <textarea name="comment" rows="4" class="w-full p-2 border rounded" placeholder="Write your review..." required></textarea>

                            <button type="submit" class="bg-black text-white px-4 py-2 rounded hover:bg-gray-900">Submit Review</button>
                        </form>
                    <?php else: ?>
                        <p class="text-red-600 mt-4">You must <a href="#" onclick="toggleLoginModal()" class="underline">log in</a> to leave a review.</p>
                    <?php endif; ?>

                </div>
            </div>
        </div>
    </div>

    <?php
    // Ensure $isFriday is available here (in case this section is reused elsewhere)
    $isFriday = (date('N') == 5); // 5 = Friday
    ?>
    <?php if ($recommendations): ?>
        <div class="max-w-4xl mx-auto mb-20 fade-in px-2">
            <h2 class="text-2xl font-semibold mb-4 text-gray-900 text-center sm:text-left"><?= htmlspecialchars($lang_data['you_may_also_like']) ?></h2>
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

    <a id="backToTop" href="#top"
        class="hidden fixed bottom-4 right-4 bg-black text-white p-3 rounded-full shadow-md hover:bg-gray-800 transition">
        <svg xmlns="http://www.w3.org/2000/svg" class="w-6 h-6" fill="none"
            viewBox="0 0 24 24" stroke="currentColor" stroke-width="2">
            <path stroke-linecap="round" stroke-linejoin="round" d="M5 15l7-7 7 7" />
        </svg>
    </a>
    <!-- JavaScript to toggle the menu -->
    <script>
        const toggleBtn = document.getElementById("toggleReviewsBtn");
        const reviewsSection = document.getElementById("reviewsSection");
        let isVisible = false;

        toggleBtn.addEventListener("click", () => {
            isVisible = !isVisible;
            reviewsSection.classList.toggle("hidden", !isVisible);
            toggleBtn.textContent = isVisible ? "<?php echo htmlspecialchars($lang_data['hide_customer_reviews']); ?>" : "<?php echo htmlspecialchars($lang_data['show_customer_reviews']); ?>";
        });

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



    <?php
    include 'chatbot.php'; // Include chatbot functionality
    ?>

    <div id="loadingOverlay"
        class="fixed inset-0 bg-black bg-opacity-80 flex flex-col items-center justify-center text-white text-2xl hidden z-50 space-y-4">
        <div class="animate-spin rounded-full h-12 w-12 border-t-4 border-white"></div>
        <div>Logging out...</div>
    </div>
    <script>
        setTimeout(() => {
            const toast = document.getElementById('toast-message');
            if (toast) toast.style.opacity = '0';
        }, 3000); // Hide after 3 seconds
    </script>
</body>
<!-- Footer -->
<?php include 'footer_admin.php'; ?>

</html>