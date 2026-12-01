<?php
require_once 'config.php';

$id = filter_input(INPUT_GET, 'id', FILTER_VALIDATE_INT);
if (!$id || $id <= 0) {
    die("Invalid request ID.");
}

$stmt = $conn->prepare("SELECT id, student_id, equipment, quantity, borrow_date FROM borrow_requests WHERE id = ?");
$stmt->bind_param("i", $id);
$stmt->execute();
$result = $stmt->get_result();
$record = $result->fetch_assoc();
$stmt->close();
$conn->close();

if (!$record) {
    die("Borrowing request not found.");
}
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <title>Edit Borrowing Request</title>
    <!-- Bootstrap 5 CSS CDN -->
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
</head>
<body class="bg-light">
    <div class="container mt-5" style="max-width: 600px;">
        <div class="card shadow-sm">
            <div class="card-body p-4">
                <h2 class="mb-4 text-center">Edit Borrow Request</h2>
                <form action="update_request.php" method="POST">
                    <input type="hidden" name="id" value="<?php echo (int)$record['id']; ?>">

                    <div class="mb-3">
                        <label for="student_id" class="form-label">Student ID:</label>
                        <input type="text" class="form-control" id="student_id" name="student_id"
                               value="<?php echo htmlspecialchars($record['student_id']); ?>" required>
                    </div>

                    <div class="mb-3">
                        <label for="equipment" class="form-label">Equipment Name:</label>
                        <input type="text" class="form-control" id="equipment" name="equipment"
                               value="<?php echo htmlspecialchars($record['equipment']); ?>" required>
                    </div>

                    <div class="mb-3">
                        <label for="quantity" class="form-label">Quantity:</label>
                        <input type="number" class="form-control" id="quantity" name="quantity" min="1" step="1"
                               value="<?php echo htmlspecialchars((string)$record['quantity']); ?>" required>
                    </div>

                    <div class="mb-3">
                        <label for="borrow_date" class="form-label">Borrow Date:</label>
                        <input type="date" class="form-control" id="borrow_date" name="borrow_date"
                               value="<?php echo htmlspecialchars($record['borrow_date']); ?>" required>
                    </div>

                    <button type="submit" class="btn btn-primary w-100">Update Request</button>
                    <a href="borrowing_log.php" class="btn btn-outline-secondary w-100 mt-2">Cancel</a>
                </form>
            </div>
        </div>
    </div>
</body>
</html>