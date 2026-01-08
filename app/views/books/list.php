<?php require_once './app/views/layouts/header.php'; ?>

<div class="main-layout">
    <?php require_once './app/views/layouts/sidebar.php'; ?>
    
    <main class="content">
        <h2 style="margin-bottom: 20px;">Danh sách sách trong thư viện</h2>
        
        <div class="search-bar" style="margin-bottom: 20px;">
            <form action="index.php" method="GET" style="display: flex; gap: 10px; max-width: 500px;">
                <input type="hidden" name="url" value="book/list">
                
                <input type="text" name="keyword" 
                       value="<?php echo isset($keyword) ? htmlspecialchars($keyword) : ''; ?>" 
                       placeholder="Nhập tên sách hoặc tác giả..." 
                       style="flex: 1; padding: 10px; border: 1px solid #ddd; border-radius: 4px;">
                
                <button type="submit" style="padding: 10px 20px; background: #3498db; color: white; border: none; border-radius: 4px; cursor: pointer;">
                    <i class="fa fa-search"></i> Tìm kiếm
                </button>
                
                <?php if(!empty($keyword)): ?>
                    <a href="index.php?url=book/list" style="padding: 10px; color: #e74c3c; text-decoration: none; border: 1px solid #ddd; border-radius: 4px; background: white;">Xóa lọc</a>
                <?php endif; ?>
            </form>
        </div>
        <div class="book-grid">
            <?php if(empty($books)): ?>
                <p>Không tìm thấy cuốn sách nào phù hợp.</p>
            <?php else: ?>
                <?php foreach($books as $book): ?>
                <div class="book-card" onclick="location.href='index.php?url=book/detail&id=<?php echo $book['book_id']; ?>'">
                    <img src="<?php echo !empty($book['book_cover_path']) ? 'public/images/book_covers/' . $book['book_cover_path'] : 'https://via.placeholder.com/150'; ?>" alt="Bìa sách">
                    <h3><?php echo $book['title']; ?></h3>
                    <p>Tác giả: <?php echo $book['author']; ?></p>
                    <p>Còn lại: <strong><?php echo $book['available_copies']; ?></strong></p>
                </div>
                <?php endforeach; ?>
            <?php endif; ?>
        </div>

        <?php if($total_pages > 1): ?>
        <div class="pagination">
            
            <?php 
                $search_param = !empty($keyword) ? "&keyword=" . urlencode($keyword) : "";
            ?>

            <?php if($page > 1): ?>
                <a href="index.php?url=book/list&page=<?php echo ($page - 1) . $search_param; ?>">&laquo; Trước</a>
            <?php endif; ?>

            <?php for($i = 1; $i <= $total_pages; $i++): ?>
                <a href="index.php?url=book/list&page=<?php echo $i . $search_param; ?>" 
                   class="<?php echo ($i == $page) ? 'active' : ''; ?>">
                   <?php echo $i; ?>
                </a>
            <?php endfor; ?>

            <?php if($page < $total_pages): ?>
                <a href="index.php?url=book/list&page=<?php echo ($page + 1) . $search_param; ?>">Sau &raquo;</a>
            <?php endif; ?>
            
        </div>
        <?php endif; ?>

    </main>
</div>

<?php require_once './app/views/layouts/footer.php'; ?>