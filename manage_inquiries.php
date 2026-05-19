<?php
// ============================================
// Manage Inquiries 
// Allows administrators to view customer inquiries and send replies
// ============================================
require_once '../db_connect.php';

// Check if user is logged in and has admin privileges
if (!isLoggedIn() || !hasRole('admin')) {
    redirect('../login.php');
}

include '../includes/header.php';
include '../includes/navbar.php';

// Handle reply
// Check if form was submitted via POST method and reply field exists
        if ($_SERVER['REQUEST_METHOD'] == 'POST' && isset($_POST['reply'])) {
            $id = (int)$_POST['id'];
            // Sanitize the reply text
             $reply = sanitize($_POST['reply']);
             mysqli_query($conn, "UPDATE inquiries SET reply = '$reply' WHERE id = $id");
      redirect('manage_inquiries.php');
}    

//All Inquiries with Customer Information
$inquiries = mysqli_query($conn, "SELECT i.*, u.full_name, u.email 
                                   FROM inquiries i 
                                   JOIN users u ON i.customer_id = u.id 
                                   ORDER BY i.created_at DESC");
?>
<!------ Manage Inquiries HTML Interface ----- -->
<div style="max-width: 1200px; margin: 40px auto; padding: 0 20px;">
    <h2 style="color: #1A2A4A;">Customer Inquiries</h2>
    
    <?php while($inquiry = mysqli_fetch_assoc($inquiries)): ?>
    <div style="background: white; padding: 20px; margin-bottom: 20px; border-radius: 10px;">
        <p><strong>From:</strong> <?php echo $inquiry['full_name']; ?> (<?php echo $inquiry['email']; ?>)</p>
        <p><strong>Subject:</strong> <?php echo $inquiry['subject']; ?></p>
        <p><strong>Message:</strong> <?php echo nl2br($inquiry['message']); ?></p>
        
        <?php if($inquiry['reply']): ?>
            <div style="background: #d4edda; padding: 10px; border-radius: 5px; margin-top: 10px;">
                <strong>Your Reply:</strong> <?php echo nl2br($inquiry['reply']); ?>
            </div>
        <?php else: ?>
            <form method="POST" style="margin-top: 15px;">
                <input type="hidden" name="id" value="<?php echo $inquiry['id']; ?>">
                <textarea name="reply" rows="3" placeholder="Type your reply here..." required style="width: 100%; padding: 10px; border: 1px solid #ddd; border-radius: 5px;"></textarea>
                <button type="submit" style="background: #FFA500; color: white; padding: 10px 20px; border: none; border-radius: 5px; margin-top: 10px;">Send Reply</button>
            </form>
        <?php endif; ?>
    </div>
    <?php endwhile; ?>
</div>

<?php include '../includes/footer.php'; ?>