<?php
require_once __DIR__ . '/config/database.php';
require_once __DIR__ . '/includes/auth.php';
requireLogin();

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $id = isset($_POST['id']) ? intval($_POST['id']) : 0;

    if ($id > 0) {
        $stmt = $mysqli->prepare("DELETE FROM posts WHERE id = ?");
        $stmt->bind_param('i', $id);

        if ($stmt->execute()) {
            $stmt->close();
            header('Location: index.php?msg=' . urlencode('Post deleted successfully.') . '&type=success');
            exit;
        }

        $stmt->close();
    }
}

header('Location: index.php?msg=' . urlencode('Unable to delete post.') . '&type=danger');
exit;
