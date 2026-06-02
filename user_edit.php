<?php
require_once __DIR__ . '/config/database.php';
require_once __DIR__ . '/includes/auth.php';
requireAdmin();

$id = isset($_GET['id']) ? intval($_GET['id']) : 0;
if ($id <= 0) {
    header('Location: users.php?msg=' . urlencode('Invalid user ID.') . '&type=danger');
    exit;
}

$errorMessage = '';
$username = '';
$email = '';
$role = 'user';

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $username = trim($_POST['username'] ?? '');
    $email = trim($_POST['email'] ?? '');
    $password = $_POST['password'] ?? '';
    $role = $_POST['role'] ?? 'user';

    if ($username === '' || $email === '') {
        $errorMessage = 'Username and email are required.';
    } elseif (!filter_var($email, FILTER_VALIDATE_EMAIL)) {
        $errorMessage = 'Please enter a valid email address.';
    } else {
        if ($password !== '') {
            $hashed = password_hash($password, PASSWORD_DEFAULT);
            $stmt = $mysqli->prepare('UPDATE users SET username = ?, email = ?, password = ?, role = ? WHERE id = ?');
            $stmt->bind_param('ssssi', $username, $email, $hashed, $role, $id);
        } else {
            $stmt = $mysqli->prepare('UPDATE users SET username = ?, email = ?, role = ? WHERE id = ?');
            $stmt->bind_param('sssi', $username, $email, $role, $id);
        }

        if ($stmt->execute()) {
            $stmt->close();
            header('Location: users.php?msg=' . urlencode('User updated successfully.') . '&type=success');
            exit;
        }

        $errorMessage = 'Unable to update user.';
        $stmt->close();
    }
} else {
    $stmt = $mysqli->prepare('SELECT username, email, role FROM users WHERE id = ? LIMIT 1');
    $stmt->bind_param('i', $id);
    $stmt->execute();
    $stmt->bind_result($username, $email, $role);

    if (!$stmt->fetch()) {
        $stmt->close();
        header('Location: users.php?msg=' . urlencode('User not found.') . '&type=danger');
        exit;
    }

    $stmt->close();
}
?>

<?php include __DIR__ . '/includes/header.php'; ?>

<div class="container mt-4">
    <div class="d-flex justify-content-between align-items-center mb-3">
        <div>
            <h1 class="mb-0">Edit User</h1>
            <p class="text-muted">Update user information below.</p>
        </div>
        <a href="users.php" class="btn btn-outline-secondary">Back to Users</a>
    </div>

    <?php if ($errorMessage): ?>
        <div class="alert alert-danger alert-dismissible fade show" role="alert">
            <?php echo htmlspecialchars($errorMessage); ?>
            <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Close"></button>
        </div>
    <?php endif; ?>

    <div class="card shadow-sm">
        <div class="card-body">
            <form method="post" novalidate>
                <div class="mb-3">
                    <label for="username" class="form-label">Username</label>
                    <input type="text" name="username" id="username" class="form-control" value="<?php echo htmlspecialchars($username); ?>" required>
                </div>
                <div class="mb-3">
                    <label for="email" class="form-label">Email</label>
                    <input type="email" name="email" id="email" class="form-control" value="<?php echo htmlspecialchars($email); ?>" required>
                </div>
                <div class="mb-3">
                    <label for="password" class="form-label">New Password (leave blank to keep current)</label>
                    <input type="password" name="password" id="password" class="form-control">
                </div>
                <div class="mb-3">
                    <label for="role" class="form-label">Role</label>
                    <select name="role" id="role" class="form-select">
                        <option value="user" <?php echo $role === 'user' ? 'selected' : ''; ?>>User</option>
                        <option value="admin" <?php echo $role === 'admin' ? 'selected' : ''; ?>>Admin</option>
                    </select>
                </div>
                <button type="submit" class="btn btn-primary">Update User</button>
            </form>
        </div>
    </div>
</div>

<?php include __DIR__ . '/includes/footer.php'; ?>
