<?php
    require_once('../../config/db.php');
    require_once('../../classes/Database.php');
    require_once('../../classes/Borrower.php');
    require_once('../../script/error.php');
    include('../../inc/header.php');

    $borrower = new Borrower;
    $borrowerId = $_GET['borrowerId'];

    $getBorrower = $borrower->getBorrower((int)$borrowerId);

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
    
    <form class="form" action="../../actions/borrower_actions.php" method="POST">

        <input type="hidden" name="id" value="<?= $getBorrower['id'];?>">

        <label for="full_name">Full Name:</label>
        <input
            type="text"
            id="full_name"
            name="full_name"
            value="<?= $getBorrower['full_name'];?>"
            required
        >

        <label for="email">Email:</label>
        <input
            type="text"
            id="email"
            name="email"
            value="<?= $getBorrower['email'];?>"
            required
        >

        <label for="contact_number">Contact Number:</label>
        <input
            type="text"
            id="contact_number"
            name="contact_number"
            value="<?= $getBorrower['contact_number'];?>"
            required
        >

        <input type="submit" value="Update" name="submit">
    </form> 
</body>
</html>