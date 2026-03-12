<?php
//Этот класс находится в папке app/Middleware
namespace App\Middleware;
//Подключаем класс Session, чтобы можно было использовать и писать Session::get()
use App\Core\Session;
//Создаём класс Middleware.
class AuthRequired
{
    //Метод check() — статический вызываем
    public static function check()
    {
        //Проверяем: есть ли в сессии user_id
        //если НЕТ → пользователь НЕ авторизован
        if (!Session::get('user_id')) {
            //Перенаправляем гостя на страницу логина.
            header("Location: /ChatOnAir/public/login");
            //Останавливаем выполнение скрипта, чтобы код дальше не выполнялся.
            exit;
        }
    }
}
