<!-- ── DANH SÁCH SẢN PHẨM ── -->
        <?php
        $limit = 3; // số sản phẩm mỗi trang
        $page = isset($_GET['page']) ? (int) $_GET['page'] : 1;
        $offset = ($page - 1) * $limit;

        $products_page = array_slice($products, $offset, $limit);
        $total_pages = ceil(count($products) / $limit);
        ?>
        <div class="panel">
            <div class="panel-title">
                <i data-lucide="package"></i>
                Danh Sách Sản Phẩm
                <span class="badge badge-blue" style="margin-left:6px;"><?php echo count($products); ?></span>
            </div>
            <div class="tbl-wrap">
                <table>
                    <thead>
                        <tr>
                            <th>Ảnh</th>
                            <th>Mã SP</th>
                            <th>Tên</th>
                            <th>Thương hiệu</th>
                            <th>Quy cách</th>
                            <th>Giá</th>
                            <th>Tồn kho</th>
                            <th>Ngày thêm</th>
                            <th></th>
                        </tr>
                    </thead>
                    <tbody>
                        <?php foreach ($products_page as $p): ?>
                            <tr>
                                <td>
                                    <a href="../product.php?id=<?php echo $p['id']; ?>">
                                        <img class="prod-thumb"
                                            src="../<?php echo htmlspecialchars($p['image_path'] ?: 'images/product1.png'); ?>"
                                            alt="<?php echo htmlspecialchars($p['name']); ?>"
                                            onerror="this.src='https://placehold.co/48x48/f1f5f9/94a3b8?text=?'">
                                    </a>
                                </td>
                                <td><code
                                        style="background:#f1f5f9;padding:3px 8px;border-radius:6px;font-size:.8rem;"><?php echo htmlspecialchars($p['product_code']); ?></code>
                                </td>
                                <td>
                                    <a href="../product.php?id=<?php echo $p['id']; ?>"
                                        style="text-decoration:none;color:inherit;">
                                        <strong><?php echo htmlspecialchars($p['name']); ?></strong>
                                    </a>
                                </td>
                                <td class="text-muted"><?php echo htmlspecialchars($p['brand'] ?: '—'); ?></td>
                                <td class="text-muted"><?php echo htmlspecialchars($p['specification'] ?: '—'); ?></td>
                                <td class="text-price"><?php echo number_format($p['price'], 0, ',', '.'); ?>đ</td>
                                <td>
                                    <?php
                                    $s = (int) ($p['stock'] ?? 0);
                                    if ($s <= 0)
                                        echo '<span class="badge badge-red">Hết hàng</span>';
                                    elseif ($s <= 5)
                                        echo '<span class="badge badge-yellow">Còn ' . $s . '</span>';
                                    else
                                        echo '<span class="badge badge-green">' . $s . '</span>';
                                    ?>
                                </td>
                                <td class="text-muted"><?php echo date('d/m/Y', strtotime($p['created_at'])); ?></td>
                                <td>
                                    <a class="btn-danger btn-sm" href="?delete=<?php echo $p['id']; ?>"
                                        onclick="return confirm('Xóa sản phẩm «<?php echo addslashes($p['name']); ?>»?')">
                                        <i data-lucide="trash-2" style="width:14px;height:14px;"></i> Xóa
                                    </a>
                                </td>
                            </tr>
                        <?php endforeach; ?>
                        <?php if (empty($products_page)): ?>
                            <tr>
                                <td colspan="9" style="text-align:center;color:var(--gray);padding:30px;">Chưa có sản phẩm
                                    nào.</td>
                            </tr>
                        <?php endif; ?>
                    </tbody>
                </table>
            </div>

            <!-- PHÂN TRANG CÁC SẢN PHẨM  -->
            <div class="pagination" style="margin-top:10px;">
                <?php for ($i = 1; $i <= $total_pages; $i++): ?>
                    <a href="?page=<?php echo $i; ?>" style="margin:0 4px;padding:4px 8px;border:1px solid #ccc;border-radius:4px;
                      <?php echo $i == $page ? 'background:#2563eb;color:#fff;' : ''; ?>">
                        <?php echo $i; ?>
                    </a>
                <?php endfor; ?>
            </div>

            <!-- NÚT ĐỂ XEM TẤT CẢ SẢN PHẨM -->
            <button id="viewAllBtn"
                style="margin-top:15px;padding:6px 12px;background:#2563eb;color:#fff;border:none;border-radius:4px;cursor:pointer;">
                Xem tất cả
            </button>
        </div>

        <!-- LÀM HIỆU ỨNG POPUP ĐỂ XEM TẤT CẢ SẢN PHẨM -->
        <div id="allProductsModal" class="modal" style="display:none;position:fixed;top:0;left:0;width:100%;height:100%;
     background:rgba(0,0,0,.5);z-index:999;overflow:auto;">
            <div class="modal-content"
                style="background:#fff;margin:40px auto;padding:20px;border-radius:8px;width:90%;max-width:1000px;">
                <span id="closeModal" style="float:right;font-size:20px;cursor:pointer;">&times;</span>
                <h3>Tất cả sản phẩm</h3>
                <div class="tbl-wrap" style="max-height:70vh;overflow:auto;">
                    <table>
                        <thead>
                            <tr>
                                <th>Ảnh</th>
                                <th>Mã SP</th>
                                <th>Tên</th>
                                <th>Thương hiệu</th>
                                <th>Quy cách</th>
                                <th>Giá</th>
                                <th>Tồn kho</th>
                                <th>Ngày thêm</th>
                            </tr>
                        </thead>
                        <tbody>
                            <?php foreach ($products as $p): ?>
                                <tr>
                                    <td>
                                        <a href="../product.php?id=<?php echo $p['id']; ?>">
                                            <img src="../<?php echo htmlspecialchars($p['image_path'] ?: 'images/product1.png'); ?>"
                                                width="48">
                                        </a>
                                    </td>
                                    <td><?php echo htmlspecialchars($p['product_code']); ?></td>
                                    <td>
                                        <a href="../product.php?id=<?php echo $p['id']; ?>"
                                            style="text-decoration:none;color:inherit;">
                                            <?php echo htmlspecialchars($p['name']); ?>
                                        </a>
                                    </td>
                                    <td><?php echo htmlspecialchars($p['brand'] ?: '—'); ?></td>
                                    <td><?php echo htmlspecialchars($p['specification'] ?: '—'); ?></td>
                                    <td><?php echo number_format($p['price'], 0, ',', '.'); ?>đ</td>
                                    <td><?php echo (int) ($p['stock'] ?? 0); ?></td>
                                    <td><?php echo date('d/m/Y', strtotime($p['created_at'])); ?></td>
                                </tr>
                            <?php endforeach; ?>
                        </tbody>
                    </table>
                </div>
            </div>
        </div>

        <script>
            document.getElementById('viewAllBtn').onclick = function () {
                document.getElementById('allProductsModal').style.display = 'block';
            };
            document.getElementById('closeModal').onclick = function () {
                document.getElementById('allProductsModal').style.display = 'none';
            };
            window.onclick = function (event) {
                if (event.target == document.getElementById('allProductsModal')) {
                    document.getElementById('allProductsModal').style.display = 'none';
                }
            };
        </script>