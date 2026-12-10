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

            //set due date
            $tz = new DateTimeZone('UTC');
            $createdAt = new DateTimeImmutable('now', $tz);
            $duedate = $createdAt->modify('+7 days')->setTime(23, 59, 59);
            $due_str = $duedate->format('Y-m-d H:i:s');

            $this->db->query("INSERT INTO borrow_records({$keys}, due_date) VALUES ({$values}, :duedate)");

            foreach($data as $key => $val){
                $this->db->bind(":{$key}", $val);
            }
            $this->db->bind(':duedate', $due_str);
            $this->db->execute(); 

            $this->db->query("UPDATE books SET available = available - :quantity WHERE id = :book_id");
            $this->db->bind(':quantity', $data['quantity']);
            $this->db->bind(':book_id', $data['book_id']);
            $this->db->execute();
        }

        public function recordHistory(){
            $this->db->query("SELECT borrow_records.id, borrowers.full_name, books.title, borrow_records.quantity, borrow_records.borrowed_at, borrow_records.due_date, borrow_records.status, borrow_records.returned_at FROM borrow_records INNER JOIN borrowers ON borrow_records.borrower_id = borrowers.id INNER JOIN books ON borrow_records.book_id = books.id ORDER BY borrow_records.borrowed_at DESC");
            return $this->db->resultSet();
        }

        public function statusFilter($status){
            if($status != 'all'){
                $this->db->query("SELECT borrow_records.id, borrowers.full_name, books.title, borrow_records.quantity, borrow_records.borrowed_at, borrow_records.due_date, borrow_records.status, borrow_records.returned_at FROM borrow_records INNER JOIN borrowers ON borrow_records.borrower_id = borrowers.id INNER JOIN books ON borrow_records.book_id = books.id WHERE status = :status ORDER BY borrow_records.borrowed_at DESC");
                $this->db->bind(':status', $status);
                return $this->db->resultSet();
            }else{
                return $this->recordHistory();
            }
        }

        public function overdueDetection(){
            $this->db->query('SELECT id, due_date, status FROM borrow_records');
            $dues = $this->db->resultSet();

            $tz = new DateTimeZone('UTC');
            $current_day = new DateTimeImmutable('now', $tz);

            $detected = false;

            foreach($dues as $d){
                if ($current_day > new DateTimeImmutable($d->due_date) && $d->status != 'returned'){
                    $this->db->query('UPDATE borrow_records SET status = "overdue" WHERE id = :id');
                    $this->db->bind(':id', $d->id);
                    $this->db->execute();

                    $detected = true;
                }
            }

            return $detected; 
        }

        public function updateStatus($id){
            $tz = new DateTimeZone('UTC');
            $current_day = new DateTimeImmutable('now', $tz);
            $date = $current_day->format('Y-m-d H:i:s');

            $this->db->query('UPDATE borrow_records SET status = "returned" WHERE id = :id');
            $this->db->bind(':id', $id);
            $this->db->execute();

            $this->db->query('UPDATE borrow_records SET returned_at = :date WHERE id = :id');
            $this->db->bind(':date', $date);
            $this->db->bind(':id', $id);
            $this->db->execute();
        }

        public function getStatus($id){
            $this->db->query('SELECT status FROM borrow_records WHERE id =:id');
            $this->db->bind(':id', $id);
            return $this->db->single();
        }

        public function searchRecords($word){
            $this->db->query("SELECT borrow_records.id, borrowers.full_name, books.title, borrow_records.quantity, borrow_records.borrowed_at, borrow_records.due_date, borrow_records.status, borrow_records.returned_at FROM borrow_records INNER JOIN borrowers ON borrow_records.borrower_id = borrowers.id INNER JOIN books ON borrow_records.book_id = books.id WHERE BINARY borrowers.full_name LIKE :word OR borrowers.email LIKE :word OR books.title LIKE :word ORDER BY borrow_records.borrowed_at DESC");
            $this->db->bind(':word', "%{$word}%", PDO::PARAM_STR);
            return $this->db->resultSet();
        }
    }