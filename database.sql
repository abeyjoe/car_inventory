-- Create database
CREATE DATABASE IF NOT EXISTS car_inventory;
USE car_inventory;

-- Create users table
CREATE TABLE IF NOT EXISTS users (
    user_id INT PRIMARY KEY AUTO_INCREMENT,
    username VARCHAR(50) UNIQUE NOT NULL,
    password VARCHAR(255) NOT NULL,
    role ENUM('admin', 'manager', 'user') NOT NULL DEFAULT 'user',
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP
);

-- Create cars table
CREATE TABLE IF NOT EXISTS cars (
    car_id INT PRIMARY KEY AUTO_INCREMENT,
    make VARCHAR(50) NOT NULL,
    model VARCHAR(50) NOT NULL,
    year INT NOT NULL,
    vin VARCHAR(17) UNIQUE NOT NULL,
    color VARCHAR(30) NOT NULL,
    price DECIMAL(10, 2) NOT NULL,
    quantity INT NOT NULL DEFAULT 1,
    status ENUM('In Stock', 'Sold', 'On Hold', 'In Transit') DEFAULT 'In Stock',
    image VARCHAR(255),
    description TEXT,
    added_date TIMESTAMP DEFAULT CURRENT_TIMESTAMP
);

-- Create customers table
CREATE TABLE IF NOT EXISTS customers (
    customer_id INT PRIMARY KEY AUTO_INCREMENT,
    first_name VARCHAR(50) NOT NULL,
    last_name VARCHAR(50) NOT NULL,
    email VARCHAR(100) UNIQUE NOT NULL,
    phone VARCHAR(20) NOT NULL,
    address TEXT,
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP
);

-- Create sales table
CREATE TABLE IF NOT EXISTS sales (
    sale_id INT PRIMARY KEY AUTO_INCREMENT,
    car_id INT NOT NULL,
    customer_id INT NOT NULL,
    sale_price DECIMAL(10, 2) NOT NULL,
    sale_date TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    payment_method ENUM('Cash', 'Credit Card', 'Bank Transfer', 'Other') NOT NULL,
    notes TEXT,
    FOREIGN KEY (car_id) REFERENCES cars(car_id),
    FOREIGN KEY (customer_id) REFERENCES customers(customer_id)
);

-- Create inventory_logs table
CREATE TABLE IF NOT EXISTS inventory_logs (
    log_id INT PRIMARY KEY AUTO_INCREMENT,
    car_id INT NOT NULL,
    user_id INT NOT NULL,
    action VARCHAR(50) NOT NULL,
    old_status VARCHAR(50),
    new_status VARCHAR(50),
    notes TEXT,
    log_date TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    FOREIGN KEY (car_id) REFERENCES cars(car_id),
    FOREIGN KEY (user_id) REFERENCES users(user_id)
);

-- Insert default admin user
INSERT IGNORE INTO users (username, password, role) VALUES 
('admin', '$2y$10$92IXUNpkjO0rOQ5byMi.Ye4oKoEa3Ro9llC/.og/at2.uheWG/igi', 'admin');
-- Default password is 'password'

-- Insert default manager user
INSERT IGNORE INTO users (username, password, role) VALUES 
('manager', '$2y$10$92IXUNpkjO0rOQ5byMi.Ye4oKoEa3Ro9llC/.og/at2.uheWG/igi', 'manager');
-- Default password is 'password'

-- Insert default regular user
INSERT IGNORE INTO users (username, password, role) VALUES 
('user', '$2y$10$92IXUNpkjO0rOQ5byMi.Ye4oKoEa3Ro9llC/.og/at2.uheWG/igi', 'user');
-- Default password is 'password'

-- Insert sample car data
INSERT IGNORE INTO cars (make, model, year, vin, color, price, quantity, status, description) VALUES
('Toyota', 'Camry', 2022, '1HGCM82633A123456', 'Silver', 25999.99, 3, 'In Stock', 'Well-maintained sedan with excellent fuel economy'),
('Honda', 'CR-V', 2021, '2HKRW2H54MH123789', 'Blue', 27500.00, 2, 'In Stock', 'Popular compact SUV with advanced safety features'),
('Ford', 'Mustang', 2023, '1FA6P8CF8M5123456', 'Red', 45000.00, 1, 'In Stock', 'Powerful sports car with premium features'),
('BMW', '3 Series', 2022, 'WBA5R7C54MK123456', 'Black', 42999.99, 2, 'In Stock', 'Luxury sedan with premium interior'),
('Tesla', 'Model 3', 2023, '5YJ3E1EA8PF123456', 'White', 52990.00, 1, 'In Stock', 'All-electric vehicle with autopilot capability'),
('Chevrolet', 'Silverado', 2022, '3GCUDED21MG123456', 'Gray', 39999.99, 2, 'In Stock', 'Full-size pickup truck with towing package'),
('Volkswagen', 'Golf', 2021, 'WVWAA7AU6MW123456', 'Green', 23500.00, 1, 'In Stock', 'Compact hatchback with great handling'),
('Hyundai', 'Tucson', 2023, 'KM8J3CA46PU123456', 'Pearl White', 29999.99, 3, 'In Stock', 'Modern compact SUV with hybrid option'),
('Mercedes-Benz', 'C-Class', 2022, 'WDDWF8FB1MR123456', 'Silver', 47500.00, 1, 'In Stock', 'Premium luxury sedan with latest tech'),
('Audi', 'Q5', 2023, 'WA1BNAFY8P2123456', 'Gray', 49999.99, 2, 'In Stock', 'Luxury compact SUV with Quattro AWD');

-- Insert sample customer data
INSERT IGNORE INTO customers (first_name, last_name, email, phone, address) VALUES
('John', 'Doe', 'john.doe@email.com', '555-0101', '123 Main St, Anytown, ST 12345'),
('Jane', 'Smith', 'jane.smith@email.com', '555-0102', '456 Oak Ave, Somewhere, ST 12346'),
('Robert', 'Johnson', 'robert.j@email.com', '555-0103', '789 Pine Rd, Elsewhere, ST 12347');

-- Insert sample sales data
INSERT IGNORE INTO sales (car_id, customer_id, sale_price, payment_method, notes) VALUES
(1, 1, 24500.00, 'Credit Card', 'First-time buyer discount applied'),
(3, 2, 43000.00, 'Bank Transfer', 'Extended warranty purchased'),
(5, 3, 51500.00, 'Bank Transfer', 'Trade-in deal'); 