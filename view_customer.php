<?php
require_once 'includes/header.php';

// Redirect to login if not logged in
if (!isLoggedIn()) {
    header("Location: login.php");
    exit();
}

// Check if customer ID is provided
if (!isset($_GET['id']) || !is_numeric($_GET['id'])) {
    header("Location: customers.php");
    exit();
}

$customer_id = $_GET['id'];

// Get customer data
$stmt = $conn->prepare("SELECT * FROM customers WHERE customer_id = ?");
$stmt->bind_param("i", $customer_id);
$stmt->execute();
$result = $stmt->get_result();

if ($result->num_rows === 0) {
    header("Location: customers.php");
    exit();
}

$customer = $result->fetch_assoc();

// Get customer's purchase history
$stmt = $conn->prepare("
    SELECT s.*, c.make, c.model, c.year, c.vin
    FROM sales s
    JOIN cars c ON s.car_id = c.car_id
    WHERE s.customer_id = ?
    ORDER BY s.sale_date DESC
");
$stmt->bind_param("i", $customer_id);
$stmt->execute();
$purchases = $stmt->get_result();

// Calculate total spent
$total_spent = 0;
while ($purchase = $purchases->fetch_assoc()) {
    $total_spent += $purchase['sale_price'];
}
$purchases->data_seek(0); // Reset result pointer
?>

<div class="card">
    <div class="card-header">
        <h2><i class="fas fa-user"></i> Customer Details</h2>
        <div>
            <a href="customers.php" class="btn"><i class="fas fa-arrow-left"></i> Back to Customers</a>
            <a href="edit_customer.php?id=<?php echo $customer['customer_id']; ?>" class="btn btn-warning"><i class="fas fa-edit"></i> Edit</a>
            <?php if (isAdmin()): ?>
                <a href="delete_customer.php?id=<?php echo $customer['customer_id']; ?>" 
                   class="btn btn-danger delete-btn"><i class="fas fa-trash"></i> Delete</a>
            <?php endif; ?>
        </div>
    </div>
    
    <div class="customer-details">
        <div class="detail-section">
            <h3>Personal Information</h3>
            <table class="detail-table">
                <tr>
                    <th>Name:</th>
                    <td><?php echo $customer['first_name'] . ' ' . $customer['last_name']; ?></td>
                </tr>
                <tr>
                    <th>Email:</th>
                    <td><?php echo $customer['email']; ?></td>
                </tr>
                <tr>
                    <th>Phone:</th>
                    <td><?php echo $customer['phone']; ?></td>
                </tr>
                <tr>
                    <th>Address:</th>
                    <td><?php echo $customer['address']; ?></td>
                </tr>
                <tr>
                    <th>Customer Since:</th>
                    <td><?php echo date('M d, Y', strtotime($customer['created_at'])); ?></td>
                </tr>
            </table>
        </div>
        
        <div class="detail-section">
            <h3>Purchase History</h3>
            <?php if ($purchases->num_rows > 0): ?>
                <table>
                    <thead>
                        <tr>
                            <th>Date</th>
                            <th>Vehicle</th>
                            <th>VIN</th>
                            <th>Price</th>
                            <th>Payment Method</th>
                        </tr>
                    </thead>
                    <tbody>
                        <?php while ($purchase = $purchases->fetch_assoc()): ?>
                            <tr>
                                <td><?php echo date('M d, Y', strtotime($purchase['sale_date'])); ?></td>
                                <td><?php echo $purchase['year'] . ' ' . $purchase['make'] . ' ' . $purchase['model']; ?></td>
                                <td><?php echo $purchase['vin']; ?></td>
                                <td><?php echo formatPrice($purchase['sale_price']); ?></td>
                                <td><?php echo $purchase['payment_method']; ?></td>
                            </tr>
                        <?php endwhile; ?>
                    </tbody>
                    <tfoot>
                        <tr>
                            <td colspan="3" style="text-align: right;"><strong>Total Spent:</strong></td>
                            <td colspan="2"><strong><?php echo formatPrice($total_spent); ?></strong></td>
                        </tr>
                    </tfoot>
                </table>
            <?php else: ?>
                <p>No purchase history available.</p>
            <?php endif; ?>
        </div>
    </div>
</div>

<?php require_once 'includes/footer.php'; ?> 