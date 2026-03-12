<?php

namespace App\Controllers;

use App\Core\Controller;
use App\Services\AuthService;
use App\Core\Session;
use App\Security\Csrf;

class AuthController extends Controller
{
    // Показать форму регистрации
    public function signup()
    {
        $this->render('signup', [], 'guest');
    }

    // Обработка формы регистрации
    public function signupSubmit()
    {
        Csrf::check();
        $email = $_POST['email'] ?? null;
        $password = $_POST['password'] ?? null;

        $auth = new AuthService();
        $result = $auth->register($email, $password);

        if ($result === true) {
            // Успех → отправляем на login
            header("Location: /ChatOnAir/public/login");
            exit;
        }

        // Ошибка → показываем текст ошибки
        $this->render('error', ['message' => $result], 'guest');
    }

    public function verify()
    {
        $token = $_GET['token'] ?? null;

        if (!$token) {
            $this->render('error', ['message' => 'Invalid token'], 'guest');
            return;
        }

        $db = \App\Core\Database::getInstance();

        $stmt = $db->prepare("SELECT id FROM users WHERE verify_token = ?");
        $stmt->execute([$token]);

        $user = $stmt->fetch();

        if (!$user) {
            $this->render('error', ['message' => 'Invalid or expired token'], 'guest');
            return;
        }

        // Активируем пользователя
        $stmt = $db->prepare("
        UPDATE users
        SET is_verified = 1, verify_token = NULL
        WHERE id = ?
    ");
        $stmt->execute([$user['id']]);

        $this->render('message', ['message' => 'Your account is confirmed! You can now log in.'], 'guest');
    }

    // Показать форму логина
    public function login()
    {
        $this->render('login', [], 'guest');
    }

    // Обработка логина
    public function loginSubmit()
    {

        Csrf::check();
        $email = $_POST['email'] ?? null;
        $password = $_POST['password'] ?? null;

        $auth = new AuthService();
        $userId = $auth->login($email, $password);

        if ($userId) {
            Session::set('user_id', $userId);

            header("Location: /ChatOnAir/public/chats");
            exit;
        }

        $this->render('error', ['message' => 'Invalid email or password'], 'guest');
    }

    // Выход
    public function logout()
    {
        // Запускаем сессию, если она ещё не запущена 
        Session::start();
        // Полностью уничтожаем сессию 
        Session::destroy();
        header("Location: /ChatOnAir/public/");
        exit;
    }
}
