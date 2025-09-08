<?php
session_start();

// Check if user is logged in
function isLoggedIn() {
    return isset($_SESSION['user_id']);
}

// Check if user has admin role
function isAdmin() {
    return isset($_SESSION['role']) && $_SESSION['role'] == 'admin';
}

// Check if user has manager role
function isManager() {
    return isset($_SESSION['role']) && ($_SESSION['role'] == 'manager' || $_SESSION['role'] == 'admin');
}

// Check if user has specific permission
function hasPermission($role) {
    if ($role == 'admin') {
        return isAdmin();
    } elseif ($role == 'manager') {
        return isManager();
    }
    return false;
}

// Clean input data
function clean($data) {
    global $conn;
    $data = trim($data);
    $data = stripslashes($data);
    $data = htmlspecialchars($data);
    if ($conn) {
        $data = $conn->real_escape_string($data);
    }
    return $data;
}

// Generate unique file name for uploads
function generateUniqueFileName($originalName) {
    $extension = pathinfo($originalName, PATHINFO_EXTENSION);
    return uniqid() . '_' . time() . '.' . $extension;
}

// Format price with currency symbol
function formatPrice($price) {
    return '$' . number_format($price, 2);
}

// Get car status with appropriate CSS class
function getStatusClass($status) {
    switch ($status) {
        case 'In Stock':
            return 'status-available';
        case 'Sold':
            return 'status-sold';
        case 'On Hold':
            return 'status-hold';
        case 'In Transit':
            return 'status-transit';
        default:
            return '';
    }
}

// Log inventory changes
function logInventoryAction($car_id, $user_id, $action, $old_status = null, $new_status = null, $notes = '') {
    global $conn;
    
    // Check if inventory_logs table exists
    $table_check = $conn->query("SHOW TABLES LIKE 'inventory_logs'");
    if ($table_check->num_rows === 0) {
        // Table doesn't exist, create it
        $create_table = "CREATE TABLE IF NOT EXISTS inventory_logs (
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
        )";
        
        if (!$conn->query($create_table)) {
            // If table creation fails, just return without logging
            return false;
        }
    }
    
    $stmt = $conn->prepare("INSERT INTO inventory_logs (car_id, user_id, action, old_status, new_status, notes) VALUES (?, ?, ?, ?, ?, ?)");
    $stmt->bind_param("iissss", $car_id, $user_id, $action, $old_status, $new_status, $notes);
    return $stmt->execute();
}

// Get total inventory value
function getTotalInventoryValue() {
    global $conn;
    $result = $conn->query("SELECT SUM(price) as total FROM cars WHERE status = 'In Stock'");
    $row = $result->fetch_assoc();
    return $row['total'] ?: 0;
}

// Get car count by status
function getCarCountByStatus($status) {
    global $conn;
    $stmt = $conn->prepare("SELECT COUNT(*) as count FROM cars WHERE status = ?");
    $stmt->bind_param("s", $status);
    $stmt->execute();
    $result = $stmt->get_result();
    $row = $result->fetch_assoc();
    $stmt->close();
    return $row['count'];
}

// Handle upload of car image
function uploadCarImage($file) {
    $targetDir = "uploads/";
    $fileName = generateUniqueFileName(basename($file["name"]));
    $targetFile = $targetDir . $fileName;
    $imageFileType = strtolower(pathinfo($targetFile, PATHINFO_EXTENSION));
    
    // Check if file is an actual image
    $check = getimagesize($file["tmp_name"]);
    if($check === false) {
        return array('success' => false, 'message' => 'File is not an image.');
    }
    
    // Check file size (limit to 5MB)
    if ($file["size"] > 5000000) {
        return array('success' => false, 'message' => 'File is too large. Maximum 5MB allowed.');
    }
    
    // Allow certain file formats
    if($imageFileType != "jpg" && $imageFileType != "png" && $imageFileType != "jpeg") {
        return array('success' => false, 'message' => 'Only JPG, JPEG, PNG files are allowed.');
    }
    
    // Try to upload file
    if (move_uploaded_file($file["tmp_name"], $targetFile)) {
        return array('success' => true, 'file_path' => $targetFile);
    } else {
        return array('success' => false, 'message' => 'There was an error uploading your file.');
    }
}

// Calculate profit for a sale
function calculateProfit($saleId) {
    global $conn;
    $stmt = $conn->prepare("
        SELECT s.sale_price, c.cost_price 
        FROM sales s 
        JOIN cars c ON s.car_id = c.car_id 
        WHERE s.sale_id = ?
    ");
    $stmt->bind_param("i", $saleId);
    $stmt->execute();
    $result = $stmt->get_result();
    
    if ($row = $result->fetch_assoc()) {
        return $row['sale_price'] - $row['cost_price'];
    }
    
    return 0;
}

// Get monthly sales data for reports
function getMonthlySalesData($year) {
    global $conn;
    $monthlyData = array_fill(0, 12, 0);
    
    $stmt = $conn->prepare("
        SELECT MONTH(sale_date) as month, SUM(sale_price) as total 
        FROM sales 
        WHERE YEAR(sale_date) = ? 
        GROUP BY MONTH(sale_date)
    ");
    $stmt->bind_param("i", $year);
    $stmt->execute();
    $result = $stmt->get_result();
    
    while ($row = $result->fetch_assoc()) {
        $monthlyData[$row['month'] - 1] = $row['total'];
    }
    
    return $monthlyData;
}
?>