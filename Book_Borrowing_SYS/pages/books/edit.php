<?php
    require_once('../../config/db.php');
    require_once('../../classes/Database.php');
    require_once('../../classes/Book.php');
    require_once('../../script/error.php');
    include('../../inc/header.php');

    $ab = new Book;
    $bookId = $_GET['bookId'];

    $book = $ab->getBook((int)$bookId);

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
    
    <form class="form" action="../../actions/book_actions.php" method="POST">

        <input type="hidden" name="id" value="<?= $book['id'];?>">

        <label for="title">Title:</label>
        <input
            type="text"
            id="title"
            name="title"
            value="<?= $book['title'];?>"
            required
        >

        <label for="author">Author:</label>
        <input
            type="text"
            id="author"
            name="author"
            value="<?= $book['author'];?>"
            required
        >

        <label for="isbn">ISBN:</label>
        <input
            type="text"
            id="isbn"
            name="isbn"
            value="<?= $book['isbn'];?>"
            required
        >

        <label for="category">Category:</label>
        <input
            type="text"
            id="category"
            name="category"
            value="<?= $book['category'];?>"
            required
        >

        <label for="quantity">Quantity:</label>
        <input
            type="number"
            id="quantity"
            name="quantity"
            value="<?= $book['quantity'];?>"
            min="0"
            required
        >

        <label for="available">Available:</label>
        <input
            type="number"
            id="available"
            name="available"
            value="<?= $book['available'];?>"
            min="0"
            required
        >

        <input type="submit" value="Update" name="submit">
    </form> 
</body>
</html>