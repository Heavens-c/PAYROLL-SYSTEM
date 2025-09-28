<?php
// Database connection (assumes $pdo is set in connection.php)
include('connection.php');
include('../sanitise.php');

// Sanitize input
$staff_id = sanitise($_GET['staff_id']);

try {
    // Prepare and execute the query
    $stmt = $pdo->prepare("SELECT * FROM register_staff WHERE staff_id = :staff_id");
    $stmt->bindParam(':staff_id', $staff_id, PDO::PARAM_INT); // or PARAM_STR if staff_id is not numeric
    $stmt->execute();

    // Fetch the result
    $row_update = $stmt->fetch(PDO::FETCH_ASSOC);
    $totalRows_update = $stmt->rowCount();

} catch (PDOException $e) {
    echo "Database error: " . $e->getMessage();
}
?>


<html>
<head>
<title>Update Staff Info</title>
</head>

<body>

<form method="post" name="form1" action="up2.php">
  <table align="center">
    <tr>
      <td nowrap align="right">Staff ID:</td>
      <td><input name="staff_id" type="text" value="<?php echo $row_update['staff_id']; ?>" size="32" readonly="readonly"></td>
    </tr>
    <tr>
      <td nowrap align="right">Full Name:</td>
      <td><input name="fname" type="text" value="<?php echo $row_update['fname']; ?>" size="32"></td>
    </tr>
    <tr>
      <td nowrap align="right">Department</td>
      <td><input name="department" type="text" value="<?php echo $row_update['department']; ?>" size="32"></td>
    </tr>
 	<tr>
      <td nowrap align="right">	Position</td>
      <td><input name="position" type="text" value="<?php echo $row_update['position']; ?>" size="32"></td>
    </tr>
    <tr>
      <td nowrap align="right">Years Spent:</td>
      <td><input name="years" type="text" value="<?php echo $row_update['years']; ?>" size="32"></td>
    </tr>
    <tr>
      <td nowrap align="right">Grade Level:</td>
      <td><input name="grade" type="text" value="<?php echo $row_update['grade']; ?>" size="32"></td>
    </tr>
    <tr>
      <td nowrap align="right">&nbsp;</td>
      <td><input type="submit" class="linkers" value="Update"></td>
    </tr>
  </table>
</form>
<p>&nbsp;</p>
</body>
</html>