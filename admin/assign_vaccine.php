<?php
include 'include/db.php'; // Database connection

if ($_SERVER["REQUEST_METHOD"] == "POST") {
    $hospital_id = $_POST['hospital_id'];
    $vaccine_id = $_POST['vaccine_id'];
    $stock = $_POST['stock'];

    // Check if the hospital already has this vaccine
    $check_query = "SELECT * FROM vaccine_data WHERE hospital_id = ? AND vaccine_id = ?";
    $stmt = $conn->prepare($check_query);
    $stmt->bind_param("ii", $hospital_id, $vaccine_id);
    $stmt->execute();
    $result = $stmt->get_result();

    if ($result->num_rows > 0) {
        // Update existing stock
        $update_query = "UPDATE vaccine_data SET stock = stock + ? WHERE hospital_id = ? AND vaccine_id = ?";
        $stmt = $conn->prepare($update_query);
        $stmt->bind_param("iii", $stock, $hospital_id, $vaccine_id);
        $stmt->execute();
        $message = "Stock updated successfully!";
    } else {
        // Insert new record
        $insert_query = "INSERT INTO vaccine_data (hospital_id, vaccine_id, stock) VALUES (?, ?, ?)";
        $stmt = $conn->prepare($insert_query);
        $stmt->bind_param("iii", $hospital_id, $vaccine_id, $stock);
        $stmt->execute();
        $message = "Vaccine assigned successfully!";
    }
}
?>

<!DOCTYPE html>
<html>
<head>
    <title>Assign Vaccines to Hospitals</title>
    <style>
        body { font-family: Arial, sans-serif; text-align: center; }
        form { width: 400px; margin: 20px auto; padding: 20px; border: 1px solid #ccc; border-radius: 5px; }
        input, select { width: 100%; padding: 10px; margin: 10px 0; }
        button { padding: 10px; background: green; color: white; border: none; width: 100%; }
        table { width: 80%; margin: 20px auto; border-collapse: collapse; }
        th, td { padding: 10px; border: 1px solid black; text-align: center; }
        th { background-color: #4CAF50; color: white; }
    </style>
</head>
<body>
    <h2>🛠 Assign Vaccines to Hospitals</h2>

    <?php if (isset($message)) { echo "<p style='color: green;'>$message</p>"; } ?>

    <form method="POST">
    <select name="hospital_id" required>
    <option value="">Select Hospital</option>
    <?php
    $hospital_query = "SELECT user_id, name FROM Users WHERE role = 'Hospital' AND approved = 'Yes'";
    $result = $conn->query($hospital_query);
    while ($row = $result->fetch_assoc()) {
        echo "<option value='{$row['user_id']}'>{$row['name']}</option>";
    }
    ?>
</select>

        <select name="vaccine_id" required>
            <option value="">Select Vaccine</option>
            <?php
            $vaccine_query = "SELECT vaccine_id, name FROM Vaccines";
            $result = $conn->query($vaccine_query);
            while ($row = $result->fetch_assoc()) {
                echo "<option value='{$row['vaccine_id']}'>{$row['name']}</option>";
            }
            ?>
        </select>

        <input type="number" name="stock" placeholder="Enter Stock Amount" required>

        <button type="submit">Assign Vaccine</button>
    </form>

    <h2>📋 Vaccine Stock Details</h2>
    <table>
        <tr>
            <th>Hospital</th>
            <th>Vaccine</th>
            <th>Stock</th>
        </tr>
        <?php
        $query = "SELECT u.name AS hospital, v.name AS vaccine, vd.stock 
                  FROM vaccine_data vd
                  JOIN Users u ON vd.hospital_id = u.user_id
                  JOIN Vaccines v ON vd.vaccine_id = v.vaccine_id";
        $result = $conn->query($query);

        while ($row = $result->fetch_assoc()) {
            echo "<tr>
                    <td>{$row['hospital']}</td>
                    <td>{$row['vaccine']}</td>
                    <td>{$row['stock']}</td>
                  </tr>";
        }
        ?>
    </table>
</body>
</html>
