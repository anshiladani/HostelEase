-- =============================================
-- HOSTEL GROCERY SYSTEM - DATABASE SETUP
-- Paste this in phpMyAdmin > SQL tab > Go
-- =============================================

CREATE DATABASE IF NOT EXISTS hostel_grocery;
USE hostel_grocery;

-- USERS TABLE
CREATE TABLE IF NOT EXISTS users (
  id INT AUTO_INCREMENT PRIMARY KEY,
  name VARCHAR(100) NOT NULL,
  email VARCHAR(100) UNIQUE NOT NULL,
  password VARCHAR(255) NOT NULL,
  phone VARCHAR(15),
  room_number VARCHAR(20),
  hostel_name VARCHAR(100),
  created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP
);

-- PRODUCTS TABLE
CREATE TABLE IF NOT EXISTS products (
  id INT AUTO_INCREMENT PRIMARY KEY,
  name VARCHAR(100) NOT NULL,
  category VARCHAR(50),
  price DECIMAL(10,2) NOT NULL,
  unit VARCHAR(20),
  description VARCHAR(255),
  stock INT DEFAULT 100
);

-- ORDERS TABLE
CREATE TABLE IF NOT EXISTS orders (
  id INT AUTO_INCREMENT PRIMARY KEY,
  user_id INT,
  total_amount DECIMAL(10,2),
  address TEXT,
  payment_method VARCHAR(50) DEFAULT 'cod',
  status VARCHAR(30) DEFAULT 'confirmed',
  created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
  FOREIGN KEY (user_id) REFERENCES users(id) ON DELETE SET NULL
);

-- ORDER ITEMS TABLE
CREATE TABLE IF NOT EXISTS order_items (
  id INT AUTO_INCREMENT PRIMARY KEY,
  order_id INT,
  product_id INT,
  quantity INT,
  price DECIMAL(10,2),
  FOREIGN KEY (order_id) REFERENCES orders(id) ON DELETE CASCADE,
  FOREIGN KEY (product_id) REFERENCES products(id) ON DELETE SET NULL
);

-- PRODUCTS DATA
INSERT IGNORE INTO products (id, name, category, price, unit, description) VALUES
(1,  'Basmati Rice',     'Grains',        85.00,  '1 kg',   'Premium long grain basmati rice'),
(2,  'Whole Wheat Atta', 'Grains',        55.00,  '1 kg',   'Fresh chakki atta'),
(3,  'Poha',             'Grains',        45.00,  '500 g',  'Flattened rice'),
(4,  'Toor Dal',         'Pulses',       120.00,  '500 g',  'Yellow split pigeon peas'),
(5,  'Chana Dal',        'Pulses',        95.00,  '500 g',  'Split Bengal gram'),
(6,  'Moong Dal',        'Pulses',       110.00,  '500 g',  'Split green gram'),
(7,  'Sunflower Oil',    'Oils',         145.00,  '1 L',    'Refined sunflower cooking oil'),
(8,  'Mustard Oil',      'Oils',         130.00,  '1 L',    'Pure cold pressed mustard oil'),
(9,  'Full Cream Milk',  'Dairy',         28.00,  '500 ml', 'Fresh pasteurized milk'),
(10, 'Amul Butter',      'Dairy',         55.00,  '100 g',  'Salted butter'),
(11, 'Paneer',           'Dairy',         80.00,  '200 g',  'Fresh cottage cheese'),
(12, 'Eggs',             'Dairy',         72.00,  '12 pcs', 'Farm fresh eggs'),
(13, 'Tomatoes',         'Vegetables',    30.00,  '500 g',  'Fresh red tomatoes'),
(14, 'Onions',           'Vegetables',    25.00,  '500 g',  'Fresh onions'),
(15, 'Potatoes',         'Vegetables',    20.00,  '500 g',  'Fresh potatoes'),
(16, 'Garlic',           'Vegetables',    40.00,  '100 g',  'Fresh garlic'),
(17, 'Ginger',           'Vegetables',    35.00,  '100 g',  'Fresh ginger'),
(18, 'Spinach',          'Vegetables',    25.00,  '250 g',  'Fresh palak'),
(19, 'Bananas',          'Fruits',        40.00,  '6 pcs',  'Fresh ripe bananas'),
(20, 'Apples',           'Fruits',       120.00,  '4 pcs',  'Fresh Shimla apples'),
(21, 'Bread',            'Bakery',        40.00,  '400 g',  'Whole wheat sandwich bread'),
(22, 'Maggi Noodles',    'Instant Food',  14.00,  '70 g',   'Masala instant noodles'),
(23, 'Sugar',            'Essentials',    45.00,  '1 kg',   'Refined white sugar'),
(24, 'Salt',             'Essentials',    20.00,  '1 kg',   'Iodized table salt'),
(25, 'Tea Powder',       'Beverages',     95.00,  '250 g',  'Assam CTC tea'),
(26, 'Coffee',           'Beverages',    120.00,  '100 g',  'Instant coffee powder'),
(27, 'Biscuits',         'Snacks',        30.00,  '200 g',  'Glucose biscuits'),
(28, 'Chips',            'Snacks',        20.00,  '50 g',   'Salted potato chips'),
(29, 'Soap',             'Personal Care', 35.00,  '100 g',  'Bathing soap bar'),
(30, 'Shampoo',          'Personal Care', 99.00,  '200 ml', 'Anti-dandruff shampoo');
