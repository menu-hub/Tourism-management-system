<?php
// ============================================
// Manage Bookings 
// Allows administrators to view, confirm, and cancel customer bookings
// ============================================
require_once '../db_connect.php';

if (!isLoggedIn() || !hasRole('admin')) {
    redirect('../login.php');
}

include '../includes/header.php';
include '../includes/navbar.php';

// Handle status update
if (isset($_GET['confirm'])) {
    $id = (int)$_GET['confirm'];
     // Update booking status to 'Confirmed' in database
    mysqli_query($conn, "UPDATE bookings SET booking_status = 'Confirmed' WHERE id = $id");
    redirect('manage_bookings.php');
}
if (isset($_GET['cancel'])) {
    $id = (int)$_GET['cancel'];
    // Update booking status to 'Cancelled' in database
    mysqli_query($conn, "UPDATE bookings SET booking_status = 'Cancelled' WHERE id = $id");
    redirect('manage_bookings.php');
}

// Fetch All Bookings with Related Data
$bookings = mysqli_query($conn, "SELECT b.*, u.full_name, u.email, p.package_name 
                                  FROM bookings b 
                                  JOIN users u ON b.customer_id = u.id 
                                  JOIN packages p ON b.package_id = p.id 
                                  ORDER BY b.created_at DESC");
?>

<!------------------------ Manage Bookings HTML Interface -------------------------->
<div style="max-width: 1200px; margin: 40px auto; padding: 0 20px;">
    <h2 style="color: #1A2A4A;">Manage Bookings</h2>
    
    <!-- Bookings Data Table -->
    <table style="width: 100%; border-collapse: collapse; background: white; margin-top: 20px;">
        <tr style="background: #87CEEB;">
            <th style="padding: 12px;">ID</th>
            <th style="padding: 12px;">Customer</th>
            <th style="padding: 12px;">Package</th>
            <th style="padding: 12px;">Travel Date</th>
            <th style="padding: 12px;">Total</th>
            <th style="padding: 12px;">Status</th>
            <th style="padding: 12px;">Actions</th>
        </tr>
        <?php while($booking = mysqli_fetch_assoc($bookings)): ?>
        <tr style="border-bottom: 1px solid #ddd;">
            <td style="padding: 12px;"><?php echo $booking['id']; ?></td>
             <!---- Customer Information (Name + Email) --->
            <td style="padding: 12px;"><?php echo $booking['full_name']; ?><br><small><?php echo $booking['email']; ?></small></td>
            <td style="padding: 12px;"><?php echo $booking['package_name']; ?></td>
            <td style="padding: 12px;"><?php echo $booking['travel_date']; ?></td>
            <td style="padding: 12px;">$<?php echo number_format($booking['total_amount'], 2); ?></td>
            <td style="padding: 12px;">
                <span style="background: <?php echo $booking['booking_status'] == 'Confirmed' ? '#d4edda' : ($booking['booking_status'] == 'Cancelled' ? '#f8d7da' : '#fff3cd'); ?>; padding: 5px 10px; border-radius: 5px;">
                    <?php echo $booking['booking_status']; ?>
                </span>
            </td>
            <td style="padding: 12px;">
                <?php if($booking['booking_status'] == 'Pending'): ?>
                    <a href="?confirm=<?php echo $booking['id']; ?>" style="color: green;">Confirm</a> |
                    <a href="?cancel=<?php echo $booking['id']; ?>" style="color: red;">Cancel</a>
                <?php endif; ?>
            </td>
        </tr>
        <?php endwhile; ?>
    </table>
</div>

<?php include '../includes/footer.php'; ?>