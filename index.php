<?php
require_once __DIR__ . '/config/database.php';
require_once __DIR__ . '/includes/auth.php';
requireLogin();

$search = trim($_GET['search'] ?? '');
$page = isset($_GET['page']) ? intval($_GET['page']) : 1;
$page = $page > 0 ? $page : 1;

$allowedPerPage = [5, 10, 25];
$perPage = isset($_GET['per_page']) ? intval($_GET['per_page']) : 5;
$perPage = in_array($perPage, $allowedPerPage, true) ? $perPage : 5;

$allowedSorts = ['newest', 'oldest', 'author_a_z', 'author_z_a'];
$sort = $_GET['sort'] ?? 'newest';
$sort = in_array($sort, $allowedSorts, true) ? $sort : 'newest';

$limit = $perPage;
$offset = 0;
$searchClause = '';
$searchTerm = '';

if ($search !== '') {
    $searchClause = ' WHERE title LIKE ? OR content LIKE ? OR author LIKE ?';
    $searchTerm = '%' . $search . '%';
}

$orderClause = ' ORDER BY created_at DESC';
if ($sort === 'oldest') {
    $orderClause = ' ORDER BY created_at ASC';
} elseif ($sort === 'author_a_z') {
    $orderClause = ' ORDER BY author ASC';
} elseif ($sort === 'author_z_a') {
    $orderClause = ' ORDER BY author DESC';
}

$totalPosts = 0;
if ($search !== '') {
    $countStmt = $mysqli->prepare("SELECT COUNT(*) FROM posts" . $searchClause);
    $countStmt->bind_param('sss', $searchTerm, $searchTerm, $searchTerm);
} else {
    $countStmt = $mysqli->prepare('SELECT COUNT(*) FROM posts');
}
$countStmt->execute();
$countStmt->bind_result($totalPosts);
$countStmt->fetch();
$countStmt->close();

$totalPages = max(1, (int)ceil($totalPosts / $limit));
if ($page > $totalPages) {
    $page = $totalPages;
}
$offset = ($page - 1) * $limit;

$posts = [];
if ($totalPosts > 0) {
        if ($search !== '') {
            $stmt = $mysqli->prepare("SELECT id, title, content, author, created_at FROM posts" . $searchClause . $orderClause . " LIMIT ? OFFSET ?");
            $stmt->bind_param('sssii', $searchTerm, $searchTerm, $searchTerm, $limit, $offset);
        } else {
            $stmt = $mysqli->prepare('SELECT id, title, content, author, created_at FROM posts' . $orderClause . ' LIMIT ? OFFSET ?');
            $stmt->bind_param('ii', $limit, $offset);
        }
        $stmt->execute();
        $result = $stmt->get_result();
        while ($row = $result->fetch_assoc()) {
            $posts[] = $row;
        }
        $stmt->close();
    }

$dashboardResult = $mysqli->query('SELECT COUNT(*) AS total_posts, COUNT(DISTINCT author) AS total_authors, MAX(created_at) AS latest_post, SUM(created_at >= CURDATE()) AS posts_today FROM posts');
$dashboard = $dashboardResult ? $dashboardResult->fetch_assoc() : [];
$totalPostsAll = (int)($dashboard['total_posts'] ?? 0);
$totalAuthors = (int)($dashboard['total_authors'] ?? 0);
$latestPost = $dashboard['latest_post'] ?? null;
$postsToday = (int)($dashboard['posts_today'] ?? 0);

$topAuthorsResult = $mysqli->query('SELECT author, COUNT(*) AS post_count FROM posts GROUP BY author ORDER BY post_count DESC LIMIT 5');
$topAuthors = $topAuthorsResult ? $topAuthorsResult->fetch_all(MYSQLI_ASSOC) : [];
$recentDaysResult = $mysqli->query("SELECT DATE(created_at) AS publish_date, COUNT(*) AS count FROM posts WHERE created_at >= DATE_SUB(CURDATE(), INTERVAL 6 DAY) GROUP BY DATE(created_at) ORDER BY publish_date ASC");
$recentDays = $recentDaysResult ? $recentDaysResult->fetch_all(MYSQLI_ASSOC) : [];
function buildPageUrl(int $page, string $search): string
{
    $query = ['page' => $page];

    if ($search !== '') {
        $query['search'] = $search;
    }

    global $sort, $perPage;
    $query['sort'] = $sort;
    $query['per_page'] = $perPage;

    return '?' . http_build_query($query);
}

function highlightSearchTerm(string $text, string $search): string
{
    $escaped = htmlspecialchars($text);
    if ($search === '') {
        return $escaped;
    }

    $keywords = array_filter(preg_split('/\s+/', $search));
    foreach ($keywords as $keyword) {
        $keyword = preg_quote($keyword, '/');
        $escaped = preg_replace('/(' . $keyword . ')/i', '<mark class="mark-highlight">$1</mark>', $escaped);
    }

    return $escaped;
}
?>

<?php include __DIR__ . '/includes/header.php'; ?>

<main class="container mt-4">
    <?php if (isset($_GET['msg']) && $_GET['msg'] !== ''): ?>
        <div class="alert alert-<?php echo htmlspecialchars($_GET['type'] === 'danger' ? 'danger' : 'success'); ?> alert-dismissible fade show" role="alert">
            <?php echo htmlspecialchars($_GET['msg']); ?>
            <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Close"></button>
        </div>
    <?php endif; ?>

    <div class="dashboard-header p-4 rounded-4 shadow-sm mb-4">
        <div class="row align-items-center">
            <div class="col-md-8">
                <h1 class="display-6 mb-2">Blog Management Dashboard</h1>
                <p class="lead text-secondary mb-0">Search posts, review analytics, and manage your blog content in one place.</p>
            </div>
            <div class="col-md-4 text-md-end mt-3 mt-md-0">
                <a href="create.php" class="btn btn-lg btn-primary needs-loading">
                    <i class="bi bi-plus-lg me-2"></i>Add New Post
                </a>
            </div>
        </div>
    </div>

    <div class="row gx-3 gy-3 mb-4">
        <div class="col-sm-6 col-xl-3">
            <div class="card stats-card shadow-sm h-100">
                <div class="card-body">
                    <p class="text-uppercase text-muted small mb-1">Total Posts</p>
                    <h2 class="card-title mb-0"><?php echo number_format($totalPostsAll); ?></h2>
                </div>
            </div>
        </div>
        <div class="col-sm-6 col-xl-3">
            <div class="card stats-card shadow-sm h-100">
                <div class="card-body">
                    <p class="text-uppercase text-muted small mb-1">Total Authors</p>
                    <h2 class="card-title mb-0"><?php echo number_format($totalAuthors); ?></h2>
                </div>
            </div>
        </div>
        <div class="col-sm-6 col-xl-3">
            <div class="card stats-card shadow-sm h-100">
                <div class="card-body">
                    <p class="text-uppercase text-muted small mb-1">Latest Post Date</p>
                    <h2 class="card-title mb-0"><?php echo $latestPost ? htmlspecialchars(date('M d, Y', strtotime($latestPost))) : 'No posts'; ?></h2>
                </div>
            </div>
        </div>
        <div class="col-sm-6 col-xl-3">
            <div class="card stats-card shadow-sm h-100">
                <div class="card-body">
                    <p class="text-uppercase text-muted small mb-1">Posts Added Today</p>
                    <h2 class="card-title mb-0"><?php echo number_format($postsToday); ?></h2>
                </div>
            </div>
        </div>
    </div>

    <div class="row gx-3 gy-3 mb-4">
        <div class="col-lg-6">
            <div class="card chart-card shadow-sm h-100">
                <div class="card-body">
                    <div class="d-flex justify-content-between align-items-center mb-3">
                        <div>
                            <h5 class="mb-0">Top Authors</h5>
                            <p class="text-muted small mb-0">Posts by author (top 5)</p>
                        </div>
                    </div>
                    <canvas id="authorChart" height="260"></canvas>
                </div>
            </div>
        </div>
        <div class="col-lg-6">
            <div class="card chart-card shadow-sm h-100">
                <div class="card-body">
                    <div class="d-flex justify-content-between align-items-center mb-3">
                        <div>
                            <h5 class="mb-0">Recent Activity</h5>
                            <p class="text-muted small mb-0">Posts created in the last 7 days</p>
                        </div>
                    </div>
                    <canvas id="recentChart" height="260"></canvas>
                </div>
            </div>
        </div>
    </div>

    <div class="card shadow-sm mb-4">
        <div class="card-body">
            <div class="row align-items-center gy-3">
                <div class="col-md-8">
                    <h5 class="mb-2">Search Posts</h5>
                    <p class="text-muted mb-0">Enter a title, author, or content keyword to filter the post listing.</p>
                </div>
                <div class="col-md-4 text-md-end">
                    <span class="badge bg-primary">Showing <?php echo $totalPosts > 0 ? $totalPosts : 0; ?> result<?php echo $totalPosts === 1 ? '' : 's'; ?></span>
                </div>
            </div>

            <form class="row g-2 align-items-center mt-3 search-form" method="get" action="">
                <div class="col-12 col-md-5">
                    <div class="input-group search-input-group">
                        <span class="input-group-text"><i class="bi bi-search"></i></span>
                        <input type="search" name="search" class="form-control search-input" placeholder="Search posts by title, content, or author" value="<?php echo htmlspecialchars($search); ?>" aria-label="Search posts">
                        <?php if ($search !== ''): ?>
                            <button type="button" class="btn btn-outline-secondary clear-search" data-bs-toggle="tooltip" title="Clear search">
                                <i class="bi bi-x-lg"></i>
                            </button>
                        <?php endif; ?>
                    </div>
                </div>
                <div class="col-6 col-md-2">
                    <select name="per_page" class="form-select form-select-lg">
                        <option value="5" <?php echo $perPage === 5 ? 'selected' : ''; ?>>5 per page</option>
                        <option value="10" <?php echo $perPage === 10 ? 'selected' : ''; ?>>10 per page</option>
                        <option value="25" <?php echo $perPage === 25 ? 'selected' : ''; ?>>25 per page</option>
                    </select>
                </div>
                <div class="col-6 col-md-3">
                    <select name="sort" class="form-select form-select-lg">
                        <option value="newest" <?php echo $sort === 'newest' ? 'selected' : ''; ?>>Newest first</option>
                        <option value="oldest" <?php echo $sort === 'oldest' ? 'selected' : ''; ?>>Oldest first</option>
                        <option value="author_a_z" <?php echo $sort === 'author_a_z' ? 'selected' : ''; ?>>Author A-Z</option>
                        <option value="author_z_a" <?php echo $sort === 'author_z_a' ? 'selected' : ''; ?>>Author Z-A</option>
                    </select>
                </div>
                <div class="col-12 col-md-2 text-md-end">
                    <button type="submit" class="btn btn-primary needs-loading" data-bs-toggle="tooltip" title="Run search">
                        <i class="bi bi-search me-1"></i> Search
                    </button>
                </div>
            </form>
        </div>
    </div>

    <?php if ($search !== '' && $totalPosts === 0): ?>
        <div class="alert alert-warning alert-dismissible fade show" role="alert">
            <strong>No matching posts found.</strong> Try a different keyword or clear the search.
            <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Close"></button>
        </div>
    <?php endif; ?>

    <?php if ($totalPosts === 0): ?>
        <div class="card empty-state-card text-center py-5 shadow-sm">
            <div class="card-body">
                <div class="mb-3 display-4">📭</div>
                <h3 class="mb-2">No posts available</h3>
                <p class="text-muted mb-4">Your blog collection is empty. Start by creating a new post.</p>
                <a href="create.php" class="btn btn-primary btn-lg needs-loading">Create Your First Post</a>
            </div>
        </div>
    <?php else: ?>
        <div class="card shadow-sm">
            <div class="card-body">
                <div class="table-responsive">
                    <table class="table table-hover table-striped align-middle mb-0">
                        <thead class="table-light">
                            <tr>
                                <th>ID</th>
                                <th>Title</th>
                                <th>Excerpt</th>
                                <th>Author</th>
                                <th>Created Date</th>
                                <th class="text-end">Actions</th>
                            </tr>
                        </thead>
                        <tbody>
                            <?php foreach ($posts as $row): ?>
                                <tr>
                                    <td><?php echo htmlspecialchars($row['id']); ?></td>
                                    <td><?php echo highlightSearchTerm($row['title'], $search); ?></td>
                                    <td><?php echo nl2br(highlightSearchTerm(strlen($row['content']) > 120 ? substr($row['content'], 0, 120) . '...' : $row['content'], $search)); ?></td>
                                    <td><?php echo highlightSearchTerm($row['author'], $search); ?></td>
                                    <td><?php echo htmlspecialchars(date('M d, Y', strtotime($row['created_at']))); ?></td>
                                    <td class="text-end">
                                        <a href="edit.php?id=<?php echo $row['id']; ?>" class="btn btn-sm btn-outline-secondary me-1" data-bs-toggle="tooltip" title="Edit post">
                                            <i class="bi bi-pencil-square"></i>
                                        </a>
                                        <button type="button" class="btn btn-sm btn-outline-danger delete-button" data-id="<?php echo $row['id']; ?>" data-title="<?php echo htmlspecialchars($row['title']); ?>" data-bs-toggle="tooltip" title="Delete post">
                                            <i class="bi bi-trash"></i>
                                        </button>
                                    </td>
                                </tr>
                            <?php endforeach; ?>
                        </tbody>
                    </table>
                </div>
            </div>
        </div>

        <?php if ($totalPages > 1): ?>
            <nav aria-label="Post pagination" class="mt-4">
                <ul class="pagination justify-content-center flex-wrap">
                    <li class="page-item <?php echo $page <= 1 ? 'disabled' : ''; ?>">
                        <a class="page-link needs-loading" href="<?php echo htmlspecialchars(buildPageUrl(1, $search)); ?>" aria-label="First page"><<</a>
                    </li>
                    <li class="page-item <?php echo $page <= 1 ? 'disabled' : ''; ?>">
                        <a class="page-link needs-loading" href="<?php echo htmlspecialchars(buildPageUrl(max(1, $page - 1), $search)); ?>" aria-label="Previous page">Previous</a>
                    </li>

                    <?php
                        $startPage = max(1, $page - 2);
                        $endPage = min($totalPages, $page + 2);
                        for ($i = $startPage; $i <= $endPage; $i++):
                    ?>
                        <li class="page-item <?php echo $i === $page ? 'active' : ''; ?>">
                            <a class="page-link needs-loading" href="<?php echo htmlspecialchars(buildPageUrl($i, $search)); ?>"><?php echo $i; ?></a>
                        </li>
                    <?php endfor; ?>

                    <li class="page-item <?php echo $page >= $totalPages ? 'disabled' : ''; ?>">
                        <a class="page-link needs-loading" href="<?php echo htmlspecialchars(buildPageUrl(min($totalPages, $page + 1), $search)); ?>" aria-label="Next page">Next</a>
                    </li>
                    <li class="page-item <?php echo $page >= $totalPages ? 'disabled' : ''; ?>">
                        <a class="page-link needs-loading" href="<?php echo htmlspecialchars(buildPageUrl($totalPages, $search)); ?>" aria-label="Last page">>></a>
                    </li>
                </ul>
            </nav>
        <?php endif; ?>
    <?php endif; ?>
</main>

<div class="modal fade" id="deleteModal" tabindex="-1" aria-labelledby="deleteModalLabel" aria-hidden="true">
    <div class="modal-dialog modal-dialog-centered">
        <div class="modal-content rounded-4 shadow-sm">
            <div class="modal-header border-bottom-0">
                <h5 class="modal-title" id="deleteModalLabel">Confirm Delete</h5>
                <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
            </div>
            <div class="modal-body">
                <p class="mb-0">Are you sure you want to delete this post?</p>
                <p class="fw-semibold mt-2" id="deleteModalTitle"></p>
            </div>
            <div class="modal-footer border-top-0">
                <button type="button" class="btn btn-outline-secondary" data-bs-dismiss="modal">Cancel</button>
                <form id="deleteModalForm" method="post" action="delete.php" class="m-0">
                    <input type="hidden" name="id" id="deletePostId" value="">
                    <button type="submit" class="btn btn-danger">Delete Post</button>
                </form>
            </div>
        </div>
    </div>
</div>

<?php if (!empty($topAuthors) || !empty($recentDays)): ?>
<script>
window.chartStats = {
    authorLabels: <?php echo json_encode(array_column($topAuthors, 'author')); ?>,
    authorCounts: <?php echo json_encode(array_map('intval', array_column($topAuthors, 'post_count'))); ?>,
    dateLabels: <?php echo json_encode(array_map(static fn($item) => date('M d', strtotime($item['publish_date'])), $recentDays)); ?>,
    dateCounts: <?php echo json_encode(array_map('intval', array_column($recentDays, 'count'))); ?>,
};
</script>
<?php endif; ?>

<?php include __DIR__ . '/includes/footer.php'; ?>
