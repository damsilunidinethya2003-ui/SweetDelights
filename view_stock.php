<?php
$conn = new mysqli("localhost", "root", "", "sweet_delights_db");

// Handle Delete
if (isset($_GET['delete_id'])) {
    $id = intval($_GET['delete_id']);
    $conn->query("DELETE FROM cakes WHERE id = $id");
    header("Location: view_stock.php");
    exit();
}

// Fetch Stock (including the quantity column)
$result = $conn->query("SELECT * FROM cakes ORDER BY quantity ASC");

// Total variety count
$total_items = $conn->query("SELECT COUNT(*) as total FROM cakes")->fetch_assoc()['total'];
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <title>Admin Panel | Inventory</title>
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.2/css/all.min.css">
    <style>
        body { background: #000; color: #fff; font-family: 'Poppins', sans-serif; padding: 40px; }
        .admin-header { display: flex; justify-content: space-between; align-items: center; margin-bottom: 30px; }
        .stats-bar { display: flex; gap: 20px; margin-bottom: 30px; }
        .stat-card { background: #111; padding: 20px; border-radius: 12px; border-left: 5px solid #d63384; min-width: 200px; }
        .stat-card h3 { margin: 0; font-size: 0.75rem; color: #aaa; text-transform: uppercase; }
        .stat-card p { margin: 10px 0 0; font-size: 1.6rem; font-weight: bold; }

        table { width: 100%; border-collapse: collapse; background: #080808; border-radius: 15px; overflow: hidden; }
        th, td { padding: 18px; border-bottom: 1px solid #1a1a1a; text-align: left; }
        th { background: #d63384; color: #fff; font-size: 0.8rem; text-transform: uppercase; }
        .cake-thumb { width: 60px; height: 60px; border-radius: 8px; object-fit: cover; border: 1px solid #333; }
        
        /* Quantity Badges */
        .badge { padding: 5px 12px; border-radius: 20px; font-size: 0.75rem; font-weight: bold; }
        .badge-out { background: rgba(255, 77, 77, 0.2); color: #ff4d4d; border: 1px solid #ff4d4d; }
        .badge-low { background: rgba(255, 193, 7, 0.2); color: #ffc107; border: 1px solid #ffc107; }
        .badge-in { background: rgba(40, 167, 69, 0.2); color: #28a745; border: 1px solid #28a745; }

        .btn-trash { color: #ff4d4d; text-decoration: none; font-size: 1.2rem; transition: 0.3s; }
        .btn-trash:hover { color: #ff0000; transform: scale(1.1); }
    </style>
</head>
<body>

    <div class="admin-header">
        <h1><i class="fas fa-boxes-stacked"></i> Stock Inventory</h1>
        <div>
            <a href="manage_stock.php" style="color: #d63384; text-decoration: none; margin-right: 20px;">Manage Quantity</a>
            <a href="index.php" style="color: #aaa; text-decoration: none;">Back to Site</a>
        </div>
    </div>

    <div class="stats-bar">
        <div class="stat-card">
            <h3>Total Menu Items</h3>
            <p><?php echo $total_items; ?></p>
        </div>
    </div>

    <table>
        <thead>
            <tr>
                <th>Preview</th>
                <th>Cake Name</th>
                <th>Price (Rs.)</th>
                <th>Quantity</th>
                <th>Status</th>
                <th>Actions</th>
            </tr>
        </thead>
        <tbody>
            <?php if($result->num_rows > 0): ?>
                <?php while($row = $result->fetch_assoc()): 
                    $qty = $row['quantity'];
                    // Logic to determine badge type
                    if ($qty <= 0) {
                        $badge = '<span class="badge badge-out">Empty</span>';
                    } elseif ($qty < 5) {
                        $badge = '<span class="badge badge-low">Low Stock</span>';
                    } else {
                        $badge = '<span class="badge badge-in">Available</span>';
                    }
                ?>
                    <tr>
                        <td><img src="<?php echo $row['image']; ?>" class="cake-thumb" alt="cake"></td>
                        <td><strong><?php echo htmlspecialchars($row['name']); ?></strong></td>
                        <td style="color: #d63384; font-weight: bold;">Rs. <?php echo number_format($row['price'], 2); ?></td>
                        <td><?php echo $qty; ?> kg</td>
                        <td><?php echo $badge; ?></td>
                        <td>
                            <a href="view_stock.php?delete_id=<?php echo $row['id']; ?>" class="btn-trash" onclick="return confirm('Remove this cake?')">
                                <i class="fas fa-trash-alt"></i>
                            </a>
                        </td>
                    </tr>
                <?php endwhile; ?>
            <?php else: ?>
                <tr><td colspan="6" style="text-align:center; padding: 50px; color: #666;">No items in stock.</td></tr>
            <?php endif; ?>
        </tbody>
    </table>

</body>
</html>