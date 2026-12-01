<?php
require_once 'config.php';

if ($_SERVER["REQUEST_METHOD"] === "POST") {
    $student_id  = trim($_POST['student_id'] ?? '');
    $equipment   = trim($_POST['equipment'] ?? '');
    $quantity    = filter_input(INPUT_POST, 'quantity', FILTER_VALIDATE_INT);
    $borrow_date = trim($_POST['borrow_date'] ?? '');

    if ($student_id === '' || $equipment === '' || $borrow_date === '' || $quantity === false || $quantity === null || $quantity <= 0) {
        die("Invalid input: All fields are required and quantity must be greater than zero.");
    }

    $stmt = $conn->prepare("INSERT INTO borrow_requests (student_id, equipment, quantity, borrow_date) VALUES (?, ?, ?, ?)");
    $stmt->bind_param("ssis", $student_id, $equipment, $quantity, $borrow_date);

    if ($stmt->execute()) {
        $stmt->close();
        $conn->close();
        header("Location: borrowing_log.php");
        exit();
    } else {
        $error = $stmt->error;
        $stmt->close();
        $conn->close();
        die("Error: " . htmlspecialchars($error));
    }
} else {
    header("Location: borrow.php");
    exit();
}