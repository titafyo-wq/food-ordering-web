
<?php 
require 'config.php';

// Handle contact form submission
$success = false;
$error = false;

if($_SERVER['REQUEST_METHOD'] == 'POST') {
    $name = trim($_POST['name']);
    $email = trim($_POST['email']);
    $subject = trim($_POST['subject']);
    $message = trim($_POST['message']);
    
    if(empty($name) || empty($email) || empty($subject) || empty($message)) {
        $error = "Please fill in all fields";
    } else {
        try {
            $stmt = $conn->prepare("INSERT INTO contact_messages (name, email, subject, message) VALUES (?, ?, ?, ?)");
            $stmt->execute([$name, $email, $subject, $message]);
            $success = "Thank you for your message! We will get back to you soon.";
        } catch(PDOException $e) {
            $error = "Failed to send message. Please try again.";
        }
    }
}
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Contact Us | GurshaGo</title>
<link rel="stylesheet" href="css/global.css">
    <link rel="stylesheet" href="css/contact.css"></head>
<body>

    <nav class="navbar">
        <div class="logo">🍽️ GurshaGo</div>
        <div class="nav-links">
            <a href="index.php">Home</a>
            <a href="menu.php">Menu</a>
            <a href="event-menu.php">Events</a>
            <a href="about.php">About</a>
            <a href="contact.php" class="active">Contact</a>
            <a href="cart.php">🛒 Cart <?php if(getCartCount()>0) echo '<span class="cart-count">'.getCartCount().'</span>'; ?></a>
            <?php if(isLoggedIn()): ?>
                <a href="wallet.php">💰 Wallet</a>
                <a href="logout.php">Logout (<?php echo $_SESSION['user_name']; ?>)</a>
            <?php else: ?>
                <a href="login.php">Login</a>
                <a href="register.php">Register</a>
            <?php endif; ?>
        </div>
    </nav>

    <div class="contact-container">
        <!-- Contact Info Side -->
        <div class="contact-info">
            <h2>Get in <span class="highlight">Touch</span></h2>
            <p>Have a question about your order, want to partner with us, or just want to say hi? Drop us a message!</p>
            
            <div class="info-item">
                <h4>📍 Location</h4>
                <p>Piyassa, Hawassa, Ethiopia</p>
            </div>
            <div class="info-item">
                <h4>📞 Phone</h4>
                <p>+251 911 234 567</p>
                <p>+251 922 234 567'<p/>
                <p>+251 913 234 567</p>

            </div>
            <div class="info-item">
                <h4>✉️ Email</h4>
                <p>support@gurshago.com</p>
            </div>
            <div class="info-item">
                <h4>⏰ Working Hours</h4>
                <p>Monday - Sunday: 9:00 AM - 10:00 PM</p>
            </div>
        </div>

        <!-- Contact Form Side -->
        <div class="contact-form-wrapper">
            <h3 style="margin-bottom:20px;">Send us a <span class="highlight">Message</span></h3>
            
            <?php if($success): ?>
                <div class="success-msg"><?php echo $success; ?></div>
            <?php endif; ?>
            
            <?php if($error): ?>
                <div class="error-msg"><?php echo $error; ?></div>
            <?php endif; ?>
            
            <form method="POST" id="contact-form">
                <div class="form-group">
                    <label>Full Name</label>
                    <input type="text" name="name" required placeholder="Enter your name" value="<?php echo isset($_POST['name']) ? htmlspecialchars($_POST['name']) : ''; ?>">
                </div>
                <div class="form-group">
                    <label>Email Address</label>
                    <input type="email" name="email" required placeholder="Enter your email" value="<?php echo isset($_POST['email']) ? htmlspecialchars($_POST['email']) : ''; ?>">
                </div>
                <div class="form-group">
                    <label>Subject</label>
                    <input type="text" name="subject" required placeholder="What is this regarding?" value="<?php echo isset($_POST['subject']) ? htmlspecialchars($_POST['subject']) : ''; ?>">
                </div>
                <div class="form-group">
                    <label>Message</label>
                    <textarea name="message" rows="5" required placeholder="Write your message here..."><?php echo isset($_POST['message']) ? htmlspecialchars($_POST['message']) : ''; ?></textarea>
                </div>
                <button type="submit" class="btn btn-primary w-100">Send Message</button>
            </form>
        </div>
    </div>

    <!-- Google Maps Embed -->
    <div style="margin: 40px 5%; border-radius: 15px; overflow: hidden;">
        <iframe 
            src="https://www.google.com/maps/embed?pb=!1m18!1m12!1m3!1d3958.345678901234!2d38.7468!3d9.005!2m3!1f0!2f0!3f0!3m2!1i1024!2i768!4f13.1!3m3!1m2!1s0x164b85e4b8b7b4f1%3A0x7f8a3b9c2d5e6a1!2sBole%2C%20Addis%20Ababa%2C%20Ethiopia!5e0!3m2!1sen!2s!4v1700000000000!5m2!1sen!2s" 
            width="100%" 
            height="300" 
            style="border:0;" 
            allowfullscreen="" 
            loading="lazy">
        </iframe>
    </div>

    <footer>
        <p>&copy; 2026 GurshaGo. All Rights Reserved.</p>
    </footer>

</body>
</html>