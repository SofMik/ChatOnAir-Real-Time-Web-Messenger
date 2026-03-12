<?php

namespace App\Core;

class Controller
{
    public function render($view, $data = [], $layout = 'guest')
    {
        //Делает переменные из массива.
        extract($data);
        //Включает буфер — чтобы HTML не выводился сразу.
        ob_start();
        //Загружает файл: app/Views/error.php app/Views/home.php app/Views/login.php
        //И собирает его HTML в буфер.
        require __DIR__ . "/../Views/$view.php";
        //HTML превращается в строку $content.
        $content = ob_get_clean();
        //Передаёт HTML в layout.
        $this->view($content, $layout, $data);
    }

    public function view($content, $layout = 'guest', $data = [])
    {
        extract($data);

        // Если layout = auth → всегда подгружаем контакты
        if ($layout === 'auth') {
            $userId = \App\Core\Session::get('user_id');
            $contacts = \App\Services\ContactService::getContacts($userId);
        }

        if ($layout === 'auth') {
            require __DIR__ . '/../Views/layout_auth.php';
        } else {
            require __DIR__ . '/../Views/layout_guest.php';
        }
    }
}

