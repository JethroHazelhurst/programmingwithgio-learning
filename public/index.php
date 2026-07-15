<?php

declare(strict_types = 1);

use App\App;
use App\Controllers\CurlController;
use App\Controllers\GeneratorExampleController;
use App\Controllers\HomeController;
use App\Controllers\InvoiceController;
use App\Controllers\TransactionController;
use App\Controllers\UserController;
use App\Router;
use Illuminate\Container\Container;

require_once __DIR__ . '/../vendor/autoload.php';

define('STORAGE_PATH', __DIR__ . '/../storage');
define('VIEW_PATH', __DIR__ . '/../views');

$container = new Container();
$router = new Router($container);

$router->registerRoutesFromControllerAttributes([
    CurlController::class,
    GeneratorExampleController::class,
    HomeController::class,
    InvoiceController::class,
    TransactionController::class,
    UserController::class
]);

// echo '<pre>';
// print_r($router->routes());
// echo '</pre>';

$router
    ->get('/',                     [HomeController::class,             'index'])
    ->get('/transactions',         [TransactionController::class,      'index'])
    ->get('/transactions/upload',  [TransactionController::class,      'uploadTransactionCSV'])
    ->post('/transactions/upload', [TransactionController::class,      'saveTransactionCSV'])
    ->get('/examples/generator',   [GeneratorExampleController::class, 'index']);

(new App(
    $container,
    $router,
    ['uri' => $_SERVER['REQUEST_URI'], 'method' => $_SERVER['REQUEST_METHOD']]
))->boot()->run();
