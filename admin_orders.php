<?php
include 'AppleCarePlusdb.php'; // PDO connection

$sql = "SELECT
            orders.id AS order_id,
            users.username,
            GROUP_CONCAT(CONCAT(accessories.name, ' x', order_details.quantity) SEPARATOR ', ') AS accessories_list,
            SUM(order_details.quantity * accessories.price) AS total_price,
            orders.order_date
        FROM orders
        JOIN users ON orders.user_id = users.id
        JOIN order_details ON orders.id = order_details.order_id
        JOIN accessories ON order_details.accessory_id = accessories.id
        GROUP BY orders.id, users.username, orders.order_date
        ORDER BY orders.order_date DESC";

$stmt = $conn->prepare($sql);
$stmt->execute();
$orders = $stmt->fetchAll(PDO::FETCH_ASSOC);
?>

<!-- Main container -->
<div class="max-w-5xl mx-auto p-8 bg-white shadow-md rounded-md font-sans" style="font-family: -apple-system, BlinkMacSystemFont, 'Segoe UI', Roboto, Oxygen, Ubuntu, Cantarell, 'Helvetica Neue', sans-serif;">
    <h1 class="text-3xl font-semibold mb-8 text-gray-900">All Orders</h1>

    <div class="overflow-x-auto">
        <table class="w-full border border-gray-300 rounded-md" style="border-collapse: separate; border-spacing: 0;">
            <thead class="bg-gray-100 border-b border-gray-300">
                <tr>
                    <th class="py-3 px-6 text-left text-gray-600 font-medium border-r border-gray-300">Order ID</th>
                    <th class="py-3 px-6 text-left text-gray-600 font-medium border-r border-gray-300">Username</th>
                    <th class="py-3 px-6 text-left text-gray-600 font-medium border-r border-gray-300">Accessories</th>
                    <th class="py-3 px-6 text-right text-gray-600 font-medium border-r border-gray-300">Total Price</th>
                    <th class="py-3 px-6 text-left text-gray-600 font-medium">Order Date</th>
                </tr>
            </thead>
            <tbody>
                <?php if ($orders): ?>
                    <?php foreach ($orders as $row): ?>
                        <tr class="border-b border-gray-200 hover:bg-gray-50 transition-colors duration-150">
                            <td class="py-4 px-6 border-r border-gray-300 text-gray-900 font-semibold"><?php echo $row['order_id']; ?></td>
                            <td class="py-4 px-6 border-r border-gray-300 text-gray-700"><?php echo htmlspecialchars($row['username']); ?></td>
                            <td class="py-4 px-6 border-r border-gray-300 text-gray-700 max-w-xl"><?php echo htmlspecialchars($row['accessories_list']); ?></td>
                            <td class="py-4 px-6 border-r border-gray-300 text-gray-900 font-semibold text-right">$<?php echo number_format($row['total_price'], 2); ?></td>
                            <td class="py-4 px-6 text-gray-700"><?php echo date('M d, Y', strtotime($row['order_date'])); ?></td>
                        </tr>
                    <?php endforeach; ?>
                <?php else: ?>
                    <tr>
                        <td colspan="5" class="py-6 text-center text-gray-500 italic">No orders found.</td>
                    </tr>
                <?php endif; ?>
            </tbody>
        </table>
    </div>
</div>
