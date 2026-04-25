<?php
// profile.php - User profile management page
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

// Fetch latest user data
$stmt = $pdo->prepare("SELECT * FROM users WHERE id = ?");
$stmt->execute([$user_id]);
$user_data = $stmt->fetch();

if (!$user_data) {
    session_destroy();
    header('Location: index.php');
    exit;
}

$site_name = "Phạm Quốc Huy";
?>
<!doctype html>
<html lang="vi">
<head>
    <meta charset="utf-8" />
    <meta name="viewport" content="width=device-width, initial-scale=1" />
    <title>Hồ sơ của tôi - <?php echo $site_name; ?></title>
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Outfit:wght@300;400;600;700&display=swap" rel="stylesheet">
    <script src="https://unpkg.com/lucide@latest"></script>
    <link rel="stylesheet" href="assets/style.css" />
    <link rel="stylesheet" href="assets/css/auth.css" />
</head>
<body>
    <!-- ═══ HEADER ═════════════════════════════════════════════════════ -->
    <?php include 'header.php'; ?>

    <main class="container">
        <div class="profile-container">
            <!-- Sidebar -->
            <aside class="profile-sidebar">
                <div class="profile-avatar-wrap">
                    <img id="avatar-preview" src="<?php echo ($user_data['avatar_path'] ?? '') ?: 'https://api.dicebear.com/7.x/avataaars/svg?seed=' . $user_data['username']; ?>" alt="Avatar">
                    <label for="avatar-input" class="btn-change-avatar" title="Thay đổi ảnh đại diện">
                        <i data-lucide="camera" style="width:20px;"></i>
                    </label>
                    <input type="file" id="avatar-input" accept="image/*" style="display:none;">
                </div>
                <h3><?php echo htmlspecialchars(($user_data['full_name'] ?? '') ?: $user_data['username']); ?></h3>
                <p><?php echo htmlspecialchars($user_data['email']); ?></p>
                <div style="margin-top:20px; border-top:1px solid #f1f5f9; padding-top:20px; text-align:left;">
                    <a href="orders_history.php" class="btn btn-outline" style="width:100%; margin-bottom:10px;">
                        <i data-lucide="package"></i> Đơn hàng của tôi
                    </a>
                </div>
            </aside>

            <!-- Main Content -->
            <section class="profile-main">
                <div class="profile-main-header">
                    <h2>Hồ sơ của tôi</h2>
                    <p class="text-muted">Quản lý thông tin hồ sơ để bảo mật tài khoản</p>
                </div>

                <form id="profileForm">
                    <div class="profile-form-grid">
                        <div class="form-group">
                            <label>Tên đăng nhập</label>
                            <input type="text" name="username" value="<?php echo htmlspecialchars($user_data['username']); ?>" required>
                        </div>
                        <div class="form-group">
                            <label>Họ và tên</label>
                            <input type="text" name="full_name" value="<?php echo htmlspecialchars($user_data['full_name'] ?? ''); ?>" placeholder="Nhập họ tên">
                        </div>
                        <div class="form-group">
                            <label>Email</label>
                            <input type="email" name="email" value="<?php echo htmlspecialchars($user_data['email']); ?>" placeholder="Nhập email">
                        </div>
                        <div class="form-group">
                            <label>Số điện thoại</label>
                            <input type="text" name="phone" value="<?php echo htmlspecialchars($user_data['phone'] ?? ''); ?>" placeholder="Nhập số điện thoại">
                        </div>
                        <div class="form-group">
                            <label>Ngày sinh</label>
                            <input type="date" name="birthday" value="<?php echo $user_data['birthday'] ?? ''; ?>">
                        </div>
                        <div class="form-group">
                            <label>Giới tính</label>
                            <div class="gender-select">
                                <label class="gender-option">
                                    <input type="radio" name="gender" value="male" <?php echo (($user_data['gender'] ?? '') === 'male') ? 'checked' : ''; ?>> Nam
                                </label>
                                <label class="gender-option">
                                    <input type="radio" name="gender" value="female" <?php echo (($user_data['gender'] ?? '') === 'female') ? 'checked' : ''; ?>> Nữ
                                </label>
                                <label class="gender-option">
                                    <input type="radio" name="gender" value="other" <?php echo (($user_data['gender'] ?? '') === 'other') ? 'checked' : ''; ?>> Khác
                                </label>
                            </div>
                        </div>
                    </div>

                    <div id="profileMessage" class="auth-message" style="margin-top:20px;"></div>

                    <div class="profile-actions">
                        <button type="submit" id="btnSaveProfile" class="btn btn-primary" style="padding:12px 30px;">
                            Lưu thay đổi
                        </button>
                    </div>
                </form>

                <!-- Change Password Section -->
                <div class="profile-main-header" style="margin-top: 40px; border-top: 1px solid #f1f5f9; padding-top: 30px;">
                    <h2>Bảo mật tài khoản</h2>
                    <p class="text-muted">Quản lý các thiết lập bảo mật cho tài khoản của bạn</p>
                </div>

                <?php if (!empty($user_data['google_id'])): ?>
                    <!-- Thông báo cho User Google -->
                    <div class="auth-message success" style="padding: 20px; display: flex; align-items: center; gap: 15px;">
                        <i data-lucide="info" style="color: var(--primary); width: 24px; height: 24px;"></i>
                        <div>
                            <strong style="display: block; margin-bottom: 4px;">Tài khoản liên kết Google</strong>
                            <p style="font-size: 0.85rem; color: var(--gray); margin: 0;">
                                Bạn đang đăng nhập bằng tài khoản Google. Hệ thống không yêu cầu mật khẩu riêng cho loại tài khoản này.
                            </p>
                        </div>
                    </div>
                <?php else: ?>
                    <form id="passwordForm">
                        <div class="profile-form-grid">
                            <div class="form-group">
                                <label>Mật khẩu hiện tại</label>
                                <input type="password" name="old_password" required placeholder="••••••••">
                            </div>
                            <div class="form-group" style="grid-column: span 1;">
                                <label>Mật khẩu mới</label>
                                <input type="password" id="new_password" name="new_password" required placeholder="••••••••">
                                <small class="text-muted" style="font-size: 0.75rem; display: block; margin-top: 5px;">
                                    Ít nhất 8 ký tự, bao gồm chữ hoa, thường, số và ký tự đặc biệt.
                                </small>
                            </div>
                            <div class="form-group">
                                <label>Xác nhận mật khẩu mới</label>
                                <input type="password" name="confirm_password" required placeholder="••••••••">
                            </div>
                        </div>

                        <div id="passwordMessage" class="auth-message" style="margin-top:20px;"></div>

                        <div class="profile-actions">
                            <button type="submit" id="btnChangePassword" class="btn btn-outline" style="padding:12px 30px;">
                                Đổi mật khẩu
                            </button>
                        </div>
                    </form>
                <?php endif; ?>
            </section>
        </div>
    </main>

    <!-- ═══ FOOTER ═════════════════════════════════════════════════════ -->
    <?php include 'footer.php'; ?>

    <!-- ═══ SCRIPTS ═════════════════════════════════════════════════════ -->
    <script src="assets/js/main.js"></script>
    <script>
        // Avatar preview logic
        const avatarInput = document.getElementById('avatar-input');
        const avatarPreview = document.getElementById('avatar-preview');

        avatarInput.addEventListener('change', function(e) {
            const file = e.target.files[0];
            if (file) {
                const reader = new FileReader();
                reader.onload = function(e) {
                    avatarPreview.src = e.target.result;
                }
                reader.readAsDataURL(file);
                
                // Tự động upload avatar luôn
                uploadAvatar(file);
            }
        });

        async function uploadAvatar(file) {
            const fd = new FormData();
            fd.append('action', 'update_avatar');
            fd.append('avatar', file);

            try {
                const res = await fetch('api_profile.php', { method: 'POST', body: fd });
                const data = await res.json();
                if (data.success) {
                    showToast('Cập nhật ảnh đại diện thành công');
                    // Cập nhật cả avatar trên header
                    const headerAvatar = document.querySelector('.header-avatar');
                    if(headerAvatar) headerAvatar.src = data.avatar_path;
                } else {
                    showToast(data.message, 'error');
                }
            } catch (err) {
                showToast('Lỗi tải ảnh lên', 'error');
            }
        }

        // Profile form submit logic
        document.getElementById('profileForm').addEventListener('submit', async function(e) {
            e.preventDefault();
            const btn = document.getElementById('btnSaveProfile');
            const msg = document.getElementById('profileMessage');
            const origText = btn.textContent;
            
            btn.disabled = true;
            btn.textContent = 'Đang lưu...';
            msg.className = 'auth-message';
            msg.textContent = '';

            const fd = new FormData(this);
            fd.append('action', 'update_profile');

            try {
                const res = await fetch('api_profile.php', { method: 'POST', body: fd });
                const data = await res.json();
                
                msg.classList.add(data.success ? 'success' : 'error');
                msg.textContent = data.message;
                
                if (data.success) {
                    showToast('🎉 Hồ sơ đã được cập nhật!');
                    setTimeout(() => { window.location.reload(); }, 1500);
                }
            } catch (err) {
                msg.classList.add('error');
                msg.textContent = 'Lỗi kết nối. Vui lòng thử lại.';
            } finally {
                btn.disabled = false;
                btn.textContent = origText;
            }
        });

        // Password change logic
        const passwordForm = document.getElementById('passwordForm');
        if (passwordForm) {
            passwordForm.addEventListener('submit', async function(e) {
                e.preventDefault();
                const btn = document.getElementById('btnChangePassword');
            const msg = document.getElementById('passwordMessage');
            const origText = btn.textContent;
            
            const newPass = this.new_password.value;
            const confirmPass = this.confirm_password.value;

            // Password complexity check: 8+ chars, upper, lower, digit, special
            const passwordRegex = /^(?=.*[a-z])(?=.*[A-Z])(?=.*\d)(?=.*[@$!%*?&])[A-Za-z\d@$!%*?&]{8,}$/;
            if (!passwordRegex.test(newPass)) {
                msg.className = 'auth-message error';
                msg.textContent = 'Mật khẩu phải có ít nhất 8 ký tự, bao gồm chữ hoa, chữ thường, số và ký tự đặc biệt.';
                return;
            }

            if (newPass !== confirmPass) {
                msg.className = 'auth-message error';
                msg.textContent = 'Mật khẩu xác nhận không khớp.';
                return;
            }

            btn.disabled = true;
            btn.textContent = 'Đang xử lý...';
            msg.className = 'auth-message';
            msg.textContent = '';

            const fd = new FormData(this);
            fd.append('action', 'change_password');

            try {
                const res = await fetch('api_profile.php', { method: 'POST', body: fd });
                const data = await res.json();
                
                msg.classList.add(data.success ? 'success' : 'error');
                msg.textContent = data.message;
                
                if (data.success) {
                    showToast('✅ Đã đổi mật khẩu thành công!');
                    this.reset();
                }
            } catch (err) {
                msg.classList.add('error');
                msg.textContent = 'Lỗi kết nối. Vui lòng thử lại.';
            } finally {
                btn.disabled = false;
                btn.textContent = origText;
            }
        });
    </script>
</body>
</html>
