<style>
    .service-card:hover p {
        color: #fff !important;
        transition: color 0.2s;
    }
</style>

<!-- Services Section -->
<section id="services" class="py-12 px-4 sm:px-6 bg-gray-100">
    <div class="max-w-6xl mx-auto text-center">
        <h3 class="text-2xl sm:text-3xl font-semibold mb-8"><?= $lang_data['services_title'] ?></h3>
        <div class="grid grid-cols-1 sm:grid-cols-2 md:grid-cols-3 gap-6 sm:gap-8">

            <!-- iPhone Repairs -->
            <a href="servicing_prices_logged.php?search=iPhone&repair_type=" class="service-card block bg-white p-5 sm:p-6 rounded-2xl shadow hover:shadow-lg transition-all duration-300">
                <img src="Pic/iPhone-removebg-preview.png" alt="iPhone Repairs" class="w-full h-40 object-contain mb-4 rounded">
                <h4 class="text-lg sm:text-xl font-semibold mb-2"><?= $lang_data['iphone_title'] ?></h4>
                <p class="text-sm sm:text-base text-gray-600 font-light"><?= $lang_data['iphone_desc'] ?></p>
            </a>

            <!-- MacBook Services -->
            <a href="servicing_prices_logged.php?search=MacBook&repair_type=" class="service-card block bg-white p-5 sm:p-6 rounded-2xl shadow hover:shadow-lg transition-all duration-300">
                <img src="Pic/mac-removebg-preview.png" alt="MacBook Services" class="w-full h-40 object-contain mb-4 rounded">
                <h4 class="text-lg sm:text-xl font-semibold mb-2"><?= $lang_data['macbook_title'] ?></h4>
                <p class="text-sm sm:text-base text-gray-600 font-light"><?= $lang_data['macbook_desc'] ?></p>
            </a>

            <!-- Accessories -->
            <a href="servicing_prices_logged.php" class="service-card block bg-white p-5 sm:p-6 rounded-2xl shadow hover:shadow-lg transition-all duration-300">
                <img src="Pic/appleaccessories-removebg-preview.png" alt="Accessories" class="w-full h-40 object-contain mb-4 rounded">
                <h4 class="text-lg sm:text-xl font-semibold mb-2"><?= $lang_data['accessory_title'] ?></h4>
                <p class="text-sm sm:text-base text-gray-600 font-light"><?= $lang_data['accessory_desc'] ?></p>
            </a>

        </div>
    </div>
</section>
