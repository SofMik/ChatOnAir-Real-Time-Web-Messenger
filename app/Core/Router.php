<?php

namespace App\Core;

class Router
{
    public function run()
    {
        //1.  открывает config/routes.php

        $routes = require __DIR__ . '/../../config/routes.php';

        $uri = parse_url($_SERVER['REQUEST_URI'], PHP_URL_PATH);

        // Убираем /ChatOnAir из URL
        $uri = str_replace('/ChatOnAir/public', '', $uri);

        //$routes это список маршрутов загружается из config/routes.php
        //$uri — это путь, который ввёл пользователь
        //Есть ли в списке маршрутов ключ, который совпадает с URL пользователя напр / isset($routes['/']) → true
        $method = $_SERVER['REQUEST_METHOD'];
        // 1. Проверяем POST-маршруты
        $postKey = $method . ' ' . $uri;
        if (isset($routes[$postKey])) {
            [$controller, $methodName] = $routes[$postKey];
            $obj = new $controller();
            $obj->$methodName();
            return;
        }

        if (isset($routes[$uri])) {
            //Если маршрут найден — достаём контроллер и метод. Это называется деструктуризация массива.
            //Пример:  $routes['/'] = ['App\Controllers\HomeController', 'index'];
            //тогда $controller = 'App\Controllers\HomeController' и $method = 'index'
            //То есть роутер теперь знает:«Нужно создать HomeController и вызвать метод index()».
            [$controller, $methodName] = $routes[$uri];
            //Router создаёт контроллер, то есть:
            //создаёт объект HomeController
            //вызывает метод index()
            $obj = new $controller();
            $obj->$methodName();
            // и HomeController запускается
        } else {
            http_response_code(404);
            echo "404 Not Found";
        }
    }
}
