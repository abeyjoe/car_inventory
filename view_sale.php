<?php
require_once 'includes/header.php';

// Redirect to login if not logged in
if (!isLoggedIn()) {
    header("Location: login.php");
    exit();
}

// Check if sale ID is provided
if (!isset($_GET['id']) || !is_numeric($_GET['id'])) {
    header("Location: sales.php");
    exit();
}

$sale_id = $_GET['id'];

// Get sale data with car and customer details
$stmt = $conn->prepare("
    SELECT s.*, c.make, c.model, c.year, c.vin, c.color, 
           cu.first_name, cu.last_name, cu.email, cu.phone, cu.address
    FROM sales s
    JOIN cars c ON s.car_id = c.car_id
    JOIN customers cu ON s.customer_id = cu.customer_id
    WHERE s.sale_id = ?
");
$stmt->bind_param("i", $sale_id);
$stmt->execute();
$result = $stmt->get_result();

if ($result->num_rows === 0) {
    header("Location: sales.php");
    exit();
}

$sale = $result->fetch_assoc();
?>

<div class="card">
    <div class="card-header">
        <h2><i class="fas fa-file-invoice-dollar"></i> Sale Details</h2>
        <div>
            <a href="sales.php" class="btn"><i class="fas fa-arrow-left"></i> Back to Sales</a>
            <?php if (isAdmin()): ?>
                <a href="delete_sale.php?id=<?php echo $sale['sale_id']; ?>" 
                   class="btn btn-danger delete-btn"><i class="fas fa-trash"></i> Delete</a>
            <?php endif; ?>
        </div>
    </div>
    
    <div class="sale-details">
        <div class="detail-section">
            <h3>Vehicle Information</h3>
            <table class="detail-table">
                <tr>
                    <th>Make/Model:</th>
                    <td><?php echo $sale['year'] . ' ' . $sale['make'] . ' ' . $sale['model']; ?></td>
                </tr>
                <tr>
                    <th>VIN:</th>
                    <td><?php echo $sale['vin']; ?></td>
                </tr>
                <tr>
                    <th>Color:</th>
                    <td><?php echo $sale['color']; ?></td>
                </tr>
            </table>
        </div>
        
        <div class="detail-section">
            <h3>Sale Information</h3>
            <table class="detail-table">
                <tr>
                    <th>Sale Date:</th>
                    <td><?php echo date('M d, Y', strtotime($sale['sale_date'])); ?></td>
                </tr>
                <tr>
                    <th>Sale Price:</th>
                    <td><?php echo formatPrice($sale['sale_price']); ?></td>
                </tr>
                <tr>
                    <th>Payment Method:</th>
                    <td><?php echo $sale['payment_method']; ?></td>
                </tr>
                <?php if (!empty($sale['notes'])): ?>
                <tr>
                    <th>Notes:</th>
                    <td><?php echo $sale['notes']; ?></td>
                </tr>
                <?php endif; ?>
            </table>
        </div>
        
        <div class="detail-section">
            <h3>Customer Information</h3>
            <table class="detail-table">
                <tr>
                    <th>Name:</th>
                    <td><?php echo $sale['first_name'] . ' ' . $sale['last_name']; ?></td>
                </tr>
                <tr>
                    <th>Email:</th>
                    <td><?php echo $sale['email']; ?></td>
                </tr>
                <tr>
                    <th>Phone:</th>
                    <td><?php echo $sale['phone']; ?></td>
                </tr>
                <tr>
                    <th>Address:</th>
                    <td><?php echo $sale['address']; ?></td>
                </tr>
            </table>
        </div>
    </div>
</div>

<?php require_once 'includes/footer.php'; ?> 