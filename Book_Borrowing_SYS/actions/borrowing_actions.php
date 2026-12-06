<?php

require_once('../config/db.php');
require_once('../classes/Database.php');
require_once('../classes/BorrowRecord.php');
require_once('../script/error.php');

$record = new BorrowRecord;

session_start();

if($_SERVER['REQUEST_METHOD'] == 'POST'){
    if($_POST['submit'] == "Add"){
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
    }elseif($_POST['submit'] == "Update"){
        $status = $record->getStatus($_POST['borrowing_id']); 

        if($status['status'] != 'returned'){
            $record->updateStatus($_POST['borrowing_id']);
            $_SESSION['success'] = 'Status changed succesfully!';
                header('Location: ../index.php');
                exit();
        }else{
            $_SESSION['success'] = 'Book already returned';
                header('Location: ../index.php');
                exit();
        }
    }
}