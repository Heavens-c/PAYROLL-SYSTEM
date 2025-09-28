<?php
if (isset($_POST['submit'])) {
    include('connection.php');
    include('../sanitise.php');

    // Sanitize input values
    $sender   = sanitise($_POST['from']);
    $staff_id = sanitise($_POST['staff_id']);
    $receiver = sanitise($_POST['fname']);
    $subject  = sanitise($_POST['subject']);
    $message  = sanitise($_POST['message']);

    try {
        // Begin transaction to ensure atomic insert
        $pdo->beginTransaction();

        // Insert into admin_outbox
        $stmt1 = $pdo->prepare("INSERT INTO admin_outbox (staff_id, sender, receiver, msg_subject, msg_msg) 
                                VALUES (:staff_id, :sender, :receiver, :subject, :message)");
        $stmt1->execute([
            ':staff_id' => $staff_id,
            ':sender' => $sender,
            ':receiver' => $receiver,
            ':subject' => $subject,
            ':message' => $message
        ]);

        // Insert into staff_inbox
        $stmt2 = $pdo->prepare("INSERT INTO staff_inbox (staff_id, sender, receiver, msg_subject, msg_msg) 
                                VALUES (:staff_id, :sender, :receiver, :subject, :message)");
        $stmt2->execute([
            ':staff_id' => $staff_id,
            ':sender' => $sender,
            ':receiver' => $receiver,
            ':subject' => $subject,
            ':message' => $message
        ]);

        // Commit both inserts
        $pdo->commit();

        // Redirect to sent messages
        header('Location: sentmessages.php');
        exit();

    } catch (PDOException $e) {
        // Rollback transaction if something goes wrong
        $pdo->rollBack();
        echo "❌ Message not sent. Error: " . $e->getMessage();
    }
}
?>
