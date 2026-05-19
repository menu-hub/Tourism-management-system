<?php
// ============================================
// Sales Report 
// Displays revenue analytics and booking statistics for business insights
// ============================================
require_once '../db_connect.php';

// Check if user is logged
if (!isLoggedIn() || !hasRole('admin')) {
    redirect('../login.php');
}

include '../includes/header.php';
include '../includes/navbar.php';

// Calculate Key 
$total_sales = mysqli_fetch_assoc(mysqli_query($conn, "SELECT SUM(amount) as total FROM payments WHERE payment_status = 'Paid'"))['total'];
$total_bookings = mysqli_fetch_assoc(mysqli_query($conn, "SELECT COUNT(*) as count FROM bookings WHERE booking_status = 'Confirmed'"))['count'];

$monthly = mysqli_query($conn, "SELECT DATE_FORMAT(payment_date, '%M') as month, SUM(amount) as sales 
                                 FROM payments WHERE payment_status = 'Paid' 
                                 GROUP BY MONTH(payment_date) ORDER BY MONTH(payment_date) DESC LIMIT 6");
?>
<!-- Sales Report HTML Interface----->
<div style="max-width: 1200px; margin: 40px auto; padding: 0 20px;">
    <h2 style="color: #1A2A4A;">Sales Report</h2>
    
    //KEY METRICS CARDS 
    <div style="display: grid; grid-template-columns: 1fr 1fr; gap: 20px; margin: 30px 0;">
        <div style="background: #87CEEB; padding: 20px; border-radius: 10px; text-align: center;">
            <h3>Total Revenue</h3>
            <p style="font-size: 36px; font-weight: bold;">$<?php echo number_format($total_sales ?? 0, 2); ?></p>
        </div>
        <div style="background: #87CEEB; padding: 20px; border-radius: 10px; text-align: center;">
            <h3>Confirmed Bookings</h3>
            <p style="font-size: 36px; font-weight: bold;"><?php echo $total_bookings; ?></p>
        </div>
    </div>
    
    <!---- Confirmed Bookings Card ---->
    <h3>Monthly Sales (Last 6 Months)</h3>
    <table style="width: 100%; border-collapse: collapse; background: white;">
        <tr style="background: #1A2A4A; color: white;">
            <th style="padding: 12px;">Month</th>
            <th style="padding: 12px;">Sales</th>
        </tr>
        <?php while($row = mysqli_fetch_assoc($monthly)): ?>
        <tr style="border-bottom: 1px solid #ddd;">
            <td style="padding: 12px;"><?php echo $row['month']; ?></td>
            <td style="padding: 12px;">$<?php echo number_format($row['sales'], 2); ?></td>
        </tr>
        <?php endwhile; ?>
    </table>
</div>

<?php include '../includes/footer.php'; ?>