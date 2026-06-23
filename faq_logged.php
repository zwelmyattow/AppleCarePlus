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
    <title>Frequently Asked Questions | AppleCare+</title>
    <link rel="icon" type="image/x-icon" href="Pic/AppleCarePlusLogo.jpg">
    <link href="https://cdn.jsdelivr.net/npm/tailwindcss@2.2.19/dist/tailwind.min.css" rel="stylesheet">
    <style>
        /* Smooth fade-in */
        .fade-in {
            animation: fadeIn 0.6s ease-in-out both;
        }

        @keyframes fadeIn {
            from {
                opacity: 0;
                transform: translateY(10px);
            }

            to {
                opacity: 1;
                transform: translateY(0);
            }
        }

        html {
            scroll-behavior: smooth;
        }

        #fullLoader p {
            letter-spacing: 1px;
        }
    </style>
</head>

<body class="bg-white text-gray-800 font-sans leading-relaxed tracking-wide">
    <?php include 'nav_bar_for_loged_page.php'; ?>

    <div class="max-w-2xl mx-auto px-6 py-16 fade-in border border-gray-200 rounded-2xl shadow-lg mt-10 mb-10 bg-white/80 backdrop-blur-lg" id="mainContent" style="box-shadow:0 8px 32px 0 rgba(31,38,135,0.12);">
        <!-- FAQ Section -->
        <section class="max-w-2xl mx-auto px-4 py-10 fade-in">
            <h2 class="text-4xl font-semibold mb-10 text-center text-gray-900 tracking-tight apple-fade-in" style="font-family: -apple-system, BlinkMacSystemFont, 'Segoe UI', Roboto, Helvetica, Arial, sans-serif;">
                <span class="inline-block bg-gradient-to-r from-gray-900 via-gray-700 to-gray-900 bg-clip-text text-transparent animate-gradient"><?php echo $lang_data['faq_title']; ?></span>
            </h2>
                    <p class="inline-block bg-gradient-to-r from-gray-900 via-gray-700 to-gray-900 bg-clip-text text-transparent animate-gradient mb-5"><?php echo $lang_data['faq_description2']; ?></p>
        <hr class="my-8 border-t border-gray-300" />

            <div class="space-y-4">
                <!-- FAQ Item 1 -->
                <details class="faq-item group overflow-hidden rounded-xl border border-gray-200 bg-white/90 shadow transition-all duration-300 hover:shadow-xl apple-fade-in">
                    <summary class="cursor-pointer text-lg font-medium text-gray-900 hover:text-black transition-all flex justify-between items-center px-6 py-4 select-none focus:outline-none focus:ring-2 focus:ring-black">
                        <span><?php echo $lang_data['faq_question1']; ?></span>
                        <svg class="w-5 h-5 ml-2 text-gray-400 group-open:rotate-180 transition-transform duration-300" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" d="M19 9l-7 7-7-7"/>
                        </svg>
                    </summary>
                    <div class="px-6 pb-5 pt-1 text-gray-700 leading-relaxed animate-fadeIn">
                        <?php echo $lang_data['faq_answer1_2']; ?>
                    </div>
                </details>
                <!-- FAQ Item 2 -->
                <details class="faq-item group overflow-hidden rounded-xl border border-gray-200 bg-white/90 shadow transition-all duration-300 hover:shadow-xl apple-fade-in">
                    <summary class="cursor-pointer text-lg font-medium text-gray-900 hover:text-black transition-all flex justify-between items-center px-6 py-4 select-none focus:outline-none focus:ring-2 focus:ring-black">
                        <span><?php echo $lang_data['faq_question2']; ?></span>
                        <svg class="w-5 h-5 ml-2 text-gray-400 group-open:rotate-180 transition-transform duration-300" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" d="M19 9l-7 7-7-7"/>
                        </svg>
                    </summary>
                    <div class="px-6 pb-5 pt-1 text-gray-700 leading-relaxed animate-fadeIn">
                        <?php echo $lang_data['faq_answer2']; ?>
                    </div>
                </details>
                <!-- FAQ Item 3 -->
                <details class="faq-item group overflow-hidden rounded-xl border border-gray-200 bg-white/90 shadow transition-all duration-300 hover:shadow-xl apple-fade-in">
                    <summary class="cursor-pointer text-lg font-medium text-gray-900 hover:text-black transition-all flex justify-between items-center px-6 py-4 select-none focus:outline-none focus:ring-2 focus:ring-black">
                        <span><?php echo $lang_data['faq_question3']; ?></span>
                        <svg class="w-5 h-5 ml-2 text-gray-400 group-open:rotate-180 transition-transform duration-300" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" d="M19 9l-7 7-7-7"/>
                        </svg>
                    </summary>
                    <div class="px-6 pb-5 pt-1 text-gray-700 leading-relaxed animate-fadeIn">
                        <?php echo $lang_data['faq_answer3']; ?>
                    </div>
                </details>
                <!-- FAQ Item 4 -->
                <details class="faq-item group overflow-hidden rounded-xl border border-gray-200 bg-white/90 shadow transition-all duration-300 hover:shadow-xl apple-fade-in">
                    <summary class="cursor-pointer text-lg font-medium text-gray-900 hover:text-black transition-all flex justify-between items-center px-6 py-4 select-none focus:outline-none focus:ring-2 focus:ring-black">
                        <span><?php echo $lang_data['faq_question4']; ?></span>
                        <svg class="w-5 h-5 ml-2 text-gray-400 group-open:rotate-180 transition-transform duration-300" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" d="M19 9l-7 7-7-7"/>
                        </svg>
                    </summary>
                    <div class="px-6 pb-5 pt-1 text-gray-700 leading-relaxed animate-fadeIn">
                        <?php echo $lang_data['faq_answer4_2']; ?>
                    </div>
                </details>
                <!-- FAQ Item 5 -->
                <details class="faq-item group overflow-hidden rounded-xl border border-gray-200 bg-white/90 shadow transition-all duration-300 hover:shadow-xl apple-fade-in">
                    <summary class="cursor-pointer text-lg font-medium text-gray-900 hover:text-black transition-all flex justify-between items-center px-6 py-4 select-none focus:outline-none focus:ring-2 focus:ring-black">
                        <span><?php echo $lang_data['faq_question5']; ?></span>
                        <svg class="w-5 h-5 ml-2 text-gray-400 group-open:rotate-180 transition-transform duration-300" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" d="M19 9l-7 7-7-7"/>
                        </svg>
                    </summary>
                    <div class="px-6 pb-5 pt-1 text-gray-700 leading-relaxed animate-fadeIn">
                        <?php echo $lang_data['faq_answer5_2']; ?>
                    </div>
                </details>
                <!-- FAQ Item 6 -->
                <details class="faq-item group overflow-hidden rounded-xl border border-gray-200 bg-white/90 shadow transition-all duration-300 hover:shadow-xl apple-fade-in">
                    <summary class="cursor-pointer text-lg font-medium text-gray-900 hover:text-black transition-all flex justify-between items-center px-6 py-4 select-none focus:outline-none focus:ring-2 focus:ring-black">
                        <span><?php echo $lang_data['faq_question6']; ?></span>
                        <svg class="w-5 h-5 ml-2 text-gray-400 group-open:rotate-180 transition-transform duration-300" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" d="M19 9l-7 7-7-7"/>
                        </svg>
                    </summary>
                    <div class="px-6 pb-5 pt-1 text-gray-700 leading-relaxed animate-fadeIn">
                        <?php echo $lang_data['faq_answer6']; ?>
                    </div>
                </details>
                <!-- FAQ Item 7 -->
                <details class="faq-item group overflow-hidden rounded-xl border border-gray-200 bg-white/90 shadow transition-all duration-300 hover:shadow-xl apple-fade-in">
                    <summary class="cursor-pointer text-lg font-medium text-gray-900 hover:text-black transition-all flex justify-between items-center px-6 py-4 select-none focus:outline-none focus:ring-2 focus:ring-black">
                        <span><?php echo $lang_data['faq_question7']; ?></span>
                        <svg class="w-5 h-5 ml-2 text-gray-400 group-open:rotate-180 transition-transform duration-300" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" d="M19 9l-7 7-7-7"/>
                        </svg>
                    </summary>
                    <div class="px-6 pb-5 pt-1 text-gray-700 leading-relaxed animate-fadeIn">
                        <?php echo $lang_data['faq_answer7']; ?>
                    </div>
                </details>
                <!-- FAQ Item 8 -->
                <details class="faq-item group overflow-hidden rounded-xl border border-gray-200 bg-white/90 shadow transition-all duration-300 hover:shadow-xl apple-fade-in">
                    <summary class="cursor-pointer text-lg font-medium text-gray-900 hover:text-black transition-all flex justify-between items-center px-6 py-4 select-none focus:outline-none focus:ring-2 focus:ring-black">
                        <span><?php echo $lang_data['faq_question8']; ?></span>
                        <svg class="w-5 h-5 ml-2 text-gray-400 group-open:rotate-180 transition-transform duration-300" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" d="M19 9l-7 7-7-7"/>
                        </svg>
                    </summary>
                    <div class="px-6 pb-5 pt-1 text-gray-700 leading-relaxed animate-fadeIn">
                        <?php echo $lang_data['faq_answer8']; ?>
                    </div>
                </details>
                <!-- FAQ Item 9 -->
                <details class="faq-item group overflow-hidden rounded-xl border border-gray-200 bg-white/90 shadow transition-all duration-300 hover:shadow-xl apple-fade-in">
                    <summary class="cursor-pointer text-lg font-medium text-gray-900 hover:text-black transition-all flex justify-between items-center px-6 py-4 select-none focus:outline-none focus:ring-2 focus:ring-black">
                        <span><?php echo $lang_data['faq_question9']; ?></span>
                        <svg class="w-5 h-5 ml-2 text-gray-400 group-open:rotate-180 transition-transform duration-300" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" d="M19 9l-7 7-7-7"/>
                        </svg>
                    </summary>
                    <div class="px-6 pb-5 pt-1 text-gray-700 leading-relaxed animate-fadeIn">
                        <?php echo $lang_data['faq_answer9_2']; ?>
                    </div>
                </details>
                <!-- FAQ Item 10 -->
                <details class="faq-item group overflow-hidden rounded-xl border border-gray-200 bg-white/90 shadow transition-all duration-300 hover:shadow-xl apple-fade-in">
                    <summary class="cursor-pointer text-lg font-medium text-gray-900 hover:text-black transition-all flex justify-between items-center px-6 py-4 select-none focus:outline-none focus:ring-2 focus:ring-black">
                        <span><?php echo $lang_data['faq_question10']; ?></span>
                        <svg class="w-5 h-5 ml-2 text-gray-400 group-open:rotate-180 transition-transform duration-300" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" d="M19 9l-7 7-7-7"/>
                        </svg>
                    </summary>
                    <div class="px-6 pb-5 pt-1 text-gray-700 leading-relaxed animate-fadeIn">
                        <?php echo $lang_data['faq_answer10_2']; ?>
                    </div>
                </details>
            </div>
        </section>
        <div class="mt-12 text-xs text-gray-400 text-center italic tracking-wide apple-fade-in">
            Last updated: June 2025
        </div>
        <style>
            /* Apple-like fade-in animation */
            .apple-fade-in {
                opacity: 0;
                transform: translateY(20px);
                animation: appleFadeIn 0.8s cubic-bezier(.4,0,.2,1) forwards;
            }
            .apple-fade-in:nth-child(1) { animation-delay: 0.1s; }
            .apple-fade-in:nth-child(2) { animation-delay: 0.2s; }
            .apple-fade-in:nth-child(3) { animation-delay: 0.3s; }
            .apple-fade-in:nth-child(4) { animation-delay: 0.4s; }
            .apple-fade-in:nth-child(5) { animation-delay: 0.5s; }
            .apple-fade-in:nth-child(6) { animation-delay: 0.6s; }
            .apple-fade-in:nth-child(7) { animation-delay: 0.7s; }
            .apple-fade-in:nth-child(8) { animation-delay: 0.8s; }
            .apple-fade-in:nth-child(9) { animation-delay: 0.9s; }
            .apple-fade-in:nth-child(10) { animation-delay: 1s; }
            .apple-fade-in:nth-child(11) { animation-delay: 1.1s; }
            @keyframes appleFadeIn {
                to {
                    opacity: 1;
                    transform: none;
                }
            }
            /* Gradient text animation for Apple style */
            .animate-gradient {
                background-size: 200% 200%;
                animation: gradientMove 2.5s ease-in-out infinite alternate;
            }
            @keyframes gradientMove {
                0% { background-position: 0% 50%; }
                100% { background-position: 100% 50%; }
            }
            /* FAQ expand animation */
            .faq-item[open] > div {
                animation: fadeInFAQ 0.5s cubic-bezier(.4,0,.2,1);
            }
            @keyframes fadeInFAQ {
                from { opacity: 0; transform: translateY(10px);}
                to { opacity: 1; transform: none;}
            }
            /* Remove default marker for summary */
            details > summary::-webkit-details-marker,
            details > summary::marker {
                display: none;
            }
        </style>
    </div>
    <a id="backToTop" href="#top"
        class="hidden fixed bottom-4 right-4 bg-black text-white p-3 rounded-full shadow-md hover:bg-gray-800 transition">
        <svg xmlns="http://www.w3.org/2000/svg" class="w-6 h-6" fill="none"
            viewBox="0 0 24 24" stroke="currentColor" stroke-width="2">
            <path stroke-linecap="round" stroke-linejoin="round" d="M5 15l7-7 7 7" />
        </svg>
    </a>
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
            <form id="signUpForm" class="hidden opacity-0 scale-95 transition-all duration-300" action="signup_process_accessories.php" method="POST">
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

    <!-- Footer (Apple-style) -->
    <?php include 'footer_logged_homepage.php'; ?>

    <?php include 'chatbot.php'; ?>
</body>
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

</html>