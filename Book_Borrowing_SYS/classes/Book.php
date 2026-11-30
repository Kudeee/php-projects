<?php

    class Book{
        private $db;

        public function __construct() {
            $this->db = new Database;
        }


        public function addBook($data){
            try{
                $this->db->query('INSERT INTO books(title, author, isbn, category, quantity, available) VALUES(:title, :author, :isbn, :category, :quantity, :available)');

                foreach($data as $key => $val){
                    $this->db->bind(":{$key}", $val);
                }
                // $this->db->bind(':title', $data['title']);
                // $this->db->bind(':author', $data['author']);
                // $this->db->bind(':isbn', $data['isbn']);
                // $this->db->bind(':category', $data['category']);
                // $this->db->bind(':quantity', $data['quantity']);
                // $this->db->bind(':available', $data['available']);

                return $this->db->execute();
            }catch (PDOException $e){
                error_log($e->getMessage());

                return false;
            }
        }

        public function getAllBooks(){
            $this->db->query('SELECT * FROM books ORDER BY created_at DESC');
            return $this->db->resultSet();

            
        }

        public function getBook($id){
            $this->db->query('SELECT * FROM books WHERE id = :id');
            $this->db->bind('id', $id); 
            return $this->db->single();
        }

        public function updateBook($id, $data){
            $set = '';

            foreach($data as $key => $val){
                $set .= "{$key} = :{$key}, ";
            }

            $set = rtrim($set, ", ");

            // echo "UPDATE books SET {$set} WHERE id = :id";

            $this->db->query("UPDATE books SET {$set} WHERE id = :id");
            $this->db->bind(':id', $id);

            foreach($data as $key => $val){
                $this->db->bind(":{$key}", $val);
            }

            return $this->db->execute();
        }

        public function deleteBook($id){
            $this->db->query('DELETE FROM books WHERE id = :id');
            $this->db->bind(':id', $id);
            $this->db->execute();
        }

        public function searchBook($word){
            $this->db->query('SELECT * FROM books WHERE title LIKE :word OR author LIKE :word');
            $this->db->bind(':word', "%{$word}%", PDO::PARAM_STR);
            return $this->db->resultSet();
        }
    }

