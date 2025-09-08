<?php
require_once 'includes/header.php';

// Redirect to login if not logged in
if (!isLoggedIn()) {
    header("Location: login.php");
    exit();
}

// Initialize filter variables
$search = isset($_GET['search']) ? clean($_GET['search']) : '';

// Build query with search
$query = "SELECT c.*, 
          COUNT(s.sale_id) as total_purchases,
          SUM(s.sale_price) as total_spent
          FROM customers c
          LEFT JOIN sales s ON c.customer_id = s.customer_id
          WHERE 1=1";

if (!empty($search)) {
    $query .= " AND (c.first_name LIKE ? OR c.last_name LIKE ? OR c.email LIKE ? OR c.phone LIKE ?)";
}

$query .= " GROUP BY c.customer_id ORDER BY c.last_name, c.first_name";

// Prepare and execute the query
if (!empty($search)) {
    $search_param = "%$search%";
    $stmt = $conn->prepare($query);
    $stmt->bind_param("ssss", $search_param, $search_param, $search_param, $search_param);
} else {
    $stmt = $conn->prepare($query);
}

$stmt->execute();
$result = $stmt->get_result();
?>

<div class="card">
    <div class="card-header">
        <h2><i class="fas fa-users"></i> Customers</h2>
        <a href="add_customer.php" class="btn btn-success"><i class="fas fa-plus"></i> Add New Customer</a>
    </div>
    
    <div class="filters">
        <form action="" method="get" class="form-row">
            <div class="form-group">
                <input type="text" name="search" id="search" class="form-control" 
                       placeholder="Search customers..." value="<?php echo $search; ?>">
            </div>
            
            <div class="form-group" style="align-self: flex-end;">
                <button type="submit" class="btn">Search</button>
                <a href="customers.php" class="btn btn-warning">Reset</a>
            </div>
        </form>
    </div>
    
    <div class="table-container">
        <table>
            <thead>
                <tr>
                    <th>Name</th>
                    <th>Contact</th>
                    <th>Address</th>
                    <th>Purchases</th>
                    <th>Total Spent</th>
                    <th>Actions</th>
                </tr>
            </thead>
            <tbody>
                <?php if ($result->num_rows > 0): ?>
                    <?php while ($customer = $result->fetch_assoc()): ?>
                        <tr>
                            <td>
                                <?php echo $customer['first_name'] . ' ' . $customer['last_name']; ?>
                            </td>
                            <td>
                                <?php echo $customer['email']; ?><br>
                                <?php echo $customer['phone']; ?>
                            </td>
                            <td><?php echo $customer['address']; ?></td>
                            <td><?php echo $customer['total_purchases']; ?></td>
                            <td><?php echo formatPrice($customer['total_spent'] ?? 0); ?></td>
                            <td>
                                <div class="action-buttons">
                                    <a href="view_customer.php?id=<?php echo $customer['customer_id']; ?>" 
                                       class="btn btn-sm">View</a>
                                    <a href="edit_customer.php?id=<?php echo $customer['customer_id']; ?>" 
                                       class="btn btn-warning btn-sm">Edit</a>
                                    <?php if (isAdmin()): ?>
                                        <a href="delete_customer.php?id=<?php echo $customer['customer_id']; ?>" 
                                           class="btn btn-danger btn-sm delete-btn">Delete</a>
                                    <?php endif; ?>
                                </div>
                            </td>
                        </tr>
                    <?php endwhile; ?>
                <?php else: ?>
                    <tr>
                        <td colspan="6" style="text-align: center;">No customers found</td>
                    </tr>
                <?php endif; ?>
            </tbody>
        </table>
    </div>
</div>

<?php require_once 'includes/footer.php'; ?> 