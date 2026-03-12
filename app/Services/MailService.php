<?php

namespace App\Services;

use PHPMailer\PHPMailer\PHPMailer;
use PHPMailer\PHPMailer\Exception;

class MailService
{
    public function sendVerificationEmail($email, $token)
    {
        $mail = new PHPMailer(true);

        try {
            // SMTP
            $mail->isSMTP();
            $mail->Host = 'smtp.gmail.com';
            $mail->SMTPAuth = true;

            // Gmail данные
            $mail->Username = $_ENV['SMTP_USER'];
            $mail->Password = $_ENV['SMTP_PASS'];
            $mail->SMTPSecure = 'tls';
            $mail->Port = 587;

            // От кого
            $mail->setFrom('mailconnect.service@gmail.com', 'ChatOnAir');

            // Кому
            $mail->addAddress($email);

            // Письмо
            $mail->isHTML(true);
            $mail->Subject = 'Confirm your registration';

            $link = "http://localhost/ChatOnAir/public/verify?token=" . $token;

            $mail->Body = "Click to confirm your account on ChatOnAir: <a href='$link'>$link</a>";

            $mail->send();
        } catch (Exception $e) {
            // Можно логировать ошибку
        }
    }
}
