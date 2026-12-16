<!DOCTYPE html>
<html lang="ru">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Заметки</title>
    <link rel="stylesheet" href="assets/css/style.css">
</head>
<body>

<header class="header">
    <div class="logo">Мои заметки</div>
    <nav>
        <?php if (empty($_SESSION['user_id'])): ?>
            <button type="button" data-open-modal="login">Войти</button>
            <button type="button" data-open-modal="register">Регистрация</button>
        <?php else: ?>
            <span><?= htmlspecialchars($_SESSION['email']) ?></span>
            <a href="?logout=1">Выйти</a>
        <?php endif; ?>
    </nav>
</header>
