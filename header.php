<!-- ═══ HEADER ═════════════════════════════════════════════════════ -->
    <header class="site-header">
        <div class="container header-content">
            <!-- Logo -->
            <div class="logo-area">
                <img src="https://api.dicebear.com/7.x/bottts/svg?seed=Vina" alt="Logo" class="logo-img">
                <span class="logo-text">Phạm Quốc<span>Huy</span></span>
            </div>

            <!-- Nav -->
            <nav class="main-nav">
                <ul>
                    <li><a href="index.php" class="active">Trang chủ</a></li>
                    <li><a href="#products">Sản phẩm</a>
                        <ul class="submenu">
                            <li><a href="#top_products">Bán chạy</a></li>
                            <li><a href="#discount">Giảm giá</a></li>
                            <li><a href="#type_one">Tự đặt tên</a></li>
                            <li><a href="#type_two">Tự đặt tên 2</a></li>
                            
                        </ul>
                    </li>
                    <li><a href="#" id="btnOpenFeedback">Liên hệ</a></li>
                    <?php if ($is_admin): ?>
                        <li><a href="admin/index.php" style="color:var(--accent);font-weight:700;">⚙ Quản trị</a></li>
                    <?php endif; ?>
                </ul>
            </nav>

            <!-- Search -->
            <div class="search-bar">
                <form action="search.php" method="GET">
                    <input type="text" name="q" placeholder="Tìm kiếm sản phẩm..." autocomplete="off">
                    <button type="submit" aria-label="Tìm kiếm">
                        <i data-lucide="search"></i>
                    </button>
                </form>
            </div>

            <!-- Auth Controls -->
            <div class="header-auth">
                <?php if ($is_logged): ?>
                    <?php if (!$is_admin): ?>
                        <!-- Notification bell -->
                        <div class="notification-wrap" style="position:relative;">
                            <button id="btnOpenNoti" class="btn btn-outline btn-sm" aria-label="Thông báo">
                                <i data-lucide="bell"></i>
                                <span id="noti-count" class="badge-count" style="display:none;">0</span>
                            </button>
                            <div id="notiDropdown" class="noti-dropdown">
                                <div class="noti-header">Thông báo</div>
                                <div id="notiList" class="noti-list">
                                    <p style="padding:15px;text-align:center;color:var(--gray);">Đang tải...</p>
                                </div>
                                <div class="noti-footer">
                                    <a href="javascript:void(0)" class="btn-view-all" id="btnViewAllNoti">Xem tất cả</a>
                                </div>
                            </div>
                        </div>
                        <!-- Cart icon -->
                        <button id="btnOpenCart" class="btn btn-outline btn-sm" aria-label="Giỏ hàng">
                            <i data-lucide="shopping-cart"></i>
                            <span id="cart-count">0</span>
                        </button>
                    <?php endif; ?>
                    <!-- User Dropdown -->
                    <?php
                        // Fetch avatar from DB for header
                        $header_avatar = 'https://api.dicebear.com/7.x/avataaars/svg?seed=' . $username;
                        if (isset($pdo) && isset($_SESSION['user_id'])) {
                            $stmt_head = $pdo->prepare("SELECT avatar_path FROM users WHERE id = ?");
                            $stmt_head->execute([$_SESSION['user_id']]);
                            $row_head = $stmt_head->fetch();
                            if ($row_head && $row_head['avatar_path']) {
                                $header_avatar = $row_head['avatar_path'];
                            }
                        }
                    ?>
                    <div class="user-dropdown-wrap">
                        <div class="user-info">
                            <img src="<?php echo $header_avatar; ?>" alt="Avatar" class="header-avatar">
                            <span><?php echo $username; ?></span>
                            <span class="user-badge <?php echo $is_admin ? 'admin' : ''; ?>">
                                <?php echo $is_admin ? 'Admin' : 'User'; ?>
                            </span>
                        </div>
                        <ul class="user-dropdown">
                            <li><a href="profile.php"><i data-lucide="user" style="width:16px;"></i> Tài khoản của tôi</a></li>
                            <?php if (!$is_admin): ?>
                                <li><a href="orders_history.php"><i data-lucide="package" style="width:16px;"></i> Đơn hàng của tôi</a></li>
                            <?php endif; ?>
                            <li class="divider"></li>
                            <li><a href="javascript:void(0)" id="btnLogout"><i data-lucide="log-out" style="width:16px;"></i> Đăng xuất</a></li>
                        </ul>
                    </div>
                <?php else: ?>
                    <button id="btnOpenAuth" class="btn btn-primary btn-sm">
                        <i data-lucide="log-in"></i> Đăng nhập
                    </button>
                <?php endif; ?>
            </div>
        </div>
    </header>