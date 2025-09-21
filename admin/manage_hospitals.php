<?php
include 'include/db.php';
?>

<!DOCTYPE html>
<html>
<head>
    <title>Manage Hospitals</title>
    <style>
        table { width: 100%; border-collapse: collapse; margin: 20px 0; }
        th, td { padding: 10px; border: 1px solid black; text-align: center; }
        th { background-color: #4CAF50; color: white; }
    </style>
</head>
<body>
    <h2>🏥 Manage Hospitals</h2>

    <table>
        <tr>
            <th>Hospital ID</th>
            <th>Name</th>
            <th>Email</th>
            <th>Phone</th>
            <th>City</th>
            <th>Approval Status</th>
            <th>Action</th>
        </tr>
        <?php
        $query = "SELECT u.user_id, u.name, u.email, u.phone, u.approved, c.city_name 
                  FROM Users u 
                  JOIN City c ON u.city_id = c.city_id 
                  WHERE u.role = 'Hospital'";
        $result = $conn->query($query);
        
        while ($row = $result->fetch_assoc()) {
            echo "<tr>
                    <td>{$row['user_id']}</td>
                    <td>{$row['name']}</td>
                    <td>{$row['email']}</td>
                    <td>{$row['phone']}</td>
                    <td>{$row['city_name']}</td>
                    <td>{$row['approved']}</td>
                    <td>";
            if ($row['approved'] == 'No') {
                echo "<a href='approve_hospital.php?hospital_id={$row['user_id']}'>✅ Approve</a>";
            } else {
                echo "✔ Approved";
            }
            echo "</td></tr>";
        }
        ?>
    </table>
</body>
</html>
