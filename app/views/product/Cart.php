<?php include 'app/views/shares/header.php'; ?>

<style>
    .cart-page {
        max-width: 1100px;
        margin: 30px auto;
        padding: 0 15px;
    }

    .cart-title {
    background: #343a40;
    color: #fff;
    font-size: 26px;
    font-weight: 700;
    padding: 16px 22px;
    border-radius: 4px 4px 0 0;
    margin-bottom: 25px;
}

    .cart-card {
        background: #fff;
        border-radius: 14px;
        box-shadow: 0 4px 18px rgba(0, 0, 0, 0.08);
        padding: 22px;
        margin-bottom: 20px;
        display: flex;
        gap: 22px;
        align-items: center;
        border: 1px solid #eee;
    }

    .cart-img {
        width: 130px;
        height: 130px;
        object-fit: cover;
        border-radius: 12px;
        border: 1px solid #ddd;
        background: #f8f9fa;
    }

    .cart-info {
        flex: 1;
    }

    .cart-info h2 {
        font-size: 26px;
        font-weight: 700;
        margin-bottom: 12px;
        color: #111;
    }

    .cart-price {
        font-size: 17px;
        margin-bottom: 10px;
        color: #444;
    }

    .quantity-box {
        display: flex;
        align-items: center;
        gap: 12px;
        margin: 12px 0;
    }

    .quantity-box label {
        font-weight: 600;
        margin: 0;
    }

    .quantity-input {
        width: 110px;
        height: 42px;
        font-size: 17px;
        font-weight: 600;
        text-align: center;
        border-radius: 8px;
        border: 1px solid #ccc;
    }

    .item-total-text {
        font-size: 18px;
        font-weight: 700;
        color: #198754;
        margin-top: 10px;
    }

    .cart-summary {
        background: #f8f9fa;
        border-radius: 14px;
        padding: 22px;
        margin-top: 22px;
        border: 1px solid #e5e5e5;
        display: flex;
        justify-content: space-between;
        align-items: center;
        flex-wrap: wrap;
        gap: 15px;
    }

    .cart-total {
        font-size: 28px;
        font-weight: 800;
        color: #dc3545;
        margin: 0;
    }

    .cart-actions {
        display: flex;
        gap: 10px;
        flex-wrap: wrap;
    }

    .btn-cart {
        padding: 11px 20px;
        border-radius: 8px;
        font-weight: 600;
        text-decoration: none;
    }

    .empty-cart {
        background: #fff3cd;
        border: 1px solid #ffeeba;
        padding: 20px;
        border-radius: 12px;
        font-size: 18px;
    }

    @media (max-width: 768px) {
        .cart-card {
            flex-direction: column;
            align-items: flex-start;
        }

        .cart-img {
            width: 100%;
            height: 220px;
        }

        .cart-summary {
            align-items: flex-start;
            flex-direction: column;
        }

        .cart-total {
            font-size: 24px;
        }
    }
</style>

<div class="cart-page">
<h1 class="cart-title">🛒 Giỏ hàng</h1>

    <?php if (!empty($cart)): ?>

        <form id="cartForm" action="/webbanhang/Product/checkout" method="post">
            <?php 
            $total = 0;
            foreach ($cart as $id => $item): 
                $itemTotal = $item['price'] * $item['quantity'];
                $total += $itemTotal;
            ?>
                <div class="cart-card cart-item">
                    <?php if (!empty($item['image'])): ?>
                        <img src="/webbanhang/<?php echo $item['image']; ?>" 
                             alt="Product Image" 
                             class="cart-img">
                    <?php else: ?>
                        <div class="cart-img"></div>
                    <?php endif; ?>

                    <div class="cart-info">
                        <h2><?php echo htmlspecialchars($item['name'], ENT_QUOTES, 'UTF-8'); ?></h2>

                        <p class="cart-price">
                            Giá: 
                            <span class="price" data-price="<?php echo $item['price']; ?>">
                                <?php echo number_format($item['price'], 0, ',', '.'); ?>
                            </span> 
                            VND
                        </p>

                        <div class="quantity-box">
                            <label>Số lượng:</label>
                            <input 
                                type="number" 
                                name="quantities[<?php echo $id; ?>]" 
                                value="<?php echo htmlspecialchars($item['quantity'], ENT_QUOTES, 'UTF-8'); ?>" 
                                min="1" 
                                class="form-control quantity-input"
                            >
                        </div>

                        <p class="item-total-text">
                            Thành tiền: 
                            <span class="item-total">
                                <?php echo number_format($itemTotal, 0, ',', '.'); ?>
                            </span> 
                            VND
                        </p>
                    </div>
                </div>
            <?php endforeach; ?>

            <div class="cart-summary">
                <h3 class="cart-total">
                    Tổng tiền: 
                    <span id="cart-total">
                        <?php echo number_format($total, 0, ',', '.'); ?>
                    </span> 
                    VND
                </h3>

                <div class="cart-actions">
                    <a href="/webbanhang/Product" class="btn btn-secondary btn-cart">Tiếp tục mua sắm</a>
                    <button type="submit" class="btn btn-success btn-cart">Thanh toán</button>
                </div>
            </div>
        </form>

    <?php else: ?>

        <div class="empty-cart">
            Giỏ hàng của bạn đang trống.
        </div>

        <a href="/webbanhang/Product" class="btn btn-secondary btn-cart mt-3">Tiếp tục mua sắm</a>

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