<?php
require __DIR__ . '/vendor/autoload.php';

use App\Controllers\UserController;
use App\Controllers\ProductController;
use App\Controllers\OrderController;
use App\Controllers\AuthController;
use App\Controllers\ReportController;
use App\Controllers\NotificationController;

echo "<h2>Prueba de Controllers PHP</h2>";

// User
$user = new UserController();
echo "<p><strong>UserController index:</strong> " . $user->index() . "</p>";
echo "<p><strong>UserController show:</strong> " . $user->show(1) . "</p>";

// Product
$product = new ProductController();
echo "<p><strong>ProductController index:</strong> " . $product->index() . "</p>";
echo "<p><strong>ProductController detail:</strong> " . $product->detail(10) . "</p>";

// Order
$order = new OrderController();
echo "<p><strong>OrderController index:</strong> " . $order->index() . "</p>";
echo "<p><strong>OrderController create:</strong> " . $order->create() . "</p>";

// Auth
$auth = new AuthController();
echo "<p><strong>AuthController login:</strong> " . $auth->login() . "</p>";
echo "<p><strong>AuthController logout:</strong> " . $auth->logout() . "</p>";

// Report
$report = new ReportController();
echo "<p><strong>ReportController generate:</strong> " . $report->generate() . "</p>";
echo "<p><strong>ReportController download:</strong> " . $report->download(2) . "</p>";

// Notification
$notify = new NotificationController();
echo "<p><strong>NotificationController send:</strong> " . $notify->send() . "</p>";
echo "<p><strong>NotificationController schedule:</strong> " . $notify->schedule() . "</p>";
