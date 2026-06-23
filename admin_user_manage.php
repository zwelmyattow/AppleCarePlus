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
        /* Hide the menu on smaller screens by default */
        @media (max-width: 768px) {
            .nav-menu {
                display: none;
            }  }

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
    <?php include('admin_nav_manage.php') ?>
    <br><br>
    <?php include('manage_users.php') ?>


    <a id="backToTop" href="#top"
        class="hidden fixed bottom-4 right-4 bg-black text-white p-3 rounded-full shadow-md hover:bg-gray-800 transition">
        <svg xmlns="http://www.w3.org/2000/svg" class="w-6 h-6" fill="none"
            viewBox="0 0 24 24" stroke="currentColor" stroke-width="2">
            <path stroke-linecap="round" stroke-linejoin="round" d="M5 15l7-7 7 7" />
        </svg>
    </a>

        <br><br><br>        <br><br><br>
        <br><br>

    <!-- Footer -->
    <footer class="bg-black text-white text-center p-4">
        <p>&copy; 2025 AppleCare+. All rights reserved.</p>
    </footer>

    <div id="loadingOverlay"
        class="fixed inset-0 bg-black bg-opacity-80 flex flex-col items-center justify-center text-white text-2xl hidden z-50 space-y-4">
        <div class="animate-spin rounded-full h-12 w-12 border-t-4 border-white"></div>
        <div>Switching to Main Page . . . </div>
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