<?php 

session_start();
require 'config.php';

if(!isset($_SESSION['admin_logged_in'])) header("Location: login.php");

$host = 'localhost'; $dbname = 'gurshago'; $username = 'root'; $password = '';
$conn = new PDO("mysql:host=$host;dbname=$dbname", $username, $password);

// Add new food
if($_SERVER['REQUEST_METHOD'] == 'POST' && isset($_POST['add_food'])) {
    $stmt = $conn->prepare("INSERT INTO menu (name, category, price, description, img) VALUES (?, ?, ?, ?, ?)");
    $stmt->execute([$_POST['name'], $_POST['category'], $_POST['price'], $_POST['description'], $_POST['img']]);
    $success = "Food item added!";
}

// Update food
if($_SERVER['REQUEST_METHOD'] == 'POST' && isset($_POST['update_food'])) {
    $stmt = $conn->prepare("UPDATE menu SET name=?, category=?, price=?, description=?, img=? WHERE id=?");
    $stmt->execute([$_POST['name'], $_POST['category'], $_POST['price'], $_POST['description'], $_POST['img'], $_POST['id']]);
    $success = "Food item updated!";
}

// Delete food
if(isset($_GET['delete'])) {
    $stmt = $conn->prepare("DELETE FROM menu WHERE id = ?");
    $stmt->execute([$_GET['delete']]);
    $success = "Food item deleted!";
}

$menu = $conn->query("SELECT * FROM menu ORDER BY id")->fetchAll();
?>
<!DOCTYPE html>
<html>
<head><title>Manage Food</title><link rel="stylesheet" href="../css/style.css"><link rel="stylesheet" href="../css/admin.css"></head>
<body>
    <div class="admin-container">
        <div class="admin-sidebar">
            <h2>🍽️ GurshaGo Admin</h2>
            <a href="index.php">📊 Dashboard</a>
            <a href="manage_orders.php">📦 Manage Orders</a>
            <a href="manage_food.php" class="active">🍔 Manage Food</a>
            <a href="manage_events.php">🎉 Manage Events</a>
            <a href="manage_users.php">👥 Manage Users</a>
            <a href="manage_messages.php">💬 Messages</a>
            <a href="logout.php">🚪 Logout</a>
        </div>
        <div class="admin-content">
            <h2>Manage Food Menu</h2>
            <?php if(isset($success)) echo "<div class='success-msg'>$success</div>"; ?>
            
            <div class="form-card">
                <h3>Add New Food Item</h3>
                <form method="POST" class="form-grid">
                    <input type="text" name="name" placeholder="Food Name" required>
                    <select name="category" required>
                        <option value="traditional">Traditional</option>
                        <option value="fastfood">Fast Food</option>
                        <option value="drinks">Drinks</option>
                    </select>
                    <input type="number" step="0.01" name="price" placeholder="Price (ETB)" required>
                    <input type="url" name="img" placeholder="Image URL" required>
                    <textarea name="description" placeholder="Description" rows="3" required></textarea>
                    <button type="submit" name="add_food" class="btn btn-primary">Add Food Item</button>
                </form>
            </div>
            
            <h3 style="margin:30px 0 20px;">Existing Menu Items</h3>
            <table class="admin-table">
                <thead><tr><th>ID</th><th>Image</th><th>Name</th><th>Category</th><th>Price</th><th>Actions</th></tr></thead>
                <tbody>
                    <?php foreach($menu as $item): ?>
                    <tr>
                        <form method="POST">
                            <td><?php echo $item['id']; ?><input type="hidden" name="id" value="<?php echo $item['id']; ?>"></td>
                            <td><img src="<?php echo $item['img']; ?>" width="50" style="border-radius:5px;"></td>
                            <td><input type="text" name="name" value="<?php echo $item['name']; ?>" required></td>
                            <td>
                                <select name="category">
                                    <option <?php echo $item['category']=='traditional'?'selected':''; ?>>traditional</option>
                                    <option <?php echo $item['category']=='fastfood'?'selected':''; ?>>fastfood</option>
                                    <option <?php echo $item['category']=='drinks'?'selected':''; ?>>drinks</option>
                                </select>
                            </td>
                            <td><input type="number" step="0.01" name="price" value="<?php echo $item['price']; ?>" style="width:80px;"></td>
                            <td style="display:none;"><input type="text" name="img" value="<?php echo $item['img']; ?>"></td>
                            <td style="display:none;"><textarea name="description"><?php echo $item['description']; ?></textarea></td>
                            <td>
                                <button type="submit" name="update_food" class="btn btn-primary btn-sm">Update</button>
                                <a href="?delete=<?php echo $item['id']; ?>" class="btn btn-danger btn-sm" onclick="return confirm('Delete?')">Delete</a>
                            </td>
                        </form>
                    </tr>
                    <?php endforeach; ?>
                </tbody>
            </table>
        </div>
    </div>
</body>
</html>