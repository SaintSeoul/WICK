<?php
require_once 'config.php';
require_once 'session.php';

// Check if user is logged in
if (!isLoggedIn()) {
    redirect('login.php');
}

// Handle profile image upload
if ($_SERVER['REQUEST_METHOD'] == 'POST' && isset($_FILES['profile_image']) && $_FILES['profile_image']['error'] == 0) {
    $target_dir = "images/profiles/";
    
    // Create directory if it doesn't exist
    if (!file_exists($target_dir)) {
        mkdir($target_dir, 0777, true);
    }
    
    $file_extension = strtolower(pathinfo($_FILES['profile_image']['name'], PATHINFO_EXTENSION));
    $target_file = $target_dir . $_SESSION['user_id'] . '_' . time() . '.' . $file_extension;
    
    // Check if image file is actual image
    if (!empty($_FILES['profile_image']['tmp_name'])) {
        $check = getimagesize($_FILES['profile_image']['tmp_name']);
        if ($check !== false) {
            // Check file size (limit to 5MB)
            if ($_FILES['profile_image']['size'] <= 5000000) {
                // Allow certain file formats
                if (in_array($file_extension, ['jpg', 'jpeg', 'png', 'gif'])) {
                    if (move_uploaded_file($_FILES['profile_image']['tmp_name'], $target_file)) {
                        // Update database with new profile image path
                        $stmt = $conn->prepare("UPDATE users SET profile_image = ? WHERE id = ?");
                        $stmt->bind_param("si", $target_file, $_SESSION['user_id']);
                        
                        if ($stmt->execute()) {
                            setAlert('Profile picture updated successfully.', 'success');
                        } else {
                            setAlert('Error updating profile picture.', 'error');
                        }
                        $stmt->close();
                    } else {
                        setAlert('Sorry, there was an error uploading your file.', 'error');
                    }
                } else {
                    setAlert('Sorry, only JPG, JPEG, PNG & GIF files are allowed.', 'error');
                }
            } else {
                setAlert('Sorry, your file is too large. Maximum 5MB allowed.', 'error');
            }
        } else {
            setAlert('File is not an image.', 'error');
        }
    } else {
        setAlert('No file was uploaded.', 'error');
    }
    
    redirect('profile.php');
}

// Get user information
$stmt = $conn->prepare("SELECT username, email, role, profile_image, created_at FROM users WHERE id = ?");
$stmt->bind_param("i", $_SESSION['user_id']);

$user = null;

if ($stmt->execute()) {
    $result = $stmt->get_result();
    $user = $result->fetch_assoc();
    
    // If profile_image column doesn't exist, try without it
    if (!$user) {
        $stmt->close();
        $stmt = $conn->prepare("SELECT username, email, role, created_at FROM users WHERE id = ?");
        $stmt->bind_param("i", $_SESSION['user_id']);
        $stmt->execute();
        $result = $stmt->get_result();
        $user = $result->fetch_assoc();
        
        // Add empty profile_image if it doesn't exist in the result
        if ($user && !isset($user['profile_image'])) {
            $user['profile_image'] = null;
        }
    }
} else {
    // Fallback if the query fails
    $user = [
        'username' => isset($_SESSION['username']) ? $_SESSION['username'] : 'Unknown',
        'email' => isset($_SESSION['email']) ? $_SESSION['email'] : 'Unknown',
        'role' => isset($_SESSION['role']) ? $_SESSION['role'] : 'user',
        'profile_image' => null,
        'created_at' => date('Y-m-d H:i:s')
    ];
}
$stmt->close();

// Ensure we have a valid user array
if (!$user) {
    $user = [
        'username' => isset($_SESSION['username']) ? $_SESSION['username'] : 'Unknown',
        'email' => isset($_SESSION['email']) ? $_SESSION['email'] : 'Unknown',
        'role' => isset($_SESSION['role']) ? $_SESSION['role'] : 'user',
        'profile_image' => null,
        'created_at' => date('Y-m-d H:i:s')
    ];
}

include 'header.php';
?>

<h2>User Profile</h2>

<div style="background-color: #1e1e1e; padding: 1.5rem; border-radius: 8px; margin-bottom: 2rem; max-width: 600px;">
    <div style="display: flex; align-items: center; margin-bottom: 1.5rem;">
        <div style="width: 80px; height: 80px; border-radius: 50%; display: flex; align-items: center; justify-content: center; font-size: 2rem; font-weight: bold; margin-right: 20px; overflow: hidden;">
            <?php if (isset($user['profile_image']) && !empty($user['profile_image']) && file_exists($user['profile_image'])): ?>
                <img src="<?php echo htmlspecialchars($user['profile_image']); ?>" alt="Profile Picture" style="width: 100%; height: 100%; object-fit: cover;">
            <?php else: ?>
                <div style="width: 100%; height: 100%; background: #dc3545; display: flex; align-items: center; justify-content: center;">
                    <?php echo isset($user['username']) ? strtoupper(substr($user['username'], 0, 1)) : 'U'; ?>
                </div>
            <?php endif; ?>
        </div>
        <div>
            <h3 style="margin: 0;"><?php echo htmlspecialchars(isset($user['username']) ? $user['username'] : 'Unknown'); ?></h3>
            <p style="margin: 5px 0; color: #aaa;"><?php echo htmlspecialchars(isset($user['email']) ? $user['email'] : 'Unknown'); ?></p>
            <span style="background: <?php echo (isset($user['role']) && $user['role'] == 'admin') ? '#dc3545' : '#28a745'; ?>; padding: 5px 10px; border-radius: 20px; font-size: 0.8rem;">
                <?php echo ucfirst(isset($user['role']) ? $user['role'] : 'user'); ?>
            </span>
        </div>
    </div>
    
    <div style="border-top: 1px solid #333; padding-top: 1.5rem;">
        <h4>Account Information</h4>
        <table style="width: 100%; border-collapse: collapse;">
            <tr>
                <td style="padding: 10px 0; border-bottom: 1px solid #333;"><strong>Username:</strong></td>
                <td style="padding: 10px 0; border-bottom: 1px solid #333;"><?php echo htmlspecialchars(isset($user['username']) ? $user['username'] : 'Unknown'); ?></td>
            </tr>
            <tr>
                <td style="padding: 10px 0; border-bottom: 1px solid #333;"><strong>Email:</strong></td>
                <td style="padding: 10px 0; border-bottom: 1px solid #333;"><?php echo htmlspecialchars(isset($user['email']) ? $user['email'] : 'Unknown'); ?></td>
            </tr>
            <tr>
                <td style="padding: 10px 0; border-bottom: 1px solid #333;"><strong>Role:</strong></td>
                <td style="padding: 10px 0; border-bottom: 1px solid #333;">
                    <span style="background: <?php echo (isset($user['role']) && $user['role'] == 'admin') ? '#dc3545' : '#28a745'; ?>; padding: 5px 10px; border-radius: 20px; font-size: 0.8rem;">
                        <?php echo ucfirst(isset($user['role']) ? $user['role'] : 'user'); ?>
                    </span>
                </td>
            </tr>
            <tr>
                <td style="padding: 10px 0;"><strong>Member Since:</strong></td>
                <td style="padding: 10px 0;"><?php echo isset($user['created_at']) ? date('F j, Y', strtotime($user['created_at'])) : 'Unknown'; ?></td>
            </tr>
        </table>
    </div>
</div>

<div style="background-color: #1e1e1e; padding: 1.5rem; border-radius: 8px; margin-bottom: 2rem; max-width: 600px;">
    <h4>Update Profile Picture</h4>
    <form method="POST" enctype="multipart/form-data">
        <div class="form-group">
            <label for="profile_image">Choose Profile Image</label>
            <input type="file" id="profile_image" name="profile_image" accept="image/*" style="background: #2d2d2d; color: white; border: 1px solid #495057; padding: 10px; border-radius: 4px; width: 100%;">
        </div>
        <button type="submit" class="btn" style="background-color: #28a745;">Upload Profile Picture</button>
    </form>
</div>

<?php include 'footer.php'; ?>