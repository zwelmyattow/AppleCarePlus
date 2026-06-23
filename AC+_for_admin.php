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
    <title>AppleCare+</title>
    <link rel="icon" type="image/x-icon" href="Pic/AppleCarePlusLogo.jpg">
    <link href="https://cdn.jsdelivr.net/npm/tailwindcss@2.2.19/dist/tailwind.min.css" rel="stylesheet">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.0/css/all.min.css">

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

        /* Hide the menu on smaller screens by default */
        @media (max-width: 768px) {
            .nav-menu {
                display: none;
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
        #services a:hover,
        .px-3:hover,
        .hover\:opacity-80:hover {
            transition: all 0.3s ease-in-out;
            transform: scale(1.05);
            /* Slightly increase scale */
        }

        #services a {
            transition: all 0.3s ease-in-out;
        }

        /* Smooth Button Hover Effect */
        #services a:hover {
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
    <?php include('nav_bar_for_admin_page.php') ?>
    <div class="fade-in bg-white text-black font-sans leading-relaxed tracking-wide">

        <!-- Hero Section -->
        <section class="text-center bg-white parallax-section fade-in bg-white text-black font-sans leading-relaxed tracking-wide mb-6">
            <div class="bg-white bg-opacity-80 mt-20 rounded-lg fade-in-up pb-6">
                <h2 class="text-4xl font-bold mb-4"><?= $lang_data['headline_title']; ?></h2>
                <p class="text-lg mb-8 font-light"><?= $lang_data['headline_subtitle']; ?></p>
                <a href="book_repair_admin.php" class="bg-black text-white px-6 py-3 rounded hover:opacity-80"><?= $lang_data['book_now'] ?? 'Book a Repair'; ?></a>
            </div>
        </section>

        <!-- Services Section -->
        <?php include('services_section_admin.php'); ?>
        <!-- Accessories Section -->
        <section id="accessories" class="py-20 bg-gradient-to-b from-gray-50 to-white fade-in-up">
            <div class="max-w-6xl mx-auto text-center">
                <h3 class="text-4xl font-semibold mb-6 flex items-center justify-center gap-3 text-gray-900 tracking-tight font-apple">
                    <!-- Apple Icon -->
                    <svg class="w-7 h-7 fill-current text-black" viewBox="0 0 24 24" xmlns="http://www.w3.org/2000/svg">
                        <path d="M16.365 1.43c0 1.14-.93 2.62-2.08 2.62..."></path>
                        <path d="M20.13 15.25c-.04-3.22 2.63-4.76 2.75..."></path>
                        <path d="M15.29 4.13c.55-.67.92-1.6.82-2.53..."></path>
                    </svg>
                    <?= $lang_data['accessories_title']; ?>
                </h3>

                <p class="max-w-2xl mx-auto mb-10 text-lg text-gray-600 font-light font-apple">
                    <?= $lang_data['accessories_subtitle']; ?>
                </p>

                <div class="flex flex-wrap justify-center gap-10 mt-8">
                    <a href="accessories_admin.php?category=MagSafe" class="group flex flex-col items-center w-44 p-6 bg-white rounded-2xl shadow hover:shadow-lg transition-all border border-gray-200 hover:border-gray-400 hover:-translate-y-1">
                        <img src="Pic/MT0H3_AV1.jpg" alt="MagSafe Charger" class="w-24 h-24 object-contain mb-3 transition-transform group-hover:scale-105" />
                        <span class="text-gray-900 font-medium text-base mt-2 font-apple"><?= $lang_data['cat_magsafe']; ?></span>
                    </a>
                    <a href="accessories_admin.php?category=Case" class="group flex flex-col items-center w-44 p-6 bg-white rounded-2xl shadow hover:shadow-lg transition-all border border-gray-200 hover:border-gray-400 hover:-translate-y-1">
                        <img src="Pic/case.jpg" alt="Apple Case" class="w-24 h-24 object-contain mb-3 transition-transform group-hover:scale-105" />
                        <span class="text-gray-900 font-medium text-base mt-2 font-apple"><?= $lang_data['cat_case']; ?></span>
                    </a>
                    <a href="accessories_admin.php?category=Cable" class="group flex flex-col items-center w-44 p-6 bg-white rounded-2xl shadow hover:shadow-lg transition-all border border-gray-200 hover:border-gray-400 hover:-translate-y-1">
                        <img src="Pic/MW5J3.jpg" alt="Apple Cable" class="w-24 h-24 object-contain mb-3 transition-transform group-hover:scale-105" />
                        <span class="text-gray-900 font-medium text-base mt-2 font-apple"><?= $lang_data['cat_cable']; ?></span>
                    </a>
                    <a href="accessories_admin.php?category=Charger" class="group flex flex-col items-center w-44 p-6 bg-white rounded-2xl shadow hover:shadow-lg transition-all border border-gray-200 hover:border-gray-400 hover:-translate-y-1">
                        <img src="Pic/MU7W2_GEO_GB.jpg" alt="Apple Charger" class="w-24 h-24 object-contain mb-3 transition-transform group-hover:scale-105" />
                        <span class="text-gray-900 font-medium text-base mt-2 font-apple"><?= $lang_data['cat_charger']; ?></span>
                    </a>
                </div>

                <div class="flex justify-center mt-14">
                    <a href="accessories_admin.php" class="inline-flex items-center gap-2 px-10 py-3 rounded-full border border-gray-900 text-gray-900 font-semibold bg-white hover:bg-gray-900 hover:text-white transition-all shadow hover:shadow-lg font-apple text-lg">
                        <!-- Shopping Bag Icon -->
                        <i class="fa-solid fa-bag-shopping"></i>
                        <?= $lang_data['shop_accessories_btn']; ?>
                    </a>
                </div>
            </div>
            <style>
                .font-apple {
                    font-family: -apple-system, BlinkMacSystemFont, "Segoe UI", Roboto, Helvetica, Arial, sans-serif;
                    letter-spacing: -.01em;
                }
            </style>
        </section>


        <!-- Store Locations Section -->
        <?php include('stores.php'); ?>

        <a id="backToTop" href="#top"
            class="hidden fixed bottom-4 right-4 bg-black text-white p-3 rounded-full shadow-md hover:bg-gray-800 transition">
            <svg xmlns="http://www.w3.org/2000/svg" class="w-6 h-6" fill="none"
                viewBox="0 0 24 24" stroke="currentColor" stroke-width="2">
                <path stroke-linecap="round" stroke-linejoin="round" d="M5 15l7-7 7 7" />
            </svg>
        </a>

        <!-- Plans & Contact Section Side by Side -->
        <div class="max-w-6xl mx-auto grid grid-cols-1 md:grid-cols-2 gap-8 py-16 fade-in-up">
            <!-- Plans Section -->
            <section id="plans" class="bg-white rounded-lg shadow p-8 flex flex-col justify-center items-center">
                <h3 class="text-3xl font-semibold mb-6"><?php echo htmlspecialchars($lang_data['plans_title']); ?></h3>
                <p class="max-w-md mb-8 text-center font-light"><?php echo htmlspecialchars($lang_data['plans_description']); ?></p>
                <a href="protection_plan_admin.php" class="text-black border border-black px-6 py-2 rounded hover:bg-black hover:text-white">
                    <?php echo htmlspecialchars($lang_data['explore_plans']); ?>
                </a>
            </section>


            <!-- Contact Section -->
            <section id="contact" class="bg-gray-100 rounded-lg shadow p-8 flex flex-col justify-center items-center">
                <h3 class="text-3xl font-semibold mb-4"><?php echo htmlspecialchars($lang_data['contact_title']); ?></h3>
                <p class="mb-6 text-center font-light"><?php echo htmlspecialchars($lang_data['contact_description']); ?></p>
                <a href="admin_contact_us.php" class="bg-black text-white px-6 py-2 rounded hover:opacity-80">
                    <?php echo htmlspecialchars($lang_data['contact_button']); ?>
                </a>
            </section>

        </div>

        <!-- Footer -->
        <?php include 'footer_admin.php'; ?>

    </div>
    <?php
    include 'chatbot.php'; // Include chatbot functionality
    ?>

    <div id="loadingOverlay"
        class="fixed inset-0 bg-black bg-opacity-80 flex flex-col items-center justify-center text-white text-2xl hidden z-50 space-y-4">
        <div class="animate-spin rounded-full h-12 w-12 border-t-4 border-white"></div>
        <div>Switching to Admin Page ...</div>
    </div>
    <div id="loadingOverlay2"
        class="fixed inset-0 bg-black bg-opacity-80 flex flex-col items-center justify-center text-white text-2xl hidden z-50 space-y-4">
        <div class="animate-spin rounded-full h-12 w-12 border-t-4 border-white"></div>
        <div>Logging Out ...</div>
    </div>
    <div id="loadingOverlay3"
        class="fixed inset-0 bg-black bg-opacity-80 flex flex-col items-center justify-center text-white text-2xl hidden z-50 space-y-4">
        <div class="animate-spin rounded-full h-12 w-12 border-t-4 border-white"></div>
        <div>Switching to Profile Page ...</div>
    </div>

    <script>
        function animateAndRedirect(button, targetUrl) {
            button.classList.add('scale-90');
            setTimeout(() => {
                window.location.href = targetUrl;
            }, 150);
        }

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