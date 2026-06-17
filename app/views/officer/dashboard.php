<?php
/**
 * Government Citizen Complaint Management System (GCCMS) - Sri Lanka
 * MVC View: Officer Portal Dashboard
 */
require_once __DIR__ . '/../layout/admin_header.php';
?>

<!-- Officer Stats Grid -->
<div class="stats-grid">
    <div class="stat-card" style="border-top: 4px solid var(--primary-light);">
        <h4>Active Cases</h4>
        <p class="stat-num"><?php echo $total_assigned; ?></p>
        <span style="font-size: 0.8rem; color: var(--text-secondary);">Currently assigned to you</span>
    </div>
    <div class="stat-card" style="border-top: 4px solid #6c5ce7;">
        <h4>Under Investigation</h4>
        <p class="stat-num"><?php echo $investigating; ?></p>
        <span style="font-size: 0.8rem; color: var(--text-secondary);">In active investigation</span>
    </div>
    <div class="stat-card" style="border-top: 4px solid #a29bfe;">
        <h4>Need Info</h4>
        <p class="stat-num"><?php echo $info_requested; ?></p>
        <span style="font-size: 0.8rem; color: var(--text-secondary);">Awaiting citizen response</span>
    </div>
    <div class="stat-card" style="border-top: 4px solid #2ecc71;">
        <h4>Resolved</h4>
        <p class="stat-num"><?php echo $resolved; ?></p>
        <span style="font-size: 0.8rem; color: var(--text-secondary);">My total resolved cases</span>
    </div>
</div>

<!-- Queue List -->
<div class="card">
    <div class="card-header">
        <h3>My Assigned Investigation Queue</h3>
        <span style="font-size: 0.85rem; color: var(--text-muted);">Sorted by priority (Urgent first)</span>
    </div>

    <?php if (empty($assigned_queue)): ?>
        <div style="text-align: center; padding: 40px 20px;">
            <div style="font-size: 3rem; color: var(--text-muted); margin-bottom: 15px;">
                <i class="fas fa-tasks"></i>
            </div>
            <h4>Your queue is empty</h4>
            <p style="font-size: 0.85rem; color: var(--text-secondary); margin-top: 8px;">No active complaints are assigned to you.</p>
        </div>
    <?php else: ?>
        <div class="table-responsive">
            <table class="data-table">
                <thead>
                    <tr>
                        <th>Complaint ID</th>
                        <th>Grievance Summary</th>
                        <th>Sub. Location</th>
                        <th>Assigned Date</th>
                        <th>Priority</th>
                        <th>Status</th>
                        <th>Action</th>
                    </tr>
                </thead>
                <tbody>
                    <?php foreach ($assigned_queue as $c): ?>
                        <tr>
                            <td style="font-family: monospace; font-weight: bold;"><?php echo $c['complaint_no']; ?></td>
                            <td>
                                <div>
                                    <span style="font-weight: 600; display: block;"><?php echo sanitize($c['title']); ?></span>
                                    <span style="font-size: 0.75rem; color: var(--text-secondary);">Category: <?php echo sanitize($c['category_name']); ?></span>
                                </div>
                            </td>
                            <td style="font-size: 0.85rem;">
                                <div>
                                    <strong style="display:block;"><?php echo sanitize($c['district']); ?></strong>
                                    <span style="color: var(--text-secondary);"><?php echo sanitize($c['ds_division']); ?></span>
                                </div>
                            </td>
                            <td style="font-size: 0.85rem;"><?php echo date('Y-m-d', strtotime($c['assigned_date'])); ?></td>
                            <td>
                                <span class="badge <?php echo get_priority_class($c['priority']); ?>">
                                    <?php echo ucfirst($c['priority']); ?>
                                </span>
                                <?php if ($c['escalated']): ?>
                                    <span class="escalation-badge" style="display: block; margin-top: 5px; text-align: center;"><i class="fas fa-exclamation-triangle"></i> Escalated</span>
                                <?php endif; ?>
                            </td>
                            <td>
                                <span class="badge <?php echo get_status_class($c['status']); ?>">
                                    <?php echo get_status_text($c['status']); ?>
                                </span>
                            </td>
                            <td>
                                <a href="<?php echo BASE_URL; ?>?route=officer/process/<?php echo $c['id']; ?>" class="btn btn-primary btn-sm">
                                    <i class="fas fa-cogs"></i> Process Case
                                </a>
                            </td>
                        </tr>
                    <?php endforeach; ?>
                </tbody>
            </table>
        </div>
    <?php endif; ?>
</div>

<?php require_once __DIR__ . '/../layout/admin_footer.php'; ?>
