<!-- ── Thêm Sản Phẩm ── -->
        <div class="panel">
            <div class="panel-title"><i data-lucide="plus-circle"></i> Thêm Sản Phẩm Mới</div>
            <form method="POST" enctype="multipart/form-data">
                <div class="form-grid">
                    <label class="form-label">
                        Mã sản phẩm *
                        <input name="product_code" required placeholder="VD: Xe 001">
                    </label>
                    <label class="form-label">
                        Tên sản phẩm *
                        <input name="name" required placeholder="VD: Ducati Monster 821">
                    </label>
                    <label class="form-label">
                        Thương hiệu
                        <input name="brand" placeholder="VD: Ducati">
                    </label>
                    <label class="form-label">
                        Quy cách
                        <input name="specification" placeholder="VD: Cái / Hộp / Bộ / Chiếc ...">
                    </label>
                    <label class="form-label">
                        Giá bán (VNĐ) *
                        <input name="price" type="number" min="0" step="1000" required placeholder="VD: 25000000">
                    </label>
                    <label class="form-label">
                        Hình ảnh
                        <input name="image" type="file" accept="image/*">
                    </label>
                    <label class="form-label">
                        Số lượng tồn kho *
                        <input name="stock" type="number" min="0" required placeholder="VD: 50">
                    </label>
                    <label class="form-label form-full" style="grid-column:1/-1">
                        Mô tả sản phẩm
                        <textarea name="description" rows="3"
                            style="padding:10px 14px;border:1.5px solid #e2e8f0;border-radius:10px;font-family:'Outfit',sans-serif;font-size:.92rem;resize:vertical;transition:var(--transition);"
                            placeholder="Nhập mô tả chi tiết sản phẩm (tính năng, thông số, lưu ý...)"></textarea>
                    </label>
                </div>
                <br>
                <button class="btn btn-primary" type="submit" name="add_product">
                    <i data-lucide="plus-circle"></i> Thêm sản phẩm
                </button>
            </form>
        </div>