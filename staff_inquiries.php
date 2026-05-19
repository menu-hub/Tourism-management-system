<?php
require_once '../db_connect.php';

if (!isLoggedIn() || !hasRole('staff')) {
    redirect('../login.php');
}

include '../includes/header.php';
include '../includes/navbar.php';

$action = isset($_GET['action']) ? $_GET['action'] : 'all';

// ========== REPLY TO INQUIRY ==========
if ($_SERVER['REQUEST_METHOD'] == 'POST' && isset($_POST['reply'])) {
    $id = (int)$_POST['id'];
    $reply = sanitize($_POST['reply']);
    mysqli_query($conn, "UPDATE inquiries SET reply = '$reply' WHERE id = $id");
    redirect('staff_inquiries.php?action=' . $action);
}

// ========== VIEW INQUIRY DETAILS ==========
if (isset($_GET['view'])) {
    $id = (int)$_GET['view'];
    $inquiry_detail = mysqli_query($conn, "SELECT i.*, u.full_name, u.email, u.phone 
                                            FROM inquiries i 
                                            JOIN users u ON i.customer_id = u.id 
                                            WHERE i.id = $id");
    $detail = mysqli_fetch_assoc($inquiry_detail);
}

// ========== FILTER INQUIRIES ==========
$filter = '';
if ($action == 'pending') $filter = "WHERE reply IS NULL";
elseif ($action == 'replied') $filter = "WHERE reply IS NOT NULL";

$inquiries = mysqli_query($conn, "SELECT i.*, u.full_name, u.email 
                                   FROM inquiries i 
                                   JOIN users u ON i.customer_id = u.id 
                                   $filter
                                   ORDER BY i.created_at DESC");
?>

<div class="staff-container">
    <?php if(isset($_GET['view']) && isset($detail)): ?>
        <!-- VIEW INQUIRY DETAILS & REPLY -->
        <div class="form-container">
            <h2 style="color: #1A2A4A;"><i class="fas fa-envelope"></i> Inquiry Details</h2>
            
            <div style="margin-bottom: 20px;">
                <p><strong>From:</strong> <?php echo $detail['full_name']; ?> (<?php echo $detail['email']; ?>)</p>
                <p><strong>Phone:</strong> <?php echo $detail['phone']; ?></p>
                <p><strong>Subject:</strong> <?php echo htmlspecialchars($detail['subject']); ?></p>
                <p><strong>Date:</strong> <?php echo date('F j, Y, g:i a', strtotime($detail['created_at'])); ?></p>
                <hr>
                <p><strong>Message:</strong></p>
                <div class="inquiry-message">
                    <?php echo nl2br(htmlspecialchars($detail['message'])); ?>
                </div>
                
                <?php if($detail['reply']): ?>
                    <div class="inquiry-reply">
                        <strong><i class="fas fa-reply"></i> Your Reply:</strong>
                        <p style="margin-top: 10px;"><?php echo nl2br(htmlspecialchars($detail['reply'])); ?></p>
                    </div>
                <?php endif; ?>
            </div>
            
            <?php if(!$detail['reply']): ?>
                <form method="POST">
                    <input type="hidden" name="id" value="<?php echo $detail['id']; ?>">
                    <div class="form-group">
                        <label>Reply to Customer:</label>
                        <textarea name="reply" rows="5" required placeholder="Type your reply here..." style="width: 100%; padding: 10px; border: 1px solid #ddd; border-radius: 5px;"></textarea>
                    </div>
                    <button type="submit" class="btn btn-primary" style="width: 100%;"><i class="fas fa-paper-plane"></i> Send Reply</button>
                    <a href="staff_inquiries.php?action=<?php echo $action; ?>" class="btn btn-secondary" style="width: 100%; text-align: center; margin-top: 10px;">Back</a>
                </form>
            <?php else: ?>
                <a href="staff_inquiries.php?action=<?php echo $action; ?>" class="btn btn-secondary" style="width: 100%; text-align: center;">Back to Inquiries</a>
            <?php endif; ?>
        </div>
        
    <?php else: ?>
        <!-- INQUIRIES LIST -->
        <div class="section-header">
            <h2 style="color: #1A2A4A;">
                <i class="fas fa-envelope"></i> 
                <?php 
                    if($action == 'pending') echo 'Pending Inquiries';
                    elseif($action == 'replied') echo 'Replied Inquiries';
                    else echo 'All Inquiries';
                ?>
            </h2>
            <div class="action-buttons">
                <a href="staff_inquiries.php?action=all" class="btn btn-secondary">All</a>
                <a href="staff_inquiries.php?action=pending" class="btn btn-warning">Pending</a>
                <a href="staff_inquiries.php?action=replied" class="btn btn-success">Replied</a>
            </div>
        </div>
        
        <?php while($inquiry = mysqli_fetch_assoc($inquiries)): ?>
        <div class="inquiry-card">
            <div class="inquiry-header">
                <div>
                    <strong><i class="fas fa-user"></i> <?php echo htmlspecialchars($inquiry['full_name']); ?></strong>
                    <br><small><?php echo htmlspecialchars($inquiry['email']); ?></small>
                </div>
                <div>
                    <span class="status-badge <?php echo $inquiry['reply'] ? 'status-confirmed' : 'status-pending'; ?>">
                        <?php echo $inquiry['reply'] ? 'Replied' : 'Pending'; ?>
                    </span>
                </div>
            </div>
            <p><strong>Subject:</strong> <?php echo htmlspecialchars($inquiry['subject']); ?></p>
            <p><strong>Date:</strong> <?php echo date('M d, Y', strtotime($inquiry['created_at'])); ?></p>
            <p><?php echo substr(htmlspecialchars($inquiry['message']), 0, 100); ?>...</p>
            <div class="action-buttons" style="margin-top: 15px;">
                <a href="staff_inquiries.php?action=<?php echo $action; ?>&view=<?php echo $inquiry['id']; ?>" class="btn btn-info">View Details</a>
                <?php if(!$inquiry['reply']): ?>
                    <a href="staff_inquiries.php?action=<?php echo $action; ?>&view=<?php echo $inquiry['id']; ?>" class="btn btn-primary">Reply Now</a>
                <?php endif; ?>
            </div>
        </div>
        <?php endwhile; ?>
        
        <?php if(mysqli_num_rows($inquiries) == 0): ?>
            <div style="text-align: center; padding: 50px; background: white; border-radius: 10px;">
                <i class="fas fa-inbox" style="font-size: 50px; color: #ddd;"></i>
                <p>No inquiries found.</p>
            </div>
        <?php endif; ?>
    <?php endif; ?>
</div>

<?php include '../includes/footer.php'; ?>