<?php 
require 'config.php';

// Check if user is logged in
if(!isLoggedIn()) {
    redirect('login.php');
}

// Get selected package from URL
$selectedPackage = null;
if(isset($_GET['package'])) {
    $selectedPackage = json_decode(urldecode($_GET['package']), true);
}

// If no package selected, redirect back
if(!$selectedPackage) {
    redirect('event-menu.php');
}

// Handle form submission
$success = false;
$error = false;

if($_SERVER['REQUEST_METHOD'] == 'POST') {
    $name = trim($_POST['name']);
    $phone = trim($_POST['phone']);
    $event_type = $_POST['event_type'];
    $guests = (int)$_POST['guests'];
    $event_datetime = $_POST['datetime'];
    $special_requests = trim($_POST['requests']);
    $bookingId = 'EVT' . time() . rand(100, 999);
    
    if(empty($name) || empty($phone) || empty($event_type) || $guests < 5) {
        $error = "Please fill all fields correctly. Minimum 5 guests required.";
    } else {
        try {
            $stmt = $conn->prepare("INSERT INTO event_bookings (id, user_id, customer_name, phone, event_type, guests, event_datetime, package_name, package_price, special_requests, status) VALUES (?, ?, ?, ?, ?, ?, ?, ?, ?, ?, 'Pending')");
            $stmt->execute([
                $bookingId, 
                $_SESSION['user_id'], 
                $name, 
                $phone, 
                $event_type, 
                $guests, 
                $event_datetime,
                $selectedPackage['name'],
                $selectedPackage['price'],
                $special_requests
            ]);
            $success = true;
        } catch(PDOException $e) {
            $error = "Booking failed. Please try again.";
        }
    }
}
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Book Event | GurshaGo</title>
<link rel="stylesheet" href="css/global.css">
    <link rel="stylesheet" href="css/event-order.css"></head>
<body>

    <nav class="navbar">
        <div class="logo">🍽️ GurshaGo</div>
        <div class="nav-links">
            <a href="index.php">Home</a>
            <a href="menu.php">Menu</a>
            <a href="event-menu.php" class="active">Events</a>
            <a href="cart.php">🛒 Cart</a>
            <a href="wallet.php">💰 Wallet</a>
            <a href="logout.php">Logout</a>
        </div>
    </nav>

    <div class="booking-container">
        
        <div class="booking-form-wrapper">
            <h2>Finalize <span class="highlight">Booking</span></h2>
            
            <!-- Success Message -->
            <?php if($success): ?>
                <div class="success-msg">
                    <strong>✓ Booking Successful!</strong><br>
                    Your booking request has been submitted. Our team will contact you within 24 hours to confirm the details.<br>
                    <strong>Booking ID:</strong> <?php echo $bookingId; ?><br><br>
                    <a href="event-menu.php" class="btn btn-primary">Book Another Package</a>
                    <a href="index.php" class="btn btn-outline">Back to Home</a>
                </div>
            <?php else: ?>
            
            <!-- Selected Package Summary Box -->
            <div class="selected-package-box">
                <h4>Selected Package:</h4>
                <div class="pkg-details">
                    <h3><?php echo $selectedPackage['name']; ?></h3>
                    <p class="highlight" style="font-size: 1.3rem;"><?php echo number_format($selectedPackage['price'], 2); ?> ETB</p>
                    <p><small><?php echo substr($selectedPackage['description'], 0, 100); ?>...</small></p>
                    <a href="event-menu.php" class="change-pkg-link">← Change Package</a>
                </div>
            </div>

            <?php if($error): ?>
                <div class="error-msg"><?php echo $error; ?></div>
            <?php endif; ?>

            <form method="POST" id="booking-form">
                <div class="input-row">
                    <div class="form-group">
                        <label>Full Name</label>
                        <input type="text" id="bk-name" name="name" value="<?php echo $_SESSION['user_name']; ?>" required>
                    </div>
                    <div class="form-group">
                        <label>Phone Number</label>
                        <input type="tel" id="bk-phone" name="phone" required placeholder="0911XXXXXX">
                    </div>
                </div>

                <div class="input-row">
                    <div class="form-group">
                        <label>Event Type</label>
                        <select id="bk-type" name="event_type" required>
                            <option value="" disabled selected>Select Event Type</option>
                            <option value="Wedding">💍 Wedding</option>
                            <option value="Birthday">🎂 Birthday</option>
                            <option value="Corporate">🏢 Corporate / Meeting</option>
                            <option value="Party">🎉 Party / Gathering</option>
                        </select>
                    </div>
                    <div class="form-group">
                        <label>Number of Guests</label>
                        <input type="number" id="bk-guests" name="guests" required min="5" placeholder="Minimum 5">
                    </div>
                </div>

                <div class="form-group">
                    <label>Event Date & Time</label>
                    <input type="datetime-local" id="bk-datetime" name="datetime" required>
                </div>

                <div class="form-group">
                    <label>Special Requests (Allergies, Location setup, etc.)</label>
                    <textarea id="bk-requests" name="requests" rows="4" placeholder="Any dietary restrictions? Special setup requirements? Let us know..."></textarea>
                </div>

                <div class="form-group">
                    <label>Payment Method</label>
                    <select name="payment_method" required>
                        <option value="deposit">Pay 50% Deposit (Remaining on event day)</option>
                        <option value="full">Pay Full Amount Now (10% discount)</option>
                        <option value="wallet">Pay with Wallet (<?php echo number_format(getUserWallet(), 2); ?> ETB available)</option>
                    </select>
                </div>

                <button type="submit" class="btn btn-primary w-100">Confirm Booking</button>
            </form>
            
            <?php endif; ?>
        </div>

    </div>

    <!-- Booking Info Section -->
    <div style="background: var(--card-bg); padding: 40px 5%; margin-top: 0;">
        <div style="max-width: 800px; margin: 0 auto; text-align: center;">
            <h3>What happens after booking?</h3>
            <div style="display: flex; justify-content: space-between; flex-wrap: wrap; margin-top: 30px;">
                <div style="flex: 1; min-width: 150px;">
                    <div style="font-size: 2rem;">📝</div>
                    <p>1. Booking Request</p>
                </div>
                <div style="flex: 1; min-width: 150px;">
                    <div style="font-size: 2rem;">📞</div>
                    <p>2. We Call You</p>
                </div>
                <div style="flex: 1; min-width: 150px;">
                    <div style="font-size: 2rem;">✅</div>
                    <p>3. Confirm Details</p>
                </div>
                <div style="flex: 1; min-width: 150px;">
                    <div style="font-size: 2rem;">🎉</div>
                    <p>4. Enjoy Event!</p>
                </div>
            </div>
        </div>
    </div>

    <footer>
        <p>&copy; 2026 GurshaGo. All Rights Reserved.</p>
    </footer>

    <style>
        .input-row {
            display: flex;
            gap: 20px;
            margin-bottom: 10px;
        }
        .input-row .form-group {
            flex: 1;
        }
        .selected-package-box {
            background: #111;
            border: 1px dashed var(--primary-color);
            padding: 20px;
            border-radius: 10px;
            margin-bottom: 30px;
            text-align: center;
        }
        .change-pkg-link {
            display: inline-block;
            margin-top: 10px;
            font-size: 0.85rem;
            color: #aaaaaa;
            text-decoration: underline;
        }
        .change-pkg-link:hover {
            color: var(--primary-color);
        }
        .w-100 {
            width: 100%;
        }
        @media (max-width: 768px) {
            .input-row {
                flex-direction: column;
                gap: 0;
            }
        }
    </style>

    <script>
        // Set minimum date to today
        const datetimeInput = document.getElementById('bk-datetime');
        if(datetimeInput) {
            const now = new Date();
            now.setMinutes(now.getMinutes() - now.getTimezoneOffset());
            datetimeInput.min = now.toISOString().slice(0, 16);
        }
        
        // Auto-select event type based on package category
        const packageCategory = "<?php echo isset($selectedPackage['category']) ? $selectedPackage['category'] : ''; ?>";
        const eventTypeSelect = document.getElementById('bk-type');
        if(eventTypeSelect && packageCategory) {
            if(packageCategory === 'wedding') eventTypeSelect.value = 'Wedding';
            if(packageCategory === 'birthday') eventTypeSelect.value = 'Birthday';
            if(packageCategory === 'corporate') eventTypeSelect.value = 'Corporate';
        }
    </script>

</body>
</html>