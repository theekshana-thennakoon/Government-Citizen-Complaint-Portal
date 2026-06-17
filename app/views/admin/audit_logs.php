<?php
/**
 * Government Citizen Complaint Management System (GCCMS) - Sri Lanka
 * MVC View: Admin Portal - View System Audit Logs
 */
require_once __DIR__ . '/../layout/admin_header.php';
?>

<div class="card">
    <div class="card-header" style="display: flex; justify-content: space-between; align-items: center; flex-wrap: wrap; gap: 15px;">
        <h3>System Audit Trail</h3>
        
        <!-- Search filter -->
        <form action="<?php echo BASE_URL; ?>?route=admin/audit" method="GET" style="display: flex; gap: 10px;">
            <input type="hidden" name="route" value="admin/audit">
            <input type="text" name="search_action" class="form-control" style="width: 250px; font-size: 0.85rem; padding: 6px 12px;" placeholder="Search action, description, or user..." value="<?php echo $search_action; ?>">
            <button type="submit" class="btn btn-secondary btn-sm"><i class="fas fa-filter"></i> Filter</button>
            <?php if (!empty($search_action)): ?>
                <a href="<?php echo BASE_URL; ?>?route=admin/audit" class="btn btn-secondary btn-sm" style="padding: 8px;"><i class="fas fa-undo"></i></a>
            <?php endif; ?>
        </form>
    </div>

    <?php if (empty($logs)): ?>
        <p style="text-align: center; padding: 30px; color: var(--text-secondary);">No matching audit logs found.</p>
    <?php else: ?>
        <div class="table-responsive">
            <table class="data-table" style="font-size: 0.8rem;">
                <thead>
                    <tr>
                        <th>Timestamp</th>
                        <th>User Account</th>
                        <th>User Role</th>
                        <th>Logged Action</th>
                        <th>Log Description</th>
                        <th>IP Address</th>
                    </tr>
                </thead>
                <tbody>
                    <?php foreach ($logs as $l): ?>
                        <tr>
                            <td style="font-size: 0.75rem; font-family: monospace; white-space: nowrap;"><?php echo date('Y-m-d H:i:s', strtotime($l['created_at'])); ?></td>
                            <td>
                                <strong>
                                    <?php echo $l['full_name'] ? sanitize($l['full_name']) : '<span style="color:var(--text-muted);">System / Anonymous</span>'; ?>
                                </strong>
                            </td>
                            <td>
                                <?php if ($l['role']): ?>
                                    <span class="badge <?php 
                                        if($l['role'] === 'admin') echo 'priority-urgent';
                                        elseif($l['role'] === 'dept_head') echo 'priority-high';
                                        elseif($l['role'] === 'officer') echo 'priority-medium';
                                        else echo 'priority-low';
                                    ?>">
                                        <?php echo ucfirst($l['role']); ?>
                                    </span>
                                <?php else: ?>
                                    <span style="color:var(--text-muted); font-size:0.75rem;">System</span>
                                <?php endif; ?>
                            </td>
                            <td><code style="background: var(--table-header-bg); padding: 2px 6px; border-radius: 4px; font-weight: bold; font-size: 0.75rem;"><?php echo $l['action']; ?></code></td>
                            <td><?php echo sanitize($l['description']); ?></td>
                            <td style="font-family: monospace; font-size: 0.75rem;"><?php echo $l['ip_address']; ?></td>
                        </tr>
                    <?php endforeach; ?>
                </tbody>
            </table>
        </div>
        <p style="font-size: 0.75rem; color: var(--text-muted); margin-top: 15px;"><i class="fas fa-info-circle"></i> Showing the latest 100 entries. Action timezone is UTC+5:30.</p>
    <?php endif; ?>
</div>

<?php require_once __DIR__ . '/../layout/admin_footer.php'; ?>
