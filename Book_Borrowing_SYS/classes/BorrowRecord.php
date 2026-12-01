<?php

    class BorrowRecord {
        private $db;

        public function __construct() {
            $this->db = new Database;
        }

        private function validateAvailability($id, $reqQuantity){
            $this->db->query("SELECT available FROM books WHERE id = :id");
            $this->db->bind(':id', $id);
            $amount_of_avail_books = $this->db->single();

            if ($amount_of_avail_books['available'] >= $reqQuantity){
                return true;
            }else{
                return false;
            }
        }

        private function validateBorrowingLimit($id, $reqQuantity){
            $this->db->query("SELECT SUM(quantity) AS qty FROM borrow_records WHERE borrower_id = :id AND status = 'borrowed'");
            $this->db->bind(':id', $id);
            $current_borrowed = $this->db->single();

            $transaction_limit = 3; 
            $active_borrowing_limit = 5;

            $total = $current_borrowed['qty'] + $reqQuantity;

            if ($reqQuantity > $transaction_limit || $total > $active_borrowing_limit){
                return false;
            }else{
                return true;
            }
        }


        public function addRecord($data){

            if (!$this->validateAvailability($data['book_id'] ,$data['quantity']) || !$this->validateBorrowingLimit($data['book_id'] ,$data['quantity']) ){
                return 'Transaction Failed';
            }

            $keys = implode(', ', array_keys($data));
            $values = ':' . implode(', :', array_keys($data));

            $this->db->query("INSERT INTO borrow_records({$keys}) VALUES ({$values})");

            foreach($data as $key => $val){
                $this->db->bind(":{$key}", $val);
            }

            $this->db->execute();

            $this->db->query("UPDATE books SET available = available - :quantity WHERE id = :book_id");
            $this->db->bind(':quantity', $data['quantity']);
            $this->db->bind(':book_id', $data['book_id']);
            $this->db->execute();

            return 'Transaction was successful';
        }
    }