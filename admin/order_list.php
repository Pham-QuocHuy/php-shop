<!-- ── Danh sách đơn hàng ── -->
<div class="panel">
    <div class="panel-title">
        <i data-lucide="shopping-bag"></i>
        Quản Lý Đơn Hàng
        <span class="badge badge-blue" style="margin-left:6px;"><?php echo count($orders); ?></span>
    </div>
    <div class="tbl-wrap">
        <table>
            <thead>
                <tr>
                    <th>Mã Đơn</th>
                    <th>Khách Hàng</th>
                    <th>SĐT / Địa Chỉ</th>
                    <th>Tổng Tiền</th>
                    <th>Trạng Thái</th>
                    <th>Ngày Đặt</th>
                    <th>Thao Tác</th>
                </tr>
            </thead>
            <tbody>
                <?php foreach ($orders as $o):
                    $isStarred = (isset($_GET['highlight_order']) && $_GET['highlight_order'] == $o['id']);
                    ?>
                    <tr class="<?php echo $isStarred ? 'highlight-order' : ''; ?>" id="order-row-<?php echo $o['id']; ?>">
                        <td><strong>#<?php echo $o['id']; ?></strong></td>
                        <td>
                            <strong><?php echo htmlspecialchars($o['full_name']); ?></strong><br>
                            <span class="text-muted">User: <?php echo htmlspecialchars($o['username'] ?: 'Guest'); ?></span>
                        </td>
                        <td>
                            <i data-lucide="phone" style="width:12px;height:12px;"></i>
                            <?php echo htmlspecialchars($o['phone']); ?><br>
                            <span class="text-muted"
                                style="font-size:0.8rem;"><?php echo htmlspecialchars($o['address']); ?></span>
                        </td>
                        <td class="text-price"><?php echo number_format($o['total_amount'], 0, ',', '.'); ?>đ</td>
                        <td>
                            <?php
                            $st = $o['status'];
                            $cls = 'badge-blue';
                            $lbl = $st;
                            if ($st === 'pending') {
                                $cls = 'badge-yellow';
                                $lbl = 'Chờ xử lý';
                            }
                            if ($st === 'confirmed') {
                                $cls = 'badge-blue';
                                $lbl = 'Đã xác nhận';
                            }
                            if ($st === 'shipping') {
                                $cls = 'badge-blue';
                                $lbl = 'Đang giao';
                            }
                            if ($st === 'done') {
                                $cls = 'badge-green';
                                $lbl = 'Hoàn thành';
                            }
                            if ($st === 'cancelled') {
                                $cls = 'badge-red';
                                $lbl = 'Đã hủy';
                            }
                            ?>
                            <span class="badge <?php echo $cls; ?>"><?php echo $lbl; ?></span>
                        </td>
                        <td class="text-muted"><?php echo date('d/m/Y H:i', strtotime($o['created_at'])); ?></td>
                        <td>
                            <div style="display:flex;gap:4px;">
                                <button class="btn btn-outline btn-sm btn-view-order"
                                    data-order-id="<?php echo $o['id']; ?>" title="Xem chi tiết">
                                    <i data-lucide="eye" style="width:14px;height:14px;"></i>
                                </button>
                                <form method="POST" style="display:inline-flex;">
                                    <input type="hidden" name="order_id" value="<?php echo $o['id']; ?>">
                                    <input type="hidden" name="update_order_status" value="1">
                                    <select name="status" onchange="this.form.submit()"
                                        style="font-size:0.75rem;padding:2px;border-radius:4px;border:1px solid #ccc;cursor:pointer;">
                                        <option value="" disabled selected>Đổi trạng thái</option>
                                        <option value="pending" <?php if ($st === 'pending')
                                            echo 'disabled'; ?>>Chờ xử lý
                                        </option>
                                        <option value="confirmed" <?php if ($st === 'confirmed')
                                            echo 'disabled'; ?>>Xác nhận
                                        </option>
                                        <option value="shipping" <?php if ($st === 'shipping')
                                            echo 'disabled'; ?>>Đang giao
                                        </option>
                                        <option value="done" <?php if ($st === 'done')
                                            echo 'disabled'; ?>>Hoàn thành</option>
                                        <option value="cancelled" <?php if ($st === 'cancelled')
                                            echo 'disabled'; ?>>Hủy đơn
                                        </option>
                                    </select>
                                </form>
                            </div>
                        </td>
                    </tr>
                <?php endforeach; ?>
                <?php if (empty($orders)): ?>
                    <tr>
                        <td colspan="7" style="text-align:center;color:var(--gray);padding:30px;">Chưa có đơn hàng nào.</td>
                    </tr>
                <?php endif; ?>
            </tbody>
        </table>
    </div>
</div>

<!-- Modal Chi tiết đơn hàng -->
<div id="orderDetailModal" class="modal"
    style="display:none;position:fixed;top:0;left:0;width:100%;height:100%;background:rgba(0,0,0,.5);z-index:9999;overflow:auto;">
    <div class="modal-content"
        style="background:#fff;margin:40px auto;padding:25px;border-radius:12px;width:90%;max-width:700px;position:relative;box-shadow:var(--shadow-lg);">
        <span id="closeOrderModal"
            style="position:absolute;top:15px;right:20px;font-size:24px;cursor:pointer;color:var(--gray);">&times;</span>
        <h3 style="margin-bottom:20px;display:flex;align-items:center;gap:10px;"><i data-lucide="package"></i> Chi tiết
            đơn hàng <span id="modalOrderIdLabel"></span></h3>
        <div id="orderDetailContent">
            <p style="text-align:center;padding:20px;">Đang tải...</p>
        </div>
    </div>
</div>

<script>
    document.querySelectorAll('.btn-view-order').forEach(btn => {
        btn.onclick = async function () {
            const orderId = this.dataset.orderId;
            document.getElementById('modalOrderIdLabel').textContent = '#' + orderId;
            document.getElementById('orderDetailModal').style.display = 'block';
            document.getElementById('orderDetailContent').innerHTML = '<p style="text-align:center;padding:20px;">⏳ Đang tải chi tiết...</p>';

            try {
                // Chúng ta có thể dùng fetch chung với một file xử lý API hoặc code PHP bí mật
                // Ở đây để đơn giản, tôi sẽ tạo một file api_admin.php sau
                const res = await fetch('api_admin.php?action=get_order_details&id=' + orderId);
                const data = await res.json();

                if (data.success) {
                    let html = `
                    <div style="border:1px solid #f1f5f9;border-radius:8px;padding:15px;margin-bottom:20px;background:#f8fafc;">
                        <p><strong>Khách hàng:</strong> ${data.order.full_name}</p>
                        <p><strong>Ghi chú:</strong> ${data.order.note || 'Không có'}</p>
                    </div>
                `;
                    html += '<table style="width:100%;border-collapse:collapse;">';
                    html += '<thead><tr style="border-bottom:2px solid #f1f5f9;"><th style="text-align:left;padding:8px;">Sản phẩm</th><th style="padding:8px;">SL</th><th style="text-align:right;padding:8px;">Đơn giá</th><th style="text-align:right;padding:8px;">Thành tiền</th></tr></thead>';
                    html += '<tbody>';
                    data.items.forEach(item => {
                        html += `
                        <tr style="border-bottom:1px solid #f8fafc;">
                            <td style="padding:8px;">
                                <div style="display:flex;align-items:center;gap:10px;">
                                    <img src="../${item.image_path || 'images/product1.png'}" width="40" height="40" style="object-fit:cover;border-radius:4px;">
                                    <span>${item.name}</span>
                                </div>
                            </td>
                            <td style="text-align:center;padding:8px;">${item.quantity}</td>
                            <td style="text-align:right;padding:8px;">${Number(item.unit_price).toLocaleString('vi-VN')}đ</td>
                            <td style="text-align:right;padding:8px;"><strong>${(item.quantity * item.unit_price).toLocaleString('vi-VN')}đ</strong></td>
                        </tr>
                    `;
                    });
                    html += '</tbody>';
                    html += `<tfoot><tr><td colspan="3" style="text-align:right;padding:15px 8px;"><strong>TỔNG TIỀN:</strong></td><td style="text-align:right;padding:15px 8px;"><strong style="color:var(--primary);font-size:1.2rem;">${Number(data.order.total_amount).toLocaleString('vi-VN')}đ</strong></td></tr></tfoot>`;
                    html += '</table>';
                    document.getElementById('orderDetailContent').innerHTML = html;
                } else {
                    document.getElementById('orderDetailContent').innerHTML = '<p style="color:red;padding:20px;">Lỗi: ' + data.message + '</p>';
                }
            } catch (e) {
                document.getElementById('orderDetailContent').innerHTML = '<p style="color:red;padding:20px;">Không thể tải dữ liệu.</p>';
            }
        };
    });

    document.getElementById('closeOrderModal').onclick = () => {
        document.getElementById('orderDetailModal').style.display = 'none';
    };
    window.onclick = (event) => {
        if (event.target == document.getElementById('orderDetailModal')) {
            document.getElementById('orderDetailModal').style.display = 'none';
        }
    };
</script>

<script>
    // Scroll to highlighted order
    <?php if (isset($_GET['highlight_order'])): ?>
        window.addEventListener('DOMContentLoaded', () => {
            const el = document.getElementById('order-row-<?php echo intval($_GET['highlight_order']); ?>');
            if (el) {
                el.scrollIntoView({ behavior: 'smooth', block: 'center' });
            }
        });
    <?php endif; ?>
</script>