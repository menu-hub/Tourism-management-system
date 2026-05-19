<?php
// ============================================
// My Profile 
// Allows customers to view and update their personal profile information
// ============================================
require_once '../db_connect.php';

// Check if user is logged in and has customer role
if (!isLoggedIn() || !hasRole('customer')) {
    redirect('../login.php');
}

include '../includes/header.php';
include '../includes/navbar.php';

// Get the logged-in customer's ID from session
$user_id = $_SESSION['user_id'];

// Retrieve all user information for the logged-in customer
$query = "SELECT * FROM users WHERE id = $user_id";
$result = mysqli_query($conn, $query);
$user = mysqli_fetch_assoc($result);

// Initialize status message variables
$success = '';
$error = '';

// Handle Profile Update Form Submission
if ($_SERVER['REQUEST_METHOD'] == 'POST') {
    $full_name = sanitize($_POST['full_name']);
    $phone = sanitize($_POST['phone']);
    
    $update = "UPDATE users SET full_name = '$full_name', phone = '$phone' WHERE id = $user_id";
    if (mysqli_query($conn, $update)) {
        $_SESSION['full_name'] = $full_name;
        $success = "Profile updated successfully!";
        $user['full_name'] = $full_name;
        $user['phone'] = $phone;
    } else {
        $error = "Update failed!";
    }
}
?>
<!------ My Profile HTML Interface -------------->
<div style="max-width: 600px; margin: 40px auto; padding: 30px; background: white; border-radius: 10px;">
    <h2 style="color: #1A2A4A;">My Profile</h2>
    
    <!-- Display success message -->
    <?php if($success): ?>
        <div style="background: #d4edda; color: #155724; padding: 10px; border-radius: 5px;"><?php echo $success; ?></div>
    <?php endif; ?>
      <!--- Display error message---->
    <?php if($error): ?>
        <div style="background: #f8d7da; color: #721c24; padding: 10px; border-radius: 5px; margin-bottom: 20px;"><?php echo $error; ?></div>
    <?php endif; ?>

    <!------PROFILE UPDATE FORM----->
    <form method="POST">
        <div style="margin-bottom: 15px;">
            <label>Full Name</label>
            <input type="text" name="full_name" value="<?php echo $user['full_name']; ?>" required style="width: 100%; padding: 10px; border: 1px solid #ddd; border-radius: 5px;">
        </div>
        <div style="margin-bottom: 15px;">
            <label>Email</label>
            <input type="email" value="<?php echo $user['email']; ?>" disabled style="width: 100%; padding: 10px; border: 1px solid #ddd; border-radius: 5px; background: #f5f5f5;">
        </div>
        <div style="margin-bottom: 15px;">
            <label>Phone</label>
            <input type="tel" name="phone" value="<?php echo $user['phone']; ?>" style="width: 100%; padding: 10px; border: 1px solid #ddd; border-radius: 5px;">
        </div>
        <button type="submit" style="background: #FFA500; color: white; padding: 12px; border: none; border-radius: 5px; width: 100%; cursor: pointer;">Update Profile</button>
    </form>
</div>

<?php include '../includes/footer.php'; ?>