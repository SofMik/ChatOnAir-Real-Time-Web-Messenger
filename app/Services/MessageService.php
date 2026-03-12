<?php

namespace App\Services;

use App\Core\Database;

class MessageService
{
    // Редактирование сообщения
    public static function editMessage(int $messageId, int $userId, string $newText): bool
    {
        $db = Database::getInstance();

        // 1. Проверяем, что сообщение существует и принадлежит пользователю
        $stmt = $db->prepare("
            SELECT id 
            FROM messages 
            WHERE id = ? AND user_id = ?
            LIMIT 1
        ");
        $stmt->execute([$messageId, $userId]);
        $msg = $stmt->fetch();

        if (!$msg) {
            return false; // чужое сообщение или не существует
        }

        // 2. Обновляем текст
        //Ставит is_edited = 1
        //Ставит updated_at = NOW()
        //Возвращает true или false
        $stmt = $db->prepare("
            UPDATE messages
            SET text = ?, updated_at = NOW(), is_edited = 1
            WHERE id = ?
        ");
        $stmt->execute([$newText, $messageId]);

        return true;
    }

    public static function deleteMessage(int $messageId, int $userId): bool
    {
        $db = Database::getInstance();

        // 1. Проверяем, что сообщение существует и принадлежит пользователю
        $stmt = $db->prepare("
        SELECT id 
        FROM messages 
        WHERE id = ? AND user_id = ?
        LIMIT 1
    ");
        $stmt->execute([$messageId, $userId]);
        $msg = $stmt->fetch();

        if (!$msg) {
            return false; // чужое сообщение или не существует
        }

        // 2. Помечаем как удалённое
        $stmt = $db->prepare("
        UPDATE messages
        SET text = 'Message deleted', is_deleted = 1, updated_at = NOW()
        WHERE id = ?
    ");
        $stmt->execute([$messageId]);

        return true;
    }

    public static function forwardMessage(int $messageId, int $userId, int $chatId)
    {
        $db = Database::getInstance();

        // 1. Проверяем, что пользователь состоит в целевом чате
        $stmt = $db->prepare("
        SELECT 1 
        FROM chat_members 
        WHERE chat_id = ? AND user_id = ?
        LIMIT 1
    ");
        $stmt->execute([$chatId, $userId]);

        if (!$stmt->fetch()) {
            return null; // пользователь не имеет права писать в этот чат
        }

        // 2. Получаем оригинальное сообщение
        $stmt = $db->prepare("
        SELECT text, is_deleted 
        FROM messages 
        WHERE id = ?
        LIMIT 1
    ");
        $stmt->execute([$messageId]);
        $msg = $stmt->fetch();

        if (!$msg) {
            return null; // сообщение не существует
        }

        // 3. Если сообщение удалено — пересылаем заглушку
        if ($msg['is_deleted']) {
            $forwardText = "Forwarded message:\n[deleted]";
        } else {
            $forwardText = "Forwarded message:\n" . $msg['text'];
        }

        // 4. Создаём новое сообщение
        $stmt = $db->prepare("
        INSERT INTO messages (chat_id, user_id, text, created_at)
        VALUES (?, ?, ?, NOW())
    ");
        $stmt->execute([$chatId, $userId, $forwardText]);

        return $db->lastInsertId();
    }
}

/*
public static function forwardMessage(int $messageId, int $userId, int $chatId)
{
    $db = Database::getInstance();

    // Получаем оригинальный текст
    $stmt = $db->prepare("SELECT text FROM messages WHERE id = ?");
    $stmt->execute([$messageId]);
    $msg = $stmt->fetch();

    if (!$msg) return null;

    // Формируем текст пересланного сообщения
    $forwardText = "Forwarded message:\n" . $msg['text'];

    // Создаём новое сообщение
    $stmt = $db->prepare("
        INSERT INTO messages (chat_id, user_id, text, created_at)
        VALUES (?, ?, ?, NOW())
    ");
    $stmt->execute([$chatId, $userId, $forwardText]);

    return $db->lastInsertId();
}
*/
