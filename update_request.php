<?php
require_once 'config.php';

if ($_SERVER["REQUEST_METHOD"] === "POST") {
    $id          = filter_input(INPUT_POST, 'id', FILTER_VALIDATE_INT);
    $student_id  = trim($_POST['student_id'] ?? '');
    $equipment   = trim($_POST['equipment'] ?? '');
    $quantity    = filter_input(INPUT_POST, 'quantity', FILTER_VALIDATE_INT);
    $borrow_date = trim($_POST['borrow_date'] ?? '');

    if (!$id || $id <= 0) {
        die("Invalid request ID.");
    }

    if ($student_id === '' || $equipment === '' || $borrow_date === '' || $quantity === false || $quantity === null || $quantity <= 0) {
        die("Invalid input: All fields are required and quantity must be greater than zero.");
    }

    $stmt = $conn->prepare("UPDATE borrow_requests SET student_id = ?, equipment = ?, quantity = ?, borrow_date = ? WHERE id = ?");
    $stmt->bind_param("ssisi", $student_id, $equipment, $quantity, $borrow_date, $id);

    if ($stmt->execute()) {
        $stmt->close();
        $conn->close();
        header("Location: borrowing_log.php");
        exit();
    } else {
        $error = $stmt->error;
        $stmt->close();
        $conn->close();
        die("Error updating record: " . htmlspecialchars($error));
    }
} else {
    header("Location: borrowing_log.php");
    exit();
}