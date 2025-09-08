<?php
require_once 'includes/header.php';

// Redirect to login if not logged in
if (!isLoggedIn()) {
    header("Location: login.php");
    exit();
}

$message = '';
$message_type = '';

// Handle form submission
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    // Get form data
    $make = clean($_POST['make']);
    $model = clean($_POST['model']);
    $year = clean($_POST['year']);
    $color = clean($_POST['color']);
    $vin = clean($_POST['vin']);
    $price = clean($_POST['price']);
    $description = clean($_POST['description']);
    $status = clean($_POST['status']);
    $quantity = clean($_POST['quantity']);
    $image = null;
    
    // Check if car with same VIN already exists
    $checkVin = $conn->prepare("SELECT car_id FROM cars WHERE vin = ?");
    $checkVin->bind_param("s", $vin);
    $checkVin->execute();
    $vinResult = $checkVin->get_result();
    
    if ($vinResult->num_rows > 0) {
        $message = "A car with this VIN already exists in the system.";
        $message_type = "danger";
    } else {
        // Handle image upload
        if (!empty($_FILES['car_image']['name'])) {
            $uploadResult = uploadCarImage($_FILES['car_image']);
            if ($uploadResult['success']) {
                $image = $uploadResult['file_path'];
            } else {
                $message = $uploadResult['message'];
                $message_type = "danger";
            }
        }
        
        // If no error, insert car data
        if (empty($message)) {
            $stmt = $conn->prepare("
                INSERT INTO cars (
                    make, model, year, color, vin, price, description, status, image, quantity
                ) VALUES (
                    ?, ?, ?, ?, ?, ?, ?, ?, ?, ?
                )
            ");
            
            $stmt->bind_param(
                "ssissssssi",
                $make, $model, $year, $color, $vin, $price, $description, $status, $image, $quantity
            );
            
            if ($stmt->execute()) {
                $carId = $conn->insert_id;
                
                // Log the action if the function exists
                if (function_exists('logInventoryAction')) {
                    logInventoryAction($carId, $_SESSION['user_id'], 'Added', null, $status, 'New car added to inventory');
                }
                
                $message = "Car added successfully!";
                $message_type = "success";
                
                // Redirect after short delay
                header("refresh:1;url=cars.php");
            } else {
                $message = "Error adding car: " . $conn->error;
                $message_type = "danger";
            }
            
            $stmt->close();
        }
    }
}
?>

<div class="card">
    <div class="card-header">
        <h2><i class="fas fa-plus-circle"></i> Add New Car</h2>
        <a href="cars.php" class="btn"><i class="fas fa-arrow-left"></i> Back to Cars</a>
    </div>
    
    <?php if (!empty($message)): ?>
        <div class="alert alert-<?php echo $message_type; ?>">
            <?php echo $message; ?>
        </div>
    <?php endif; ?>
    
    <form action="" method="post" enctype="multipart/form-data" id="car-form">
        <div class="form-row">
            <div class="form-group">
                <label for="make">Make</label>
                <input type="text" id="make" name="make" required>
            </div>
            
            <div class="form-group">
                <label for="model">Model</label>
                <input type="text" id="model" name="model" required>
            </div>
            
            <div class="form-group">
                <label for="year">Year</label>
                <input type="number" id="year" name="year" min="1900" max="<?php echo date('Y') + 1; ?>" required>
            </div>
        </div>
        
        <div class="form-row">
            <div class="form-group">
                <label for="color">Color</label>
                <input type="text" id="color" name="color" required>
            </div>
            
            <div class="form-group">
                <label for="vin">VIN</label>
                <input type="text" id="vin" name="vin" maxlength="17" required>
            </div>
            
            <div class="form-group">
                <label for="price">Price</label>
                <input type="number" id="price" name="price" step="0.01" min="0" required>
            </div>
            
            <div class="form-group">
                <label for="quantity">Quantity</label>
                <input type="number" id="quantity" name="quantity" min="1" value="1" required>
            </div>
        </div>
        
        <div class="form-row">
            <div class="form-group">
                <label for="status">Status</label>
                <select id="status" name="status" required>
                    <option value="In Stock">In Stock</option>
                    <option value="On Hold">On Hold</option>
                    <option value="In Transit">In Transit</option>
                </select>
            </div>
            
            <div class="form-group">
                <label for="car_image">Car Image</label>
                <input type="file" id="car_image" name="car_image" accept="image/*">
            </div>
        </div>
        
        <div class="form-group">
            <label for="description">Description</label>
            <textarea id="description" name="description" rows="4"></textarea>
        </div>
        
        <div class="form-group">
            <button type="submit" class="btn btn-success">Add Car</button>
            <a href="cars.php" class="btn">Cancel</a>
        </div>
    </form>
</div>

<?php require_once 'includes/footer.php'; ?>