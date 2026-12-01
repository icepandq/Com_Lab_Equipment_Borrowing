<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <title>Equipment Borrowing Form</title>
    <!-- Bootstrap 5 CSS CDN -->
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
</head>
<body class="bg-light">
    <div class="container mt-5" style="max-width: 600px;">
        <div class="card shadow-sm">
            <div class="card-body p-4">
                <h2 class="mb-4 text-center">Borrow Request Form</h2>
                <form action="save_request.php" method="POST">
                    <div class="mb-3">
                        <label for="student_id" class="form-label">Student ID:</label>
                        <input type="text" class="form-control" id="student_id" name="student_id" required>
                    </div>

                    <div class="mb-3">
                        <label for="equipment" class="form-label">Equipment Name:</label>
                        <input type="text" class="form-control" id="equipment" name="equipment" required>
                    </div>

                    <div class="mb-3">
                        <label for="quantity" class="form-label">Quantity:</label>
                        <input type="number" class="form-control" id="quantity" name="quantity" min="1" step="1" required>
                    </div>

                    <div class="mb-3">
                        <label for="borrow_date" class="form-label">Borrow Date:</label>
                        <input type="date" class="form-control" id="borrow_date" name="borrow_date" required>
                    </div>

                    <button type="submit" class="btn btn-primary w-100">Save</button>
                    <a href="borrowing_log.php" class="btn btn-outline-secondary w-100 mt-2">View Borrowing Log</a>
                </form>
            </div>
        </div>
    </div>
</body>
</html>