<?php 
session_start();

if(isset($_SESSION['success'])){
    echo "<script>alert(" . json_encode($_SESSION['success']) . ");</script>";

    unset($_SESSION['success']);
}
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <link rel="stylesheet" href="../../assets/style.css">
    <title>Document</title>
</head>
<body>

<div> <a href="index.php">Back</a> </div>

<div>
    <form class="form" action="../../actions/book_actions.php" method="POST">
        <label for="title">Title:</label>
        <input type="text" id="title" name="title" required>
        <label for="author">Author:</label>
        <input type="text" id="author" name="author" required>
        <label for="isbn">ISBN:</label>
        <input type="text" id="isbn" name="isbn" required>

        <label for="category">Category:</label>
        <select id="category" name="category" required>
        <option value="" disabled selected>-- Choose one --</option>
        <option value="fiction">Fiction</option>
        <option value="non-fiction">Non-Fiction</option>
        </select>

        <label for="quantity">Quantity:</label>
        <input type="number" id="quantity" name="quantity" required>

        <input type="submit" value="Add" name="submit">
    </form>
</div>
    
</body>
</html>