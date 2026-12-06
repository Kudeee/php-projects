<?php
    require_once('config/db.php');
    require_once('classes/Database.php');
    require_once('classes/BorrowRecord.php');
    require_once('script/error.php');
    include('inc/header.php');
    

    $br = new BorrowRecord;

    $history = $br->recordHistory(); 
    $statusFilter = $br->statusFilter($_GET['filter']);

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

    <form method="get">
        <select name="filter">
            <option value="" disabled selected>Status</option>
            <option value="borrowed">Borrowed</option>
            <option value="returned">Returned</option>
            <option value="overdue">Overdue</option>
        </select>
        <button type="submit">Filter</button>
    </form>


    <table>
        <tr>
            <th>Name</th>
            <th>Title</th>
            <th>Quantity</th>
            <th>Borrowed At</th>
            <th>Due Date</th>
            <th>Returned At</th>
            <th>Status</th>
            <th></th>
        </tr>
        <?php 
            if(isset($_GET['filter'])):
        ?> 

            <?php foreach($statusFilter as $r):?>
                <tr>
                    <td><?php echo $r->full_name; ?></td>
                    <td><?php echo $r->title; ?></td>
                    <td><?php echo $r->quantity; ?></td>
                    <td><?php echo $r->borrowed_at; ?></td>
                    <td><?php echo $r->due_date; ?></td>
                    <td><?php echo $r->returned_at; ?></td>
                    <td><?php echo $r->status; ?></td>
                    <td>
                        <form action="actions/borrowing_actions.php" method="POST">
                            <input type="hidden" name="borrowing_id" value="<?= $r->id; ?>">
                            <input type="submit" name="submit" value="Update">
                        </form>
                    </td>
                </tr>
            <?php endforeach ?> 
        
        <?php else:?>

            <?php foreach($history as $r):?>
                <tr>
                    <td><?php echo $r->full_name; ?></td>
                    <td><?php echo $r->title; ?></td>
                    <td><?php echo $r->quantity; ?></td>
                    <td><?php echo $r->borrowed_at; ?></td>
                    <td><?php echo $r->due_date; ?></td>
                    <td><?php echo $r->returned_at; ?></td>
                    <td><?php echo $r->status; ?></td>
                    <td>
                        <form action="actions/borrowing_actions.php" method="POST">
                            <input type="hidden" name="borrowing_id" value="<?= $r->id; ?>">
                            <input type="submit" name="submit" value="Update">
                        </form>
                    </td>
                </tr>
            <?php endforeach ?>

            <?php endif; ?>
    </table>
    
</body>

</html>