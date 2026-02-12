<?php

declare(strict_types=1);

require_once __DIR__ . '/bootstrap/app.php';

use App\Controllers\CheckoutController;

$controller = new CheckoutController();

if (is_post()) {
    $controller->place();
} else {
    $controller->show();
}
