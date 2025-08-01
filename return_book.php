<?php include 'db.php'; ?>
<!DOCTYPE html>
<html>
<head>
    <title>Return Book</title>
    <link rel="stylesheet" href="style.css">
</head>
<body>
    <h2>Return Book</h2>
    <form method="post">
        <label>Issue ID:</label>
        <input type="number" name="issue_id" required>

        <label>Return Date:</label>
        <input type="date" name="return_date" value="<?php echo date('Y-m-d'); ?>" required>

        <input type="submit" name="submit" value="Return Book">
    </form>

    <?php
    if (isset($_POST['submit'])) {
        $issue_id = (int)$_POST['issue_id'];
        $return_date = $conn->real_escape_string($_POST['return_date']);

        $result = $conn->query("SELECT due_date FROM issued_books WHERE issue_id = $issue_id");
        if ($result && $result->num_rows > 0) {
            $row = $result->fetch_assoc();
            $due_date = $row['due_date'];

            $daysLate = (strtotime($return_date) - strtotime($due_date)) / (60 * 60 * 24);
            $fine = $daysLate > 0 ? $daysLate * 5 : 0;

            $sql = "UPDATE issued_books SET return_date='$return_date', fine=$fine, returned=1 WHERE issue_id=$issue_id";
            if ($conn->query($sql)) {
                echo "<p class='success'>Book returned. Fine: ₹" . number_format($fine, 2) . "</p>";
            } else {
                echo "<p class='error'>Error updating record: " . $conn->error . "</p>";
            }
        } else {
            echo "<p class='error'>Issue ID not found.</p>";
        }
    }
    ?>
</body>
</html>
