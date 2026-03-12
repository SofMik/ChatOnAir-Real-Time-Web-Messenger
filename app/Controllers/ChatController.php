<?php

namespace App\Controllers;

use App\Core\Controller;
use App\Core\Session;
use App\Middleware\AuthRequired;
use App\Services\ChatService;
use App\Services\ContactService;
use App\Services\UserService;
use App\Security\Csrf;

class ChatController extends Controller
{
    // Список контактов / чатов
    // Берёт user_id Загружает контакты Передаёт в шаблон
    public function list()
    {
        //Проверяет авторизацию
        AuthRequired::check();

        $userId = Session::get('user_id');
        $user = UserService::getById($userId);
        $contacts = ContactService::getContacts($userId);
        $groups = ChatService::getUserGroupChats($userId);

        $this->render('chats/list', [
            'userId' => $userId,
            'contacts' => $contacts,
            'groups' => $groups,
            'user' => $user,
        ], 'auth');
    }

    // Открыть приватный чат с выбранным контактом.
    public function open()
    {
        AuthRequired::check();
        //Получает contact_id
        $userId    = Session::get('user_id');

        // 1. Если передан chat_id — открываем групповой чат
        $chatId = (int)($_GET['chat_id'] ?? 0);
        if ($chatId) {

            // Проверяем, что пользователь состоит в чате
            $messages = ChatService::getMessages($chatId, $userId);

            // Загружаем участников чата (для отображения)
            $members = ChatService::getChatMembers($chatId);

            $this->render('chats/chat', [
                'chatId'   => $chatId,
                'userId'   => $userId,
                'messages' => $messages,
                'members'  => $members,
                'isGroup'  => true
            ], 'auth');

            return;
        }
        // 2. Если chat_id нет — значит это приватный чат
        $contactId = (int)($_GET['contact_id'] ?? 0);

        if (!$contactId) {
            header("Location: /ChatOnAir/public/chats");
            exit;
        }

        // Найти или создать приватный чат
        $chatId   = ChatService::getOrCreatePrivateChat($userId, $contactId);

        if (!$chatId) {
            header("Location: /ChatOnAir/public/chats");
            exit;
        }
        $contactUser = UserService::getById($contactId);
        // Загрузить сообщения
        $messages = ChatService::getMessages($chatId, $userId);
        // Получить настройки уведомлений для этого контакта
        $member = ContactService::getContact($userId, $contactId);

        // Контакты НЕ нужны здесь — layout_auth сам их загрузит
        $this->render('chats/chat', [
            'chatId'    => $chatId,
            'userId'    => $userId,
            'contactId' => $contactId,
            'contact' => $contactUser,
            'messages'  => $messages,
            'notifications_enabled' => $member['notifications_enabled'] ?? 1,
            'isGroup'   => false
        ], 'auth');
    }

    // Отправка сообщения Отправляет сообщение (AJAX).
    public function sendMessage()
    {
        //проверяем, что пользователь авторизован
        AuthRequired::check();
        //злоумышленник может заставить браузер пользователя отправить POST без его ведома
        Csrf::check();
        $userId = Session::get('user_id');
        $chatId = (int)($_POST['chat_id'] ?? 0);
        $text   = trim($_POST['text'] ?? '');

        header('Content-Type: application/json');

        if (!$chatId || $text === '') {
            http_response_code(400);
            echo json_encode(['status' => 'error']);
            exit;
        }

        $messageId = ChatService::createMessage($chatId, $userId, $text);

        echo json_encode([
            'status' => 'ok',
            'id'     => $messageId
        ]);
        exit;
    }
}
