<?php
$conn = new mysqli("localhost", "root", "", "sweet_delights_db");

// 1. Process the Restock Form
if (isset($_POST['update_qty'])) {
    $id = intval($_POST['cake_id']);
    $new_amount = intval($_POST['amount']);
    
    // We use + $new_amount so it adds to the existing stock
    $conn->query("UPDATE cakes SET quantity = quantity + $new_amount WHERE id = $id");
    header("Location: manage_stock.php?success=1");
    exit();
}

// 2. Fetch cakes (Sorted so '0' stock shows first)
$result = $conn->query("SELECT * FROM cakes ORDER BY quantity ASC");
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <title>Manage Stock | Sweet Delights</title>
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.2/css/all.min.css">
    <style>
        body { background: #000; color: #fff; font-family: 'Poppins', sans-serif; padding: 40px; }
        .header { display: flex; justify-content: space-between; align-items: center; margin-bottom: 30px; }
        
        table { width: 100%; border-collapse: collapse; background: #080808; border-radius: 15px; overflow: hidden; }
        th, td { padding: 20px; border-bottom: 1px solid #1a1a1a; text-align: left; }
        th { background: #d63384; color: #fff; font-size: 0.8rem; text-transform: uppercase; }

        /* Highlight empty stock */
        .out-of-stock { background: rgba(255, 77, 77, 0.05); }
        .qty-number { font-size: 1.2rem; font-weight: bold; }
        .qty-zero { color: #ff4d4d; }

        /* Input styling */
        .restock-input { 
            background: #111; border: 1px solid #333; color: #fff; 
            padding: 8px; width: 80px; border-radius: 5px; outline: none;
        }
        .btn-update { 
            background: #d63384; border: none; color: #fff; 
            padding: 8px 15px; border-radius: 5px; cursor: pointer; transition: 0.3s;
        }
        .btn-update:hover { background: #b02a6b; }
    </style>
</head>
<body>

    <div class="header">
        <h1><i class="fas fa-edit"></i> Manage Quantities</h1>
        <a href="view_stock.php" style="color: #aaa; text-decoration: none;"><i class="fas fa-arrow-left"></i> Back to Inventory</a>
    </div>

    <table>
        <thead>
            <tr>
                <th>Cake Name</th>
                <th>Current Stock</th>
                <th>Add Quantity</th>
                <th>Action</th>
            </tr>
        </thead>
        <tbody>
            <?php while($row = $result->fetch_assoc()): ?>
                <tr class="<?php echo ($row['quantity'] == 0) ? 'out-of-stock' : ''; ?>">
                    <td><strong><?php echo $row['name']; ?></strong></td>
                    
                    <td class="qty-number <?php echo ($row['quantity'] == 0) ? 'qty-zero' : ''; ?>">
                        <?php echo $row['quantity']; ?> kg
                    </td>

                    <form method="POST">
                        <input type="hidden" name="cake_id" value="<?php echo $row['id']; ?>">
                        <td>
                            <input type="number" name="amount" class="restock-input" placeholder="0" min="1" required>
                        </td>
                        <td>
                            <button type="submit" name="update_qty" class="btn-update">
                                <i class="fas fa-plus"></i> Restock
                            </button>
                        </td>
                    </form>
                </tr>
            <?php endwhile; ?>
        </tbody>
    </table>

</body>
</html>