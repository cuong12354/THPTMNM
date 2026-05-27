<?php include 'app/views/shares/header.php'; ?>

<style>
    .product-page {
        max-width: 1200px;
        margin: 30px auto;
        padding: 0 15px;
    }

    .page-header-custom {
        background: #343a40;
        color: #fff;
        padding: 18px 24px;
        border-radius: 6px 6px 0 0;
        margin-bottom: 22px;
        display: flex;
        justify-content: space-between;
        align-items: center;
        flex-wrap: wrap;
        gap: 12px;
    }

    .page-header-custom h1 {
        font-size: 28px;
        font-weight: 700;
        margin: 0;
    }

    .header-icon {
        color: #ffc107;
        margin-right: 8px;
    }

    .add-product-btn {
        font-weight: 600;
        border-radius: 8px;
        padding: 10px 16px;
    }

    .product-grid {
        display: grid;
        grid-template-columns: repeat(auto-fill, minmax(270px, 1fr));
        gap: 22px;
        padding: 0;
        list-style: none;
    }

    .product-card {
        background: #fff;
        border-radius: 14px;
        border: 1px solid #e5e5e5;
        box-shadow: 0 4px 18px rgba(0, 0, 0, 0.08);
        overflow: hidden;
        transition: 0.25s ease;
        display: flex;
        flex-direction: column;
    }

    .product-card:hover {
        transform: translateY(-4px);
        box-shadow: 0 8px 24px rgba(0, 0, 0, 0.13);
    }

    .product-image-box {
        width: 100%;
        height: 220px;
        background: #f8f9fa;
        border-bottom: 1px solid #eee;
        display: flex;
        justify-content: center;
        align-items: center;
        padding: 15px;
    }

    .product-image {
        max-width: 100%;
        max-height: 190px;
        object-fit: contain;
        border-radius: 10px;
    }

    .product-body {
        padding: 18px;
        flex: 1;
        display: flex;
        flex-direction: column;
    }

    .product-name {
        font-size: 22px;
        font-weight: 800;
        margin-bottom: 10px;
    }

    .product-name a {
        color: #212529;
        text-decoration: none;
    }

    .product-name a:hover {
        color: #0d6efd;
    }

    .product-description {
        color: #555;
        font-size: 15px;
        line-height: 1.5;
        min-height: 45px;
        margin-bottom: 12px;
    }

    .product-price {
        font-size: 20px;
        font-weight: 800;
        color: #dc3545;
        margin-bottom: 8px;
    }

    .product-category {
        font-size: 15px;
        color: #555;
        background: #f1f3f5;
        padding: 7px 10px;
        border-radius: 8px;
        display: inline-block;
        margin-bottom: 14px;
    }

    .product-count-box {
    background: #f8f9fa;
    border: 1px solid #e5e5e5;
    border-radius: 10px;
    padding: 14px 18px;
    margin-bottom: 22px;
    font-size: 18px;
    font-weight: 700;
    color: #343a40;
    box-shadow: 0 3px 12px rgba(0, 0, 0, 0.05);
}

    .product-count-box span {
    color: #dc3545;
    font-size: 22px;
    }

    .product-actions {
        display: flex;
        gap: 8px;
        flex-wrap: wrap;
        margin-top: auto;
    }

    .product-actions .btn {
        border-radius: 8px;
        font-weight: 600;
        padding: 8px 12px;
        font-size: 14px;
    }

    .btn-cart-custom {
        flex: 1;
    }

    .empty-product {
        background: #fff3cd;
        border: 1px solid #ffeeba;
        padding: 20px;
        border-radius: 12px;
        font-size: 18px;
    }

    @media (max-width: 768px) {
        .page-header-custom {
            align-items: flex-start;
            flex-direction: column;
        }

        .page-header-custom h1 {
            font-size: 24px;
        }

        .product-grid {
            grid-template-columns: 1fr;
        }
    }
</style>

<div class="product-page">

    <div class="page-header-custom">
        <h1><span class="header-icon">▣</span>Danh sách sản phẩm</h1>
        <a href="/webbanhang/Product/add" class="btn btn-success add-product-btn">
            + Thêm sản phẩm mới
        </a>
    </div>

    <div class="product-count-box">
    Tổng số sản phẩm hiện có: 
    <span><?php echo count($products); ?></span>
</div>

    <?php if (!empty($products)): ?>
        <ul class="product-grid">
            <?php foreach ($products as $product): ?>
                <li class="product-card">

                    <div class="product-image-box">
                        <?php if (!empty($product->image)): ?>
                            <img src="/webbanhang/<?php echo $product->image; ?>" 
                                 alt="Product Image" 
                                 class="product-image">
                        <?php else: ?>
                            <span>Không có ảnh</span>
                        <?php endif; ?>
                    </div>

                    <div class="product-body">
                        <h2 class="product-name">
                            <a href="/webbanhang/Product/show/<?php echo $product->id; ?>">
                                <?php echo htmlspecialchars($product->name, ENT_QUOTES, 'UTF-8'); ?>
                            </a>
                        </h2>

                        <p class="product-description">
                            <?php echo htmlspecialchars($product->description, ENT_QUOTES, 'UTF-8'); ?>
                        </p>

                        <p class="product-price">
                            <?php echo number_format($product->price, 0, ',', '.'); ?> VND
                        </p>

                        <p class="product-category">
                            Danh mục: 
                            <?php echo htmlspecialchars($product->category_name, ENT_QUOTES, 'UTF-8'); ?>
                        </p>

                       

                            <div class="product-actions">
                                <a href="/webbanhang/Product/edit/<?php echo $product->id; ?>" 
                                   class="btn btn-warning">
                                    Sửa
                                </a>

                                <a href="/webbanhang/Product/delete/<?php echo $product->id; ?>" 
                                   class="btn btn-danger" 
                                   onclick="return confirm('Bạn có chắc chắn muốn xóa sản phẩm này?');">
                                    Xóa
                                </a>

                                <a href="/webbanhang/Product/addToCart/<?php echo $product->id; ?>" 
                                    class="btn btn-primary btn-cart-custom">
                                        Thêm vào giỏ hàng
                                </a>
                            </div>
                    </div>

                </li>
            <?php endforeach; ?>
        </ul>
    <?php else: ?>
        <div class="empty-product">
            Chưa có sản phẩm nào.
        </div>
    <?php endif; ?>

</div>

<?php include 'app/views/shares/footer.php'; ?>