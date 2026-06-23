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

$accessory_id = $_GET['id'];
$review_stmt = $conn->prepare("SELECT r.*, u.username FROM reviews r JOIN users u ON r.user_id = u.id WHERE r.accessory_id = ? ORDER BY r.created_at DESC");
$review_stmt->execute([$accessory_id]);
$reviews = $review_stmt->fetchAll();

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
    <meta name="description" content="AppleCare+ is a trusted E-Commerce platform in Myanmar that offers official Apple accessories, repair bookings, and protection plans." />
    <meta name="robots" content="index, follow">
    <title>View Details | AppleCare+</title>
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
    </style>
</head>

<body id="top">

    <?php include('nav_bar_for_accessories.php') ?>
    <?php if ($isFriday): ?>
        <div class="bg-yellow-300 text-black text-center py-4 font-bold text-lg shadow">
            <?= htmlspecialchars($lang_data['promotion_title']) ?>
        </div>
    <?php endif; ?>

    <div class="max-w-4xl mx-auto mt-10 mb-20 px-4 sm:px-8 text-black font-sans border border-gray-200 rounded-3xl shadow-2xl pt-10 pb-10 bg-white/80 backdrop-blur fade-in">
        <div class="mb-8">
            <a href="accessories.php" class="inline-flex items-center text-sm font-semibold text-gray-900 bg-gray-100 hover:bg-gray-200 transition-colors px-5 py-2 rounded-full shadow-sm border border-gray-300">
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

                <?php if (isset($_SESSION["user_id"])): ?>
                    <?php if ($accessories['stock_quantity'] > 0): ?>
                        <form action="add_to_cart_logged.php" method="POST" class="flex items-center gap-4 mb-4">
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
                        <a href="cart_logged.php" class="text-sm text-blue-600 hover:underline font-medium"><?= htmlspecialchars($lang_data['view_your_bag']) ?></a>
                    <?php else: ?>
                        <button class="bg-gray-300 text-white text-base font-semibold px-7 py-2 rounded-full opacity-60 cursor-not-allowed shadow" disabled>Out of Stock</button>
                    <?php endif; ?>
                <?php else: ?>

                    <?php if ($accessories['stock_quantity'] > 0): ?>
                        <div class="flex items-center gap-4 mb-4">
                            <input type="number" disabled value="1" class="w-20 text-center text-lg font-medium border border-gray-300 rounded-lg p-2 bg-gray-100 shadow-inner cursor-not-allowed">
                            <button disabled class="bg-gray-300 text-white text-base font-semibold px-7 py-2 rounded-full opacity-60 cursor-not-allowed shadow">
                                <?= htmlspecialchars($lang_data['Add_to_Bag']) ?>
                            </button>
                        </div>
                        <span class="text-sm text-red-500 font-medium">You must login first</span>
                        <div class="mt-2">
                            <button disabled class="text-sm text-gray-400 cursor-not-allowed"><?= htmlspecialchars($lang_data['view_your_bag']) ?></button>
                        </div>
                    <?php else: ?>
                        <button class="bg-gray-300 text-white text-base font-semibold px-7 py-2 rounded-full opacity-60 cursor-not-allowed shadow" disabled>Out of Stock</button>
                    <?php endif; ?>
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
                    <h3 class="text-xl font-bold mt-6 mb-4">Customer Reviews</h3> <?php if ($reviews): ?>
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
                    <a href="view_details.php?id=<?= $rec['id'] ?>" class="block bg-white rounded-2xl shadow hover:shadow-lg transition p-3 sm:p-4 text-center border border-gray-100">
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
            toggleBtn.textContent = isVisible ? "<?= htmlspecialchars($lang_data['hide_customer_reviews']) ?>" : "<?= htmlspecialchars($lang_data['show_customer_reviews']) ?>";
        });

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
<?php include 'footer_homepage.php'; ?>

</html>