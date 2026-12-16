<?php

$activeTab = '';
if (isset($errors['login_email']) || isset($errors['login_password'])) {
    $activeTab = 'login';
} elseif (isset($errors['reg_email']) || isset($errors['reg_password']) || isset($errors['reg_repeat_password'])) {
    $activeTab = 'register';
}
?>

<dialog id="auth-modal" data-active-tab="<?= $activeTab ?>">
    <div class="modal-header">
        <button type="button" data-tab-btn="login">Вход</button>
        <button type="button" data-tab-btn="register">Регистрация</button>
        <button type="button" id="close-modal">✕</button>
    </div>

    <!-- Форма входа -->
    <form method="POST" action="index.php" data-tab-content="login">
        <input type="hidden" name="action" value="login">
        
        <div class="field">
            <input type="email" name="email" placeholder="Email" value="<?= htmlspecialchars($_POST['email'] ?? '') ?>">
            <?php if (!empty($errors['login_email'])): ?>
                <div class="error"><?= $errors['login_email'] ?></div>
            <?php endif; ?>
        </div>

        <div class="field">
            <input type="password" name="password" placeholder="Пароль">
            <?php if (!empty($errors['login_password'])): ?>
                <div class="error"><?= $errors['login_password'] ?></div>
            <?php endif; ?>
        </div>

        <button type="submit">Войти</button>
    </form>

    <!-- Форма регистрации -->
    <form method="POST" action="index.php" data-tab-content="register" hidden>
        <input type="hidden" name="action" value="register">
        
        <div class="field">
            <input type="email" name="email" placeholder="Email" value="<?= htmlspecialchars($_POST['email'] ?? '') ?>">
            <?php if (!empty($errors['reg_email'])): ?>
                <div class="error"><?= $errors['reg_email'] ?></div>
            <?php endif; ?>
        </div>

        <div class="field">
            <input type="password" name="password" placeholder="Пароль (от 6 символов)">
            <?php if (!empty($errors['reg_password'])): ?>
                <div class="error"><?= $errors['reg_password'] ?></div>
            <?php endif; ?>
        </div>

        <div class="field">
            <input type="password" name="repeat_password" placeholder="Повторите пароль">
            <?php if (!empty($errors['reg_repeat_password'])): ?>
                <div class="error"><?= $errors['reg_repeat_password'] ?></div>
            <?php endif; ?>
        </div>

        <button type="submit">Зарегистрироваться</button>
    </form>
</dialog>
