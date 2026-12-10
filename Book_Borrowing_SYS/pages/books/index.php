<?php
    require_once('../../config/db.php');
    require_once('../../classes/Database.php');
    require_once('../../classes/Book.php');
    require_once('../../script/error.php');
    include('../../inc/header.php');

    $b = new Book;

   $books = $b->getAllBooks(); 
   session_start();

    $search = $_GET['search'] ?? '';
    $searchResult = $b->searchBook($search);
    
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

    <search class="search">
        <form method="get" class="search-form">
            <input type="text" class="search-input-text" name="search" placeholder="name, book title, email">
            <input type="submit" class="search-input-submit" value="search">
        </form>
    </search>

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

        <?php if(isset($_GET['search'])): ?>
            <?php foreach($searchResult as $book):?>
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

        <?php else: ?>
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
        <?php endif?>
        </table>
    </div>
</body>
</html>