<?php
require_once '../db_connect.php';

if (!isLoggedIn() || !hasRole('staff')) {
    redirect('../login.php');
}

include '../includes/header.php';
include '../includes/navbar.php';

$action = isset($_GET['action']) ? $_GET['action'] : 'all';

// ========== CONFIRM BOOKING ==========
if (isset($_GET['confirm'])) {
    $id = (int)$_GET['confirm'];
    mysqli_query($conn, "UPDATE bookings SET booking_status = 'Confirmed' WHERE id = $id");
    mysqli_query($conn, "UPDATE payments SET payment_status = 'Paid', payment_date = NOW() WHERE booking_id = $id");
    redirect('staff_bookings.php?action=' . $action);
}

// ========== CANCEL BOOKING ==========
if (isset($_GET['cancel'])) {
    $id = (int)$_GET['cancel'];
    mysqli_query($conn, "UPDATE bookings SET booking_status = 'Cancelled' WHERE id = $id");
    mysqli_query($conn, "UPDATE payments SET payment_status = 'Failed' WHERE booking_id = $id");
    redirect('staff_bookings.php?action=' . $action);
}

// ========== VIEW BOOKING DETAILS ==========
if (isset($_GET['view'])) {
    $id = (int)$_GET['view'];
    $booking_detail = mysqli_query($conn, "SELECT b.*, u.full_name, u.email, u.phone, p.package_name, p.destination, p.duration 
                                            FROM bookings b 
                                            JOIN users u ON b.customer_id = u.id 
                                            JOIN packages p ON b.package_id = p.id 
                                            WHERE b.id = $id");
    $detail = mysqli_fetch_assoc($booking_detail);
}

// ========== FILTER BOOKINGS ==========
$status_filter = '';
if ($action == 'pending') $status_filter = "WHERE booking_status = 'Pending'";
elseif ($action == 'confirmed') $status_filter = "WHERE booking_status = 'Confirmed'";
elseif ($action == 'cancelled') $status_filter = "WHERE booking_status = 'Cancelled'";

$bookings = mysqli_query($conn, "SELECT b.*, u.full_name, u.email, p.package_name 
                                  FROM bookings b 
                                  JOIN users u ON b.customer_id = u.id 
                                  JOIN packages p ON b.package_id = p.id 
                                  $status_filter
                                  ORDER BY b.created_at DESC");
?>

<div class="staff-container">
    <?php if(isset($_GET['view']) && isset($detail)): ?>
        <!-- VIEW BOOKING DETAILS -->
        <div class="form-container">
            <h2 style="color: #1A2A4A;"><i class="fas fa-eye"></i> Booking Details</h2>
            
            <div style="margin-bottom: 20px;">
                <table style="width: 100%;">
                    <tr><td style="padding: 8px;"><strong>Booking ID:</strong></td><td>#<?php echo $detail['id']; ?></td></tr>
                    <tr><td style="padding: 8px;"><strong>Customer Name:</strong></td><td><?php echo $detail['full_name']; ?></td></tr>
                    <tr><td style="padding: 8px;"><strong>Email:</strong></td><td><?php echo $detail['email']; ?></td></tr>
                    <tr><td style="padding: 8px;"><strong>Phone:</strong></td><td><?php echo $detail['phone']; ?></td></tr>
                    <tr><td style="padding: 8px;"><strong>Package:</strong></td><td><?php echo $detail['package_name']; ?></td></tr>
                    <tr><td style="padding: 8px;"><strong>Destination:</strong></td><td><?php echo $detail['destination']; ?></td></tr>
                    <tr><td style="padding: 8px;"><strong>Duration:</strong></td><td><?php echo $detail['duration']; ?></td></tr>
                    <tr><td style="padding: 8px;"><strong>Travel Date:</strong></td><td><?php echo date('F j, Y', strtotime($detail['travel_date'])); ?></td></tr>
                    <tr><td style="padding: 8px;"><strong>Booking Date:</strong></td><td><?php echo date('F j, Y', strtotime($detail['booking_date'])); ?></td></tr>
                    <tr><td style="padding: 8px;"><strong>Persons:</strong></td><td><?php echo $detail['persons']; ?></td></tr>
                    <tr><td style="padding: 8px;"><strong>Total Amount:</strong></td><td><strong style="color: #FFA500;">$<?php echo number_format($detail['total_amount'], 2); ?></strong></td></tr>
                    <tr><td style="padding: 8px;"><strong>Status:</strong></td>
                        <td><span class="status-badge status-<?php echo strtolower($detail['booking_status']); ?>"><?php echo $detail['booking_status']; ?></span></td>
                    </tr>
                    <?php if($detail['custom_plan']): ?>
                    <tr><td style="padding: 8px;"><strong>Custom Plan:</strong></td><td><?php echo nl2br($detail['custom_plan']); ?></td></tr>
                    <?php endif; ?>
                </table>
            </div>
            
            <div class="action-buttons">
                <a href="staff_bookings.php?action=<?php echo $action; ?>" class="btn btn-secondary">Back to Bookings</a>
                <?php if($detail['booking_status'] == 'Pending'): ?>
                    <a href="staff_bookings.php?action=<?php echo $action; ?>&confirm=<?php echo $detail['id']; ?>" class="btn btn-success" onclick="return confirm('Confirm this booking?')">Confirm Booking</a>
                    <a href="staff_bookings.php?action=<?php echo $action; ?>&cancel=<?php echo $detail['id']; ?>" class="btn btn-danger" onclick="return confirm('Cancel this booking?')">Cancel Booking</a>
                <?php endif; ?>
            </div>
        </div>
        
    <?php else: ?>
        <!-- BOOKINGS LIST -->
        <div class="section-header">
            <h2 style="color: #1A2A4A;">
                <i class="fas fa-calendar-check"></i> 
                <?php 
                    if($action == 'pending') echo 'Pending Bookings';
                    elseif($action == 'confirmed') echo 'Confirmed Bookings';
                    elseif($action == 'cancelled') echo 'Cancelled Bookings';
                    else echo 'All Bookings';
                ?>
            </h2>
            <div class="action-buttons">
                <a href="staff_bookings.php?action=all" class="btn btn-secondary">All</a>
                <a href="staff_bookings.php?action=pending" class="btn btn-warning">Pending</a>
                <a href="staff_bookings.php?action=confirmed" class="btn btn-success">Confirmed</a>
                <a href="staff_bookings.php?action=cancelled" class="btn btn-danger">Cancelled</a>
            </div>
        </div>
        
        <table class="data-table">
            <thead>
                <tr>
                    <th>ID</th>
                    <th>Customer</th>
                    <th>Package</th>
                    <th>Travel Date</th>
                    <th>Persons</th>
                    <th>Total</th>
                    <th>Status</th>
                    <th>Actions</th>
                </tr>
            </thead>
            <tbody>
                <?php while($booking = mysqli_fetch_assoc($bookings)): ?>
                <tr>
                    <td>#<?php echo $booking['id']; ?></td>
                    <td>
                        <?php echo htmlspecialchars($booking['full_name']); ?><br>
                        <small><?php echo htmlspecialchars($booking['email']); ?></small>
                    </td>
                    <td><?php echo htmlspecialchars($booking['package_name']); ?></td>
                    <td><?php echo date('M d, Y', strtotime($booking['travel_date'])); ?></td>
                    <td><?php echo $booking['persons']; ?></td>
                    <td>$<?php echo number_format($booking['total_amount'], 2); ?></td>
                    <td>
                        <span class="status-badge status-<?php echo strtolower($booking['booking_status']); ?>">
                            <?php echo $booking['booking_status']; ?>
                        </span>
                    </td>
                    <td class="action-buttons">
                        <a href="staff_bookings.php?action=<?php echo $action; ?>&view=<?php echo $booking['id']; ?>" class="btn btn-info btn-sm">View</a>
                        <?php if($booking['booking_status'] == 'Pending'): ?>
                            <a href="staff_bookings.php?action=<?php echo $action; ?>&confirm=<?php echo $booking['id']; ?>" class="btn btn-success btn-sm" onclick="return confirm('Confirm this booking?')">Confirm</a>
                            <a href="staff_bookings.php?action=<?php echo $action; ?>&cancel=<?php echo $booking['id']; ?>" class="btn btn-danger btn-sm" onclick="return confirm('Cancel this booking?')">Cancel</a>
                        <?php endif; ?>
                    </td>
                </tr>
                <?php endwhile; ?>
            </tbody>
        </table>
        
        <?php if(mysqli_num_rows($bookings) == 0): ?>
            <div style="text-align: center; padding: 50px; background: white; border-radius: 10px; margin-top: 20px;">
                <i class="fas fa-calendar-times" style="font-size: 50px; color: #ddd;"></i>
                <p>No bookings found.</p>
            </div>
        <?php endif; ?>
    <?php endif; ?>
</div>

<?php include '../includes/footer.php'; ?>