<?php

require_once('../config/db.php');
require_once('../classes/Database.php');
require_once('../classes/Borrower.php');
require_once('../script/error.php');

$borrower = new Borrower;

session_start();

if($_SERVER['REQUEST_METHOD'] == 'POST'){
   if($_POST['submit'] == 'Add'){
        $data = array(
            'full_name'=>$_POST['full_name'],
            'email'=>$_POST['email'],
            'contact_number'=>$_POST['contact_number']
        );

        $borrower->Register($data);

        $_SESSION['success'] = 'Borrower added successfully!';
        header('Location: ../pages/borrowers/add.php');
        exit();
   } elseif($_POST['submit'] == 'Update'){
        $data = array(
            'full_name'=>$_POST['full_name'],
            'email'=>$_POST['email'],
            'contact_number'=>$_POST['contact_number']
        );

        $borrower->updateBorrower($_POST['id'], $data);

        $_SESSION['success'] = 'Update succesful!';
        header('Location: ../pages/borrowers/index.php');
        exit();
   }elseif($_POST['submit'] == 'Delete'){
        $borrower->deleteBorrower($_POST['id']);
        $_SESSION['success'] = 'Borrower is deleted successfully!';
        header('Location: ../pages/borrowers/index.php');
        exit();
    }
}