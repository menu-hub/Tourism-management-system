<?php
// =============================================
//  admin_dashboard.php
// Main dashboard for administrators
// Shows statistics and quick actions
// =============================================

require_once '../db_connect.php';
// Check if user is logged in AND has admin role
if (!isLoggedIn() || !hasRole('admin')) {
    redirect('../login.php');
}

include '../includes/header.php';
include '../includes/navbar.php';

// Get statistics
$total_packages = mysqli_fetch_assoc(mysqli_query($conn, "SELECT COUNT(*) as count FROM packages"))['count'];
$total_bookings = mysqli_fetch_assoc(mysqli_query($conn, "SELECT COUNT(*) as count FROM bookings"))['count'];
$total_revenue = mysqli_fetch_assoc(mysqli_query($conn, "SELECT SUM(amount) as total FROM payments WHERE payment_status = 'Paid'"))['total'];
$pending_inquiries = mysqli_fetch_assoc(mysqli_query($conn, "SELECT COUNT(*) as count FROM inquiries WHERE reply IS NULL"))['count'];

?>
<!--  MAIN DASHBOARD CONTENT-->
<div style="max-width: 1200px; margin: 40px auto; padding: 0 20px;">
    <h2 style="color: #1A2A4A;">Admin Dashboard</h2>
    <p>Welcome, <?php echo $_SESSION['full_name']; ?>!</p>
    
    <!---STATISTICS CARDS-->
    <div style="display: grid; grid-template-columns: repeat(auto-fit, minmax(250px, 1fr)); gap: 20px; margin: 30px 0;">
        <div style="background: #87CEEB; padding: 20px; border-radius: 10px; text-align: center;">
            <i class="fas fa-box" style="font-size: 40px;"></i>
            <h3><?php echo $total_packages; ?></h3>
            <p>Total Packages</p>
            <a href="manage_packages.php" style="color: #1A2A4A;">Manage →</a>
        </div>
        <div style="background: #87CEEB; padding: 20px; border-radius: 10px; text-align: center;">
            <i class="fas fa-ticket-alt" style="font-size: 40px;"></i>
            <h3><?php echo $total_bookings; ?></h3>
            <p>Total Bookings</p>
            <a href="manage_bookings.php" style="color: #1A2A4A;">View →</a>
        </div>
        <div style="background: #87CEEB; padding: 20px; border-radius: 10px; text-align: center;">
            <i class="fas fa-dollar-sign" style="font-size: 40px;"></i>
            <h3>$<?php echo number_format($total_revenue ?? 0, 2); ?></h3>
            <p>Total Revenue</p>
            <a href="sales_report.php" style="color: #1A2A4A;">Report →</a>
        </div>
        <div style="background: #FFA500; padding: 20px; border-radius: 10px; text-align: center;">
            <i class="fas fa-question-circle" style="font-size: 40px;"></i>
            <h3><?php echo $pending_inquiries; ?></h3>
            <p>Pending Inquiries</p>
            <a href="manage_inquiries.php" style="color: #1A2A4A;">Reply →</a>
        </div>
    </div>
    
    <div style="background: white; padding: 20px; border-radius: 10px; margin-top: 20px;">
        <h3>Quick Actions</h3>
        <div style="display: flex; gap: 15px; flex-wrap: wrap;">
            <a href="add_package.php" style="background: #1A2A4A; color: white; padding: 10px 20px; text-decoration: none; border-radius: 5px;">➕ Add Package</a>
            <a href="manage_bookings.php" style="background: #1A2A4A; color: white; padding: 10px 20px; text-decoration: none; border-radius: 5px;">📋 Manage Bookings</a>
            <a href="sales_report.php" style="background: #1A2A4A; color: white; padding: 10px 20px; text-decoration: none; border-radius: 5px;">📊 Sales Report</a>
        </div>
    </div>
</div>

<?php include '../includes/footer.php'; ?>