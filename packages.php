<?php
require_once 'db_connect.php';
include 'includes/header.php';
include 'includes/navbar.php';

$query = "SELECT * FROM packages ORDER BY created_at DESC";
$result = mysqli_query($conn, $query);
?>

<div style="max-width: 1200px; margin: 40px auto; padding: 0 20px;">
    <h2 style="text-align: center; color: #1A2A4A; margin-bottom: 40px;">All Tour Packages</h2>
    
    <div style="display: grid; grid-template-columns: repeat(auto-fit, minmax(350px, 1fr)); gap: 30px;">
        <?php while($package = mysqli_fetch_assoc($result)): ?>
        <div style="border: 1px solid #ddd; border-radius: 10px; overflow: hidden; box-shadow: 0 2px 5px rgba(0,0,0,0.1);">
            <div style="height: 200px; overflow: hidden;">
    <img src="<?php echo $package['image']; ?>" alt="<?php echo $package['package_name']; ?>" style="width: 100%; height: 100%; object-fit: cover;">
</div>
            <div style="padding: 20px;">
                <h3><?php echo $package['package_name']; ?></h3>
                <p><i class="fas fa-map-marker-alt"></i> <?php echo $package['destination']; ?></p>
                <p><i class="fas fa-clock"></i> <?php echo $package['duration']; ?></p>
                <p style="font-size: 20px; color: #FFA500; font-weight: bold;">$<?php echo number_format($package['price'], 2); ?></p>
                <a href="package_detail.php?id=<?php echo $package['id']; ?>" style="background: #FFA500; color: white; padding: 10px 20px; text-decoration: none; border-radius: 5px; display: inline-block;">View Details</a>
            </div>
        </div>
        <?php endwhile; ?>
    </div>
</div>

<?php include 'includes/footer.php'; ?>