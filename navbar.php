<?php
// ============================================
// Navigation Bar - Global Site Navigation Component
// Displays different menu items based on user login status and role
// ============================================
$current_page = basename($_SERVER['PHP_SELF']);
?>
<!-- Navigation Bar -->
<nav style="background: #122b61; padding: 15px 0; position: sticky; top: 0; z-index: 1000;">
    <div style="max-width: 1200px; margin: 0 auto; padding: 0 20px;">
        <div style="display: flex; justify-content: space-between; align-items: center; flex-wrap: wrap;">
            <div>
                <a href="index.php" style="color: white; font-size: 24px; font-weight: bold; text-decoration: none;">
                    🌍 GlobeTrek
                </a>
            </div>

            <!-- Public Links-->
            <div style="display: flex; gap: 20px; flex-wrap: wrap;">
                <a href="index.php" style="color: white; text-decoration: none;">Home</a>
                <a href="packages.php" style="color: white; text-decoration: none;">Packages</a>
                <a href="about.php" style="color: white; text-decoration: none;">About</a>
                <a href="contact.php" style="color: white; text-decoration: none;">Contact</a>

                <?php if(isLoggedIn()): ?>
                    <!----admin link---->
                    <?php if(hasRole('admin')): ?>
                        <a href="admin/admin_dashboard.php" style="color: #FFA500; text-decoration: none;">Admin Panel</a>
                    <!-----staff link---->
                    <?php elseif(hasRole('staff')): ?>
                         <a href="staff/staff_dashboard.php" style="color: #FFA500; text-decoration: none;">Staff Panel</a>
                    <!----customer link---->
                    <?php elseif(hasRole('customer')): ?>
    <a href="customer/customer_dashboard.php" style="color: #FFA500; text-decoration: none;">Customer Panel</a>
    <a href="my_bookings.php" style="color: #FFA500; text-decoration: none;">📋 My Bookings</a>
                    <!-----logout link ----->
                    <?php endif; ?>
                    <a href="logout.php" style="color: #FFA500; text-decoration: none;">Logout</a>
                
                    <!----login/register--->
                <?php else: ?>
                    <a href="login.php" style="color: white; text-decoration: none;">Login</a>
                    <a href="register.php" style="color: white; text-decoration: none;">Register</a>
                <?php endif; ?>
            </div>
        </div>
    </div>
</nav>