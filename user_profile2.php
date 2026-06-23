<?php
session_start();
require 'AppleCarePlusdb.php';

if (!isset($_SESSION['id'])) {
    header('Location: HomePage.php');
    exit();
}

$user_id = $_SESSION['id'];

$stmt = $conn->prepare("
    SELECT upp.*, pp.name, pp.description, pp.price
    FROM user_protection_plan AS upp
    JOIN protection_plans AS pp ON upp.protection_plan_id = pp.id
    WHERE upp.user_id = ? AND upp.status = 'active' AND upp.expiry_date > NOW()
    ORDER BY upp.expiry_date ASC
");
$stmt->execute([$user_id]);
$plans = $stmt->fetchAll();
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8" />
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Your Active Protection Plans</title>
    <script src="https://cdn.tailwindcss.com"></script>
</head>
<body class="bg-gray-100 text-gray-900 font-sans min-h-screen px-4 py-8">

    <h2 class="text-3xl font-bold text-center text-black mb-10">Your Active Protection Plans</h2>

    <?php if ($plans): ?>
        <div class="grid gap-6 max-w-5xl mx-auto grid-cols-1 sm:grid-cols-2 lg:grid-cols-3">
            <?php foreach ($plans as $plan): ?>
                <div class="bg-white rounded-2xl shadow-lg hover:shadow-xl transition-shadow duration-300 p-6">
                    <div class="text-blue-600 text-xl font-semibold mb-1">
                        <?= htmlspecialchars($plan['name']) ?>
                    </div>
                    <div class="text-gray-800 font-medium mb-2">
                        $<?= number_format($plan['price'], 2) ?>
                    </div>
                    <div class="text-gray-600 text-sm mb-4 leading-relaxed">
                        <?= htmlspecialchars($plan['description']) ?>
                    </div>
                    <hr class="my-3">
                    <div class="text-gray-500 text-sm mb-1"><strong>Purchased on:</strong> <?= htmlspecialchars($plan['purchase_date']) ?></div>
                    <div class="text-gray-500 text-sm mb-1"><strong>Expiry date:</strong> <?= htmlspecialchars($plan['expiry_date']) ?></div>
                    <div class="text-gray-500 text-sm mb-1"><strong>Status:</strong> <?= ucfirst(htmlspecialchars($plan['status'])) ?></div>
                    <div class="text-gray-500 text-sm mb-1"><strong>Device Type:</strong> <?= htmlspecialchars($plan['device_type']) ?></div>
                    <div class="text-gray-500 text-sm"><strong>Payment Method:</strong> <?= htmlspecialchars($plan['payment_method']) ?></div>
                </div>
            <?php endforeach; ?>
        </div>
    <?php else: ?>
        <p class="text-center text-gray-500 text-lg mt-20 max-w-xl mx-auto">
            You do not have any active protection plans.
        </p>
    <?php endif; ?>

</body>
</html>
