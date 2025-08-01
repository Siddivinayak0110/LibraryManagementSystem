<?php include 'db.php'; ?>
<!DOCTYPE html>
<html>
<head>
    <title>Issued Books Records</title>
    <link rel="stylesheet" href="style.css">
</head>
<body>
    <h2>Issued Books Records</h2>
    <table>
        <thead>
            <tr>
                <th>Issue ID</th>
                <th>Book ID</th>
                <th>Student ID</th>
                <th>Issue Date</th>
                <th>Due Date</th>
                <th>Return Date</th>
                <th>Fine (₹)</th>
                <th>Status</th>
            </tr>
        </thead>
        <tbody>
            <?php
            $result = $conn->query("SELECT * FROM issued_books ORDER BY issue_id DESC");
            if ($result->num_rows > 0) {
                while ($row = $result->fetch_assoc()) {
                    echo "<tr>
                        <td>{$row['issue_id']}</td>
                        <td>{$row['book_id']}</td>
                        <td>{$row['student_id']}</td>
                        <td>{$row['issue_date']}</td>
                        <td>{$row['due_date']}</td>
                        <td>" . ($row['return_date'] ? $row['return_date'] : '-') . "</td>
                        <td>" . number_format($row['fine'], 2) . "</td>
                        <td>" . ($row['returned'] ? "Returned" : "Issued") . "</td>
                    </tr>";
                }
            } else {
                echo "<tr><td colspan='8'>No records found.</td></tr>";
            }
            ?>
        </tbody>
    </table>
</body>
</html>
