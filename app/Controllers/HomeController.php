<?php

namespace App\Controllers;

use App\Core\Controller;
use App\Core\Session;

class HomeController extends Controller
{
    public function index()
    {
        // Если пользователь авторизован → отправляем в чаты
        if (Session::get('user_id')) {
            header("Location: /ChatOnAir/public/chats");
            exit;
        }

        // Показываем гостевую главную страницу
        $this->render('home', [], 'guest');
    }
}
