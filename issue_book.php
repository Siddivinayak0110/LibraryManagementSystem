<?php include 'db.php'; ?>
<!DOCTYPE html>
<html>
<head>
    <title>Issue Book</title>
    <link rel="stylesheet" href="style.css">
</head>
<body>
    <h2>Issue Book</h2>
    <form method="post">
        <label>Book ID:</label>
        <input type="number" name="book_id" required>

        <label>Student ID:</label>
        <input type="number" name="student_id" required>

        <label>Issue Date:</label>
        <input type="date" name="issue_date" value="<?php echo date('Y-m-d'); ?>" required>

        <label>Due Date:</label>
        <input type="date" name="due_date" required>

        <input type="submit" name="submit" value="Issue Book">
    </form>

    <?php
    if (isset($_POST['submit'])) {
        $book_id = (int)$_POST['book_id'];
        $student_id = (int)$_POST['student_id'];
        $issue_date = $conn->real_escape_string($_POST['issue_date']);
        $due_date = $conn->real_escape_string($_POST['due_date']);

        $sql = "INSERT INTO issued_books (book_id, student_id, issue_date, due_date) VALUES ($book_id, $student_id, '$issue_date', '$due_date')";
        if ($conn->query($sql)) {
            echo "<p class='success'>Book issued successfully!</p>";
        } else {
            echo "<p class='error'>Error: " . $conn->error . "</p>";
        }
    }
    ?>
</body>
</html>
