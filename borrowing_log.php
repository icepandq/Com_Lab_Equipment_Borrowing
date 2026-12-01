<?php
require_once 'config.php';

$sql = "SELECT id, student_id, equipment, quantity, borrow_date FROM borrow_requests ORDER BY id DESC";
$result = $conn->query($sql);
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <title>Borrowing Log</title>
    <!-- Bootstrap 5 CSS CDN -->
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
</head>
<body class="bg-light">
    <div class="container mt-5">
        <div class="d-flex justify-content-between align-items-center mb-4">
            <h2>Borrowing Log</h2>
            <a href="borrow.php" class="btn btn-success">Add Request</a>
        </div>

        <div class="card shadow-sm">
            <div class="card-body p-0">
                <table class="table table-striped table-hover mb-0 align-middle">
                    <thead class="table-dark">
                        <tr>
                            <th>Student ID</th>
                            <th>Equipment Name</th>
                            <th>Quantity</th>
                            <th>Borrow Date</th>
                            <th style="width: 170px;">Actions</th>
                        </tr>
                    </thead>
                    <tbody>
                        <?php
                        if ($result && $result->num_rows > 0) {
                            while ($row = $result->fetch_assoc()) {
                                $id = (int)$row['id'];
                                echo "<tr>";
                                echo "<td>" . htmlspecialchars($row['student_id']) . "</td>";
                                echo "<td>" . htmlspecialchars($row['equipment']) . "</td>";
                                echo "<td>" . htmlspecialchars((string)$row['quantity']) . "</td>";
                                echo "<td>" . htmlspecialchars($row['borrow_date']) . "</td>";
                                echo "<td>";
                                echo "<a href='edit_request.php?id=" . $id . "' class='btn btn-sm btn-warning me-1'>Edit</a>";
                                echo "<form action='delete_request.php' method='POST' class='d-inline' onsubmit=\"return confirm('Are you sure you want to delete this borrowing request?');\">";
                                echo "<input type='hidden' name='id' value='" . $id . "'>";
                                echo "<button type='submit' class='btn btn-sm btn-danger'>Delete</button>";
                                echo "</form>";
                                echo "</td>";
                                echo "</tr>";
                            }
                        } else {
                            echo "<tr><td colspan='5' class='text-center py-4'>No records found.</td></tr>";
                        }
                        $conn->close();
                        ?>
                    </tbody>
                </table>
            </div>
        </div>
    </div>
</body>
</html>