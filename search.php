<?php
require_once 'db_connect.php';
include 'includes/header.php';
include 'includes/navbar.php';

$search = isset($_GET['search']) ? sanitize($_GET['search']) : '';
$query = "SELECT * FROM packages WHERE package_name LIKE '%$search%' OR destination LIKE '%$search%'";
$result = mysqli_query($conn, $query);
?>

<div style="max-width: 1200px; margin: 40px auto; padding: 0 20px;">
    <h2>Search Results for: "<?php echo $search; ?>"</h2>
    <p>Found <?php echo mysqli_num_rows($result); ?> packages</p>
    
    <div style="display: grid; grid-template-columns: repeat(auto-fit, minmax(350px, 1fr)); gap: 30px; margin-top: 30px;">
        <?php while($package = mysqli_fetch_assoc($result)): ?>
        <div style="border: 1px solid #ddd; border-radius: 10px; padding: 20px;">
            <h3><?php echo $package['package_name']; ?></h3>
            <p><i class="fas fa-map-marker-alt"></i> <?php echo $package['destination']; ?></p>
            <p style="font-size: 20px; color: #FFA500;">$<?php echo number_format($package['price'], 2); ?></p>
            <a href="package_detail.php?id=<?php echo $package['id']; ?>" style="background: #FFA500; color: white; padding: 10px 20px; text-decoration: none; border-radius: 5px;">View Details</a>
        </div>
        <?php endwhile; ?>
    </div>
</div>

<?php include 'includes/footer.php'; ?>