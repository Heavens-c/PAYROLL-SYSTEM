<?php
if (isset($_POST['submit']))

//database connection
include('connection.php');
include('../sanitise.php');

// Assuming $pdo is your PDO connection object, already set up like:
// $pdo = new PDO('mysql:host=hostname;dbname=database', 'username', 'password');
// and has error mode set to exception for proper error handling.

$fname = sanitise($_POST['fname']);
$sex = sanitise($_POST['sex']);
$birthday = sanitise($_POST['birthday']);
$department = sanitise($_POST['department']);
$position = sanitise($_POST['position']);
$grade = sanitise($_POST['grade']);
$years = sanitise($_POST['years']);
$username = sanitise($_POST['username']);
$password = sanitise($_POST['password']);

// Hash the password before storing
$hashed_password = password_hash($password, PASSWORD_DEFAULT);

try {
    // Prepare the SQL statement with placeholders
    $stmt = $pdo->prepare("INSERT INTO register_staff 
        (fname, sex, birthday, department, position, grade, years, username, password) 
        VALUES (:fname, :sex, :birthday, :department, :position, :grade, :years, :username, :password)");

    // Bind parameters to statement
    $stmt->bindParam(':fname', $fname);
    $stmt->bindParam(':sex', $sex);
    $stmt->bindParam(':birthday', $birthday);
    $stmt->bindParam(':department', $department);
    $stmt->bindParam(':position', $position);
    $stmt->bindParam(':grade', $grade, PDO::PARAM_INT);
    $stmt->bindParam(':years', $years, PDO::PARAM_INT);
    $stmt->bindParam(':username', $username);
    $stmt->bindParam(':password', $hashed_password);

    // Execute the statement
    if ($stmt->execute()) {
        echo "Staff has been successfully registered";
        echo "<a href='view_staff.php'> View </a>";
    } else {
        echo "Registration was not completed, please try again";
        echo "<a href='index.php'>Home</a>";
    }

} catch (PDOException $e) {
    // Handle error
    echo "Error: " . $e->getMessage();
    echo "<a href='index.php'>Home</a>";
}



?>
