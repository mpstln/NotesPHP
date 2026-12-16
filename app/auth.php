<?php
require_once __DIR__ . '/../config/db.php';
require_once __DIR__ . '/mailer.php';

$errors = [];

// Валидация почты
if (!empty($_GET['verify_token'])) {
    $token = $_GET['verify_token'];
    $stmt = $conn->prepare("SELECT id, email FROM users WHERE verification_token = ? AND is_verified = 0");
    $stmt->bind_param("s", $token);
    $stmt->execute();
    $result = $stmt->get_result();

    if ($user = $result->fetch_assoc()) {
        $update = $conn->prepare("UPDATE users SET is_verified = 1, verification_token = NULL WHERE id = ?");
        $update->bind_param("i", $user['id']);
        $update->execute();

        $_SESSION['flash_success'] = 'Email успешно подтверждён! Теперь вы можете войти.';
    } else {
        $_SESSION['flash_error'] = 'Недействительная или устаревшая ссылка подтверждения.';
    }
    
    header("Location: /PHP/Notes/");
    exit();
}

// Забираем одноразовые уведомления из сессии
if (!empty($_SESSION['flash_success'])) {
    $successMessage = $_SESSION['flash_success'];
    unset($_SESSION['flash_success']);
}
if (!empty($_SESSION['flash_error'])) {
    $errors['verify'] = $_SESSION['flash_error'];
    unset($_SESSION['flash_error']);
}

// Выход из аккаунта
if (isset($_GET['logout'])) {
    session_unset();
    session_destroy();
    header("Location: /PHP/Notes/");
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
                if (password_verify($password, $user['password_hash']) && $user['is_verified'] == 1) {
                    $_SESSION['user_id'] = $user['id'];
                    $_SESSION['email'] = $user['email'];
                    header("Location: /PHP/Notes/");
                    exit();
                } 
                if ($user['is_verified'] == 0) {
                    $errors['login_password'] = 'Ваш аккаунт не подтвержден. Пожалуйста, проверьте вашу почту.';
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
        $token = bin2hex(random_bytes(32));

        // Регистрация пользователя
        if (empty($errors)){
            $stmt = $conn->prepare("INSERT INTO users (email, password_hash, verification_token) VALUES (?, ?, ?)");
            $stmt->bind_param("sss", $email, $password, $token);
            try {
                $stmt->execute();
                if (sendVerificationEmail($email, $token)) {
                    $successMessage = 'Письмо со ссылкой для подтверждения отправлено на ' . htmlspecialchars($email);
                } else {
                    $errors['reg_email'] = 'Аккаунт создан, но не удалось отправить письмо. Проверьте настройки sendmail.';
                }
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