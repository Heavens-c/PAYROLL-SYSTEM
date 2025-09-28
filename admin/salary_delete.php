<?php
include('connection.php'); // This should create $pdo as PDO connection
include('../sanitise.php');

$salary_id = sanitise($_GET['salary_id'] ?? null);
$staff_id = sanitise($_GET['staff_id'] ?? null);

if (!$salary_id || !$staff_id) {
    die("Missing salary_id or staff_id. <a href='view_staff.php'>Go Back</a>");
}

try {
    $stmt = $pdo->prepare("DELETE FROM salary WHERE salary_id = :salary_id AND staff_id = :staff_id");
    $stmt->bindParam(':salary_id', $salary_id, PDO::PARAM_INT);
    $stmt->bindParam(':staff_id', $staff_id, PDO::PARAM_INT);
    $stmt->execute();

    if ($stmt->rowCount() > 0) {
        echo "Record has been successfully deleted.";
    } else {
        echo "No matching record found or deletion failed.";
    }
    echo " <a href='view_staff.php'>Go Back Home</a>";
} catch (PDOException $e) {
    echo "Error deleting record: " . $e->getMessage();
    echo " <a href='view_staff.php'>Go Back</a>";
}
?>
