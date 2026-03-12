<?php
//AuthService Здесь будет вся логика регистрации:
//проверить email
//проверить пароль
//проверить, что email не занят
//хешировать пароль
//создать пользователя в БД
//создать сессию
//вернуть результат контроллеру
//То есть AuthService — это «мозг» регистрации.

namespace App\Services;

use App\Core\Database;
use App\Helpers\Validator;
use App\Services\MailService;

use PDO;

class AuthService
{
    public function register(string $email, string $password)
    {
        $db = Database::getInstance();

        // 1. Проверка email
        if (!Validator::email($email)) {
            return "Invalid email address";
        }

        // 2. Проверка пароля
        if (!Validator::password($password)) {
            return "Password must contain at least 6 characters";
        }

        // 3. Проверка, что email не занят
        $stmt = $db->prepare("SELECT id FROM users WHERE email = ?");
        $stmt->execute([$email]);

        if ($stmt->fetch()) {
            return "Email already registered";
        }

        // 4. Хешируем пароль
        $passwordHash = password_hash($password, PASSWORD_BCRYPT);

        // 5. Генерируем токен
        $token = bin2hex(random_bytes(32));

        // 6. Создаём пользователя
        $stmt = $db->prepare("
        INSERT INTO users (email, password_hash, nickname, verify_token)
        VALUES (?, ?, ?, ?)
    ");

        // $nickname = explode('@', $email)[0];
        $nickname = null;

        $stmt->execute([$email, $passwordHash, $nickname, $token]);

        // 7. Отправляем письмо
        $mail = new MailService();
        $mail->sendVerificationEmail($email, $token);


        return true;
    }

    public function login(string $email, string $password)
    {
        $db = Database::getInstance();

        // 1. Ищем пользователя
        $stmt = $db->prepare("SELECT * FROM users WHERE email = ?");
        $stmt->execute([$email]);

        $user = $stmt->fetch(PDO::FETCH_ASSOC);
        if (!$user) {
            return false;
        }

        // 2. Проверяем пароль
        if (!password_verify($password, $user['password_hash'])) {
            return false;
        }
        // 3. Проверяем подтверждение email
        if (!$user['is_verified']) {
            return false; // или "Please confirm your email"
        }


        // 4. Возвращаем user_id
        return $user['id'];
    }
}
