<?php
//UserService для поиска пользователей
namespace App\Services;

use App\Core\Database;

class UserService
{
    // Поиск пользователей по никнейму или email
    public static function searchUsers($query, $currentUserId)
    {
        $db = Database::getInstance();

        $sql = "
            SELECT id, nickname, email, avatar, email_hidden
            FROM users
            WHERE id != :currentUser
              AND (
                    nickname LIKE :q1
                    OR (email LIKE :q2 AND email_hidden = 0)
                  )
            LIMIT 20
        ";

        $stmt = $db->prepare($sql);
        $stmt->execute([
            ':q1' => "%$query%",
            ':q2' => "%$query%",
            ':currentUser' => $currentUserId
        ]);

        return $stmt->fetchAll();
    }

    // Получить пользователя по ID
    public static function getById(int $id): ?array
    {
        $db = Database::getInstance();
        $stmt = $db->prepare("SELECT id, email, nickname, avatar, email_hidden FROM users WHERE id = ?");
        $stmt->execute([$id]);
        $user = $stmt->fetch(\PDO::FETCH_ASSOC);
        return $user ?: null;
    }

    // Обновить аватар
    public static function updateAvatar(int $id, ?string $avatar): void
    {
        $db = Database::getInstance();
        $stmt = $db->prepare("UPDATE users SET avatar = ? WHERE id = ?");
        $stmt->execute([$avatar, $id]);
    }

    // Проверить, занят ли nickname
    public static function isNicknameTaken(string $nickname): bool
    {
        $db = Database::getInstance();
        $stmt = $db->prepare("SELECT id FROM users WHERE nickname = ?");
        $stmt->execute([$nickname]);
        return (bool)$stmt->fetch();
    }

    // Обновить nickname
    public static function updateNickname(int $id, string $nickname): void
    {
        $db = Database::getInstance();
        $stmt = $db->prepare("UPDATE users SET nickname = ? WHERE id = ?");
        $stmt->execute([$nickname, $id]);
    }

    public static function clearNickname(int $id): void
    {
        $db = Database::getInstance();
        $stmt = $db->prepare("UPDATE users SET nickname = NULL WHERE id = ?");
        $stmt->execute([$id]);
    }


    // Обновить флаг скрытия email
    public static function updateEmailHidden(int $id, int $value): void
    {
        $db = Database::getInstance();
        $stmt = $db->prepare("UPDATE users SET email_hidden = ? WHERE id = ?");
        $stmt->execute([$value, $id]);
    }
}
