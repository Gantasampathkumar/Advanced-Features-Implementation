<?php
require_once __DIR__ . '/config/database.php';
require_once __DIR__ . '/includes/auth.php';

if (isLoggedIn()) {
    header('Location: index.php');
    exit;
}

$usernameOrEmail = '';
$errorMessage = '';

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $usernameOrEmail = trim($_POST['username_or_email'] ?? '');
    $password = $_POST['password'] ?? '';

    if ($usernameOrEmail === '' || $password === '') {
        $errorMessage = 'Please enter your username/email and password.';
    } else {
        $stmt = $mysqli->prepare('SELECT id, username, email, password, role FROM users WHERE username = ? OR email = ? LIMIT 1');
        $stmt->bind_param('ss', $usernameOrEmail, $usernameOrEmail);
        $stmt->execute();
        $stmt->bind_result($userId, $username, $email, $passwordHash, $userRole);

        if ($stmt->fetch() && password_verify($password, $passwordHash)) {
            $_SESSION['user_id'] = $userId;
            $_SESSION['user_name'] = $username;
            $_SESSION['user_email'] = $email;
            $_SESSION['user_role'] = $userRole;
            $stmt->close();
            header('Location: index.php');
            exit;
        }

        $stmt->close();
        $errorMessage = 'Invalid login credentials. Please check and try again.';
    }
}

$alertMessage = '';
if (isset($_GET['msg']) && $_GET['msg'] !== '') {
    $alertMessage = htmlspecialchars($_GET['msg']);
}
?>

<?php include __DIR__ . '/includes/header.php'; ?>

<div class="container mt-4">
    <div class="d-flex justify-content-between align-items-center mb-3">
        <div>
            <h1 class="mb-0">Login</h1>
            <p class="text-muted">Sign in to access your blog dashboard.</p>
        </div>
        <a href="register.php" class="btn btn-outline-secondary">Register</a>
    </div>

    <?php if ($alertMessage): ?>
        <div class="alert alert-success alert-dismissible fade show" role="alert">
            <?php echo $alertMessage; ?>
            <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Close"></button>
        </div>
    <?php endif; ?>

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
                    <label for="username_or_email" class="form-label">Username or Email</label>
                    <input type="text" name="username_or_email" id="username_or_email" class="form-control" value="<?php echo htmlspecialchars($usernameOrEmail); ?>" required>
                </div>
                <div class="mb-3">
                    <label for="password" class="form-label">Password</label>
                    <input type="password" name="password" id="password" class="form-control" required>
                </div>
                <button type="submit" class="btn btn-primary">Login</button>
            </form>
        </div>
    </div>
</div>

<?php include __DIR__ . '/includes/footer.php'; ?>
