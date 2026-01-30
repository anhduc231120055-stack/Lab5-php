<?php
require 'vendor/autoload.php';

use App\Controllers\HomeController;
use App\Controllers\ProductController;

$faker = Faker\Factory::create();

echo "Tên: " . $faker->name . "<br>";
echo "Email: " . $faker->email . "<br>";
echo "Địa chỉ: " . $faker->address;

$page = $_GET['page'] ?? 'home';

switch ($page) {
    case 'home':
        (new HomeController())->index();
        break;

    case 'products':
        (new ProductController())->index();
        break;

    default:
        echo "404 - Page Not Found";
}
