<?php
require_once __DIR__ . '/config/database.php';
require_once __DIR__ . '/includes/auth.php';
requireLogin();

$id = isset($_GET['id']) ? intval($_GET['id']) : 0;
$errorMessage = '';
$title = '';
$content = '';
$author = '';

if ($id <= 0) {
    header('Location: index.php?msg=' . urlencode('Invalid post ID.') . '&type=danger');
    exit;
}

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $title = trim($_POST['title'] ?? '');
    $content = trim($_POST['content'] ?? '');
    $author = trim($_POST['author'] ?? '');

    if ($title === '' || $content === '' || $author === '') {
        $errorMessage = 'All fields are required to update the post.';
    } else {
        $stmt = $mysqli->prepare("UPDATE posts SET title = ?, content = ?, author = ? WHERE id = ?");
        $stmt->bind_param('sssi', $title, $content, $author, $id);

        if ($stmt->execute()) {
            $stmt->close();
            header('Location: index.php?msg=' . urlencode('Post updated successfully.') . '&type=success');
            exit;
        }

        $errorMessage = 'Unable to update post. Please try again.';
        $stmt->close();
    }
} else {
    $stmt = $mysqli->prepare("SELECT title, content, author FROM posts WHERE id = ? LIMIT 1");
    $stmt->bind_param('i', $id);
    $stmt->execute();
    $stmt->bind_result($title, $content, $author);

    if (!$stmt->fetch()) {
        $stmt->close();
        header('Location: index.php?msg=' . urlencode('Post not found.') . '&type=danger');
        exit;
    }

    $stmt->close();
}
?>

<?php include __DIR__ . '/includes/header.php'; ?>

<main class="container mt-4">
    <div class="page-header d-flex flex-column flex-md-row justify-content-between align-items-start align-items-md-center gap-3 mb-4">
        <div>
            <h1 class="display-6 mb-2">Edit Post</h1>
            <p class="text-muted mb-0">Update the blog post details below with a fresh title, author, or content update.</p>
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
                    <button type="submit" class="btn btn-primary">Update Post</button>
                    <a href="index.php" class="btn btn-secondary needs-loading">Cancel</a>
                </div>
            </form>
        </div>
    </div>
</main>

<?php include __DIR__ . '/includes/footer.php'; ?>
