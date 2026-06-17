CREATE DATABASE IF NOT EXISTS gurshago;
USE gurshago;

-- ============================================
-- 1. USERS TABLE
-- ============================================
CREATE TABLE users (
    id INT AUTO_INCREMENT PRIMARY KEY,
    name VARCHAR(100) NOT NULL,
    email VARCHAR(100) UNIQUE NOT NULL,
    password VARCHAR(255) NOT NULL,
    role VARCHAR(20) DEFAULT 'user',
    wallet_balance DECIMAL(10,2) DEFAULT 0.00,
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP
);

-- ============================================
-- 2. MENU TABLE (FOOD ITEMS)
-- ============================================
CREATE TABLE menu (
    id INT AUTO_INCREMENT PRIMARY KEY,
    name VARCHAR(100) NOT NULL,
    category VARCHAR(50) NOT NULL,
    price DECIMAL(10,2) NOT NULL,
    description TEXT NOT NULL,
    img VARCHAR(255) NOT NULL,
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP
);

-- ============================================
-- 3. CART TABLE
-- ============================================
CREATE TABLE cart (
    id INT AUTO_INCREMENT PRIMARY KEY,
    user_id INT,
    session_id VARCHAR(100),
    menu_id INT NOT NULL,
    quantity INT NOT NULL DEFAULT 1,
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    FOREIGN KEY (menu_id) REFERENCES menu(id) ON DELETE CASCADE,
    FOREIGN KEY (user_id) REFERENCES users(id) ON DELETE CASCADE
);

-- ============================================
-- 4. ORDERS TABLE
-- ============================================
CREATE TABLE orders (
    id VARCHAR(50) PRIMARY KEY,
    user_id INT,
    customer_name VARCHAR(100) NOT NULL,
    phone VARCHAR(20) NOT NULL,
    address TEXT NOT NULL,
    items TEXT NOT NULL,
    total DECIMAL(10,2) NOT NULL,
    payment_method VARCHAR(50) DEFAULT 'cash',
    status VARCHAR(20) DEFAULT 'Pending',
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    FOREIGN KEY (user_id) REFERENCES users(id) ON DELETE SET NULL
);

-- ============================================
-- 5. WALLET TRANSACTIONS
-- ============================================
CREATE TABLE wallet_transactions (
    id INT AUTO_INCREMENT PRIMARY KEY,
    user_id INT NOT NULL,
    amount DECIMAL(10,2) NOT NULL,
    type ENUM('deposit', 'withdraw', 'payment') NOT NULL,
    bank_name VARCHAR(100),
    account_number VARCHAR(50),
    reference VARCHAR(100),
    status ENUM('pending', 'completed', 'failed') DEFAULT 'completed',
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    FOREIGN KEY (user_id) REFERENCES users(id) ON DELETE CASCADE
);

-- ============================================
-- 6. EVENT BOOKINGS
-- ============================================
CREATE TABLE event_bookings (
    id VARCHAR(50) PRIMARY KEY,
    user_id INT,
    customer_name VARCHAR(100) NOT NULL,
    phone VARCHAR(20) NOT NULL,
    event_type VARCHAR(50) NOT NULL,
    guests INT NOT NULL,
    event_datetime DATETIME NOT NULL,
    package_name VARCHAR(200) NOT NULL,
    package_price DECIMAL(10,2) NOT NULL,
    special_requests TEXT,
    status VARCHAR(20) DEFAULT 'Pending',
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    FOREIGN KEY (user_id) REFERENCES users(id) ON DELETE SET NULL
);

-- ============================================
-- 7. EVENT PACKAGES (For Admin to Manage)
-- ============================================
CREATE TABLE event_packages (
    id INT AUTO_INCREMENT PRIMARY KEY,
    name VARCHAR(200) NOT NULL,
    category VARCHAR(50) NOT NULL,
    price DECIMAL(10,2) NOT NULL,
    description TEXT,
    img VARCHAR(255),
    is_active BOOLEAN DEFAULT TRUE,
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP
);

-- ============================================
-- 8. CONTACT MESSAGES
-- ============================================
CREATE TABLE contact_messages (
    id INT AUTO_INCREMENT PRIMARY KEY,
    name VARCHAR(100) NOT NULL,
    email VARCHAR(100) NOT NULL,
    subject VARCHAR(200) NOT NULL,
    message TEXT NOT NULL,
    is_read BOOLEAN DEFAULT FALSE,
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP
);

-- ============================================
-- 9. SITE SETTINGS (For Admin)
-- ============================================
CREATE TABLE site_settings (
    id INT AUTO_INCREMENT PRIMARY KEY,
    setting_key VARCHAR(100) UNIQUE NOT NULL,
    setting_value TEXT,
    updated_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP
);

-- ============================================
-- INSERT DEFAULT MENU ITEMS
-- ============================================
INSERT INTO menu (id, name, category, price, description, img) VALUES
(1, 'Doro Wat', 'traditional', 450, 'Spicy Ethiopian chicken stew with injera. A national favorite!', 'https://i.pinimg.com/1200x/2f/ad/58/2fad58b313e7d511856d6eb51d854969.jpg'),
(2, 'Kitfo', 'traditional', 550, 'Minced raw beef marinated in mitmita and kibbeh.', 'https://i.pinimg.com/736x/19/cb/96/19cb9651cab7b10f0f2b39f8ebf60cd6.jpg'),
(3, 'GurshaGo Burger', 'fastfood', 300, 'Double beef patty with special house sauce, lettuce, and cheese.', 'https://images.unsplash.com/photo-1568901346375-23c9450c58cd?w=300&q=80'),
(4, 'Tej (Honey Wine)', 'drinks', 150, 'Traditional Ethiopian honey wine, sweet and aromatic.', 'https://i.pinimg.com/736x/fc/34/d5/fc34d5daa0b88082d9d1121e88c41713.jpg'),
(5, 'Shiro Wat', 'traditional', 200, 'Delicious chickpea stew served with injera. Vegan friendly!', 'https://i.pinimg.com/1200x/d8/0f/99/d80f9946ee3457e6d8fd24b1debfe6d3.jpg'),
(6, 'Coca Cola', 'drinks', 50, 'Chilled soft drink, served with ice.', 'https://images.unsplash.com/photo-1622483767028-3f66f32aef97?w=300&q=80'),
(7, 'Tibs', 'traditional', 400, 'Sautéed beef cubes with onion, pepper, and rosemary.', 'https://i.pinimg.com/736x/31/a0/ae/31a0ae17cb8a5ea1bb2ac9036ac5352b.jpg'),
(8, 'French Fries', 'fastfood', 120, 'Crispy golden potato fries with special sauce.', 'https://i.pinimg.com/736x/6b/90/80/6b9080af35a8880d938c14c2dccaf561.jpg'),
(9, 'Macchiato', 'drinks', 70, 'Rich Ethiopian coffee with creamy milk foam.', 'https://i.pinimg.com/736x/1e/95/83/1e958352eaf583e4889bd0e3fd6f9eb4.jpg'),
(10, 'Pizza', 'fastfood', 450, 'Cheesy pizza topped with fresh vegetables and pepperoni.', 'https://i.pinimg.com/736x/d5/c4/c6/d5c4c65294d42561d1ff026fe20c107c.jpg'),
(11, 'Dulet', 'traditional', 300, 'Minced meat mixed with tripe, liver, and spices.', 'https://i.pinimg.com/736x/19/cb/96/19cb9651cab7b10f0f2b39f8ebf60cd6.jpg'),
(12, 'Beyaynetu', 'traditional', 350, 'Mixed vegetarian platter with various wats and injera.', 'https://i.pinimg.com/736x/8a/34/9c/8a349c87e1546e73d48d29cf1cf72c4a.jpg'),
(13, 'Fried Chicken', 'fastfood', 320, 'Crunchy fried chicken pieces with dipping sauce.', 'https://i.pinimg.com/736x/56/9e/a5/569ea58daee1a54a60e37545afc9310f.jpg'),
(14, 'Shawarma', 'fastfood', 280, 'Wrapped beef shawarma with garlic sauce and vegetables.', 'https://i.pinimg.com/736x/32/15/c6/3215c623b5d99edd68642a0ead5ddfa3.jpg'),
(15, 'Fresh Juice', 'drinks', 120, 'Fresh mixed fruit juice - mango, avocado, or papaya.', 'https://i.pinimg.com/736x/10/cd/8c/10cd8ce1e2682d034d92b6ed3388fe71.jpg'),
(16, 'Espresso', 'drinks', 80, 'Strong Ethiopian coffee shot, bold and rich.', 'https://i.pinimg.com/736x/f0/65/5f/f0655f2737da76be9b4ac435c65e3d9b.jpg');

-- ============================================
-- INSERT EVENT PACKAGES
-- ============================================
INSERT INTO event_packages (name, category, price, description, img) VALUES
('Doro Wat Wedding Special', 'wedding', 25000, 'Large traditional Doro Wat buffet with injera and eggs.', 'https://i.pinimg.com/736x/85/a9/40/85a940b092860c38aa49b86b230c5291.jpg'),
('Kitfo Deluxe', 'wedding', 30000, 'Premium kitfo served with ayib and kocho.', 'https://i.pinimg.com/736x/19/cb/96/19cb9651cab7b10f0f2b39f8ebf60cd6.jpg'),
('Birthday Burger Combo', 'birthday', 8000, 'Mini burgers with fries and sauces for birthday parties.', 'https://i.pinimg.com/736x/e0/86/30/e086303037272642c6a6fe7c89399d9b.jpg'),
('Pizza Party Pack', 'birthday', 12000, 'Large pizza varieties for birthday celebrations.', 'https://i.pinimg.com/736x/cf/83/f4/cf83f4a7a1bc306cdf6fc59951a68091.jpg'),
('Corporate Lunch Buffet', 'corporate', 18000, 'Professional buffet with fasting and non-fasting meals.', 'https://i.pinimg.com/736x/2b/fd/0f/2bfd0fde097fc49560612e575f85b124.jpg'),
('Coffee Break Snacks', 'corporate', 6000, 'Pastries, cookies, and Ethiopian coffee.', 'https://i.pinimg.com/736x/1c/99/86/1c9986ba476bb48f984249b1dcd64c55.jpg');

-- ============================================
-- INSERT DEMO USERS (password = 'password123')
-- ============================================
INSERT INTO users (name, email, password, role, wallet_balance) VALUES 
('Demo User', 'user@example.com', '$2y$10$92IXUNpkjO0rOQ5byMi.Ye4oKoEa3Ro9llC/.og/at2.uheWG/igi', 'user', 5000.00),
('Admin User', 'admin@admin.com', '$2y$10$92IXUNpkjO0rOQ5byMi.Ye4oKoEa3Ro9llC/.og/at2.uheWG/igi', 'admin', 10000.00);

-- ============================================
-- INSERT SITE SETTINGS
-- ============================================
INSERT INTO site_settings (setting_key, setting_value) VALUES
('site_name', 'GurshaGo'),
('site_email', 'info@gurshago.com'),
('site_phone', '+251 911 234 567'),
('site_address', 'Bole, Addis Ababa, Ethiopia'),
('delivery_fee', '50');