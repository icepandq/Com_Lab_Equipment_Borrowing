<?php
require_once 'config.php';

// Retrieve records from borrow_requests
$sql = "SELECT student_id, equipment, quantity, borrow_date FROM borrow_requests";
$result = $conn->query($sql);
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <title>Borrowing Log</title>
    <style>
        table { border-collapse: collapse; width: 100%; margin-top: 20px; }
        th, td { border: 1px solid #ccc; padding: 10px; text-align: left; }
        th { background-color: #f4f4f4; }
    </style>
</head>
<body>
    <h2>Borrowing Log</h2>
    <table>
        <thead>
            <tr>
                <th>Student ID</th>
                <th>Equipment Name</th>
                <th>Quantity</th>
                <th>Borrow Date</th>
            </tr>
        </thead>
        <tbody>
            <?php
            // Display one row per record[cite: 2]
            if ($result && $result->num_rows > 0) {
                while($row = $result->fetch_assoc()) {
                    echo "<tr>";
                    echo "<td>" . htmlspecialchars($row['student_id']) . "</td>";
                    echo "<td>" . htmlspecialchars($row['equipment']) . "</td>";
                    echo "<td>" . htmlspecialchars($row['quantity']) . "</td>";
                    echo "<td>" . htmlspecialchars($row['borrow_date']) . "</td>";
                    echo "</tr>";
                }
            } else {
                echo "<tr><td colspan='4'>No records found.</td></tr>";
            }
            $conn->close();
            ?>
        </tbody>
    </table>
    <br>
    <a href="borrow.php">Add Another Request</a>
</body>
</html>