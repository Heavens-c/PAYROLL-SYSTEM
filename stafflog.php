<?php
include('admin/connection.php');
include('sanitise.php');




if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $staff_id = sanitise($_POST['staff_id'] ?? '');
    $username = sanitise($_POST['username'] ?? '');
    $password = $_POST['password'] ?? ''; // Don't sanitise password since it needs to be hashed/verified

    if (empty($staff_id) || empty($username) || empty($password)) {
        echo "Please fill in all fields.";
        exit;
    }

    try {
        $stmt = $pdo->prepare("SELECT staff_id, password FROM register_staff WHERE staff_id = :staff_id AND username = :username");
        $stmt->bindParam(':staff_id', $staff_id, PDO::PARAM_INT);
        $stmt->bindParam(':username', $username, PDO::PARAM_STR);
        $stmt->execute();

        $user = $stmt->fetch(PDO::FETCH_ASSOC);

        if ($user && password_verify($password, $user['password'])) {
            // Password matches
            $_SESSION['staff_id'] = $user['staff_id'];
            header('Location: employee/index.php');
            exit;
        } else {
            echo "Invalid login credentials.";
        }
    } catch (PDOException $e) {
        echo "Database error: " . $e->getMessage();
    }
}



?>