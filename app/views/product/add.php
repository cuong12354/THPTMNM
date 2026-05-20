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
                        <i class="bi bi-plus-circle-fill me-2 text-warning"></i> Thêm sản phẩm mới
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

                    <form method="POST" action="/webbanhang/Product/save" enctype="multipart/form-data" onsubmit="return validateForm();">
                        
                        <div class="mb-3">
                            <label for="name" class="form-label fw-semibold text-secondary">Tên sản phẩm:</label>
                            <div class="input-group">
                                <span class="input-group-text bg-light text-muted"><i class="bi bi-tag"></i></span>
                                <input type="text" id="name" name="name" class="form-control" placeholder="Nhập tên sản phẩm (VD: iPhone 15 Pro Max)" required>
                            </div>
                        </div>

                        <div class="mb-3">
                            <label for="price" class="form-label fw-semibold text-secondary">Giá bán (VND):</label>
                            <div class="input-group">
                                <span class="input-group-text bg-light text-muted"><i class="bi bi-currency-dollar"></i></span>
                                <input type="number" id="price" name="price" class="form-control" step="0.01" placeholder="Nhập giá bán sản phẩm" required>
                            </div>
                        </div>

                        <div class="mb-3">
                            <label for="category_id" class="form-label fw-semibold text-secondary">Danh mục:</label>
                            <div class="input-group">
                                <span class="input-group-text bg-light text-muted"><i class="bi bi-grid"></i></span>
                                <select id="category_id" name="category_id" class="form-select" required>
                                    <option value="" disabled selected>-- Chọn danh mục sản phẩm --</option>
                                    <?php foreach ($categories as $category): ?>
                                        <option value="<?php echo $category->id; ?>">
                                            <?php echo htmlspecialchars($category->name, ENT_QUOTES, 'UTF-8'); ?>
                                        </option>
                                    <?php endforeach; ?>
                                </select>
                            </div>
                        </div>

                        <div class="mb-3">
                            <label for="description" class="form-label fw-semibold text-secondary">Mô tả sản phẩm:</label>
                            <textarea id="description" name="description" class="form-control" rows="4" style="resize: none;" placeholder="Nhập mô tả chi tiết về đặc điểm, thông số của sản phẩm..." required></textarea>
                        </div>

                        <div class="mb-4 bg-light p-3 rounded-3 border">
                            <label for="image" class="form-label fw-semibold text-secondary"><i class="bi bi-image me-1"></i>Hình ảnh sản phẩm:</label>
                            <input type="file" id="image" name="image" class="form-control" accept="image/*" onchange="previewImage(event)">
                            <div class="form-text text-muted small mt-1">Hỗ trợ các định dạng file ảnh: .jpg, .jpeg, .png, .gif</div>
                            
                            <div id="image-preview-container" class="mt-3 d-none">
                                <div class="rounded overflow-hidden border bg-white p-1" style="width: 120px; height: 120px;">
                                    <img id="image-view" class="w-100 h-100" style="object-fit: cover;" alt="Xem trước ảnh">
                                </div>
                                <span class="badge bg-success mt-2">Ảnh đã chọn</span>
                            </div>
                        </div>

                        <hr class="text-muted opacity-25">

                        <div class="d-flex gap-2 justify-content-end">
                            <a href="/webbanhang/Product/list" class="btn btn-light px-4 border">Hủy bỏ</a>
                            <button type="submit" class="btn btn-success px-4 shadow-sm">
                                <i class="bi bi-plus-circle me-1"></i> Thêm sản phẩm
                            </button>
                        </div>

                    </form>
                </div>

            </div>
        </div>
    </div>
</div>

<script>
function previewImage(event) {
    const reader = new FileReader();
    reader.onload = function(){
        const output = document.getElementById('image-view');
        output.src = reader.result;
        
        const container = document.getElementById('image-preview-container');
        container.classList.remove('d-none');
    };
    if(event.target.files[0]){
        reader.readAsDataURL(event.target.files[0]);
    }
}
</script>

<style>
    /* Custom màu viền khi focus vào ô nhập liệu để đồng bộ với nút bấm */
    .form-control:focus, .form-select:focus {
        border-color: #198754;
        box-shadow: 0 0 0 0.25rem rgba(25, 135, 84, 0.15);
    }
</style>

<?php include 'app/views/shares/footer.php'; ?>