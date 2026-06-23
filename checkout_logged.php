<?php
session_start();
require_once 'AppleCarePlusdb.php';

$isFriday = (date('N') == 5); // 5 = Friday

if (!isset($_SESSION['id'])) {
    header("Location: accessories_logged.php");
    exit();
}

$user_id = $_SESSION['id'];

// Fetch cart items from database
$stmt = $conn->prepare("
    SELECT c.id as cart_id, a.id as accessory_id, a.name, a.price, a.is_promoted, a.discount_percent, c.quantity
    FROM cart_items c
    JOIN accessories a ON c.accessory_id = a.id
    WHERE c.user_id = :user_id
");

$stmt->execute([':user_id' => $user_id]);
$cartItems = $stmt->fetchAll(PDO::FETCH_ASSOC);

// Fetch user information
$userStmt = $conn->prepare("SELECT username, email FROM users WHERE id = ?");
$userStmt->execute([$user_id]);
$userData = $userStmt->fetch(PDO::FETCH_ASSOC);

$prefill_name = $userData['username'] ?? '';
$prefill_email = $userData['email'] ?? '';

if (!$cartItems && !isset($_GET['order_id'])) {
    header("Location: accessories_logged.php?msg=Your cart is empty.");
    exit();
}

$errors = [];
$success = false;
$order_id = null;
$order = null;
$orderDetails = [];


if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $full_name = trim($_POST['full_name'] ?? '');
    $email = trim($_POST['email'] ?? '');
    $phone = trim($_POST['phone'] ?? '');
    $address = trim($_POST['address'] ?? '');
    $location = trim($_POST['location'] ?? '');
    $payment_method = trim($_POST['payment_method'] ?? '');
    $note = trim($_POST['color_note'] ?? '');

    if (empty($full_name)) {
        $errors[] = "Full name is required.";
    }
    if (empty($email) || !filter_var($email, FILTER_VALIDATE_EMAIL)) {
        $errors[] = "A valid email is required.";
    }
    if (empty($phone) || !preg_match('/^\+?\d{7,15}$/', $phone)) {
        $errors[] = "A valid phone number is required.";
    }
    if (empty($address)) {
        $errors[] = "Address is required.";
    }
    if (empty($location)) {
        $errors[] = "Location is required.";
    }
    if (empty($payment_method)) {
        $errors[] = "Payment method is required.";
    }

    if (empty($errors)) {
        try {
            $conn->beginTransaction();

            $total_price = 0;
            foreach ($cartItems as $item) {
                $item_price = $item['price'];
                if ($item['is_promoted'] && $item['discount_percent'] > 0) {
                    $discountPercent = floatval($item['discount_percent']);
                    $item_price = $item_price * (1 - $discountPercent / 100);
                }
                $total_price += $item_price * $item['quantity'];
            }

            $orderInsert = $conn->prepare("
                INSERT INTO orders
                (user_id, total_price, order_date, full_name, email, phone, address, location, payment_method, note)
                VALUES (?, ?, NOW(), ?, ?, ?, ?, ?, ?, ?)
            ");
            $orderInsert->execute([
                $user_id,
                $total_price,
                $full_name,
                $email,
                $phone,
                $address,
                $location,
                $payment_method,
                $note
            ]);
            $order_id = $conn->lastInsertId();

            $detailInsert = $conn->prepare("
                INSERT INTO order_details (order_id, accessory_id, quantity, price)
                VALUES (?, ?, ?, ?)
            ");
            foreach ($cartItems as $item) {
                $item_price = $item['price'];
                if ($item['is_promoted'] && $item['discount_percent'] > 0) {
                    $discountPercent = floatval($item['discount_percent']);
                    $item_price = $item_price * (1 - $discountPercent / 100);
                }
                $detailInsert->execute([
                    $order_id,
                    $item['accessory_id'],
                    $item['quantity'],
                    $item_price
                ]);
            }


            $updateStock = $conn->prepare("UPDATE accessories SET stock_quantity = stock_quantity - ? WHERE id = ?");
            foreach ($cartItems as $item) {
                $updateStock->execute([
                    $item['quantity'],
                    $item['accessory_id']
                ]);
            }

            $deleteCart = $conn->prepare("DELETE FROM cart_items WHERE user_id = ?");
            $deleteCart->execute([$user_id]);

            $conn->commit();

            // Send confirmation email
            $to = $email;
            $subject = "Your AppleCare+ Order Confirmation (Order #$order_id)";
            $message = "
Dear $full_name,\n
Thank you for your order from AppleCare+!\n
Order ID: $order_id\n
Order Total: $" . number_format($total_price, 2) . "\n
We will process and ship your order to:\n
$address, $location\n
Payment Method: $payment_method\n
Note: $note\n
Thank you for shopping with us!
";

            $headers = "From: no-reply@applecareplus.com\r\n" .
                "Reply-To: support@applecareplus.com\r\n" .
                "X-Mailer: PHP/" . phpversion();

            mail($to, $subject, $message, $headers);

            header("Location: receipt_logged.php?order_id=" . $order_id);
            exit();
        } catch (Exception $e) {
            $conn->rollBack();
            $errors[] = "Error during checkout: " . $e->getMessage();
        }
    }
} elseif (isset($_GET['order_id'])) {
    $order_id = (int) $_GET['order_id'];

    $orderStmt = $conn->prepare("SELECT * FROM orders WHERE id = ? AND user_id = ?");
    $orderStmt->execute([$order_id, $user_id]);
    $order = $orderStmt->fetch(PDO::FETCH_ASSOC);

    if ($order) {
        $detailsStmt = $conn->prepare("
    SELECT od.quantity, od.price AS discounted_price, a.name, a.price AS original_price
    FROM order_details od
    JOIN accessories a ON od.accessory_id = a.id
    WHERE od.order_id = ?
");

        $detailsStmt->execute([$order_id]);
        $orderDetails = $detailsStmt->fetchAll(PDO::FETCH_ASSOC);
        $success = true;
    } else {
        $errors[] = "Order not found.";
    }
}
?>

<!DOCTYPE html>
<html lang="en">
<link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.0/css/all.min.css" crossorigin="anonymous" referrerpolicy="no-referrer" />

<head>
    <meta charset="UTF-8" />
    <meta name="viewport" content="width=device-width, initial-scale=1" />
    <title>Checkout - AppleCare+</title>
    <link href="https://cdn.jsdelivr.net/npm/tailwindcss@2.2.19/dist/tailwind.min.css" rel="stylesheet" />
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
            font-family: -apple-system, BlinkMacSystemFont, "Segoe UI", Roboto, Oxygen,
                Ubuntu, Cantarell, "Open Sans", "Helvetica Neue", sans-serif;
            background: #f5f5f7;
        }
    </style>
</head>

<body class="min-h-screen flex flex-col">
    <nav class="bg-black border-b border-gray-800 shadow-md">
        <div class="max-w-7xl mx-auto px-4 py-3 flex items-center justify-between">
            <a href="LogedHomePage.php" class="flex items-center space-x-3 group">
                <img src="Pic/AppleCare+.png" width="140" alt="AppleCare+ Logo" class="transition-transform duration-200 group-hover:scale-105">
                <span class="sr-only">AppleCare+</span>
            </a>
            <div class="flex items-center space-x-6">
                <div class="flex items-center bg-black border border-white px-4 py-2 rounded-full shadow hover:bg-gray-800 transition">
                    <svg xmlns="http://www.w3.org/2000/svg" class="w-5 h-5 text-white mr-2" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2">
                        <path stroke-linecap="round" stroke-linejoin="round" d="M5.121 17.804A13.937 13.937 0 0112 15c2.5 0 4.847.735 6.879 2.004M15 10a3 3 0 11-6 0 3 3 0 016 0z" />
                    </svg>
                    <span class="text-white font-medium tracking-wide"><?php echo htmlspecialchars($_SESSION['username']); ?></span>
                </div>
            </div>
        </div>
    </nav>
    <main class="flex-grow">
        <div class="px-4 sm:px-0">
            <div class="max-w-xl mx-auto bg-white p-8 rounded-lg shadow-lg mt-10 mb-6 fade-in bg-white text-black font-sans leading-relaxed tracking-wide">
                <?php if ($success && $order && $orderDetails): ?>
                    <h1 class="text-3xl font-semibold mb-6">Order Receipt</h1>
                    <div class="space-y-2 text-gray-800">
                        <p><span class="font-semibold">Order ID:</span> <?= htmlspecialchars($order['id']) ?></p>
                        <p><span class="font-semibold">Order Date:</span> <?= htmlspecialchars($order['order_date']) ?></p>
                        <p><span class="font-semibold">Full Name:</span> <?= htmlspecialchars($order['full_name']) ?></p>
                        <p><span class="font-semibold">Email:</span> <?= htmlspecialchars($order['email']) ?></p>
                        <p><span class="font-semibold">Phone:</span> <?= htmlspecialchars($order['phone']) ?></p>
                        <p><span class="font-semibold">Location:</span> <?= htmlspecialchars($order['location']) ?></p>
                        <p><span class="font-semibold">Delivery Location:</span> <?= htmlspecialchars($order['address']) ?></p>
                        <p><span class="font-semibold">Payment Method:</span> <?= htmlspecialchars($order['payment_method']) ?></p>
                        <?php if (!empty($order['note'])): ?>
                            <p><span class="font-semibold">Note:</span> <?= htmlspecialchars($order['note']) ?></p>
                        <?php endif; ?>
                    </div>

                    <hr class="my-6 border-gray-300">

                    <h2 class="text-2xl font-semibold mb-3">Purchased Items</h2>
                    <table class="w-full border border-gray-200 rounded-md overflow-hidden">
                        <thead class="bg-gray-50">
                            <tr>
                                <th class="px-4 py-3 text-left text-gray-600 font-medium">Item</th>
                                <th class="px-4 py-3 text-right text-gray-600 font-medium">Quantity</th>
                                <th class="px-4 py-3 text-right text-gray-600 font-medium">Price (each)</th>
                                <th class="px-4 py-3 text-right text-gray-600 font-medium">Subtotal</th>
                            </tr>
                        </thead>
                        <tbody>
                            <?php
                            $total = 0;
                            foreach ($orderDetails as $detail):
                                $subtotal = $detail['quantity'] * $detail['price'];
                                $total += $subtotal;
                            ?>
                                <tr class="border-t border-gray-200">
                                    <td class="px-4 py-3 text-gray-800"><?= htmlspecialchars($detail['name']) ?></td>
                                    <td class="px-4 py-3 text-right"><?= (int)$detail['quantity'] ?></td>
                                    <td class="px-4 py-3 text-right">$<?= number_format($detail['price'], 2) ?></td>
                                    <td class="px-4 py-3 text-right font-semibold">$<?= number_format($subtotal, 2) ?></td>
                                </tr>
                            <?php endforeach; ?>
                        </tbody>
                    </table>

                    <div class="mt-6 text-right font-bold text-xl text-gray-900">
                        Total: $<?= number_format($total, 2) ?>
                    </div>

                    <div class="mt-8">
                        <a href="accessories_logged.php" class="inline-block bg-blue-600 text-white px-6 py-3 rounded-lg hover:bg-blue-700 transition">
                            Continue Shopping
                        </a>
                    </div>

                <?php else: ?>
                    <div class="mb-8">
                        <a href="cart_logged.php" class="inline-flex items-center text-sm font-semibold text-white bg-black hover:text-white hover:bg-gray-600 transition-colors px-5 py-2 rounded-full shadow-sm border border-gray-300">
                            <svg class="w-4 h-4 mr-2" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" d="M15 19l-7-7 7-7" />
                            </svg>
                            Back to Bag
                        </a>
                    </div>

                    <h1 class="text-3xl font-semibold mb-6 text-gray-900">Checkout</h1>

                    <?php if (!empty($errors)): ?>
                        <div class="bg-red-50 border border-red-300 text-red-700 p-4 rounded mb-6">
                            <ul class="list-disc pl-5 space-y-1">
                                <?php foreach ($errors as $error): ?>
                                    <li><?= htmlspecialchars($error) ?></li>
                                <?php endforeach; ?>
                            </ul>
                        </div>
                    <?php endif; ?>

                    <form action="" method="POST" class="space-y-4 relative" id="checkoutForm">
                        <div>
                            <label for="full_name" class="block text-gray-700 font-medium mb-1">Full Name</label>
                            <input type="text" id="full_name" name="full_name" required
                                value="<?= htmlspecialchars($_POST['full_name'] ?? $prefill_name ?? '') ?>"
                                class="form-input w-full border border-gray-300 rounded px-3 py-2" />
                        </div>

                        <div>
                            <label for="email" class="block text-gray-700 font-medium mb-1">Email</label>
                            <input type="email" id="email" name="email" required
                                value="<?= htmlspecialchars($_POST['email'] ?? $prefill_email ?? '') ?>"
                                class="form-input w-full border border-gray-300 rounded px-3 py-2" />
                        </div>

                        <div>
                            <label for="phone" class="block text-gray-700 font-medium mb-1">Phone Number</label>
                            <input type="tel" id="phone" name="phone" required
                                value="<?= htmlspecialchars($_POST['phone'] ?? '') ?>"
                                class="form-input w-full border border-gray-300 rounded px-3 py-2" placeholder="+1234567890" />
                        </div>

                        <div>
                            <label for="location" class="block text-gray-700 font-medium mb-1">Location</label>
                            <input type="text" id="location" name="location" required
                                value="<?= htmlspecialchars($_POST['location'] ?? '') ?>"
                                class="form-input w-full border border-gray-300 rounded px-3 py-2" />
                        </div>
                        <div>
                            <label for="address" class="block text-gray-700 font-medium mb-1">Delivery Location</label>
                            <textarea id="address" name="address" rows="3" required
                                class="form-input w-full border border-gray-300 rounded px-3 py-2 resize-none"><?= htmlspecialchars($_POST['address'] ?? '') ?></textarea>
                        </div>

                        <div>
                            <label for="payment_method" class="block text-gray-700 font-medium mb-1">Payment Method</label>
                            <select id="payment_method" name="payment_method" required
                                class="form-select w-full border border-gray-300 rounded px-3 py-2 bg-white">
                                <option value="" disabled selected>Select payment method</option>
                                <option value="Credit Card" <?= (($_POST['payment_method'] ?? '') === 'Credit Card') ? 'selected' : '' ?>>Credit Card</option>
                                <option value="PayPal" <?= (($_POST['payment_method'] ?? '') === 'PayPal') ? 'selected' : '' ?>>PayPal</option>
                                <option value="Apple Pay" <?= (($_POST['payment_method'] ?? '') === 'Apple Pay') ? 'selected' : '' ?>>Apple Pay</option>
                                <option value="KBZ Pay" <?= (($_POST['payment_method'] ?? '') === 'KBZ Pay') ? 'selected' : '' ?>>KBZ Pay</option>
                                <option value="Wave Pay" <?= (($_POST['payment_method'] ?? '') === 'Wave Pay') ? 'selected' : '' ?>>Wave Pay</option>

                            </select>
                        </div>

                        <div>
                            <label for="color_note" class="block text-gray-700 font-medium mb-2">Note (Optional)</label>
                            <input
                                type="text"
                                id="color_note"
                                name="color_note"
                                placeholder="Any specific instructions or notes"
                                value="<?= htmlspecialchars($_POST['color_note'] ?? '') ?>"
                                class="form-input w-full border border-gray-300 rounded px-3 py-2" />
                        </div>

                        <div class="pt-4">
                            <button
                                type="submit"
                                id="placeOrderBtn"
                                class="bg-black text-white px-6 py-2 rounded-full shadow-md hover:bg-gray-900 hover:shadow-lg transition-all duration-200 font-semibold tracking-wide flex items-center justify-center gap-2 focus:outline-none focus:ring-2 focus:ring-blue-400 focus:ring-offset-2"
                                style="font-family: -apple-system, BlinkMacSystemFont, 'Segoe UI', Roboto, Oxygen, Ubuntu, Cantarell, 'Open Sans', 'Helvetica Neue', sans-serif;">
                                <svg class="w-5 h-5 text-white" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24">
                                    <path stroke-linecap="round" stroke-linejoin="round" d="M5 13l4 4L19 7" />
                                </svg>
                                Place Order
                            </button>
                        </div>
                        <div
                            id="processingOverlay"
                            class="absolute inset-0 bg-white bg-opacity-75 flex items-center justify-center text-green-700 text-xl font-semibold rounded hidden">
                            Processing your order...
                        </div>
                    </form>

                    <?php if ($cartItems): ?>
                        <div class="mt-12">
                            <h2 class="text-xl font-semibold mb-4 text-gray-900">Your Bag</h2>
                            <ul class="divide-y divide-gray-200">
                                <?php
                                $subtotal = 0;
                                foreach ($cartItems as $item):
                                    $originalPrice = $item['price'];
                                    $displayPrice = $originalPrice;

                                    if ($isFriday) {
                                        // Apply Friday 10% discount
                                        $displayPrice = $originalPrice * 0.9;
                                    } elseif ($item['is_promoted'] && $item['discount_percent'] > 0) {
                                        // Apply individual promotion discount
                                        $discount = $item['discount_percent'] / 100;
                                        $displayPrice = $originalPrice * (1 - $discount);
                                    }

                                    $itemTotal = $displayPrice * $item['quantity'];
                                    $subtotal += $itemTotal;
                                ?>
                                    <li class="flex justify-between py-3 items-center">
                                        <span class="text-gray-800 font-medium flex-1"><?= htmlspecialchars($item['name']) ?></span>
                                        <span class="text-gray-600 w-16 text-center">x<?= (int)$item['quantity'] ?></span>
                                        <span class="font-semibold text-gray-900 w-32 text-right">
                                            <?php if ($displayPrice != $originalPrice): ?>
                                                <span class="line-through text-gray-400 mr-1">$<?= number_format($originalPrice, 2) ?></span>
                                                <span class="text-green-600">$<?= number_format($displayPrice, 2) ?></span>
                                            <?php else: ?>
                                                $<?= number_format($originalPrice, 2) ?>
                                            <?php endif; ?>
                                        </span>
                                        <span class="font-semibold text-gray-900 w-28 text-right">
                                            $<?= number_format($itemTotal, 2) ?>
                                        </span>
                                    </li>
                                <?php endforeach; ?>

                            </ul>
                            <div class="mt-4 text-right font-bold text-lg text-gray-900">
                                Total: $<?= number_format($subtotal, 2) ?>
                            </div>
                            <?php if ($isFriday): ?>
                                <div class="mt-2 text-yellow-700 font-semibold text-right">
                                    🎉 Friday Promotion: 10% off all accessories!
                                </div>
                            <?php endif; ?>
                        </div>
                    <?php endif; ?>

                <?php endif; ?>
            </div>
        </div>
    </main>
    <footer class="bg-black text-white text-sm text-center py-4 mt-auto">
        &copy; 2025 AppleCare+. All rights reserved.
    </footer>
</body>
<script>
    document.getElementById('checkoutForm').addEventListener('submit', function(e) {
        const btn = document.getElementById('placeOrderBtn');
        const overlay = document.getElementById('processingOverlay');
        btn.disabled = true;
        btn.textContent = 'Processing...';
        overlay.classList.remove('hidden');
    });
</script>

</html>