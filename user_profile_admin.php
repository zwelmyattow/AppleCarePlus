<?php
session_start();
?>
<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8" />
    <meta name="viewport" content="width=device-width, initial-scale=1.0" />
    <title>My Plans |  AppleCare+</title>
    <link rel="icon" type="image/x-icon" href="Pic/AppleCarePlusLogo.jpg">
    <link href="https://cdn.jsdelivr.net/npm/tailwindcss@2.2.19/dist/tailwind.min.css" rel="stylesheet">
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
        /* Fix for the services section alignment */
        .service-image {
            object-fit: cover;
            transition: transform 0.3s ease, opacity 0.3s ease;
        }


        /* When hovered, scale the image */
        .service-image:hover {
            transform: scale(1.1);
            /* Scales the image */
            opacity: 0.9;
            /* Optionally, you can also slightly fade the image on hover */
            animation: zoomIn 0.5s ease-in-out;
            /* Apply animation */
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

        #fullLoader p {
            letter-spacing: 1px;
        }

        /* Protection Plans Section Hover Effect */
        #plans {
            background-color: rgb(234, 236, 238)
        }

        /* Find Our Service Centers Section Hover Effect */
        #stores {
            background-color: white;
            transition: background-color 0.3s ease;
        }

        #stores:hover {
            background-color: #f9fafb;
            /* Subtle hover color */
        }

        /* Add smooth transition for text and buttons */
        a:hover,
        .px-3:hover,
        .hover\:opacity-80:hover {
            transition: all 0.3s ease-in-out;
            transform: scale(1.05);
            /* Slightly increase scale */
        }

        a {
            transition: all 0.3s ease-in-out;
        }

        /* Smooth Button Hover Effect */
        a:hover {
            background-color: #000;
            /* Black for buttons */
            color: #fff;
        }

        #contact {
            background-color: rgb(234, 236, 238)
        }

        html {
            scroll-behavior: smooth;
        }
    </style>
</head>

<body class="">
    <?php include('nav_bar_for_act_proplan_admin.php') ?>
    <?php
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
    $plans = $stmt->fetchAll(PDO::FETCH_ASSOC);

    // Now $plans contains device_type and payment_method (because of upp.*)
    // You can access for example:
    // $plans[0]['device_type'], $plans[0]['payment_method'] in your display logic

    ?>

    <!DOCTYPE html>
    <html lang="en">

    <head>
        <meta charset="UTF-8" />
        <meta name="viewport" content="width=device-width, initial-scale=1.0">
        <script src="https://cdn.tailwindcss.com"></script>
    </head>

    <body class="bg-gray-100 text-gray-900 font-sans min-h-screen px-4 py-8 pb-24">

        <h2 class="text-3xl font-bold text-center text-black mt-6 mb-10">Your Active Protection Plans</h2>

        <?php if ($plans): ?>
            <div class="grid gap-6 max-w-5xl mx-auto grid-cols-1 sm:grid-cols-2 lg:grid-cols-3 fade-in bg-white text-black font-sans leading-relaxed tracking-wide">
                <?php foreach ($plans as $plan): ?>
                    <div class="bg-white rounded-2xl shadow-lg hover:shadow-xl transition-shadow duration-300 p-6 mb-10">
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

    <a id="backToTop" href="#top"
        class="hidden fixed bottom-4 right-4 bg-black text-white p-3 rounded-full shadow-md hover:bg-gray-800 transition">
        <svg xmlns="http://www.w3.org/2000/svg" class="w-6 h-6" fill="none"
            viewBox="0 0 24 24" stroke="currentColor" stroke-width="2">
            <path stroke-linecap="round" stroke-linejoin="round" d="M5 15l7-7 7 7" />
        </svg>
    </a>


    <!-- Footer -->
    <?php include 'footer_admin.php'; ?>
    <?php
    include 'chatbot.php'; // Include chatbot functionality
    ?>
    <div id="loadingOverlay"
        class="fixed inset-0 bg-black bg-opacity-80 flex flex-col items-center justify-center text-white text-2xl hidden z-50 space-y-4">
        <div class="animate-spin rounded-full h-12 w-12 border-t-4 border-white"></div>
        <div>Logging out...</div>
    </div>

    <!-- Full-Screen Loading Spinner -->
    <div id="fullLoader" class="fixed inset-0 bg-black bg-opacity-80 flex items-center justify-center z-50 hidden">
        <div class="text-center">
            <svg class="animate-spin h-12 w-12 text-white mx-auto mb-4" xmlns="http://www.w3.org/2000/svg" fill="none"
                viewBox="0 0 24 24">
                <circle class="opacity-25" cx="12" cy="12" r="10" stroke="currentColor"
                    stroke-width="4"></circle>
                <path class="opacity-75" fill="currentColor"
                    d="M4 12a8 8 0 018-8V0C5.373 0 0 5.373 0 12h4z"></path>
            </svg>
            <p class="text-white text-lg animate-pulse font-semibold">Processing...</p>
        </div>
    </div>
    <script>
        const backToTopBtn = document.getElementById("backToTop");

        window.addEventListener("scroll", () => {
            if (window.scrollY > 300) {
                backToTopBtn.classList.remove("hidden");
            } else {
                backToTopBtn.classList.add("hidden");
            }
        });
    </script>
</body>

</html>