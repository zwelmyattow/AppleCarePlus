<?php
session_start();
?>
<!-- sitemap_admin.php -->
<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <link rel="icon" type="image/x-icon" href="Pic/AppleCarePlusLogo.jpg">

    <title>Site Map | AppleCare+</title>
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <link href="https://cdn.jsdelivr.net/npm/tailwindcss@2.2.19/dist/tailwind.min.css" rel="stylesheet">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/5.15.4/css/all.min.css">
    <link rel="stylesheet" href="https://fonts.googleapis.com/css?family=SF+Pro+Display:400,500,700&display=swap">
    <style>
        body,
        .font-sans {
            font-family: 'SF Pro Display', -apple-system, BlinkMacSystemFont, 'Segoe UI', Roboto, Arial, sans-serif !important;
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

<body class="text-black font-sans">
    <?php include('nav_bar_for_admin_page.php') ?>

    <div class="max-w-6xl mx-auto px-4 py-12">
        <h1 class="text-3xl font-bold mb-8 border-b border-gray-700 pb-2">AppleCare+ Site Map</h1>
        <div class="grid grid-cols-1 md:grid-cols-3 gap-10 fade-in bg-white text-black font-sans leading-relaxed tracking-wide">

            <!-- Shop and Learn -->
            <div>
                <h2 class="text-xl font-semibold mb-4">Shop and Learn</h2>
                <ul class="space-y-2">
                    <li><a href="AC+_for_admin.php" class="hover:underline text-blue-600">Home</a></li>
                    <li><a href="book_repair_admin.php" class="hover:underline text-blue-600">Book</a></li>
                    <li><a href="accessories_admin.php" class="hover:underline text-blue-600">Accessories</a></li>
                    <li><a href="servicing_prices_admin.php" class="hover:underline text-blue-600">Servicing Prices</a></li>
                    <li><a href="protection_plan_admin.php" class="hover:underline text-blue-600">Protection Plans</a></li>
                    <li><a href="AC+_for_admin.php#stores" class="hover:underline text-blue-600">Service Centers</a></li>
                    <li><a href="admin_contact_us.php" class="hover:underline text-blue-600">Contact Us</a></li>
                </ul>
            </div>

            <!-- Account -->
            <div>
                <h2 class="text-xl font-semibold mb-4">Account</h2>
                <ul class="space-y-2">
                    <li><a href="admin_dashboard.php" class="hover:underline text-blue-600">Admin Page</a></li>
                    <li><a href="profile_admin.php" class="hover:underline text-blue-600">Profile</a></li>
                    <li><a href="cart_admin.php" class="hover:underline text-blue-600">My Bag</a></li>
                    <li><a href="user_profile_admin.php" class="hover:underline text-blue-600">My Plans</a></li>
                    <li><a href="user_repair_admin.php" class="hover:underline text-blue-600">My Repairs</a></li>
                    <li><a href="my_orders_admin.php" class="hover:underline text-blue-600">My Orders</a></li>
                    <li><a href="logout.php" class="hover:underline text-blue-600">Logout</a></li>
                </ul>
            </div>

            <!-- Support & Legal -->
            <div>
                <h2 class="text-xl font-semibold mb-4">Support & Legal</h2>
                <ul class="space-y-2">
                    <li><a href="faq_admin.php" class="hover:underline text-blue-600">FAQ</a></li>
                    <li><a href="admin_contact_us.php" class="hover:underline text-blue-600">Customer Service</a></li>
                    <li><a href="terms_and_conditions_admin.php" class="hover:underline text-blue-600">Terms &amp; Conditions</a></li>
                    <li><a href="privacy_admin.php" class="hover:underline text-blue-600">Privacy Policy</a></li>
                </ul>
            </div>
        </div>

        <div class="mt-12 border-t border-black pt-6 text-sm text-black text-center">
            &copy; <?php echo date("Y"); ?> AppleCare+ Admin Panel. All rights reserved.
        </div>
    </div>
</body>

</html>