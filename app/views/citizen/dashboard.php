<?php
/**
 * Government Citizen Complaint Management System (GCCMS) - Sri Lanka
 * MVC View: Citizen Dashboard
 */
require_once __DIR__ . '/../layout/admin_header.php';
?>

<!-- Citizen Stats -->
<div class="stats-grid">
    <div class="stat-card" style="border-top: 4px solid var(--primary-light);">
        <h4><?php echo __('my_total_complaints'); ?></h4>
        <p class="stat-num"><?php echo $total; ?></p>
        <span style="font-size: 0.8rem; color: var(--text-secondary);">Logged from this account</span>
    </div>
    <div class="stat-card" style="border-top: 4px solid #ff9f43;">
        <h4><?php echo __('pending_review'); ?></h4>
        <p class="stat-num"><?php echo $pending; ?></p>
        <span style="font-size: 0.8rem; color: var(--text-secondary);">Awaiting government action</span>
    </div>
    <div class="stat-card" style="border-top: 4px solid #2ecc71;">
        <h4><?php echo __('resolved_cases'); ?></h4>
        <p class="stat-num"><?php echo $resolved; ?></p>
        <span style="font-size: 0.8rem; color: var(--text-secondary);">Ready for your rating</span>
    </div>
    <div class="stat-card" style="border-top: 4px solid #747d8c;">
        <h4><?php echo __('closed_rated'); ?></h4>
        <p class="stat-num"><?php echo $closed; ?></p>
        <span style="font-size: 0.8rem; color: var(--text-secondary);">Completed and rated</span>
    </div>
</div>

<!-- Citizen Table -->
<div class="card">
    <div class="card-header">
        <h3><?php echo __('my_complaint_history'); ?></h3>
        <a href="<?php echo BASE_URL; ?>?route=complaint/submit" class="btn btn-primary btn-sm"><i class="fas fa-plus"></i> <?php echo __('submit_complaint'); ?></a>
    </div>

    <?php if (empty($complaints)): ?>
        <div style="text-align: center; padding: 40px 20px;">
            <div style="font-size: 3rem; color: var(--text-muted); margin-bottom: 15px;">
                <i class="fas fa-folder-open"></i>
            </div>
            <h4>No complaints submitted yet</h4>
            <a href="<?php echo BASE_URL; ?>?route=complaint/submit" class="btn btn-primary" style="margin-top: 20px;"><i class="fas fa-edit"></i> File Your First Complaint</a>
        </div>
    <?php else: ?>
        <div class="table-responsive">
            <table class="data-table">
                <thead>
                    <tr>
                        <th>Reference ID</th>
                        <th><?php echo __('title'); ?></th>
                        <th><?php echo __('category'); ?></th>
                        <th>Sub. Date</th>
                        <th>Priority</th>
                        <th>Status</th>
                        <th>Action</th>
                    </tr>
                </thead>
                <tbody>
                    <?php foreach ($complaints as $c): ?>
                        <tr>
                            <td style="font-family: monospace; font-weight: bold;"><?php echo $c['complaint_no']; ?></td>
                            <td>
                                <div>
                                    <span style="font-weight: 600; display: block;"><?php echo sanitize($c['title']); ?></span>
                                    <span style="font-size: 0.75rem; color: var(--text-secondary);"><?php echo sanitize($c['department_name'] ?? 'Pending Department Assignment'); ?></span>
                                </div>
                            </td>
                            <td><?php echo sanitize($c['category_name']); ?></td>
                            <td style="font-size: 0.85rem;"><?php echo date('Y-m-d', strtotime($c['created_at'])); ?></td>
                            <td>
                                <span class="badge <?php echo get_priority_class($c['priority']); ?>">
                                    <?php echo ucfirst($c['priority']); ?>
                                </span>
                                <?php if ($c['escalated']): ?>
                                    <span class="escalation-badge" style="font-size: 0.65rem; padding: 1px 4px; animation: none;"><i class="fas fa-exclamation-triangle"></i> Escalated</span>
                                <?php endif; ?>
                            </td>
                            <td>
                                <span class="badge <?php echo get_status_class($c['status']); ?>">
                                    <?php echo get_status_text($c['status']); ?>
                                </span>
                            </td>
                            <td>
                                <a href="<?php echo BASE_URL; ?>?route=complaint/track&complaint_no=<?php echo $c['complaint_no']; ?>" class="btn btn-secondary btn-sm">
                                    <i class="fas fa-search-plus"></i> <?php echo __('view_timeline'); ?>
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
