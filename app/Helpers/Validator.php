<?php
//Validator*Это маленький помощник, который делает простые проверки:
//email валиден?пароль достаточно длинный?
//пароль содержит цифры?nickname нормальный?
//Validator — это «инструменты», которыми пользуется AuthService.
///signup  →  signup()  → показывает форму
//signup/submit  →  signupSubmit()  → вызывает AuthService → Validator → результат

namespace App\Helpers;

class Validator
{
    public static function email($email)
    {
        return filter_var($email, FILTER_VALIDATE_EMAIL);
    }

    public static function password($password)
    {
        return strlen($password) >= 6;
    }
}
