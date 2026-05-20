<?php include 'app/views/shares/header.php'; ?>

<link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.0/font/bootstrap-icons.css">

<div class="container py-4">
    <div class="d-flex justify-content-between align-items-center mb-4 pb-2 border-bottom">
        <h2 class="fw-bold text-dark m-0">
            <i class="bi bi-box-seam me-2 text-primary"></i>Danh sách sản phẩm
        </h2>
        <a href="/webbanhang/Product/add" class="btn btn-success shadow-sm d-flex align-items-center">
            <i class="bi bi-plus-circle me-2"></i> Thêm sản phẩm mới
        </a>
    </div>

    <div class="row row-cols-1 row-cols-sm-2 row-cols-md-3 row-cols-lg-4 g-4">
        <?php if (!empty($products)): ?>
            <?php foreach ($products as $product): ?>
                <div class="col">
                    <div class="card h-100 shadow-sm border-0 rounded-3 overflow-hidden position-relative product-card">
                        
                        <div class="bg-light d-flex align-items-center justify-content-center border-bottom" style="height: 200px; overflow: hidden;">
                            <?php if ($product->image): ?>
                                <img src="/webbanhang/<?php echo $product->image; ?>" 
                                     class="w-100 h-100" 
                                     style="object-fit: cover;" 
                                     alt="<?php echo htmlspecialchars($product->name, ENT_QUOTES, 'UTF-8'); ?>">
                            <?php else: ?>
                                <div class="text-center text-muted">
                                    <i class="bi bi-image display-6"></i>
                                    <p class="small m-0">Chưa có ảnh</p>
                                </div>
                            <?php endif; ?>
                        </div>

                        <?php if (!empty($product->category_name)): ?>
                            <span class="position-absolute top-0 end-0 bg-dark text-white px-2 py-1 m-2 rounded-2 small opacity-75 fw-medium">
                                <?php echo htmlspecialchars($product->category_name, ENT_QUOTES, 'UTF-8'); ?>
                            </span>
                        <?php endif; ?>

                        <div class="card-body d-flex flex-column p-3">
                            <h5 class="card-title fw-bold text-truncate mb-2" title="<?php echo htmlspecialchars($product->name, ENT_QUOTES, 'UTF-8'); ?>">
                                <a href="/webbanhang/Product/show/<?php echo $product->id; ?>" class="text-decoration-none text-dark hover-title">
                                    <?php echo htmlspecialchars($product->name, ENT_QUOTES, 'UTF-8'); ?>
                                </a>
                            </h5>
                            
                            <p class="card-text text-muted small mb-3 description-text">
                                <?php echo htmlspecialchars($product->description, ENT_QUOTES, 'UTF-8'); ?>
                            </p>
                            
                            <div class="mt-auto mb-3">
                                <span class="text-danger fw-bold fs-5">
                                    <?php echo is_numeric($product->price) ? number_format($product->price, 0, ',', '.') : htmlspecialchars($product->price, ENT_QUOTES, 'UTF-8'); ?> VND
                                </span>
                            </div>

                            <div class="row g-2">
                                <div class="col-6">
                                    <a href="/webbanhang/Product/edit/<?php echo $product->id; ?>" class="btn btn-warning btn-sm text-white w-100 d-flex align-items-center justify-content-center">
                                        <i class="bi bi-pencil-square me-1"></i> Sửa
                                    </a>
                                </div>
                                <div class="col-6">
                                    <a href="/webbanhang/Product/delete/<?php echo $product->id; ?>" 
                                       class="btn btn-outline-danger btn-sm w-100 d-flex align-items-center justify-content-center" 
                                       onclick="return confirm('Bạn có chắc chắn muốn xóa sản phẩm này?');">
                                        <i class="bi bi-trash me-1"></i> Xóa
                                    </a>
                                </div>
                            </div>
                        </div>

                    </div>
                </div>
            <?php endforeach; ?>
        <?php else: ?>
            <div class="col-12 text-center py-5">
                <i class="bi bi-box text-muted display-3"></i>
                <p class="text-muted mt-2 fs-5">Không có sản phẩm nào trong danh sách.</p>
            </div>
        <?php endif; ?>
    </div>
</div>

<style>
    .product-card {
        transition: transform 0.2s ease-in-out, box-shadow 0.2s ease-in-out;
    }
    /* Hiệu ứng nổi lên khi di chuột vào sản phẩm */
    .product-card:hover {
        transform: translateY(-5px);
        box-shadow: 0 .5rem 1rem rgba(0,0,0,.15) !important;
    }
    /* Đổi màu tiêu đề khi hover */
    .hover-title:hover {
        color: #0d6efd !important;
    }
    /* Giới hạn mô tả sản phẩm trong đúng 2 dòng để các ô card luôn cao bằng nhau */
    .description-text {
        height: 38px;
        display: -webkit-box;
        -webkit-line-clamp: 2;
        -webkit-box-orient: vertical;
        overflow: hidden;
        text-overflow: ellipsis;
    }
</style>

<?php include 'app/views/shares/footer.php'; ?>