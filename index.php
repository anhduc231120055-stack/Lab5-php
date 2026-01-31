<?php
require 'vendor/autoload.php';

use App\Controllers\ProductController;

$page = $_GET['page'] ?? 'product-list';
$c = new ProductController();

switch ($page) {
    case 'product-list': $c->index(); break;
    case 'product-detail': $c->detail(); break;
    case 'product-delete': $c->delete(); break;
    case 'product-add': $c->create(); break;
    case 'product-store': $c->store(); break;
    case 'product-edit': $c->edit(); break;
    case 'product-update': $c->update(); break;
    default: echo "404";
}
