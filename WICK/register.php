<?php
require_once 'config.php';
require_once 'session.php';

// Redirect if already logged in (but allow admins to access for creating new users)
if (isLoggedIn() && !isAdmin()) {
    redirect('index.php');
}

$error = '';

if ($_SERVER['REQUEST_METHOD'] == 'POST') {
    $username = trim($_POST['username']);
    $email = trim($_POST['email']);
    $password = $_POST['password'];
    $confirm_password = $_POST['confirm_password'];
    
    // Set role - default to 'user' for regular registration
    // Only admins can set other roles
    $role = 'user';
    if (isLoggedIn() && isAdmin()) {
        if (isset($_POST['role'])) {
            $role = $_POST['role'];
        } elseif (isset($_GET['role'])) {
            $role = $_GET['role'];
        }
    }
    
    // Validation
    if (empty($username) || empty($email) || empty($password)) {
        $error = 'All fields are required.';
    } elseif ($password !== $confirm_password) {
        $error = 'Passwords do not match.';
    } elseif (strlen($password) < 6) {
        $error = 'Password must be at least 6 characters.';
    } else {
        // Check if user already exists
        $stmt = $conn->prepare("SELECT id FROM users WHERE email = ? OR username = ?");
        $stmt->bind_param("ss", $email, $username);
        $stmt->execute();
        $result = $stmt->get_result();
        
        if ($result->num_rows > 0) {
            $error = 'User with this email or username already exists.';
        } else {
            // Create new user
            $hashed_password = password_hash($password, PASSWORD_DEFAULT);
            $stmt = $conn->prepare("INSERT INTO users (username, email, password, role) VALUES (?, ?, ?, ?)");
            $stmt->bind_param("ssss", $username, $email, $hashed_password, $role);
            
            if ($stmt->execute()) {
                if (isLoggedIn() && isAdmin()) {
                    setAlert('User ' . $username . ' created successfully.', 'success');
                    redirect('admin_users.php');
                } else {
                    setAlert('Registration successful. Please login.');
                    redirect('login.php');
                }
            } else {
                $error = 'Error registering user.';
            }
        }
        $stmt->close();
    }
}

include 'header.php';
?>

<div class="form-container">
    <h2>Register</h2>
    
    <?php if (!empty($error)): ?>
        <div class="alert alert-error"><?php echo $error; ?></div>
    <?php endif; ?>
    
    <form method="POST">
        <div class="form-group">
            <label for="username">Username</label>
            <input type="text" id="username" name="username" required>
        </div>
        
        <div class="form-group">
            <label for="email">Email</label>
            <input type="email" id="email" name="email" required>
        </div>
        
        <div class="form-group">
            <label for="password">Password</label>
            <input type="password" id="password" name="password" required minlength="6">
        </div>
        
        <div class="form-group">
            <label for="confirm_password">Confirm Password</label>
            <input type="password" id="confirm_password" name="confirm_password" required>
        </div>
        
        <?php if (isLoggedIn() && isAdmin()): ?>
            <div class="form-group">
                <label for="role">Role</label>
                <select id="role" name="role" style="background: #2d2d2d; color: white; border: 1px solid #495057; padding: 10px; border-radius: 4px; width: 100%;">
                    <option value="user" <?php echo (isset($_GET['role']) && $_GET['role'] == 'admin') ? '' : 'selected'; ?>>User</option>
                    <option value="admin" <?php echo (isset($_GET['role']) && $_GET['role'] == 'admin') ? 'selected' : ''; ?>>Admin</option>
                </select>
            </div>
        <?php endif; ?>
        
        <button type="submit" class="btn">Register</button>
    </form>
    
    <p>Already have an account? <a href="login.php">Login here</a></p>
</div>

<?php include 'footer.php'; ?>