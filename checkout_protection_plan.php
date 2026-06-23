<?php
session_start();
?>
<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8" />
    <meta name="viewport" content="width=device-width, initial-scale=1.0" />
    <title>AppleCare+</title>
    <link rel="icon" type="image/x-icon" href="Pic/AppleCarePlusLogo.jpg">
    <link href="https://cdn.jsdelivr.net/npm/tailwindcss@2.2.19/dist/tailwind.min.css" rel="stylesheet">

    <style>
        html {
            scroll-behavior: smooth;
        }

        p.error {
            color: #d0021b;
            font-weight: 600;
            margin-top: 1rem;
        }

        h2 {
            font-weight: 700;
            font-size: 1.8rem;
            color: #1f2937;
        }
    </style>
</head>

<body class="bg-gray-50 text-gray-800 min-h-screen flex flex-col">

    <?php
    require 'AppleCarePlusdb.php';

    if (!isset($_SESSION['id'])) {
        header('Location: HomePage.php');
        exit();
    }

    if (!isset($_GET['plan_id'])) {
        echo "<div class='p-6 text-center text-red-600 font-bold'>No protection plan selected.</div>";
        exit();
    }

    $plan_id = intval($_GET['plan_id']);

    $stmt = $conn->prepare("SELECT * FROM protection_plans WHERE id = ?");
    $stmt->execute([$plan_id]);
    $plan = $stmt->fetch();

    if (!$plan) {
        echo "<div class='p-6 text-center text-red-600 font-bold'>Protection plan not found.</div>";
        exit();
    }

    $user_stmt = $conn->prepare("SELECT username, email FROM users WHERE id = ?");
    $user_stmt->execute([$_SESSION['id']]);
    $user = $user_stmt->fetch();

    $full_name_prefill = $user['username'] ?? '';
    $email_prefill = $user['email'] ?? '';

    $error = '';

    $device_types = ['iPhone', 'iPad', 'MacBook', 'Apple Watch', 'AirPod', 'Other'];
    $payment_methods = ['Credit Card', 'PayPal', 'Apple Pay', 'KBZ Pay', 'Wave Pay'];

    if ($_SERVER['REQUEST_METHOD'] === 'POST') {
        $full_name = trim($_POST['full_name'] ?? '');
        $email = trim($_POST['email'] ?? '');
        $phone = trim($_POST['phone'] ?? '');
        $address = trim($_POST['address'] ?? '');
        $device_type = $_POST['device_type'] ?? '';
        $payment_method = $_POST['payment_method'] ?? '';

        if (!$full_name || !$email || !$phone || !$address || !$device_type || !$payment_method) {
            $error = "Please fill in all the required fields.";
        } elseif (!filter_var($email, FILTER_VALIDATE_EMAIL)) {
            $error = "Please enter a valid email address.";
        } elseif (!in_array($device_type, $device_types)) {
            $error = "Please select a valid device type.";
        } elseif (!in_array($payment_method, $payment_methods)) {
            $error = "Please select a valid payment method.";
        } else {
            $user_id = $_SESSION['id'];
            $purchase_date = date('Y-m-d H:i:s');
            $expiry_date = date('Y-m-d H:i:s', strtotime("+{$plan['duration_months']} months"));
            $payment_id = uniqid('pay_');
            $status = 'active';

            $stmt = $conn->prepare("
            INSERT INTO user_protection_plan 
            (user_id, protection_plan_id, purchase_date, expiry_date, status, payment_id, full_name, email, phone, billing_address, device_type, payment_method, created_at, updated_at) 
            VALUES (?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, NOW(), NOW())
        ");
            $stmt->execute([
                $user_id,
                $plan_id,
                $purchase_date,
                $expiry_date,
                $status,
                $payment_id,
                $full_name,
                $email,
                $phone,
                $address,
                $device_type,
                $payment_method,
            ]);

            $_SESSION['billing_info'] = [
                'full_name' => $full_name,
                'email' => $email,
                'phone' => $phone,
                'address' => $address,
                'device_type' => $device_type,
                'payment_method' => $payment_method,
            ];

            header('Location: protection_plan_success.php');
            exit();
        }
    }

    ?>
    <?php include('nav_bar_for_loged_page.php') ?>
    <main class="max-w-2xl w-full mx-auto p-8 bg-white shadow-2xl rounded-3xl mt-12 mb-12 border border-gray-200">
        <a href="protection_plan_logged.php" class="inline-flex items-center bg-gray-100 hover:bg-gray-200 text-gray-800 font-medium px-4 py-2 rounded-full shadow transition mb-6">
            <svg class="w-4 h-4 mr-2" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" d="M15 19l-7-7 7-7"/></svg>
            Back to Plans
        </a>

        <div class="flex items-center mb-6">
            <div>
                <h2 class="mb-1 text-2xl font-semibold text-gray-900 tracking-tight"><?php echo htmlspecialchars($plan['name']); ?></h2>
                <p class="text-gray-500 text-sm">AppleCare+ Protection Plan</p>
            </div>
        </div>

        <div class="mb-4 flex items-center space-x-4">
            <span class="text-gray-700 text-lg font-medium">Price:</span>
            <span class="text-2xl font-bold text-black">$<?php echo number_format($plan['price'], 2); ?></span>
        </div>
        <p class="mb-8 text-gray-600 text-base"><?php echo htmlspecialchars($plan['description']); ?></p>

        <?php if ($error): ?>
            <p class="error text-center"><?php echo $error; ?></p>
        <?php endif; ?>

        <form method="POST" novalidate class="space-y-6">
            <div>
                <label for="full_name" class="block font-semibold text-gray-800 mb-1">Full Name</label>
                <input type="text" id="full_name" name="full_name" value="<?php echo htmlspecialchars($_POST['full_name'] ?? $full_name_prefill); ?>" required class="block w-full border border-gray-300 rounded-xl p-3 focus:ring-2 focus:ring-black focus:outline-none bg-gray-50 text-gray-900 transition" />
            </div>

            <div>
                <label for="email" class="block font-semibold text-gray-800 mb-1">Email Address</label>
                <input type="email" id="email" name="email" value="<?php echo htmlspecialchars($_POST['email'] ?? $email_prefill); ?>" required class="block w-full border border-gray-300 rounded-xl p-3 focus:ring-2 focus:ring-black focus:outline-none bg-gray-50 text-gray-900 transition" />
            </div>

            <div>
                <label for="phone" class="block font-semibold text-gray-800 mb-1">Phone Number</label>
                <input type="text" id="phone" name="phone" value="<?php echo htmlspecialchars($_POST['phone'] ?? ''); ?>" required class="block w-full border border-gray-300 rounded-xl p-3 focus:ring-2 focus:ring-black focus:outline-none bg-gray-50 text-gray-900 transition" />
            </div>

            <div>
                <label for="address" class="block font-semibold text-gray-800 mb-1">Billing Address</label>
                <textarea id="address" name="address" required class="block w-full border border-gray-300 rounded-xl p-3 focus:ring-2 focus:ring-black focus:outline-none bg-gray-50 text-gray-900 min-h-[80px] transition"><?php echo htmlspecialchars($_POST['address'] ?? ''); ?></textarea>
            </div>

            <div>
                <label for="device_type" class="block font-semibold text-gray-800 mb-1">Device Type</label>
                <select id="device_type" name="device_type" required class="block w-full border border-gray-300 rounded-xl p-3 bg-gray-50 text-gray-900">
                    <option value="" disabled <?php echo !isset($_POST['device_type']) ? 'selected' : ''; ?>>Select your device</option>
                    <?php foreach ($device_types as $type): ?>
                        <option value="<?php echo $type; ?>" <?php echo (($_POST['device_type'] ?? '') === $type) ? 'selected' : ''; ?>>
                            <?php echo $type; ?>
                        </option>
                    <?php endforeach; ?>
                </select>
            </div>

            <div>
                <label for="payment_method" class="block font-semibold text-gray-800 mb-1">Payment Method</label>
                <select id="payment_method" name="payment_method" required class="block w-full border border-gray-300 rounded-xl p-3 bg-gray-50 text-gray-900">
                    <option value="" disabled <?php echo !isset($_POST['payment_method']) ? 'selected' : ''; ?>>Select payment method</option>
                    <?php foreach ($payment_methods as $method): ?>
                        <option value="<?php echo $method; ?>" <?php echo (($_POST['payment_method'] ?? '') === $method) ? 'selected' : ''; ?>>
                            <?php echo $method; ?>
                        </option>
                    <?php endforeach; ?>
                </select>
            </div>
            <div class="text-gray-600 text-sm mt-2">
                <p>By clicking "Confirm Purchase", you agree to the <a href="terms_and_conditions_logged.php" class="text-blue-600 hover:underline">Terms and Conditions</a> of AppleCare+.</p>
            </div>

            <button type="submit" class="w-full bg-black hover:bg-gray-900 text-white font-semibold py-3 px-4 rounded-xl transition-colors text-lg shadow-lg">Confirm Purchase</button>
        </form>
    </main>

    <footer class="bg-black text-white text-sm text-center py-4 mt-auto">
        <p>&copy; 2025 AppleCare+. All rights reserved.</p>
    </footer>

    <!-- Full-Screen Loading Spinner -->
    <div id="fullLoader" class="fixed inset-0 bg-black bg-opacity-80 flex items-center justify-center z-50 hidden">
        <div class="text-center">
            <svg class="animate-spin h-12 w-12 text-white mx-auto mb-4" xmlns="http://www.w3.org/2000/svg" fill="none"
                viewBox="0 0 24 24">
                <circle class="opacity-25" cx="12" cy="12" r="10" stroke="currentColor" stroke-width="4"></circle>
                <path class="opacity-75" fill="currentColor"
                    d="M4 12a8 8 0 018-8V0C5.373 0 0 5.373 0 12h4z"></path>
            </svg>
            <p class="text-white text-lg animate-pulse font-semibold">Processing...</p>
        </div>
    </div>
</body>

</html>