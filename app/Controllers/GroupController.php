<?php

namespace App\Controllers;

use App\Core\Controller;
use App\Core\Session;
use App\Middleware\AuthRequired;
use App\Services\ChatService;
use App\Services\ContactService;

class GroupController extends Controller
{
    public function index()
    {
        AuthRequired::check();

        $userId = Session::get('user_id');
        $contacts = ContactService::getContacts($userId);

        $this->render('group/index', [
            'contacts' => $contacts,
            'userId' => $userId
        ], 'auth');
    }

    public function create()
    {
        AuthRequired::check();

        $userId = Session::get('user_id');

        $u2 = (int)($_POST['user2'] ?? 0);
        $u3 = (int)($_POST['user3'] ?? 0);

        if (!$u2 || !$u3 || $u2 === $u3 || $u2 === $userId || $u3 === $userId) {
            header("Location: /ChatOnAir/public/group?error=invalid");
            exit;
        }

        // создаём групповой чат
        $chatId = ChatService::createGroupChat([$userId, $u2, $u3]);

        header("Location: /ChatOnAir/public/chats/open?chat_id=" . $chatId);
        exit;
    }
}
