<?php
require_once 'config.php';
require_once 'session.php';

// Check if user has admin role
requireRole('admin');

// Handle role change
if ($_SERVER['REQUEST_METHOD'] == 'POST' && isset($_POST['user_id']) && isset($_POST['role'])) {
    $user_id = intval($_POST['user_id']);
    $role = $_POST['role'];
    
    // Prevent admin from changing their own role
    if ($user_id != $_SESSION['user_id']) {
        $stmt = $conn->prepare("UPDATE users SET role = ? WHERE id = ?");
        $stmt->bind_param("si", $role, $user_id);
        
        if ($stmt->execute()) {
            setAlert('User role updated successfully.');
        } else {
            setAlert('Error updating user role.', 'error');
        }
        $stmt->close();
    } else {
        setAlert('You cannot change your own role.', 'error');
    }
    
    redirect('admin_users.php');
}

// Get all users
$user_result = $conn->query("SELECT * FROM users ORDER BY created_at DESC");
$users = $user_result->fetch_all(MYSQLI_ASSOC);

include 'header.php';
?>

<h2>User Management</h2>

<div style="margin-bottom: 1rem;">
    <a href="register.php?role=admin" class="btn" style="background-color: #6f42c1;">Add New Admin</a>
    <a href="register.php" class="btn" style="background-color: #17a2b8; margin-left: 10px;">Add New User</a>
</div>

<div style="background-color: #1e1e1e; padding: 1.5rem; border-radius: 8px; margin-bottom: 2rem;">
    <h5>All Users</h5>
    <table class="dashboard-table">
        <thead>
            <tr>
                <th>Username</th>
                <th>Email</th>
                <th>Role</th>
                <th>Created At</th>
                <th>Actions</th>
            </tr>
        </thead>
        <tbody>
            <?php if (count($users) > 0): ?>
                <?php foreach ($users as $user): ?>
                    <tr>
                        <td><?php echo htmlspecialchars($user['username']); ?></td>
                        <td><?php echo htmlspecialchars($user['email']); ?></td>
                        <td>
                            <?php if ($user['id'] == $_SESSION['user_id']): ?>
                                <span style="background: #28a745; padding: 2px 5px; border-radius: 3px;">
                                    <?php echo htmlspecialchars($user['role']); ?> (You)
                                </span>
                            <?php else: ?>
                                <?php echo htmlspecialchars($user['role']); ?>
                            <?php endif; ?>
                        </td>
                        <td><?php echo date('M j, Y', strtotime($user['created_at'])); ?></td>
                        <td>
                            <?php if ($user['id'] != $_SESSION['user_id']): ?>
                                <form method="POST" style="display: inline;">
                                    <input type="hidden" name="user_id" value="<?php echo $user['id']; ?>">
                                    <select name="role" onchange="this.form.submit()" style="background: #2d2d2d; color: white; border: 1px solid #495057; padding: 5px; border-radius: 4px;">
                                        <option value="user" <?php echo $user['role'] == 'user' ? 'selected' : ''; ?>>User</option>
                                        <option value="admin" <?php echo $user['role'] == 'admin' ? 'selected' : ''; ?>>Admin</option>
                                    </select>
                                </form>
                            <?php else: ?>
                                <span>Current User</span>
                            <?php endif; ?>
                        </td>
                    </tr>
                <?php endforeach; ?>
            <?php else: ?>
                <tr>
                    <td colspan="5">No users found</td>
                </tr>
            <?php endif; ?>
        </tbody>
    </table>
</div>

<?php include 'footer.php'; ?>