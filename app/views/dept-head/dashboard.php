<?php
/**
 * Government Citizen Complaint Management System (GCCMS) - Sri Lanka
 * MVC View: Department Head Portal Dashboard
 */
require_once __DIR__ . '/../layout/admin_header.php';
?>

<?php if (!empty($assign_success)): ?>
    <div class="alert alert-success"><i class="fas fa-check-circle"></i> <?php echo $assign_success; ?></div>
<?php endif; ?>
<?php if (!empty($assign_error)): ?>
    <div class="alert alert-danger"><i class="fas fa-exclamation-triangle"></i> <?php echo $assign_error; ?></div>
<?php endif; ?>

<!-- Dept Stats -->
<div class="stats-grid">
    <div class="stat-card" style="border-top: 4px solid var(--primary-light);">
        <h4>Total Department Cases</h4>
        <p class="stat-num"><?php echo $total; ?></p>
        <span style="font-size: 0.8rem; color: var(--text-secondary);">Routed to this department</span>
    </div>
    <div class="stat-card" style="border-top: 4px solid #ff9f43;">
        <h4>Awaiting Assignment</h4>
        <p class="stat-num"><?php echo $pending; ?></p>
        <span style="font-size: 0.8rem; color: var(--text-secondary);">Pending review</span>
    </div>
    <div class="stat-card" style="border-top: 4px solid #3498db;">
        <h4>Active Investigations</h4>
        <p class="stat-num"><?php echo $active; ?></p>
        <span style="font-size: 0.8rem; color: var(--text-secondary);">In progress by officers</span>
    </div>
    <div class="stat-card" style="border-top: 4px solid #2ecc71;">
        <h4>Resolved & Closed</h4>
        <p class="stat-num"><?php echo $resolved; ?></p>
        <span style="font-size: 0.8rem; color: var(--text-secondary);">Completed resolutions</span>
    </div>
</div>

<div style="display: grid; grid-template-columns: 2fr 1fr; gap: 30px;">
    
    <!-- Left Panel: Department Complaints Queue -->
    <div>
        <div class="card">
            <div class="card-header">
                <h3>Department Complaints Queue</h3>
            </div>

            <?php if (empty($complaints)): ?>
                <p style="text-align: center; padding: 30px; color: var(--text-secondary);">No complaints routed to your department yet.</p>
            <?php else: ?>
                <div class="table-responsive">
                    <table class="data-table" style="font-size: 0.85rem;">
                        <thead>
                            <tr>
                                <th>Ref ID</th>
                                <th>Complaint Title</th>
                                <th>Location</th>
                                <th>Status</th>
                                <th>Assign Officer</th>
                            </tr>
                        </thead>
                        <tbody>
                            <?php foreach ($complaints as $c): ?>
                                <tr>
                                    <td style="font-family: monospace; font-weight: bold;"><?php echo $c['complaint_no']; ?></td>
                                    <td>
                                        <div>
                                            <span style="font-weight: 600; display: block;"><?php echo sanitize($c['title']); ?></span>
                                            <span style="font-size: 0.75rem; color: var(--text-secondary);">Category: <?php echo sanitize($c['category_name']); ?></span>
                                        </div>
                                    </td>
                                    <td>
                                        <div style="font-size: 0.75rem;">
                                            <strong><?php echo sanitize($c['district']); ?></strong> / <?php echo sanitize($c['ds_division']); ?>
                                        </div>
                                    </td>
                                    <td>
                                        <span class="badge <?php echo get_status_class($c['status']); ?>">
                                            <?php echo get_status_text($c['status']); ?>
                                        </span>
                                        <?php if ($c['escalated']): ?>
                                            <span class="escalation-badge" style="display: block; margin-top: 5px; font-size: 0.65rem; padding: 2px; animation: none;"><i class="fas fa-exclamation-triangle"></i> Escalated</span>
                                        <?php endif; ?>
                                    </td>
                                    <td>
                                        <?php if (in_array($c['status'], ['pending', 'assigned', 'investigating', 'info_requested'])): ?>
                                            <form action="<?php echo BASE_URL; ?>?route=dept-head/dashboard" method="POST" style="display: flex; gap: 6px; align-items: center;">
                                                <input type="hidden" name="complaint_id" value="<?php echo $c['id']; ?>">
                                                <select name="officer_id" class="form-control" style="font-size: 0.75rem; padding: 4px 8px; width: 130px;" required>
                                                    <option value="">-- Assign --</option>
                                                    <?php foreach ($officers as $off): ?>
                                                        <option value="<?php echo $off['id']; ?>" <?php echo ($c['assigned_officer'] === $off['full_name']) ? 'selected' : ''; ?>>
                                                            <?php echo sanitize($off['full_name']); ?>
                                                        </option>
                                                    <?php endforeach; ?>
                                                </select>
                                                <button type="submit" name="assign_officer" class="btn btn-primary btn-sm" style="padding: 6px 10px;" title="Confirm Assignment">
                                                    <i class="fas fa-user-plus"></i>
                                                </button>
                                            </form>
                                        <?php else: ?>
                                            <span style="font-size: 0.75rem; color: var(--text-muted);">Assigned to: <strong><?php echo sanitize($c['assigned_officer'] ?? 'None'); ?></strong></span>
                                        <?php endif; ?>
                                    </td>
                                </tr>
                            <?php endforeach; ?>
                        </tbody>
                    </table>
                </div>
            <?php endif; ?>
        </div>
    </div>

    <!-- Right Panel: Officer Performance & Workload -->
    <div>
        <div class="card">
            <div class="card-header">
                <h3>Officer Workload</h3>
            </div>
            
            <?php if (empty($officer_performance)): ?>
                <p style="font-size: 0.85rem; color: var(--text-secondary); italic;">No officers registered in your department.</p>
            <?php else: ?>
                <div style="display: flex; flex-direction: column; gap: 15px;">
                    <?php foreach ($officer_performance as $op): ?>
                        <div style="padding: 12px; background: var(--table-header-bg); border-radius: 8px; border-left: 4px solid var(--primary-light);">
                            <h4 style="font-size: 0.9rem; margin-bottom: 5px;"><?php echo sanitize($op['full_name']); ?></h4>
                            <p style="font-size: 0.75rem; color: var(--text-secondary); margin-bottom: 8px;"><?php echo sanitize($op['email']); ?></p>
                            <div style="display: flex; justify-content: space-between; font-size: 0.8rem;">
                                <span>Active cases: <strong><?php echo $op['active_count']; ?></strong></span>
                                <span>Resolved: <strong><?php echo $op['resolved_count']; ?></strong></span>
                            </div>
                        </div>
                    <?php endforeach; ?>
                </div>
            <?php endif; ?>
        </div>
    </div>
</div>

<?php require_once __DIR__ . '/../layout/admin_footer.php'; ?>
