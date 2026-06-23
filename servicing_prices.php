<?php
session_start();
$lang = $_SESSION['lang'] ?? 'en';
$lang_data = include "lang/{$lang}.php";
?>
<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8" />
    <meta name="viewport" content="width=device-width, initial-scale=1.0" />
    <meta name="description" content="AppleCare+ is a trusted E-Commerce platform in Myanmar that offers official Apple accessories, repair bookings, and protection plans." />
    <meta name="robots" content="index, follow">
    <title>Repair & Servicing Price List | AppleCare+</title>
    <link rel="icon" type="image/x-icon" href="Pic/AppleCarePlusLogo.jpg">
    <link href="https://cdn.jsdelivr.net/npm/tailwindcss@2.2.19/dist/tailwind.min.css" rel="stylesheet">


    <style>
        .fade-in {
            animation: fadeIn 1.2s cubic-bezier(0.4, 0, 0.2, 1) both;
        }

        @keyframes fadeIn {
            from {
                opacity: 0;
                transform: translateY(20px);
            }

            to {
                opacity: 1;
                transform: translateY(0);
            }
        }

        .typing-indicator {
            display: flex;
            align-items: center;
            gap: 4px;
            height: 24px;
        }

        @keyframes typingFade {

            0%,
            80%,
            100% {
                opacity: 0.3;
            }

            40% {
                opacity: 1;
            }
        }

        .typing-dot {
            width: 6px;
            height: 6px;
            background-color: #a0aec0;
            border-radius: 9999px;
            animation: typingFade 1.4s infinite both;
        }

        .typing-dot:nth-child(1) {
            animation-delay: 0s;
        }

        .typing-dot:nth-child(2) {
            animation-delay: 0.2s;
        }

        .typing-dot:nth-child(3) {
            animation-delay: 0.4s;
        }

        @keyframes bounce {

            0%,
            80%,
            100% {
                transform: scale(0);
            }

            40% {
                transform: scale(1);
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

    <?php include('nav_bar_for_service_pricing.php') ?>

    <?php
    include 'AppleCarePlusdb.php'; // PDO connection
    ?>

    <div class="max-w-5xl mx-auto px-4 py-12 bg-white text-black font-sfpro bg-white text-black rounded-3xl shadow-xl border border-gray-200 mt-6 mb-6 fade-in bg-white text-black font-sans leading-relaxed tracking-wide">
        <div class="text-center mb-12">
            <h1 class="text-4xl font-semibold text-gray-900 tracking-tight font-sfprodisplay"><?= $lang_data['service_title']; ?></h1>
            <p class="text-gray-500 mt-2 text-lg font-sfpro"><?= $lang_data['service_subtitle']; ?></p>
        </div>

        <?php
        // Get current filters from GET request
        $search = isset($_GET['search']) ? trim($_GET['search']) : '';
        $filterRepairType = isset($_GET['repair_type']) ? trim($_GET['repair_type']) : '';

        // Fetch distinct repair types for dropdown filter
        $repairTypesStmt = $conn->query("SELECT DISTINCT repair_type FROM servicing_prices ORDER BY repair_type ASC");
        $repairTypes = $repairTypesStmt->fetchAll(PDO::FETCH_COLUMN);

        $categories = ['iPhone', 'MacBook', 'iPad', 'Apple Watch', 'AirPods', 'Apple TV', 'HomePod', 'AirTag'];
        ?>

        <!-- Filter Form -->
        <form method="GET" class="mb-10">
            <div class="flex flex-wrap gap-4 justify-center items-center">
                <input
                    type="text"
                    name="search"
                    placeholder="Search by model"
                    value="<?php echo htmlspecialchars($search); ?>"
                    class="border border-gray-300 rounded-full px-5 py-2 w-64 focus:outline-none focus:ring-2 focus:ring-gray-800 bg-gray-50 font-sfpro text-gray-900 placeholder-gray-400 shadow-sm transition" />

                <select
                    name="repair_type"
                    class="border border-gray-300 rounded-full px-5 py-2 w-52 focus:outline-none focus:ring-2 focus:ring-gray-800 bg-gray-50 font-sfpro text-gray-900 shadow-sm transition">
                    <option value="">All Repair Types</option>
                    <?php foreach ($repairTypes as $type): ?>
                        <option value="<?php echo htmlspecialchars($type); ?>" <?php if ($type === $filterRepairType) echo 'selected'; ?>>
                            <?php echo htmlspecialchars($type); ?>
                        </option>
                    <?php endforeach; ?>
                </select>

                <button
                    type="submit"
                    class="bg-black text-white px-6 py-2 rounded-full hover:bg-gray-900 transition font-sfpro font-medium shadow">
                    <i class="fa fa-search"></i> Search
                </button>

                <a
                    href="<?php echo strtok($_SERVER["REQUEST_URI"], '?'); ?>"
                    class="bg-gray-200 text-gray-800 px-6 py-2 rounded-full hover:bg-gray-300 transition font-sfpro font-medium shadow text-center">
                    <i class="fa-solid fa-eraser"></i> Reset
                </a>
            </div>
        </form>

        <?php
        foreach ($categories as $category) {
            echo "<div class='mb-12'>";
            echo "<h2 class='text-2xl font-semibold text-gray-900 mb-4 border-b border-gray-200 pb-2 font-sfprodisplay tracking-tight flex items-center gap-2'>";
            echo "<span class='inline-block w-2 h-2 bg-gray-900 rounded-full'></span> $category";
            echo "</h2>";

            // Build SQL with filters
            $sql = "SELECT model, repair_type, price FROM servicing_prices WHERE category = :category";
            $params = ['category' => $category];

            if ($search !== '') {
                $sql .= " AND model LIKE :search";
                $params['search'] = '%' . $search . '%';
            }

            if ($filterRepairType !== '') {
                $sql .= " AND repair_type = :repair_type";
                $params['repair_type'] = $filterRepairType;
            }

            $sql .= " ORDER BY model ASC, repair_type ASC";

            $stmt = $conn->prepare($sql);
            $stmt->execute($params);
            $rows = $stmt->fetchAll(PDO::FETCH_ASSOC);

            if ($rows) {
                echo '<div class="overflow-x-auto rounded-2xl shadow border border-gray-100">';
                echo '<table class="w-full border-collapse font-sfpro text-base">';
                echo '<thead>';
                echo '<tr class="bg-gray-50 text-gray-700 text-sm uppercase tracking-wider">';
                echo '<th class="text-left px-6 py-4 border-b border-gray-200 font-medium">Model</th>';
                echo '<th class="text-left px-6 py-4 border-b border-gray-200 font-medium">Repair Type</th>';
                echo '<th class="text-left px-6 py-4 border-b border-gray-200 font-medium">Price</th>';
                echo '</tr>';
                echo '</thead>';
                echo '<tbody class="bg-white">';

                foreach ($rows as $row) {
                    echo '<tr class="hover:bg-gray-100 transition">';
                    echo '<td class="px-6 py-4 border-b border-gray-100 text-gray-900">' . htmlspecialchars($row['model']) . '</td>';
                    echo '<td class="px-6 py-4 border-b border-gray-100 text-gray-700">' . htmlspecialchars($row['repair_type']) . '</td>';
                    echo '<td class="px-6 py-4 border-b border-gray-100 text-gray-900 font-semibold">$' . number_format($row['price'], 2) . '</td>';
                    echo '</tr>';
                }

                echo '</tbody>';
                echo '</table>';
                echo '</div>';
            } else {
                echo "<p class='text-gray-400 italic font-sfpro'>No pricing available for this category.</p>";
            }

            echo "</div>";
        }
        ?>
    </div>
    <style>
        @font-face {
            font-family: 'SF Pro Display';
            src: url('https://cdn.jsdelivr.net/npm/@fontsource-variable/sf-pro-display/files/sf-pro-display-latin-variable-wghtOnly-normal.woff2') format('woff2');
            font-weight: 100 900;
            font-display: swap;
        }

        @font-face {
            font-family: 'SF Pro';
            src: url('https://cdn.jsdelivr.net/npm/@fontsource-variable/sf-pro/files/sf-pro-latin-variable-wghtOnly-normal.woff2') format('woff2');
            font-weight: 100 900;
            font-display: swap;
        }

        .font-sfpro {
            font-family: 'SF Pro', 'San Francisco', 'Helvetica Neue', Arial, sans-serif;
        }

        .font-sfprodisplay {
            font-family: 'SF Pro Display', 'San Francisco', 'Helvetica Neue', Arial, sans-serif;
        }
    </style>





    <!-- Footer -->
    <?php include 'footer_homepage.php'; ?>

    <!-- Modal (Login & Sign Up Toggle) -->
    <div id="loginModal" class="fixed inset-0 bg-black bg-opacity-40 backdrop-blur-sm flex items-center justify-center z-50 hidden">
        <div class="bg-white text-black p-8 rounded shadow-lg w-full max-w-md relative modal-box transition-all duration-300 scale-100 opacity-100"><button onclick="toggleLoginModal()" class="absolute top-2 right-2 text-xl font-bold">&times;</button>
            <h2 id="modalTitle" class="text-2xl font-semibold mb-6 text-center transition-opacity duration-500">Login to AppleCare+</h2>

            <!-- Login Form -->
            <form id="loginForm" action="login_process.php" method="POST" class="transition-all duration-300 opacity-100 scale-100">
                <label class="block mb-4">
                    <span class="block mb-1">Email</span>
                    <input type="email" name="email" class="w-full px-4 py-2 rounded border border-gray-300 focus:outline-none focus:ring-2 focus:ring-black" required>
                </label>
                <label class="block mb-6">
                    <span class="block mb-1">Password</span>
                    <input type="password" name="password" class="w-full px-4 py-2 rounded border border-gray-300 focus:outline-none focus:ring-2 focus:ring-black" required>
                </label>
                <button id="loginBtn" type="submit" class="w-full bg-black text-white py-2 rounded transition-all duration-300 hover:bg-gray-800 hover:scale-105 flex items-center justify-center gap-2">
                    <span class="login-text">Login</span>
                    <svg class="hidden spinner w-5 h-5 animate-spin" xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24">
                        <circle class="opacity-25" cx="12" cy="12" r="10" stroke="white" stroke-width="4"></circle>
                        <path class="opacity-75" fill="white" d="M4 12a8 8 0 018-8v4l3-3-3-3v4a8 8 0 100 16v-4l-3 3 3 3v-4a8 8 0 01-8-8z"></path>
                    </svg>
                </button>


            </form>

            <!-- Sign Up Form -->
            <form id="signUpForm" class="hidden opacity-0 scale-95 transition-all duration-300" action="signup_process.php" method="POST">
                <label class="block mb-4">
                    <span class="block mb-1">Full Name</span>
                    <input type="text" name="fullname" class="w-full px-4 py-2 rounded border border-gray-300 focus:outline-none focus:ring-2 focus:ring-black" required>
                </label>
                <label class="block mb-4">
                    <span class="block mb-1">Email</span>
                    <input type="email" name="email" class="w-full px-4 py-2 rounded border border-gray-300 focus:outline-none focus:ring-2 focus:ring-black" required>
                </label>
                <label class="block mb-6">
                    <span class="block mb-1">Password</span>
                    <input type="password" name="password" class="w-full px-4 py-2 rounded border border-gray-300 focus:outline-none focus:ring-2 focus:ring-black" required>
                </label>
                <button id="signupBtn" type="submit" class="w-full bg-black text-white py-2 rounded transition-all duration-300 hover:bg-gray-800 hover:scale-105 flex items-center justify-center gap-2">
                    <span class="signup-text">Sign Up</span>
                    <svg class="hidden spinner w-5 h-5 animate-spin" xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24">
                        <circle class="opacity-25" cx="12" cy="12" r="10" stroke="white" stroke-width="4"></circle>
                        <path class="opacity-75" fill="white" d="M4 12a8 8 0 018-8v4l3-3-3-3v4a8 8 0 100 16v-4l-3 3 3 3v-4a8 8 0 01-8-8z"></path>
                    </svg>
                </button>
            </form>
            <!-- Toggle between Login and Sign Up -->
            <p id="toggleText" class="mt-4 text-sm text-center">Don't have an account? <button type="button" onclick="toggleForm()" class="underline hover:text-gray-500">Sign Up</button></p>
        </div>
    </div>
    <!-- Full-Screen Loading Spinner -->
    <div id="fullLoader" class="fixed inset-0 bg-black bg-opacity-80 flex flex-col items-center justify-center text-white text-2xl hidden z-50 space-y-4">
        <svg class="animate-spin h-12 w-12 text-white" xmlns="http://www.w3.org/2000/svg" fill="none"
            viewBox="0 0 24 24">
            <circle class="opacity-25" cx="12" cy="12" r="10" stroke="currentColor"
                stroke-width="4"></circle>
            <path class="opacity-75" fill="currentColor"
                d="M4 12a8 8 0 018-8V0C5.373 0 0 5.373 0 12h4z"></path>
        </svg>
        <div class="text-center font-semibold animate-pulse">Processing...</div>
    </div>

    <!-- Back to Top Button -->
    <a id="backToTop" href="#top"
        class="hidden fixed bottom-4 right-4 bg-black text-white p-3 rounded-full shadow-md hover:bg-gray-800 transition z-50">
        <svg xmlns="http://www.w3.org/2000/svg" class="w-6 h-6" fill="none"
            viewBox="0 0 24 24" stroke="currentColor" stroke-width="2">
            <path stroke-linecap="round" stroke-linejoin="round" d="M5 15l7-7 7 7" />
        </svg>
    </a>

    <?php
    include 'chatbot.php'; // Include chatbot functionality
    ?>

    <!-- Animate.css (if needed) -->
    <link rel="stylesheet"
        href="https://cdnjs.cloudflare.com/ajax/libs/animate.css/4.1.1/animate.min.css" />

    <script>
        window.addEventListener('scroll', () => {
            if (window.scrollY > 300) {
                backToTop.classList.remove('hidden');
            } else {
                backToTop.classList.add('hidden');
            }
        });

        // Show Back to Top on scroll
        window.addEventListener('scroll', () => {
            if (window.scrollY > 300) {
                backToTop.classList.remove('hidden');
            } else {
                backToTop.classList.add('hidden');
            }
        });
        searchInput.addEventListener('input', debounce(() => {
            form.submit();
        }, 1500));

        function toggleLoginModal() {
            const modal = document.getElementById('loginModal');
            const modalBox = modal.querySelector('.modal-box');

            if (modal.classList.contains('hidden')) {
                modal.classList.remove('hidden'); // Show modal
                setTimeout(() => {
                    modalBox.classList.remove('scale-95', 'opacity-0');
                    modalBox.classList.add('scale-100', 'opacity-100');
                }, 10); // Wait a bit for CSS transition
            } else {
                modalBox.classList.remove('scale-100', 'opacity-100');
                modalBox.classList.add('scale-95', 'opacity-0');
                setTimeout(() => {
                    modal.classList.add('hidden'); // Hide modal after animation
                }, 300); // Match duration with CSS
            }
        }

        function toggleForm() {
            const loginForm = document.getElementById('loginForm');
            const signUpForm = document.getElementById('signUpForm');
            const modalTitle = document.getElementById('modalTitle');
            const toggleText = document.getElementById('toggleText');

            const isLoginVisible = !loginForm.classList.contains('hidden');

            if (isLoginVisible) {
                loginForm.classList.add('opacity-0');
                setTimeout(() => {
                    loginForm.classList.add('hidden');
                    signUpForm.classList.remove('hidden');
                    signUpForm.classList.add('opacity-0');
                    setTimeout(() => {
                        signUpForm.classList.remove('opacity-0');
                    }, 50);
                    modalTitle.textContent = 'Signup to AppleCare+';
                }, 300);
            } else {
                signUpForm.classList.add('opacity-0');
                setTimeout(() => {
                    signUpForm.classList.add('hidden');
                    loginForm.classList.remove('hidden');
                    loginForm.classList.add('opacity-0');
                    setTimeout(() => {
                        loginForm.classList.remove('opacity-0');
                    }, 50);
                    modalTitle.textContent = 'Login to AppleCare+';
                }, 300);
            }

            toggleText.innerHTML = isLoginVisible ?
                `Already have an account? <button type="button" onclick="toggleForm()" class="underline hover:text-gray-500">Login</button>` :
                `Don't have an account? <button type="button" onclick="toggleForm()" class="underline hover:text-gray-500">Sign Up</button>`;
        }



        // Add this to listen for form submissions
        document.getElementById('loginForm').addEventListener('submit', function(e) {
            const loginBtn = document.getElementById('loginBtn');
            loginBtn.disabled = true;
            loginBtn.querySelector('.login-text').textContent = 'Logging in...';
            loginBtn.querySelector('.spinner').classList.remove('hidden');
        });

        document.getElementById('signUpForm').addEventListener('submit', function(e) {
            const signupBtn = document.getElementById('signupBtn');
            signupBtn.disabled = true;
            signupBtn.querySelector('.signup-text').textContent = 'Signing up...';
            signupBtn.querySelector('.spinner').classList.remove('hidden');
        });
        const fullLoader = document.getElementById('fullLoader');

        document.getElementById('loginForm').addEventListener('submit', function(e) {
            e.preventDefault(); // Stop default form submission
            fullLoader.classList.remove('hidden');

            // Delay actual submission
            setTimeout(() => {
                this.submit();
            }, 1000); // 1000ms = 1 second
        });

        document.getElementById('signUpForm').addEventListener('submit', function(e) {
            e.preventDefault();
            fullLoader.classList.remove('hidden');

            setTimeout(() => {
                this.submit();
            }, 1000);
        });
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