<?php
require_once __DIR__ . '/app/auth.php';
require_once __DIR__ . '/views/header.php';
?>

<main>
    <?php if (empty($_SESSION['user_id'])): ?>
        <p>Войдите или зарегистрируйтесь, чтобы управлять заметками.</p>
    <?php else: ?>
        <p>Вы успешно вошли в систему!</p>
    <?php endif; ?>
</main>

<?php
require_once __DIR__ . '/views/login.php';
require_once __DIR__ . '/views/footer.php';
?>
