<?php

$notes = [];

if (!empty($_SESSION['user_id'])) {
    $userId = (int)$_SESSION['user_id'];

    // Добавление заметки
    if ($_SERVER['REQUEST_METHOD'] === 'POST' && ($_POST['action'] ?? '') === 'add_note') {
        $content = trim($_POST['content'] ?? '');
        if ($content !== '') {
            $stmt = $conn->prepare("INSERT INTO notes (user_id, content) VALUES (?, ?)");
            $stmt->bind_param("is", $userId, $content);
            $stmt->execute();
        }
        header("Location: /PHP/Notes/");
        exit();
    }

    // Удаление заметки
    if (isset($_GET['delete_note'])) {
        $noteId = (int)$_GET['delete_note'];
        $stmt = $conn->prepare("DELETE FROM notes WHERE id = ? AND user_id = ?");
        $stmt->bind_param("ii", $noteId, $userId);
        $stmt->execute();
        header("Location: /PHP/Notes/");
        exit();
    }

    // Получение всех заметок пользователя
    $stmt = $conn->prepare("SELECT id, content, created_at FROM notes WHERE user_id = ? ORDER BY created_at DESC");
    $stmt->bind_param("i", $userId);
    $stmt->execute();
    $notes = $stmt->get_result()->fetch_all(MYSQLI_ASSOC);
}
