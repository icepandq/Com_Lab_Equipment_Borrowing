<?php
// Connect to MySQL using config.php
require_once 'config.php';


if ($_SERVER["REQUEST_METHOD"] == "POST") {
    // Read the four values sent by the form
    $student_id = $_POST['student_id'];
    $equipment = $_POST['equipment'];
    $quantity = $_POST['quantity'];
    $borrow_date = $_POST['borrow_date'];

    // Insert into borrow_requests using a prepared statement
    $stmt = $conn->prepare("INSERT INTO borrow_requests (student_id, equipment, quantity, borrow_date) VALUES (?, ?, ?, ?)");
    $stmt->bind_param("ssis", $student_id, $equipment, $quantity, $borrow_date);

    if ($stmt->execute()) {
        $stmt->close();
        $conn->close();

        // Open/redirect to borrowing_log.php
        header("Location: borrowing_log.php");
        exit();
    } else {
        echo "Error: " . $stmt->error;
    }
}
?>