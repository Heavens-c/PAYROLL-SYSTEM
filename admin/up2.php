<?php
include('connection.php'); // Make sure this sets $pdo as the PDO instance
include('../sanitise.php');

// Sanitize POST values
$staff_id   = sanitise($_POST['staff_id']);
$fname      = sanitise($_POST['fname']);
$department = sanitise($_POST['department']);
$position   = sanitise($_POST['position']);
$years      = sanitise($_POST['years']);
$grade      = sanitise($_POST['grade']);

try {
    // Prepare the update statement
    $stmt = $pdo->prepare("UPDATE register_staff 
        SET fname = :fname, 
            department = :department, 
            position = :position, 
            years = :years, 
            grade = :grade 
        WHERE staff_id = :staff_id");

    // Bind values
    $stmt->bindParam(':fname', $fname);
    $stmt->bindParam(':department', $department);
    $stmt->bindParam(':position', $position);
    $stmt->bindParam(':years', $years);
    $stmt->bindParam(':grade', $grade);
    $stmt->bindParam(':staff_id', $staff_id, PDO::PARAM_INT); // Use PARAM_STR if staff_id is not numeric

    // Execute the query
    if ($stmt->execute()) {
        echo "Staff <strong>$fname</strong> update has been completed successfully.<br>";
        echo "<a href='/newpayroll/admin/index.php'>Home</a>";
    } else {
        echo "Update failed.";
    }
} catch (PDOException $e) {
    echo "Database error: " . $e->getMessage();
}
?>
