<?php

// =============================================
// Globetrek Adventures-Landing page (Home Page)
//  Display homepage with hero section,
//  featured packages, and why choose us section
// =============================================

// Connect to database and start session
require_once 'db_connect.php';
// Load page header and navigation bar
include 'includes/header.php';
include 'includes/navbar.php';

//packages from database to display on homepage
$packages_query = "SELECT * FROM packages LIMIT 6";
$packages_result = mysqli_query($conn, $packages_query);
?>

<!-- Hero Section -->
<section style="background: linear-gradient(rgba(0,0,0,0.5), rgba(0,0,0,0.5)), url('https://images.unsplash.com/photo-1469854523086-cc02fe5d8800'); background-size: cover; background-position: center; height: 500px; display: flex; align-items: center; text-align: center; color: white;">
    <div style="max-width: 800px; margin: 0 auto; padding: 20px;">
        <h1 style="font-size: 48px; margin-bottom: 20px;">Discover Your Next Adventure</h1>
        <p style="font-size: 20px; margin-bottom: 30px;">Explore breathtaking destinations with GlobeTrek Adventures</p>
          <!-- Call to action button -->
        <a href="packages.php" style="background: #FFA500; color: white; padding: 15px 30px; text-decoration: none; border-radius: 5px; font-size: 18px;">View Packages →</a>
    </div>
</section>

<!-- Featured Packages -->
<section style="padding: 60px 20px; max-width: 1200px; margin: 0 auto;">
    <h2 style="text-align: center; color: #1A2A4A; margin-bottom: 40px;">✨Featured Tour Packages✨</h2>
    <!-- Grid container for package cards (responsive layout) -->
    <div style="display: grid; grid-template-columns: repeat(auto-fit, minmax(350px, 1fr)); gap: 30px;">
        <?php while($package = mysqli_fetch_assoc($packages_result)): ?>
        <div style="border: 1px solid #ddd; border-radius: 10px; overflow: hidden; box-shadow: 0 2px 5px rgba(0,0,0,0.1);">

            <!-- Package Image Area  -->
          
            <div style="height: 150px; overflow: hidden;">
    <img src="<?php echo $package['image']; ?>" alt="<?php echo $package['package_name']; ?>" style="width: 100%; height: 100%; object-fit: cover;">
</div>

            <div style="padding: 20px;">
                <h3 style="color: #1A2A4A;"><?php echo $package['package_name']; ?></h3>
                <p><i class="fas fa-map-marker-alt"></i> <?php echo $package['destination']; ?></p>
                <p><i class="fas fa-clock"></i> <?php echo $package['duration']; ?></p>
                <p style="font-size: 24px; color: #FFA500; font-weight: bold;">$<?php echo number_format($package['price'], 2); ?></p>

                 <!-- View Details Button (links to package detail page) -->
                <a href="package_detail.php?id=<?php echo $package['id']; ?>" style="background: #FFA500; color: white; padding: 10px 20px; text-decoration: none; border-radius: 5px; display: inline-block;">View Details</a>
            </div>
        </div>
        <?php endwhile; ?>
    </div>
</section>

<!-- Why Choose Us -->
<section style="background: #f5f5f5; padding: 60px 20px;">
    <div style="max-width: 1200px; margin: 0 auto; text-align: center;">
        <h2 style="color: #1A2A4A; margin-bottom: 40px;">Why Choose GlobeTrek?</h2>
        <div style="display: grid; grid-template-columns: repeat(auto-fit, minmax(250px, 1fr)); gap: 30px;">
            <div>
                <i class="fas fa-passport" style="font-size: 50px; color: #87CEEB;"></i>
                <h3>Best Price Guarantee</h3>
                <p>Competitive prices with no hidden charges</p>
            </div>
            <div>
                <i class="fas fa-headset" style="font-size: 50px; color: #87CEEB;"></i>
                <h3>24/7 Support</h3>
                <p>We're here to help you anytime</p>
            </div>
            <div>
                <i class="fas fa-shield-alt" style="font-size: 50px; color: #87CEEB;"></i>
                <h3>Secure Booking</h3>
                <p>Safe and secure payment processing</p>
            </div>
        </div>
    </div>
</section>

<?php include 'includes/footer.php'; ?>