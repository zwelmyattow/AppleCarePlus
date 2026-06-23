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
    <title>AppleCare+ Myanmar – Official Apple Accessories & Repair Booking</title>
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

        #fullLoader p {
            letter-spacing: 1px;
        }

        /* Protection Plans Section Hover Effect */
        #plans {
            background-color: rgb(234, 236, 238)
        }

        /* Find Our Service Centers Section Hover Effect */
        #stores {
            background-color: #f3f4f6;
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

    <?php include('nav_bar_for_loged_page.php') ?>
    <div class="fade-in bg-white text-black font-sans leading-relaxed tracking-wide">
        <!-- Hero Section -->
        <section class="text-center bg-white parallax-section fade-in bg-white text-black font-sans leading-relaxed tracking-wide mb-6">
            <div class="bg-white bg-opacity-80 mt-20 rounded-lg fade-in-up">
                <h2 class="text-4xl font-bold mb-4"><?= $lang_data['headline_title']; ?></h2>
                <p class="text-lg mb-8 font-light"><?= $lang_data['headline_subtitle']; ?></p>
                <a href="book_repair_logged.php" class="bg-black text-white px-6 py-3 rounded hover:opacity-80"><?= $lang_data['book_now'] ?? 'Book a Repair'; ?></a>
            </div>
        </section>


        <!-- Services Section -->
        <div class="fade-in-up">
            <?php include('services_section_logged.php'); ?>
        </div>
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
                    <a href="accessories_logged.php?category=MagSafe" class="group flex flex-col items-center w-44 p-6 bg-white rounded-2xl shadow hover:shadow-lg transition-all border border-gray-200 hover:border-gray-400 hover:-translate-y-1">
                        <img src="Pic/MT0H3_AV1.jpg" alt="MagSafe Charger" class="w-24 h-24 object-contain mb-3 transition-transform group-hover:scale-105" />
                        <span class="text-gray-900 font-medium text-base mt-2 font-apple"><?= $lang_data['cat_magsafe']; ?></span>
                    </a>
                    <a href="accessories_logged.php?category=Case" class="group flex flex-col items-center w-44 p-6 bg-white rounded-2xl shadow hover:shadow-lg transition-all border border-gray-200 hover:border-gray-400 hover:-translate-y-1">
                        <img src="Pic/case.jpg" alt="Apple Case" class="w-24 h-24 object-contain mb-3 transition-transform group-hover:scale-105" />
                        <span class="text-gray-900 font-medium text-base mt-2 font-apple"><?= $lang_data['cat_case']; ?></span>
                    </a>
                    <a href="accessories_logged.php?category=Cable" class="group flex flex-col items-center w-44 p-6 bg-white rounded-2xl shadow hover:shadow-lg transition-all border border-gray-200 hover:border-gray-400 hover:-translate-y-1">
                        <img src="Pic/MW5J3.jpg" alt="Apple Cable" class="w-24 h-24 object-contain mb-3 transition-transform group-hover:scale-105" />
                        <span class="text-gray-900 font-medium text-base mt-2 font-apple"><?= $lang_data['cat_cable']; ?></span>
                    </a>
                    <a href="accessories_logged.php?category=Charger" class="group flex flex-col items-center w-44 p-6 bg-white rounded-2xl shadow hover:shadow-lg transition-all border border-gray-200 hover:border-gray-400 hover:-translate-y-1">
                        <img src="Pic/MU7W2_GEO_GB.jpg" alt="Apple Charger" class="w-24 h-24 object-contain mb-3 transition-transform group-hover:scale-105" />
                        <span class="text-gray-900 font-medium text-base mt-2 font-apple"><?= $lang_data['cat_charger']; ?></span>
                    </a>
                </div>

                <div class="flex justify-center mt-14">
                    <a href="accessories_logged.php" class="inline-flex items-center gap-2 px-10 py-3 rounded-full border border-gray-900 text-gray-900 font-semibold bg-white hover:bg-gray-900 hover:text-white transition-all shadow hover:shadow-lg font-apple text-lg">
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
        <section id="stores" class="py-16 bg-white fade-in-up">
            <div class="max-w-6xl mx-auto px-4 text-center">
                <h3 class="text-3xl font-semibold mb-4"><?= $lang_data['store_heading'] ?></h3>
                <p class="text-gray-600 mb-8 font-light"><?= $lang_data['store_description'] ?></p>

                <!-- Locations Grid -->
                <div class="grid grid-cols-1 md:grid-cols-2 gap-8">
                    <!-- Location 1 -->
                    <div class="bg-gray-50 border border-gray-200 rounded-xl shadow-sm p-4 flex flex-col justify-between fade-in-up font-light">
                        <div class="text-center md:text-left">
                            <h4 class="text-xl font-semibold mb-1 text-gray-800"><?= $lang_data['location1_title'] ?></h4>
                            <p class="text-gray-600"><?= $lang_data['location1_address'] ?></p>
                            <p class="text-gray-600"><?= $lang_data['location1_phone'] ?></p>
                            <p class="text-gray-600 mb-4"><?= $lang_data['location1_hours'] ?></p>
                        </div>
                        <div class="w-full h-40 rounded overflow-hidden shadow-md">
                            <iframe class="w-full h-full" src="https://www.google.com/maps/embed?pb=!1m18!1m12!1m3!1d387.2713835563983!2d96.15112931523418!3d16.779007402546997!2m3!1f0!2f0!3f0!3m2!1i1024!2i768!4f13.1!3m3!1m2!1s0x30c1ec821e07a833%3A0xdde741e3cd511209!2sJunction%20City!5e0!3m2!1sen!2smm!4v1716904400000!5m2!1sen!2smm" allowfullscreen="" loading="lazy" referrerpolicy="no-referrer-when-downgrade"></iframe>
                        </div>
                    </div>

                    <!-- Location 2 -->
                    <div class="bg-gray-50 border border-gray-200 rounded-xl shadow-sm p-4 flex flex-col justify-between fade-in-up font-light">
                        <div class="text-center md:text-left">
                            <h4 class="text-xl font-semibold mb-1 text-gray-800"><?= $lang_data['location2_title'] ?></h4>
                            <p class="text-gray-600"><?= $lang_data['location2_address'] ?></p>
                            <p class="text-gray-600"><?= $lang_data['location2_phone'] ?></p>
                            <p class="text-gray-600 mb-4"><?= $lang_data['location2_hours'] ?></p>
                        </div>
                        <div class="w-full h-40 rounded overflow-hidden shadow-md">
                            <iframe class="w-full h-full" src="https://www.google.com/maps/embed?pb=!1m18!1m12!1m3!1d3819.241680359569!2d96.12993177501509!3d16.81571398396812!2m3!1f0!2f0!3f0!3m2!1i1024!2i768!4f13.1!3m3!1m2!1s0x30c194f75b85a325%3A0x1f0a401ab4dc8411!2sJunction%20Square!5e0!3m2!1sen!2smm!4v1716904500000!5m2!1sen!2smm" allowfullscreen="" loading="lazy" referrerpolicy="no-referrer-when-downgrade"></iframe>
                        </div>
                    </div>

                    <!-- Location 3 -->
                    <div class="bg-gray-50 border border-gray-200 rounded-xl shadow-sm p-4 flex flex-col justify-between fade-in-up font-light">
                        <div class="text-center md:text-left">
                            <h4 class="text-xl font-semibold mb-1 text-gray-800"><?= $lang_data['location3_title'] ?></h4>
                            <p class="text-gray-600"><?= $lang_data['location3_address'] ?></p>
                            <p class="text-gray-600"><?= $lang_data['location3_phone'] ?></p>
                            <p class="text-gray-600 mb-4"><?= $lang_data['location3_hours'] ?></p>
                        </div>
                        <div class="w-full h-40 rounded overflow-hidden shadow-md">
                            <iframe class="w-full h-full" src="https://www.google.com/maps/embed?pb=!1m18!1m12!1m3!1d3820.215512889716!2d96.10352527501393!3d21.975390985860474!2m3!1f0!2f0!3f0!3m2!1i1024!2i768!4f13.1!3m3!1m2!1s0x30cb6ee35bbaf0e9%3A0x7394e8b87e79a41a!2sMandalay%20City%20Mall!5e0!3m2!1sen!2smm!4v1716904600000!5m2!1sen!2smm" allowfullscreen="" loading="lazy" referrerpolicy="no-referrer-when-downgrade"></iframe>
                        </div>
                    </div>

                    <!-- Location 4 -->
                    <div class="bg-gray-50 border border-gray-200 rounded-xl shadow-sm p-4 flex flex-col justify-between fade-in-up font-light">
                        <div class="text-center md:text-left">
                            <h4 class="text-xl font-semibold mb-1 text-gray-800"><?= $lang_data['location4_title'] ?></h4>
                            <p class="text-gray-600"><?= $lang_data['location4_address'] ?></p>
                            <p class="text-gray-600"><?= $lang_data['location4_phone'] ?></p>
                            <p class="text-gray-600 mb-4"><?= $lang_data['location4_hours'] ?></p>
                        </div>
                        <div class="w-full h-40 rounded overflow-hidden shadow-md">
                            <iframe class="w-full h-full" src="https://www.google.com/maps/embed?pb=!1m18!1m12!1m3!1d3785.0239943862954!2d96.11820377504206!3d19.747142336072695!2m3!1f0!2f0!3f0!3m2!1i1024!2i768!4f13.1!3m3!1m2!1s0x30ca5b15f719eaef%3A0x21e81f225255df9f!2sJunction%20Center%20Naypyitaw!5e0!3m2!1sen!2smm!4v1716904700000!5m2!1sen!2smm" allowfullscreen="" loading="lazy" referrerpolicy="no-referrer-when-downgrade"></iframe>
                        </div>
                    </div>
                </div>
            </div>
        </section>


        <!-- Plans & Contact Section Side by Side -->
        <div class="max-w-6xl mx-auto grid grid-cols-1 md:grid-cols-2 gap-8 py-16 fade-in-up">
            <!-- Plans Section -->
            <section id="plans" class="bg-white rounded-lg shadow p-8 flex flex-col justify-center items-center">
                <h3 class="text-3xl font-semibold mb-6"><?php echo htmlspecialchars($lang_data['plans_title']); ?></h3>
                <p class="max-w-md mb-8 text-center font-light"><?php echo htmlspecialchars($lang_data['plans_description']); ?></p>
                <a href="protection_plan_logged.php" class="text-black border border-black px-6 py-2 rounded hover:bg-black hover:text-white">
                    <?php echo htmlspecialchars($lang_data['explore_plans']); ?>
                </a>
            </section>


            <!-- Contact Section -->
            <section id="contact" class="bg-gray-100 rounded-lg shadow p-8 flex flex-col justify-center items-center">
                <h3 class="text-3xl font-semibold mb-4"><?php echo htmlspecialchars($lang_data['contact_title']); ?></h3>
                <p class="mb-6 text-center font-light"><?php echo htmlspecialchars($lang_data['contact_description']); ?></p>
                <a href="ContactUs.php" class="bg-black text-white px-6 py-2 rounded hover:opacity-80">
                    <?php echo htmlspecialchars($lang_data['contact_button']); ?>
                </a>
            </section>

        </div>
    </div>

    <!-- Footer -->
    <?php include 'footer_logged_homepage.php'; ?>
    <?php
    include 'chatbot.php'; // Include chatbot functionality
    ?>
    <div id="loadingOverlay"
        class="fixed inset-0 bg-black bg-opacity-80 flex flex-col items-center justify-center text-white text-2xl hidden z-50 space-y-4">
        <div class="animate-spin rounded-full h-12 w-12 border-t-4 border-white"></div>
        <div><?= $lang_data['logging_out'] ?? 'Logging out...'; ?></div>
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
            <p class="text-white text-lg animate-pulse font-semibold"><?= $lang_data['processing'] ?? 'Processing...'; ?></p>
        </div>
    </div>
    <a id="backToTop" href="#top"
        class="hidden fixed bottom-4 right-4 bg-black text-white p-3 rounded-full shadow-md hover:bg-gray-800 transition">
        <svg xmlns="http://www.w3.org/2000/svg" class="w-6 h-6" fill="none"
            viewBox="0 0 24 24" stroke="currentColor" stroke-width="2">
            <path stroke-linecap="round" stroke-linejoin="round" d="M5 15l7-7 7 7" />
        </svg>
    </a>
    <script>
        // Fade-in on scroll effect
        function fadeInOnScroll() {
            const fadeEls = document.querySelectorAll('.fade-in-up');
            fadeEls.forEach(el => {
                const rect = el.getBoundingClientRect();
                if (rect.top < window.innerHeight - 50) {
                    el.classList.add('show');
                }
            });
        }
        window.addEventListener('scroll', fadeInOnScroll);
        window.addEventListener('DOMContentLoaded', fadeInOnScroll);

        // Parallax effect for hero section
        window.addEventListener('scroll', function() {
            const parallax = document.querySelector('.parallax-section');
            if (parallax) {
                let offset = window.scrollY * 0.5;
                parallax.style.backgroundPositionY = `${offset}px`;
            }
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
    <style>
        .fade-in-up {
            opacity: 0;
            transform: translateY(40px);
            transition: opacity 0.8s cubic-bezier(0.4, 0, 0.2, 1), transform 0.8s cubic-bezier(0.4, 0, 0.2, 1);
        }

        .fade-in-up.show {
            opacity: 1;
            transform: translateY(0);
        }

        .parallax-section {
            min-height: 250px;
            position: relative;
            background-repeat: no-repeat;
        }
    </style>
</body>

</html>