<?php include 'app/views/shares/header.php'; ?>

<style>
    .checkout-page {
        max-width: 1150px;
        margin: 30px auto;
        padding: 0 15px;
    }

    .checkout-title {
    background: #343a40;
    color: #fff;
    font-size: 26px;
    font-weight: 700;
    padding: 16px 22px;
    border-radius: 4px 4px 0 0;
    margin-bottom: 25px;
}

    .checkout-layout {
        display: grid;
        grid-template-columns: 1.3fr 0.8fr;
        gap: 25px;
    }

    .checkout-box {
        background: #fff;
        border-radius: 14px;
        box-shadow: 0 4px 18px rgba(0, 0, 0, 0.08);
        padding: 24px;
        border: 1px solid #eee;
    }

    .checkout-box h3 {
        font-size: 24px;
        font-weight: 700;
        margin-bottom: 20px;
        color: #111;
    }

    .checkout-table {
        width: 100%;
        border-collapse: collapse;
    }

    .checkout-table th {
        background: #f1f3f5;
        padding: 13px;
        font-size: 15px;
        text-align: center;
        border: 1px solid #dee2e6;
    }

    .checkout-table td {
        padding: 13px;
        vertical-align: middle;
        text-align: center;
        border: 1px solid #dee2e6;
    }

    .checkout-img {
        width: 75px;
        height: 75px;
        object-fit: cover;
        border-radius: 10px;
        border: 1px solid #ddd;
    }

    .product-name {
        font-weight: 700;
        text-align: left;
    }

    .quantity-input {
        width: 90px;
        margin: auto;
        text-align: center;
        font-weight: 700;
        border-radius: 8px;
    }

    .total-box {
        background: #f8f9fa;
        border-radius: 12px;
        padding: 18px;
        margin-top: 20px;
        border: 1px solid #e5e5e5;
    }

    .total-box h3 {
        margin: 0;
        color: #dc3545;
        font-size: 26px;
        font-weight: 800;
    }

    .form-group {
        margin-bottom: 16px;
    }

    .form-group label {
        font-weight: 600;
        margin-bottom: 6px;
    }

    .form-control {
        border-radius: 8px;
        min-height: 42px;
    }

    textarea.form-control {
        min-height: 100px;
    }

    .checkout-actions {
        display: flex;
        gap: 10px;
        flex-wrap: wrap;
        margin-top: 18px;
    }

    .btn-checkout {
        padding: 11px 20px;
        border-radius: 8px;
        font-weight: 600;
    }

    .empty-cart {
        background: #fff3cd;
        border: 1px solid #ffeeba;
        padding: 20px;
        border-radius: 12px;
        font-size: 18px;
    }

    @media (max-width: 900px) {
        .checkout-layout {
            grid-template-columns: 1fr;
        }

        .checkout-table {
            font-size: 14px;
        }

        .checkout-img {
            width: 60px;
            height: 60px;
        }
    }
</style>

<div class="checkout-page">
    <h1 class="checkout-title">Thanh toán</h1>

    <?php
    $cart = isset($_SESSION['cart']) ? $_SESSION['cart'] : [];
    $total = 0;
    ?>

    <?php if (!empty($cart)): ?>

        <form method="POST" action="/webbanhang/Product/processCheckout">
            <div class="checkout-layout">

                <div class="checkout-box">
                    <h3>Thông tin đơn hàng</h3>

                    <table class="checkout-table">
                        <thead>
                            <tr>
                                <th>Sản phẩm</th>
                                <th>Ảnh</th>
                                <th>Giá</th>
                                <th>Số lượng</th>
                                <th>Thành tiền</th>
                            </tr>
                        </thead>

                        <tbody>
                            <?php foreach ($cart as $id => $item): ?>
                                <?php
                                $itemTotal = $item['price'] * $item['quantity'];
                                $total += $itemTotal;
                                ?>

                                <tr class="cart-item">
                                    <td class="product-name">
                                        <?php echo htmlspecialchars($item['name'], ENT_QUOTES, 'UTF-8'); ?>
                                    </td>

                                    <td>
                                        <?php if (!empty($item['image'])): ?>
                                            <img src="/webbanhang/<?php echo $item['image']; ?>" 
                                                 alt="Product Image" 
                                                 class="checkout-img">
                                        <?php endif; ?>
                                    </td>

                                    <td>
                                        <span class="price" data-price="<?php echo $item['price']; ?>">
                                            <?php echo number_format($item['price'], 0, ',', '.'); ?>
                                        </span>
                                        VND
                                    </td>

                                    <td>
                                        <input 
                                            type="number" 
                                            name="quantities[<?php echo $id; ?>]" 
                                            value="<?php echo htmlspecialchars($item['quantity'], ENT_QUOTES, 'UTF-8'); ?>" 
                                            min="1" 
                                            class="form-control quantity-input"
                                        >
                                    </td>

                                    <td>
                                        <strong>
                                            <span class="item-total">
                                                <?php echo number_format($itemTotal, 0, ',', '.'); ?>
                                            </span>
                                            VND
                                        </strong>
                                    </td>
                                </tr>
                            <?php endforeach; ?>
                        </tbody>
                    </table>

                    <div class="total-box">
                        <h3>
                            Tổng tiền: 
                            <span id="cart-total">
                                <?php echo number_format($total, 0, ',', '.'); ?>
                            </span>
                            VND
                        </h3>
                    </div>
                </div>

                <div class="checkout-box">
                    <h3>Thông tin khách hàng</h3>

                    <div class="form-group">
                        <label for="name">Họ tên:</label>
                        <input type="text" id="name" name="name" class="form-control" required>
                    </div>

                    <div class="form-group">
                        <label for="phone">Số điện thoại:</label>
                        <input type="text" id="phone" name="phone" class="form-control" required>
                    </div>

                    <div class="form-group">
                        <label for="address">Địa chỉ:</label>
                        <textarea id="address" name="address" class="form-control" required></textarea>
                    </div>

                    <div class="checkout-actions">
                        <button type="submit" class="btn btn-primary btn-checkout">Xác nhận thanh toán</button>
                        <a href="/webbanhang/Product/cart" class="btn btn-secondary btn-checkout">Quay lại giỏ hàng</a>
                    </div>
                </div>

            </div>
        </form>

    <?php else: ?>

        <div class="empty-cart">
            Giỏ hàng của bạn đang trống.
        </div>

        <a href="/webbanhang/Product" class="btn btn-secondary btn-checkout mt-3">Tiếp tục mua sắm</a>

    <?php endif; ?>
</div>

<script>
function formatMoney(number) {
    return Number(number).toLocaleString('vi-VN');
}

function updateCartTotal() {
    let total = 0;

    document.querySelectorAll('.cart-item').forEach(function(item) {
        let price = Number(item.querySelector('.price').dataset.price);
        let quantityInput = item.querySelector('.quantity-input');
        let quantity = Number(quantityInput.value);

        if (quantity < 1 || isNaN(quantity)) {
            quantity = 1;
            quantityInput.value = 1;
        }

        let itemTotal = price * quantity;
        total += itemTotal;

        item.querySelector('.item-total').textContent = formatMoney(itemTotal);
    });

    document.getElementById('cart-total').textContent = formatMoney(total);
}

document.querySelectorAll('.quantity-input').forEach(function(input) {
    input.addEventListener('input', updateCartTotal);
    input.addEventListener('change', updateCartTotal);
});
</script>

<?php include 'app/views/shares/footer.php'; ?>