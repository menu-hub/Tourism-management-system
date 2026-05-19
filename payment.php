<?php
require_once 'db_connect.php';
include 'includes/header.php';
include 'includes/navbar.php';

if (!isLoggedIn()) {
    redirect('login.php');
}

$booking_id = isset($_GET['booking_id']) ? (int)$_GET['booking_id'] : 0;
$query = "SELECT b.*, p.package_name FROM bookings b 
          JOIN packages p ON b.package_id = p.id 
          WHERE b.id = $booking_id AND b.customer_id = {$_SESSION['user_id']}";
$result = mysqli_query($conn, $query);
$booking = mysqli_fetch_assoc($result);

if (!$booking) {
    redirect('customer/customer_dashboard.php');
}

$error = '';
$success = '';

if ($_SERVER['REQUEST_METHOD'] == 'POST') {
    $card_number = $_POST['card_number'];
    $cvv = $_POST['cvv'];
    
    if (!empty($card_number) && !empty($cvv)) {
        mysqli_query($conn, "UPDATE payments SET payment_method = 'Card', payment_status = 'Paid', payment_date = NOW() WHERE booking_id = $booking_id");
        mysqli_query($conn, "UPDATE bookings SET booking_status = 'Confirmed' WHERE id = $booking_id");
        $success = "Payment successful! Your booking is confirmed.";
        header("refresh:2; url=customer/customer_dashboard.php");
    } else {
        $error = "Payment failed. Please check your card details.";
    }
}
?>

<div style="max-width: 500px; margin: 50px auto; padding: 30px; background: white; border-radius: 10px; box-shadow: 0 2px 10px rgba(0,0,0,0.1);">
    <h2 style="color: #1A2A4A;">Complete Payment</h2>
    <div style="background: #f5f5f5; padding: 15px; border-radius: 5px; margin-bottom: 20px;">
        <p><strong>Package:</strong> <?php echo $booking['package_name']; ?></p>
        <p><strong>Travel Date:</strong> <?php echo $booking['travel_date']; ?></p>
        <p><strong>Persons:</strong> <?php echo $booking['persons']; ?></p>
        <p><strong>Total:</strong> <span style="color: #FFA500; font-size: 24px;">$<?php echo number_format($booking['total_amount'], 2); ?></span></p>
    </div>
    
    <?php if($error): ?>
        <div style="background: #f8d7da; color: #721c24; padding: 10px; border-radius: 5px;"><?php echo $error; ?></div>
    <?php endif; ?>
    
    <form method="POST">
        <div style="margin-bottom: 15px;">
            <label>Card Number</label>
            <input type="text" name="card_number" required placeholder="1234 5678 9012 3456" style="width: 100%; padding: 10px; border: 1px solid #ddd; border-radius: 5px;">
        </div>
        <div style="display: grid; grid-template-columns: 1fr 1fr; gap: 15px;">
            <div>
                <label>Expiry Date</label>
                <input type="text" name="expiry" required placeholder="MM/YY" style="width: 100%; padding: 10px; border: 1px solid #ddd; border-radius: 5px;">
            </div>
            <div>
                <label>CVV</label>
                <input type="password" name="cvv" required placeholder="123" style="width: 100%; padding: 10px; border: 1px solid #ddd; border-radius: 5px;">
            </div>
        </div>
        <button type="submit" style="background: #FFA500; color: white; padding: 12px; border: none; border-radius: 5px; width: 100%; cursor: pointer; margin-top: 20px;">Pay Now</button>
    </form>
</div>

<?php include 'includes/footer.php'; ?>