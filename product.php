<?php
// product.php - Trang chi tiết sản phẩm
session_start();
require_once __DIR__ . '/db.php';

$id = intval($_GET['id'] ?? 0);
if (!$id) {
    header('Location: index.php');
    exit;
}

$stmt = $pdo->prepare("SELECT * FROM products WHERE id = ?");
$stmt->execute([$id]);
$p = $stmt->fetch();

if (!$p) {
    header('Location: index.php');
    exit;
}

$is_logged = isset($_SESSION['user_id']);
$is_admin = $is_logged && $_SESSION['user_role'] === 'admin';
$username = $is_logged ? htmlspecialchars($_SESSION['username']) : '';

// Gợi ý sản phẩm liên quan (cùng brand, trừ SP hiện tại)
$related = $pdo->prepare("SELECT * FROM products WHERE brand = ? AND id != ? LIMIT 4");
$related->execute([$p['brand'], $id]);
$related_products = $related->fetchAll();
?>
<!doctype html>
<html lang="vi">

<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title><?php echo htmlspecialchars($p['name']); ?> - Phạm Quốc Huy</title>
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Outfit:wght@300;400;600;700&display=swap" rel="stylesheet">
    <script src="https://unpkg.com/lucide@latest"></script>
    <link rel="stylesheet" href="assets/style.css">
    <link rel="stylesheet" href="assets/css/auth.css">
    <style>
        /* ── Breadcrumb ── */
        .breadcrumb {
            padding: 16px 0;
            font-size: 0.88rem;
            color: var(--gray);
            display: flex;
            align-items: center;
            gap: 8px;
        }

        .breadcrumb a {
            color: var(--primary);
        }

        .breadcrumb a:hover {
            text-decoration: underline;
        }

        .breadcrumb span {
            color: var(--gray);
        }

        /* ── Product Detail Layout ── */
        .product-detail {
            display: grid;
            grid-template-columns: 1fr 1fr;
            gap: 60px;
            padding: 40px 0 80px;
            align-items: start;
        }

        @media (max-width: 768px) {
            .product-detail {
                grid-template-columns: 1fr;
                gap: 30px;
            }
        }

        /* ── Image side ── */
        .detail-img-wrap {
            position: sticky;
            top: 100px;
        }

        .detail-img-main {
            width: 100%;
            aspect-ratio: 1/1;
            object-fit: cover;
            border-radius: 20px;
            background: #f1f5f9;
            box-shadow: var(--shadow-lg);
        }

        /* ── Info side ── */
        .detail-info {
            display: flex;
            flex-direction: column;
            gap: 20px;
        }

        .detail-code {
            font-size: 0.82rem;
            font-weight: 600;
            color: var(--gray);
            background: #f1f5f9;
            padding: 4px 12px;
            border-radius: 20px;
            display: inline-block;
            letter-spacing: 0.5px;
        }

        .detail-name {
            font-size: 2rem;
            font-weight: 700;
            line-height: 1.2;
            color: var(--dark);
        }

        .detail-meta {
            display: flex;
            gap: 20px;
            flex-wrap: wrap;
        }

        .detail-meta-item {
            display: flex;
            flex-direction: column;
            gap: 4px;
        }

        .detail-meta-item .label {
            font-size: 0.75rem;
            font-weight: 600;
            color: var(--gray);
            text-transform: uppercase;
            letter-spacing: 0.5px;
        }

        .detail-meta-item .value {
            font-size: 0.95rem;
            font-weight: 600;
            color: var(--dark);
        }

        .detail-price {
            font-size: 2.5rem;
            font-weight: 700;
            color: var(--primary);
            border-top: 1px solid #f1f5f9;
            border-bottom: 1px solid #f1f5f9;
            padding: 20px 0;
        }

        .detail-description {
            line-height: 1.8;
            color: #475569;
            font-size: 0.95rem;
        }

        .detail-description h4 {
            font-size: 1rem;
            font-weight: 700;
            color: var(--dark);
            margin-bottom: 10px;
        }

        .detail-actions {
            display: flex;
            gap: 14px;
            flex-wrap: wrap;
        }

        .detail-actions .btn {
            flex: 1;
            min-width: 160px;
            padding: 16px 24px;
            font-size: 1rem;
            border-radius: 12px;
        }

        .btn-add-cart-detail {
            background: var(--primary);
            color: #fff;
            border: none;
        }

        .btn-add-cart-detail:hover {
            background: var(--primary-hover);
        }

        .btn-feedback-detail {
            background: rgba(16, 185, 129, 0.1);
            color: var(--accent);
            border: 1.5px solid var(--accent);
            cursor: pointer;
            font-family: 'Outfit', sans-serif;
            font-weight: 600;
        }

        .btn-feedback-detail:hover {
            background: var(--accent);
            color: #fff;
        }

        /* ── Related Products ── */
        .related-section {
            padding: 60px 0;
            border-top: 1px solid #e2e8f0;
        }

        .related-section h2 {
            font-size: 1.5rem;
            margin-bottom: 30px;
        }

        /* ── No image placeholder ── */
        .img-placeholder {
            width: 100%;
            aspect-ratio: 1/1;
            background: linear-gradient(135deg, #f1f5f9 0%, #e2e8f0 100%);
            border-radius: 20px;
            display: flex;
            align-items: center;
            justify-content: center;
            color: var(--gray);
        }
    </style>
</head>

<body>

    <!-- ═══ HEADER ══════════════════════════════════ -->
    <?php include 'header.php'; ?>

    <!-- ═══ MAIN ═════════════════════════════════════ -->
    <main>
        <div class="sticky-side-track">
            <!-- ═══ SIDE BANNERS ════════════════════════════════════════════ -->
            <?php include 'includes/side_banners.php'; ?>

            <div class="container">

                <!-- Breadcrumb -->
                <nav class="breadcrumb">
                    <a href="index.php"><i data-lucide="home" style="width:14px;height:14px;"></i> Trang chủ</a>
                    <i data-lucide="chevron-right" style="width:14px;height:14px;"></i>
                    <a href="index.php#products">Sản phẩm</a>
                    <i data-lucide="chevron-right" style="width:14px;height:14px;"></i>
                    <span><?php echo htmlspecialchars($p['name']); ?></span>
                </nav>

                <!-- Product Detail -->
                <div class="product-detail">

                    <!-- ── Ảnh ── -->
                    <div class="detail-img-wrap">
                        <?php if ($p['image_path']): ?>
                            <img class="detail-img-main" src="<?php echo htmlspecialchars($p['image_path']); ?>"
                                alt="<?php echo htmlspecialchars($p['name']); ?>"
                                onerror="this.style.display='none';this.nextElementSibling.style.display='flex';">
                            <div class="img-placeholder" style="display:none;">
                                <i data-lucide="image" style="width:64px;height:64px;opacity:0.3;"></i>
                            </div>
                        <?php else: ?>
                            <div class="img-placeholder">
                                <i data-lucide="image" style="width:64px;height:64px;opacity:0.3;"></i>
                            </div>
                        <?php endif; ?>
                    </div>

                    <!-- ── Thông tin ── -->
                    <div class="detail-info">

                        <!-- Mã sản phẩm -->
                        <div>
                            <span class="detail-code">
                                <i data-lucide="tag" style="width:12px;height:12px;display:inline;"></i>
                                <?php echo htmlspecialchars($p['product_code']); ?>
                            </span>
                        </div>

                        <!-- Tên -->
                        <h1 class="detail-name"><?php echo htmlspecialchars($p['name']); ?></h1>

                        <!-- Hãng & Quy cách -->
                        <div class="detail-meta">
                            <?php if ($p['brand']): ?>
                                <div class="detail-meta-item">
                                    <span class="label">Thương hiệu</span>
                                    <span class="value"><?php echo htmlspecialchars($p['brand']); ?></span>
                                </div>
                            <?php endif; ?>
                            <?php if ($p['specification']): ?>
                                <div class="detail-meta-item">
                                    <span class="label">Quy cách</span>
                                    <span class="value"><?php echo htmlspecialchars($p['specification']); ?></span>
                                </div>
                            <?php endif; ?>
                            <div class="detail-meta-item">
                                <span class="label">Trạng thái</span>
                                <span class="value" style="color:var(--accent);">✓ Còn hàng</span>
                            </div>
                        </div>

                        <!-- Giá -->
                        <div class="detail-price">
                            <?php echo number_format($p['price'], 0, ',', '.'); ?>đ
                        </div>

                        <!-- Mô tả -->
                        <div class="detail-description">
                            <h4><i data-lucide="file-text"
                                    style="width:16px;height:16px;display:inline;vertical-align:middle;margin-right:6px;"></i>Mô
                                tả sản phẩm</h4>
                            <?php if (!empty($p['description'])): ?>
                                <p><?php echo nl2br(htmlspecialchars($p['description'])); ?></p>
                            <?php else: ?>
                                <p style="color:var(--gray);font-style:italic;">Chưa có mô tả cho sản phẩm này.</p>
                            <?php endif; ?>
                        </div>

                        <!-- Nút hành động -->
                        <div class="detail-actions">
                            <?php if (!$is_admin): ?>
                                <?php if ($is_logged): ?>
                                    <button class="btn btn-add-cart-detail" data-product-id="<?php echo $p['id']; ?>"
                                        id="btnDetailAddCart">
                                        <i data-lucide="shopping-cart"></i> Thêm vào giỏ hàng
                                    </button>
                                <?php else: ?>
                                    <button class="btn btn-add-cart-detail" id="btnOpenAuth">
                                        <i data-lucide="log-in"></i> Đăng nhập để mua hàng
                                    </button>
                                <?php endif; ?>
                            <?php endif; ?>

                            <?php if ($is_admin): ?>
                                <button class="btn btn-feedback-detail btn-edit-product" data-product-id="<?php echo $p['id']; ?>">
                                    <i data-lucide="edit-3"></i> Chỉnh sửa sản phẩm
                                </button>
                            <?php else: ?>
                                <button class="btn btn-feedback-detail" id="btnOpenFeedback2">
                                    <i data-lucide="message-circle"></i> Liên hệ tư vấn
                                </button>
                            <?php endif; ?>
                        </div>

                    </div>
                </div>

                <!-- ═══ Sản phẩm liên quan ════════════════ -->
                <?php if (!empty($related_products)): ?>
                    <div class="related-section">
                        <h2>Sản phẩm liên quan</h2>
                        <div class="product-grid">
                            <?php foreach ($related_products as $rp): ?>
                                <div class="product-card" data-product-id="<?php echo $rp['id']; ?>">
                                    <div class="product-img">
                                        <a href="product.php?id=<?php echo $rp['id']; ?>">
                                            <img src="<?php echo htmlspecialchars($rp['image_path'] ?: 'images/product1.png'); ?>"
                                                alt="<?php echo htmlspecialchars($rp['name']); ?>">
                                        </a>
                                    </div>
                                    <div class="product-info">
                                        <h3>
                                            <a href="product.php?id=<?php echo $rp['id']; ?>" style="color:inherit;">
                                                <?php echo htmlspecialchars($rp['name']); ?>
                                            </a>
                                        </h3>
                                        <p class="price"><?php echo number_format($rp['price'], 0, ',', '.'); ?>đ</p>
                                        <div class="product-actions">
                                            <a href="product.php?id=<?php echo $rp['id']; ?>" class="btn btn-cart">
                                                <i data-lucide="eye"></i> <span>Xem chi tiết</span>
                                            </a>
                                        </div>
                                    </div>
                                </div>
                            <?php endforeach; ?>
                        </div>
                    </div>
                <?php endif; ?>

            </div>
        </div>

    </main>

    <!-- ═══ FOOTER ═══════════════════════════════════ -->
    <footer class="site-footer">
        <div class="container footer-content">
            <div class="footer-col">
                <h3>Về Chúng Tôi</h3>
                <p>Chúng tôi cung cấp các giải pháp công nghệ hàng đầu, giúp doanh nghiệp tối ưu hóa quy trình và tăng
                    trưởng bền vững.</p>
                <div class="social-links">
                    <a href="#" aria-label="Facebook"><i data-lucide="facebook"></i></a>
                    <a href="#" aria-label="Twitter"><i data-lucide="twitter"></i></a>
                    <a href="#" aria-label="Instagram"><i data-lucide="instagram"></i></a>
                </div>
            </div>
            <div class="footer-col">
                <h3>Liên Kết Nhanh</h3>
                <ul>
                    <li><a href="index.php">Trang chủ</a></li>
                    <li><a href="index.php#products">Sản phẩm</a></li>
                    <li><a href="#">Chính sách bảo mật</a></li>
                </ul>
            </div>
            <div class="footer-col">
                <h3>Thông Tin Liên Hệ</h3>
                <ul class="contact-info">
                    <li><i data-lucide="map-pin"></i> 134 tổ dân khối 5, P. Khánh Xuân, TP. BMT, Đắk Lắk</li>
                    <li><i data-lucide="phone"></i> 035 990 1563</li>
                    <li><i data-lucide="mail"></i> phamquochuy28102004@gmail.com</li>
                </ul>
            </div>
        </div>
        <div class="footer-bottom">
            <p>&copy; <?php echo date('Y'); ?> WebOfHuy. All rights reserved.</p>
        </div>
    </footer>

    <!-- ═══ MODALS ═════════════════════════════════════════════════════ -->
    <div id="authModalOverlay" class="auth-modal-overlay">
        <div class="auth-modal">
            <button id="closeModal" class="auth-modal-close" aria-label="Đóng"><i data-lucide="x"></i></button>
            <div class="auth-tabs">
                <button type="button" class="auth-tab active" data-tab="login">Đăng nhập</button>
                <button type="button" class="auth-tab" data-tab="register">Đăng ký</button>
            </div>
            <div id="tab-login">
                <form id="loginForm">
                    <div class="auth-message" id="loginMessage"></div>
                    <div class="input-group"><i data-lucide="user"></i><input type="text" name="username" placeholder="Tên đăng nhập" required></div>
                    <div class="input-group"><i data-lucide="lock"></i><input type="password" name="password" placeholder="Mật khẩu" required></div>
                    <button type="submit" id="loginBtn" class="btn full"><span>Đăng nhập</span></button>
                </form>
            </div>
            <div id="tab-register" class="hidden">
                <form id="registerForm">
                    <div class="auth-message" id="registerMessage"></div>
                    <div class="input-group"><i data-lucide="user"></i><input type="text" name="username" placeholder="Tên đăng nhập" required></div>
                    <div class="input-group"><i data-lucide="mail"></i><input type="email" name="email" placeholder="Email" required></div>
                    <div class="input-group"><i data-lucide="lock"></i><input type="password" name="password" placeholder="Mật khẩu" required></div>
                    <div class="input-group"><i data-lucide="lock"></i><input type="password" name="confirm_password" placeholder="Xác nhận mật khẩu" required></div>
                    <button type="submit" id="registerBtn" class="btn full"><span>Đăng ký</span></button>
                </form>
            </div>
        </div>
    </div>

    <div id="feedbackModalOverlay" class="auth-modal-overlay">
        <div class="auth-modal">
            <button id="closeFeedbackModal" class="auth-modal-close" aria-label="Đóng"><i data-lucide="x"></i></button>
            <h2>Gửi phản hồi</h2>
            <p class="auth-sub">Hãy cho chúng tôi biết ý kiến của bạn.</p>
            <form id="feedbackForm">
                <div class="auth-message" id="feedbackMessage"></div>
                <div class="input-group"><i data-lucide="user"></i><input type="text" name="name" placeholder="Họ tên" required></div>
                <div class="input-group"><i data-lucide="mail"></i><input type="email" name="email" placeholder="Email" required></div>
                <div class="input-group textarea-group"><i data-lucide="message-circle"></i><textarea name="message" rows="4" placeholder="Nội dung phản hồi" required></textarea></div>
                <button type="submit" class="btn full">Gửi phản hồi</button>
            </form>
        </div>
    </div>

    <div id="cartModalOverlay" class="auth-modal-overlay">
        <div class="auth-modal cart-modal">
            <button id="closeCartModal" class="auth-modal-close" aria-label="Đóng"><i data-lucide="x"></i></button>
            <h2>Giỏ hàng</h2>
            <div id="cartItems" class="cart-items"></div>
            <div id="cartTotal" class="cart-total" style="display:none;"></div>
            <button id="cartBuyBtn" class="btn full" style="display:none;">Tiến hành đặt hàng</button>
        </div>
    </div>

    <div id="orderModalOverlay" class="auth-modal-overlay">
        <div class="auth-modal cart-modal">
            <button id="closeOrderModal" class="auth-modal-close" aria-label="Đóng"><i data-lucide="x"></i></button>
            <h2>Đặt hàng</h2>
            <div id="orderSummaryItems" class="order-summary-items"></div>
            <div id="orderSummaryTotal" class="order-summary-total"></div>
            <form id="orderForm">
                <div class="auth-message" id="orderMessage"></div>
                <div class="input-group"><i data-lucide="user"></i><input type="text" name="full_name" placeholder="Tên người nhận" required></div>
                <div class="input-group"><i data-lucide="phone"></i><input type="tel" name="phone" placeholder="Số điện thoại" required></div>
                <div class="input-group"><i data-lucide="map-pin"></i><input type="text" name="address" placeholder="Địa chỉ giao hàng" required></div>
                <div class="input-group textarea-group"><i data-lucide="message-circle"></i><textarea name="note" rows="3" placeholder="Ghi chú (không bắt buộc)"></textarea></div>
                <div style="display:flex;gap:10px;flex-wrap:wrap;">
                    <button type="button" id="btnBackToCart" class="btn full">Quay lại giỏ hàng</button>
                    <button type="submit" id="orderSubmitBtn" class="btn full">Xác nhận đặt hàng</button>
                </div>
            </form>
        </div>
    </div>


    <!-- ═══ SCRIPTS ══════════════════════════════════ -->
    <script src="assets/js/main.js"></script>
    <script>
        lucide.createIcons();

        // Nút thêm vào giỏ hàng trên trang chi tiết
        document.getElementById('btnDetailAddCart')?.addEventListener('click', async function () {
            const productId = this.dataset.productId;
            const fd = new FormData();
            fd.append('action', 'add');
            fd.append('product_id', productId);
            this.disabled = true;
            this.innerHTML = '<i data-lucide="loader"></i> Đang thêm...';
            lucide.createIcons();
            try {
                const res = await fetch('cart.php', { method: 'POST', body: fd });
                const data = await res.json();
                showToast(data.message, data.success ? 'success' : 'error');
                if (data.success) {
                    this.innerHTML = '<i data-lucide="check"></i> Đã thêm vào giỏ!';
                    lucide.createIcons();
                    setTimeout(() => {
                        this.innerHTML = '<i data-lucide="shopping-cart"></i> Thêm vào giỏ hàng';
                        this.disabled = false;
                        lucide.createIcons();
                    }, 2000);
                } else {
                    this.innerHTML = '<i data-lucide="shopping-cart"></i> Thêm vào giỏ hàng';
                    this.disabled = false;
                    lucide.createIcons();
                }
            } catch {
                this.innerHTML = '<i data-lucide="shopping-cart"></i> Thêm vào giỏ hàng';
                this.disabled = false;
                lucide.createIcons();
            }
        });

        // Nút Liên hệ tư vấn
        document.getElementById('btnOpenFeedback2')?.addEventListener('click', () => {
            document.getElementById('feedbackModalOverlay').classList.add('active');
            document.body.style.overflow = 'hidden';
        });

        // Toast (dùng lại từ main.js nếu chưa load)
        function showToast(message, type = 'success') {
            let toast = document.getElementById('globalToast');
            if (!toast) {
                toast = document.createElement('div');
                toast.id = 'globalToast';
                toast.style.cssText = `position:fixed;bottom:30px;right:30px;z-index:9999;padding:14px 22px;border-radius:12px;font-weight:600;font-family:'Outfit',sans-serif;font-size:.9rem;box-shadow:0 10px 30px rgba(0,0,0,.15);transition:all .3s ease;opacity:0;transform:translateY(20px);`;
                document.body.appendChild(toast);
            }
            toast.textContent = message;
            toast.style.background = type === 'success' ? '#10b981' : '#ef4444';
            toast.style.color = '#fff';
            toast.style.opacity = '1';
            toast.style.transform = 'translateY(0)';
            clearTimeout(toast._timer);
            toast._timer = setTimeout(() => { toast.style.opacity = '0'; toast.style.transform = 'translateY(20px)'; }, 3000);
        }
    </script>
</body>

</html>