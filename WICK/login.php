<?php
require_once 'config.php';
require_once 'session.php';

// Redirect if already logged in
if (isLoggedIn()) {
    redirect('index.php');
}

$error = '';

if ($_SERVER['REQUEST_METHOD'] == 'POST') {
    $email = trim($_POST['email']);
    $password = $_POST['password'];
    $selectedRole = isset($_POST['role']) ? $_POST['role'] : 'user';
    
    // Validation
    if (empty($email) || empty($password)) {
        $error = 'All fields are required.';
    } else {
        // Check if user exists
        $stmt = $conn->prepare("SELECT id, username, email, password, role FROM users WHERE email = ?");
        $stmt->bind_param("s", $email);
        $stmt->execute();
        $result = $stmt->get_result();
        
        if ($result->num_rows == 1) {
            $user = $result->fetch_assoc();
            
            // Verify password
            if (password_verify($password, $user['password'])) {
                // Check if user has the selected role
                if ($user['role'] != $selectedRole) {
                    $error = 'You are not registered as ' . ($selectedRole == 'admin' ? 'an administrator' : 'a regular user') . '. Please select the correct role.';
                } else {
                    // Set session variables
                    $_SESSION['user_id'] = $user['id'];
                    $_SESSION['username'] = $user['username'];
                    $_SESSION['email'] = $user['email'];
                    $_SESSION['role'] = $user['role'];
                    
                    // Set success message
                    setAlert('Welcome back, ' . $user['username'] . '! You are logged in as ' . ucfirst($user['role']) . '.', 'success');
                    
                    // Redirect based on role
                    if ($user['role'] == 'admin') {
                        redirect('admin.php');
                    } else {
                        redirect('index.php');
                    }
                }
            } else {
                $error = 'Invalid email or password.';
            }
        } else {
            $error = 'Invalid email or password.';
        }
        $stmt->close();
    }
}

include 'header.php';
?>

<div class="form-container">
    <h2>Login</h2>
    
    <?php if (!empty($error)): ?>
        <div class="alert alert-error"><?php echo $error; ?></div>
    <?php endif; ?>
    
    <form method="POST">
        <div class="form-group">
            <label for="email">Email</label>
            <input type="email" id="email" name="email" value="<?php echo isset($_POST['email']) ? htmlspecialchars($_POST['email']) : ''; ?>" required>
        </div>
        
        <div class="form-group">
            <label for="password">Password</label>
            <input type="password" id="password" name="password" required>
        </div>
        
        <div class="form-group">
            <label for="role">Login as</label>
            <select id="role" name="role" style="background: #2d2d2d; color: white; border: 1px solid #495057; padding: 10px; border-radius: 4px; width: 100%;">
                <option value="user" <?php echo (!isset($_POST['role']) || $_POST['role'] == 'user') ? 'selected' : ''; ?>>Regular User</option>
                <option value="admin" <?php echo (isset($_POST['role']) && $_POST['role'] == 'admin') ? 'selected' : ''; ?>>Administrator</option>
            </select>
        </div>
        
        <button type="submit" class="btn">Login</button>
    </form>
    
    <p>Don't have an account? <a href="register.php">Register here</a></p>
</div>

<?php include 'footer.php'; ?>