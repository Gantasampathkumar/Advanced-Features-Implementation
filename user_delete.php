<?php
require_once __DIR__ . '/config/database.php';
require_once __DIR__ . '/includes/auth.php';
requireAdmin();

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $id = isset($_POST['id']) ? intval($_POST['id']) : 0;

    if ($id > 0) {
        $stmt = $mysqli->prepare('DELETE FROM users WHERE id = ?');
        $stmt->bind_param('i', $id);

        if ($stmt->execute()) {
            $stmt->close();
            header('Location: users.php?msg=' . urlencode('User deleted successfully.') . '&type=success');
            exit;
        }

        $stmt->close();
    }
}

header('Location: users.php?msg=' . urlencode('Unable to delete user.') . '&type=danger');
exit;
?>
