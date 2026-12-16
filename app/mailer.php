<?php

function sendVerificationEmail(string $email, string $token): bool
{
    $verifyLink = 'http://' . $_SERVER['HTTP_HOST'] . '/PHP/Notes/index.php?verify_token=' . urlencode($token);

    $subject = 'Подтверждение регистрации';
    $message = "Здравствуйте!\n\nДля активации аккаунта перейдите по ссылке:\n" . $verifyLink;
    $headers = "From: no-reply@localhost\r\n" .
               "Content-Type: text/plain; charset=utf-8\r\n";

    return mail($email, $subject, $message, $headers);
}
