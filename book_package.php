<?php
require_once 'db_connect.php';
include 'includes/header.php';
include 'includes/navbar.php';

if (!isLoggedIn() || !hasRole('customer')) {
    redirect('login.php');
}

$package_id = isset($_GET['id']) ? (int)$_GET['id'] : 0;
$query = "SELECT * FROM packages WHERE id = $package_id";
$result = mysqli_query($conn, $query);
$package = mysqli_fetch_assoc($result);

if (!$package) {
    redirect('packages.php');
}

// Get hotels and vehicles from your existing tables
$hotels_query = "SELECT * FROM hotels ORDER BY hotel_name";
$hotels_result = mysqli_query($conn, $hotels_query);

$vehicles_query = "SELECT * FROM vehicles ORDER BY vehicle_type";
$vehicles_result = mysqli_query($conn, $vehicles_query);

$error = '';

if ($_SERVER['REQUEST_METHOD'] == 'POST') {
    $travel_date = sanitize($_POST['travel_date']);
    $persons = (int)$_POST['persons'];
    $hotel_id = !empty($_POST['hotel_id']) ? (int)$_POST['hotel_id'] : 'NULL';
    $vehicle_id = !empty($_POST['vehicle_id']) ? (int)$_POST['vehicle_id'] : 'NULL';
    
    // Calculate total with hotel and vehicle
    $total_amount = $package['price'] * $persons;
    
    // Add hotel cost if selected
    if ($hotel_id != 'NULL') {
        $hotel_query = "SELECT price_per_night FROM hotels WHERE id = $hotel_id";
        $hotel_result = mysqli_query($conn, $hotel_query);
        $hotel = mysqli_fetch_assoc($hotel_result);
        if ($hotel) {
            $duration_nights = (int)filter_var($package['duration'], FILTER_SANITIZE_NUMBER_INT);
            if ($duration_nights == 0) $duration_nights = 3;
            $total_amount += $hotel['price_per_night'] * $duration_nights;
        }
    }
    
    // Add vehicle cost if selected
    if ($vehicle_id != 'NULL') {
        $vehicle_query = "SELECT price_per_day FROM vehicles WHERE id = $vehicle_id";
        $vehicle_result = mysqli_query($conn, $vehicle_query);
        $vehicle = mysqli_fetch_assoc($vehicle_result);
        if ($vehicle) {
            $duration_days = (int)filter_var($package['duration'], FILTER_SANITIZE_NUMBER_INT);
            if ($duration_days == 0) $duration_days = 3;
            $total_amount += $vehicle['price_per_day'] * $duration_days;
        }
    }
    
    $customer_id = $_SESSION['user_id'];
    
    $hotel_value = ($hotel_id == 'NULL') ? 'NULL' : $hotel_id;
    $vehicle_value = ($vehicle_id == 'NULL') ? 'NULL' : $vehicle_id;
    
    $query = "INSERT INTO bookings (customer_id, package_id, booking_date, travel_date, persons, total_amount, hotel_id, vehicle_id, booking_status) 
              VALUES ($customer_id, $package_id, CURDATE(), '$travel_date', $persons, $total_amount, $hotel_value, $vehicle_value, 'Pending')";
    
    if (mysqli_query($conn, $query)) {
        $booking_id = mysqli_insert_id($conn);
        $payment_query = "INSERT INTO payments (booking_id, amount, payment_status) VALUES ($booking_id, $total_amount, 'Pending')";
        mysqli_query($conn, $payment_query);
        redirect("payment.php?booking_id=$booking_id");
    } else {
        $error = "Booking failed: " . mysqli_error($conn);
    }
}

// Extract number of days from duration
$duration_days = (int)filter_var($package['duration'], FILTER_SANITIZE_NUMBER_INT);
if ($duration_days == 0) $duration_days = 3;
?>

<div style="max-width: 800px; margin: 50px auto; padding: 30px; background: white; border-radius: 10px; box-shadow: 0 2px 10px rgba(0,0,0,0.1);">
    <h2 style="color: #1A2A4A;">Book Package</h2>
    <div style="background: #f5f5f5; padding: 15px; border-radius: 5px; margin-bottom: 20px;">
        <h3><?php echo $package['package_name']; ?></h3>
        <p>📍 Destination: <?php echo $package['destination']; ?></p>
        <p>⏱️ Duration: <?php echo $package['duration']; ?></p>
        <p>💰 Base Price per person: $<?php echo number_format($package['price'], 2); ?></p>
    </div>
    
    <?php if($error): ?>
        <div style="background: #f8d7da; color: #721c24; padding: 10px; border-radius: 5px; margin-bottom: 20px;"><?php echo $error; ?></div>
    <?php endif; ?>
    
    <form method="POST" id="bookingForm">
        <div style="margin-bottom: 15px;">
            <label>📅 Travel Date *</label>
            <input type="date" name="travel_date" required min="<?php echo date('Y-m-d'); ?>" style="width: 100%; padding: 10px; border: 1px solid #ddd; border-radius: 5px;">
        </div>
        
        <div style="margin-bottom: 15px;">
            <label>👥 Number of Persons *</label>
            <input type="number" name="persons" id="persons" min="1" max="20" required style="width: 100%; padding: 10px; border: 1px solid #ddd; border-radius: 5px;" onchange="updateTotal()" onkeyup="updateTotal()" value="1">
        </div>
        
        <!-- Accommodation Selection -->
        <div style="margin-bottom: 15px;">
            <label>🏨 Select Accommodation (Optional)</label>
            <select name="hotel_id" id="hotel_id" style="width: 100%; padding: 10px; border: 1px solid #ddd; border-radius: 5px;" onchange="updateTotal()">
                <option value="">-- No Accommodation Needed --</option>
                <?php 
                mysqli_data_seek($hotels_result, 0);
                while($hotel = mysqli_fetch_assoc($hotels_result)): 
                ?>
                <option value="<?php echo $hotel['id']; ?>" data-price="<?php echo $hotel['price_per_night']; ?>">
                    <?php echo htmlspecialchars($hotel['hotel_name']); ?> - $<?php echo number_format($hotel['price_per_night'], 2); ?>/night
                </option>
                <?php endwhile; ?>
            </select>
            <small style="color: #666;">Hotel cost will be added for <?php echo $duration_days; ?> nights</small>
        </div>
        
        <!-- Transportation Selection -->
        <div style="margin-bottom: 15px;">
            <label>🚗 Select Transportation (Optional)</label>
            <select name="vehicle_id" id="vehicle_id" style="width: 100%; padding: 10px; border: 1px solid #ddd; border-radius: 5px;" onchange="updateTotal()">
                <option value="">-- No Transportation Needed --</option>
                <?php 
                mysqli_data_seek($vehicles_result, 0);
                while($vehicle = mysqli_fetch_assoc($vehicles_result)): 
                ?>
                <option value="<?php echo $vehicle['id']; ?>" data-price="<?php echo $vehicle['price_per_day']; ?>">
                    <?php echo htmlspecialchars($vehicle['vehicle_type']); ?> (Capacity: <?php echo $vehicle['capacity']; ?>) - $<?php echo number_format($vehicle['price_per_day'], 2); ?>/day
                </option>
                <?php endwhile; ?>
            </select>
            <small style="color: #666;">Transportation cost will be added for <?php echo $duration_days; ?> days</small>
        </div>
        
        <!-- Total Price Display -->
        <div style="background: #e8f4f8; padding: 15px; border-radius: 5px; margin: 20px 0;">
            <h3 style="margin: 0 0 10px 0;">💰 Total Price:</h3>
            <p style="font-size: 32px; color: #FFA500; font-weight: bold; margin: 0;">
                $<span id="totalPrice"><?php echo number_format($package['price'], 2); ?></span>
            </p>
            <p style="margin: 5px 0 0 0; font-size: 12px; color: #666;">
                Base: $<span id="basePrice"><?php echo $package['price']; ?></span> × <span id="displayPersons">1</span> person(s)
                <span id="extraCosts"></span>
            </p>
        </div>
        
        <button type="submit" style="background: #FFA500; color: white; padding: 12px; border: none; border-radius: 5px; width: 100%; cursor: pointer; font-size: 16px;">✅ Confirm Booking</button>
    </form>
</div>

<script>
function updateTotal() {
    let persons = parseInt(document.getElementById('persons').value) || 1;
    let basePrice = <?php echo $package['price']; ?>;
    let duration = <?php echo $duration_days; ?>;
    let total = basePrice * persons;
    let extraDetails = '';
    
    // Get hotel price
    let hotelSelect = document.getElementById('hotel_id');
    let hotelPrice = 0;
    if (hotelSelect.value) {
        let selectedOption = hotelSelect.options[hotelSelect.selectedIndex];
        hotelPrice = parseFloat(selectedOption.getAttribute('data-price')) || 0;
        total += hotelPrice * duration;
        extraDetails += ` + Hotel: $${(hotelPrice * duration).toFixed(2)} (${duration} nights)`;
    }
    
    // Get vehicle price
    let vehicleSelect = document.getElementById('vehicle_id');
    let vehiclePrice = 0;
    if (vehicleSelect.value) {
        let selectedOption = vehicleSelect.options[vehicleSelect.selectedIndex];
        vehiclePrice = parseFloat(selectedOption.getAttribute('data-price')) || 0;
        total += vehiclePrice * duration;
        extraDetails += ` + Transport: $${(vehiclePrice * duration).toFixed(2)} (${duration} days)`;
    }
    
    // Update display
    document.getElementById('totalPrice').innerText = total.toFixed(2);
    document.getElementById('basePrice').innerText = basePrice;
    document.getElementById('displayPersons').innerText = persons;
    document.getElementById('extraCosts').innerHTML = extraDetails;
}

// Initial calculation
document.addEventListener('DOMContentLoaded', function() {
    updateTotal();
});
</script>

<?php include 'includes/footer.php'; ?>