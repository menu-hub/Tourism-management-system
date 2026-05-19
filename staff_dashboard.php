<?php
require_once '../db_connect.php';

if (!isLoggedIn() || !hasRole('staff')) {
    redirect('../login.php');
}

include '../includes/header.php';
include '../includes/navbar.php';

// Get statistics
$total_packages = mysqli_fetch_assoc(mysqli_query($conn, "SELECT COUNT(*) as count FROM packages"))['count'];
$total_bookings = mysqli_fetch_assoc(mysqli_query($conn, "SELECT COUNT(*) as count FROM bookings"))['count'];
$pending_bookings = mysqli_fetch_assoc(mysqli_query($conn, "SELECT COUNT(*) as count FROM bookings WHERE booking_status = 'Pending'"))['count'];
$confirmed_bookings = mysqli_fetch_assoc(mysqli_query($conn, "SELECT COUNT(*) as count FROM bookings WHERE booking_status = 'Confirmed'"))['count'];
$cancelled_bookings = mysqli_fetch_assoc(mysqli_query($conn, "SELECT COUNT(*) as count FROM bookings WHERE booking_status = 'Cancelled'"))['count'];
$total_inquiries = mysqli_fetch_assoc(mysqli_query($conn, "SELECT COUNT(*) as count FROM inquiries"))['count'];
$pending_inquiries = mysqli_fetch_assoc(mysqli_query($conn, "SELECT COUNT(*) as count FROM inquiries WHERE reply IS NULL"))['count'];
$total_revenue = mysqli_fetch_assoc(mysqli_query($conn, "SELECT SUM(amount) as total FROM payments WHERE payment_status = 'Paid'"))['total'];
?>

<div class="staff-container">
    <!-- Welcome Banner -->
    <div class="welcome-banner">
        <h2><i class="fas fa-user-tie"></i> Staff Dashboard</h2>
        <p>Welcome, <?php echo $_SESSION['full_name']; ?>! | <?php echo date('l, F j, Y'); ?></p>
    </div>
    
    <!-- Statistics Cards -->
    <div class="stats-grid">
        <div class="stat-card">
            <div class="stat-icon"><i class="fas fa-box" style="color: #87CEEB;"></i></div>
            <div class="stat-number"><?php echo $total_packages; ?></div>
            <p>Total Packages</p>
            <a href="staff_packages.php" style="color: #FFA500; text-decoration: none;">Manage →</a>
        </div>
        <div class="stat-card">
            <div class="stat-icon"><i class="fas fa-ticket-alt" style="color: #87CEEB;"></i></div>
            <div class="stat-number"><?php echo $total_bookings; ?></div>
            <p>Total Bookings</p>
            <a href="staff_bookings.php" style="color: #FFA500; text-decoration: none;">View →</a>
        </div>
        <div class="stat-card">
            <div class="stat-icon"><i class="fas fa-hourglass-half" style="color: #FFA500;"></i></div>
            <div class="stat-number"><?php echo $pending_bookings; ?></div>
            <p>Pending Bookings</p>
            <a href="staff_bookings.php?action=pending" style="color: #FFA500; text-decoration: none;">Process →</a>
        </div>
        <div class="stat-card">
            <div class="stat-icon"><i class="fas fa-check-circle" style="color: green;"></i></div>
            <div class="stat-number"><?php echo $confirmed_bookings; ?></div>
            <p>Confirmed Bookings</p>
        </div>
        <div class="stat-card">
            <div class="stat-icon"><i class="fas fa-envelope" style="color: #87CEEB;"></i></div>
            <div class="stat-number"><?php echo $pending_inquiries; ?></div>
            <p>Pending Inquiries</p>
            <a href="staff_inquiries.php?action=pending" style="color: #FFA500; text-decoration: none;">Reply →</a>
        </div>
        <div class="stat-card">
            <div class="stat-icon"><i class="fas fa-dollar-sign" style="color: green;"></i></div>
            <div class="stat-number">$<?php echo number_format($total_revenue ?? 0, 2); ?></div>
            <p>Total Revenue</p>
        </div>
    </div>
    
    <!-- Quick Action Cards -->
    <div class="actions-grid">
        <!-- Card 1: Package Management -->
        <div class="action-card">
            <h3><i class="fas fa-box"></i> Package Management</h3>
            <div class="action-buttons">
                <a href="staff_packages.php?action=add" class="btn btn-primary"><i class="fas fa-plus"></i> Add Package</a>
                <a href="staff_packages.php?action=manage" class="btn btn-info"><i class="fas fa-edit"></i> Manage Packages</a>
                <a href="staff_packages.php" class="btn btn-secondary"><i class="fas fa-eye"></i> View All</a>
            </div>
        </div>
        
        <!-- Card 2: Booking Management -->
        <div class="action-card">
            <h3><i class="fas fa-calendar-check"></i> Booking Management</h3>
            <div class="action-buttons">
                <a href="staff_bookings.php" class="btn btn-info"><i class="fas fa-eye"></i> View Bookings</a>
                <a href="staff_bookings.php?action=pending" class="btn btn-warning"><i class="fas fa-clock"></i> Pending (<?php echo $pending_bookings; ?>)</a>
                <a href="staff_bookings.php?action=confirmed" class="btn btn-success"><i class="fas fa-check"></i> Confirmed</a>
            </div>
        </div>
        
        <!-- Card 3: Inquiry Management -->
        <div class="action-card">
            <h3><i class="fas fa-envelope"></i> Inquiry Management</h3>
            <div class="action-buttons">
                <a href="staff_inquiries.php" class="btn btn-info"><i class="fas fa-eye"></i> View Inquiries</a>
                <a href="staff_inquiries.php?action=pending" class="btn btn-warning"><i class="fas fa-clock"></i> Pending (<?php echo $pending_inquiries; ?>)</a>
                <a href="staff_inquiries.php?action=replied" class="btn btn-success"><i class="fas fa-check"></i> Replied</a>
            </div>
        </div>
        
        <!-- Card 4: Quick Stats -->
        <div class="action-card">
            <h3><i class="fas fa-chart-line"></i> Quick Stats</h3>
            <div class="action-buttons">
                <a href="staff_bookings.php?action=confirmed" class="btn btn-success"><i class="fas fa-check-circle"></i> Confirmed: <?php echo $confirmed_bookings; ?></a>
                <a href="staff_bookings.php?action=pending" class="btn btn-warning"><i class="fas fa-hourglass"></i> Pending: <?php echo $pending_bookings; ?></a>
                <a href="staff_bookings.php?action=cancelled" class="btn btn-danger"><i class="fas fa-times"></i> Cancelled: <?php echo $cancelled_bookings; ?></a>
            </div>
        </div>
    </div>
</div>

<?php include '../includes/footer.php'; ?>