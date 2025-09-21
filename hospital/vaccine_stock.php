<?php
session_start();
include '../admin/include/db.php'; // Adjust path as needed

// Check if the user is logged in as a hospital admin
if (!isset($_SESSION['user_id']) || $_SESSION['role'] !== 'Hospital') {
    header("Location: hospital_login.php");
    exit();
}

$hospital_id = $_SESSION['hospital_id'];

// Pagination settings
$limit = 10; // Number of records per page
$page = isset($_GET['page']) ? $_GET['page'] : 1;
$start = ($page - 1) * $limit;

// Search functionality
$search = isset($_GET['search']) ? $_GET['search'] : '';

// Fetch all vaccines, even if they don't have stock data for the hospital
$query = "SELECT v.vaccine_id, v.name, COALESCE(vd.stock, 0) AS stock
          FROM vaccines v
          LEFT JOIN vaccine_data vd 
          ON v.vaccine_id = vd.vaccine_id AND vd.hospital_id = ?
          WHERE v.name LIKE ?
          LIMIT ?, ?";
$stmt = $conn->prepare($query);
$searchTerm = "%$search%";
$stmt->bind_param("isii", $hospital_id, $searchTerm, $start, $limit);
$stmt->execute();
$result = $stmt->get_result();

// Get total count for pagination
$query_count = "SELECT COUNT(*) AS total FROM vaccines v
                LEFT JOIN vaccine_data vd 
                ON v.vaccine_id = vd.vaccine_id AND vd.hospital_id = ?
                WHERE v.name LIKE ?";
$stmt_count = $conn->prepare($query_count);
$stmt_count->bind_param("is", $hospital_id, $searchTerm);
$stmt_count->execute();
$total_records = $stmt_count->get_result()->fetch_assoc()['total'];
$total_pages = ceil($total_records / $limit);

$conn->close();
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Vaccine Stock</title>
    <style>
        body { font-family: Arial, sans-serif; background-color: #f4f4f4; margin: 0; padding: 0; }
        .header { background: #2C3E50; color: white; padding: 15px; text-align: center; font-size: 24px; }
        .container { width: 90%; margin: 20px auto; }
        .search-box { margin-bottom: 20px; text-align: center; }
        .search-box input { padding: 10px; width: 300px; font-size: 16px; }
        .table-container { overflow-x: auto; }
        table { width: 100%; border-collapse: collapse; background: white; }
        th, td { padding: 12px; text-align: left; border-bottom: 1px solid #ddd; }
        th { background: #34495E; color: white; }
        .pagination { text-align: center; margin-top: 20px; }
        .pagination a { padding: 10px 15px; margin: 5px; background: #3498DB; color: white; text-decoration: none; border-radius: 5px; }
        .pagination a:hover { background: #1ABC9C; }
        .low-stock { color: red; font-weight: bold; }
    </style>
</head>
<body>

<div class="header">💉 Vaccine Stock Management</div>

<div class="container">
    <div class="search-box">
        <form method="GET" action="vaccine_stock.php">
            <input type="text" name="search" placeholder="Search by Vaccine Name" value="<?php echo htmlspecialchars($search); ?>">
            <button type="submit">Search</button>
        </form>
    </div>

    <div class="table-container">
        <table>
            <thead>
                <tr>
                    <th>#</th>
                    <th>Vaccine Name</th>
                    <th>Stock Available</th>
                </tr>
            </thead>
            <tbody>
                <?php if ($result->num_rows > 0): ?>
                    <?php $count = $start + 1; ?>
                    <?php while ($row = $result->fetch_assoc()): ?>
                        <tr>
                            <td><?php echo $count++; ?></td>
                            <td><?php echo htmlspecialchars($row['name']); ?></td>
                            <td class="<?php echo ($row['stock'] < 10) ? 'low-stock' : ''; ?>">
                                <?php echo $row['stock']; ?>
                            </td>
                        </tr>
                    <?php endwhile; ?>
                <?php else: ?>
                    <tr><td colspan="3" style="text-align:center;">No vaccine stock found.</td></tr>
                <?php endif; ?>
            </tbody>
        </table>
    </div>

    <div class="pagination">
        <?php if ($total_pages > 1): ?>
            <?php for ($i = 1; $i <= $total_pages; $i++): ?>
                <a href="vaccine_stock.php?page=<?php echo $i; ?>&search=<?php echo urlencode($search); ?>" <?php if ($i == $page) echo 'style="background: #1ABC9C;"'; ?>>
                    <?php echo $i; ?>
                </a>
            <?php endfor; ?>
        <?php endif; ?>
    </div>
</div>

</body>
</html>
