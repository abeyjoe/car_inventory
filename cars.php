<?php
require_once 'includes/header.php';

// Redirect to login if not logged in
if (!isLoggedIn()) {
    header("Location: login.php");
    exit();
}

// Initialize filter variables
$statusFilter = isset($_GET['status']) ? clean($_GET['status']) : '';
$makeFilter = isset($_GET['make']) ? clean($_GET['make']) : '';
$yearFilter = isset($_GET['year']) ? clean($_GET['year']) : '';

// Build query with filters
$query = "SELECT * FROM cars WHERE 1=1";
$params = [];
$types = "";

if (!empty($statusFilter)) {
    $query .= " AND status = ?";
    $params[] = $statusFilter;
    $types .= "s";
}

if (!empty($makeFilter)) {
    $query .= " AND make = ?";
    $params[] = $makeFilter;
    $types .= "s";
}

if (!empty($yearFilter)) {
    $query .= " AND year = ?";
    $params[] = $yearFilter;
    $types .= "i";
}

$query .= " ORDER BY added_date DESC";

// Prepare and execute query
$stmt = $conn->prepare($query);
if (!empty($params)) {
    $stmt->bind_param($types, ...$params);
}
$stmt->execute();
$result = $stmt->get_result();

// Get makes for filter dropdown
$makes = $conn->query("SELECT DISTINCT make FROM cars ORDER BY make");

// Get years for filter dropdown
$years = $conn->query("SELECT DISTINCT year FROM cars ORDER BY year DESC");
?>

<div class="card">
    <div class="card-header">
        <h2><i class="fas fa-car"></i> Cars Inventory</h2>
        <?php if (isManager()): ?>
        <a href="add_car.php" class="btn btn-success"><i class="fas fa-plus"></i> Add New Car</a>
        <?php endif; ?>
    </div>
    
    <div class="filters">
        <form action="" method="get" class="form-row">
            <div class="form-group">
                <label for="status">Status</label>
                <select name="status" id="status" class="form-control">
                    <option value="">All Statuses</option>
                    <option value="In Stock" <?php echo $statusFilter === 'In Stock' ? 'selected' : ''; ?>>In Stock</option>
                    <option value="Sold" <?php echo $statusFilter === 'Sold' ? 'selected' : ''; ?>>Sold</option>
                    <option value="On Hold" <?php echo $statusFilter === 'On Hold' ? 'selected' : ''; ?>>On Hold</option>
                    <option value="In Transit" <?php echo $statusFilter === 'In Transit' ? 'selected' : ''; ?>>In Transit</option>
                </select>
            </div>
            
            <div class="form-group">
                <label for="make">Make</label>
                <select name="make" id="make" class="form-control">
                    <option value="">All Makes</option>
                    <?php while ($make = $makes->fetch_assoc()): ?>
                        <option value="<?php echo $make['make']; ?>" <?php echo $makeFilter === $make['make'] ? 'selected' : ''; ?>>
                            <?php echo $make['make']; ?>
                        </option>
                    <?php endwhile; ?>
                </select>
            </div>
            
            <div class="form-group">
                <label for="year">Year</label>
                <select name="year" id="year" class="form-control">
                    <option value="">All Years</option>
                    <?php while ($year = $years->fetch_assoc()): ?>
                        <option value="<?php echo $year['year']; ?>" <?php echo $yearFilter === $year['year'] ? 'selected' : ''; ?>>
                            <?php echo $year['year']; ?>
                        </option>
                    <?php endwhile; ?>
                </select>
            </div>
            
            <div class="form-group" style="align-self: flex-end;">
                <button type="submit" class="btn">Filter</button>
                <a href="cars.php" class="btn btn-warning">Reset</a>
            </div>
        </form>
        
        <div class="form-group">
            <input type="text" id="search-cars" placeholder="Search cars..." class="form-control">
        </div>
    </div>
    
    <div class="table-container">
        <table>
            <thead>
                <tr>
                    <th>ID</th>
                    <th>Image</th>
                    <th>Make/Model</th>
                    <th>Year</th>
                    <?php if (isManager()): ?>
                    <th>VIN</th>
                    <?php endif; ?>
                    <th>Color</th>
                    <th>Price</th>
                    <th>Quantity</th>
                    <th>Status</th>
                    <th>Actions</th>
                </tr>
            </thead>
            <tbody>
                <?php if ($result->num_rows > 0): ?>
                    <?php while ($car = $result->fetch_assoc()): ?>
                        <tr>
                            <td><?php echo $car['car_id']; ?></td>
                            <td>
                                <?php if (!empty($car['image']) && file_exists($car['image'])): ?>
                                    <img src="<?php echo $car['image']; ?>" alt="<?php echo $car['make'] . ' ' . $car['model']; ?>" width="80">
                                <?php else: ?>
                                    <img src="uploads/no-image.jpg" alt="No Image" width="80">
                                <?php endif; ?>
                            </td>
                            <td><?php echo $car['make'] . ' ' . $car['model']; ?></td>
                            <td><?php echo $car['year']; ?></td>
                            <?php if (isManager()): ?>
                            <td><?php echo $car['vin']; ?></td>
                            <?php endif; ?>
                            <td><?php echo $car['color']; ?></td>
                            <td><?php echo formatPrice($car['price']); ?></td>
                            <td><?php echo isset($car['quantity']) ? $car['quantity'] : 1; ?></td>
                            <td>
                                <span class="status-badge <?php echo getStatusClass($car['status']); ?>">
                                    <?php echo $car['status']; ?>
                                </span>
                            </td>
                            <td>
                                <div class="action-buttons">
                                    <a href="view_car.php?id=<?php echo $car['car_id']; ?>" class="btn btn-sm">View</a>
                                    <?php if (isManager()): ?>
                                    <a href="edit_car.php?id=<?php echo $car['car_id']; ?>" class="btn btn-warning btn-sm">Edit</a>
                                    <?php if ($car['status'] !== 'Sold'): ?>
                                        <a href="add_sale.php?car_id=<?php echo $car['car_id']; ?>" class="btn btn-success btn-sm">Sell</a>
                                    <?php endif; ?>
                                    <?php if (isAdmin()): ?>
                                        <a href="delete_car.php?id=<?php echo $car['car_id']; ?>" class="btn btn-danger btn-sm delete-btn">Delete</a>
                                    <?php endif; ?>
                                    <?php endif; ?>
                                </div>
                            </td>
                        </tr>
                    <?php endwhile; ?>
                <?php else: ?>
                    <tr>
                        <td colspan="<?php echo isManager() ? '9' : '8'; ?>" style="text-align: center;">No cars found</td>
                    </tr>
                <?php endif; ?>
            </tbody>
        </table>
    </div>
</div>

<?php require_once 'includes/footer.php'; ?>