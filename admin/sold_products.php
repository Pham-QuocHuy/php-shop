<!-- ── Danh sách sản phẩm đã bán ── -->
<div class="panel">
    <div class="panel-title">
        <i data-lucide="check-circle"></i>
        Chi Tiết Sản Phẩm Đã Bán
        <span class="badge badge-green" style="margin-left:6px;"><?php echo count($soldItems); ?></span>
    </div>
    <div class="tbl-wrap">
        <table>
            <thead>
                <tr>
                    <th>Sản phẩm</th>
                    <th>Mã SP</th>
                    <th>Số lượng</th>
                    <th>Đơn giá lúc bán</th>
                    <th>Thành tiền</th>
                    <th>Ngày bán</th>
                    <th>Đơn hàng</th>
                </tr>
            </thead>
            <tbody>
                <?php foreach ($soldItems as $si): ?>
                    <tr>
                        <td>
                            <div style="display:flex;align-items:center;gap:10px;">
                                <img class="prod-thumb" src="../<?php echo htmlspecialchars($si['image_path'] ?: 'images/product1.png'); ?>" alt="<?php echo htmlspecialchars($si['product_name']); ?>" onerror="this.src='https://placehold.co/40x40/f1f5f9/94a3b8?text=?'">
                                <strong><?php echo htmlspecialchars($si['product_name']); ?></strong>
                            </div>
                        </td>
                        <td><code style="background:#f1f5f9;padding:2px 6px;border-radius:4px;font-size:0.8rem;"><?php echo htmlspecialchars($si['product_code']); ?></code></td>
                        <td style="text-align:center;"><strong>x<?php echo $si['quantity']; ?></strong></td>
                        <td class="text-price"><?php echo number_format($si['unit_price'], 0, ',', '.'); ?>đ</td>
                        <td class="text-price" style="color:var(--accent);">
                            <?php echo number_format($si['unit_price'] * $si['quantity'], 0, ',', '.'); ?>đ
                        </td>
                        <td class="text-muted"><?php echo date('d/m/Y H:i', strtotime($si['sale_date'])); ?></td>
                        <td>
                            <a href="#" class="btn-view-order" data-order-id="<?php echo $si['order_id']; ?>" style="text-decoration:underline;color:var(--primary);font-weight:600;">
                                #<?php echo $si['order_id']; ?>
                            </a>
                        </td>
                    </tr>
                <?php endforeach; ?>
                <?php if (empty($soldItems)): ?>
                    <tr>
                        <td colspan="7" style="text-align:center;color:var(--gray);padding:30px;">Chưa có sản phẩm nào được bán.</td>
                    </tr>
                <?php endif; ?>
            </tbody>
        </table>
    </div>
</div>
