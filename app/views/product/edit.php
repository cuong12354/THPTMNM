<?php include 'app/views/shares/header.php'; ?>

<link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.0/font/bootstrap-icons.css">

<div class="container py-5">
    <div class="row justify-content-center">
        <div class="col-12 col-lg-8">
            
            <div class="mb-3">
                <a href="/webbanhang/Product/list" class="btn btn-outline-secondary btn-sm d-inline-flex align-items-center">
                    <i class="bi bi-arrow-left me-1"></i> Quay lại danh sách
                </a>
            </div>

            <div class="card shadow-sm border-0 rounded-3 overflow-hidden">
                
                <div class="card-header bg-dark text-white p-3">
                    <h4 class="card-title m-0 fw-bold d-flex align-items-center">
                        <i class="bi bi-pencil-square me-2 text-warning"></i> Chỉnh sửa thông tin sản phẩm
                    </h4>
                </div>

                <div class="card-body p-4">
                    <?php if (!empty($errors)): ?>
                        <div class="alert alert-danger border-0 shadow-sm rounded-3">
                            <div class="fw-bold mb-1"><i class="bi bi-exclamation-triangle-fill me-2"></i>Có lỗi xảy ra:</div>
                            <ul class="mb-0 ps-3">
                                <?php foreach ($errors as $error): ?>
                                    <li><?php echo htmlspecialchars($error, ENT_QUOTES, 'UTF-8'); ?></li>
                                <?php endforeach; ?>
                            </ul>
                        </div>
                    <?php endif; ?>

                    <form method="POST" action="/webbanhang/Product/update" enctype="multipart/form-data" onsubmit="return validateForm();">
                        
                        <input type="hidden" name="id" value="<?php echo $product->id; ?>">

                        <div class="mb-3">
                            <label for="name" class="form-label fw-semibold text-secondary">Tên sản phẩm:</label>
                            <div class="input-group">
                                <span class="input-group-text bg-light text-muted"><i class="bi bi-tag"></i></span>
                                <input type="text" id="name" name="name" class="form-control" value="<?php echo htmlspecialchars($product->name, ENT_QUOTES, 'UTF-8'); ?>" required>
                            </div>
                        </div>

                        <div class="mb-3">
                            <label for="price" class="form-label fw-semibold text-secondary">Giá bán (VND):</label>
                            <div class="input-group">
                                <span class="input-group-text bg-light text-muted"><i class="bi bi-currency-dollar"></i></span>
                                <input type="number" id="price" name="price" class="form-control" step="0.01" value="<?php echo htmlspecialchars($product->price, ENT_QUOTES, 'UTF-8'); ?>" required>
                            </div>
                        </div>

                        <div class="mb-3">
                            <label for="category_id" class="form-label fw-semibold text-secondary">Danh mục:</label>
                            <div class="input-group">
                                <span class="input-group-text bg-light text-muted"><i class="bi bi-grid"></i></span>
                                <select id="category_id" name="category_id" class="form-select" required>
                                    <?php foreach ($categories as $category): ?>
                                        <option value="<?php echo $category->id; ?>" <?php echo $category->id == $product->category_id ? 'selected' : ''; ?>>
                                            <?php echo htmlspecialchars($category->name, ENT_QUOTES, 'UTF-8'); ?>
                                        </option>
                                    <?php endforeach; ?>
                                </select>
                            </div>
                        </div>

                        <div class="mb-3">
                            <label for="description" class="form-label fw-semibold text-secondary">Mô tả sản phẩm:</label>
                            <textarea id="description" name="description" class="form-control" rows="4" style="resize: none;" required><?php echo htmlspecialchars($product->description, ENT_QUOTES, 'UTF-8'); ?></textarea>
                        </div>

                        <div class="mb-4 bg-light p-3 rounded-3 border">
                            <label for="image" class="form-label fw-semibold text-secondary d-block">Hình ảnh sản phẩm:</label>
                            <input type="file" id="image" name="image" class="form-control mb-3">
                            
                            <input type="hidden" name="existing_image" value="<?php echo $product->image; ?>">
                            
                            <?php if ($product->image): ?>
                                <div class="d-flex align-items-center gap-3 bg-white p-2 rounded border style-preview-box">
                                    <div class="rounded overflow-hidden border" style="width: 80px; height: 80px;">
                                        <img src="/webbanhang/<?php echo $product->image; ?>" class="w-100 h-100" style="object-fit: cover;" alt="Current Image">
                                    </div>
                                    <div>
                                        <span class="badge bg-secondary mb-1">Ảnh hiện tại</span>
                                        <p class="small text-muted m-0 text-truncate" style="max-width: 250px;"><?php echo basename($product->image); ?></p>
                                    </div>
                                </div>
                            <?php else: ?>
                                <p class="small text-muted m-0"><i class="bi bi-image me-1"></i> Sản phẩm này hiện chưa có ảnh minh họa.</p>
                            <?php endif; ?>
                        </div>

                        <hr class="text-muted opacity-25">

                        <div class="d-flex gap-2 justify-content-end">
                            <a href="/webbanhang/Product/list" class="btn btn-light px-4 border">Hủy bỏ</a>
                            <button type="submit" class="btn btn-primary px-4 shadow-sm">
                                <i class="bi bi-save me-2"></i>Lưu thay đổi
                            </button>
                        </div>

                    </form>
                </div>

            </div>
        </div>
    </div>
</div>

<style>
    /* Bo góc mượt cho form-control theo chuẩn Bootstrap hiện đại */
    .form-control:focus, .form-select:focus {
        border-color: #86b7fe;
        box-shadow: 0 0 0 0.25rem rgba(13, 110, 253, 0.15);
    }
    .style-preview-box {
        max-width: fit-content;
    }
</style>

<?php include 'app/views/shares/footer.php'; ?>