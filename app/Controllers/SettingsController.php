<?php

namespace App\Controllers;

use App\Core\Controller;
use App\Core\Session;
use App\Middleware\AuthRequired;
use App\Services\UserService;
use App\Security\Csrf;

class SettingsController extends Controller
{
    // Страница настроек
    public function settings()
    {
        AuthRequired::check();

        $userId = Session::get('user_id');
        $user = UserService::getById($userId);

        $this->render('user/settings', [
            'user' => $user
        ], 'auth');
    }

    // Загрузка нового аватара
    public function updateAvatar()
    {
        AuthRequired::check();
        Csrf::check();
        $userId = Session::get('user_id');

        if (!isset($_FILES['avatar']) || $_FILES['avatar']['error'] !== UPLOAD_ERR_OK) {
            header("Location: /ChatOnAir/public/settings");
            exit;
        }

        $file = $_FILES['avatar'];

        // Разрешённые типы
        $allowed = [
            'image/jpeg' => 'jpg',
            'image/png'  => 'png',
            'image/gif'  => 'gif'
        ];

        if (!isset($allowed[$file['type']])) {
            header("Location: /ChatOnAir/public/settings");
            exit;
        }

        $ext = $allowed[$file['type']];
        $newName = "user_{$userId}_" . time() . "." . $ext;

        $uploadDir = __DIR__ . '/../../public/uploads/avatars/';
        if (!is_dir($uploadDir)) {
            mkdir($uploadDir, 0777, true);
        }

        $targetPath = $uploadDir . $newName;

        // Перемещаем файл
        move_uploaded_file($file['tmp_name'], $targetPath);

        // Сохраняем в БД
        UserService::updateAvatar($userId, $newName);

        header("Location: /ChatOnAir/public/settings");
        exit;
    }

    // Удаление аватара (возврат к default-avatar.png)
    public function removeAvatar()
    {
        AuthRequired::check();
        Csrf::check();
        $userId = Session::get('user_id');
        $user = UserService::getById($userId);

        // Удаляем файл, если он есть
        if ($user['avatar']) {
            $path = __DIR__ . '/../../public/uploads/avatars/' . $user['avatar'];
            if (file_exists($path)) {
                unlink($path);
            }
        }

        // Сбрасываем avatar в NULL
        UserService::updateAvatar($userId, null);

        header("Location: /ChatOnAir/public/settings");
        exit;
    }

    public function updateNickname()
    {
        AuthRequired::check();
        Csrf::check();
        $userId = Session::get('user_id');
        $user = UserService::getById($userId);

        $nickname = trim($_POST['nickname'] ?? '');

        // 1. Пустой nickname
        if ($nickname === '') {
            $error = "Nickname cannot be empty.";
            return $this->render('user/settings', [
                'user' => $user,
                'error' => $error
            ], 'auth');
        }

        // 2. Nickname занят другим пользователем
        if (UserService::isNicknameTaken($nickname) && $nickname !== $user['nickname']) {
            $error = "This nickname is already taken.";
            return $this->render('user/settings', [
                'user' => $user,
                'error' => $error
            ], 'auth');
        }

        // 3. Всё ок — обновляем
        UserService::updateNickname($userId, $nickname);

        // 4. После успешного обновления — redirect
        header("Location: /ChatOnAir/public/settings");
        exit;
    }

    public function removeNickname()
    {
        AuthRequired::check();
        Csrf::check();
        $userId = Session::get('user_id');
        UserService::clearNickname($userId);

        header("Location: /ChatOnAir/public/settings");
        exit;
    }

    public function updateEmailHidden()
    {
        AuthRequired::check();
        Csrf::check();
        $userId = Session::get('user_id');
        $value = isset($_POST['email_hidden']) ? 1 : 0;

        UserService::updateEmailHidden($userId, $value);

        header("Location: /ChatOnAir/public/settings");
        exit;
    }
}
