<?php
session_start();
require 'AppleCarePlusdb.php';

// Handle filters
$usernameFilter = isset($_GET['username']) ? trim($_GET['username']) : '';
$dateFilter = isset($_GET['purchase_date']) ? trim($_GET['purchase_date']) : '';

// Prepare dynamic query
$query = "
    SELECT upp.*, u.username, u.email AS user_email, pp.name AS plan_name, pp.price AS plan_price
    FROM user_protection_plan AS upp
    JOIN users AS u ON upp.user_id = u.id
    JOIN protection_plans AS pp ON upp.protection_plan_id = pp.id
    WHERE 1
";

$params = [];

if (!empty($usernameFilter)) {
    $query .= " AND u.username LIKE :username";
    $params[':username'] = '%' . $usernameFilter . '%';
}

if (!empty($dateFilter)) {
    $query .= " AND DATE(upp.purchase_date) = :purchase_date";
    $params[':purchase_date'] = $dateFilter;
}

$query .= " ORDER BY upp.purchase_date DESC";

$stmt = $conn->prepare($query);
$stmt->execute($params);
$plans = $stmt->fetchAll();
?>

<body class="bg-gray-100 text-gray-900">

<div class="overflow-x-auto bg-white rounded-2xl shadow-lg p-6 m-6">
    <div class="max-w-6xl mx-auto font-sans">
        <h1 class="text-4xl font-bold mb-8 text-gray-900 tracking-tight">📦 Protection Plan Orders</h1>

        <form method="GET" class="mb-6 flex flex-wrap gap-4 items-center">
            <input type="text" name="username" placeholder="Search by Username"
                value="<?php echo htmlspecialchars($usernameFilter); ?>"
                class="border rounded px-4 py-2 shadow-sm focus:outline-none focus:ring focus:border-blue-300" />

            <input type="date" name="purchase_date"
                value="<?php echo htmlspecialchars($dateFilter); ?>"
                class="border rounded px-4 py-2 shadow-sm focus:outline-none focus:ring focus:border-blue-300" />

            <div class="flex gap-2">
                <button type="submit"
                    class="w-32 bg-black text-white py-2 rounded hover:bg-gray-800 transition flex justify-center items-center gap-1">
                    <i class="fa fa-search"></i> Search
                </button>
                <button type="reset" onclick="window.location.href='admin_view_protection_plans.php';"
                    class="w-32 bg-blue-500 text-white py-2 rounded hover:bg-red-600 transition flex justify-center items-center gap-1">
                    <i class="fa-solid fa-eraser"></i> Reset
                </button>
            </div>
        </form>

        <div class="overflow-x-auto">
            <table class="w-full bg-white border border-gray-200 rounded-xl shadow-sm overflow-hidden text-sm">
                <thead class="bg-gray-100 text-gray-600 uppercase text-xs tracking-wider">
                    <tr>
                        <th class="px-6 py-4 text-left">Username</th>
                        <th class="px-6 py-4 text-left">Email</th>
                        <th class="px-6 py-4 text-left">Plan</th>
                        <th class="px-6 py-4 text-right">Price</th>
                        <th class="px-6 py-4 text-left">Purchase Date</th>
                        <th class="px-6 py-4 text-left">Expiry Date</th>
                        <th class="px-6 py-4 text-left">Status</th>
                        <th class="px-6 py-4 text-left">Device Type</th>
                        <th class="px-6 py-4 text-left">Payment Method</th>
                    </tr>
                </thead>
                <tbody class="text-gray-800">
                    <?php if ($plans): ?>
                        <?php foreach ($plans as $plan): ?>
                            <tr class="hover:bg-gray-50 transition duration-200 border-t border-gray-100">
                                <td class="px-6 py-4"><?php echo htmlspecialchars($plan['username']); ?></td>
                                <td class="px-6 py-4"><?php echo htmlspecialchars($plan['user_email']); ?></td>
                                <td class="px-6 py-4"><?php echo htmlspecialchars($plan['plan_name']); ?></td>
                                <td class="px-6 py-4 text-right text-green-600 font-semibold">
                                    $<?php echo number_format($plan['plan_price'], 2); ?>
                                </td>
                                <td class="px-6 py-4"><?php echo date('M d, Y', strtotime($plan['purchase_date'])); ?></td>
                                <td class="px-6 py-4"><?php echo date('M d, Y', strtotime($plan['expiry_date'])); ?></td>
                                <td class="px-6 py-4">
                                    <span class="font-semibold <?php
                                        echo match (strtolower($plan['status'])) {
                                            'active' => 'text-green-600',
                                            'expired' => 'text-red-600',
                                            default => 'text-yellow-500'
                                        };
                                    ?>">
                                        <?php echo ucfirst($plan['status']); ?>
                                    </span>
                                </td>
                                <td class="px-6 py-4"><?php echo htmlspecialchars($plan['device_type']); ?></td>
                                <td class="px-6 py-4"><?php echo htmlspecialchars($plan['payment_method']); ?></td>
                            </tr>
                        <?php endforeach; ?>
                    <?php else: ?>
                        <tr>
                            <td colspan="9" class="px-6 py-8 text-center text-gray-400 italic">No protection plans found.</td>
                        </tr>
                    <?php endif; ?>
                </tbody>
            </table>
        </div>
    </div>
</div>


