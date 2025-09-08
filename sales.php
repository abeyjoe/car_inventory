<?php
require_once 'includes/header.php';

// Redirect to login if not logged in
if (!isLoggedIn()) {
    header("Location: login.php");
    exit();
}

// Initialize filter variables
$dateFrom = isset($_GET['date_from']) ? clean($_GET['date_from']) : date('Y-m-01');
$dateTo = isset($_GET['date_to']) ? clean($_GET['date_to']) : date('Y-m-d');
$paymentMethod = isset($_GET['payment_method']) ? clean($_GET['payment_method']) : '';

// Build query with filters
$query = "SELECT s.*, c.make, c.model, c.year, cu.first_name, cu.last_name, cu.email, cu.phone 
          FROM sales s 
          JOIN cars c ON s.car_id = c.car_id 
          JOIN customers cu ON s.customer_id = cu.customer_id 
          WHERE s.sale_date BETWEEN ? AND ?";
$params = [$dateFrom, $dateTo];
$types = "ss";

if (!empty($paymentMethod)) {
    $query .= " AND s.payment_method = ?";
    $params[] = $paymentMethod;
    $types .= "s";
}

$query .= " ORDER BY s.sale_date DESC";

// Prepare and execute query
$stmt = $conn->prepare($query);
$stmt->bind_param($types, ...$params);
$stmt->execute();
$result = $stmt->get_result();

// Calculate total sales
$totalSales = 0;
$totalCars = 0;
while ($row = $result->fetch_assoc()) {
    $totalSales += $row['sale_price'];
    $totalCars++;
}
$result->data_seek(0); // Reset result pointer
?>

<div class="card">
    <div class="card-header">
        <h2><i class="fas fa-chart-line"></i> Sales History</h2>
        <a href="add_sale.php" class="btn btn-success"><i class="fas fa-plus"></i> New Sale</a>
    </div>
    
    <div class="filters">
        <form action="" method="get" class="form-row">
            <div class="form-group">
                <label for="date_from">From Date</label>
                <input type="date" name="date_from" id="date_from" class="form-control" 
                       value="<?php echo $dateFrom; ?>">
            </div>
            
            <div class="form-group">
                <label for="date_to">To Date</label>
                <input type="date" name="date_to" id="date_to" class="form-control" 
                       value="<?php echo $dateTo; ?>">
            </div>
            
            <div class="form-group">
                <label for="payment_method">Payment Method</label>
                <select name="payment_method" id="payment_method" class="form-control">
                    <option value="">All Methods</option>
                    <option value="Cash" <?php echo $paymentMethod === 'Cash' ? 'selected' : ''; ?>>Cash</option>
                    <option value="Credit Card" <?php echo $paymentMethod === 'Credit Card' ? 'selected' : ''; ?>>Credit Card</option>
                    <option value="Bank Transfer" <?php echo $paymentMethod === 'Bank Transfer' ? 'selected' : ''; ?>>Bank Transfer</option>
                    <option value="Other" <?php echo $paymentMethod === 'Other' ? 'selected' : ''; ?>>Other</option>
                </select>
            </div>
            
            <div class="form-group" style="align-self: flex-end;">
                <button type="submit" class="btn">Filter</button>
                <a href="sales.php" class="btn btn-warning">Reset</a>
            </div>
        </form>
    </div>
    
    <div class="sales-summary">
        <div class="summary-card">
            <h3>Total Sales</h3>
            <p><?php echo formatPrice($totalSales); ?></p>
        </div>
        <div class="summary-card">
            <h3>Cars Sold</h3>
            <p><?php echo $totalCars; ?></p>
        </div>
        <div class="summary-card">
            <h3>Average Sale Price</h3>
            <p><?php echo $totalCars > 0 ? formatPrice($totalSales / $totalCars) : formatPrice(0); ?></p>
        </div>
    </div>
    
    <div class="table-container">
        <table>
            <thead>
                <tr>
                    <th>Date</th>
                    <th>Vehicle</th>
                    <th>Customer</th>
                    <th>Sale Price</th>
                    <th>Payment Method</th>
                    <th>Actions</th>
                </tr>
            </thead>
            <tbody>
                <?php if ($result->num_rows > 0): ?>
                    <?php while ($sale = $result->fetch_assoc()): ?>
                        <tr>
                            <td><?php echo date('M d, Y', strtotime($sale['sale_date'])); ?></td>
                            <td><?php echo $sale['year'] . ' ' . $sale['make'] . ' ' . $sale['model']; ?></td>
                            <td>
                                <?php echo $sale['first_name'] . ' ' . $sale['last_name']; ?><br>
                                <small><?php echo $sale['email']; ?><br>
                                <?php echo $sale['phone']; ?></small>
                            </td>
                            <td><?php echo formatPrice($sale['sale_price']); ?></td>
                            <td><?php echo $sale['payment_method']; ?></td>
                            <td>
                                <div class="action-buttons">
                                    <a href="view_sale.php?id=<?php echo $sale['sale_id']; ?>" class="btn btn-sm">View</a>
                                    <?php if (isAdmin()): ?>
                                        <a href="delete_sale.php?id=<?php echo $sale['sale_id']; ?>" 
                                           class="btn btn-danger btn-sm delete-btn">Delete</a>
                                    <?php endif; ?>
                                </div>
                            </td>
                        </tr>
                    <?php endwhile; ?>
                <?php else: ?>
                    <tr>
                        <td colspan="6" style="text-align: center;">No sales found</td>
                    </tr>
                <?php endif; ?>
            </tbody>
        </table>
    </div>
</div>

<?php require_once 'includes/footer.php'; ?> 