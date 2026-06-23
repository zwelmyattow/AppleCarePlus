<?php
session_start();
require_once 'AppleCarePlusdb.php';

// Redirect if user not logged in
if (!isset($_SESSION['id'])) {
    header("Location: accessories_admin.php"); // Consider changing to login page if needed
    exit();
}

$user_id = $_SESSION['id'];
$order_id = filter_input(INPUT_GET, 'order_id', FILTER_VALIDATE_INT);

if (!$order_id) {
    echo "No valid order ID specified.";
    exit();
}

try {
    // Verify the order belongs to the logged-in user
    $orderStmt = $conn->prepare("SELECT * FROM orders WHERE id = ? AND user_id = ?");
    $orderStmt->execute([$order_id, $user_id]);
    $order = $orderStmt->fetch(PDO::FETCH_ASSOC);

    if (!$order) {
        echo "Order not found or you don't have permission to view this order.";
        exit();
    }

    // Fetch order details with accessory info
    $detailsStmt = $conn->prepare("
        SELECT od.quantity, od.price, a.name
        FROM order_details od
        JOIN accessories a ON od.accessory_id = a.id
        WHERE od.order_id = ?
    ");
    $detailsStmt->execute([$order_id]);
    $orderDetails = $detailsStmt->fetchAll(PDO::FETCH_ASSOC);
} catch (PDOException $e) {
    // Handle DB errors (avoid showing raw errors in production)
    echo "Database error: " . htmlspecialchars($e->getMessage());
    exit();
}
?>

<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8" />
    <meta name="viewport" content="width=device-width, initial-scale=1" />
    <link rel="icon" type="image/x-icon" href="Pic/AppleCarePlusLogo.jpg" />
    <title>Order Receipt - AppleCare+</title>
    <link href="https://cdn.jsdelivr.net/npm/tailwindcss@2.2.19/dist/tailwind.min.css" rel="stylesheet" />
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css" />
    <style>
        body {
            font-family: -apple-system, BlinkMacSystemFont, 'Segoe UI', Roboto, Helvetica, Arial, sans-serif;
        }
    </style>
    <script>
        function printReceipt() {
            window.print();
        }
    </script>
</head>

<body class="bg-white text-black text-sm sm:text-base min-h-screen flex flex-col">
    <?php include('nav_bar_for_receipt_admin.php'); ?>
    <main class="flex-grow">
        <div class="px-4 sm:px-6 md:px-8 lg:px-10 xl:px-16">
            <div class="w-full max-w-3xl mx-auto border p-6 border-gray-300 sm:p-10 rounded-2xl shadow-lg mb-7 mt-7" id="receipt">
                <img src="Pic/AP+.jpg" width="150" class="mb-3 rounded" alt="AppleCare+ Logo" />
                <h1 class="text-3xl font-semibold mb-2 text-black">Thank you for your purchase.</h1>
                <p class="mb-8 text-gray-700 text-sm">Your order has been received. Below is your receipt.</p>

                <div class="space-y-1 text-sm">
                    <p><span class="font-medium">Order ID:</span> <?php echo htmlspecialchars($order['id']); ?></p>
                    <p><span class="font-medium">Order Date:</span> <?php echo htmlspecialchars($order['order_date']); ?></p>
                    <p><span class="font-medium">Full Name:</span> <?php echo htmlspecialchars($order['full_name']); ?></p>
                    <p><span class="font-medium">Email:</span> <?php echo htmlspecialchars($order['email']); ?></p>
                    <p><span class="font-medium">Phone:</span> <?php echo htmlspecialchars($order['phone']); ?></p>
                    <p><span class="font-medium">Location:</span> <?php echo htmlspecialchars($order['location']); ?></p>
                    <p><span class="font-medium">Delivery Location:</span> <?php echo htmlspecialchars($order['address']); ?></p>
                    <p><span class="font-medium">Payment Method:</span> <?php echo htmlspecialchars($order['payment_method']); ?></p>

                    <?php if (!empty($order['note'])): ?>
                        <p><span class="font-semibold">Note:</span> <?= htmlspecialchars($order['note']) ?></p>
                    <?php endif; ?>
                </div>

                <hr class="my-8 border-gray-300" />

                <h2 class="text-xl font-medium mb-4">Purchased Items</h2>
                <div class="overflow-x-auto">
                    <table class="min-w-full text-sm whitespace-nowrap border-t border-b border-gray-300">
                        <thead>
                            <tr class="text-left text-gray-600 uppercase text-xs tracking-wide">
                                <th class="py-3">Item</th>
                                <th class="py-3">Qty</th>
                                <th class="py-3">Price</th>
                                <th class="py-3">Subtotal</th>
                            </tr>
                        </thead>
                        <tbody class="divide-y divide-gray-200">
                            <?php
                            $total = 0;
                            foreach ($orderDetails as $detail):
                                $subtotal = $detail['quantity'] * $detail['price'];
                                $total += $subtotal;
                            ?>
                                <tr>
                                    <td class="py-2"><?php echo htmlspecialchars($detail['name']); ?></td>
                                    <td class="py-2"><?php echo (int)$detail['quantity']; ?></td>
                                    <td class="py-2">$<?php echo number_format($detail['price'], 2); ?></td>
                                    <td class="py-2">$<?php echo number_format($subtotal, 2); ?></td>
                                </tr>
                            <?php endforeach; ?>
                        </tbody>
                    </table>
                </div>

                <div class="mt-6 text-right text-lg font-semibold">
                    Total: $<?php echo number_format($total, 2); ?>
                </div>

                <div class="no-print mt-10 flex flex-col sm:flex-row justify-between items-stretch sm:items-center gap-4">
                    <a href="accessories_admin.php" class="w-full sm:w-auto text-center text-black border border-black px-6 py-2 rounded-full hover:bg-black hover:text-white transition-all">
                        Continue Shopping
                    </a>
                    <button onclick="printReceipt()" class="w-full sm:w-auto text-black border border-black px-6 py-2 rounded-full hover:bg-black hover:text-white transition-all">
                        Download / Print Receipt
                    </button>
                </div>
            </div>
        </div>
    </main>

    <footer class="bg-black text-white text-sm text-center py-4 mt-auto">
        &copy; 2025 AppleCare+. All rights reserved.
    </footer>
</body>

</html>