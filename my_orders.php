<?php
session_start();
$lang = $_SESSION['lang'] ?? 'en';
$lang_data = include "lang/{$lang}.php";
include_once 'AppleCarePlusdb.php';

if (!isset($_SESSION['id'])) {
    header("Location: login.php");
    exit();
}

$userId = $_SESSION['id'];
$search = $_GET['search'] ?? '';
$orderDate = $_GET['order_date'] ?? '';

$where = "user_id = ? AND (note LIKE ? OR location LIKE ? OR payment_method LIKE ?)";
$params = [$userId, "%$search%", "%$search%", "%$search%"];

if (!empty($orderDate)) {
    $where .= " AND DATE(order_date) = ?";
    $params[] = $orderDate;
}

$stmt = $conn->prepare("SELECT * FROM orders WHERE $where ORDER BY order_date DESC");
$stmt->execute($params);
$orders = $stmt->fetchAll(PDO::FETCH_ASSOC);
?>

<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <link rel="icon" type="image/x-icon" href="Pic/AppleCarePlusLogo.jpg">
    <title>My Orders - AppleCare+</title>
    <link href="https://cdn.jsdelivr.net/npm/tailwindcss@2.2.19/dist/tailwind.min.css" rel="stylesheet">
    <meta name="viewport" content="width=device-width, initial-scale=1">
</head>
<style>
    html {
        scroll-behavior: smooth;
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
</style>

<body class="">
    <?php include 'nav_bar_for_my_orders.php'; ?>
    <div class="max-w-5xl mx-auto px-2 sm:px-6 py-6 sm:py-10">
        <h1 class="text-3xl sm:text-4xl font-semibold mb-6 sm:mb-8 text-left text-gray-900 tracking-tight"><?= $lang_data['my_order']; ?></h1>

        <!-- Filter Section Title -->
        <h2 class="text-2xl font-semibold mb-4 text-gray-800"><?= $lang_data['ft_ord']; ?></h2>
        <form method="GET" class="flex flex-col sm:flex-row gap-3 mb-8 items-end font-sfpro"></form>
        <form method="GET" class="flex flex-col sm:flex-row gap-2 mb-6 sm:mb-8">
            <input type="text" name="search" placeholder="Search by location, note, or payment method"
                value="<?= htmlspecialchars($search) ?>"
                class="flex-1 px-4 py-2 border border-gray-300 rounded-lg focus:outline-none focus:ring-2 focus:ring-gray-300 transition w-full" />

            <input type="date" name="order_date"
                value="<?= htmlspecialchars($_GET['order_date'] ?? '') ?>"
                class="flex-1 px-4 py-2 border border-gray-300 rounded-lg focus:outline-none focus:ring-2 focus:ring-gray-300 transition w-full" />

            <div class="flex gap-4 flex-1 max-w-xs min-w-[200px]">
                <button
                    type="submit"
                    class="bg-blue-600 text-white px-4 py-2 rounded-md hover:bg-blue-700 transition flex-1">
                    <i class="fa fa-search"></i> <?= $lang_data['search']; ?>
                </button>
                <a
                    href="<?php echo strtok($_SERVER["REQUEST_URI"], '?'); ?>"
                    class="bg-gray-300 text-gray-800 px-4 py-2 rounded-md hover:bg-gray-400 transition flex-1 text-center">
                    <i class="fa-solid fa-eraser"></i> <?= $lang_data['reset']; ?>
                </a>
            </div>
        </form>


        <!-- Orders List -->
        <?php if (empty($orders)): ?>
            <div class="flex flex-col items-center justify-center py-12 ">
                <img src="https://www.apple.com/v/iphone/home/ai/images/overview/hero/hero_static__e5g6g3x4hkeq_large.jpg" alt="No Orders" class="w-24 h-24 object-contain opacity-30 mb-4">
                <p class="text-center text-gray-500 font-sfpro text-lg">No orders found.</p>
            </div>
        <?php else: ?>
            <div class="space-y-6">
                <?php foreach ($orders as $order): ?>
                    <div class="bg-white rounded-2xl shadow-lg p-4 sm:p-6 transition hover:shadow-xl border border-gray-100 fade-in bg-white text-black font-sans leading-relaxed tracking-wide">
                        <div class="flex flex-col sm:flex-row justify-between gap-4 sm:items-center">
                            <div class="flex-1 min-w-0">
                                <div class="flex items-center gap-2 mb-1">
                                    <span class="block w-2 h-2 rounded-full <?= $order['status'] === 'completed' ? 'bg-green-500' : ($order['status'] === 'pending' ? 'bg-yellow-400' : 'bg-gray-400') ?>"></span>
                                    <h2 class="text-lg sm:text-xl font-semibold text-gray-900 font-sfpro truncate">Order #<?= htmlspecialchars($order['id']) ?></h2>
                                </div>
                                <div class="flex flex-wrap gap-x-4 gap-y-1 text-xs sm:text-sm text-gray-600 font-sfpro mb-2">
                                    <span>Date: <span class="font-medium"><?= htmlspecialchars($order['order_date']) ?></span></span>
                                    <span>Payment: <span class="font-medium"><?= htmlspecialchars($order['payment_method']) ?></span></span>
                                </div>
                                <div class="flex flex-col gap-1 text-xs sm:text-sm text-gray-500 font-sfpro">
                                    <span>Note: <?= htmlspecialchars($order['note']) ?: 'N/A' ?></span>
                                    <span>Location: <?= htmlspecialchars($order['location']) ?></span>
                                    <span>
                                        Status:
                                        <?php
                                        $status = strtolower($order['status'] ?? 'pending');
                                        $statusClasses = [
                                            'pending' => 'bg-yellow-100 text-yellow-800',
                                            'processing' => 'bg-blue-100 text-blue-800',
                                            'shipped' => 'bg-purple-100 text-purple-800',
                                            'completed' => 'bg-green-100 text-green-800',
                                            'cancelled' => 'bg-red-100 text-red-800',
                                        ];
                                        $class = $statusClasses[$status] ?? 'bg-gray-100 text-gray-800';
                                        ?>
                                        <span class="inline-block px-2 py-1 rounded <?= $class ?> font-medium font-sfpro ml-1">
                                            <?= ucfirst(htmlspecialchars($status)) ?>
                                        </span>
                                    </span>
                                </div>

                                <?php
                                // Fetch order details items
                                $stmtItems = $conn->prepare("
                                    SELECT od.quantity, od.price, a.name
                                    FROM order_details od
                                    JOIN accessories a ON od.accessory_id = a.id
                                    WHERE od.order_id = ?
                                ");
                                $stmtItems->execute([$order['id']]);
                                $items = $stmtItems->fetchAll(PDO::FETCH_ASSOC);

                                // Calculate total and Friday discount
                                $total = 0;
                                foreach ($items as $item) {
                                    $total += $item['price'] * $item['quantity'];
                                }
                                $isFriday = (date('N', strtotime($order['order_date'])) == 5);
                                ?>

                                <?php if ($items): ?>
                                    <div class="mt-4">
                                        <h3 class="font-semibold text-gray-800 mb-2 font-sfpro">Items:</h3>
                                        <ul class="list-none text-sm text-gray-700 font-sfpro space-y-1">
                                            <?php foreach ($items as $item): ?>
                                                <li class="flex justify-between items-center">
                                                    <span><?= htmlspecialchars($item['name']) ?></span>
                                                    <span class="text-gray-500">x<?= (int)$item['quantity'] ?></span>
                                                    <span class="text-gray-900 font-medium">$<?= number_format($item['price'], 2) ?></span>
                                                </li>
                                            <?php endforeach; ?>
                                        </ul>
                                    </div>
                                    <div class="mt-2 text-right font-bold text-base text-gray-900 font-sfpro">
                                        <?php if ($isFriday): ?>
                                            <span class="line-through text-gray-400 mr-2">$<?= number_format($total, 2) ?></span>
                                            <span class="text-green-700">Friday 10% off: $<?= number_format($total * 0.9, 2) ?></span>
                                        <?php else: ?>
                                            Total: $<?= number_format($total, 2) ?>
                                        <?php endif; ?>
                                    </div>
                                    <?php if ($isFriday): ?>
                                        <div class="mt-1 text-yellow-700 text-xs text-right font-sfpro">🎉 Friday Promotion: 10% off applied!</div>
                                    <?php endif; ?>
                                <?php else: ?>
                                    <p class="text-sm text-gray-500 mt-2 font-sfpro">No items found for this order.</p>
                                <?php endif; ?>
                            </div>
                            <?php
                            $disableCancel = in_array($status, ['cancelled', 'shipped', 'completed']);
                            ?>
                            <form method="POST" class="flex-shrink-0 w-full sm:w-auto mt-4 sm:mt-0" onsubmit="return confirm('Are you sure you want to cancel this order?');">
                                <input type="hidden" name="cancel_order_id" value="<?= $order['id'] ?>">
                                <button type="submit"
                                    class="w-full sm:w-auto bg-red-500 text-white px-5 py-2 rounded-lg hover:bg-red-600 transition font-sfpro font-medium shadow <?= $disableCancel ? 'opacity-50 cursor-not-allowed' : '' ?>"
                                    <?= $disableCancel ? 'disabled' : '' ?>>
                                    <?= $lang_data['cancel']; ?>
                                </button>
                            </form>
                        </div>
                    </div>
                <?php endforeach; ?>
            </div>
        <?php endif; ?>
    </div>
    <style>
        /* Apple-like font */
        @import url('https://fonts.googleapis.com/css2?family=SF+Pro+Display:wght@400;500;600;700&display=swap');

        .font-sfpro {
            font-family: 'SF Pro Display', -apple-system, BlinkMacSystemFont, 'Segoe UI', 'Roboto', 'Helvetica Neue', Arial, sans-serif;
        }
    </style>
    <a id="backToTop" href="#top"
        class="hidden fixed bottom-4 right-4 bg-black text-white p-3 rounded-full shadow-md hover:bg-gray-800 transition">
        <svg xmlns="http://www.w3.org/2000/svg" class="w-6 h-6" fill="none"
            viewBox="0 0 24 24" stroke="currentColor" stroke-width="2">
            <path stroke-linecap="round" stroke-linejoin="round" d="M5 15l7-7 7 7" />
        </svg>
    </a>

    <!-- Footer -->
    <?php include 'footer_logged_homepage.php'; ?>

    <?php
    include 'chatbot.php'; // Include chatbot functionality
    ?>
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

    function toggleMenu() {
        const navMenu = document.getElementById('mobileNav');
        const hamburger = document.getElementById('hamburgerBtn');
        const overlay = document.getElementById('overlay');
        const body = document.body;

        navMenu.classList.toggle('show');
        hamburger.classList.toggle('active');
        overlay.classList.toggle('show');

        if (navMenu.classList.contains('show')) {
            body.style.overflow = 'hidden';
        } else {
            body.style.overflow = '';
        }
    }
</script>

</html>