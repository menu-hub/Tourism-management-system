<?php
// ============================================
// Edit Package - Admin Functionality
// Allows administrators to modify existing tour package details
// ============================================

require_once '../db_connect.php';
// Check if user is logged in and has privileges
if (!isLoggedIn() || !hasRole('admin')) {
    redirect('../login.php');
}
// Get the package ID from URL parameter and sanitize as integer
$id = isset($_GET['id']) ? (int)$_GET['id'] : 0;
// Fetch existing package data from database
$query = "SELECT * FROM packages WHERE id = $id";
$result = mysqli_query($conn, $query);
$package = mysqli_fetch_assoc($result);

if (!$package) {
    redirect('manage_packages.php');
}
// Handle form submission
    if ($_SERVER['REQUEST_METHOD'] == 'POST') {
    // Sanitize all input data to prevent SQL injection
        $package_name = sanitize($_POST['package_name']);
         $destination = sanitize($_POST['destination']);
        $duration = sanitize($_POST['duration']);
        $price = (float)$_POST['price'];
        $description = sanitize($_POST['description']);
    
      // Build and execute UPDATE query to modify package in database
        $update = "UPDATE packages SET package_name='$package_name', destination='$destination', duration='$duration', price=$price, description='$description' WHERE id=$id";
        mysqli_query($conn, $update);
        redirect('manage_packages.php');
}

// include header and navigation 
include '../includes/header.php';
include '../includes/navbar.php';
?>

<div style="max-width: 600px; margin: 40px auto; padding: 30px; background: white; border-radius: 10px;">
    <h2 style="color: #1A2A4A;">Edit Package</h2>
    
    <!---- Edit Package Form - Display current values for editing----->
    <form method="POST">
        <div style="margin-bottom: 15px;">
            <input type="text" name="package_name" value="<?php echo $package['package_name']; ?>" required style="width: 100%; padding: 10px; border: 1px solid #ddd; border-radius: 5px;">
        </div>
        <div style="margin-bottom: 15px;">
            <input type="text" name="destination" value="<?php echo $package['destination']; ?>" required style="width: 100%; padding: 10px; border: 1px solid #ddd; border-radius: 5px;">
        </div>
        <div style="margin-bottom: 15px;">
            <input type="text" name="duration" value="<?php echo $package['duration']; ?>" style="width: 100%; padding: 10px; border: 1px solid #ddd; border-radius: 5px;">
        </div>
        <div style="margin-bottom: 15px;">
            <input type="number" step="0.01" name="price" value="<?php echo $package['price']; ?>" required style="width: 100%; padding: 10px; border: 1px solid #ddd; border-radius: 5px;">
        </div>
        <div style="margin-bottom: 15px;">
            <textarea name="description" rows="5" style="width: 100%; padding: 10px; border: 1px solid #ddd; border-radius: 5px;"><?php echo $package['description']; ?></textarea>
        </div>
        <button type="submit" style="background: #FFA500; color: white; padding: 12px; border: none; border-radius: 5px; width: 100%; cursor: pointer;">Update Package</button>
    </form>
</div>

<?php include '../includes/footer.php'; ?>