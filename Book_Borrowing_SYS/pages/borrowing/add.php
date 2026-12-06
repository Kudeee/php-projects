<?php
require_once('../../config/db.php');
require_once('../../classes/Database.php');
require_once('../../classes/Book.php');
require_once('../../classes/Borrower.php');
require_once('../../script/error.php');

$book = new Book;
$borrower = new Borrower;

$books = $book->getAllBooks();
$borrowers = $borrower->displayBorrowers();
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

<div> <a href="../../index.php">Back</a> </div>

<div>
    <form class="form" action="../../actions/borrowing_actions.php" method="POST">
        <label for="borrower_id">Borrower:</label>
        <select id="borrower_id" name="borrower_id" required>
            <option value="" disabled selected>-- Choose borrower --</option>
            <?php foreach($borrowers as $b):?>
                <option value="<?php echo $b->id;?>"><?php echo $b->full_name;?></option>
            <?php endforeach; ?>
        </select>

        <label for="book_id">Book:</label>
        <select id="book_id" name="book_id" required>
            <option value="" disabled selected>-- Choose book--</option>
            <?php foreach($books as $b):?>
                <option value="<?php echo $b->id;?>"><?php echo $b->title;?></option>
            <?php endforeach; ?>
        </select>

        <label for="quantity">Quantity:</label>
        <input type="number" id="quantity" name="quantity" required>

        <input type="submit" value="Add" name="submit">
    </form>
</div>
    
</body>
</html>