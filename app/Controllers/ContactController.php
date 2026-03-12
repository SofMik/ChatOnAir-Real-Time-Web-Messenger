<?php

namespace App\Controllers;

use App\Core\Controller;
use App\Core\Session;
use App\Middleware\AuthRequired;
use App\Services\UserService;
use App\Services\ContactService;
use App\Security\Csrf;

class ContactController extends Controller
{
    // Поиск пользователей
    public function search()
    {
        AuthRequired::check();
        $userId = Session::get('user_id');

        $query = $_GET['q'] ?? '';

        $results = [];
        if (!empty($query)) {
            $results = UserService::searchUsers($query, $userId);
        }

        $this->render('contacts/search', [
            'results' => $results,
            'query' => $query
        ], 'auth');
    }

    // Добавить контакт
    public function add()
    {
        AuthRequired::check();
        Csrf::check();

        $userId = Session::get('user_id');
        $contactId = $_POST['contact_id'] ?? null;

        if ($contactId) {
            ContactService::addContact($userId, $contactId);
        }

        header("Location: /ChatOnAir/public/chats");
        exit;
    }

    public function remove()
    {
        AuthRequired::check();
        Csrf::check();
        $userId = Session::get('user_id');
        $contactId = $_POST['contact_id'] ?? null;

        if (!$contactId) {
            header("Location: /ChatOnAir/public/chats");
            exit;
        }

        // 1. Удаляем контакт
        ContactService::removeContact($userId, $contactId);

        // 2. Удаляем все сообщения между пользователями ТОЛЬКО у текущего
        ContactService::deleteMessagesBetween($userId, $contactId);

        // 3. Удаляем приватный чат у текущего (если есть)
        ContactService::deletePrivateChatForUser($userId, $contactId);

        header("Location: /ChatOnAir/public/chats");
        exit;
    }

    public function list()
    {
        $userId = Session::get('user_id');
        $contacts = ContactService::getContacts($userId);
        echo json_encode($contacts);
    }
}
