<?php
    require_once('../../config/db.php');
    require_once('../../classes/Database.php');
    require_once('../../classes/Borrower.php');
    require_once('../../script/error.php');
    include('../../inc/header.php');

    $b = new Borrower;

   $borrowers = $b->displayBorrowers(); 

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

    <div>
        <a href="add.php">Add</a>
    </div>

    <div>
        <table>
            <tr>
                <th>Full Name</th>
                <th>Email</th>
                <th>Contact Number</th>
                <th></th>
                <th></th>
            </tr>


            <?php foreach($borrowers as $borrower):?>
            <tr>
                <td><?php echo $borrower->full_name; ?></td>
                <td><?php echo $borrower->email; ?></td>
                <td><?php echo $borrower->contact_number; ?></td>
                <td><a href="edit.php?borrowerId=<?= $borrower->id; ?>">Edit</a></td>
                <td><a href="delete.php?borrowerId=<?= $borrower->id; ?>">Delete</a></td>
            </tr>
            <?php endforeach ?>
        </table>
    </div>
</body>
</html>