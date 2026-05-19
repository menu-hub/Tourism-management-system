<?php
require_once 'db_connect.php';
include 'includes/header.php';
include 'includes/navbar.php';

$error = '';
$success = '';

if ($_SERVER['REQUEST_METHOD'] == 'POST') {
    if (isLoggedIn()) {
        $customer_id = $_SESSION['user_id'];
        $subject = sanitize($_POST['subject']);
        $message = sanitize($_POST['message']);
        
        $query = "INSERT INTO inquiries (customer_id, subject, message) VALUES ($customer_id, '$subject', '$message')";
        
        if (mysqli_query($conn, $query)) {
            $success = "Your inquiry has been submitted!";
        } else {
            $error = "Failed to submit inquiry.";
        }
    } else {
        $error = "Please login to submit an inquiry.";
    }
}
?>

<div style="max-width: 1200px; margin: 40px auto; padding: 0 20px;">
    <div style="display: grid; grid-template-columns: 1fr 1fr; gap: 50px;">
        <div>
            <h2 style="color: #1A2A4A;">Send Us a Message</h2>
            <?php if($error): ?>
                <div style="background: #f8d7da; color: #721c24; padding: 10px; border-radius: 5px;"><?php echo $error; ?></div>
            <?php endif; ?>
            <?php if($success): ?>
                <div style="background: #d4edda; color: #155724; padding: 10px; border-radius: 5px;"><?php echo $success; ?></div>
            <?php endif; ?>
            <form method="POST">
                <div style="margin-bottom: 15px;">
                    <input type="text" name="subject" placeholder="Subject" required style="width: 100%; padding: 10px; border: 1px solid #ddd; border-radius: 5px;">
                </div>
                <div style="margin-bottom: 15px;">
                    <textarea name="message" rows="6" placeholder="Your message..." required style="width: 100%; padding: 10px; border: 1px solid #ddd; border-radius: 5px;"></textarea>
                </div>
                <button type="submit" style="background: #FFA500; color: white; padding: 12px 30px; border: none; border-radius: 5px; cursor: pointer;">Send Message</button>
            </form>
        </div>
        <div>
            <h2 style="color: #1A2A4A;">Contact Information</h2>
            <p><i class="fas fa-map-marker-alt"></i> Negombo, Sri Lanka</p>
            <p><i class="fas fa-phone"></i> +94 123 456 789</p>
            <p><i class="fas fa-envelope"></i> info@globetrek.com</p>
            <p><i class="fas fa-clock"></i> Mon-Sat: 9:00 AM - 6:00 PM</p>
        </div>
    </div>
</div>

<?php include 'includes/footer.php'; ?>