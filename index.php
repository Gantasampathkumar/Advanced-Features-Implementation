<?php
require_once __DIR__ . '/config/database.php';
require_once __DIR__ . '/includes/auth.php';
requireLogin();

$alertMessage = '';
$alertType = 'success';

if (isset($_GET['msg']) && $_GET['msg'] !== '') {
    $alertMessage = htmlspecialchars($_GET['msg']);
    $alertType = isset($_GET['type']) && $_GET['type'] === 'danger' ? 'danger' : 'success';
}

$query = "SELECT * FROM posts ORDER BY created_at DESC";
$result = $mysqli->query($query);
?>

<?php include __DIR__ . '/includes/header.php'; ?>

<div class="container mt-4">
    <div class="d-flex flex-column flex-md-row justify-content-between align-items-start align-items-md-center mb-3">
        <div>
            <h1 class="mb-2">Blog Management Dashboard</h1>
            <p class="text-muted">Manage your blog posts with create, read, update, and delete actions.</p>
        </div>
        <a href="create.php" class="btn btn-primary mb-2">Add New Post</a>
    </div>

    <?php if ($alertMessage): ?>
        <div class="alert alert-<?php echo $alertType; ?> alert-dismissible fade show" role="alert">
            <?php echo $alertMessage; ?>
            <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Close"></button>
        </div>
    <?php endif; ?>

    <div class="card shadow-sm">
        <div class="card-body">
            <h5 class="card-title mb-3">All Posts</h5>
            <div class="table-responsive">
                <table class="table table-hover align-middle">
                    <thead class="table-light">
                        <tr>
                            <th>ID</th>
                            <th>Title</th>
                            <th>Content</th>
                            <th>Author</th>
                            <th>Created Date</th>
                            <th>Actions</th>
                        </tr>
                    </thead>
                    <tbody>
                        <?php if ($result && $result->num_rows > 0): ?>
                            <?php while ($row = $result->fetch_assoc()): ?>
                                <tr>
                                    <td><?php echo $row['id']; ?></td>
                                    <td><?php echo htmlspecialchars($row['title']); ?></td>
                                    <td><?php echo nl2br(htmlspecialchars(substr($row['content'], 0, 120))); ?><?php echo strlen($row['content']) > 120 ? '...' : ''; ?></td>
                                    <td><?php echo htmlspecialchars($row['author']); ?></td>
                                    <td><?php echo htmlspecialchars($row['created_at']); ?></td>
                                    <td>
                                        <a href="edit.php?id=<?php echo $row['id']; ?>" class="btn btn-sm btn-outline-secondary me-1">Edit</a>
                                        <form method="post" action="delete.php" class="d-inline delete-form">
                                            <input type="hidden" name="id" value="<?php echo $row['id']; ?>">
                                            <button type="submit" class="btn btn-sm btn-outline-danger">Delete</button>
                                        </form>
                                    </td>
                                </tr>
                            <?php endwhile; ?>
                        <?php else: ?>
                            <tr>
                                <td colspan="6" class="text-center text-muted">No posts found. Add a new post to get started.</td>
                            </tr>
                        <?php endif; ?>
                    </tbody>
                </table>
            </div>
        </div>
    </div>
</div>

<?php include __DIR__ . '/includes/footer.php'; ?>
