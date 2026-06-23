<?php
session_start();
$lang = $_SESSION['lang'] ?? 'en';
$lang_data = include "lang/{$lang}.php";
if (!isset($_SESSION['id'])) {
    header('Location: HomePage.php');
    exit();
}
?>

<!DOCTYPE html>
<link rel="icon" type="image/x-icon" href="Pic/AppleCarePlusLogo.jpg">
<title>Book a Repair | AppleCare+</title>

<html lang="en" class="scroll-smooth">

<head>
    <meta charset="UTF-8" />
    <meta name="viewport" content="width=device-width, initial-scale=1" />
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.0/css/all.min.css">
    <title>Book a Repair</title>
    <script>
        function toggleOtherInput(select) {
            const otherInput = document.getElementById('other_issue');
            if (select.value === 'Other') {
                otherInput.classList.remove('hidden');
                otherInput.required = true;
            } else {
                otherInput.classList.add('hidden');
                otherInput.required = false;
            }
        }
    </script>
    <link href="https://cdn.jsdelivr.net/npm/tailwindcss@2.2.19/dist/tailwind.min.css" rel="stylesheet" />
    <style>
        /* Apple system font stack */
        body {
            font-family: -apple-system, BlinkMacSystemFont, "Segoe UI", Roboto, Oxygen,
                Ubuntu, Cantarell, "Open Sans", "Helvetica Neue", sans-serif;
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
</head>
<?php include('nav_bar_for_admin_page.php') ?>

<body class="">
    <div class="min-h-screen flex items-center justify-center bg-gray-100 fade-in bg-white text-black font-sans leading-relaxed tracking-wide">
        <div class="bg-white max-w-md w-full p-8 rounded-3xl border border-gray-300 shadow-lg mt-6 mb-6">
            <h1 class="text-3xl font-semibold text-center mb-8 text-gray-900 select-none"><?= $lang_data['book_a_repair']; ?></h1>

            <form action="submit_repair_admin.php" method="POST" class="space-y-6">
                <div>
                    <label for="device_type" class="block text-sm font-medium text-gray-700 mb-1">Device Type</label>
                    <input id="device_type" name="device_type" type="text" required
                        class="w-full px-4 py-3 border border-gray-300 rounded-xl placeholder-gray-400 focus:outline-none focus:ring-2 focus:ring-blue-400 focus:border-blue-400 transition"
                        placeholder="e.g., iPhone 13 Pro" />
                </div>

                <div>
                    <label for="service_center" class="block text-sm font-medium text-gray-700 mb-1">Select Service Center</label>
                    <select id="service_center" name="service_center" required
                        class="w-full px-4 py-3 border border-gray-300 rounded-xl focus:outline-none focus:ring-2 focus:ring-blue-400 focus:border-blue-400 transition">
                        <option value="" disabled selected>Select a service center</option>
                        <option value="Junction City">AppleCare+ Junction City</option>
                        <option value="Junction Square">AppleCare+ Junction Square</option>
                        <option value="Mandalay City Mall">AppleCare+ Mandalay City Mall</option>
                        <option value="Naypyidaw">AppleCare+ Naypyidaw</option>
                    </select>
                </div>

                <div>
                    <label for="issue_description" class="block text-sm font-medium text-gray-700 mb-1">Issue Description</label>
                    <select id="issue_description" name="issue_description" required onchange="toggleOtherInput(this)"
                        class="w-full px-4 py-3 border border-gray-300 rounded-xl focus:outline-none focus:ring-2 focus:ring-blue-400 focus:border-blue-400 transition">
                        <option value="" disabled selected>Select issue</option>
                        <option value="Screen Cracked">Screen Cracked</option>
                        <option value="Battery Issue">Battery Issue</option>
                        <option value="Water Damage">Water Damage</option>
                        <option value="Software Problem">Software Problem</option>
                        <option value="Charging Port Issue">Charging Port Issue</option>
                        <option value="Speaker Not Working">Speaker Not Working</option>
                        <option value="Camera Malfunction">Camera Malfunction</option>
                        <option value="Microphone Issue">Microphone Issue</option>
                        <option value="Button Not Working">Button Not Working</option>
                        <option value="Overheating">Overheating</option>
                        <option value="WiFi/Bluetooth Issue">WiFi/Bluetooth Issue</option>
                        <option value="No Power">No Power</option>
                        <option value="Slow Performance">Slow Performance</option>
                        <option value="Other">Other</option>
                    </select>
                </div>

                <div id="other_issue_container" class="hidden">
                    <label for="other_issue" class="block text-sm font-medium text-gray-700 mb-1">Other Issue</label>
                    <input id="other_issue" name="other_issue" type="text" placeholder="Please describe the issue"
                        class="w-full px-4 py-3 border border-gray-300 rounded-xl placeholder-gray-400 focus:outline-none focus:ring-2 focus:ring-blue-400 focus:border-blue-400 transition" />
                </div>

                <div>
                    <label for="preferred_date" class="block text-sm font-medium text-gray-700 mb-1">Preferred Date</label>
                    <input id="preferred_date" name="preferred_date" type="date" required min="<?= date('Y-m-d'); ?>"
                        class="w-full px-4 py-3 border border-gray-300 rounded-xl focus:outline-none focus:ring-2 focus:ring-blue-400 focus:border-blue-400 transition" />
                </div>

                <div>
                    <label for="preferred_time" class="block text-sm font-medium text-gray-700 mb-1">Preferred Time</label>
                    <input id="preferred_time" name="preferred_time" type="time" required min="09:00" max="18:00"
                        class="w-full px-4 py-3 border border-gray-300 rounded-xl focus:outline-none focus:ring-2 focus:ring-blue-400 focus:border-blue-400 transition" />
                </div>

                <button type="submit"
                    class="w-full bg-black  hover:bg-gray-700 hover:to-blue-600 text-white py-3 rounded-2xl font-semibold shadow-md hover:shadow-lg transition duration-300">
                    Submit
                </button>
                <p class="text-sm text-gray-600 text-center mb-6">
                    <?= $lang_data['booking_desc2']; ?>
                 </p>
            </form>
        </div>
    </div>



    <!-- Confirmation Modal -->
    <?php if (isset($_GET['success'])): ?>
        <div class="fixed inset-0 bg-black bg-opacity-40 flex items-center justify-center z-50 px-4">
            <div class="bg-white rounded-3xl shadow-2xl p-8 max-w-sm w-full text-center">
                <h2 class="text-2xl font-semibold text-green-600 mb-4 select-none">✅ Repair Booked!</h2>
                <p class="text-gray-700 mb-6">Your repair request was submitted successfully.</p>
                <div class="flex justify-center gap-4">
                    <a href="user_repair_admin.php"
                        class="inline-block px-6 py-3 bg-black text-white rounded-2xl font-semibold hover:bg-blue-700 transition">
                        View Repairs
                    </a>
                    <button onclick="window.location.href='book_repair_admin.php'"
                        class="inline-block px-6 py-3 bg-gray-300 text-gray-800 rounded-2xl font-semibold hover:bg-gray-400 transition">
                        Close
                    </button>
                </div>
            </div>
        </div>
    <?php endif; ?>

    <script>
        function toggleOtherInput(select) {
            const otherInputContainer = document.getElementById('other_issue_container');
            const otherInput = document.getElementById('other_issue');
            if (select.value === 'Other') {
                otherInputContainer.classList.remove('hidden');
                otherInput.required = true;
            } else {
                otherInputContainer.classList.add('hidden');
                otherInput.required = false;
                otherInput.value = '';
            }
        }

        // On page load to handle pre-selected option
        document.addEventListener('DOMContentLoaded', () => {
            const select = document.getElementById('issue_description');
            toggleOtherInput(select);
        });
    </script>

    <!-- Footer -->
    <?php include 'footer_admin.php'; ?>
</body>

</html>