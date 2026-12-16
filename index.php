<?php
require_once __DIR__ . '/app/auth.php';
require_once __DIR__ . '/app/notes.php';
require_once __DIR__ . '/views/header.php';
?>

<main>
    <?php if (!empty($successMessage)): ?>
        <div class="success-banner"><?= $successMessage ?></div>
    <?php endif; ?>

    <?php if (!empty($errors['verify'])): ?>
        <div class="error-banner"><?= $errors['verify'] ?></div>
    <?php endif; ?>

    <?php if (empty($_SESSION['user_id'])): ?>
        <p>Войдите или зарегистрируйтесь, чтобы управлять заметками.</p>
    <?php else: ?>
        <?php require_once __DIR__ . '/views/notes.php'; ?>
    <?php endif; ?>
</main>

<?php
require_once __DIR__ . '/views/login.php';
require_once __DIR__ . '/views/footer.php';
?>
