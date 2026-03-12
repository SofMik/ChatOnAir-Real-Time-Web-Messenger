<?php
return [
    // Home
    '/' => ['App\Controllers\HomeController', 'index'],

    // Auth
    '/signup' => ['App\Controllers\AuthController', 'signup'],
    '/signup/submit' => ['App\Controllers\AuthController', 'signupSubmit'],
    '/verify' => ['App\Controllers\AuthController', 'verify'],
    '/login' => ['App\Controllers\AuthController', 'login'],
    '/login/submit' => ['App\Controllers\AuthController', 'loginSubmit'],
    '/logout' => ['App\Controllers\AuthController', 'logout'],

    // User
    '/profile' => ['App\Controllers\UserController', 'profile'],
    '/settings' => ['App\Controllers\SettingsController', 'settings'],
    'POST /settings/avatar' => ['App\Controllers\SettingsController', 'updateAvatar'],
    'POST /settings/avatar/remove' => ['App\Controllers\SettingsController', 'removeAvatar'],
    'POST /settings/nickname' => ['App\Controllers\SettingsController', 'updateNickname'],
    'POST /settings/email-hidden' => ['App\Controllers\SettingsController', 'updateEmailHidden'],
    'POST /settings/nickname/remove' => ['App\Controllers\SettingsController', 'removeNickname'],

    // Contacts
    '/contacts/search' => ['App\Controllers\ContactController', 'search'],
    '/contacts/add'    => ['App\Controllers\ContactController', 'add'],
    'POST /contacts/remove' => ['App\Controllers\ContactController', 'remove'],
    '/contacts/list' => ['App\Controllers\ContactController', 'list'],

    // Chats
    '/chats'       => ['App\Controllers\ChatController', 'list'],
    '/chats/open'  => ['App\Controllers\ChatController', 'open'],

    // Messages
    '/messages/send' => ['App\Controllers\MessagesController', 'send'],
    '/messages/poll' => ['App\Controllers\MessagesController', 'poll'],
    '/messages/edit' => ['App\Controllers\MessagesController', 'edit'],
    '/messages/delete' => ['App\Controllers\MessagesController', 'delete'],
    '/messages/forward' => ['App\Controllers\MessagesController', 'forward'],
    'POST /messages/toggleNotifications' => ['App\Controllers\MessagesController', 'toggleNotifications'],

    // Groups
    '/group'         => ['App\Controllers\GroupController', 'index'],
    '/group/create'  => ['App\Controllers\GroupController', 'create'],

];
