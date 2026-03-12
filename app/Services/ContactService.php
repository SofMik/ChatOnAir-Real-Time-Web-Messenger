<?php
//работа с контактами

namespace App\Services;

use App\Core\Database;

class ContactService
{
    // Получить список контактов пользователя
    //Возвращает весь список контактов пользователя.
    public static function getContacts($userId)
    {
        $db = Database::getInstance();
        //всех людей, которых пользователь добавил в контакты из таблицы users
        $stmt = $db->prepare("
        SELECT 
            u.id,
            u.nickname,
            u.email,
            u.avatar,
            u.email_hidden,
            cm.notifications_enabled

        FROM contacts c
        JOIN users u ON u.id = c.contact_id

        LEFT JOIN chats ch 
            ON ch.is_group = 0
            AND EXISTS (
                SELECT 1 FROM chat_members m1 
                WHERE m1.chat_id = ch.id AND m1.user_id = ?
            )
            AND EXISTS (
                SELECT 1 FROM chat_members m2 
                WHERE m2.chat_id = ch.id AND m2.user_id = u.id
            )

        LEFT JOIN chat_members cm
            ON cm.chat_id = ch.id AND cm.user_id = ?

        WHERE c.user_id = ?
        ORDER BY u.nickname ASC
    ");

        $stmt->execute([$userId, $userId, $userId]);

        return $stmt->fetchAll(\PDO::FETCH_ASSOC);
    }

    // Добавить контакт 

    public static function addContact($userId, $contactId)
    {
        $db = Database::getInstance();

        // Проверяем, есть ли уже контакт
        $stmt = $db->prepare("SELECT id FROM contacts WHERE user_id = ? AND contact_id = ?");
        $stmt->execute([$userId, $contactId]);

        if ($stmt->fetch()) {
            return; // уже есть
        }

        // Добавляем контакт
        $stmt = $db->prepare("INSERT INTO contacts (user_id, contact_id) VALUES (?, ?)");
        $stmt->execute([$userId, $contactId]);
    }

    //удаление контакта
    public static function removeContact($userId, $contactId)
    {
        $db = Database::getInstance();

        $stmt = $db->prepare("DELETE FROM contacts WHERE user_id = ? AND contact_id = ?");
        $stmt->execute([$userId, $contactId]);
    }
    //удалить сообщения только у текущего пользователя
    //ищем приватный чат между двумя пользователями, затем удаляем сообщения только текущего.
    public static function deleteMessagesBetween($userId, $contactId)
    {
        $db = Database::getInstance();

        // Находим приватный чат между двумя пользователями
        $stmt = $db->prepare("
        SELECT c.id
        FROM chats c
        JOIN chat_members m1 ON m1.chat_id = c.id AND m1.user_id = ?
        JOIN chat_members m2 ON m2.chat_id = c.id AND m2.user_id = ?
        WHERE c.is_group = 0
        LIMIT 1
    ");
        $stmt->execute([$userId, $contactId]);
        $chat = $stmt->fetch(\PDO::FETCH_ASSOC);

        if (!$chat) {
            return;
        }

        // Удаляем сообщения ТОЛЬКО текущего пользователя
        $stmt = $db->prepare("DELETE FROM messages WHERE chat_id = ? AND user_id = ?");
        $stmt->execute([$chat['id'], $userId]);
    }

    //deletePrivateChatForUser — удалить чат только у текущего пользователя
    //Мы не удаляем чат полностью — только исключаем текущего пользователя из участников.
    public static function deletePrivateChatForUser($userId, $contactId)
    {
        $db = Database::getInstance();

        // Находим приватный чат
        $stmt = $db->prepare("
        SELECT c.id
        FROM chats c
        JOIN chat_members m1 ON m1.chat_id = c.id AND m1.user_id = ?
        JOIN chat_members m2 ON m2.chat_id = c.id AND m2.user_id = ?
        WHERE c.is_group = 0
        LIMIT 1
    ");
        $stmt->execute([$userId, $contactId]);
        $chat = $stmt->fetch(\PDO::FETCH_ASSOC);

        if (!$chat) {
            return;
        }

        // Удаляем текущего пользователя из участников
        $stmt = $db->prepare("DELETE FROM chat_members WHERE chat_id = ? AND user_id = ?");
        $stmt->execute([$chat['id'], $userId]);
    }

    //Возвращает одного конкретного контакта, плюс его настройки уведомлений
    // в приватном чате между этими двумя пользователями.
    public static function getContact($userId, $contactId)
    {
        $db = Database::getInstance();
        //Возвращает одного конкретного контакта из таблицы contacts
        //LEFT JOIN chat_members cm ON cm.chat_id = ch.id
        //Присоедини таблицу chat_members к таблице chats, если совпадают chat_id и id


        $stmt = $db->prepare("
        SELECT 
            c.id,
            c.user_id,
            c.contact_id,
            cm.notifications_enabled
        FROM contacts c
        LEFT JOIN chats ch 
            ON ch.is_group = 0
            AND EXISTS (
                SELECT 1 FROM chat_members m1 
                WHERE m1.chat_id = ch.id AND m1.user_id = ?
            )
            AND EXISTS (
                SELECT 1 FROM chat_members m2 
                WHERE m2.chat_id = ch.id AND m2.user_id = ?
            )
        LEFT JOIN chat_members cm
            ON cm.chat_id = ch.id AND cm.user_id = ?
        WHERE c.user_id = ? AND c.contact_id = ?
        LIMIT 1
    ");

        $stmt->execute([$userId, $contactId, $userId, $userId, $contactId]);

        return $stmt->fetch(\PDO::FETCH_ASSOC);
    }
}
