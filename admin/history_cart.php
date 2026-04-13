<!-- ── Lịch sử giỏ hàng ── -->
        <div class="panel">
            <div class="panel-title">
                <i data-lucide="shopping-cart"></i>
                Lịch Sử Giỏ Hàng
                <span class="text-muted" style="font-size:.8rem;margin-left:8px;">(50 gần nhất)</span>
            </div>
            <div class="tbl-wrap">
                <table>
                    <thead>
                        <tr>
                            <th>Người dùng</th>
                            <th>Sản phẩm</th>
                            <th>Số lượng</th>
                            <th>Giá</th>
                            <th>Trạng thái</th>
                            <th>Cập nhật</th>
                        </tr>
                    </thead>
                    <tbody>
                        <?php foreach ($cartHistory as $ch): ?>
                            <tr>
                                <td><strong><?php echo htmlspecialchars($ch['username']); ?></strong></td>
                                <td><?php echo htmlspecialchars($ch['product_name']); ?></td>
                                <td><?php echo $ch['quantity']; ?></td>
                                <td class="text-price"><?php echo number_format($ch['price'], 0, ',', '.'); ?>đ</td>
                                <td>
                                    <span
                                        class="badge <?php echo $ch['status'] === 'in_cart' ? 'badge-green' : 'badge-red'; ?>">
                                        <?php echo $ch['status'] === 'in_cart' ? '🛒 Trong giỏ' : '✗ Đã bỏ'; ?>
                                    </span>
                                </td>
                                <td class="text-muted" style="white-space:nowrap;">
                                    <?php echo date('d/m/Y H:i', strtotime($ch['updated_at'])); ?>
                                </td>
                            </tr>
                        <?php endforeach; ?>
                        <?php if (empty($cartHistory)): ?>
                            <tr>
                                <td colspan="6" style="text-align:center;color:var(--gray);padding:24px;">Chưa có dữ liệu.
                                </td>
                            </tr>
                        <?php endif; ?>
                    </tbody>
                </table>
            </div>
        </div>