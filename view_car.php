<?php
require_once 'includes/header.php';

// Redirect to login if not logged in
if (!isLoggedIn()) {
    header("Location: login.php");
    exit();
}

// Check if car ID is provided
if (!isset($_GET['id']) || !is_numeric($_GET['id'])) {
    header("Location: cars.php");
    exit();
}

$car_id = $_GET['id'];

// Get car data - simplified query without inventory_logs
$stmt = $conn->prepare("SELECT * FROM cars WHERE car_id = ?");
$stmt->bind_param("i", $car_id);
$stmt->execute();
$result = $stmt->get_result();

if ($result->num_rows === 0) {
    header("Location: cars.php");
    exit();
}

$car = $result->fetch_assoc();
?>

<div class="card">
    <div class="card-header">
        <h2><i class="fas fa-car"></i> Car Details</h2>
        <div>
            <a href="cars.php" class="btn"><i class="fas fa-arrow-left"></i> Back to Cars</a>
            <?php if (isManager()): ?>
            <a href="edit_car.php?id=<?php echo $car['car_id']; ?>" class="btn btn-warning"><i class="fas fa-edit"></i> Edit</a>
            <?php if ($car['status'] !== 'Sold'): ?>
                <a href="add_sale.php?car_id=<?php echo $car['car_id']; ?>" class="btn btn-success"><i class="fas fa-dollar-sign"></i> Sell</a>
            <?php endif; ?>
            <?php endif; ?>
        </div>
    </div>
    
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
                <?php if (isManager()): ?>
                <li><strong>VIN:</strong> <?php echo $car['vin']; ?></li>
                <?php endif; ?>
                <li><strong>Color:</strong> <?php echo $car['color']; ?></li>
                <li><strong>Year:</strong> <?php echo $car['year']; ?></li>
                <?php if (isManager()): ?>
                <li><strong>Added Date:</strong> <?php echo date('M d, Y', strtotime($car['added_date'])); ?></li>
                <?php endif; ?>
            </ul>
            
            <?php if (isManager()): ?>
                <ul class="car-info-list">
                    <li><strong>Selling Price:</strong> <?php echo formatPrice($car['price']); ?></li>
                </ul>
            <?php else: ?>
                <ul class="car-info-list">
                    <li><strong>Price:</strong> <?php echo formatPrice($car['price']); ?></li>
                </ul>
            <?php endif; ?>
            
            <?php if (!empty($car['description']) && isManager()): ?>
                <h4>Description</h4>
                <div style="margin: 10px 0; line-height: 1.6;">
                    <?php echo nl2br($car['description']); ?>
                </div>
            <?php endif; ?>
        </div>
    </div>
</div>

<?php require_once 'includes/footer.php'; ?>