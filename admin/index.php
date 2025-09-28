<?php
session_start();
if (!isset($_SESSION['username'])) {
    header('Location: ../index.php');
    exit;
}

include('connection.php'); // This should create $pdo (as shown earlier)

// 1. Monthly salary summary
$qry = "
    SELECT 
        COUNT(*) as record_count, 
        SUM(basic) as sum_basic, 
        SUM(meal) as sum_meal, 
        SUM(housing) as sum_housing, 
        SUM(transport) as sum_transport, 
        SUM(entertainment) as sum_entertainment, 
        SUM(long_service) as sum_long_service, 
        SUM(tax) as sum_tax, 
        SUM(totall) as sum_total, 
        MONTHNAME(date_s) as month 
    FROM salary 
    GROUP BY MONTH(date_s)
";
$run = $pdo->query($qry);

// 2. Total number of registered staff
$qry2 = "SELECT COUNT(*) as staff_count FROM register_staff";
$run2 = $pdo->query($qry2);
$staff_count = $run2->fetch()['staff_count'];

// 3. Staff count by sex
$qry3 = "SELECT sex, COUNT(*) as sex_count FROM register_staff GROUP BY sex";
$run3 = $pdo->query($qry3);

// 4. Staff count by position
$qry4 = "SELECT position, COUNT(*) as position_count FROM register_staff GROUP BY position";
$run4 = $pdo->query($qry4);

// 5. Staff count by department
$qry5 = "SELECT department, COUNT(*) as dept_count FROM register_staff GROUP BY department";
$run5 = $pdo->query($qry5);
?>


<!DOCTYPE html PUBLIC "-//W3C//DTD XHTML 1.0 Transitional//EN" "http://www.w3.org/TR/xhtml1/DTD/xhtml1-transitional.dtd">
<html xmlns="http://www.w3.org/1999/xhtml">
<head>
<meta http-equiv="Content-Type" content="text/html; charset=utf-8" />
<title>Home</title>
<link rel="stylesheet" href="../css/style.css" type="text/css" />
<script src="../../SpryAssets/SpryMenuBar.js" type="text/javascript"></script>
<script src="../../SpryAssets/SpryValidationTextField.js" type="text/javascript"></script>
<link href="../../SpryAssets/SpryMenuBarHorizontal.css" rel="stylesheet" type="text/css" />
<script type="text/javascript">
 	function proceed() 
	{
	  return confirm('Compute Payroll');
 	}
 </script>
<link href="../../SpryAssets/SpryValidationTextField.css" rel="stylesheet" type="text/css" />
</head>

<body><div id="outerwrapper">
<table width="1023" border="0">
  <tr>
    <td width="182">Welcome <?php echo $_SESSION['username'];?></td>
    <td width="473">&nbsp;</td>
  </tr>
</table>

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
<li><a href="sentmessages.php">inbox/sent</a></li>
      </ul>
    </li>
    <li><a href="../logout.php">Logout</a></li>
  </ul>
</div>
<table width="100%" border="1">
  <tr>
    <td width="878" height="280" valign="top">
      <table width="840" border="1">
        <tr>
          <!-- LEFT: Registered Staffs & Gender -->
          <td width="253" valign="top">
            <table width="195" border="1">
              <tr>
                <td width="127">No of Registered Staffs</td>
                <td width="52"><?php echo $staff_count; ?></td>
              </tr>

              <?php while ($rowsb = $run3->fetch()) { ?>
                <tr>
                  <td><?php echo $rowsb['sex']; ?></td>
                  <td><?php echo $rowsb['sex_count']; ?></td>
                </tr>
              <?php } ?>
            </table>
          </td>

          <!-- CENTER: Breakdown by Position -->
          <td width="292" valign="top">
            <table width="244" border="1">
              <tr>
                <td colspan="2"><strong>Staff Breakdown by Position</strong></td>
              </tr>
              <tr>
                <td><strong>Position</strong></td>
                <td><strong>Number of Staffs</strong></td>
              </tr>
              <?php while ($rb = $run4->fetch()) { ?>
                <tr>
                  <td width="104"><a href="position.php?position=<?php echo urlencode($rb['position']); ?>">
                    <?php echo $rb['position']; ?>
                  </a></td>
                  <td width="124"><?php echo $rb['position_count']; ?></td>
                </tr>
              <?php } ?>
            </table>
          </td>

          <!-- RIGHT: Breakdown by Department -->
          <td width="273" valign="top">
            <table width="264" border="1">
              <tr>
                <td colspan="2"><strong>Staff Breakdown by Departments</strong></td>
              </tr>
              <tr>
                <td width="131"><strong>Department</strong></td>
                <td width="117"><strong>Number of Staffs</strong></td>
              </tr>
              <?php while ($r = $run5->fetch()) { ?>
                <tr>
                  <td><a href="department.php?department=<?php echo urlencode($r['department']); ?>">
                    <?php echo $r['department']; ?>
                  </a></td>
                  <td><?php echo $r['dept_count']; ?></td>
                </tr>
              <?php } ?>
            </table>
          </td>
        </tr>
      </table>

      <br><br><br><br><br><br><br>

      <!-- Monthly Salary Summary -->
      <table width="836" border="1">
        <tr>
          <td width="121"><strong>No of Salaries Paid</strong></td>
          <td width="124"><strong>Sum of Basic Salary</strong></td>
          <td width="62"><strong>Meal</strong></td>
          <td width="73"><strong>Housing</strong></td>
          <td width="72"><strong>Transport</strong></td>
          <td width="102"><strong>Entertainment</strong></td>
          <td width="89"><strong>Long Service</strong></td>
          <td width="68"><strong>Tax</strong></td>
          <td width="67"><strong>Total</strong></td>
          <td width="67"><strong>Month</strong></td>
        </tr>

        <?php while ($row = $run->fetch()) { ?>
          <tr>
            <td><?php echo $row['record_count']; ?></td>
            <td>N<?php echo round($row['sum_basic']); ?></td>
            <td>N<?php echo round($row['sum_meal']); ?></td>
            <td>N<?php echo round($row['sum_housing']); ?></td>
            <td>N<?php echo round($row['sum_transport']); ?></td>
            <td>N<?php echo round($row['sum_entertainment']); ?></td>
            <td>N<?php echo round($row['sum_long_service']); ?></td>
            <td>N<?php echo round($row['sum_tax']); ?></td>
            <td>N<?php echo round($row['sum_total']); ?></td>
            <td><a href="view_month.php?month=<?php echo urlencode($row['month']); ?>">
              <?php echo $row['month']; ?>
            </a></td>
          </tr>
        <?php } ?>
      </table>
    </td>

    <!-- RIGHT SIDE: Payment Variables Form -->
    <td width="236" valign="top">
      <form name="variables" action="varia.php" method="post">
        <table width="213" border="1">
          <tr>
            <td colspan="2"><strong>Update payment Variables</strong></td>
          </tr>
          <tr>
            <td width="89">Housing</td>
            <td width="108"><input type="text" name="housing" id="housing" /></td>
          </tr>
          <tr>
            <td>Transport</td>
            <td><input type="text" name="transport" id="transport" /></td>
          </tr>
          <tr>
            <td>Entertainment</td>
            <td><input type="text" name="entertainment" id="entertainment" /></td>
          </tr>
          <tr>
            <td>Long Service</td>
            <td><input type="text" name="long_service" id="long_service" /></td>
          </tr>
          <tr>
            <td>Tax</td>
            <td><input type="text" name="tax" id="tax" /></td>
          </tr>
          <tr>
            <td>&nbsp;</td>
            <td><input type="submit" name="submit" value="Submit" /></td>
          </tr>
        </table>
      </form>
    </td>
  </tr>
</table>

<script type="text/javascript">
var MenuBar1 = new Spry.Widget.MenuBar("MenuBar1", {imgDown:"../../SpryAssets/SpryMenuBarDownHover.gif", imgRight:"../../SpryAssets/SpryMenuBarRightHover.gif"});
var sprytextfield1 = new Spry.Widget.ValidationTextField("sprytextfield1", "none", {validateOn:["blur"]});
var sprytextfield2 = new Spry.Widget.ValidationTextField("sprytextfield2", "none", {validateOn:["blur"]});
var sprytextfield3 = new Spry.Widget.ValidationTextField("sprytextfield3", "none", {validateOn:["blur"]});
var sprytextfield4 = new Spry.Widget.ValidationTextField("sprytextfield4", "none", {validateOn:["blur"]});
var sprytextfield5 = new Spry.Widget.ValidationTextField("sprytextfield5", "none", {validateOn:["blur"]});
</script>
</body>
</html>