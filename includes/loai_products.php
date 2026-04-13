<!-- LOẠI SẢN PHẨM DO NGƯỜI SỬ DỤNG QUY ĐỊNH VÀ ĐỎI TÊN FILE CHO DỄ BIẾT NHA -->
<!-- VÀ ĐỔI TÊN TRONG ĐÂY ĐỂ HIỂN THỊ NỮA NHA :))) -->
<?php
include 'includes/db_connect.php';

$sql = "SELECT * FROM products WHERE product_code LIKE '%Xe PKL%'";
$result = $conn->query($sql);
$products = $result->fetch_all(MYSQLI_ASSOC);
$conn->close();
?>

<section class="product-sessions container" id="type_one">
    <div class="section-header">
        <h2>Sản Phẩm Loại tự đặt tên</h2>
        <div class="line"></div>
    </div>
    <div class="product-grid">
        <?php foreach ($products as $p): ?>
            <div class="product-card" id="product-<?php echo $p['id']; ?>" data-product-id="<?php echo $p['id']; ?>"
                data-name="<?php echo htmlspecialchars($p['name']); ?>">

                <div class="product-img">
                    <a href="<?php echo $p['id'] > 0 ? 'product.php?id=' . $p['id'] : '#'; ?>">
                        <img src="<?php echo htmlspecialchars($p['image_path'] ?: 'images/product1.png'); ?>"
                            alt="<?php echo htmlspecialchars($p['name']); ?>" loading="lazy">
                    </a>
                    <?php if (!$is_admin): ?>
                        <div class="product-overlay">
                            <button class="btn-icon btn-cart-icon" title="Thêm vào giỏ" aria-label="Thêm vào giỏ hàng">
                                <i data-lucide="shopping-cart"></i>
                            </button>
                        </div>
                    <?php endif; ?>
                </div>

                <div class="product-info">
                    <p class="product-code"><?php echo htmlspecialchars($p['product_code']); ?></p>
                    <h3>
                        <a href="<?php echo $p['id'] > 0 ? 'product.php?id=' . $p['id'] : '#'; ?>"
                            style="color:inherit;text-decoration:none;"
                            onmouseover="this.style.color='var(--primary)'" onmouseout="this.style.color='inherit'">
                                <?php echo htmlspecialchars($p['name']); ?>
                        </a>
                    </h3>
                    <p class="product-meta">
                        <span><?php echo htmlspecialchars($p['brand']); ?></span> ·
                        <span><?php echo htmlspecialchars($p['specification']); ?></span>
                    </p>
                    <p class="price"><?php echo number_format($p['price'], 0, ',', '.'); ?>đ</p>

                    <div class="product-actions">
                        <?php if (!$is_admin): ?>
                            <button class="btn btn-cart" aria-label="Thêm vào giỏ hàng">
                                <i data-lucide="shopping-basket"></i> <span>Thêm vào giỏ</span>
                            </button>
                        <?php endif; ?>
                        <?php if ($is_admin): ?>
                            <button class="btn btn-contact btn-edit-product" data-product-id="<?php echo $p['id']; ?>" aria-label="Sửa sản phẩm">
                                <i data-lucide="edit-3"></i> <span>Sửa SP</span>
                            </button>
                        <?php else: ?>
                            <button class="btn btn-contact" id="btnOpenFeedbackCard" aria-label="Liên hệ">
                                <i data-lucide="message-circle"></i> <span>Liên hệ</span>
                            </button>
                        <?php endif; ?>
                    </div>
                </div>
            </div>
        <?php endforeach; ?>
    </div>
</section>

