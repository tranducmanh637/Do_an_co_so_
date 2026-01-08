<?php require_once './app/views/layouts/header.php'; ?>

<div class="main-layout">
    <?php require_once './app/views/layouts/sidebar.php'; ?>
    
    <main class="content">
        <a href="index.php?url=book/list" class="back-btn">&larr; Quay lại</a>
        
        <div class="book-detail-container">
            <div class="detail-img">
                 <img src="<?php 
                    $imgSrc = !empty($book['book_cover_path']) 
                              ? 'public/images/book_covers/' . $book['book_cover_path'] 
                              : 'https://via.placeholder.com/150'; 
                    echo $imgSrc; 
                ?>" alt="Bìa sách">
            </div>

            <div class="detail-info">
                <h1><?php echo $book['title']; ?></h1>
                <p><strong>Tác giả:</strong> <?php echo $book['author']; ?></p>
                <p><strong>NXB:</strong> <?php echo $book['publisher']; ?> (<?php echo $book['publication_year']; ?>)</p>
                <p><strong>Thể loại:</strong> <?php echo $book['category']; ?></p>
                <p><strong>ISBN:</strong> <?php echo $book['isbn']; ?></p>
                
                <p class="status">Trạng thái: 
                    <?php if($book['available_copies'] > 0): ?>
                        <span class="instock">Còn hàng (<?php echo $book['available_copies']; ?>)</span>
                    <?php else: ?>
                        <span class="outstock">Hết hàng</span>
                    <?php endif; ?>
                </p>

                <div class="action-buttons" style="margin-top: 20px;">
                    
                    <?php if($book['available_copies'] > 0): ?>
                        <form action="index.php?url=borrow/add" method="POST">
                            <input type="hidden" name="book_id" value="<?php echo $book['book_id']; ?>">
                            
                            <?php if(isset($_SESSION['user'])): ?>
                                <button type="submit" class="borrow-btn" style="background: #27ae60;" 
                                        onclick="return confirm('Bạn có chắc muốn mượn sách này trong 14 ngày?');">
                                    <i class="fa fa-check"></i> Xác nhận mượn
                                </button>
                            <?php else: ?>
                                <a href="index.php?url=auth/login" class="borrow-btn" 
                                   style="background:#95a5a6; text-decoration:none; display:inline-block;">
                                   Đăng nhập để mượn
                                </a>
                            <?php endif; ?>
                        </form>

                    <?php else: ?>
                        <form action="index.php?url=borrow/reserve" method="POST">
                            <input type="hidden" name="book_id" value="<?php echo $book['book_id']; ?>">
                            
                            <?php if(isset($_SESSION['user'])): ?>
                                <button type="submit" class="borrow-btn" style="background: #e67e22;" 
                                        onclick="return confirm('Sách này đang hết. Bạn có muốn đặt trước để nhận thông báo khi có sách không?');">
                                    <i class="fa fa-clock"></i> Đặt trước ngay
                                </button>
                            <?php else: ?>
                                <a href="index.php?url=auth/login" class="borrow-btn" 
                                   style="background:#95a5a6; text-decoration:none; display:inline-block;">
                                   Đăng nhập để đặt trước
                                </a>
                            <?php endif; ?>
                        </form>
                        
                        <p style="color: #e74c3c; margin-top: 10px; font-size: 0.9em; font-style: italic;">
                            <i class="fa fa-info-circle"></i> Sách tạm hết, vui lòng đặt trước để nhận thông báo khi có người trả sách.
                        </p>

                    <?php endif; ?> 
                </div>

            </div>
        </div>
    </main>
</div>

<?php require_once './app/views/layouts/footer.php'; ?>