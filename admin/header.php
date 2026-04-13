<!-- Top Bar -->
    <div class="admin-top-bar">
        <h1><i data-lucide="layout-dashboard"></i> Admin Dashboard</h1>
        <div class="top-actions">
            <span style="color:var(--gray);font-size:.9rem;">
                Xin chào, <strong><?php echo htmlspecialchars($_SESSION['username']); ?></strong>
            </span>
            <a href="../index.php" class="btn btn-outline btn-sm">
                <i data-lucide="home"></i> Trang chủ
            </a>
            <!-- Admin Notifications -->
            <div class="notification-wrap" style="position:relative;">
                <button id="btnOpenAdminNoti" class="btn btn-outline btn-sm" aria-label="Thông báo">
                    <i data-lucide="bell"></i>
                    <span id="admin-noti-count" class="badge-count" style="display:none;">0</span>
                </button>
                <div id="adminNotiDropdown" class="noti-dropdown">
                    <div class="noti-header">
                        <span>Lưu ý mới</span>
                        <i data-lucide="bell-ring" style="width:18px;color:var(--primary)"></i>
                    </div>
                    <div id="adminNotiList" class="noti-list">
                        <div class="noti-empty-state">
                            <i data-lucide="loader-2" class="animate-spin"></i>
                            <p>Đang tải...</p>
                        </div>
                    </div>
                    <div class="noti-footer">
                        <a href="javascript:void(0)" class="btn-view-all" id="btnViewAllAdminNoti">Xem tất cả thông báo</a>
                    </div>
                </div>
            </div>

<!-- Modal Xem Tất Cả Thông Báo -->
<div id="modalAllNoti" class="modal-backdrop">
    <div class="modal-container">
        <div class="modal-header">
            <h3><i data-lucide="bell"></i> Tất cả thông báo</h3>
            <button class="modal-close" onclick="closeNotiModal()"><i data-lucide="x"></i></button>
        </div>
        <div class="modal-body">
            <div id="modalNotiList" class="noti-list" style="max-height: 60vh;">
                <!-- Content injected here -->
            </div>
        </div>
        <div class="modal-footer">
            <div class="modal-actions">
                <button class="btn btn-outline btn-sm" onclick="markAllAdminRead()">
                    <i data-lucide="check-check"></i> Đọc tất cả
                </button>
                <button class="btn btn-danger btn-sm" onclick="deleteAllAdminNoti()">
                    <i data-lucide="trash-2"></i> Xóa hết
                </button>
            </div>
        </div>
    </div>
</div>

<script>
// ─── ADMIN NOTIFICATIONS (ENHANCED) ────────────────────────
(function() {
    const btnOpenAdminNoti = document.getElementById('btnOpenAdminNoti');
    const adminNotiDropdown = document.getElementById('adminNotiDropdown');
    const adminNotiList = document.getElementById('adminNotiList');
    const adminNotiCount = document.getElementById('admin-noti-count');
    const modalAllNoti = document.getElementById('modalAllNoti');
    const modalNotiList = document.getElementById('modalNotiList');

    if (btnOpenAdminNoti) {
        btnOpenAdminNoti.onclick = (e) => {
            e.stopPropagation();
            const isActive = adminNotiDropdown.classList.toggle('active');
            if (isActive) loadAdminNotis();
        };
        
        document.addEventListener('click', () => adminNotiDropdown.classList.remove('active'));
        adminNotiDropdown.onclick = (e) => e.stopPropagation();
        
        setInterval(refreshAdminNotiCount, 30000);
        refreshAdminNotiCount();
    }

    async function refreshAdminNotiCount() {
        try {
            const res = await fetch('api_admin.php?action=get_notifications');
            const data = await res.json();
            if (data.success) {
                if (data.unread_count > 0) {
                    adminNotiCount.textContent = data.unread_count;
                    adminNotiCount.style.display = 'flex';
                } else {
                    adminNotiCount.style.display = 'none';
                }
            }
        } catch(e){}
    }

    function createNotiHtml(n) {
        return `
            <div class="noti-item ${n.is_read ? '' : 'unread'}" onclick="markAdminRead(event, ${n.id}, ${n.order_id})">
                <button class="btn-delete-noti" title="Xóa" onclick="deleteAdminNoti(event, ${n.id})">
                    <i data-lucide="x" style="width:16px;height:16px;"></i>
                </button>
                <h4>${n.title}</h4>
                <p>${n.message}</p>
                <span><i data-lucide="clock" style="width:12px;height:12px;"></i> ${new Date(n.created_at).toLocaleString('vi-VN')}</span>
            </div>
        `;
    }

    async function loadAdminNotis(isModal = false) {
        const targetList = isModal ? modalNotiList : adminNotiList;
        if(!targetList) return;
        
        targetList.innerHTML = '<div class="noti-empty-state"><p>⌛ Đang tải...</p></div>';
        
        try {
            const url = isModal ? 'api_admin.php?action=get_notifications&all=1' : 'api_admin.php?action=get_notifications';
            const res = await fetch(url);
            const data = await res.json();
            
            if (data.success && data.notifications.length > 0) {
                targetList.innerHTML = data.notifications.map(n => createNotiHtml(n)).join('');
                if(window.lucide) lucide.createIcons();
            } else {
                targetList.innerHTML = '<div class="noti-empty-state"><i data-lucide="bell-off"></i><p>Không có thông báo nào.</p></div>';
                if(window.lucide) lucide.createIcons();
            }
        } catch(e) {
            targetList.innerHTML = '<div class="noti-empty-state"><p style="color:red;">Lỗi tải dữ liệu.</p></div>';
        }
    }

    window.closeNotiModal = () => {
        modalAllNoti.classList.remove('active');
        setTimeout(() => modalAllNoti.style.display = 'none', 300);
    };

    document.getElementById('btnViewAllAdminNoti')?.addEventListener('click', () => {
        adminNotiDropdown.classList.remove('active');
        modalAllNoti.style.display = 'flex';
        setTimeout(() => modalAllNoti.classList.add('active'), 10);
        loadAdminNotis(true);
    });

    // Cần cho phép click vào backdrop để đóng modal
    modalAllNoti.onclick = (e) => {
        if(e.target === modalAllNoti) closeNotiModal();
    };

    window.deleteAdminNoti = async (e, id) => {
        e.stopPropagation();
        if (!confirm('Xóa thông báo này?')) return;
        const fd = new FormData();
        fd.append('id', id);
        try {
            const res = await fetch('api_admin.php?action=delete_notification', { method: 'POST', body: fd });
            const data = await res.json();
            if (data.success) {
                loadAdminNotis(modalAllNoti.classList.contains('active'));
                refreshAdminNotiCount();
            }
        } catch(err) {}
    };

    window.markAdminRead = async (e, id, orderId) => {
        e.stopPropagation();
        const fd = new FormData();
        fd.append('id', id);
        await fetch('api_admin.php?action=mark_read', { method: 'POST', body: fd });
        window.location.href = 'index.php?highlight_order=' + orderId + '#orders';
    };

    window.markAllAdminRead = async () => {
        if(!confirm('Đánh dấu tất cả là đã đọc?')) return;
        try {
            const res = await fetch('api_admin.php?action=mark_all_read', { method: 'POST' });
            const data = await res.json();
            if(data.success) {
                loadAdminNotis(true);
                refreshAdminNotiCount();
            }
        } catch(e){}
    };

    window.deleteAllAdminNoti = async () => {
        if(!confirm('Xóa toàn bộ thông báo của Admin? Hành động này không thể hoàn tác.')) return;
        try {
            const res = await fetch('api_admin.php?action=delete_all_notifications', { method: 'POST' });
            const data = await res.json();
            if(data.success) {
                loadAdminNotis(true);
                refreshAdminNotiCount();
            }
        } catch(e){}
    };
})();
</script>


            <form method="POST" action="../auth.php" style="display:inline;">
                <input type="hidden" name="action" value="logout">
                <a href="../auth.php?action=logout" class="btn-danger btn-sm">
                    <i data-lucide="log-out"></i> Đăng xuất
                </a>
            </form>
        </div>
    </div>
    
                <!-- <button type="submit" class="btn-danger btn-sm">
                    <i data-lucide="log-out"></i> Đăng xuất
                </button> -->