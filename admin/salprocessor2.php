<?php
if (isset($_POST['submit'])) {
    // Database connection
    include('connection.php');
    include('../sanitise.php');

    // Fetch the variables from the 'variables' table (assuming only one row)
    $stmt = $pdo->query("SELECT * FROM variables LIMIT 1");
    $row = $stmt->fetch(PDO::FETCH_ASSOC);

    if (!$row) {
        die("Could not retrieve payment variables.");
    }

    $a = $row['housing'];
    $b = $row['transport'];
    $c = $row['tax'];
    $d = $row['entertainment'];
    $e = $row['long_service'];

    // Sanitize input values
    $staff_id = sanitise($_POST['staff_id']);
    $fname = sanitise($_POST['fname']);
    $department = sanitise($_POST['department']);
    $position = sanitise($_POST['position']);
    $grade = sanitise($_POST['grade']);
    $years = sanitise($_POST['years']);
    $basic = sanitise($_POST['basic']);
    $meal = sanitise($_POST['meal']);

    // Calculate allowances
    $housing = $a * $basic;
    $transport = $b * $basic;
    $tax = $c * $basic;

    $entertainment = ($grade > 7) ? ($d * $basic) : 0;
    $long_service = ($years >= 15) ? ($e * $basic) : 0;

    // Total salary calculation
    $totall = $basic + $housing + $meal + $transport + $entertainment + $long_service - $tax;

    // Check if salary already computed for this month
    $checkQuery = "SELECT COUNT(*) FROM salary WHERE staff_id = :staff_id AND MONTH(date_s) = MONTH(NOW())";
    $stmtCheck = $pdo->prepare($checkQuery);
    $stmtCheck->execute(['staff_id' => $staff_id]);
    $num = $stmtCheck->fetchColumn();

    if ($num > 0) {
        echo "Salary has already been computed for this month.";
        echo "<br />";
        echo "<a href='payroll.php'>Back</a>";
        exit;
    } else {
        // Insert salary info
        $insertQuery = "
            INSERT INTO salary 
            (staff_id, fname, department, position, years, grade, basic, meal, housing, transport, entertainment, long_service, tax, totall, date_s) 
            VALUES 
            (:staff_id, :fname, :department, :position, :years, :grade, :basic, :meal, :housing, :transport, :entertainment, :long_service, :tax, :totall, NOW())
        ";
        $stmtInsert = $pdo->prepare($insertQuery);
        $stmtInsert->execute([
            'staff_id' => $staff_id,
            'fname' => $fname,
            'department' => $department,
            'position' => $position,
            'years' => $years,
            'grade' => $grade,
            'basic' => $basic,
            'meal' => $meal,
            'housing' => $housing,
            'transport' => $transport,
            'entertainment' => $entertainment,
            'long_service' => $long_service,
            'tax' => $tax,
            'totall' => $totall
        ]);

        // Redirect after successful insertion
        header('Location: print.php');
        exit;
    }
}
?>
