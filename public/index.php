<?php

declare(strict_types=1);

ini_set('session.use_strict_mode', '1');
session_set_cookie_params([
    'httponly' => true,
    'samesite' => 'Lax',
    'secure' => !empty($_SERVER['HTTPS']) && $_SERVER['HTTPS'] !== 'off',
]);
session_start();

$rootPath = dirname(__DIR__);
require_once $rootPath . '/vendor/autoload.php';

spl_autoload_register(static function (string $class): void {
    $prefix = 'App\\';
    if (!str_starts_with($class, $prefix)) {
        return;
    }

    $relativeClass = substr($class, strlen($prefix));
    $file = dirname(__DIR__) . '/app/' . str_replace('\\', DIRECTORY_SEPARATOR, $relativeClass) . '.php';

    if (is_file($file)) {
        require $file;
    }
});

$appConfig = require $rootPath . '/config/app.php';
date_default_timezone_set($appConfig['timezone']);
require_once $rootPath . '/config/database.php';

use App\Core\Request;
use App\Core\Response;
use App\Core\Router;
use App\Controllers\AuthController;
use App\Controllers\PesananController;
use App\Controllers\ProdukController;
use App\Controllers\StoreController;
use App\Controllers\ViewController;
use App\Models\PesananModel;
use App\Models\ProdukModel;
use App\Models\StoreModel;
use App\Services\HitungService;
use App\Services\GoogleAuthService;
use App\Services\ValidasiService;

$request = new Request();
if ($request->method() === 'GET' && rtrim($request->path(), '/') === '/api/health') {
    Response::json(['status' => 'ok', 'app' => $appConfig['app_name'], 'php' => PHP_VERSION]);
}
$router = new Router();
$db = getDatabaseConnection();
$products = new ProdukModel($db);
$orders = new PesananModel($db);
$store = new StoreModel($db);
$validator = new ValidasiService($products, $appConfig);
$calculator = new HitungService($appConfig);
$googleAuth = new GoogleAuthService((string)($appConfig['google_client_id'] ?? ''));
$authController = new AuthController($db, $googleAuth, (string)($appConfig['google_client_id'] ?? ''));
$productController = new ProdukController($products, $validator);
$orderController = new PesananController($orders, $products, $validator, $calculator);
$storeController = new StoreController($store);
$viewController = new ViewController();

$router->get('/', [$viewController, 'buyer']);
$router->get('/seller', [$viewController, 'seller']);
$router->get('/api/health', static fn() => Response::json(['status'=>'ok','app'=>$appConfig['app_name'],'php'=>PHP_VERSION]));
$router->post('/api/auth/login', fn() => $authController->login($request));
$router->post('/api/auth/google', fn() => $authController->googleLogin($request));
$router->get('/api/auth/config', fn() => $authController->config());
$router->get('/api/auth/me', fn() => $authController->me($request));
$router->post('/api/auth/logout', fn() => $authController->logout());
$router->get('/api/produk', [$productController, 'index']);
$router->post('/api/produk', fn() => $productController->store($request));
$router->put('/api/produk/{id}', fn(string $id) => $productController->update($id, $request));
$router->patch('/api/produk/{id}', fn(string $id) => $productController->update($id, $request));
$router->delete('/api/produk/{id}', fn(string $id) => $productController->destroy($id, $request));
$router->patch('/api/produk/{id}/restock', fn(string $id) => $productController->quickRestock($request, (int)$id));
$router->get('/api/pesanan', fn() => $orderController->index($request));
$router->post('/api/pesanan', fn() => $orderController->store($request));
$router->get('/api/pesanan/{id}', fn(string $id) => $orderController->show($id, $request));
$router->patch('/api/pesanan/{id}/status', fn(string $id) => $orderController->updateStatus($id, $request));
$router->put('/api/pesanan/{id}/status', fn(string $id) => $orderController->updateStatus($id, $request));
$router->get('/api/store', [$storeController, 'index']);
$router->put('/api/store/hero', fn() => $storeController->updateHero($request));
$router->patch('/api/store/hero', fn() => $storeController->updateHero($request));
$router->put('/api/store/banners', fn() => $storeController->updateBanners($request));
$router->patch('/api/store/banners', fn() => $storeController->updateBanners($request));
$router->post('/api/upload', fn() => $storeController->uploadImage($request));

try {
    $router->dispatch($request);
} catch (Throwable $exception) {
    error_log($exception->__toString());
    if (str_starts_with($request->path(), '/api/')) Response::error('Terjadi kesalahan pada server.', 500);
    http_response_code(500);
    echo 'Terjadi kesalahan pada server.';
}
