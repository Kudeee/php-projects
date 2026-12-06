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
    <form class="form" action="../../actions/borrower_actions.php" method="POST">
        <label for="full_name">Full Name:</label>
        <input type="text" id="full_name" name="full_name" required>

        <label for="email">Email:</label>
        <input type="text" id="email" name="email" required>

        <label for="contact_number">Contact Number:</label>
        <input type="text" id="contact_number" name="contact_number">

        <input type="submit" value="Add" name="submit">
    </form>
</div>
    
</body>
</html>