<!-- ── Phản hồi ── -->
        <div class="panel">
            <div class="panel-title">
                <i data-lucide="message-square"></i>
                Phản Hồi Khách Hàng
                <span class="badge badge-blue" style="margin-left:6px;"><?php echo count($feedbacks); ?></span>
            </div>
            <div class="tbl-wrap">
                <table>
                    <thead>
                        <tr>
                            <th>Tên</th>
                            <th>Email</th>
                            <th>Nội dung</th>
                            <th>Thời gian</th>
                            <th></th>
                        </tr>
                    </thead>
                    <tbody>
                        <?php foreach ($feedbacks as $fb): ?>
                            <tr>
                                <td><strong><?php echo htmlspecialchars($fb['name']); ?></strong></td>
                                <td class="text-muted"><?php echo htmlspecialchars($fb['email']); ?></td>
                                <td style="max-width:320px;"><?php echo htmlspecialchars($fb['message']); ?></td>
                                <td class="text-muted" style="white-space:nowrap;">
                                    <?php echo date('d/m/Y H:i', strtotime($fb['created_at'])); ?>
                                </td>
                                <td>
                                    <a class="btn-danger btn-sm" href="?del_feedback=<?php echo $fb['id']; ?>"
                                        onclick="return confirm('Xóa phản hồi này?')">
                                        <i data-lucide="trash-2" style="width:14px;height:14px;"></i>
                                    </a>
                                </td>
                            </tr>
                        <?php endforeach; ?>
                        <?php if (empty($feedbacks)): ?>
                            <tr>
                                <td colspan="5" style="text-align:center;color:var(--gray);padding:24px;">Chưa có phản hồi
                                    nào.</td>
                            </tr>
                        <?php endif; ?>
                    </tbody>
                </table>
            </div>
        </div>

        <!-- ── Người dùng ── -->
        <div class="panel">
            <div class="panel-title">
                <i data-lucide="users"></i>
                Người Dùng
                <span class="badge badge-blue" style="margin-left:6px;"><?php echo count($users); ?></span>
            </div>
            <div class="tbl-wrap">
                <table>
                    <thead>
                        <tr>
                            <th>#</th>
                            <th>Username</th>
                            <th>Email</th>
                            <th>Vai trò</th>
                            <th>Ngày tạo</th>
                        </tr>
                    </thead>
                    <tbody>
                        <?php foreach ($users as $u): ?>
                            <tr>
                                <td class="text-muted"><?php echo $u['id']; ?></td>
                                <td><strong><?php echo htmlspecialchars($u['username']); ?></strong></td>
                                <td class="text-muted"><?php echo htmlspecialchars($u['email']); ?></td>
                                <td>
                                    <span
                                        class="badge <?php echo $u['role'] === 'admin' ? 'badge-yellow' : 'badge-blue'; ?>">
                                        <?php echo strtoupper($u['role']); ?>
                                    </span>
                                </td>
                                <td class="text-muted"><?php echo date('d/m/Y', strtotime($u['created_at'])); ?></td>
                            </tr>
                        <?php endforeach; ?>
                    </tbody>
                </table>
            </div>
        </div>