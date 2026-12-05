<?php
    require_once('config/db.php');
    require_once('classes/Database.php');
    require_once('classes/BorrowRecord.php');
    require_once('script/error.php');
    include('inc/header.php');
    

    $br = new BorrowRecord;

    $history = $br->recordHistory(); 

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
    <link rel="stylesheet" href="assets/style.css">
    <title>Document</title>
</head>

<body>
    <div>
        <a href="pages/borrowing/add.php">Add</a>
    </div>


    <table>
        <tr>
            <th>Name</th>
            <th>Title</th>
            <th>Quantity</th>
            <th>Borrowed At</th>
            <th>Due Date</th>
            <th>Status</th>
        </tr>


        <?php foreach($history as $r):?>
        <tr>
            <td><?php echo $r->full_name; ?></td>
            <td><?php echo $r->title; ?></td>
            <td><?php echo $r->quantity; ?></td>
            <td><?php echo $r->borrowed_at; ?></td>
            <td><?php echo $r->due_date; ?></td>
            <td><?php echo $r->status; ?></td>
        </tr>
        <?php endforeach ?>
    </table>
    
</body>

</html>