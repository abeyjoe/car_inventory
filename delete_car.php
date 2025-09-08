<?php
require_once 'includes/header.php';

// Redirect to login if not logged in
if (!isLoggedIn()) {
    header("Location: login.php");
    exit();
}

// Redirect if not admin
if (!isAdmin()) {
    header("Location: cars.php");
    exit();
}

// Check if car ID is provided
if (!isset($_GET['id']) || !is_numeric($_GET['id'])) {
    header("Location: cars.php");
    exit();
}

$car_id = $_GET['id'];
$message = '';
$message_type = '';

// Get car data
$stmt = $conn->prepare("SELECT * FROM cars WHERE car_id = ?");
$stmt->bind_param("i", $car_id);
$stmt->execute();
$result = $stmt->get_result();

if ($result->num_rows === 0) {
    header("Location: cars.php");
    exit();
}

$car = $result->fetch_assoc();

// Check if car is sold
$isSold = ($car['status'] === 'Sold');

// Check if form has been submitted for deletion confirmation
if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_POST['confirm_delete'])) {
    
    // Check if car has any sales records
    $checkSales = $conn->prepare("SELECT COUNT(*) as sales_count FROM sales WHERE car_id = ?");
    $checkSales->bind_param("i", $car_id);
    $checkSales->execute();
    $salesResult = $checkSales->get_result()->fetch_assoc();
    
    if ($salesResult['sales_count'] > 0) {
        $message = "Cannot delete car with sales records. Consider marking it as sold instead.";
        $message_type = "danger";
    } else {
        // Delete car image if it exists and is not the default
        if (!empty($car['image']) && $car['image'] !== 'uploads/no-image.jpg' && file_exists($car['image'])) {
            unlink($car['image']);
        }
        
        // Delete car history logs
        $deleteLogsSql = "DELETE FROM inventory_logs WHERE car_id = ?";
        $logsStmt = $conn->prepare($deleteLogsSql);
        $logsStmt->bind_param("i", $car_id);
        $logsStmt->execute();
        
        // Delete car
        $deleteSql = "DELETE FROM cars WHERE car_id = ?";
        $deleteStmt = $conn->prepare($deleteSql);
        $deleteStmt->bind_param("i", $car_id);
        
        if ($deleteStmt->execute()) {
            // Redirect back to cars page with success message
            $_SESSION['message'] = "Car has been permanently deleted.";
            $_SESSION['message_type'] = "success";
            header("Location: cars.php");
            exit();
        } else {
            $message = "Error deleting car: " . $conn->error;
            $message_type = "danger";
        }
    }
}
?>

<div class="card">
    <div class="card-header">
        <h2><i class="fas fa-trash-alt"></i> Delete Car</h2>
        <a href="cars.php" class="btn"><i class="fas fa-arrow-left"></i> Back to Cars</a>
    </div>
    
    <?php if (!empty($message)): ?>
        <div class="alert alert-<?php echo $message_type; ?>">
            <?php echo $message; ?>
        </div>
    <?php endif; ?>
    
    <div class="car-detail">
        <div class="car-image">
            <?php if (!empty($car['image']) && file_exists($car['image'])): ?>
                <img src="<?php echo $car['image']; ?>" alt="<?php echo $car['make'] . ' ' . $car['model']; ?>">
            <?php else: ?>
                <img src="uploads/no-image.jpg" alt="No Image">
            <?php endif; ?>
        </div>
        
        <div class="car-info">
            <h3><?php echo $car['year'] . ' ' . $car['make'] . ' ' . $car['model']; ?></h3>
            
            <div class="status-badge <?php echo getStatusClass($car['status']); ?>" style="margin: 10px 0;">
                <?php echo $car['status']; ?>
            </div>
            
            <ul class="car-info-list">
                <li><strong>VIN:</strong> <?php echo $car['vin']; ?></li>
                <li><strong>Color:</strong> <?php echo $car['color']; ?></li>
                <li><strong>Price:</strong> <?php echo formatPrice($car['price']); ?></li>
                <li><strong>Added Date:</strong> <?php echo date('M d, Y', strtotime($car['added_date'])); ?></li>
            </ul>
            
            <div class="alert alert-danger" style="margin-top: 20px;">
                <h4><i class="fas fa-exclamation-triangle"></i> Warning!</h4>
                <p>You are about to permanently delete this car from the system.</p>
                
                <?php if ($isSold): ?>
                    <p><strong>This car is marked as sold. Deleting it will remove all sales records associated with it.</strong></p>
                <?php endif; ?>
                
                <p>This action cannot be undone. Are you sure you want to proceed?</p>
            </div>
            
            <form action="" method="post" style="margin-top: 20px;">
                <div class="form-group">
                    <button type="submit" name="confirm_delete" class="btn btn-danger">Yes, Delete Car</button>
                    <a href="cars.php" class="btn">Cancel</a>
                </div>
            </form>
        </div>
    </div>
</div>

<?php require_once 'includes/footer.php'; ?>