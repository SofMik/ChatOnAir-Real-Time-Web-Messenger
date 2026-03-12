<?php

namespace App\Services;

use App\Core\Database;

class ChatService
{

    // Найти или создать приватный чат между двумя пользователями
    public static function getOrCreatePrivateChat(int $userId, int $contactId): ?int
    {
        $db = Database::getInstance();

        // 0. Проверяем, что контакт существует в списке контактов
        $stmt = $db->prepare("
        SELECT 1 FROM contacts 
        WHERE user_id = ? AND contact_id = ?
        LIMIT 1
    ");
        $stmt->execute([$userId, $contactId]);

        if (!$stmt->fetch()) {
            return null; // нельзя создать чат с незнакомым пользователем
        }

        // 1. Ищем существующий приватный чат
        $stmt = $db->prepare("
            SELECT c.id
            FROM chats c
            JOIN chat_members m1 ON m1.chat_id = c.id AND m1.user_id = :u1
            JOIN chat_members m2 ON m2.chat_id = c.id AND m2.user_id = :u2
            WHERE c.is_group = 0
            LIMIT 1
        ");
        $stmt->execute([
            ':u1' => $userId,
            ':u2' => $contactId,
        ]);

        $chat = $stmt->fetch();
        if ($chat) {
            return (int)$chat['id'];
        }

        // 2. Создаём новый приватный чат
        $stmt = $db->prepare("INSERT INTO chats (is_group) VALUES (0)");
        $stmt->execute();
        $chatId = (int)$db->lastInsertId();

        // 3. Добавляем участников
        $stmt = $db->prepare("
            INSERT INTO chat_members (chat_id, user_id, role)
            VALUES 
                (:chat_id1, :user_id1, 'member'),
                (:chat_id2, :user_id2, 'member')
        ");

        $stmt->execute([
            ':chat_id1' => $chatId,
            ':user_id1' => $userId,
            ':chat_id2' => $chatId,
            ':user_id2' => $contactId
        ]);

        return $chatId;
    }

    public static function getMessages(int $chatId, int $userId): array
    {
        $db = Database::getInstance();

        // Проверяем, что пользователь состоит в чате
        $stmt = $db->prepare("
        SELECT 1 FROM chat_members 
        WHERE chat_id = ? AND user_id = ?
    ");
        $stmt->execute([$chatId, $userId]);

        if (!$stmt->fetch()) {
            return []; // нет доступа
        }

        // Загружаем сообщения
        $stmt = $db->prepare("
        SELECT 
    m.id, 
    m.user_id, 
    m.text, 
    m.created_at, 
    m.updated_at,
    m.is_edited,
    m.is_deleted,
    u.nickname, 
    u.email
        FROM messages m
        JOIN users u ON u.id = m.user_id
        WHERE m.chat_id = ?
        ORDER BY m.id ASC
    ");
        $stmt->execute([$chatId]);

        return $stmt->fetchAll(\PDO::FETCH_ASSOC);
    }


    // Создать сообщение
    public static function createMessage(int $chatId, int $userId, string $text): ?int
    {
        $db = Database::getInstance();
        // Проверяем, что пользователь состоит в чате
        $stmt = $db->prepare("
        SELECT 1 FROM chat_members 
        WHERE chat_id = ? AND user_id = ?
    ");
        $stmt->execute([$chatId, $userId]);

        if (!$stmt->fetch()) {
            return null; // нельзя писать в чужой чат
        }

        // Создаём сообщение
        $stmt = $db->prepare("
            INSERT INTO messages (chat_id, user_id, text)
            VALUES (?, ?, ?)
        ");
        $stmt->execute([$chatId, $userId, $text]);

        return (int)$db->lastInsertId();
    }


    // Получить новые сообщения (long polling)
    public static function getNewMessages(int $chatId, int $lastId, int $userId): array
    {
        $db = Database::getInstance();
        // Проверяем, что пользователь состоит в чате
        $stmt = $db->prepare("
        SELECT 1 FROM chat_members 
        WHERE chat_id = ? AND user_id = ?
    ");
        $stmt->execute([$chatId, $userId]);

        if (!$stmt->fetch()) {
            return []; // нет доступа
        }

        // Загружаем новые сообщения
        $stmt = $db->prepare("
            SELECT m.id, m.user_id, m.text, m.created_at, u.nickname, u.email
            FROM messages m
            JOIN users u ON u.id = m.user_id
            WHERE m.chat_id = ? AND m.id > ?
            ORDER BY m.id ASC
        ");
        $stmt->execute([$chatId, $lastId]);

        return $stmt->fetchAll(\PDO::FETCH_ASSOC);
    }

    //метода, который читает настройки участника чата.
    public static function getChatMember(int $chatId, int $userId)
    {
        $db = Database::getInstance();

        $stmt = $db->prepare("
        SELECT *
        FROM chat_members
        WHERE chat_id = ? AND user_id = ?
    ");
        $stmt->execute([$chatId, $userId]);

        return $stmt->fetch(\PDO::FETCH_ASSOC);
    }

    public static function createGroupChat(array $userIds): int
    {
        $db = Database::getInstance();

        // создаём чат
        $db->prepare("INSERT INTO chats (is_group) VALUES (1)")->execute();
        $chatId = (int)$db->lastInsertId();

        // добавляем участников
        $stmt = $db->prepare("
        INSERT INTO chat_members (chat_id, user_id, role)
        VALUES (?, ?, 'member')
    ");

        foreach ($userIds as $uid) {
            $stmt->execute([$chatId, $uid]);
        }

        return $chatId;
    }
    public static function getChatMembers(int $chatId): array
    {
        $db = Database::getInstance();

        $stmt = $db->prepare("
        SELECT u.id, u.nickname, u.email
        FROM chat_members cm
        JOIN users u ON u.id = cm.user_id
        WHERE cm.chat_id = ?
    ");
        $stmt->execute([$chatId]);

        return $stmt->fetchAll(\PDO::FETCH_ASSOC);
    }

    public static function getUserGroupChats(int $userId): array
    {
        $db = Database::getInstance();

        $stmt = $db->prepare("
        SELECT c.id, c.title, c.created_at
        FROM chats c
        JOIN chat_members cm ON cm.chat_id = c.id
        WHERE cm.user_id = ? AND c.is_group = 1
        ORDER BY c.id DESC
    ");
        $stmt->execute([$userId]);

        return $stmt->fetchAll(\PDO::FETCH_ASSOC);
    }
    public static function getGroupTitle(int $chatId): string
    {
        $members = self::getChatMembers($chatId);

        // Берём только никнеймы или email
        $names = array_map(function ($m) {
            return $m['nickname'] ?: $m['email'];
        }, $members);

        return implode(', ', $names);
    }
}
