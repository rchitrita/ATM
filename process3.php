<?php
if (isset($_POST['mysubmit'])) {
    $acc_no = $_POST['acc_no'];
    $pin = $_POST['pinno'];
    $acc_type = $_POST['acc_type'];

    // Database connection
    $con = new mysqli('localhost', 'root', 'chithu', 'details');

    if ($con->connect_error) {
        die("Connection failed: " . $con->connect_error);
    }

    // Prepare statements to prevent SQL injection
    $stmt = $con->prepare("DELETE FROM entered_acc_no");
    $stmt->execute();

    $stmt = $con->prepare("INSERT INTO entered_acc_no VALUES(?)");
    $stmt->bind_param("s", $acc_no);
    $stmt->execute();

    // Prepare and bind
    $stmt = $con->prepare("SELECT PIN, Account_no, type FROM account_details WHERE Account_no = ? AND PIN = ? AND type = ?");
    $stmt->bind_param("sss", $acc_no, $pin, $acc_type);

    // Execute the statement
    $stmt->execute();
    $stmt->store_result();

    if ($stmt->num_rows > 0) {
        $stmt->close();
        $con->close();
        header('Location: ddiv7.php?options=show');
        exit();
    } else {
        // If login fails, redirect back to the login page with an error
        $stmt->close();
        $con->close();
        header('Location: ddiv7.php?error=invalid_credentials');
        exit();
    }
} else {
    // If the form was not submitted, redirect back to the login page
    header('Location: ddiv7.php');
    exit();
}
?>
