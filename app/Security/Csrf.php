<?php

namespace App\Security;
use App\Core\Session;

class Csrf
{
    public static function check()
    {
        Session::start();

        if (
            !isset($_POST['csrf_token']) ||
            !isset($_SESSION['csrf_token']) ||
            !hash_equals($_SESSION['csrf_token'], $_POST['csrf_token'])
        ) {
            http_response_code(403);
            echo json_encode([
                'status' => 'error',
                'message' => 'Invalid CSRF token'
            ]);
            exit;
        }
    }
}
