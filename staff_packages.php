<?php
require_once '../db_connect.php';

if (!isLoggedIn() || !hasRole('staff')) {
    redirect('../login.php');
}

include '../includes/header.php';
include '../includes/navbar.php';

$action = isset($_GET['action']) ? $_GET['action'] : 'manage';
$error = '';
$success = '';

// ========== ADD PACKAGE ==========
if ($action == 'add' && $_SERVER['REQUEST_METHOD'] == 'POST') {
    $package_name = sanitize($_POST['package_name']);
    $destination = sanitize($_POST['destination']);
    $duration = sanitize($_POST['duration']);
    $price = (float)$_POST['price'];
    $description = sanitize($_POST['description']);
    
    $query = "INSERT INTO packages (package_name, destination, duration, price, description) 
              VALUES ('$package_name', '$destination', '$duration', $price, '$description')";
    
    if (mysqli_query($conn, $query)) {
        $success = "Package added successfully!";
        echo "<script>setTimeout(function(){ window.location.href = 'staff_packages.php?action=manage'; }, 1500);</script>";
    } else {
        $error = "Error: " . mysqli_error($conn);
    }
}

// ========== EDIT PACKAGE ==========
if ($action == 'edit' && isset($_GET['id'])) {
    $id = (int)$_GET['id'];
    $result = mysqli_query($conn, "SELECT * FROM packages WHERE id = $id");
    $package = mysqli_fetch_assoc($result);
    
    if (!$package) {
        redirect('staff_packages.php?action=manage');
    }
    
    if ($_SERVER['REQUEST_METHOD'] == 'POST') {
        $package_name = sanitize($_POST['package_name']);
        $destination = sanitize($_POST['destination']);
        $duration = sanitize($_POST['duration']);
        $price = (float)$_POST['price'];
        $description = sanitize($_POST['description']);
        
        $update = "UPDATE packages SET package_name='$package_name', destination='$destination', duration='$duration', price=$price, description='$description' WHERE id=$id";
        mysqli_query($conn, $update);
        $success = "Package updated successfully!";
        echo "<script>setTimeout(function(){ window.location.href = 'staff_packages.php?action=manage'; }, 1500);</script>";
    }
}

// ========== DELETE PACKAGE ==========
if ($action == 'delete' && isset($_GET['id'])) {
    $id = (int)$_GET['id'];
    mysqli_query($conn, "DELETE FROM packages WHERE id = $id");
    redirect('staff_packages.php?action=manage');
}

// ========== SEARCH PACKAGES ==========
$search = isset($_GET['search']) ? sanitize($_GET['search']) : '';
$where = $search ? "WHERE package_name LIKE '%$search%' OR destination LIKE '%$search%'" : "";
$packages = mysqli_query($conn, "SELECT * FROM packages $where ORDER BY created_at DESC");
?>

<div class="staff-container">
    <?php if($action == 'add'): ?>
        <!-- ADD PACKAGE FORM -->
        <div class="form-container">
            <h2 style="color: #1A2A4A; text-align: center; margin-bottom: 20px;">
                <i class="fas fa-plus-circle"></i> Add New Package
            </h2>
            <?php if($success): ?>
                <div class="alert-success"><?php echo $success; ?></div>
            <?php endif; ?>
            <?php if($error): ?>
                <div class="alert-error"><?php echo $error; ?></div>
            <?php endif; ?>
            <form method="POST">
                <div class="form-group">
                    <label>Package Name *</label>
                    <input type="text" name="package_name" required>
                </div>
                <div class="form-group">
                    <label>Destination *</label>
                    <input type="text" name="destination" required>
                </div>
                <div class="form-group">
                    <label>Duration</label>
                    <input type="text" name="duration" placeholder="e.g., 5 Days / 4 Nights">
                </div>
                <div class="form-group">
                    <label>Price (USD) *</label>
                    <input type="number" step="0.01" name="price" required>
                </div>
                <div class="form-group">
                    <label>Description</label>
                    <textarea name="description" rows="5"></textarea>
                </div>
                <button type="submit" class="btn btn-primary" style="width: 100%;"><i class="fas fa-save"></i> Add Package</button>
                <a href="staff_packages.php?action=manage" class="btn btn-secondary" style="width: 100%; text-align: center; margin-top: 10px;">Cancel</a>
            </form>
        </div>
        
    <?php elseif($action == 'edit' && isset($package)): ?>
        <!-- EDIT PACKAGE FORM -->
        <div class="form-container">
            <h2 style="color: #1A2A4A; text-align: center; margin-bottom: 20px;">
                <i class="fas fa-edit"></i> Edit Package
            </h2>
            <?php if($success): ?>
                <div class="alert-success"><?php echo $success; ?></div>
            <?php endif; ?>
            <form method="POST">
                <div class="form-group">
                    <label>Package Name *</label>
                    <input type="text" name="package_name" value="<?php echo htmlspecialchars($package['package_name']); ?>" required>
                </div>
                <div class="form-group">
                    <label>Destination *</label>
                    <input type="text" name="destination" value="<?php echo htmlspecialchars($package['destination']); ?>" required>
                </div>
                <div class="form-group">
                    <label>Duration</label>
                    <input type="text" name="duration" value="<?php echo htmlspecialchars($package['duration']); ?>">
                </div>
                <div class="form-group">
                    <label>Price (USD) *</label>
                    <input type="number" step="0.01" name="price" value="<?php echo $package['price']; ?>" required>
                </div>
                <div class="form-group">
                    <label>Description</label>
                    <textarea name="description" rows="5"><?php echo htmlspecialchars($package['description']); ?></textarea>
                </div>
                <button type="submit" class="btn btn-primary" style="width: 100%;"><i class="fas fa-save"></i> Update Package</button>
                <a href="staff_packages.php?action=manage" class="btn btn-secondary" style="width: 100%; text-align: center; margin-top: 10px;">Cancel</a>
            </form>
        </div>
        
    <?php else: ?>
        <!-- MANAGE PACKAGES LIST -->
        <div class="section-header">
            <h2 style="color: #1A2A4A;"><i class="fas fa-box"></i> Manage Packages</h2>
            <a href="staff_packages.php?action=add" class="btn btn-primary"><i class="fas fa-plus"></i> Add New Package</a>
        </div>
        
        <!-- Search Bar -->
        <div class="search-bar">
            <form method="GET" style="display: flex; gap: 10px; width: 100%;">
                <input type="hidden" name="action" value="manage">
                <input type="text" name="search" placeholder="Search by package name or destination..." value="<?php echo htmlspecialchars($search); ?>">
                <button type="submit" class="btn btn-primary"><i class="fas fa-search"></i> Search</button>
                <?php if($search): ?>
                    <a href="staff_packages.php?action=manage" class="btn btn-secondary">Clear</a>
                <?php endif; ?>
            </form>
        </div>
        
        <!-- Packages Grid -->
        <div class="packages-grid">
            <?php while($package = mysqli_fetch_assoc($packages)): ?>
            <div class="package-card">
                <div class="package-image">
                    <i class="fas fa-umbrella-beach" style="font-size: 60px; color: #1A2A4A;"></i>
                </div>
                <div class="package-info">
                    <h3 class="package-title"><?php echo htmlspecialchars($package['package_name']); ?></h3>
                    <p><i class="fas fa-map-marker-alt"></i> <?php echo htmlspecialchars($package['destination']); ?></p>
                    <p><i class="fas fa-clock"></i> <?php echo htmlspecialchars($package['duration']); ?></p>
                    <p class="package-price">$<?php echo number_format($package['price'], 2); ?></p>
                    <p><?php echo substr(htmlspecialchars($package['description']), 0, 80); ?>...</p>
                    <hr>
                    <div class="action-buttons">
                        <a href="staff_packages.php?action=edit&id=<?php echo $package['id']; ?>" class="btn btn-warning"><i class="fas fa-edit"></i> Edit</a>
                        <a href="staff_packages.php?action=delete&id=<?php echo $package['id']; ?>" class="btn btn-danger" onclick="return confirm('Delete this package?')"><i class="fas fa-trash"></i> Delete</a>
                    </div>
                </div>
            </div>
            <?php endwhile; ?>
        </div>
        
        <?php if(mysqli_num_rows($packages) == 0): ?>
            <div style="text-align: center; padding: 50px; background: white; border-radius: 10px;">
                <i class="fas fa-box-open" style="font-size: 50px; color: #ddd;"></i>
                <p>No packages found.</p>
                <a href="staff_packages.php?action=add" class="btn btn-primary">Add Your First Package</a>
            </div>
        <?php endif; ?>
    <?php endif; ?>
</div>

<?php include '../includes/footer.php'; ?>