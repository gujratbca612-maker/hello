<?php

declare(strict_types=1);

require_once __DIR__ . '/bootstrap/app.php';

use App\Controllers\ProductController;

$id = (int) ($_GET['id'] ?? 0);

$controller = new ProductController();
$controller->show($id);
