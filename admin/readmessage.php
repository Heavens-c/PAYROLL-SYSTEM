<?php
session_start();
if (!isset($_SESSION['username'])) {
    header('Location: ../index.php');
    exit();
}

include('connection.php');
include('../sanitise.php');

// Sanitize input
$id = sanitise($_GET['ao_id']);
$staff_id = sanitise($_GET['staff_id']);

try {
    // Prepare and execute PDO statement
    $stmt = $pdo->prepare("SELECT * FROM admin_outbox WHERE ao_id = :ao_id AND staff_id = :staff_id");
    $stmt->execute([
        ':ao_id' => $id,
        ':staff_id' => $staff_id
    ]);

    $row_update = $stmt->fetch(PDO::FETCH_ASSOC);
    $totalRows_update = $stmt->rowCount();

    if ($totalRows_update === 0) {
        echo "No message found for this ID.";
        exit();
    }

    // Example usage
    echo "<h3>Message Details</h3>";
    echo "<p><strong>To:</strong> " . htmlspecialchars($row_update['receiver']) . "</p>";
    echo "<p><strong>Subject:</strong> " . htmlspecialchars($row_update['msg_subject']) . "</p>";
    echo "<p><strong>Message:</strong><br>" . nl2br(htmlspecialchars($row_update['msg_msg'])) . "</p>";
    echo "<p><a href='sentmessages.php'>Back to Sent Messages</a></p>";

} catch (PDOException $e) {
    echo "Error: " . $e->getMessage();
}
?>


<!DOCTYPE html PUBLIC "-//W3C//DTD XHTML 1.0 Transitional//EN" "http://www.w3.org/TR/xhtml1/DTD/xhtml1-transitional.dtd">
<html xmlns="http://www.w3.org/1999/xhtml">
<head>
<meta http-equiv="Content-Type" content="text/html; charset=utf-8" />
<title>Admin - Sent Messages</title>
<link rel="stylesheet" href="../css/style.css" type="text/css" />
<script src="../../SpryAssets/SpryMenuBar.js" type="text/javascript"></script>
<link href="../../SpryAssets/SpryMenuBarHorizontal.css" rel="stylesheet" type="text/css" />

</head>

<body>
<div id="outerwrapper">
<div id="header"></div>
<div id="links">
  <ul id="MenuBar1" class="MenuBarHorizontal">
    <li><a href="index.php">HOME</a>      </li>
    <li><a href="reg_staff.php">REGISTER STAFF</a></li>
    <li><a href="view_staff.php">VIEW STAFF</a>      </li>
    <li><a href="payroll.php" class="MenuBarItemSubmenu">PAYROLL</a>
      <ul>
        <li><a href="print.php">Print Slip</a></li>
      </ul>
    </li>
    <li><a href="#" class="MenuBarItemSubmenu">MESSAGE</a>
      <ul>
<li><a href="inbox.php">Inbox</a></li>
<li><a href="sentmessages.php">Sent</a></li>
      </ul>
    </li>
    <li><a href="../logout.php">Logout</a></li>
  </ul>
</div>
<div id="body">
<table width="593" border="1" align="center">
  <tr>
    <td width="82"><strong>Message ID</strong></td>
    <td width="495"><?php echo $row_update['ao_id']; ?></td>
  </tr>
  <tr>
    <td><strong>Date Sent</strong></td>
    <td><?php echo $row_update['sent_date']; ?></td>
  </tr>
  <tr>
    <td><strong>Sent to</strong></td>
    <td><?php echo $row_update['receiver']; ?></td>
  </tr>
  <tr>
    <td><strong>Subject</strong></td>
    <td><?php echo $row_update['msg_subject']; ?></td>
  </tr>
  <tr>
    <td><strong>Message</strong></td>
    <td><?php echo $row_update['msg_msg']; ?></td>
  </tr>
  <tr>
    <td>&nbsp;</td>
    <td>&nbsp;</td>
  </tr>
</table>

</div>
</div>
<script type="text/javascript">
var MenuBar1 = new Spry.Widget.MenuBar("MenuBar1", {imgDown:"../../SpryAssets/SpryMenuBarDownHover.gif", imgRight:"../../SpryAssets/SpryMenuBarRightHover.gif"});
</script>
</body>
</html>