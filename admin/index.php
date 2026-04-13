<?php
// admin/index.php - Admin Dashboard
session_start();
require_once __DIR__ . '/../db.php';


// Kiểm tra quyền admin
if (!isset($_SESSION['user_id']) || $_SESSION['user_role'] !== 'admin') {
    header('Location: ../index.php');
    exit;
}

$message = '';
$msgType = '';

// ─── Thêm sản phẩm ────────────────────────────────────
if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_POST['add_product'])) {
    $code = trim($_POST['product_code'] ?? '');
    $name = trim($_POST['name'] ?? '');
    $brand = trim($_POST['brand'] ?? '');
    $spec = trim($_POST['specification'] ?? '');
    $price = floatval($_POST['price'] ?? 0);
    $desc = trim($_POST['description'] ?? '');
    $stock = max(0, intval($_POST['stock'] ?? 0));

    $imgPath = '';
    if (isset($_FILES['image']) && $_FILES['image']['error'] === UPLOAD_ERR_OK) {
        $ext = strtolower(pathinfo($_FILES['image']['name'], PATHINFO_EXTENSION));
        $allowed = ['jpg', 'jpeg', 'png', 'gif', 'webp'];
        if (in_array($ext, $allowed)) {
            $newName = uniqid('prod_') . '.' . $ext;
            $dest = __DIR__ . '/../images/' . $newName;
            if (!is_dir(__DIR__ . '/../images/')) {
                mkdir(__DIR__ . '/../images/', 0755, true);
            }
            move_uploaded_file($_FILES['image']['tmp_name'], $dest);
            $imgPath = 'images/' . $newName;
        }
    }

    if ($code && $name && $price > 0) {
        try {
            $stmt = $pdo->prepare("INSERT INTO products (product_code, name, brand, specification, price, image_path, description, stock) VALUES (?, ?, ?, ?, ?, ?, ?, ?)");
            $stmt->execute([$code, $name, $brand, $spec, $price, $imgPath, $desc, $stock]);
            $message = '✅ Thêm sản phẩm thành công!';
            $msgType = 'success';
        } catch (PDOException $e) {
            $message = '❌ Lỗi: Mã sản phẩm đã tồn tại hoặc dữ liệu không hợp lệ.';
            $msgType = 'error';
        }
    } else {
        $message = '⚠️ Vui lòng nhập đầy đủ mã SP, tên SP và giá.';
        $msgType = 'error';
    }
}

// ─── Xóa sản phẩm ─────────────────────────────────────
if (isset($_GET['delete']) && is_numeric($_GET['delete'])) {
    $id = intval($_GET['delete']);
    $stmt = $pdo->prepare("DELETE FROM products WHERE id = ?");
    $stmt->execute([$id]);
    $message = '🗑️ Đã xóa sản phẩm.';
    $msgType = 'success';
}

// ─── Xóa phản hồi ─────────────────────────────────────
if (isset($_GET['del_feedback']) && is_numeric($_GET['del_feedback'])) {
    $id = intval($_GET['del_feedback']);
    $stmt = $pdo->prepare("DELETE FROM feedback WHERE id = ?");
    $stmt->execute([$id]);
    $message = '🗑️ Đã xóa phản hồi.';
    $msgType = 'success';
}

// ─── Cập nhật trạng thái đơn hàng ─────────────────────
if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_POST['update_order_status'])) {
    $order_id = intval($_POST['order_id'] ?? 0);
    $new_status = $_POST['status'] ?? '';
    if ($order_id && $new_status) {
        $stmt = $pdo->prepare("UPDATE orders SET status = ? WHERE id = ?");
        $stmt->execute([$new_status, $order_id]);
        $message = '✅ Đã cập nhật trạng thái đơn hàng #' . $order_id;
        $msgType = 'success';

        // Tạo thông báo cho User
        $o = $pdo->prepare("SELECT user_id, status FROM orders WHERE id = ?");
        $o->execute([$order_id]);
        $orderData = $o->fetch();
        if ($orderData && $orderData['user_id']) {
            $statusLabels = [
                'pending'   => 'Chờ xử lý',
                'confirmed' => 'Đã xác nhận',
                'shipping'  => 'Đang giao hàng',
                'done'      => 'Hoàn thành',
                'cancelled' => 'Đã hủy'
            ];
            $lbl = $statusLabels[$new_status] ?? $new_status;
            $notiMsg = "Đơn hàng #{$order_id} của bạn đã được cập nhật thành: {$lbl}.";
            $insNoti = $pdo->prepare("INSERT INTO notifications (user_id, title, message, order_id) VALUES (?, ?, ?, ?)");
            $insNoti->execute([$orderData['user_id'], "Cập nhật đơn hàng", $notiMsg, $order_id]);
        }
    }
}

// ─── Lấy dữ liệu ──────────────────────────────────────
$products = $pdo->query("SELECT * FROM products ORDER BY created_at DESC")->fetchAll();
$feedbacks = $pdo->query("SELECT * FROM feedback ORDER BY created_at DESC")->fetchAll();
$users = $pdo->query("SELECT id, username, email, role, created_at FROM users ORDER BY created_at DESC")->fetchAll();
$cartHistory = $pdo->query("
    SELECT c.id, c.status, c.updated_at, c.quantity, u.username, p.name AS product_name, p.price
    FROM cart c
    JOIN users u ON c.user_id  = u.id
    JOIN products p ON c.product_id = p.id
    ORDER BY c.updated_at DESC
    LIMIT 50
")->fetchAll();

// Stats
$totalRevenue = $pdo->query("SELECT SUM(total_amount) FROM orders WHERE status = 'done'")->fetchColumn() ?? 0;
$totalOrders = $pdo->query("SELECT COUNT(*) FROM orders")->fetchColumn() ?? 0;
$pendingOrdersCount = $pdo->query("SELECT COUNT(*) FROM orders WHERE status = 'pending'")->fetchColumn() ?? 0;

$totalCartQuantity = $pdo->query("SELECT SUM(quantity) FROM cart WHERE status = 'in_cart'")->fetchColumn() ?? 0;

// Lấy danh sách đơn hàng
$orders = $pdo->query("
    SELECT o.*, u.username 
    FROM orders o 
    LEFT JOIN users u ON o.user_id = u.id 
    ORDER BY o.created_at DESC
")->fetchAll();

// Lấy chi tiết sản phẩm đã bán
$soldItems = $pdo->query("
    SELECT oi.*, p.name AS product_name, p.product_code, p.image_path, o.created_at AS sale_date
    FROM order_items oi
    JOIN products p ON oi.product_id = p.id
    JOIN orders o ON oi.order_id = o.id
    WHERE o.status != 'cancelled'
    ORDER BY o.created_at DESC
")->fetchAll();
?>
<!doctype html>
<html lang="vi">

<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>Admin Dashboard — Phạm Quốc Huy</title>
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Outfit:wght@300;400;600;700&display=swap" rel="stylesheet">
    <script src="https://unpkg.com/lucide@latest"></script>
    <link rel="stylesheet" href="../assets/css/admin_style.css">
    <style>
.modal {
    display: none;
    position: fixed;
    z-index: 999;
    left: 0; top: 0;
    width: 100%; height: 100%;
    background: rgba(0,0,0,0.5);
}

.modal-content {
    background: #fff;
    margin: 5% auto;
    padding: 20px;
    width: 60%;
    border-radius: 10px;
}

.close {
    float: right;
    font-size: 28px;
    cursor: pointer;
}
</style>
</head>

<body>

    <!-- ═══ HEADER ═══════════════════════════════════════════════ -->
    <?php include 'header.php'; ?>

    <div class="wrap">

        <!-- ── Stats ── -->
        <div class="stats-row">
            <div class="stat-card">
                <div class="label">Sản phẩm <i data-lucide="package" class="icon" style="width:32px;height:32px;"></i>
                </div>
                <div class="val"><?php echo count($products); ?></div>
            </div>
            <div class="stat-card" onclick="openUserModal()" style="cursor:pointer;">
                <div class="label">
                    Người dùng
                    <i data-lucide="users" class="icon" style="width:32px;height:32px;"></i>
                </div>
                <div class="val"><?php echo count($users); ?></div>
            </div>  
            <div class="stat-card">
                <div class="label">Phản hồi <i data-lucide="message-square" class="icon"
                        style="width:32px;height:32px;"></i></div>
                <div class="val"><?php echo count($feedbacks); ?></div>
            </div>
            <div class="stat-card">
                <div class="label">Số lượng trong giỏ <i data-lucide="shopping-cart" class="icon"
                        style="width:32px;height:32px;"></i></div>
                <div class="val"><?php echo $totalCartQuantity; ?></div>
            </div>
            <div class="stat-card">
                <div class="label">Đơn hàng <i data-lucide="shopping-bag" class="icon" style="width:32px;height:32px;"></i></div>
                <div class="val"><?php echo $totalOrders; ?></div>
                <div style="font-size:0.8rem;color:var(--gray);margin-top:4px;">
                    <span class="badge badge-yellow" style="padding:2px 6px;"><?php echo $pendingOrdersCount; ?> chờ</span>
                </div>
            </div>
            <div class="stat-card">
                <div class="label">Doanh thu (Done) <i data-lucide="trending-up" class="icon" style="width:32px;height:32px;"></i></div>
                <div class="val" style="font-size:1.3rem;">
                    <?php echo number_format($totalRevenue, 0, ',', '.'); ?>đ
                </div>
            </div>
        </div>

        <!-- ── Alert ── -->
        <?php if ($message): ?>
            <div class="alert alert-<?php echo $msgType; ?>"><?php echo htmlspecialchars($message); ?></div>
        <?php endif; ?>
        <!-- ── Thêm sản phẩm ── -->
        <?php include 'add_products.php'; ?>

        <!-- ── Danh sách sản phẩm ── -->
        <?php include 'products.php'; ?>

        <!-- ── Danh sách đơn hàng ── -->
        <?php include 'order_list.php'; ?>

        <!-- ── Danh sách sản phẩm đã bán ── -->
        <?php include 'sold_products.php'; ?>

        <!-- ── Phản hồi và tài khoản người dùng ── -->
        <?php include 'feedback_users.php'; ?>

        <!-- ── Lịch sử giỏ hàng ── -->
        <?php include 'history_cart.php'; ?>

    </div><!-- end .wrap -->

    <script>lucide.createIcons();</script>

    <script>
function openUserModal() {
    document.getElementById("userModal").style.display = "block";
}

function closeUserModal() {
    document.getElementById("userModal").style.display = "none";
}

// click ra ngoài để đóng
window.onclick = function(event) {
    let modal = document.getElementById("userModal");
    if (event.target == modal) {
        modal.style.display = "none";
    }
}
</script>
    
    <div id="userModal" class="modal">
    <div class="modal-content">
        <span class="close" onclick="closeUserModal()">&times;</span>
        <h2>Danh sách người dùng</h2>

        <table border="1" width="100%" cellpadding="10">
            <tr>
                <th>ID</th>
                <th>Tên</th>
                <th>Email</th>
            </tr>

            <?php
            // Hiển thị danh sách user (đã lấy ở đầu file), loại bỏ admin
            foreach ($users as $user) {
                if ($user['role'] === 'admin') continue;
                echo "<tr>
                        <td>" . htmlspecialchars($user['id']) . "</td>
                        <td>" . htmlspecialchars($user['username']) . "</td>
                        <td>" . htmlspecialchars($user['email']) . "</td>
                      </tr>";
            }
            ?>
        </table>
    </div>
</div>
</body>

</html>