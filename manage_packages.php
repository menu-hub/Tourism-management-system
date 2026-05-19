<?php
// ============================================
// Manage Packages 
// Allows administrators to view, add, edit, and delete tour packages
// ============================================
require_once '../db_connect.php';

if (!isLoggedIn() || !hasRole('admin')) {
    redirect('../login.php');
}

include '../includes/header.php';
include '../includes/navbar.php';

// Handle delete
if (isset($_GET['delete'])) {
    $id = (int)$_GET['delete'];
    mysqli_query($conn, "DELETE FROM packages WHERE id = $id");
    redirect('manage_packages.php');
}

// Retrieve all packages from database
$packages = mysqli_query($conn, "SELECT * FROM packages ORDER BY created_at DESC");
?>
<!------- Manage Packages HTML Interface ------->
<div style="max-width: 1200px; margin: 40px auto; padding: 0 20px;">
    <div style="display: flex; justify-content: space-between; align-items: center; margin-bottom: 30px;">
        <h2 style="color: #1A2A4A;">Manage Packages</h2>
        <a href="add_package.php" style="background: #FFA500; color: white; padding: 10px 20px; text-decoration: none; border-radius: 5px;">+ Add New Package</a>
    </div>
    
    <!-- Packages Data Table -->
    <table style="width: 100%; border-collapse: collapse; background: white;">
        <tr style="background: #87CEEB;">
            <th style="padding: 12px;">ID</th>
            <th style="padding: 12px;">Package Name</th>
            <th style="padding: 12px;">Destination</th>
            <th style="padding: 12px;">Price</th>
            <th style="padding: 12px;">Actions</th>
        </tr>
        <?php while($package = mysqli_fetch_assoc($packages)): ?>
        <tr style="border-bottom: 1px solid #ddd;">
            <td style="padding: 12px;"><?php echo $package['id']; ?></td>
            <td style="padding: 12px;"><?php echo $package['package_name']; ?></td>
            <td style="padding: 12px;"><?php echo $package['destination']; ?></td>
            <td style="padding: 12px;">$<?php echo number_format($package['price'], 2); ?></td>
            <td style="padding: 12px;">
                <a href="edit_package.php?id=<?php echo $package['id']; ?>" style="color: #FFA500;">Edit</a> |
                <a href="?delete=<?php echo $package['id']; ?>" onclick="return confirm('Delete this package?')" style="color: red;">Delete</a>
            </td>
        </tr>
        <?php endwhile; ?>
    </table>
</div>

<?php include '../includes/footer.php'; ?>