<?php require_once './app/views/layouts/header.php'; ?>

<div class="main-layout">
    <?php require_once './app/views/layouts/sidebar.php'; ?>
    
    <main class="content">
        <h2>Quản Lý Sách</h2>
        <?php if(!empty($message)) echo "<p style='color:green; font-weight:bold;'>$message</p>"; ?>

        <div class="manage-container" style="display: flex; gap: 20px;">
            
            <div class="list-section" style="flex: 2; overflow-y: auto; max-height: 80vh;">
                <h3>Danh sách sách</h3>
                <table border="1" style="width:100%; border-collapse: collapse; font-size: 14px;">
                    <thead>
                        <tr style="background: #2c3e50; color: white;">
                            <th>ID</th>
                            <th>Tên sách</th>
                            <th>Tác giả</th>
                            <th>SL</th>
                            <th>Thao tác</th>
                        </tr>
                    </thead>
                    <tbody>
                        <?php foreach($books as $b): ?>
                        <tr onclick='fillForm(<?php echo json_encode($b); ?>)' style="cursor: pointer;">
                            <td><?php echo $b['book_id']; ?></td>
                            <td><?php echo $b['title']; ?></td>
                            <td><?php echo $b['author']; ?></td>
                            <td><?php echo $b['total_copies']; ?></td>
                            <td>
                                <a href="index.php?url=book/delete&id=<?php echo $b['book_id']; ?>" 
                                   onclick="event.stopPropagation(); return confirm('Xóa sách này?');" 
                                   style="color:red;">Xóa</a>
                            </td>
                        </tr>
                        <?php endforeach; ?>
                    </tbody>
                </table>
            </div>

            <div class="form-section" style="flex: 1; background: #fff; padding: 20px; border-radius: 8px; box-shadow: 0 0 10px rgba(0,0,0,0.1); height: fit-content;">
                <h3 id="form-title">Thêm Sách Mới</h3>
                
                <form action="index.php?url=book/manage" method="POST" enctype="multipart/form-data">
                    <input type="hidden" name="book_id" id="book_id" value="">
                    
                    <div class="form-group" style="margin-bottom: 10px;">
                        <label>Tên sách:</label>
                        <input type="text" name="title" id="title" required style="width: 100%; padding: 8px;">
                    </div>

                    <div class="form-group" style="margin-bottom: 10px;">
                        <label>Tác giả:</label>
                        <input type="text" name="author" id="author" required style="width: 100%; padding: 8px;">
                    </div>

                    <div class="form-group" style="margin-bottom: 10px;">
                        <label>Nhà xuất bản:</label>
                        <input type="text" name="publisher" id="publisher" required style="width: 100%; padding: 8px;">
                    </div>

                    <div class="form-group" style="margin-bottom: 10px;">
                        <label>Năm xuất bản:</label>
                        <input type="number" name="publication_year" id="publication_year" required style="width: 100%; padding: 8px;">
                    </div>

                    <div class="form-group" style="margin-bottom: 10px;">
                        <label>Thể loại:</label>
                        <input type="text" name="category" id="category" required style="width: 100%; padding: 8px;">
                    </div>

                    <div class="form-group" style="margin-bottom: 10px;">
                        <label>Tổng số bản:</label>
                        <input type="number" name="total_copies" id="total_copies" required style="width: 100%; padding: 8px;">
                    </div>

                    <div class="form-group" style="margin-bottom: 10px;">
                        <label>Ảnh bìa (Tự đổi tên thành Tên sách.png):</label>
                        <input type="file" name="book_cover" id="book_cover" accept="image/*">
                        <img id="preview_img" src="" style="width: 100px; display: none; margin-top: 5px;">
                    </div>

                    <div class="btn-group" style="display: flex; gap: 10px; margin-top: 20px;">
                        <button type="submit" id="submit-btn" style="flex: 1; padding: 10px; background: #27ae60; color: white; border: none; cursor: pointer;">Thêm Mới</button>
                        <button type="button" onclick="resetForm()" style="flex: 1; padding: 10px; background: #7f8c8d; color: white; border: none; cursor: pointer;">Làm mới</button>
                    </div>
                </form>
            </div>

        </div>
    </main>
</div>

<script>
  
    function fillForm(book) {
      
        document.getElementById('form-title').innerText = "Cập nhật sách: " + book.title;
        document.getElementById('submit-btn').innerText = "Lưu Cập Nhật";
        document.getElementById('submit-btn').style.background = "#e67e22"; 
        document.getElementById('book_id').value = book.book_id;
        document.getElementById('title').value = book.title;
        document.getElementById('author').value = book.author;
        document.getElementById('publisher').value = book.publisher;
        document.getElementById('publication_year').value = book.publication_year;
        document.getElementById('category').value = book.category;
        document.getElementById('total_copies').value = book.total_copies;

        if (book.book_cover_path) {
            document.getElementById('preview_img').src = "public/images/book_covers/" + book.book_cover_path;
            document.getElementById('preview_img').style.display = "block";
        } else {
            document.getElementById('preview_img').style.display = "none";
        }
    }

    // Hàm reset form về trạng thái thêm mới
    function resetForm() {
        document.getElementById('form-title').innerText = "Thêm Sách Mới";
        document.getElementById('submit-btn').innerText = "Thêm Mới";
        document.getElementById('submit-btn').style.background = "#27ae60";
        
        document.querySelector('form').reset();
        document.getElementById('book_id').value = ""; 
        document.getElementById('preview_img').style.display = "none";
    }
</script>

<?php require_once './app/views/layouts/footer.php'; ?>