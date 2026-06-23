<?php
$lang = $_SESSION['lang'] ?? 'en';
$lang_data = include "lang/{$lang}.php";
?>
<style>
    h4 {
        font: bold 1.2rem 'Arial', sans-serif;
    }
</style> <!-- Store Locations Section -->
<section id="stores" class="py-16 bg-gray-100 fade-in-up">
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