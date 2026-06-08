<?php
/**
 * EazzyBizzy - Front Controller
 * Single entry point for all requests
 * Simple routing via ?page= parameter
 */

// Load configuration and helpers
require_once __DIR__ . '/../app/config/config.php';
require_once __DIR__ . '/../app/helpers/functions.php';
require_once __DIR__ . '/../vendor/autoload.php';

// Simple routing based on ?page= parameter
$page = $_GET['page'] ?? 'home';
$action = $_GET['action'] ?? 'index';

// Route mapping: page => [ControllerClass, method]
$routes = [
    // Public pages
    'home' => [\App\Controllers\HomeController::class, 'index'],
    'category' => [\App\Controllers\ProductController::class, 'list'],
    'product' => [\App\Controllers\ProductController::class, 'detail'],
    'search' => [\App\Controllers\ProductController::class, 'search'],

    // Cart
    'cart' => [\App\Controllers\CartController::class, 'index'],
    'cart/add' => [\App\Controllers\CartController::class, 'add'],
    'cart/update' => [\App\Controllers\CartController::class, 'update'],
    'cart/remove' => [\App\Controllers\CartController::class, 'remove'],
    'cart/count' => [\App\Controllers\CartController::class, 'count'],

    // Auth
    'login' => [\App\Controllers\AuthController::class, 'login'],
    'register' => [\App\Controllers\AuthController::class, 'register'],
    'logout' => [\App\Controllers\AuthController::class, 'logout'],

    // Checkout
    'checkout' => [\App\Controllers\CheckoutController::class, 'index'],
    'checkout/create-paypal-order' => [\App\Controllers\CheckoutController::class, 'createPayPalOrder'],
    'checkout/capture-paypal-order' => [\App\Controllers\CheckoutController::class, 'capturePayPalOrder'],
    'checkout/success' => [\App\Controllers\CheckoutController::class, 'success'],
    'checkout/orders' => [\App\Controllers\CheckoutController::class, 'orders'],

    // Vendor
    'vendor/dashboard' => [\App\Controllers\VendorController::class, 'dashboard'],
    'vendor/products' => [\App\Controllers\VendorController::class, 'products'],
    'vendor/add-product' => [\App\Controllers\VendorController::class, 'addProduct'],
    'vendor/edit-product' => [\App\Controllers\VendorController::class, 'editProduct'],
    'vendor/delete-product' => [\App\Controllers\VendorController::class, 'deleteProduct'],
    'vendor/orders' => [\App\Controllers\VendorController::class, 'orders'],
    'vendor/order-detail' => [\App\Controllers\VendorController::class, 'orderDetail'],

    // Admin
    'admin/dashboard' => [\App\Controllers\AdminController::class, 'dashboard'],
    'admin/categories' => [\App\Controllers\AdminController::class, 'categories'],
    'admin/add-category' => [\App\Controllers\AdminController::class, 'addCategory'],
    'admin/edit-category' => [\App\Controllers\AdminController::class, 'editCategory'],
    'admin/delete-category' => [\App\Controllers\AdminController::class, 'deleteCategory'],
    'admin/users' => [\App\Controllers\AdminController::class, 'users'],
    'admin/toggle-user' => [\App\Controllers\AdminController::class, 'toggleUser'],
    'admin/orders' => [\App\Controllers\AdminController::class, 'orders'],
    'admin/order-detail' => [\App\Controllers\AdminController::class, 'orderDetail'],
];

try {
    if (isset($routes[$page])) {
        [$controllerClass, $method] = $routes[$page];
        $controller = new $controllerClass();

        if (!method_exists($controller, $method)) {
            throw new Exception("Method {$method} not found in controller.");
        }

        $controller->$method();
    } else {
        // 404 handling
        http_response_code(404);
        $title = 'Page Not Found - ' . APP_NAME;
        $content = '
        <div class="min-h-screen flex items-center justify-center bg-gray-50">
            <div class="text-center">
                <div class="w-20 h-20 bg-gray-100 rounded-full flex items-center justify-center mx-auto mb-4">
                    <i class="fa-solid fa-triangle-exclamation text-gray-400 text-3xl"></i>
                </div>
                <h1 class="text-4xl font-bold text-gray-900 mb-2">404</h1>
                <p class="text-gray-500 mb-6">Page not found</p>
                <a href="' . url('home') . '" class="px-6 py-3 bg-primary-600 text-white rounded-lg font-medium hover:bg-primary-700 transition-colors">Go Home</a>
            </div>
        </div>';
        require __DIR__ . '/../app/views/layouts/main.php';
    }
} catch (Exception $e) {
    if (APP_DEBUG) {
        echo '<div class="p-8 bg-red-50 text-red-800"><h1 class="font-bold">Error</h1><pre>' . e($e->getMessage()) . '</pre><pre>' . e($e->getTraceAsString()) . '</pre></div>';
    } else {
        http_response_code(500);
        error_log($e->getMessage());
        echo '<div class="p-8 text-center"><h1 class="text-2xl font-bold text-gray-900">Something went wrong</h1><p class="text-gray-500 mt-2">Please try again later.</p></div>';
    }
}
