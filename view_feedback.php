<?php
$conn = new mysqli("localhost", "root", "", "sweet_delights_db");

// 1. DELETE FEATURE LOGIC
if (isset($_GET['delete_id'])) {
    // Sanitize the ID to prevent SQL injection
    $id = intval($_GET['delete_id']); 
    $conn->query("DELETE FROM feedback WHERE id = $id");
    // Redirect to prevent accidental multiple deletions on refresh
    header("Location: view_feedback.php"); 
    exit();
}

// Handle Search
$search = "";
if (isset($_POST['search'])) {
    $search = $conn->real_escape_string($_POST['search_term']);
    $result = $conn->query("SELECT * FROM feedback WHERE user_name LIKE '%$search%' OR user_email LIKE '%$search%' ORDER BY submitted_at DESC");
} else {
    $result = $conn->query("SELECT * FROM feedback ORDER BY submitted_at DESC");
}

// Get Stats
$total_count_query = $conn->query("SELECT COUNT(*) as total FROM feedback");
$total_count = ($total_count_query) ? $total_count_query->fetch_assoc()['total'] : 0;
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <title>Admin Dashboard | Sweet Delights</title>
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.2/css/all.min.css">
    <style>
        body { background: #000; color: #fff; font-family: 'Poppins', sans-serif; padding: 40px; }
        .admin-header { display: flex; justify-content: space-between; align-items: center; margin-bottom: 30px; }
        .stats-bar { display: flex; gap: 20px; margin-bottom: 30px; }
        .stat-card { background: #111; padding: 20px; border-radius: 10px; border-left: 5px solid #d63384; min-width: 200px; }
        .stat-card h3 { margin: 0; font-size: 0.8rem; color: #aaa; text-transform: uppercase; }
        .stat-card p { margin: 10px 0 0; font-size: 1.5rem; font-weight: bold; }
        .search-container { margin-bottom: 20px; }
        .search-container input { padding: 10px; width: 300px; border-radius: 5px; border: 1px solid #333; background: #111; color: #fff; }
        .search-btn { padding: 10px 20px; background: #d63384; border: none; color: #fff; border-radius: 5px; cursor: pointer; }
        table { width: 100%; border-collapse: collapse; background: #080808; border-radius: 10px; overflow: hidden; }
        th, td { padding: 18px; border-bottom: 1px solid #222; text-align: left; }
        th { background: #d63384; color: white; text-transform: uppercase; font-size: 0.85rem; letter-spacing: 1px; }
        tr:hover { background: #121212; }
        
        /* 3. TRASH BUTTON STYLING */
        .btn-delete { 
            color: #ff4d4d; 
            text-decoration: none; 
            font-size: 1.2rem; 
            padding: 5px 10px;
            transition: 0.3s;
            display: inline-block;
        }
        .btn-delete:hover { 
            color: #ff0000; 
            transform: scale(1.2); 
            text-shadow: 0 0 10px rgba(255,0,0,0.3);
        }
    </style>
</head>
<body>

    <div class="admin-header">
        <h1><i class="fas fa-chart-line"></i> Customer Feedback Logs</h1>
        <a href="index.php" style="color: #aaa; text-decoration: none;">Back to Website</a>
    </div>

    <div class="stats-bar">
        <div class="stat-card">
            <h3>Total Feedback</h3>
            <p><?php echo $total_count; ?></p>
        </div>
        <div class="stat-card">
            <h3>Status</h3>
            <p style="color: #00ff00;">Live</p>
        </div>
    </div>

    <div class="search-container">
        <form method="POST">
            <input type="text" name="search_term" placeholder="Search by name or email..." value="<?php echo htmlspecialchars($search); ?>">
            <button type="submit" name="search" class="search-btn">Search</button>
        </form>
    </div>

    <table>
        <thead>
            <tr>
                <th>ID</th>
                <th>Customer Name</th>
                <th>Email Address</th>
                <th>Message</th>
                <th>Date Received</th>
                <th style="text-align: center;">Actions</th>
            </tr>
        </thead>
        <tbody>
            <?php if($result && $result->num_rows > 0): ?>
                <?php while($row = $result->fetch_assoc()): ?>
                    <tr>
                        <td><?php echo $row['id']; ?></td>
                        <td style="color:#d63384; font-weight: 600;"><?php echo htmlspecialchars($row['user_name']); ?></td>
                        <td><?php echo htmlspecialchars($row['user_email']); ?></td>
                        <td><?php echo htmlspecialchars($row['message']); ?></td>
                        <td style="color: #666;"><?php echo $row['submitted_at']; ?></td>
                        <td style="text-align: center;">
                            <a href="view_feedback.php?delete_id=<?php echo $row['id']; ?>" 
                               class="btn-delete" 
                               title="Delete Feedback"
                               onclick="return confirm('Are you sure you want to delete this record?')">
                                <i class="fas fa-trash-can"></i>
                            </a>
                        </td>
                    </tr>
                <?php endwhile; ?>
            <?php else: ?>
                <tr><td colspan="6" style="text-align:center; padding: 50px; color: #666;">No customer feedback found.</td></tr>
            <?php endif; ?>
        </tbody>
    </table>

</body>
</html>