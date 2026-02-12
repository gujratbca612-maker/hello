<?php

declare(strict_types=1);

require_once __DIR__ . '/bootstrap/app.php';

use App\Controllers\CheckoutController;

$orderId = (int) ($_GET['order_id'] ?? 0);

$controller = new CheckoutController();
$controller->success($orderId);
