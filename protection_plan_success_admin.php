<?php
session_start();

if (!isset($_SESSION['id'])) {
    header('Location: HomePage.php');
    exit();
}

// Retrieve billing info from session (optional)
$billing_info = $_SESSION['billing_info'] ?? null;
?>

<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8" />
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Purchase Successful</title>
    <script src="https://cdn.tailwindcss.com"></script>
</head>
<link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.0/css/all.min.css">

<body class="bg-gray-100 text-gray-900 font-sans">

    <!-- Include Navbar -->
    <?php include('nav_bar_for_admin_page.php'); ?>

    <!-- Main Container -->
    <div class="max-w-xl mx-auto mt-16 bg-white shadow-md rounded-2xl p-8 text-center">
        <h2 class="text-3xl font-bold text-blue-600 mb-4">Purchase Successful!</h2>
        <p class="text-gray-600 text-lg mb-6">Thank you for purchasing the protection plan.</p>

        <?php if ($billing_info): ?>
            <div class="text-left mt-6 space-y-2">
                <h3 class="text-xl font-semibold text-black mb-2">Billing Information:</h3>
                <p><span class="font-medium">Name:</span> <?= htmlspecialchars($billing_info['full_name']) ?></p>
                <p><span class="font-medium">Email:</span> <?= htmlspecialchars($billing_info['email']) ?></p>
                <p><span class="font-medium">Phone:</span> <?= htmlspecialchars($billing_info['phone']) ?></p>
                <p><span class="font-medium">Address:</span><br><?= nl2br(htmlspecialchars($billing_info['address'])) ?></p>
                <p><span class="font-medium">Device Type:</span> <?= htmlspecialchars($billing_info['device_type']) ?></p>
                <p><span class="font-medium">Payment Method:</span> <?= htmlspecialchars($billing_info['payment_method']) ?></p>
            </div>
        <?php endif; ?>

        <a href="user_profile_admin.php" class="inline-block mt-8 bg-blue-600 text-white px-6 py-3 rounded-lg text-lg font-semibold hover:bg-blue-700 transition">Go to your profile</a>
    </div>

    <!-- Footer -->
    <footer class="fixed bottom-0 left-0 w-full bg-black text-white text-center p-4 text-sm">
        <p>&copy; 2025 AppleCare+. All rights reserved.</p>
    </footer>

</body>

</html>