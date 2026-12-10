<?php

    class Borrower{
        private $db;

        public function __construct() {
            $this->db = new Database;
        }

        public function Register($data){
            $keys = implode(', ', array_keys($data));
            $values = ':' . implode(', :', array_keys($data));

            // echo "INSERT INTO borrowers({$keys}) VALUES {$values}"; 
            $this->db->query("INSERT INTO borrowers({$keys}) VALUES ({$values})");

            foreach($data as $key => $val){
                $this->db->bind(":{$key}", $val);
            }

            $this->db->execute();
        }

        public function displayBorrowers(){
            $this->db->query("SELECT * FROM borrowers ORDER BY created_at DESC");
            return $this->db->resultSet();
        }

        public function getBorrower($id){
            $this->db->query('SELECT * FROM borrowers WHERE id = :id');
            $this->db->bind('id', $id); 
            return $this->db->single();
        }

        public function updateBorrower($id, $data){
            $set = '';

            foreach($data as $key => $val){
                $set .= "{$key} = :{$key}, ";
            }

            $set = rtrim($set, ", ");

            $this->db->query("UPDATE borrowers SET {$set} WHERE id = :id");
            $this->db->bind(':id', $id);

            foreach($data as $key => $val){
                $this->db->bind(":{$key}", $val);
            }

            return $this->db->execute();
        }

        public function deleteBorrower($id){
            $this->db->query('DELETE FROM borrow_records where borrower_id = :id');
            $this->db->bind(':id', $id);
            $this->db->execute();
            $this->db->query('DELETE FROM borrowers WHERE id = :id');
            $this->db->bind(':id', $id);
            $this->db->execute();
        }

        public function searchBorrower($word){
            $this->db->query('SELECT * FROM borrowers WHERE full_name LIKE :word OR email LIKE :word');
            $this->db->bind(':word', "%{$word}%", PDO::PARAM_STR);
            return $this->db->resultSet();
        }
    }