<?php

namespace App\Controllers;

use App\Core\Controller;


use App\Core\Session;
use App\Middleware\AuthRequired;
use App\Services\UserService;

class UserController extends Controller
{
    public function profile()

    {
        AuthRequired::check();
        $userId = Session::get('user_id');
        $user = UserService::getById($userId);
        $this->render('user/user', ['user' => $user], 'auth');
    }
}
