<?php
// ============================================
// Customer Dashboard - Customer Functionality
// Displays personalized dashboard for logged-in customers with their booking history
// ============================================
require_once '../db_connect.php';

// Check if user is logged in customer
if (!isLoggedIn() || !hasRole('customer')) {
    redirect('../login.php');
}

include '../includes/header.php';
include '../includes/navbar.php';

//Customer's Booking History
$customer_id = $_SESSION['user_id'];
$bookings = mysqli_query($conn, "SELECT b.*, p.package_name FROM bookings b 
                                  JOIN packages p ON b.package_id = p.id 
                                  WHERE b.customer_id = $customer_id 
                                  ORDER BY b.created_at DESC");
?>
<!---- Customer Dashboard HTML Interface  ---->
<div style="max-width: 1200px; margin: 40px auto; padding: 0 20px;">
    <h2 style="color: #1A2A4A;">My Dashboard</h2>
    <p>Welcome back, <?php echo $_SESSION['full_name']; ?>!</p>
    
    <div style="display: grid; grid-template-columns: 250px 1fr; gap: 30px; margin-top: 30px;">
        <!----Navigation Menu----->
        <div style="background: white; padding: 20px; border-radius: 10px;">
            <ul style="list-style: none; padding: 0;">
                <li><a href="customer_dashboard.php" style="color: #1A2A4A;">📊 Dashboard</a></li>
                <li><a href="my_bookings.php" style="color: #1A2A4A;">📅 My Bookings</a></li>
                <li><a href="my_profile.php" style="color: #1A2A4A;">👤 My Profile</a></li>
                <li><a href="../contact.php" style="color: #1A2A4A;">✉️ Send Inquiry</a></li>
                <li><a href="../logout.php" style="color: red;">🚪 Logout</a></li>
            </ul>
        </div>
        
        <div>
            <h3>My Recent Bookings</h3>
           <!-- Bookings Data Table -->
            <table style="width: 100%; border-collapse: collapse; background: white;">
                <tr style="background: #87CEEB;">
                    <th style="padding: 12px;">Package</th>
                    <th style="padding: 12px;">Travel Date</th>
                    <th style="padding: 12px;">Persons</th>
                    <th style="padding: 12px;">Total</th>
                    <th style="padding: 12px;">Status</th>
                 </tr>

                 <!---Display message when no bookings exist -->
                <?php while($booking = mysqli_fetch_assoc($bookings)): ?>
                <tr style="border-bottom: 1px solid #ddd;">
                    <td style="padding: 12px;"><?php echo $booking['package_name']; ?></td>
                    <td style="padding: 12px;"><?php echo $booking['travel_date']; ?></td>
                    <td style="padding: 12px;"><?php echo $booking['persons']; ?></td>
                    <td style="padding: 12px;">$<?php echo number_format($booking['total_amount'], 2); ?></td>
                    <td style="padding: 12px;">
                        <span style="background: <?php echo $booking['booking_status'] == 'Confirmed' ? '#d4edda' : '#fff3cd'; ?>; padding: 5px 10px; border-radius: 5px;">
                            <?php echo $booking['booking_status']; ?>
                        </span>
                     </td>
                 </tr>
                <?php endwhile; ?>
            </table>
        </div>
    </div>
</div>

<?php include '../includes/footer.php'; ?>