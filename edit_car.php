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
    $image = $car['image']; // Keep the existing image by default
    
    // Check if the VIN has changed and if it already exists for another car
    if ($vin !== $car['vin']) {
        $checkVin = $conn->prepare("SELECT car_id FROM cars WHERE vin = ? AND car_id != ?");
        $checkVin->bind_param("si", $vin, $car_id);
        $checkVin->execute();
        $vinResult = $checkVin->get_result();
        
        if ($vinResult->num_rows > 0) {
            $message = "A car with this VIN already exists in the system.";
            $message_type = "danger";
        }
    }
    
    // Handle image upload if a new image is provided
    if (!empty($_FILES['car_image']['name'])) {
        $uploadResult = uploadCarImage($_FILES['car_image']);
        if ($uploadResult['success']) {
            // If there's an old image, delete it (except the default no-image)
            if (!empty($car['image']) && $car['image'] !== 'uploads/no-image.jpg' && file_exists($car['image'])) {
                unlink($car['image']);
            }
            $image = $uploadResult['file_path'];
        } else {
            $message = $uploadResult['message'];
            $message_type = "danger";
        }
    }
    
    // If no error, update car data
    if (empty($message)) {
        $stmt = $conn->prepare("
            UPDATE cars SET 
                make = ?, model = ?, year = ?, color = ?, vin = ?, 
                price = ?, description = ?, status = ?, image = ?, quantity = ?
            WHERE car_id = ?
        ");
        
        $stmt->bind_param(
            "ssissssssii",
            $make, $model, $year, $color, $vin, 
            $price, $description, $status, $image, $quantity, $car_id
        );
        
        if ($stmt->execute()) {
            // Log the action
            logInventoryAction($car_id, $_SESSION['user_id'], 'Updated', $car['status'], $status, 'Car details updated');
            
            $message = "Car updated successfully!";
            $message_type = "success";
            
            // Redirect after short delay
            header("refresh:1;url=cars.php");
        } else {
            $message = "Error updating car: " . $conn->error;
            $message_type = "danger";
        }
        
        $stmt->close();
    }
}
?>

<div class="card">
    <div class="card-header">
        <h2><i class="fas fa-edit"></i> Edit Car</h2>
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
                <input type="text" id="make" name="make" value="<?php echo $car['make']; ?>" required>
            </div>
            
            <div class="form-group">
                <label for="model">Model</label>
                <input type="text" id="model" name="model" value="<?php echo $car['model']; ?>" required>
            </div>
            
            <div class="form-group">
                <label for="year">Year</label>
                <input type="number" id="year" name="year" min="1900" max="<?php echo date('Y') + 1; ?>" value="<?php echo $car['year']; ?>" required>
            </div>
        </div>
        
        <div class="form-row">
            <div class="form-group">
                <label for="color">Color</label>
                <input type="text" id="color" name="color" value="<?php echo $car['color']; ?>" required>
            </div>
            
            <div class="form-group">
                <label for="vin">VIN</label>
                <input type="text" id="vin" name="vin" maxlength="17" value="<?php echo $car['vin']; ?>" required>
            </div>
        </div>
        
        <div class="form-row">
            <div class="form-group">
                <label for="price">Selling Price</label>
                <input type="number" id="price" name="price" step="0.01" min="0" value="<?php echo $car['price']; ?>" required>
                <button type="button" id="calculate-price" class="btn btn-sm" style="margin-top: 5px;">Calculate Price</button>
            </div>
            
            <div class="form-group">
                <label for="quantity">Quantity</label>
                <input type="number" id="quantity" name="quantity" min="1" value="<?php echo $car['quantity']; ?>" required>
            </div>
        </div>
        
        <div class="form-row">
            <div class="form-group">
                <label for="status">Status</label>
                <select id="status" name="status" required>
                    <option value="In Stock" <?php echo $car['status'] === 'In Stock' ? 'selected' : ''; ?>>In Stock</option>
                    <option value="Sold" <?php echo $car['status'] === 'Sold' ? 'selected' : ''; ?>>Sold</option>
                    <option value="On Hold" <?php echo $car['status'] === 'On Hold' ? 'selected' : ''; ?>>On Hold</option>
                    <option value="In Transit" <?php echo $car['status'] === 'In Transit' ? 'selected' : ''; ?>>In Transit</option>
                </select>
            </div>
        </div>
        
        <div class="form-group">
            <label for="description">Description</label>
            <textarea id="description" name="description" rows="4"><?php echo $car['description']; ?></textarea>
        </div>
        
        <div class="form-group">
            <label for="car_image">Car Image</label>
            <input type="file" id="car_image" name="car_image" accept="image/jpeg, image/png, image/jpg">
            <small>Max file size: 5MB. Allowed formats: JPG, JPEG, PNG</small>
            <div style="margin-top: 10px;">
                <?php if (!empty($car['image']) && file_exists($car['image'])): ?>
                    <img id="image-preview" src="<?php echo $car['image']; ?>" alt="Car Image" style="max-width: 300px; display: block;">
                <?php else: ?>
                    <img id="image-preview" src="uploads/no-image.jpg" alt="No Image" style="max-width: 300px; display: block;">
                <?php endif; ?>
            </div>
        </div>
        
        <div class="form-group">
            <button type="submit" class="btn btn-success">Update Car</button>
            <a href="cars.php" class="btn btn-danger">Cancel</a>
        </div>
    </form>
</div>

<script>
    document.addEventListener('DOMContentLoaded', function() {
        // Calculate price based on cost and profit margin
        document.getElementById('calculate-price').addEventListener('click', function() {
            const costPrice = parseFloat(document.getElementById('cost_price').value);
            const profitMargin = parseFloat(document.getElementById('profit_margin').value);
            
            if (!isNaN(costPrice) && !isNaN(profitMargin)) {
                const sellingPrice = costPrice + (costPrice * (profitMargin / 100));
                document.getElementById('price').value = sellingPrice.toFixed(2);
            }
        });
        
        // Image preview for new uploads
        const carImageInput = document.getElementById('car_image');
        if (carImageInput) {
            carImageInput.addEventListener('change', function() {
                const preview = document.getElementById('image-preview');
                const file = this.files[0];
                
                if (file) {
                    const reader = new FileReader();
                    reader.onload = function(e) {
                        preview.src = e.target.result;
                        preview.style.display = 'block';
                    }
                    reader.readAsDataURL(file);
                }
            });
        }
    });
</script>

<?php require_once 'includes/footer.php'; ?>