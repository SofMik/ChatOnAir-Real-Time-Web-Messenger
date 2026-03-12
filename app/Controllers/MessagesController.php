<?php
// MessagesController это API для JavaScript
//Он нужен для: отправки сообщений через AJAX
//long polling подгрузки новых сообщений
//это чистый backend‑endpoint, который вызывается JavaScript‑кодом.
//аJAX‑запросы отправляются ТОЛЬКО после того, как пользователь уже прошёл AuthRequired на странице чата.
namespace App\Controllers;

use App\Core\Controller;
use App\Services\ChatService;
use App\Core\Session;
use App\Security\Csrf;

class MessagesController extends Controller
{

    // Отправка сообщения
    public function send()
    {
        //Session::start()
        //Session::get() → Session::start() НЕ нужен Потому что Session::get
        // запускает сессию автоматически в него входит это self::start();
        Csrf::check();
        $chatId = (int)($_POST['chat_id'] ?? 0);
        $text   = trim($_POST['text'] ?? '');
        $userId = Session::get('user_id');
        // $userId = $_SESSION['user_id'] ?? 0;

        if (!$chatId || !$userId || $text === '') {
            echo json_encode(['status' => 'error']);
            return;
        }

        $id = ChatService::createMessage($chatId, $userId, $text);

        echo json_encode(['status' => 'ok', 'id' => $id]);
    }

    // Long polling — новые сообщения
    public function poll()
    {
        $chatId = (int)($_GET['chat_id'] ?? 0);
        $lastId = (int)($_GET['last_id'] ?? 0);

        if (!$chatId) {
            echo json_encode([]);
            return;
        }
        $userId = Session::get('user_id');
        $messages = ChatService::getNewMessages($chatId, $lastId, $userId);
        echo json_encode($messages);
    }

    public function edit()
    {
        Csrf::check();
        $userId = Session::get('user_id');
        $messageId = (int)($_POST['message_id'] ?? 0);
        $newText   = trim($_POST['text'] ?? '');

        if (!$userId || !$messageId || $newText === '') {
            echo json_encode(['status' => 'error', 'msg' => 'invalid']);
            return;
        }

        // Вызов сервиса
        $ok = \App\Services\MessageService::editMessage($messageId, $userId, $newText);

        if ($ok) {
            echo json_encode(['status' => 'ok']);
        } else {
            echo json_encode(['status' => 'error', 'msg' => 'forbidden']);
        }
    }

    public function delete()
    {
        Csrf::check();
        $userId    = Session::get('user_id');
        $messageId = (int)($_POST['message_id'] ?? 0);

        if (!$userId || !$messageId) {
            echo json_encode(['status' => 'error', 'msg' => 'invalid']);
            return;
        }

        $ok = \App\Services\MessageService::deleteMessage($messageId, $userId);

        if ($ok) {
            echo json_encode(['status' => 'ok']);
        } else {
            echo json_encode(['status' => 'error', 'msg' => 'forbidden']);
        }
    }

    public function forward()
    {
        Csrf::check();
        $messageId = $_POST['message_id'] ?? null;
        $targetUserId = $_POST['target_user_id'] ?? null;
        $userId = Session::get('user_id');


        if (!$messageId || !$targetUserId) {
            echo json_encode(['status' => 'error']);
            return;
        }

        // Находим или создаём приватный чат между пользователями
        $chatId = \App\Services\ChatService::getOrCreatePrivateChat($userId, $targetUserId);

        // Создаём пересланное сообщение
        $newId = \App\Services\MessageService::forwardMessage($messageId, $userId, $chatId);

        echo json_encode([
            'status' => $newId ? 'ok' : 'error'
        ]);
    }

    public function toggleNotifications()
    {
        Csrf::check();
        $userId = Session::get('user_id');
        $contactId = (int)($_POST['contact_id'] ?? 0);

        if (!$userId || !$contactId) {
            echo json_encode(['status' => 'error']);
            return;
        }

        $db = \App\Core\Database::getInstance();

        // Находим приватный чат между пользователями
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
            echo json_encode(['status' => 'error']);
            return;
        }

        // Переключаем значение
        $stmt = $db->prepare("
        UPDATE chat_members
        SET notifications_enabled = 1 - notifications_enabled
        WHERE chat_id = ? AND user_id = ?
    ");
        $stmt->execute([$chat['id'], $userId]);

        // Получаем новое значение
        $stmt = $db->prepare("
        SELECT notifications_enabled
        FROM chat_members
        WHERE chat_id = ? AND user_id = ?
    ");
        $stmt->execute([$chat['id'], $userId]);
        $value = $stmt->fetchColumn();

        echo json_encode([
            'status' => 'ok',
            'value' => (int)$value
        ]);
    }
}
