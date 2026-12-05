<?php

require_once('../config/db.php');
require_once('../classes/Database.php');
require_once('../classes/Book.php');
include('../script/error.php');

$book = new Book;

session_start();

if($_SERVER['REQUEST_METHOD'] == 'POST'){
    if($_POST['submit'] == 'Add'){
        $data = array(
            'title'=>$_POST['title'], 
            'author'=>$_POST['author'],
            'isbn'=>$_POST['isbn'],
            'category'=>$_POST['category'],
            'quantity'=>$_POST['quantity']
        );

        $book->addBook($data);

        $_SESSION['success'] = 'Book added successfully!';
        header('Location: ../pages/books/add.php');
        exit();
    }elseif($_POST['submit'] == 'Update'){
        $data = array(
            'title'=>$_POST['title'], 
            'author'=>$_POST['author'],
            'isbn'=>$_POST['isbn'],
            'category'=>$_POST['category'],
            'quantity'=>$_POST['quantity'],
            'available'=>$_POST['available']
        );

        $book->updateBook($_POST['id'], $data);
        $_SESSION['success'] = 'Book updated successfully!';
        header('Location: ../pages/books/index.php');
        exit();
    }elseif($_POST['submit'] == 'Delete'){
        $book->deleteBook($_POST['id']);
        $_SESSION['success'] = 'Book deleted successfully!';
        header('Location: ../pages/books/index.php');
        exit();
    }
}