<?php
// orders_history.php - User order history page
session_start();
require_once __DIR__ . '/db.php';

if (!isset($_SESSION['user_id'])) {
    header('Location: index.php');
    exit;
}

$user_id = $_SESSION['user_id'];
$is_logged = true;
$is_admin = $_SESSION['user_role'] === 'admin';
$username = htmlspecialchars($_SESSION['username']);

// Fetch user orders
$stmt = $pdo->prepare("SELECT * FROM orders WHERE user_id = ? ORDER BY created_at DESC");
$stmt->execute([$user_id]);
$orders = $stmt->fetchAll();

$site_name = "Phạm Quốc Huy";
?>
<!doctype html>
<html lang="vi">
<head>
    <meta charset="utf-8" />
    <meta name="viewport" content="width=device-width, initial-scale=1" />
    <title>Đơn hàng của tôi - <?php echo $site_name; ?></title>
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Outfit:wght@300;400;600;700&display=swap" rel="stylesheet">
    <script src="https://unpkg.com/lucide@latest"></script>
    <link rel="stylesheet" href="assets/style.css" />
    <link rel="stylesheet" href="assets/css/auth.css" />
    <style>
        .orders-container {
            padding: 60px 0;
            max-width: 1000px;
            margin: 0 auto;
        }
        .order-card {
            background: var(--white);
            border-radius: var(--radius);
            box-shadow: var(--shadow);
            padding: 25px;
            margin-bottom: 20px;
            display: flex;
            justify-content: space-between;
            align-items: center;
            transition: var(--transition);
        }
        .order-card:hover {
            transform: translateY(-2px);
            box-shadow: var(--shadow-lg);
        }
        .order-info h4 {
            font-size: 1.1rem;
            margin-bottom: 5px;
        }
        .order-info p {
            font-size: 0.9rem;
            color: var(--gray);
        }
        .order-meta {
            text-align: right;
        }
        .order-price {
            font-size: 1.25rem;
            font-weight: 700;
            color: var(--primary);
            margin-bottom: 8px;
        }
        .badge {
            display: inline-block;
            padding: 5px 12px;
            border-radius: 50px;
            font-size: 0.75rem;
            font-weight: 600;
            text-transform: uppercase;
        }
        .badge-yellow { background: rgba(245, 158, 11, 0.1); color: #b45309; }
        .badge-blue { background: rgba(14, 165, 233, 0.1); color: #0369a1; }
        .badge-green { background: rgba(16, 185, 129, 0.1); color: #047857; }
        .badge-red { background: rgba(239, 68, 68, 0.1); color: #b91c1c; }
    </style>
</head>
<body>
    <!-- ═══ HEADER ═════════════════════════════════════════════════════ -->
    <?php include 'header.php'; ?>

    <main class="container">
        <div class="orders-container">
            <div class="section-header" style="text-align:left; margin-bottom:40px;">
                <h2 style="font-size:2rem;">Đơn hàng của tôi</h2>
                <p class="text-muted">Theo dõi và quản lý các đơn hàng của bạn</p>
                <div class="line" style="margin: 15px 0 0 0;"></div>
            </div>

            <?php if (empty($orders)): ?>
                <div style="text-align:center; padding:80px 0; background:var(--white); border-radius:var(--radius); box-shadow:var(--shadow);">
                    <i data-lucide="shopping-bag" style="width:64px; height:64px; color:#e2e8f0; margin-bottom:20px;"></i>
                    <h3>Chưa có đơn hàng nào</h3>
                    <p style="color:var(--gray); margin-bottom:25px;">Bạn chưa thực hiện đơn hàng nào trên website của chúng tôi.</p>
                    <a href="index.php" class="btn btn-primary">Mua sắm ngay</a>
                </div>
            <?php else: ?>
                <?php foreach ($orders as $o): ?>
                    <?php
                        $statusText = $o['status'];
                        $statusCls = 'badge-blue';
                        if ($o['status'] === 'pending') { $statusText = 'Chờ xử lý'; $statusCls = 'badge-yellow'; }
                        if ($o['status'] === 'confirmed') { $statusText = 'Đã xác nhận'; $statusCls = 'badge-blue'; }
                        if ($o['status'] === 'shipping') { $statusText = 'Đang giao'; $statusCls = 'badge-blue'; }
                        if ($o['status'] === 'done') { $statusText = 'Hoàn thành'; $statusCls = 'badge-green'; }
                        if ($o['status'] === 'cancelled') { $statusText = 'Đã hủy'; $statusCls = 'badge-red'; }
                    ?>
                    <div class="order-card" style="cursor:pointer;" onclick="openOrderDetail(<?php echo $o['id']; ?>)">
                        <div class="order-info">
                            <h4>Đơn hàng #<?php echo $o['id']; ?></h4>
                            <p><i data-lucide="calendar" style="width:14px;"></i> <?php echo date('d/m/Y H:i', strtotime($o['created_at'])); ?></p>
                            <p><i data-lucide="map-pin" style="width:14px;"></i> <?php echo htmlspecialchars($o['address']); ?></p>
                        </div>
                        <div class="order-meta">
                            <div class="order-price"><?php echo number_format($o['total_amount'], 0, ',', '.'); ?>đ</div>
                            <span class="badge <?php echo $statusCls; ?>"><?php echo $statusText; ?></span>
                            <div style="margin-top:10px; font-size:0.8rem; color:var(--primary); font-weight:600;">Xem chi tiết →</div>
                        </div>
                    </div>
                <?php endforeach; ?>
            <?php endif; ?>
        </div>
    </main>

    <!-- ═══ FOOTER ═════════════════════════════════════════════════════ -->
    <?php include 'footer.php'; ?>

    <!-- Modal chi tiết đơn hàng (Sử dụng code cũ từ main.js) -->
    <div id="orderDetailModalOverlay" class="modal-overlay">
        <div class="modal-content" style="max-width:700px;">
            <span class="close-modal" id="closeDetailModal"><i data-lucide="x"></i></span>
            <div class="order-detail-header">
                <h3 id="detailOrderId">Mã đơn: #...</h3>
            </div>
            <div id="orderDetailBody">
                <p style="text-align:center;padding:20px;">⏳ Đang tải chi tiết...</p>
            </div>
            <div id="orderDetailActions" style="display:flex; gap:15px; margin-top:20px;">
                <!-- Nút bấm sẽ được thêm bằng JS -->
            </div>
        </div>
    </div>

    <!-- ═══ SCRIPTS ═════════════════════════════════════════════════════ -->
    <script src="assets/js/main.js"></script>
    <script>
        // Các functions openOrderDetail, cancelOrder, reorder đã có sẵn trong main.js
        // Ở đây chúng ta chỉ cần bind sự kiện đóng modal
        document.getElementById('closeDetailModal').addEventListener('click', () => {
            document.getElementById('orderDetailModalOverlay').classList.remove('active');
            document.body.style.overflow = '';
        });
    </script>
</body>
</html>
