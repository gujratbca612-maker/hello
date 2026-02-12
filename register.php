<?php

declare(strict_types=1);

require_once __DIR__ . '/bootstrap/app.php';

use App\Controllers\AuthController;

$controller = new AuthController();

if (is_post()) {
    $controller->register();
} else {
    $controller->showRegister();
}
