<?php
error_reporting(E_ALL);
ini_set('display_errors', 1);

// --- CONFIG ---
include __DIR__ . '/../config/config.php';

// --- BASE PATH (update if project is in subfolder) ---
$base = '/online_store_mvc/public'; // adjust to your folder
define('BASE_URL', $base);

// --- GET REQUEST ---
$request = parse_url($_SERVER['REQUEST_URI'], PHP_URL_PATH);
$scriptName = dirname($_SERVER['SCRIPT_NAME']); 
$request = str_replace($scriptName, '', $request);
$request = rtrim($request, '/');
if($request === '') $request = '/';

// --- ROUTES ---
switch($request){

    case '/':
        require __DIR__ . '/../app/models/Product.php';
        require __DIR__ . '/../app/controllers/ProductController.php';
        $ctrl = new ProductController($conn);
        $ctrl->index();
    break;

    case '/login':
        require __DIR__ . '/../app/controllers/AuthController.php';
        $ctrl = new AuthController($conn);
        if($_SERVER['REQUEST_METHOD'] === 'POST') $ctrl->login();
        else $ctrl->showLogin();
    break;

    case '/register':
        require __DIR__ . '/../app/controllers/AuthController.php';
        $ctrl = new AuthController($conn);
        if($_SERVER['REQUEST_METHOD'] === 'POST') $ctrl->register();
        else $ctrl->showRegister();
    break;

    case '/logout':
        require __DIR__ . '/../app/controllers/AuthController.php';
        $ctrl = new AuthController($conn);
        $ctrl->logout();
    break;

    case '/cart':
        require __DIR__ . '/../app/models/Cart.php';
        require __DIR__ . '/../app/controllers/CartController.php';
        $ctrl = new CartController($conn);
        $ctrl->view();
    break;

    case '/cart/add':
        require __DIR__ . '/../app/models/Cart.php';
        require __DIR__ . '/../app/controllers/CartController.php';
        $ctrl = new CartController($conn);
        $ctrl->add();
    break;

    case '/cart/remove':
        require __DIR__ . '/../app/models/Cart.php';
        require __DIR__ . '/../app/controllers/CartController.php';
        $ctrl = new CartController($conn);
        $ctrl->remove();
    break;

    case '/checkout':
        require __DIR__ . '/../app/models/Cart.php';
        require __DIR__ . '/../app/models/Order.php';
        require __DIR__ . '/../app/controllers/CheckoutController.php';
        $ctrl = new CheckoutController($conn);
        $ctrl->process();
    break;

    default:
        http_response_code(404);
        echo "<h1>404 Not Found</h1><p>The page " . htmlspecialchars($request) . " was not found.</p>";
    break;
}