<?php
require_once 'includes/header.php';

// Redirect to login if not logged in
if (!isLoggedIn()) {
    header("Location: login.php");
    exit();
}

$error = '';
$success = '';

// Get car_id from URL if provided
$car_id = isset($_GET['car_id']) ? (int)$_GET['car_id'] : 0;

// Get available cars (not sold)
$cars = $conn->query("SELECT car_id, make, model, year, price FROM cars WHERE status != 'Sold' ORDER BY make, model");

// Get customers
$customers = $conn->query("SELECT customer_id, first_name, last_name, email FROM customers ORDER BY last_name, first_name");

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $car_id = (int)$_POST['car_id'];
    $customer_id = (int)$_POST['customer_id'];
    $sale_price = (float)$_POST['sale_price'];
    $payment_method = clean($_POST['payment_method']);
    $notes = clean($_POST['notes']);
    
    // Validate inputs
    if ($car_id <= 0) {
        $error = "Please select a car";
    } elseif ($customer_id <= 0) {
        $error = "Please select a customer";
    } elseif ($sale_price <= 0) {
        $error = "Sale price must be greater than 0";
    } elseif (empty($payment_method)) {
        $error = "Please select a payment method";
    } else {
        // Start transaction
        $conn->begin_transaction();
        
        try {
            // Insert sale record
            $stmt = $conn->prepare("INSERT INTO sales (car_id, customer_id, sale_price, payment_method, notes) VALUES (?, ?, ?, ?, ?)");
            $stmt->bind_param("iidss", $car_id, $customer_id, $sale_price, $payment_method, $notes);
            $stmt->execute();
            
            // Update car status
            $stmt = $conn->prepare("UPDATE cars SET status = 'Sold' WHERE car_id = ?");
            $stmt->bind_param("i", $car_id);
            $stmt->execute();
            
            // Commit transaction
            $conn->commit();
            
            $success = "Sale recorded successfully!";
            
            // Redirect to sales page after 2 seconds
            header("refresh:2;url=sales.php");
            
        } catch (Exception $e) {
            // Rollback transaction on error
            $conn->rollback();
            $error = "Error recording sale: " . $e->getMessage();
        }
    }
}
?>

<div class="card">
    <div class="card-header">
        <h2><i class="fas fa-plus-circle"></i> Add New Sale</h2>
    </div>
    
    <?php if ($error): ?>
        <div class="alert alert-danger"><?php echo $error; ?></div>
    <?php endif; ?>
    
    <?php if ($success): ?>
        <div class="alert alert-success"><?php echo $success; ?></div>
    <?php endif; ?>
    
    <form action="" method="post" class="form">
        <div class="form-group">
            <label for="car_id">Select Car</label>
            <select name="car_id" id="car_id" class="form-control" required>
                <option value="">Select a car</option>
                <?php while ($car = $cars->fetch_assoc()): ?>
                    <option value="<?php echo $car['car_id']; ?>" 
                            <?php echo $car_id === $car['car_id'] ? 'selected' : ''; ?>
                            data-price="<?php echo $car['price']; ?>">
                        <?php echo $car['year'] . ' ' . $car['make'] . ' ' . $car['model']; ?>
                    </option>
                <?php endwhile; ?>
            </select>
        </div>
        
        <div class="form-group">
            <label for="customer_id">Select Customer</label>
            <select name="customer_id" id="customer_id" class="form-control" required>
                <option value="">Select a customer</option>
                <?php while ($customer = $customers->fetch_assoc()): ?>
                    <option value="<?php echo $customer['customer_id']; ?>">
                        <?php echo $customer['last_name'] . ', ' . $customer['first_name']; ?>
                        (<?php echo $customer['email']; ?>)
                    </option>
                <?php endwhile; ?>
            </select>
        </div>
        
        <div class="form-group">
            <label for="sale_price">Sale Price</label>
            <input type="number" name="sale_price" id="sale_price" class="form-control" step="0.01" required>
        </div>
        
        <div class="form-group">
            <label for="payment_method">Payment Method</label>
            <select name="payment_method" id="payment_method" class="form-control" required>
                <option value="">Select payment method</option>
                <option value="Cash">Cash</option>
                <option value="Credit Card">Credit Card</option>
                <option value="Bank Transfer">Bank Transfer</option>
                <option value="Other">Other</option>
            </select>
        </div>
        
        <div class="form-group">
            <label for="notes">Notes</label>
            <textarea name="notes" id="notes" class="form-control" rows="3"></textarea>
        </div>
        
        <div class="form-group">
            <button type="submit" class="btn btn-success">Record Sale</button>
            <a href="sales.php" class="btn">Cancel</a>
        </div>
    </form>
</div>

<script>
document.getElementById('car_id').addEventListener('change', function() {
    const selectedOption = this.options[this.selectedIndex];
    const price = selectedOption.getAttribute('data-price');
    document.getElementById('sale_price').value = price;
});
</script>

<?php require_once 'includes/footer.php'; ?> 