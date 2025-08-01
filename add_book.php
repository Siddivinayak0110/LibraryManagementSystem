<?php include 'db.php'; ?>
<!DOCTYPE html>
<html>
<head>
    <title>Add Book</title>
    <link rel="stylesheet" href="style.css">
</head>
<body>
    <h2>Add Book</h2>
    <form method="post">
        <label>Title:</label>
        <input type="text" name="title" required>

        <label>Author:</label>
        <input type="text" name="author" required>

        <input type="submit" name="submit" value="Add Book">
    </form>

    <?php
    if (isset($_POST['submit'])) {
        $title = $conn->real_escape_string($_POST['title']);
        $author = $conn->real_escape_string($_POST['author']);

        $sql = "INSERT INTO books (title, author) VALUES ('$title', '$author')";
        if ($conn->query($sql)) {
            echo "<p class='success'>Book added successfully!</p>";
        } else {
            echo "<p class='error'>Error: " . $conn->error . "</p>";
        }
    }
    ?>
</body>
</html>
  