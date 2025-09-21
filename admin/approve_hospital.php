<?php
include '../admin/include/db.php';

if (isset($_GET['hospital_id'])) {
    $hospital_id = $_GET['hospital_id'];

    // Approve hospital
    $update_query = "UPDATE Users SET approved = 'Yes' WHERE user_id = ?";
    $stmt = $conn->prepare($update_query);
    $stmt->bind_param("i", $hospital_id);

    if ($stmt->execute()) {
        echo "Hospital approved successfully!";
    } else {
        echo "Approval failed.";
    }
}

header("Location: manage_hospitals.php");
exit();
?>
