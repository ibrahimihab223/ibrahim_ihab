CREATE DATABASE IF NOT EXISTS shopco CHARACTER
SET
    utf8mb4 COLLATE utf8mb4_unicode_ci;

USE shopco;

CREATE TABLE
    IF NOT EXISTS users (
        id INT UNSIGNED AUTO_INCREMENT PRIMARY KEY,
        name VARCHAR(120) NOT NULL,
        email VARCHAR(190) NOT NULL UNIQUE,
        password_hash VARCHAR(255) NOT NULL,
        is_admin TINYINT(1) NOT NULL DEFAULT 0,
        created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP
    ) ENGINE = InnoDB;

CREATE TABLE
    IF NOT EXISTS products (
        id INT UNSIGNED AUTO_INCREMENT PRIMARY KEY,
        sku VARCHAR(60) NOT NULL UNIQUE,
        name VARCHAR(190) NOT NULL,
        rating DECIMAL(2, 1) NOT NULL DEFAULT 0,
        price DECIMAL(10, 2) NOT NULL,
        old_price DECIMAL(10, 2) NULL,
        image VARCHAR(255) NOT NULL,
        description TEXT NOT NULL
    ) ENGINE = InnoDB;

CREATE TABLE
    IF NOT EXISTS cart_items (
        id INT UNSIGNED AUTO_INCREMENT PRIMARY KEY,
        user_id INT UNSIGNED NOT NULL,
        product_id INT UNSIGNED NOT NULL,
        quantity INT UNSIGNED NOT NULL DEFAULT 1,
        size VARCHAR(30) NOT NULL DEFAULT 'Large',
        color VARCHAR(30) NOT NULL DEFAULT 'Black',
        UNIQUE KEY unique_cart_item (user_id, product_id, size, color),
        FOREIGN KEY (user_id) REFERENCES users (id) ON DELETE CASCADE,
        FOREIGN KEY (product_id) REFERENCES products (id) ON DELETE CASCADE
    ) ENGINE = InnoDB;

CREATE TABLE
    IF NOT EXISTS orders (
        id INT UNSIGNED AUTO_INCREMENT PRIMARY KEY,
        user_id INT UNSIGNED NOT NULL,
        subtotal DECIMAL(10, 2) NOT NULL,
        discount DECIMAL(10, 2) NOT NULL DEFAULT 0,
        delivery_fee DECIMAL(10, 2) NOT NULL DEFAULT 0,
        total DECIMAL(10, 2) NOT NULL,
        status VARCHAR(30) NOT NULL DEFAULT 'pending',
        payment_session_id VARCHAR(255) NULL UNIQUE,
        created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
        FOREIGN KEY (user_id) REFERENCES users (id) ON DELETE CASCADE
    ) ENGINE = InnoDB;

CREATE TABLE
    IF NOT EXISTS order_items (
        id INT UNSIGNED AUTO_INCREMENT PRIMARY KEY,
        order_id INT UNSIGNED NOT NULL,
        product_id INT UNSIGNED NOT NULL,
        quantity INT UNSIGNED NOT NULL,
        price DECIMAL(10, 2) NOT NULL,
        size VARCHAR(30) NOT NULL,
        color VARCHAR(30) NOT NULL,
        FOREIGN KEY (order_id) REFERENCES orders (id) ON DELETE CASCADE,
        FOREIGN KEY (product_id) REFERENCES products (id)
    ) ENGINE = InnoDB;

INSERT INTO
    products (
        sku,
        name,
        rating,
        price,
        old_price,
        image,
        description
    )
VALUES
    (
        'tape',
        'T-shirt with Tape Details',
        4.5,
        120,
        NULL,
        '52ce3b469d8d7ff6e33f95a574450e07218fc909.png',
        'Soft premium cotton T-shirt with modern tape details.'
    ),
    (
        'jeans',
        'Skinny Fit Jeans',
        3.5,
        240,
        260,
        '769b9d60ff941dde9bc0e54431b8d8fe3182f5e9.png',
        'Slim-fit stretch denim jeans for everyday comfort.'
    ),
    (
        'check',
        'Checkered Shirt',
        4.5,
        180,
        NULL,
        '15e68c103095df99e905b164718348af952a0f64.png',
        'Classic checkered shirt made for smart casual looks.'
    ),
    (
        'sleeve',
        'Sleeve Striped T-shirt',
        4.5,
        130,
        160,
        '21d6bcec533545a2b1e10e90b8059bc1bc97eab5.png',
        'Striped sleeve T-shirt with a breathable cotton blend.'
    ),
    (
        'vert',
        'Vertical Striped Shirt',
        5.0,
        212,
        232,
        '51c45a78b417beff6f8fa6310534f3755fd23c5a.png',
        'A refined vertical striped shirt with a polished finish.'
    ),
    (
        'courage',
        'Courage Graphic T-shirt',
        4.0,
        145,
        NULL,
        '52ce3b469d8d7ff6e33f95a574450e07218fc909.png',
        'Bold graphic T-shirt with a comfortable relaxed fit.'
    ),
    (
        'bermuda',
        'Loose Fit Bermuda Shorts',
        3.0,
        80,
        NULL,
        '89515d714a66d9ca1401101dee4cc689f8bb5ad2.png',
        'Lightweight Bermuda shorts designed for warm days.'
    ),
    (
        'faded',
        'Faded Skinny Jeans',
        4.5,
        210,
        NULL,
        '769b9d60ff941dde9bc0e54431b8d8fe3182f5e9.png',
        'Faded skinny jeans with flexible fabric and modern styling.'
    ),
    (
        'grad',
        'Gradient Graphic T-shirt',
        3.5,
        145,
        NULL,
        '21d6bcec533545a2b1e10e90b8059bc1bc97eab5.png',
        'Gradient graphic T-shirt for standout casual outfits.'
    ),
    (
        'polo',
        'Polo with Tipping Details',
        4.5,
        180,
        NULL,
        '15e68c103095df99e905b164718348af952a0f64.png',
        'Clean polo shirt with contrasting tipping details.'
    ),
    (
        'bstripe',
        'Black Striped T-shirt',
        5.0,
        120,
        160,
        '51c45a78b417beff6f8fa6310534f3755fd23c5a.png',
        'Minimal black striped T-shirt in soft jersey fabric.'
    ),
    (
        'contrast',
        'Polo with Contrast Trims',
        4.0,
        212,
        242,
        '52ce3b469d8d7ff6e33f95a574450e07218fc909.png',
        'Polo shirt finished with contrasting trim accents.'
    ) ON DUPLICATE KEY
UPDATE name =
VALUES
    (name),
    rating =
VALUES
    (rating),
    price =
VALUES
    (price),
    old_price =
VALUES
    (old_price),
    image =
VALUES
    (image),
    description =
VALUES
    (description);