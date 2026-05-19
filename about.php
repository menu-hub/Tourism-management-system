<?php
// ============================================
// About Us Page - Company Information
// Displays company story, mission, and values to website visitors
// ============================================
include 'includes/header.php';
include 'includes/navbar.php';
?>
<!-- About Us Page Main -->
<div style="max-width: 1200px; margin: 40px auto; padding: 0 20px;">
    <h1 style="text-align: center; color: #1A2A4A;">About GlobeTrek Adventures</h1>
    
     <!-- ===== COMPANY STORY SECTION ===== -->
    <div style="display: grid; grid-template-columns: 1fr 1fr; gap: 50px; margin: 40px 0;">
        <div>
            <h3>Our Story</h3>
            <p>GlobeTrek Adventures was founded in Negombo, Sri Lanka, with a vision to provide unforgettable travel experiences. We specialize in creating personalized tour packages that showcase the beauty and culture of destinations worldwide.</p>
            <p>With years of experience in the tourism industry, our team ensures every journey is seamless, enjoyable, and memorable.</p>
        </div>
<!-- RIGHT COLUMN - Visual Element with Local travel.jpeg Image -->
<div style="background: #87CEEB; height: 300px; border-radius: 10px; overflow: hidden;">
    <img src="assets/images/maldi.jpeg" alt="Travel destination" style="width: 100%; height: 100%; object-fit: cover;">
</div>
    </div>
    
    <div style="background: #1A2A4A; color: white; text-align: center; padding: 40px; border-radius: 10px;">
        <h2>Ready to Start Your Adventure?</h2>
        <a href="contact.php" style="background: #FFA500; color: white; padding: 12px 30px; text-decoration: none; border-radius: 5px; display: inline-block; margin-top: 20px;">Contact Us</a>
    </div>
</div>

<?php include 'includes/footer.php'; ?>