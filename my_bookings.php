<?php
// ============================================
// My Bookings 
// Displays all bookings made by the logged-in customer with cancel option
// ============================================
require_once '../db_connect.php';

// Check if user is logged in and has customer role
if (!isLoggedIn() || !hasRole('customer')) {
    redirect('../login.php');
}

include '../includes/header.php';
include '../includes/navbar.php';

// Get the logged-in customer's ID from session
$customer_id = $_SESSION['user_id'];

// Handle cancel
if (isset($_GET['cancel'])) {
    $id = (int)$_GET['cancel'];
    // Update booking status to 'Cancelled'
    mysqli_query($conn, "UPDATE bookings SET booking_status = 'Cancelled' WHERE id = $id AND customer_id = $customer_id");
    redirect('my_bookings.php');
}

// Retrieve ALL bookings for this customer
$bookings = mysqli_query($conn, "SELECT b.*, p.package_name, p.destination 
                                  FROM bookings b 
                                  JOIN packages p ON b.package_id = p.id 
                                  WHERE b.customer_id = $customer_id 
                                  ORDER BY b.created_at DESC");
?>
<!----- My Bookings HTML Interface------>
<div style="max-width: 1200px; margin: 40px auto; padding: 0 20px;">
    <h2 style="color: #1A2A4A;">My Bookings</h2>
    
     <!-- Bookings Data Table -->
    <table style="width: 100%; border-collapse: collapse; background: white; margin-top: 20px;">
        <tr style="background: #87CEEB;">
            <th style="padding: 12px;">Package</th>
            <th style="padding: 12px;">Destination</th>
            <th style="padding: 12px;">Travel Date</th>
            <th style="padding: 12px;">Persons</th>
            <th style="padding: 12px;">Total</th>
            <th style="padding: 12px;">Status</th>
            <th style="padding: 12px;">Action</th>
         </tr>
        <?php while($booking = mysqli_fetch_assoc($bookings)): ?>
        <tr style="border-bottom: 1px solid #ddd;">
            <td style="padding: 12px;"><?php echo $booking['package_name']; ?></td>
            <td style="padding: 12px;"><?php echo $booking['destination']; ?></td>
            <td style="padding: 12px;"><?php echo $booking['travel_date']; ?></td>
            <td style="padding: 12px;"><?php echo $booking['persons']; ?></td>
            <td style="padding: 12px;">$<?php echo number_format($booking['total_amount'], 2); ?></td>
            <td style="padding: 12px;">
                <span style="background: <?php echo $booking['booking_status'] == 'Confirmed' ? '#d4edda' : ($booking['booking_status'] == 'Cancelled' ? '#f8d7da' : '#fff3cd'); ?>; padding: 5px 10px; border-radius: 5px;">
                    <?php echo $booking['booking_status']; ?>
                </span>
             </td>
             <!-- Booking Status with Color-Coded-->
            <td style="padding: 12px;">
                <?php if($booking['booking_status'] == 'Pending'): ?>
                    <a href="?cancel=<?php echo $booking['id']; ?>" onclick="return confirm('Cancel this booking?')" style="color: red;">Cancel</a>
                <?php endif; ?>
             </td>
         </tr>
        <?php endwhile; ?>
     </table>
</div>

<?php include '../includes/footer.php'; ?>