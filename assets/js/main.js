// assets/main.js

document.addEventListener('DOMContentLoaded', () => {
    lucide.createIcons();

    // ── Helpers ───────────────────────────────────────────────
    function openModal(id) {
        document.getElementById(id)?.classList.add('active');
        document.body.style.overflow = 'hidden';
    }
    function closeModal(id) {
        document.getElementById(id)?.classList.remove('active');
        document.body.style.overflow = '';
    }
    function showToast(msg, type = 'success') {
        let t = document.getElementById('globalToast');
        if (!t) {
            t = document.createElement('div');
            t.id = 'globalToast';
            t.style.cssText = `position:fixed;bottom:30px;right:30px;z-index:9999;
                padding:14px 22px;border-radius:12px;font-weight:600;
                font-family:'Outfit',sans-serif;font-size:.9rem;
                box-shadow:0 10px 30px rgba(0,0,0,.15);
                transition:all .3s ease;opacity:0;transform:translateY(20px);max-width:320px;`;
            document.body.appendChild(t);
        }
        t.textContent = msg;
        t.style.background = type === 'success' ? '#10b981' : '#ef4444';
        t.style.color = '#fff';
        t.style.opacity = '1';
        t.style.transform = 'translateY(0)';
        clearTimeout(t._timer);
        t._timer = setTimeout(() => { t.style.opacity = '0'; t.style.transform = 'translateY(20px)'; }, 3000);
    }
    window.showToast = showToast;

    function setCartBadge(count) {
        const badge = document.getElementById('cart-count');
        if (badge) badge.textContent = count;
    }

    async function refreshCartCount() {
        const badge = document.getElementById('cart-count');
        if (!badge) return;

        const fd = new FormData();
        fd.append('action', 'get_count');

        try {
            const res = await fetch('cart.php', { method: 'POST', body: fd });
            const data = await res.json();
            if (data.success && typeof data.cart_count !== 'undefined') {
                setCartBadge(data.cart_count);
            }
        } catch (err) {
            // ignore network failures; badge remains as-is
        }
    }

    // Đóng modal khi click ngoài
    document.querySelectorAll('.auth-modal-overlay').forEach(ov => {
        ov.addEventListener('click', e => {
            if (e.target === ov) { ov.classList.remove('active'); document.body.style.overflow = ''; }
        });
    });

    // ── Auth Modal ────────────────────────────────────────────
    document.getElementById('btnOpenAuth')?.addEventListener('click', () => openModal('authModalOverlay'));
    document.getElementById('closeModal')?.addEventListener('click', () => closeModal('authModalOverlay'));

    document.querySelectorAll('.auth-tab').forEach(tab => {
        tab.addEventListener('click', () => {
            document.querySelectorAll('.auth-tab').forEach(t => t.classList.remove('active'));
            tab.classList.add('active');
            const target = tab.dataset.tab;
            document.getElementById('tab-login').classList.toggle('hidden', target !== 'login');
            document.getElementById('tab-register').classList.toggle('hidden', target !== 'register');
        });
    });

    async function postForm(url, formData, msgEl, btn, successCb) {
        const span = btn.querySelector('span');
        const origLabel = btn.dataset.label || span?.textContent || 'Gửi';
        btn.disabled = true;
        if (span) span.textContent = 'Đang xử lý...';
        msgEl.className = 'auth-message';
        msgEl.textContent = '';
        try {
            const res = await fetch(url, { method: 'POST', body: formData });
            const data = await res.json();
            msgEl.classList.add(data.success ? 'success' : 'error');
            msgEl.textContent = data.message;
            if (data.success && successCb) successCb(data);
        } catch {
            msgEl.classList.add('error');
            msgEl.textContent = 'Lỗi kết nối. Vui lòng thử lại.';
        } finally {
            btn.disabled = false;
            if (span) span.textContent = origLabel;
        }
    }

    document.getElementById('loginForm')?.addEventListener('submit', async e => {
        e.preventDefault();
        const fd = new FormData(e.target);
        fd.set('action', 'login');
        const btn = document.getElementById('loginBtn');
        btn.dataset.label = 'Đăng Nhập';
        await postForm('auth.php', fd, document.getElementById('loginMessage'), btn, () => {
            setTimeout(() => { closeModal('authModalOverlay'); window.location.reload(); }, 1000);
        });
    });

    document.getElementById('registerForm')?.addEventListener('submit', async e => {
        e.preventDefault();
        const fd = new FormData(e.target);
        fd.set('action', 'register');
        const btn = document.getElementById('registerBtn');
        btn.dataset.label = 'Đăng Ký';
        await postForm('auth.php', fd, document.getElementById('registerMessage'), btn, () => {
            setTimeout(() => { document.querySelector('[data-tab="login"]').click(); e.target.reset(); }, 1500);
        });
    });

    document.getElementById('btnLogout')?.addEventListener('click', async () => {
        const fd = new FormData();
        fd.append('action', 'logout');
        const res = await fetch('auth.php', { method: 'POST', body: fd });
        const d = await res.json();
        if (d.success) window.location.reload();
    });

    // ── Feedback Modal ────────────────────────────────────────
    document.getElementById('btnOpenFeedback')?.addEventListener('click', (e) => { e.preventDefault(); openModal('feedbackModalOverlay'); });
    document.getElementById('closeFeedbackModal')?.addEventListener('click', () => closeModal('feedbackModalOverlay'));
    document.getElementById('feedbackForm')?.addEventListener('submit', async e => {
        e.preventDefault();
        const fd = new FormData(e.target);
        const btn = e.target.querySelector('[type="submit"]');
        btn.dataset.label = 'Gửi Phản Hồi';
        await postForm('feedback.php', fd, document.getElementById('feedbackMessage'), btn, () => {
            setTimeout(() => { e.target.reset(); closeModal('feedbackModalOverlay'); }, 1500);
        });
    });

    // ══════════════════════════════════════════════════════════
    // ── CART MODAL ────────────────────────────────────────────
    // ══════════════════════════════════════════════════════════
    document.getElementById('btnOpenCart')?.addEventListener('click', () => { openModal('cartModalOverlay'); loadCart(); });
    document.getElementById('closeCartModal')?.addEventListener('click', () => closeModal('cartModalOverlay'));

    refreshCartCount();

    async function loadCart() {
        const cartEl = document.getElementById('cartItems');
        const totalEl = document.getElementById('cartTotal');
        const buyEl = document.getElementById('cartBuyBtn');
        cartEl.innerHTML = '<p class="auth-sub" style="text-align:center;padding:20px 0;">⏳ Đang tải...</p>';
        if (totalEl) totalEl.style.display = 'none';
        if (buyEl) buyEl.style.display = 'none';

        const fd = new FormData();
        fd.append('action', 'list');
        try {
            const res = await fetch('cart.php', { method: 'POST', body: fd });
            const data = await res.json();

            if (!data.success) {
                cartEl.innerHTML = `<p class="auth-message error">${data.message}</p>`; return;
            }
            if (!data.items || data.items.length === 0) {
                cartEl.innerHTML = '<p class="auth-sub" style="text-align:center;padding:30px 0;">🛒 Giỏ hàng trống.</p>';
                setCartBadge(0);
                return;
            }

            let total = 0;
            let cartCount = 0;
            cartEl.innerHTML = data.items.map(item => {
                const price = parseFloat(item.price) || 0;
                const qty = parseInt(item.quantity) || 1;
                const stock = parseInt(item.stock) || 0;
                const subtotal = price * qty;
                total += subtotal;
                cartCount += qty;
                return `
                <div class="cart-item" data-product-id="${item.product_id}">
                    <img src="${item.image_path || 'images/product1.png'}" alt="${item.name}"
                         onerror="this.src='https://placehold.co/64x64/f1f5f9/94a3b8?text=?'">
                    <div class="cart-item-info">
                        <h4>${item.name}</h4>
                        <span class="cart-item-price">${price.toLocaleString('vi-VN')}đ</span>
                        <div class="cart-qty-wrap">
                            <button class="qty-btn qty-minus" data-product-id="${item.product_id}" data-current="${qty}">−</button>
                            <span class="qty-val">${qty}</span>
                            <button class="qty-btn qty-plus" data-product-id="${item.product_id}" data-current="${qty}" data-stock="${stock}">+</button>
                        </div>
                        <span class="cart-subtotal">= ${subtotal.toLocaleString('vi-VN')}đ</span>
                    </div>
                    <button class="cart-remove" data-product-id="${item.product_id}" aria-label="Xóa">
                        <i data-lucide="trash-2"></i>
                    </button>
                </div>`;
            }).join('');

            if (totalEl) {
                totalEl.innerHTML = `<span>Tổng cộng:</span> <strong>${total.toLocaleString('vi-VN')}đ</strong>`;
                totalEl.style.display = 'flex';
            }
            if (buyEl) buyEl.style.display = 'block';
            setCartBadge(cartCount);

            lucide.createIcons();
            bindCartEvents();

        } catch (err) {
            cartEl.innerHTML = '<p class="auth-message error">Không thể tải giỏ hàng.</p>';
        }
    }

    function bindCartEvents() {
        // Xóa sản phẩm
        document.querySelectorAll('.cart-remove').forEach(btn => {
            btn.addEventListener('click', async () => {
                const fd = new FormData();
                fd.append('action', 'remove');
                fd.append('product_id', btn.dataset.productId);
                const res = await fetch('cart.php', { method: 'POST', body: fd });
                const data = await res.json();
                if (data.success) { showToast('Đã xóa khỏi giỏ hàng'); loadCart(); }
            });
        });

        // Giảm số lượng
        document.querySelectorAll('.qty-minus').forEach(btn => {
            btn.addEventListener('click', async () => {
                const cur = parseInt(btn.dataset.current);
                if (cur <= 1) {
                    // Xóa luôn nếu qty = 1
                    const fd = new FormData();
                    fd.append('action', 'remove');
                    fd.append('product_id', btn.dataset.productId);
                    await fetch('cart.php', { method: 'POST', body: fd });
                    loadCart(); return;
                }
                await updateQty(btn.dataset.productId, cur - 1);
            });
        });

        // Tăng số lượng
        document.querySelectorAll('.qty-plus').forEach(btn => {
            btn.addEventListener('click', async () => {
                const cur = parseInt(btn.dataset.current);
                const stock = parseInt(btn.dataset.stock);
                if (cur >= stock) { showToast(`Chỉ còn ${stock} sản phẩm trong kho`, 'error'); return; }
                await updateQty(btn.dataset.productId, cur + 1);
            });
        });
    }

    async function updateQty(productId, qty) {
        const fd = new FormData();
        fd.append('action', 'update_qty');
        fd.append('product_id', productId);
        fd.append('quantity', qty);
        const res = await fetch('cart.php', { method: 'POST', body: fd });
        const data = await res.json();
        if (data.success) loadCart();
        else showToast(data.message, 'error');
    }

    // ══════════════════════════════════════════════════════════
    // ── NÚT MUA HÀNG → mở Order Modal ────────────────────────
    // ══════════════════════════════════════════════════════════
    document.getElementById('cartBuyBtn')?.addEventListener('click', async () => {
        closeModal('cartModalOverlay');
        await loadOrderSummary();
        openModal('orderModalOverlay');
    });

    async function loadOrderSummary() {
        const summaryEl = document.getElementById('orderSummaryItems');
        const totalEl = document.getElementById('orderSummaryTotal');
        if (!summaryEl) return;

        const fd = new FormData();
        fd.append('action', 'get_cart_summary');
        const res = await fetch('order.php', { method: 'POST', body: fd });
        const data = await res.json();
        if (!data.success || !data.items) return;

        summaryEl.innerHTML = data.items.map(item => `
            <div class="order-summary-row">
                <span class="order-summary-name">${item.name} <em>x${item.quantity}</em></span>
                <span class="order-summary-price">${(item.price * item.quantity).toLocaleString('vi-VN')}đ</span>
            </div>`).join('');

        if (totalEl) totalEl.textContent = parseFloat(data.total).toLocaleString('vi-VN') + 'đ';
    }

    // ── Đặt hàng submit ───────────────────────────────────────
    document.getElementById('orderForm')?.addEventListener('submit', async e => {
        e.preventDefault();
        const fd = new FormData(e.target);
        fd.set('action', 'place_order');
        const btn = document.getElementById('orderSubmitBtn');
        const msg = document.getElementById('orderMessage');
        const origText = btn.textContent;

        btn.disabled = true;
        btn.textContent = 'Đang xử lý...';
        msg.className = 'auth-message';
        msg.textContent = '';

        try {
            const res = await fetch('order.php', { method: 'POST', body: fd });
            const data = await res.json();
            msg.classList.add(data.success ? 'success' : 'error');
            msg.textContent = data.message;
            if (data.success) {
                e.target.reset();
                setTimeout(() => {
                    closeModal('orderModalOverlay');
                    showToast('🎉 Đặt hàng thành công!', 'success');
                    // Refresh trang để cập nhật stock hiển thị
                    window.location.reload();
                }, 2000);
            }
        } catch {
            msg.classList.add('error');
            msg.textContent = 'Lỗi kết nối. Vui lòng thử lại.';
        } finally {
            btn.disabled = false;
            btn.textContent = origText;
        }
    });

    document.getElementById('closeOrderModal')?.addEventListener('click', () => closeModal('orderModalOverlay'));
    document.getElementById('btnBackToCart')?.addEventListener('click', () => {
        closeModal('orderModalOverlay');
        openModal('cartModalOverlay');
        loadCart();
    });

    // ══════════════════════════════════════════════════════════
    // ── Add to Cart (nút trên product card) ───────────────────
    // ══════════════════════════════════════════════════════════
    function setupAddToCartBtn(btn) {
        btn.addEventListener('click', async () => {
            const card = btn.closest('.product-card');
            const productId = card?.dataset.productId;
            if (!productId || productId === '0') {
                showToast('Sản phẩm demo — vui lòng thêm SP thật từ Admin.', 'error'); return;
            }
            // Lấy số lượng từ input nếu có
            const qtyInput = card.querySelector('.qty-input-card');
            const qty = qtyInput ? parseInt(qtyInput.value) || 1 : 1;

            const fd = new FormData();
            fd.append('action', 'add');
            fd.append('product_id', productId);
            fd.append('quantity', qty);

            btn.disabled = true;
            const span = btn.querySelector('span');
            const orig = span?.textContent || '';
            if (span) span.textContent = '...';

            try {
                const res = await fetch('cart.php', { method: 'POST', body: fd });
                const data = await res.json();
                showToast(data.message, data.success ? 'success' : 'error');
                // cập nhật số lượng trên icon giỏ hàng
                if (data.success && typeof data.cart_count !== 'undefined') {
                    document.getElementById('cart-count').textContent = data.cart_count;
                }
            } finally {
                btn.disabled = false;
                if (span) span.textContent = orig;
            }
        });
    }

    document.querySelectorAll('.btn-cart, .btn-cart-icon').forEach(setupAddToCartBtn);

    // ── Banner Slider ─────────────────────────────────────────
    const slides = document.querySelectorAll('.slide');
    const dots = document.querySelectorAll('.dot');
    let current = 0;

    function showSlide(idx) {
        slides.forEach(s => s.classList.remove('active'));
        dots.forEach(d => d.classList.remove('active'));
        if (slides[idx]) slides[idx].classList.add('active');
        if (dots[idx]) dots[idx].classList.add('active');
    }

    let timer = setInterval(() => { current = (current + 1) % slides.length; showSlide(current); }, 2000);
    document.getElementById('slider')?.addEventListener('mouseenter', () => clearInterval(timer));
    document.getElementById('slider')?.addEventListener('mouseleave', () => {
        timer = setInterval(() => { current = (current + 1) % slides.length; showSlide(current); }, 2000);
    });
    dots.forEach((dot, i) => dot.addEventListener('click', () => { current = i; showSlide(i); clearInterval(timer); timer = setInterval(() => { current = (current + 1) % slides.length; showSlide(current); }, 2000); }));
    // ══════════════════════════════════════════════════════════
    // ── NOTIFICATIONS ──────────────────────────────────────────
    // ══════════════════════════════════════════════════════════
    const btnOpenNoti = document.getElementById('btnOpenNoti');
    const notiDropdown = document.getElementById('notiDropdown');
    const notiList = document.getElementById('notiList');
    const notiCount = document.getElementById('noti-count');

    if (btnOpenNoti) {
        btnOpenNoti.addEventListener('click', (e) => {
            e.stopPropagation();
            notiDropdown.classList.toggle('active');
            if (notiDropdown.classList.contains('active')) {
                loadNotifications();
            }
        });
        document.addEventListener('click', () => notiDropdown.classList.remove('active'));
        notiDropdown.addEventListener('click', (e) => e.stopPropagation());

        // Polling nhẹ mỗi 30s
        setInterval(refreshNotiCount, 30000);
        refreshNotiCount();
    }

    async function refreshNotiCount() {
        try {
            const res = await fetch('api_user_order.php?action=get_notifications');
            const data = await res.json();
            if (data.success) {
                if (data.unread_count > 0) {
                    notiCount.textContent = data.unread_count;
                    notiCount.style.display = 'block';
                } else {
                    notiCount.style.display = 'none';
                }
            }
        } catch (e) { }
    }

    async function loadNotifications() {
        notiList.innerHTML = '<p style="padding:15px;text-align:center;">⌛ Đang tải...</p>';
        try {
            const res = await fetch('api_user_order.php?action=get_notifications');
            const data = await res.json();
            if (data.success && data.notifications.length > 0) {
                notiList.innerHTML = data.notifications.map(n => `
                    <div class="noti-item ${n.is_read ? '' : 'unread'}" data-id="${n.id}" data-order-id="${n.order_id}">
                        <button class="btn-delete-noti" onclick="deleteNoti(event, ${n.id})"><i data-lucide="x"></i></button>
                        <h4>${n.title}</h4>
                        <p>${n.message}</p>
                        <span>${new Date(n.created_at).toLocaleString('vi-VN')}</span>
                    </div>
                `).join('');
                bindNotiEvents();
                lucide.createIcons();
            } else {
                notiList.innerHTML = '<p style="padding:15px;text-align:center;color:var(--gray);">Không có thông báo nào.</p>';
            }
        } catch (e) {
            notiList.innerHTML = '<p style="color:red;padding:15px;">Lỗi tải dữ liệu.</p>';
        }
    }

    window.deleteNoti = async (e, id) => {
        e.stopPropagation();
        if (!confirm('Xóa thông báo này?')) return;
        const fd = new FormData();
        fd.append('action', 'delete_notification');
        fd.append('id', id);
        try {
            const res = await fetch('api_user_order.php', { method: 'POST', body: fd });
            const data = await res.json();
            if (data.success) {
                loadNotifications();
                refreshNotiCount();
                if (document.getElementById('allNotiModalOverlay').classList.contains('active')) {
                    loadAllNotifications();
                }
            }
        } catch (err) { }
    };

    function bindNotiEvents() {
        document.querySelectorAll('.noti-item').forEach(item => {
            item.onclick = async (e) => {
                const id = item.dataset.id;
                const orderId = item.dataset.orderId;

                // Mark as read
                if (item.classList.contains('unread')) {
                    const fd = new FormData();
                    fd.append('action', 'mark_read');
                    fd.append('id', id);
                    fetch('api_user_order.php', { method: 'POST', body: fd });
                    refreshNotiCount();
                }

                notiDropdown.classList.remove('active');
                if (document.getElementById('allNotiModalOverlay').classList.contains('active')) {
                    document.getElementById('allNotiModalOverlay').classList.remove('active');
                }
                openOrderDetail(orderId);
            };
        });
    }

    // View All
    document.getElementById('btnViewAllNoti')?.addEventListener('click', () => {
        notiDropdown.classList.remove('active');
        openModal('allNotiModalOverlay');
        loadAllNotifications();
    });

    async function loadAllNotifications() {
        const body = document.getElementById('allNotiBody');
        body.innerHTML = '<p style="text-align:center;padding:20px;">⌛ Đang tải...</p>';
        try {
            const res = await fetch('api_user_order.php?action=get_notifications');
            const data = await res.json();
            if (data.success && data.notifications.length > 0) {
                body.innerHTML = data.notifications.map(n => `
                    <div class="all-noti-card ${n.is_read ? '' : 'unread'}" style="cursor:pointer" onclick="openOrderDetail(${n.order_id})">
                        <div>
                            <h4 style="margin:0">${n.title} ${n.is_read ? '' : '<span style="color:red;font-size:10px;">●</span>'}</h4>
                            <p style="margin:5px 0; color:var(--gray); font-size:0.9rem;">${n.message}</p>
                            <small class="text-muted">${new Date(n.created_at).toLocaleString('vi-VN')}</small>
                        </div>
                        <button class="btn btn-danger-sm" onclick="deleteNoti(event, ${n.id})">Xóa</button>
                    </div>
                `).join('');
            } else {
                body.innerHTML = '<p style="text-align:center;padding:20px;">Không có thông báo nào.</p>';
            }
        } catch (e) { }
    }

    document.getElementById('closeAllNotiModal')?.addEventListener('click', () => closeModal('allNotiModalOverlay'));

    window.openOrderDetail = async function(orderId) {
        document.getElementById('orderDetailModalOverlay').classList.add('active');
        document.getElementById('detailOrderId').textContent = 'Mã đơn: #' + orderId;
        const body = document.getElementById('orderDetailBody');
        const actions = document.getElementById('orderDetailActions');
        body.innerHTML = '<p style="text-align:center;padding:20px;">⏳ Đang tải chi tiết...</p>';
        actions.innerHTML = '';

        try {
            const res = await fetch(`api_user_order.php?action=get_order_details&id=${orderId}`);
            const data = await res.json();
            if (data.success) {
                const o = data.order;
                let statusText = o.status;
                let statusCls = 'badge-blue';
                if (o.status === 'pending') { statusText = 'Chờ xử lý'; statusCls = 'badge-yellow'; }
                if (o.status === 'confirmed') { statusText = 'Đã xác nhận'; statusCls = 'badge-blue'; }
                if (o.status === 'shipping') { statusText = 'Đang giao'; statusCls = 'badge-blue'; }
                if (o.status === 'done') { statusText = 'Hoàn thành'; statusCls = 'badge-green'; }
                if (o.status === 'cancelled') { statusText = 'Đã hủy'; statusCls = 'badge-red'; }

                body.innerHTML = `
                    <div style="margin-bottom:15px; display:flex; justify-content:space-between; align-items:center;">
                        <span class="badge ${statusCls}">${statusText}</span>
                        <span class="text-muted">${new Date(o.created_at).toLocaleString('vi-VN')}</span>
                    </div>
                    <div class="order-summary">
                        <p><strong>Người nhận:</strong> ${o.full_name}</p>
                        <p><strong>Số điện thoại:</strong> ${o.phone}</p>
                        <p><strong>Địa chỉ:</strong> ${o.address}</p>
                        ${o.note ? `<p><strong>Ghi chú:</strong> ${o.note}</p>` : ''}
                    </div>
                    <div class="order-items-list">
                        ${data.items.map(i => `
                            <div class="order-item-row">
                                <div class="order-item-info">
                                    <img src="${i.image_path || 'images/product1.png'}" class="order-item-img">
                                    <span>${i.name} <strong>x${i.quantity}</strong></span>
                                </div>
                                <span>${(i.unit_price * i.quantity).toLocaleString('vi-VN')}đ</span>
                            </div>
                        `).join('')}
                    </div>
                    <div style="text-align:right; font-size:1.2rem; font-weight:700; color:var(--primary); margin-top:15px;">
                        Tổng cộng: ${parseFloat(o.total_amount).toLocaleString('vi-VN')}đ
                    </div>
                `;

                // Actions
                if (o.status === 'pending') {
                    actions.innerHTML += `
                        <button class="btn btn-danger-sm" style="flex:1" onclick="cancelOrder(${orderId})">Hủy đơn hàng</button>
                    `;
                }
                actions.innerHTML += `
                    <button class="btn btn-outline" style="flex:1" onclick="reorder(${orderId})">Đặt lại & Sửa</button>
                `;

            } else {
                body.innerHTML = `<p style="color:red;text-align:center;">${data.message}</p>`;
            }
        } catch (e) {
            body.innerHTML = '<p style="color:red;text-align:center;">Lỗi kết nối.</p>';
        }
    }

    window.cancelOrder = async (id) => {
        if (!confirm('Bạn có chắc chắn muốn hủy đơn hàng này?')) return;
        const fd = new FormData();
        fd.append('action', 'cancel_order');
        fd.append('id', id);
        const res = await fetch('api_user_order.php', { method: 'POST', body: fd });
        const data = await res.json();
        showToast(data.message, data.success ? 'success' : 'error');
        if (data.success) openOrderDetail(id);
    };

    window.reorder = async (id) => {
        const fd = new FormData();
        fd.append('action', 'reorder');
        fd.append('id', id);
        const res = await fetch('api_user_order.php', { method: 'POST', body: fd });
        const data = await res.json();
        if (data.success) {
            showToast('Đã thêm sản phẩm vào giỏ hàng. Đang chuyển hướng...');
            setTimeout(() => {
                document.getElementById('orderDetailModalOverlay').classList.remove('active');
                openModal('cartModalOverlay');
                loadCart();
            }, 1000);
        } else {
            showToast(data.message, 'error');
        }
    };

    document.getElementById('closeDetailModal')?.addEventListener('click', () => {
        document.getElementById('orderDetailModalOverlay').classList.remove('active');
    });

    document.querySelectorAll('.modal-overlay, .auth-modal-overlay').forEach(ov => {
        ov.addEventListener('click', e => { if (e.target === ov) ov.classList.remove('active'); document.body.style.overflow = ''; });
    });

    // ══════════════════════════════════════════════════════════
    // ── QUICK EDIT PRODUCT (Admin) ────────────────────────────
    // ══════════════════════════════════════════════════════════

    // Close modal
    document.getElementById('closeEditProductModal')?.addEventListener('click', () => {
        closeModal('editProductModalOverlay');
    });

    // Handle Edit Button Click
    window.handleEditBtn = async (btn) => {
        const productId = btn.dataset.productId;
        if (!productId) return;

        // Open modal & show loading
        openModal('editProductModalOverlay');
        const form = document.getElementById('editProductForm');
        const msg = document.getElementById('editProductMessage');
        msg.className = 'auth-message';
        msg.textContent = '⏳ Đang tải dữ liệu...';

        try {
            const res = await fetch(`admin/api_admin.php?action=get_product&id=${productId}`);
            const data = await res.json();
            if (data.success && data.product) {
                const p = data.product;
                document.getElementById('edit-p-id').value = p.id;
                document.getElementById('edit-p-name').value = p.name;
                document.getElementById('edit-p-code').value = p.product_code;
                document.getElementById('edit-p-brand').value = p.brand || '';
                document.getElementById('edit-p-spec').value = p.specification || '';
                document.getElementById('edit-p-price').value = p.price;
                document.getElementById('edit-p-stock').value = p.stock;
                document.getElementById('edit-p-desc').value = p.description || '';
                msg.textContent = '';
            } else {
                msg.classList.add('error');
                msg.textContent = data.message || 'Lỗi tải thông tin sản phẩm.';
            }
        } catch (e) {
            msg.classList.add('error');
            msg.textContent = 'Lỗi kết nối.';
        }
    };

    // Attach to dynamic buttons
    document.addEventListener('click', e => {
        const btn = e.target.closest('.btn-edit-product');
        if (btn) {
            e.preventDefault();
            handleEditBtn(btn);
        }
    });

    // Handle Edit Form Submit
    document.getElementById('editProductForm')?.addEventListener('submit', async e => {
        e.preventDefault();
        const fd = new FormData(e.target);
        const pid = fd.get('id');
        const btn = e.target.querySelector('[type="submit"]');
        const msg = document.getElementById('editProductMessage');
        const origText = btn.textContent;

        btn.disabled = true;
        btn.textContent = 'Đang lưu...';
        msg.className = 'auth-message';
        msg.textContent = '';

        try {
            const res = await fetch('admin/api_admin.php?action=update_product', { method: 'POST', body: fd });
            const data = await res.json();
            msg.classList.add(data.success ? 'success' : 'error');
            msg.textContent = data.message;

            if (data.success) {
                showToast('✅ Cập nhật sản phẩm thành công!');
                // Wait a bit, then reload with hash
                setTimeout(() => {
                    const url = new URL(window.location.href);
                    url.hash = `product-${pid}`;
                    window.location.href = url.toString();
                    window.location.reload();
                }, 1000);
            }
        } catch (e) {
            msg.classList.add('error');
            msg.textContent = 'Lỗi lưu dữ liệu.';
        } finally {
            btn.disabled = false;
            btn.textContent = origText;
        }
    });

    // Auto-scroll logic on load
    if (window.location.hash && window.location.hash.startsWith('#product-')) {
        const id = window.location.hash.substring(1);
        const el = document.getElementById(id);
        if (el) {
            setTimeout(() => {
                el.scrollIntoView({ behavior: 'smooth', block: 'center' });
                el.style.boxShadow = '0 0 20px var(--primary)';
                el.style.transition = 'box-shadow 1s ease';
                setTimeout(() => { el.style.boxShadow = ''; }, 3000);
            }, 500);
        }
    }
});
