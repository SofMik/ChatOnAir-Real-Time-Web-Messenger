<?php
//Подключается автозагрузка Composer
//vendor/autoload.php — это механизм, 
//который автоматически подключает классы из app
require __DIR__ . '/../vendor/autoload.php';
require __DIR__ . '/../app/bootstrap.php';
//Ищи класс Router в папке app/Core/Router.php
use App\Core\Router;
//Создаётся объект Router
$router = new Router();
//Запускается метод run()
$router->run();
//управление переходит в Router.