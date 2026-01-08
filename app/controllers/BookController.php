<?php
require_once './app/models/Book.php';

class BookController {
    
    // 1. danh sách cho sinh viên
    public function list() {
        $this->checkLogin();
        $bookModel = new Book();

        $limit = 10; 
        $page = isset($_GET['page']) ? $_GET['page'] : 1;
        if ($page < 1) $page = 1;
        $start = ($page - 1) * $limit;
        $keyword = isset($_GET['keyword']) ? trim($_GET['keyword']) : null;
        $total_books = $bookModel->countAllBooks($keyword);
        $total_pages = ceil($total_books / $limit);
        $books = $bookModel->getBooksByPage($start, $limit, $keyword);

        require_once './app/views/books/list.php';
    }

    // 2. chi tiết sách
    public function detail() {
        $this->checkLogin();
        if (isset($_GET['id'])) {
            $bookModel = new Book();
            $book = $bookModel->getBookById($_GET['id']);
            require_once './app/views/books/detail.php';
        } else {
            header("Location: index.php?url=book/list");
        }
    }

    // 3. Trang Quản lý Thêm / Sửa / Hiển thị
    public function manage() {
        $this->checkStaff(); 

        $bookModel = new Book();
        $message = "";

        if ($_SERVER['REQUEST_METHOD'] == 'POST') {
            $id = $_POST['book_id'] ?? ''; 
            $title = $_POST['title'];
            $author = $_POST['author'];
            $publisher = $_POST['publisher'];
            $year = $_POST['publication_year'];
            $category = $_POST['category'];
            $total = $_POST['total_copies'];

            $image_path = "";
            if (isset($_FILES['book_cover']) && $_FILES['book_cover']['error'] == 0) {
                $filename = $title . ".png"; 
                $target_dir = "public/images/book_covers/";
                
                if (!file_exists($target_dir)) mkdir($target_dir, 0777, true);
                
                move_uploaded_file($_FILES["book_cover"]["tmp_name"], $target_dir . $filename);
                $image_path = $filename;
            }

            if (!empty($id)) {
                if ($bookModel->updateBook($id, $title, $author, $publisher, $year, $category, $total, $image_path)) {
                    $message = "Cập nhật sách thành công!";
                } else {
                    $message = "Lỗi khi cập nhật!";
                }
            } else {
                if ($bookModel->addBook($title, $author, $publisher, $year, $category, $total, $image_path)) {
                     $message = "Thêm sách mới thành công!";
                } else {
                     $message = "Lỗi khi thêm sách!";
                }
            }
        }
        $books = $bookModel->getAllBooks();
        require_once './app/views/books/manage.php';
    }

    // 4. Xóa sách
    public function delete() {
        $this->checkStaff();
        if (isset($_GET['id'])) {
            $bookModel = new Book();
            $bookModel->deleteBook($_GET['id']);
            header("Location: index.php?url=book/manage");
        }
    }

    private function checkLogin() {
        if (!isset($_SESSION['user'])) {
            header("Location: index.php?url=auth/login");
            exit;
        }
    }

    private function checkStaff() {
        if (!isset($_SESSION['user']) || $_SESSION['user']['role'] == 'Student') {
            header("Location: index.php"); exit;
        }
    }
}
?>