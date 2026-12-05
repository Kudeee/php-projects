<?php
    require_once('../../config/db.php');
    require_once('../../classes/Database.php');
    require_once('../../classes/Book.php');
    require_once('../../script/error.php');
    include('../../inc/header.php');

    $b = new Book;

   $books = $b->getAllBooks(); 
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
                <th>Title</th>
                <th>Author</th>
                <th>ISBN</th>
                <th>Category</th>
                <th>Quantity</th>
                <th>Available</th>
                <th></th>
                <th></th>
            </tr>


            <?php foreach($books as $book):?>
            <tr>
                <td><?php echo $book->title; ?></td>
                <td><?php echo $book->author; ?></td>
                <td><?php echo $book->isbn; ?></td>
                <td><?php echo $book->category; ?></td>
                <td><?php echo $book->quantity; ?></td>
                <td><?php echo $book->available; ?></td>
                <td><a href="edit.php?bookId=<?= $book->id; ?>">Edit</a></td>
                <td><a href="delete.php?bookId=<?= $book->id; ?>">Delete</a></td>
            </tr>
            <?php endforeach ?>
        </table>
    </div>
</body>
</html>