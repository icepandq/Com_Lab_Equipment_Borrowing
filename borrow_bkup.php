<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <title>Equipment Borrowing Form</title>
</head>
<body>
    <h2>Borrow Request Form</h2>
    <form action="save_request.php" method="POST">
        <label for="student_id">Student ID:</label><br>
        <input type="text" id="student_id" name="student_id" required><br><br>

        <label for="equipment">Equipment Name:</label><br>
        <input type="text" id="equipment" name="equipment" required><br><br>

        <label for="quantity">Quantity:</label><br>
        <input type="number" id="quantity" name="quantity" required><br><br>

        <label for="borrow_date">Borrow Date:</label><br>
        <input type="date" id="borrow_date" name="borrow_date" required><br><br>

        <button type="submit">Save</button>
    </form>
</body>
</html>