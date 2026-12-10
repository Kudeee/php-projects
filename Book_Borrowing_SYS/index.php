<?php
    require_once('config/db.php');
    require_once('classes/Database.php');
    require_once('classes/BorrowRecord.php');
    require_once('script/error.php');
    include('inc/header.php');
    

    $br = new BorrowRecord;

    $history = $br->recordHistory(); 

    $filter = $_GET['filter'] ?? 'all';
    $statusFilter = $br->statusFilter($filter);
    $overdue = $br->statusFilter('overdue');
    $isOverDue = $br->overdueDetection();

    $search = $_GET['search'] ?? '';
    $searchResult = $br->searchRecords($search);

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

    <search class="search">
        <form method="get" class="search-form">
            <input type="text" class="search-input-text" name="search" placeholder="name, book title, email">
            <input type="submit" class="search-input-submit" value="search">
        </form>
    </search>

    <form method="get">
        <select name="filter">
            <option value="" disabled selected>Status</option>
            <option value="all">All</option>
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
        
        <?php elseif(isset($_GET['search'])): ?>
            <?php foreach($searchResult as $r):?>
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

    <div class="overlay <?=$isOverDue ? 'active' : '';?>">
        <div class="pop-up">

            <h2>Overdue!</h2>
            <ul>
                <?php foreach($overdue as $due):?>
                    <li><?= $due->full_name?> - <?= $due->title?></li>
                <?php endforeach ?>
            </ul>

            <div class="popup-actions">
                <button class="confirm-btn">Ok</button>
            </div>
        </div>
    </div>

    <script>
        document.querySelector('.confirm-btn').addEventListener('click', () => {
            document.querySelector('.overlay').classList.remove('active');
        });
    </script>
</body>

</html>