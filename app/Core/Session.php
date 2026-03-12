<?php
//Этот класс находится в папке App\Core
namespace App\Core;
//Объявляем класс Session
class Session
{
    //Генерация CSRF‑токена
    public static function csrfToken()
    {
        self::start();

        if (!isset($_SESSION['csrf_token'])) {
            $_SESSION['csrf_token'] = bin2hex(random_bytes(32));
        }

        return $_SESSION['csrf_token'];
    }

    //Внутри — только статические методы, чтобы не создавать объект.
    public static function start()
    {
        //проверяет состояние сессии.
        if (session_status() === PHP_SESSION_NONE) { //если PHP_SESSION_NONE — значит, сессия ещё не запущена.
            //Если сессия не запущена → вызываем session_start(). 
            session_start();
        }
    }

    public static function set($key, $value)
    {
        //self::start(); — сначала убеждаемся, что сессия запущена.
        self::start();
        //$_SESSION[$key] = $value; — кладём значение в сессию.
        $_SESSION[$key] = $value;
    }

    public static function get($key)
    {
        self::start();
        //$_SESSION[$key] ?? null — если ключ есть → вернёт значение, если нет → null
        return $_SESSION[$key] ?? null;
    }

    public static function remove($key)
    {
        self::start();
        //удаляем значение по ключу.
        unset($_SESSION[$key]);
        //После этого Session::get('user_id') вернёт null
    }

    public static function destroy()
    {
        self::start();
        //уничтожаем всю сессию целиком (все данные).
        session_destroy();
    }
}
