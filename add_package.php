<?php
// =============================================
// add_package.php (Admin Section)
// Allow admin to add new tour packages to the database
// =============================================
require_once '../db_connect.php';

// Check if user is logged in AND has admin role
if (!isLoggedIn() || !hasRole('admin')) {
    redirect('../login.php');
}

include '../includes/header.php';
include '../includes/navbar.php';

//VARIABLE INITIALIZATION
$error = '';
$success = '';

//FORM SUBMISSION HANDLING
if ($_SERVER['REQUEST_METHOD'] == 'POST') {
    $package_name = sanitize($_POST['package_name']);
    $destination = sanitize($_POST['destination']);
    $duration = sanitize($_POST['duration']);
    $price = (float)$_POST['price'];
    $description = sanitize($_POST['description']);
    
    $query = "INSERT INTO packages (package_name, destination, duration, price, description) 
              VALUES ('$package_name', '$destination', '$duration', $price, '$description')";
    
    if (mysqli_query($conn, $query)) {
        $success = "Package added successfully!";
    } else {
        $error = "Error: " . mysqli_error($conn);
    }
}
?>
<!-- HTML FORM - ADD PACKAGE -->
<div style="max-width: 600px; margin: 40px auto; padding: 30px; background: white; border-radius: 10px;">
    <h2 style="color: #1A2A4A;">Add New Package</h2>
    
    <?php if($success): ?>
        <div style="background: #d4edda; color: #155724; padding: 10px; border-radius: 5px;"><?php echo $success; ?></div>
    <?php endif; ?>
    
    <form method="POST">
        <div style="margin-bottom: 15px;">
            <input type="text" name="package_name" placeholder="Package Name" required style="width: 100%; padding: 10px; border: 1px solid #ddd; border-radius: 5px;">
        </div>
        <div style="margin-bottom: 15px;">
            <input type="text" name="destination" placeholder="Destination" required style="width: 100%; padding: 10px; border: 1px solid #ddd; border-radius: 5px;">
        </div>
        <div style="margin-bottom: 15px;">
            <input type="text" name="duration" placeholder="Duration (e.g., 5 Days)" style="width: 100%; padding: 10px; border: 1px solid #ddd; border-radius: 5px;">
        </div>
        <div style="margin-bottom: 15px;">
            <input type="number" step="0.01" name="price" placeholder="Price (USD)" required style="width: 100%; padding: 10px; border: 1px solid #ddd; border-radius: 5px;">
        </div>
        <div style="margin-bottom: 15px;">
            <textarea name="description" rows="5" placeholder="Description" style="width: 100%; padding: 10px; border: 1px solid #ddd; border-radius: 5px;"></textarea>
        </div>
        <button type="submit" style="background: #FFA500; color: white; padding: 12px; border: none; border-radius: 5px; width: 100%; cursor: pointer;">Add Package</button>
    </form>
</div>

<?php include '../includes/footer.php'; ?>