<section class="notes-container">
    <!-- Форма добавления -->
    <form method="POST" action="index.php" class="add-note-form">
        <input type="hidden" name="action" value="add_note">
        <textarea name="content" rows="3" placeholder="Напишите заметку..." required></textarea>
        <button type="submit">Сохранить</button>
    </form>

    <!-- Список заметок -->
    <?php if (empty($notes)): ?>
        <p class="empty-notes">Заметок пока нет.</p>
    <?php else: ?>
        <div class="notes-list">
            <?php foreach ($notes as $note): ?>
                <div class="note-card">
                    <div class="note-meta">
                        <span><?= date('d.m.Y H:i', strtotime($note['created_at'])) ?></span>
                        <a href="?delete_note=<?= $note['id'] ?>" class="delete-link">Удалить</a>
                    </div>
                    <p class="note-text"><?= nl2br(htmlspecialchars($note['content'])) ?></p>
                </div>
            <?php endforeach; ?>
        </div>
    <?php endif; ?>
</section>
