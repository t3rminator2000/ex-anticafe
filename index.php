<?php
declare(strict_types=1);

/**
 * Front Controller — точка входа приложения
 */

// Корневая папка проекта (htdocs)
define('BASE_PATH', __DIR__);

// ВРЕМЕННО включаем отображение ошибок
error_reporting(E_ALL);
ini_set('display_errors', '1');
ini_set('display_startup_errors', '1');
ini_set('log_errors', '1');

require_once BASE_PATH . '/config/app.php';

// Проверяем наличие настроек БД
if (!file_exists(BASE_PATH . '/config/db.php')) {
    http_response_code(500);
    exit('Не найден файл config/db.php');
}

require_once BASE_PATH . '/config/db.php';

// Автозагрузка классов
spl_autoload_register(function (string $class): void {
    foreach (['core', 'models', 'controllers'] as $dir) {
        $path = BASE_PATH . '/app/' . $dir . '/' . $class . '.php';

        if (file_exists($path)) {
            require_once $path;
            return;
        }
    }
});

require_once BASE_PATH . '/app/helpers/functions.php';

// Инициализация обработчика ошибок
ErrorHandler::init();

// Повторно включаем вывод ошибок для диагностики
ini_set('display_errors', '1');
error_reporting(E_ALL);

// Сессия
session_set_cookie_params([
    'httponly' => true,
    'samesite' => 'Lax'
]);

session_start();

// ---------- Маршруты ----------
$router = new Router();

$router->add('GET', '/', 'Home', 'index');

// Гости
$router->add('GET', '/guest/list', 'Guest', 'list');
$router->add('GET', '/guest/show/(\d+)', 'Guest', 'show');
$router->add('GET', '/guest/create', 'Guest', 'create');
$router->add('POST', '/guest/create', 'Guest', 'store');
$router->add('GET', '/guest/edit/(\d+)', 'Guest', 'edit');
$router->add('POST', '/guest/edit/(\d+)', 'Guest', 'update');
$router->add('POST', '/guest/favorite/(\d+)', 'Guest', 'favorite');

// Чеки
$router->add('POST', '/receipt/create', 'Receipt', 'create');

// REST API
$router->add('GET', '/api/guests', 'Api', 'index');
$router->add('GET', '/api/guests/(\d+)', 'Api', 'show');
$router->add('POST', '/api/guests', 'Api', 'index');

// Демонстрация ошибок
$router->add('GET', '/debug/error', 'Debug', 'error');
$router->add('GET', '/debug/notice', 'Debug', 'notice');

// Проверка ошибок

// Запуск маршрутизатора
$router->dispatch($_SERVER['REQUEST_URI']);