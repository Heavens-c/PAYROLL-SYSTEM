<?php 
include('connection.php');
include('../sanitise.php');

// Assuming $pdo is your PDO connection object

$staff_id = sanitise($_GET['staff_id']); // Or wherever $staff_id comes from

try {
    // Prepare and execute first delete (register_staff)
    $stmt1 = $pdo->prepare("DELETE FROM register_staff WHERE staff_id = :staff_id");
    $stmt1->bindParam(':staff_id', $staff_id, PDO::PARAM_INT);
    $stmt1->execute();

    // Prepare and execute second delete (salary)
    $stmt2 = $pdo->prepare("DELETE FROM salary WHERE staff_id = :staff_id");
    $stmt2->bindParam(':staff_id', $staff_id, PDO::PARAM_INT);
    $stmt2->execute();

    echo "Records successfully deleted.";

} catch (PDOException $e) {
    echo "Error deleting records: " . $e->getMessage();
}
?>

