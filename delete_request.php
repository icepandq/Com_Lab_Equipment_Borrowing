<?php
require_once 'config.php';

if ($_SERVER["REQUEST_METHOD"] === "POST") {
    $id = filter_input(INPUT_POST, 'id', FILTER_VALIDATE_INT);

    if (!$id || $id <= 0) {
        die("Invalid request ID.");
    }

    $stmt = $conn->prepare("DELETE FROM borrow_requests WHERE id = ?");
    $stmt->bind_param("i", $id);

    if ($stmt->execute()) {
        $stmt->close();
        $conn->close();
        header("Location: borrowing_log.php");
        exit();
    } else {
        $error = $stmt->error;
        $stmt->close();
        $conn->close();
        die("Error deleting record: " . htmlspecialchars($error));
    }
} else {
    header("Location: borrowing_log.php");
    exit();
}