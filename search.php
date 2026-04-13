<?php
session_start();
require_once __DIR__ . '/db.php';

$q = isset($_GET['q']) ? trim($_GET['q']) : "";

$is_logged = isset($_SESSION['user_id']);
$username = $is_logged ? htmlspecialchars($_SESSION['username']) : '';
$is_admin = $is_logged && $_SESSION['user_role'] === 'admin';

$products = [];
if ($q !== "") {
    $stmt = $pdo->prepare("SELECT * FROM products 
                            WHERE name LIKE :q1 
                               OR product_code LIKE :q2 
                               OR brand LIKE :q3 
                               OR specification LIKE :q4
                            ORDER BY created_at DESC");
    $stmt->execute([
        ':q1' => "%$q%",
        ':q2' => "%$q%",
        ':q3' => "%$q%",
        ':q4' => "%$q%"
    ]);
    $products = $stmt->fetchAll();
}
?>

<!doctype html>
<html lang="vi">
<head>
    <meta charset="utf-8" />
    <meta name="viewport" content="width=device-width, initial-scale=1" />
    <title>Tìm kiếm: <?php echo htmlspecialchars($q); ?> - Phạm Quốc Huy</title>
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Outfit:wght@300;400;600;700&display=swap" rel="stylesheet">
    <script src="https://unpkg.com/lucide@latest"></script>
    <link rel="stylesheet" href="assets/style.css" />
    <link rel="stylesheet" href="assets/css/auth.css" />
    <style>
        .search-page {
            padding: 60px 0;
            min-height: 60vh;
        }
        .search-info {
            margin-bottom: 40px;
            display: flex;
            align-items: center;
            justify-content: space-between;
            flex-wrap: wrap;
            gap: 20px;
        }
        .search-title h2 {
            font-size: 2rem;
            font-weight: 700;
        }
        .search-title span {
            color: var(--primary);
        }
        .results-count {
            background: rgba(14, 165, 233, 0.1);
            color: var(--primary);
            padding: 8px 16px;
            border-radius: 50px;
            font-weight: 600;
            font-size: 0.9rem;
        }
        .no-results {
            text-align: center;
            padding: 80px 20px;
            background: var(--white);
            border-radius: var(--radius);
            box-shadow: var(--shadow);
        }
        .no-results i {
            width: 64px;
            height: 64px;
            color: var(--gray);
            margin-bottom: 20px;
            opacity: 0.5;
        }
        .no-results h3 {
            font-size: 1.5rem;
            margin-bottom: 10px;
        }
        .no-results p {
            color: var(--gray);
            margin-bottom: 30px;
        }
    </style>
</head>
<body>
    <!-- ═══ HEADER ═══════════════════════════════════════════════ -->
    <?php include 'header.php'; ?>

    <main class="search-page">
        <div class="container">
            <!-- Search Info -->
            <div class="search-info">
                <div class="search-title">
                    <h2>Kết quả cho: <span>"<?php echo htmlspecialchars($q); ?>"</span></h2>
                </div>
                <?php if (!empty($products)): ?>
                    <div class="results-count">
                        <i data-lucide="layers" style="width:16px;height:16px;vertical-align:middle;margin-right:5px;"></i>
                        Tìm thấy <?php echo count($products); ?> sản phẩm
                    </div>
                <?php endif; ?>
            </div>

            <?php if (!empty($products)): ?>
                <!-- Results Grid -->
                <div class="product-grid">
                    <?php foreach ($products as $p): ?>
                        <div class="product-card" id="product-<?php echo $p['id']; ?>" data-product-id="<?php echo $p['id']; ?>"
                             data-name="<?php echo htmlspecialchars($p['name']); ?>">
                            <div class="product-img">
                                <a href="product.php?id=<?php echo $p['id']; ?>">
                                    <img src="<?php echo htmlspecialchars($p['image_path'] ?: 'images/product1.png'); ?>"
                                         alt="<?php echo htmlspecialchars($p['name']); ?>" 
                                         onerror="this.src='https://placehold.co/400x400/f1f5f9/94a3b8?text=SP'">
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
                                    <a href="product.php?id=<?php echo $p['id']; ?>" style="color:inherit;text-decoration:none;">
                                        <?php echo htmlspecialchars($p['name']); ?>
                                    </a>
                                </h3>
                                <p class="product-meta">
                                    <span><?php echo htmlspecialchars($p['brand'] ?: 'Thương hiệu'); ?></span> ·
                                    <span><?php echo htmlspecialchars($p['specification'] ?: 'Quy cách'); ?></span>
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
                                        <button class="btn btn-contact btnOpenFeedbackCard" aria-label="Liên hệ">
                                            <i data-lucide="message-circle"></i> <span>Liên hệ</span>
                                        </button>
                                    <?php endif; ?>
                                </div>
                            </div>
                        </div>
                    <?php endforeach; ?>
                </div>
            <?php else: ?>
                <!-- No Results -->
                <div class="no-results">
                    <i data-lucide="search-slash"></i>
                    <h3>Không tìm thấy sản phẩm</h3>
                    <p>Rất tiếc, chúng tôi không tìm thấy sản phẩm nào phù hợp với từ khóa "<?php echo htmlspecialchars($q); ?>".</p>
                    <a href="index.php" class="btn btn-primary" style="display:inline-flex;">
                        <i data-lucide="arrow-left"></i> Quay lại trang chủ
                    </a>
                </div>
            <?php endif; ?>
        </div>
    </main>

    <!-- ═══ FOOTER ═══════════════════════════════════════════════ -->
    <?php include 'footer.php'; ?>

    <!-- ═══ SCRIPTS ═════════════════════════════════════════════════════ -->
    <script src="assets/js/main.js"></script>
    <script>
        // Khởi tạo Lucide icons
        lucide.createIcons();

        // Xử lý mở modal feedback từ các thẻ sản phẩm
        document.querySelectorAll('.btnOpenFeedbackCard').forEach(btn => {
            btn.addEventListener('click', e => {
                e.preventDefault();
                const modal = document.getElementById('feedbackModalOverlay');
                if(modal) {
                    modal.classList.add('active');
                    document.body.style.overflow = 'hidden';
                }
            });
        });
    </script>
</body>
</html>

