CREATE DATABASE IF NOT EXISTS shop_db CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci;

USE shop_db;

CREATE TABLE IF NOT EXISTS products (
    id INT AUTO_INCREMENT PRIMARY KEY,
    name VARCHAR(255) NOT NULL,
    description TEXT,
    price DECIMAL(10, 2) NOT NULL,
    image VARCHAR(255) DEFAULT '/assets/images/placeholder.jpg',
    featured TINYINT(1) DEFAULT 0,
    status TINYINT(1) DEFAULT 1,
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    updated_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

INSERT INTO products (name, description, price, image, featured, status) VALUES
('دفتر 100 برگ', 'دفتر 100 برگ با جلد سخت و کیفیت بالا مناسب برای یادداشت‌برداری در کلاس', 45000, '/assets/images/notebook.jpg', 1, 1),
('خودکار آبی بسته 10 تایی', 'بسته 10 عددی خودکار آبی با کیفیت بالا', 25000, '/assets/images/pen.jpg', 1, 1),
('کیف دانشجویی', 'کیف دانشجویی با طراحی مدرن و فضای مناسب برای لپ‌تاپ', 350000, '/assets/images/bag.jpg', 1, 1),
('ماشین حساب مهندسی', 'ماشین حساب علمی مهندسی با قابلیت‌های پیشرفته', 280000, '/assets/images/calculator.jpg', 1, 1),
('کتاب ریاضیات پیش', 'کتاب کمک درسی ریاضیات پیش‌دانشگاهی', 180000, '/assets/images/book.jpg', 1, 1),
('فلش مموری 32 گیگ', 'فلش مموری با ظرفیت 32 گیگابایت و سرعت بالا', 120000, '/assets/images/usb.jpg', 1, 1),
('دفترچه یادداشت', 'دفترچه یادداشت جیبی 50 برگ', 30000, '/assets/images/notepad.jpg', 0, 1),
('پاک‌کن', 'پاک‌کن سفید با کیفیت بالا', 8000, '/assets/images/eraser.jpg', 0, 1),
('مداد مشکی بسته 12 تایی', 'بسته 12 عددی مداد مشکی با کیفیت عالی', 40000, '/assets/images/pencil.jpg', 0, 1),
('کلاسور', 'کلاسور 4 حلقه با جلد سخت', 55000, '/assets/images/binder.jpg', 0, 1);

CREATE TABLE IF NOT EXISTS orders (
    id INT AUTO_INCREMENT PRIMARY KEY,
    customer_name VARCHAR(255) NOT NULL,
    customer_email VARCHAR(255) NOT NULL,
    customer_phone VARCHAR(20) NOT NULL,
    customer_address TEXT NOT NULL,
    total_price DECIMAL(10, 2) NOT NULL,
    status ENUM('pending', 'processing', 'completed', 'cancelled') DEFAULT 'pending',
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    updated_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

CREATE TABLE IF NOT EXISTS order_items (
    id INT AUTO_INCREMENT PRIMARY KEY,
    order_id INT NOT NULL,
    product_id INT NOT NULL,
    quantity INT NOT NULL,
    price DECIMAL(10, 2) NOT NULL,
    FOREIGN KEY (order_id) REFERENCES orders(id) ON DELETE CASCADE,
    FOREIGN KEY (product_id) REFERENCES products(id) ON DELETE CASCADE
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

