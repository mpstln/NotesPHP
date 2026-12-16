<?php
require_once __DIR__ . '/../config/db.php';

$errors = [];

// Выход из аккаунта
if (isset($_GET['logout'])) {
    session_unset();
    session_destroy();
    header("Location: /Notes/");
    exit();
}

if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_POST['action'])) {

    // Обработка формы входа
    if ($_POST['action'] === 'login'){
        $email = trim($_POST['email']);
        $password = $_POST['password'];

        // Валидация данных
        if ($email === '') {
            $errors['login_email'] = 'Введите email';
        } elseif (!filter_var($email, FILTER_VALIDATE_EMAIL)) {
            $errors['login_email'] = 'Неверный формат email';
        }

        if ($password === '') {
            $errors['login_password'] = 'Введите пароль';
        } elseif (strlen($password) < 6) {
            $errors['login_password'] = 'Пароль должен быть не менее 6 символов';
        }

        if (empty($errors)){
            $stmt = $conn->prepare("SELECT * FROM users WHERE email = ?");
            $stmt->bind_param("s", $email);
            try {
                $stmt->execute();
            } catch (Exception $e) {
                $errors['login_password'] = 'Неверный email или пароль';
            }
            $result = $stmt->get_result();

            if ($result->num_rows > 0){
                $user = $result->fetch_assoc();
                if (password_verify($password, $user['password_hash'])){
                    $_SESSION['user_id'] = $user['id'];
                    $_SESSION['email'] = $user['email'];
                    header("Location: /Notes/");
                    exit();
                } else {
                $errors['login_password'] = 'Неверный email или пароль';
                }
            } else {
                $errors['login_password'] = 'Неверный email или пароль';
            }
        }
    }

    else if ($_POST['action'] === 'register'){
        $email = trim($_POST['email']);
        $password = $_POST['password'];
        $repeat_password = $_POST['repeat_password'];

        // Валидация данных
        if ($email === '') {
            $errors['reg_email'] = 'Введите email';
        } elseif (!filter_var($email, FILTER_VALIDATE_EMAIL)) {
            $errors['reg_email'] = 'Неверный формат email';
        }

        if ($password === '') {
            $errors['reg_password'] = 'Введите пароль';
        } elseif (strlen($password) < 6) {
            $errors['reg_password'] = 'Пароль должен быть не менее 6 символов';
        }

        if ($password !== $repeat_password) {
            $errors['reg_repeat_password'] = 'Пароли не совпадают';
        }


        $password = password_hash($password, PASSWORD_DEFAULT);

        // Регистрация пользователя
        if (empty($errors)){
            $stmt = $conn->prepare("INSERT INTO users (email, password_hash) VALUES (?, ?)");
            $stmt->bind_param("ss", $email, $password);
            try {
                $stmt->execute();
                $_SESSION['user_id'] = $conn->insert_id;
                $_SESSION['email'] = $email;
                header("Location: /Notes/");
                exit();
            } catch (Exception $e) {
                if ($e->getCode() === 1062) {
                        $errors['reg_email'] = 'Этот email уже зарегистрирован';
                } else {
                    $errors['reg_email'] = 'Ошибка сервера при регистрации';
                }
            }
        }
    }
}
?>