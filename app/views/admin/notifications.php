<?php
/**
 * Government Citizen Complaint Management System (GCCMS) - Sri Lanka
 * MVC View: Admin Portal - View Simulated Notification Outbox Logs
 */
require_once __DIR__ . '/../layout/admin_header.php';
?>

<div class="card">
    <div class="card-header" style="display: flex; justify-content: space-between; align-items: center; flex-wrap: wrap; gap: 15px;">
        <h3>Simulated Notification Outbox</h3>
        
        <!-- Search filter -->
        <form action="<?php echo BASE_URL; ?>?route=admin/notifications" method="GET" style="display: flex; gap: 10px;">
            <input type="hidden" name="route" value="admin/notifications">
            <input type="text" name="search_contact" class="form-control" style="width: 250px; font-size: 0.85rem; padding: 6px 12px;" placeholder="Search contact, ID, or text..." value="<?php echo $search_contact; ?>">
            <button type="submit" class="btn btn-secondary btn-sm"><i class="fas fa-filter"></i> Filter</button>
            <?php if (!empty($search_contact)): ?>
                <a href="<?php echo BASE_URL; ?>?route=admin/notifications" class="btn btn-secondary btn-sm" style="padding: 8px;"><i class="fas fa-undo"></i></a>
            <?php endif; ?>
        </form>
    </div>

    <p style="font-size: 0.85rem; color: var(--text-secondary); margin-bottom: 20px;">
        Because this is a local sandbox server, real emails and SMS messages are simulated and captured here in this log for auditing and evaluation.
    </p>

    <?php if (empty($notifications)): ?>
        <p style="text-align: center; padding: 30px; color: var(--text-secondary);">No notification records found.</p>
    <?php else: ?>
        <div class="table-responsive">
            <table class="data-table" style="font-size: 0.8rem;">
                <thead>
                    <tr>
                        <th>Dispatched At</th>
                        <th>Complaint ID</th>
                        <th>Recipient Profile</th>
                        <th>Alert Type</th>
                        <th>Subject Line</th>
                        <th>Message Content</th>
                        <th>Status</th>
                    </tr>
                </thead>
                <tbody>
                    <?php foreach ($notifications as $n): ?>
                        <tr>
                            <td style="font-size: 0.75rem; font-family: monospace; white-space: nowrap;"><?php echo date('Y-m-d H:i', strtotime($n['sent_at'])); ?></td>
                            <td style="font-family: monospace; font-weight: bold; white-space: nowrap;">
                                <?php echo $n['complaint_no'] ? $n['complaint_no'] : '<span style="color:var(--text-muted);">General System</span>'; ?>
                            </td>
                            <td>
                                <div>
                                    <strong style="color: var(--primary-dark);"><?php echo sanitize($n['recipient_contact']); ?></strong>
                                    <span style="display:block; font-size:0.7rem; color: var(--text-muted);">Role: <?php echo ucfirst($n['recipient_type']); ?></span>
                                </div>
                            </td>
                            <td>
                                <span class="badge <?php echo $n['type'] === 'email' ? 'status-assigned' : 'status-info-requested'; ?>">
                                    <i class="fas <?php echo $n['type'] === 'email' ? 'fa-envelope' : 'fa-sms'; ?>"></i> <?php echo strtoupper($n['type']); ?>
                                </span>
                            </td>
                            <td><span style="font-weight:600; font-size:0.8rem;"><?php echo $n['subject'] ? sanitize($n['subject']) : '<span style="color:var(--text-muted);">N/A (SMS)</span>'; ?></span></td>
                            <td>
                                <div style="max-height: 80px; overflow-y: auto; font-family: sans-serif; white-space: pre-wrap; font-size: 0.8rem; padding: 6px; background: var(--input-bg); border: 1px solid var(--input-border); border-radius: 4px; max-width: 300px;">
                                    <?php echo sanitize($n['message']); ?>
                                </div>
                            </td>
                            <td>
                                <span class="badge status-resolved">
                                    <i class="fas fa-check-double"></i> <?php echo ucfirst($n['status']); ?>
                                </span>
                            </td>
                        </tr>
                    <?php endforeach; ?>
                </tbody>
            </table>
        </div>
        <p style="font-size: 0.75rem; color: var(--text-muted); margin-top: 15px;"><i class="fas fa-info-circle"></i> Showing the latest 100 entries. Hooked into SMS gateways in production.</p>
    <?php endif; ?>
</div>

<?php require_once __DIR__ . '/../layout/admin_footer.php'; ?>
