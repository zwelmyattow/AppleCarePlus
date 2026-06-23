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
    <title>Privacy Policy - AppleCare+</title>
    <link rel="icon" type="image/x-icon" href="Pic/AppleCarePlusLogo.jpg">
    <link href="https://cdn.jsdelivr.net/npm/tailwindcss@2.2.19/dist/tailwind.min.css" rel="stylesheet">
</head>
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

    html {
        scroll-behavior: smooth;
    }
</style>

<body class="bg-white text-black font-sans">
    <?php include 'nav_bar_for_loged_page.php'; ?>

    <div class="max-w-3xl mx-auto px-6 py-14 bg-white rounded-xl shadow-lg border border-gray-200 mb-6 mt-6  fade-in bg-white text-black font-sans leading-relaxed tracking-wide">
        <h1 class="text-4xl font-semibold mb-8 text-gray-900 text-center tracking-tight font-sfprodisplay"><?php echo $lang_data['privacy_policy_title']; ?></h1>

        <p class="mb-6 text-lg text-gray-700 font-sfprotext"><?php echo $lang_data['privacy_policy_content']; ?></p>
        <hr class="my-8 border-t border-gray-300" />

        <h2 class="text-2xl font-semibold mt-10 mb-3 text-gray-900 font-sfprodisplay"><?php echo $lang_data['privacy_policy_1_title']; ?></h2>
        <p class="mb-5 text-gray-700 font-sfprotext"><?php echo $lang_data['privacy_policy_1_content']; ?></p>

        <h2 class="text-2xl font-semibold mt-10 mb-3 text-gray-900 font-sfprodisplay"><?php echo $lang_data['privacy_policy_2_title']; ?></h2>
        <p class="mb-5 text-gray-700 font-sfprotext"><?php echo $lang_data['privacy_policy_2_content']; ?></p>

        <h2 class="text-2xl font-semibold mt-10 mb-3 text-gray-900 font-sfprodisplay"><?php echo $lang_data['privacy_policy_3_title']; ?></h2>
        <p class="mb-5 text-gray-700 font-sfprotext"><?php echo $lang_data['privacy_policy_3_content']; ?></p>

        <h2 class="text-2xl font-semibold mt-10 mb-3 text-gray-900 font-sfprodisplay"><?php echo $lang_data['privacy_policy_4_title']; ?></h2>
        <p class="mb-5 text-gray-700 font-sfprotext"><?php echo $lang_data['privacy_policy_4_content']; ?></p>

        <h2 class="text-2xl font-semibold mt-10 mb-3 text-gray-900 font-sfprodisplay"><?php echo $lang_data['privacy_policy_5_title']; ?></h2>
        <p class="mb-5 text-gray-700 font-sfprotext"><?php echo $lang_data['privacy_policy_5_content']; ?></p>

        <h2 class="text-2xl font-semibold mt-10 mb-3 text-gray-900 font-sfprodisplay"><?php echo $lang_data['privacy_policy_6_title']; ?></h2>
        <p class="mb-5 text-gray-700 font-sfprotext"><?php echo $lang_data['privacy_policy_6_content']; ?></p>

        <h2 class="text-2xl font-semibold mt-10 mb-3 text-gray-900 font-sfprodisplay"><?php echo $lang_data['privacy_policy_7_title']; ?></h2>
        <p class="mb-5 text-gray-700 font-sfprotext"><?php echo $lang_data['privacy_policy_7_content']; ?></p>

        <h2 class="text-2xl font-semibold mt-10 mb-3 text-gray-900 font-sfprodisplay"><?php echo $lang_data['privacy_policy_8_title']; ?></h2>
        <p class="mb-2 text-gray-700 font-sfprotext"><?php echo $lang_data['privacy_policy_8_content']; ?></p>
    </div>
    <style>
        @font-face {
            font-family: 'SF Pro Display';
            src: local('SF Pro Display'), url('https://fonts.cdnfonts.com/s/16250/SFProDisplay-Regular.woff') format('woff');
        }

        @font-face {
            font-family: 'SF Pro Text';
            src: local('SF Pro Text'), url('https://fonts.cdnfonts.com/s/16250/SFProText-Regular.woff') format('woff');
        }

        .font-sfprodisplay {
            font-family: 'SF Pro Display', -apple-system, BlinkMacSystemFont, 'Segoe UI', Roboto, Arial, sans-serif;
        }

        .font-sfprotext {
            font-family: 'SF Pro Text', -apple-system, BlinkMacSystemFont, 'Segoe UI', Roboto, Arial, sans-serif;
        }
    </style>
    <a id="backToTop" href="#top"
        class="hidden fixed bottom-4 right-4 bg-black text-white p-3 rounded-full shadow-md hover:bg-gray-800 transition">
        <svg xmlns="http://www.w3.org/2000/svg" class="w-6 h-6" fill="none"
            viewBox="0 0 24 24" stroke="currentColor" stroke-width="2">
            <path stroke-linecap="round" stroke-linejoin="round" d="M5 15l7-7 7 7" />
        </svg>
    </a>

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