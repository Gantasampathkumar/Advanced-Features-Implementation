<?php
require_once __DIR__ . '/config/database.php';
require_once __DIR__ . '/includes/auth.php';
requireLogin();

$title = '';
$content = '';
$author = '';
$errorMessage = '';

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $title = trim($_POST['title'] ?? '');
    $content = trim($_POST['content'] ?? '');
    $author = trim($_POST['author'] ?? '');

    if ($title === '' || $content === '' || $author === '') {
        $errorMessage = 'All fields are required. Please fill out title, content, and author.';
    } else {
        $stmt = $mysqli->prepare("INSERT INTO posts (title, content, author, created_at) VALUES (?, ?, ?, NOW())");
        $stmt->bind_param('sss', $title, $content, $author);

        if ($stmt->execute()) {
            $stmt->close();
            header('Location: index.php?msg=' . urlencode('Post created successfully.') . '&type=success');
            exit;
        }

        $errorMessage = 'Unable to create post. Please try again later.';
        $stmt->close();
    }
}
?>

<?php include __DIR__ . '/includes/header.php'; ?>

<main class="container mt-4">
    <div class="page-header d-flex flex-column flex-md-row justify-content-between align-items-start align-items-md-center gap-3 mb-4">
        <div>
            <h1 class="display-6 mb-2">Create New Post</h1>
            <p class="text-muted mb-0">Use the form below to add a fresh blog post to your dashboard.</p>
        </div>
        <a href="index.php" class="btn btn-outline-secondary needs-loading">Back to Dashboard</a>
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
                    <label for="title" class="form-label">Title</label>
                    <input type="text" name="title" id="title" class="form-control" value="<?php echo htmlspecialchars($title); ?>" required>
                </div>
                <div class="mb-3">
                    <label for="content" class="form-label">Content</label>
                    <textarea name="content" id="content" class="form-control" rows="6" required><?php echo htmlspecialchars($content); ?></textarea>
                </div>
                <div class="mb-3">
                    <label for="author" class="form-label">Author</label>
                    <input type="text" name="author" id="author" class="form-control" value="<?php echo htmlspecialchars($author); ?>" required>
                </div>
                <div class="d-flex flex-wrap gap-2">
                    <button type="submit" class="btn btn-primary">Save Post</button>
                    <a href="index.php" class="btn btn-secondary needs-loading">Cancel</a>
                </div>
            </form>
        </div>
    </div>
</main>

<?php include __DIR__ . '/includes/footer.php'; ?>
