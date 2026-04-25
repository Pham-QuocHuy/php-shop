<!-- ═══ FOOTER ═════════════════════════════════════════════════════ -->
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
                <li><a href="#">Về chúng tôi</a></li>
                <li><a href="#products">Sản phẩm &amp; Dịch vụ</a></li>
                <li><a href="#">Chính sách bảo mật</a></li>
                <li><a href="#">Điều khoản sử dụng</a></li>
            </ul>
        </div>
        <div class="footer-col">
            <h3>Thông Tin Liên Hệ</h3>
            <ul class="contact-info">
                <!-- <div id="map" style="height: 400px;"></div>

<script>
var map = L.map('map').setView([10.762622, 106.660172], 13); // TP.HCM

L.tileLayer('https://{s}.tile.openstreetmap.org/{z}/{x}/{y}.png', {
    attribution: '&copy; OpenStreetMap contributors'
}).addTo(map);
</script> -->
                <?php include '../includes/map.php'; ?>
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
                <div class="input-group"><i data-lucide="user"></i><input type="text" name="username"
                        placeholder="Tên đăng nhập" required></div>
                <div class="input-group"><i data-lucide="lock"></i><input type="password" name="password"
                        placeholder="Mật khẩu" required></div>
                <button type="submit" id="loginBtn" class="btn full"><span>Đăng nhập</span></button>

                <div class="auth-divider">
                    <span>Hoặc đăng nhập với</span>
                </div>

                <a href="google_login.php" class="btn btn-google full">
                    <img src="https://www.gstatic.com/firebasejs/ui/2.0.0/images/auth/google.svg" alt="Google">
                    <span>Đăng nhập qua Google</span>
                </a>
            </form>
        </div>
        <div id="tab-register" class="hidden">
            <form id="registerForm">
                <div class="auth-message" id="registerMessage"></div>
                <div class="input-group"><i data-lucide="user"></i><input type="text" name="username"
                        placeholder="Tên đăng nhập" required></div>
                <div class="input-group"><i data-lucide="mail"></i><input type="email" name="email" placeholder="Email"
                        required></div>
                <div class="input-group"><i data-lucide="lock"></i><input type="password" name="password"
                        placeholder="Mật khẩu" required></div>
                <div class="input-group"><i data-lucide="lock"></i><input type="password" name="confirm_password"
                        placeholder="Xác nhận mật khẩu" required></div>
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
            <div class="input-group"><i data-lucide="user"></i><input type="text" name="name" placeholder="Họ tên"
                    required></div>
            <div class="input-group"><i data-lucide="mail"></i><input type="email" name="email" placeholder="Email"
                    required></div>
            <div class="input-group textarea-group"><i data-lucide="message-circle"></i><textarea name="message"
                    rows="4" placeholder="Nội dung phản hồi" required></textarea></div>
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
            <div class="input-group"><i data-lucide="user"></i><input type="text" name="full_name"
                    placeholder="Tên người nhận" required></div>
            <div class="input-group"><i data-lucide="phone"></i><input type="tel" name="phone"
                    placeholder="Số điện thoại" required></div>
            <div class="input-group"><i data-lucide="map-pin"></i><input type="text" name="address"
                    placeholder="Địa chỉ giao hàng" required></div>
            <div class="input-group textarea-group"><i data-lucide="message-circle"></i><textarea name="note" rows="3"
                    placeholder="Ghi chú (không bắt buộc)"></textarea></div>
            <div style="display:flex;gap:10px;flex-wrap:wrap;">
                <button type="button" id="btnBackToCart" class="btn full">Quay lại giỏ hàng</button>
                <button type="submit" id="orderSubmitBtn" class="btn full">Xác nhận đặt hàng</button>
            </div>
        </form>
    </div>
</div>

<!-- Order Detail Modal (for Notifications) -->
<div id="orderDetailModalOverlay" class="modal-overlay">
    <div class="modal-content">
        <button class="close-modal" id="closeDetailModal" aria-label="Đóng"><i data-lucide="x"></i></button>
        <div class="order-detail-header">
            <h2 id="detailTitle">Chi tiết đơn hàng</h2>
            <p id="detailOrderId" class="text-muted">Mã đơn: #0</p>
        </div>
        <div id="orderDetailBody">
            <p style="text-align:center;padding:20px;">⏳ Đang tải thông tin...</p>
        </div>
        <div id="orderDetailActions" style="display:flex;gap:10px;margin-top:20px;">
            <!-- Buttons will be injected here -->
        </div>
    </div>
</div>

<!-- All Notifications Modal -->
<div id="allNotiModalOverlay" class="modal-overlay">
    <div class="modal-content all-noti-modal">
        <button class="close-modal" id="closeAllNotiModal" aria-label="Đóng"><i data-lucide="x"></i></button>
        <div class="order-detail-header">
            <h2>Tất cả thông báo</h2>
            <p class="text-muted">Danh sách thông báo đầy đủ của bạn</p>
        </div>
        <div id="allNotiBody" class="all-noti-grid" style="max-height: 400px; overflow-y: auto; padding-right: 10px;">
            <!-- Notifications will be injected here -->
        </div>
    </div>
</div>

<!-- Edit Product Modal (Admin only) -->
<div id="editProductModalOverlay" class="auth-modal-overlay">
    <div class="auth-modal" style="max-width: 600px;">
        <button id="closeEditProductModal" class="auth-modal-close" aria-label="Đóng"><i data-lucide="x"></i></button>
        <h2>Chỉnh sửa sản phẩm</h2>
        <p class="auth-sub">Cập nhật thông tin nhanh cho sản phẩm.</p>
        <form id="editProductForm" enctype="multipart/form-data">
            <input type="hidden" name="id" id="edit-p-id">
            <div class="auth-message" id="editProductMessage"></div>
            <div class="form-grid" style="display: grid; grid-template-columns: 1fr 1fr; gap: 15px;">
                <div class="input-group full" style="grid-column: span 2;">
                    <i data-lucide="package"></i>
                    <input type="text" name="name" id="edit-p-name" placeholder="Tên sản phẩm" required>
                </div>
                <div class="input-group">
                    <i data-lucide="tag"></i>
                    <input type="text" name="product_code" id="edit-p-code" placeholder="Mã sản phẩm" required>
                </div>
                <div class="input-group">
                    <i data-lucide="briefcase"></i>
                    <input type="text" name="brand" id="edit-p-brand" placeholder="Thương hiệu">
                </div>
                <div class="input-group">
                    <i data-lucide="layers"></i>
                    <input type="text" name="specification" id="edit-p-spec" placeholder="Quy cách">
                </div>
                <div class="input-group">
                    <i data-lucide="dollar-sign"></i>
                    <input type="number" name="price" id="edit-p-price" placeholder="Giá bán" required>
                </div>
                <div class="input-group">
                    <i data-lucide="database"></i>
                    <input type="number" name="stock" id="edit-p-stock" placeholder="Số lượng tồn" required>
                </div>
                <div class="input-group" style="grid-column: span 2;">
                    <i data-lucide="image"></i>
                    <input type="file" name="image" accept="image/*" style="padding-top: 10px;">
                </div>
                <div class="input-group textarea-group" style="grid-column: span 2;">
                    <i data-lucide="file-text"></i>
                    <textarea name="description" id="edit-p-desc" rows="3" placeholder="Mô tả sản phẩm"></textarea>
                </div>
            </div>
            <button type="submit" class="btn full" style="margin-top: 20px;">Lưu thay đổi</button>
        </form>
    </div>
</div>