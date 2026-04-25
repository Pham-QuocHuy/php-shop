<?php
// index.php - Main page with full auth, cart, and product integration
session_start();
require_once __DIR__ . '/db.php';

$site_name = "Phạm Quốc Huy";
$is_logged = isset($_SESSION['user_id']);
$is_admin = $is_logged && $_SESSION['user_role'] === 'admin';
$username = $is_logged ? htmlspecialchars($_SESSION['username']) : '';

// Load products from database; fall back to demo data if DB is empty
$products = $pdo->query("SELECT * FROM products ORDER BY created_at DESC LIMIT 8")->fetchAll();
if (empty($products)) {
    // Demo placeholders until admin adds real products
    $products = [
        ['id' => 0, 'product_code' => 'DEMO01', 'name' => 'Smart Watch Pro', 'brand' => 'Apple', 'specification' => 'Cái', 'price' => 2500000, 'image_path' => 'images/product1.png'],
        ['id' => 0, 'product_code' => 'DEMO02', 'name' => 'Premium Headphones', 'brand' => 'Sony', 'specification' => 'Chiếc', 'price' => 1800000, 'image_path' => 'images/product2.png'],
        ['id' => 0, 'product_code' => 'DEMO03', 'name' => 'Ultra Slim Laptop', 'brand' => 'Dell', 'specification' => 'Cái', 'price' => 22000000, 'image_path' => 'images/product3.png'],
        ['id' => 0, 'product_code' => 'DEMO04', 'name' => 'Mechanical Keyboard', 'brand' => 'Keychron', 'specification' => 'Cái', 'price' => 1200000, 'image_path' => 'images/product4.png'],
        ['id' => 0, 'product_code' => 'DEMO05', 'name' => 'Smart Watch Pro', 'brand' => 'Samsung', 'specification' => 'Cái', 'price' => 3200000, 'image_path' => 'images/product1.png'],
        ['id' => 0, 'product_code' => 'DEMO06', 'name' => 'Gaming Headset', 'brand' => 'Razer', 'specification' => 'Chiếc', 'price' => 2100000, 'image_path' => 'images/product2.png'],
        ['id' => 0, 'product_code' => 'DEMO07', 'name' => 'Pro Laptop M3', 'brand' => 'Apple', 'specification' => 'Cái', 'price' => 35000000, 'image_path' => 'images/product3.png'],
        ['id' => 0, 'product_code' => 'DEMO08', 'name' => 'RGB Keyboard', 'brand' => 'Corsair', 'specification' => 'Cái', 'price' => 1800000, 'image_path' => 'images/product4.png'],
    ];
}
?>

<!doctype html>
<html lang="vi">

<head>
    <meta charset="utf-8" />
    <meta name="viewport" content="width=device-width, initial-scale=1" />
    <title><?php echo $site_name; ?> - CNTT-K22</title>
    <meta name="description" content="Website thương mại điện tử của Phạm Quốc Huy - CNTT K22">
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Outfit:wght@300;400;600;700&display=swap" rel="stylesheet">
    <script src="https://unpkg.com/lucide@latest"></script>
    <link rel="stylesheet" href="assets/style.css" />
    <link rel="stylesheet" href="assets/css/auth.css" />
    <!-- nhúng leaflet.js
    <link rel="stylesheet" href="https://unpkg.com/leaflet/dist/leaflet.css" />
    <script src="https://unpkg.com/leaflet/dist/leaflet.js"></script> -->
</head>

<body>
    <!-- ═══ HEADER ═════════════════════════════════════════════════════ -->
    <?php include 'header.php'; ?>


    <main>
        <!-- ═══ BANNER SLIDER ══════════════════════════════════════════ -->
        <?php include 'banner.php'; ?>
    
        <div class="sticky-side-track">
            <!-- ═══ SIDE BANNERS ════════════════════════════════════════════ -->
            <?php include 'includes/side_banners.php'; ?>

            <!-- ═══ PRODUCTS ═══════════════════════════════════════════════ -->
            <!-- ═══ SẢN PHẨM NỔI BẬT ═══════════════════════════════════════════════ -->
            <section class="product-sessions container" id="products">
                <div class="section-header">
                    <h2>Sản Phẩm Nổi Bật</h2>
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
                                        <button class="btn btn-contact btn-edit-product" data-product-id="<?php echo $p['id']; ?>"
                                            aria-label="Sửa sản phẩm">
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
            <!-- ═══ SẢN PHẨM BÁN CHẠY ═══════════════════════════════════════════════ -->
            <?php include './includes/top_products.php'; ?>
            <!-- ═══ SẢN PHẨM GIẢM GIÁ ═══════════════════════════════════════════════ -->
            <?php include './includes/discount_products.php'; ?>
            <!-- ═══ SẢN PHẨM LOẠI TỰ ĐẶT TÊN ═══════════════════════════════════════════════ -->
            <?php include './includes/loai_products.php'; ?>
            <!-- ═══ SẢN PHẨM LOẠI TỰ ĐẶT TÊN 2 ═══════════════════════════════════════════════ -->
            <?php include './includes/loaicopy_products.php'; ?>
        </div>

    </main>
    <!-- ═══ FOOTER  ═══════════════════════════════════════════════ -->
    <?php include 'footer.php'; ?>

    <!-- ═══ SCRIPTS ═════════════════════════════════════════════════════ -->
    <script src="assets/js/main.js"></script>
    <script>
        // Open feedback modal from any "Liên hệ" trigger on cards
        document.querySelectorAll('#btnOpenFeedbackCard, #btnOpenFeedbackBanner').forEach(btn => {
            btn.addEventListener('click', e => {
                e.preventDefault();
                document.getElementById('feedbackModalOverlay').classList.add('active');
                document.body.style.overflow = 'hidden';
            });
        });
    </script>
</body>

</html>