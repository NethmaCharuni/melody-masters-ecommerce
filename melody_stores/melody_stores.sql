-- 1. DATABASE SCHEMA (from database.sql)
CREATE DATABASE IF NOT EXISTS melody_stores;
USE melody_stores;

CREATE TABLE IF NOT EXISTS users (
    id INT AUTO_INCREMENT PRIMARY KEY,
    first_name VARCHAR(50) NOT NULL,
    last_name VARCHAR(50) NOT NULL,
    email VARCHAR(100) UNIQUE NOT NULL,
    password_hash VARCHAR(255) NOT NULL,
    role ENUM('customer', 'staff', 'admin') DEFAULT 'customer',
    address VARCHAR(255),
    city VARCHAR(100),
    postal_code VARCHAR(20),
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP
);

CREATE TABLE IF NOT EXISTS categories (
    id INT AUTO_INCREMENT PRIMARY KEY,
    name VARCHAR(100) NOT NULL,
    parent_id INT DEFAULT NULL,
    FOREIGN KEY (parent_id) REFERENCES categories(id) ON DELETE SET NULL
);

CREATE TABLE IF NOT EXISTS products (
    id INT AUTO_INCREMENT PRIMARY KEY,
    category_id INT DEFAULT NULL,
    sku VARCHAR(50) UNIQUE NOT NULL,
    name VARCHAR(255) NOT NULL,
    description TEXT,
    price DECIMAL(10, 2) NOT NULL,
    brand VARCHAR(100),
    stock_quantity INT DEFAULT 0,
    image_url VARCHAR(255),
    is_digital BOOLEAN DEFAULT FALSE,
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    FOREIGN KEY (category_id) REFERENCES categories(id) ON DELETE SET NULL
);

CREATE TABLE IF NOT EXISTS digital_products (
    product_id INT PRIMARY KEY,
    file_path VARCHAR(255) NOT NULL,
    download_limit INT DEFAULT 5,
    FOREIGN KEY (product_id) REFERENCES products(id) ON DELETE CASCADE
);

CREATE TABLE IF NOT EXISTS orders (
    id INT AUTO_INCREMENT PRIMARY KEY,
    user_id INT NOT NULL,
    total_amount DECIMAL(10, 2) NOT NULL,
    shipping_cost DECIMAL(10, 2) DEFAULT 0.00,
    status ENUM('pending', 'processing', 'shipped', 'completed', 'cancelled') DEFAULT 'pending',
    shipping_address VARCHAR(255) NOT NULL,
    shipping_city VARCHAR(100) NOT NULL,
    shipping_postal_code VARCHAR(20) NOT NULL,
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    FOREIGN KEY (user_id) REFERENCES users(id) ON DELETE RESTRICT
);

CREATE TABLE IF NOT EXISTS order_items (
    id INT AUTO_INCREMENT PRIMARY KEY,
    order_id INT NOT NULL,
    product_id INT NOT NULL,
    quantity INT NOT NULL,
    price_at_purchase DECIMAL(10, 2) NOT NULL,
    FOREIGN KEY (order_id) REFERENCES orders(id) ON DELETE CASCADE,
    FOREIGN KEY (product_id) REFERENCES products(id) ON DELETE RESTRICT
);

CREATE TABLE IF NOT EXISTS reviews (
    id INT AUTO_INCREMENT PRIMARY KEY,
    product_id INT NOT NULL,
    user_id INT NOT NULL,
    rating INT CHECK(rating BETWEEN 1 AND 5),
    comment TEXT,
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    FOREIGN KEY (product_id) REFERENCES products(id) ON DELETE CASCADE,
    FOREIGN KEY (user_id) REFERENCES users(id) ON DELETE CASCADE
);

-- 2. INITIAL SEED DATA (from seeds.sql)
-- Inserting some categories
INSERT INTO categories (name) VALUES ('Guitars'), ('Keyboards'), ('Drums & Percussion'), ('Wind Instruments'), ('Accessories'), ('Digital Sheet Music');

-- Inserting some sample products
INSERT INTO products (category_id, sku, name, description, price, brand, stock_quantity, is_digital) VALUES 
(1, 'GTR-001', 'Acoustic Dreadnought', 'A beautiful acoustic guitar with rich tone and mahogany body.', 299.99, 'Harmony', 10, FALSE),
(1, 'GTR-002', 'Electric Lead Pro', 'Versatile electric guitar with dual humbuckers and a sleek finish.', 549.00, 'FretKing', 5, FALSE),
(2, 'KEY-001', 'Pro Digital Piano 88', 'Weighted 88-key digital piano with authentic grand piano feel.', 899.00, 'Melodica', 3, FALSE),
(6, 'SHE-001', 'Blues Improvisation Basics', 'Complete digital guide to learning blues improvisation on guitar.', 14.99, 'MasterClass', 999, TRUE),
(6, 'SHE-002', 'Classical Piano Sonatas', 'PDF collection of the most famous classical piano sheet music.', 9.99, 'Heritage', 999, TRUE),
(3, 'DRM-001', 'Electronic Drum Kit V', 'Quiet and responsive electronic drum set for practice and performance.', 450.00, 'BeatMaster', 4, FALSE),
(5, 'ACC-001', 'Padded Guitar Case', 'Rugged hardshell case with plush lining for ultimate protection.', 85.00, 'Armor', 15, FALSE);

-- Mark digital products
INSERT INTO digital_products (product_id, file_path) VALUES 
(4, 'uploads/digital/blues_guide.pdf'),
(5, 'uploads/digital/piano_sonatas.pdf');

-- Add a default Admin User (Password: password)
INSERT INTO users (first_name, last_name, email, password_hash, role) VALUES 
('System', 'Admin', 'admin@melodymasters.com', '$2y$10$O1yLL9TUPfkj0y8Mqc7Ne.nwfgiaGCgnJN8lymXmnZmfQuSjbY5UW', 'admin');

-- 3. DATA UPDATES (from update_data.sql)
-- Add String Instruments
INSERT INTO categories (name) VALUES ('String Instruments');

-- Update existing products with images
UPDATE products SET image_url = 'assets/images/products/guitar.jpeg' WHERE category_id = 1;
UPDATE products SET image_url = 'assets/images/products/keyboards.jpeg' WHERE category_id = 2;
UPDATE products SET image_url = 'assets/images/products/drums and  percussion.jpeg' WHERE category_id = 3;
UPDATE products SET image_url = 'assets/images/products/accessories.jpeg' WHERE category_id = 5;
UPDATE products SET image_url = 'assets/images/products/digital sheet music.jpeg' WHERE category_id = 6;

-- Add a product for Wind Instruments (Category 4) if not exists
INSERT INTO products (category_id, sku, name, description, price, brand, stock_quantity, image_url) 
SELECT 4, 'WND-001', 'Professional Saxophone', 'High-quality alto saxophone for students and professionals.', 499.00, 'Yamaha', 5, 'assets/images/products/wind instruments.jpeg'
WHERE NOT EXISTS (SELECT 1 FROM products WHERE sku = 'WND-001');

-- Add a product for String Instruments
SET @string_cat_id = (SELECT id FROM categories WHERE name = 'String Instruments' LIMIT 1);
INSERT INTO products (category_id, sku, name, description, price, brand, stock_quantity, image_url) 
SELECT @string_cat_id, 'STR-001', 'Classic Violin', 'Crafted violin set with case and bow.', 299.00, 'Stentor', 10, 'assets/images/products/string instruments,.jpeg'
WHERE NOT EXISTS (SELECT 1 FROM products WHERE sku = 'STR-001');

-- 4. ADDITIONAL PRODUCTS (from add_sub_products.sql)
-- Guitars (category_id = 1)
INSERT INTO products (category_id, sku, name, description, price, brand, stock_quantity, image_url) VALUES
(1, 'GTR-ACO-02', 'Classic Acoustic Guitar', 'High-quality acoustic guitar perfect for strumming and fingerpicking.', 349.00, 'Woodland', 15, 'assets/images/products/guitar.jpeg'),
(1, 'GTR-ELE-02', 'Solid Body Electric', 'Classic solid body electric guitar with powerful pickups.', 499.00, 'Volt', 10, 'assets/images/products/electric.jpeg'),
(1, 'GTR-BAS-01', 'Standard Bass Guitar', '4-string bass guitar with deep, rich tone.', 399.00, 'Thump', 8, 'assets/images/products/bass guitars.jpeg');

-- Keyboards (category_id = 2)
INSERT INTO products (category_id, sku, name, description, price, brand, stock_quantity, image_url) VALUES
(2, 'KEY-DIG-02', 'Full Digital Piano', 'Full-size digital piano with weighted keys and authentic sound.', 799.00, 'Sonata', 5, 'assets/images/products/digital pianos.jpeg'),
(2, 'KEY-SYN-01', 'Analog Synthesizer', 'Versatile synthesizer for creating unique electronic sounds.', 649.00, 'Waveform', 6, 'assets/images/products/synthesizers.jpeg'),
(2, 'KEY-MID-01', 'USB MIDI Controller', 'Compact and responsive MIDI controller with drum pads.', 129.00, 'Command', 20, 'assets/images/products/MIDI controllers.jpeg');

-- Drums & Percussion (category_id = 3)
INSERT INTO products (category_id, sku, name, description, price, brand, stock_quantity, image_url) VALUES
(3, 'DRM-ACO-01', 'Acoustic Drum Kit', 'Complete drum kit with cymbals and hardware.', 599.00, 'Rhythm Maker', 4, 'assets/images/products/acoustic drum kits.jpeg'),
(3, 'DRM-ELE-02', 'Advanced Electronic Drums', 'Quiet electronic drum set with mesh heads.', 699.00, 'SilentBeat', 5, 'assets/images/products/drums and  percussion.jpeg'),
(3, 'DRM-HAN-01', 'Handheld Percussion Set', 'Set includes tambourine, shakers, and claves.', 45.00, 'Percussio', 30, 'assets/images/products/handheld percussion.jpeg');

-- Wind Instruments (category_id = 4)
INSERT INTO products (category_id, sku, name, description, price, brand, stock_quantity, image_url) VALUES
(4, 'WND-FLU-01', 'Student Flute', 'Silver-plated flute perfect for beginners.', 199.00, 'AirTones', 12, 'assets/images/products/flute.jpeg'),
(4, 'WND-SAX-02', 'Alto Saxophone', 'Beautiful alto saxophone with rich tone.', 499.00, 'Yamaha', 7, 'assets/images/products/saxophone.jpeg'),
(4, 'WND-TRU-01', 'Bb Trumpet', 'Standard Bb trumpet with clear projection.', 249.00, 'BrassCraft', 10, 'assets/images/products/trumpet.jpeg');

-- String Instruments (category_id dynamically selected)
SET @str_id = (SELECT id FROM categories WHERE name = 'String Instruments' LIMIT 1);
INSERT INTO products (category_id, sku, name, description, price, brand, stock_quantity, image_url) VALUES
(@str_id, 'STR-VIO-02', 'Acoustic Violin', 'Includes violin, bow, and case.', 149.00, 'Stentor', 15, 'assets/images/products/violin.jpeg'),
(@str_id, 'STR-CEL-01', 'Full Size Cello', 'Rich sounding cello for intermediate players.', 899.00, 'Stentor', 3, 'assets/images/products/cello.jpeg'),
(@str_id, 'STR-HAR-01', 'Standard Harp', 'Beautiful 22-string harp.', 450.00, 'Bardic', 2, 'assets/images/products/harp.jpeg');
