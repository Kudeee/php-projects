<?php

require_once('../config/db.php');
require_once('../classes/Database.php');
require_once('../classes/BorrowRecord.php');
require_once('../script/error.php');

$record = new BorrowRecord;

session_start();

if($_SERVER['REQUEST_METHOD'] == 'POST'){
    $data = array(
        'book_id'=>$_POST['book_id'],
        'borrower_id'=>$_POST['borrower_id'],
        'quantity'=>$_POST['quantity']
        );
        var_dump($data);

     $record->addRecord($data);
    $_SESSION['success'] = 'recorded succesfully!';
        header('Location: ../index.php');
        exit();
}