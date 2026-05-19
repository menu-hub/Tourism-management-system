<?php
// =============================================
// package_detail
// PURPOSE: Show detailed information of a package
// =============================================

//database connection and session
require_once 'db_connect.php';
//header and navigation bar
include 'includes/header.php';
include 'includes/navbar.php';

$id = isset($_GET['id']) ? (int)$_GET['id'] : 0;
//packege data from database
$query = "SELECT * FROM packages WHERE id = $id";
$result = mysqli_query($conn, $query);
$package = mysqli_fetch_assoc($result);

//if packege not found,go back to packeges page
if (!$package) {
    redirect('packages.php');
}
?>
<!-- PAGE HTML STARTS HERE-->
<div style="max-width: 1200px; margin: 40px auto; padding: 0 20px;">

    <!--Two column layout: Image | Details-->
    <div style="display: grid; grid-template-columns: 1fr 1fr; gap: 40px;">

        <!--Package Image -->
        <div style="height: 400px; border-radius: 10px; overflow: hidden;">
    <img src="<?php echo $package['image']; ?>" alt="<?php echo $package['package_name']; ?>" style="width: 100%; height: 100%; object-fit: cover;">
</div>
        
        <!--Package Details-->
        <div>
            <h1 style="color: #1A2A4A;"><?php echo $package['package_name']; ?></h1>
            <p><i class="fas fa-map-marker-alt"></i> <?php echo $package['destination']; ?></p>
            <p><i class="fas fa-clock"></i> <?php echo $package['duration']; ?></p>
            <p style="font-size: 32px; color: #FFA500; font-weight: bold;">$<?php echo number_format($package['price'], 2); ?></p>
            <hr>
            <h3>Description</h3>
            <p><?php echo nl2br($package['description']); ?></p>
            
             <!-- BOOKING BUTTON - Shows only for customers -->
            <?php if(isLoggedIn() && hasRole('customer')): ?>
                <a href="book_package.php?id=<?php echo $package['id']; ?>" style="background: #1424d4; color: white; padding: 15px 30px; text-decoration: none; border-radius: 5px; display: inline-block; margin-top: 20px;">Book Now →</a>
            <?php elseif(!isLoggedIn()): ?>
                <a href="login.php" style="background: #a40b0b; color: #b410d9; padding: 15px 30px; text-decoration: none; border-radius: 5px; display: inline-block; margin-top: 20px;">Login to Book</a>
            <?php endif; ?>
        </div>
    </div>
</div>

<?php include 'includes/footer.php'; ?>