<?php 
include 'includes/admin_header.php';

// Set timezone
date_default_timezone_set('UTC');
$current_date = date('Y-m-d H:i:s');
$current_user = 'Sahal29-blip'; // Current user's login

// Handle user deletion
if(isset($_GET['delete']) && $_GET['delete'] != $_SESSION['admin_id']) {
    $stmt = $pdo->prepare("DELETE FROM users WHERE id = ?");
    $stmt->execute([$_GET['delete']]);
    header("Location: users.php?deleted=1");
    exit;
}

// Pagination
$page = isset($_GET['page']) ? (int)$_GET['page'] : 1;
$records_per_page = 10;
$offset = ($page - 1) * $records_per_page;

// Search functionality
$search = isset($_GET['search']) ? $_GET['search'] : '';
$where_clause = $search ? "WHERE username LIKE :search OR email LIKE :search OR full_name LIKE :search" : "";

// Get total records for pagination
$count_sql = "SELECT COUNT(*) FROM users $where_clause";
$stmt = $pdo->prepare($count_sql);
if($search) {
    $stmt->bindValue(':search', "%$search%", PDO::PARAM_STR);
}
$stmt->execute();
$total_records = $stmt->fetchColumn();
$total_pages = ceil($total_records / $records_per_page);

// Get users
$sql = "SELECT * FROM users $where_clause ORDER BY created_at DESC LIMIT :limit OFFSET :offset";
$stmt = $pdo->prepare($sql);

// Bind parameters
$stmt->bindValue(':limit', $records_per_page, PDO::PARAM_INT);
$stmt->bindValue(':offset', $offset, PDO::PARAM_INT);
if($search) {
    $stmt->bindValue(':search', "%$search%", PDO::PARAM_STR);
}

$stmt->execute();
$users = $stmt->fetchAll();
?>

<div class="admin-card p-4">
    <div class="d-flex justify-content-between align-items-center mb-4">
        <div>
            <h3>Users Management</h3>
            <small class="text-muted">Current Date: <?php echo $current_date; ?> | User: <?php echo $current_user; ?></small>
        </div>
        <form class="d-flex gap-2">
            <input type="search" class="form-control" name="search" placeholder="Search users..." 
                   value="<?php echo htmlspecialchars($search ?? ''); ?>">
            <button type="submit" class="btn btn-primary">Search</button>
        </form>
    </div>

    <?php if(isset($_GET['deleted'])): ?>
        <div class="alert alert-success">User deleted successfully!</div>
    <?php endif; ?>

    <div class="table-responsive">
        <table class="table">
            <thead>
                <tr>
                    <th>Username</th>
                    <th>Email</th>
                    <th>Full Name</th>
                    <th>Role</th>
                    <th>Joined Date</th>
                    <th>Actions</th>
                </tr>
            </thead>
            <tbody>
                <?php foreach($users as $user): ?>
                <tr>
                    <td><?php echo htmlspecialchars($user['username'] ?? ''); ?></td>
                    <td><?php echo htmlspecialchars($user['email'] ?? ''); ?></td>
                    <td><?php echo htmlspecialchars($user['full_name'] ?? ''); ?></td>
                    <td>
                        <span class="badge bg-<?php echo ($user['role'] ?? '') == 'admin' ? 'danger' : 'primary'; ?>">
                            <?php echo ucfirst($user['role'] ?? 'user'); ?>
                        </span>
                    </td>
                    <td><?php echo $user['created_at'] ? date('M d, Y', strtotime($user['created_at'])) : ''; ?></td>
                    <td>
                        <button class="btn btn-sm btn-primary me-2" onclick="viewUser(<?php echo $user['id']; ?>)">
                            <i class="fas fa-eye"></i>
                        </button>
                        <?php if(($user['id'] ?? '') != $_SESSION['admin_id']): ?>
                        <a href="users.php?delete=<?php echo $user['id']; ?>" 
                           class="btn btn-sm btn-danger"
                           onclick="return confirm('Are you sure you want to delete this user?')">
                            <i class="fas fa-trash"></i>
                        </a>
                        <?php endif; ?>
                    </td>
                </tr>
                <?php endforeach; ?>
            </tbody>
        </table>
    </div>

    <!-- Pagination -->
    <?php if($total_pages > 1): ?>
    <nav aria-label="Page navigation" class="mt-4">
        <ul class="pagination justify-content-center">
            <?php for($i = 1; $i <= $total_pages; $i++): ?>
            <li class="page-item <?php echo $page == $i ? 'active' : ''; ?>">
                <a class="page-link" href="?page=<?php echo $i; ?><?php echo $search ? '&search='.htmlspecialchars($search) : ''; ?>">
                    <?php echo $i; ?>
                </a>
            </li>
            <?php endfor; ?>
        </ul>
    </nav>
    <?php endif; ?>
</div>

<!-- View User Modal -->
<div class="modal fade" id="viewUserModal" tabindex="-1">
    <div class="modal-dialog">
        <div class="modal-content">
            <div class="modal-header">
                <h5 class="modal-title">User Details</h5>
                <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
            </div>
            <div class="modal-body" id="userDetails">
                Loading...
            </div>
        </div>
    </div>
</div>

<script>
function viewUser(userId) {
    const modal = new bootstrap.Modal(document.getElementById('viewUserModal'));
    modal.show();
    
    // Ajax call to get user details
    fetch(`get_user_details.php?id=${userId}`)
        .then(response => response.text())
        .then(html => {
            document.getElementById('userDetails').innerHTML = html;
        });
}
</script>

<?php include 'includes/admin_footer.php'; ?>