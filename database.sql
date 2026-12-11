CREATE DATABASE IF NOT EXISTS smartcanteen CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci;
USE smartcanteen;

CREATE TABLE IF NOT EXISTS admins (
  id INT AUTO_INCREMENT PRIMARY KEY,
  username VARCHAR(50) NOT NULL UNIQUE,
  password_hash VARCHAR(255) NOT NULL,
  created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP
) ENGINE=InnoDB;

CREATE TABLE IF NOT EXISTS products (
  id INT AUTO_INCREMENT PRIMARY KEY,
  name VARCHAR(120) NOT NULL,
  category VARCHAR(60) NOT NULL DEFAULT 'Makanan',
  price INT NOT NULL,
  emoji VARCHAR(20) NOT NULL DEFAULT '🍽️',
  description VARCHAR(255) NULL,
  is_available TINYINT(1) NOT NULL DEFAULT 1,
  created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP
) ENGINE=InnoDB;

CREATE TABLE IF NOT EXISTS orders (
  id INT AUTO_INCREMENT PRIMARY KEY,
  order_code VARCHAR(30) NOT NULL UNIQUE,
  customer_name VARCHAR(120) NOT NULL,
  phone VARCHAR(30) NOT NULL,
  note TEXT NULL,
  payment_method ENUM('cash','transfer') NOT NULL DEFAULT 'cash',
  total INT NOT NULL,
  status ENUM('pending','confirmed','preparing','ready','completed','cancelled') NOT NULL DEFAULT 'pending',
  created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP
) ENGINE=InnoDB;

CREATE TABLE IF NOT EXISTS order_items (
  id INT AUTO_INCREMENT PRIMARY KEY,
  order_id INT NOT NULL,
  product_id INT NULL,
  product_name VARCHAR(120) NOT NULL,
  price INT NOT NULL,
  quantity INT NOT NULL,
  subtotal INT NOT NULL,
  CONSTRAINT fk_order_items_order FOREIGN KEY (order_id) REFERENCES orders(id) ON DELETE CASCADE,
  CONSTRAINT fk_order_items_product FOREIGN KEY (product_id) REFERENCES products(id) ON DELETE SET NULL
) ENGINE=InnoDB;

INSERT INTO admins (username,password_hash)
SELECT 'admin', '$2y$10$92IXUNpkjO0rOQ5byMi.Ye4oKoEa3Ro9llC/.og/at2uheWG/igi.'
WHERE NOT EXISTS (SELECT 1 FROM admins WHERE username='admin');

INSERT INTO products (name,category,price,emoji,description) VALUES
('Nasi Ayam Crispy','Makanan',15000,'🍗','Ayam crispy gurih dengan nasi hangat.'),
('Mie Pedas Level','Makanan',12000,'🍜','Mie kenyal dengan pilihan tingkat pedas.'),
('Rice Bowl Teriyaki','Makanan',18000,'🍱','Rice bowl ayam saus teriyaki.'),
('Roti Cokelat','Snack',8000,'🥐','Roti lembut dengan isian cokelat.'),
('Es Teh Manis','Minuman',5000,'🧋','Minuman segar teman makan siang.'),
('Strawberry Milk','Minuman',10000,'🍓','Susu stroberi manis dan creamy.')
ON DUPLICATE KEY UPDATE name=VALUES(name);
