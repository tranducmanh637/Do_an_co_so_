<?php
require_once './config/database.php';

class Book {
    private $conn;
    private $table_name = "books";

    public function __construct() {
        $database = new Database();
        $this->conn = $database->getConnection();
    }

    public function getAllBooks() {
        $query = "SELECT * FROM " . $this->table_name . " ORDER BY created_at DESC";
        $stmt = $this->conn->prepare($query);
        $stmt->execute();
        return $stmt->fetchAll(PDO::FETCH_ASSOC);
    }

    public function getBookById($id) {
        $query = "SELECT * FROM " . $this->table_name . " WHERE book_id = ? LIMIT 0,1";
        $stmt = $this->conn->prepare($query);
        $stmt->bindParam(1, $id);
        $stmt->execute();
        return $stmt->fetch(PDO::FETCH_ASSOC);
    }

    public function addBook($title, $author, $publisher, $year, $category, $total, $image_path) {
        $query = "INSERT INTO " . $this->table_name . " 
                  (title, author, publisher, publication_year, category, total_copies, available_copies, book_cover_path, created_at) 
                  VALUES (:title, :author, :publisher, :year, :category, :total, :total, :img, NOW())";
        
        $stmt = $this->conn->prepare($query);
        $stmt->bindParam(':title', $title);
        $stmt->bindParam(':author', $author);
        $stmt->bindParam(':publisher', $publisher);
        $stmt->bindParam(':year', $year);
        $stmt->bindParam(':category', $category);
        $stmt->bindParam(':total', $total);
        $stmt->bindParam(':img', $image_path);

        return $stmt->execute();
    }
    public function updateBook($id, $title, $author, $publisher, $year, $category, $total, $image_path) {
        $query = "UPDATE " . $this->table_name . " 
                  SET title = :title, author = :author, publisher = :publisher, 
                      publication_year = :year, category = :category, 
                      total_copies = :total, available_copies = :total";
        if (!empty($image_path)) {
            $query .= ", book_cover_path = :img";
        }
        
        $query .= " WHERE book_id = :id";
        
        $stmt = $this->conn->prepare($query);
        $stmt->bindParam(':id', $id);
        $stmt->bindParam(':title', $title);
        $stmt->bindParam(':author', $author);
        $stmt->bindParam(':publisher', $publisher);
        $stmt->bindParam(':year', $year);
        $stmt->bindParam(':category', $category);
        $stmt->bindParam(':total', $total);
        if (!empty($image_path)) {
            $stmt->bindParam(':img', $image_path);
        }

        return $stmt->execute();
    }
    public function deleteBook($id) {
        $query = "DELETE FROM " . $this->table_name . " WHERE book_id = :id";
        $stmt = $this->conn->prepare($query);
        $stmt->bindParam(':id', $id);
        return $stmt->execute();
    }

    public function countAllBooks($keyword = null) {
        $query = "SELECT COUNT(*) as total FROM " . $this->table_name;

        if ($keyword) {
            $query .= " WHERE title LIKE :keyword OR author LIKE :keyword";
        }
        
        $stmt = $this->conn->prepare($query);
        
        if ($keyword) {
            $search = "%{$keyword}%";
            $stmt->bindParam(':keyword', $search);
        }
        
        $stmt->execute();
        $row = $stmt->fetch(PDO::FETCH_ASSOC);
        return $row['total'];
    }

    public function getBooksByPage($start, $limit, $keyword = null) {
        $query = "SELECT * FROM " . $this->table_name;

        if ($keyword) {
            $query .= " WHERE title LIKE :keyword OR author LIKE :keyword";
        }

        $query .= " ORDER BY created_at DESC LIMIT :start, :limit";
        
        $stmt = $this->conn->prepare($query);
        
        $stmt->bindValue(':start', (int)$start, PDO::PARAM_INT);
        $stmt->bindValue(':limit', (int)$limit, PDO::PARAM_INT);

        if ($keyword) {
            $search = "%{$keyword}%";
            $stmt->bindValue(':keyword', $search);
        }
        
        $stmt->execute();
        return $stmt->fetchAll(PDO::FETCH_ASSOC);
    }
}
?>