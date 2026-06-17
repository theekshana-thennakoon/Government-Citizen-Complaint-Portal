<?php
/**
 * Government Citizen Complaint Management System (GCCMS) - Sri Lanka
 * MVC View: Department Head Portal - Manage Investigating Officers
 */
require_once __DIR__ . '/../layout/admin_header.php';
?>

<?php if (!empty($success)): ?>
    <div class="alert alert-success"><i class="fas fa-check-circle"></i> <?php echo $success; ?></div>
<?php endif; ?>
<?php if (!empty($error)): ?>
    <div class="alert alert-danger"><i class="fas fa-exclamation-triangle"></i> <?php echo $error; ?></div>
<?php endif; ?>

<div style="display: flex; flex-direction: column; gap: 30px;">
    
    <!-- Registered Officers Table -->
    <div>
        <div class="card">
            <div class="card-header">
                <h3>Registered Investigating Officers - <?php echo sanitize($user_dept_name); ?></h3>
            </div>
            
            <div class="table-responsive">
                <table class="data-table" style="font-size: 0.85rem;">
                    <thead>
                        <tr>
                            <th>NIC</th>
                            <th>Name</th>
                            <th>Email & Phone</th>
                            <th>Status</th>
                            <th>Action</th>
                        </tr>
                    </thead>
                    <tbody>
                        <?php if (empty($officers)): ?>
                            <tr>
                                <td colspan="5" style="text-align: center; padding: 25px; color: var(--text-secondary);">No investigating officers registered in your department.</td>
                            </tr>
                        <?php else: ?>
                            <?php foreach ($officers as $off): ?>
                                <tr>
                                    <td style="font-family: monospace; font-weight: bold;"><?php echo $off['nic'] ? sanitize($off['nic']) : 'N/A'; ?></td>
                                    <td><strong style="color: var(--primary-dark);"><?php echo sanitize($off['full_name']); ?></strong></td>
                                    <td>
                                        <span style="display: block;"><?php echo sanitize($off['email']); ?></span>
                                        <span style="font-size: 0.75rem; color: var(--text-secondary);"><?php echo sanitize($off['mobile']); ?></span>
                                    </td>
                                    <td>
                                        <span class="badge <?php echo $off['status'] === 'active' ? 'status-resolved' : 'status-closed'; ?>">
                                            <?php echo ucfirst($off['status']); ?>
                                        </span>
                                    </td>
                                    <td>
                                        <a href="<?php echo BASE_URL; ?>?route=dept-head/officers&toggle_status=<?php echo $off['id']; ?>" class="btn btn-secondary btn-sm" style="padding: 4px 8px;">
                                            <i class="fas <?php echo $off['status'] === 'active' ? 'fa-toggle-on' : 'fa-toggle-off'; ?>"></i> Toggle Status
                                        </a>
                                    </td>
                                </tr>
                            <?php endforeach; ?>
                        <?php endif; ?>
                    </tbody>
                </table>
            </div>
        </div>
    </div>

    <!-- Add New Officer Account Form -->
    <div>
        <div class="card">
            <div class="card-header">
                <h3>Add New Investigating Officer</h3>
            </div>
            
            <form action="<?php echo BASE_URL; ?>?route=dept-head/officers" method="POST">
                <div class="form-group">
                    <label class="form-label" for="full_name">Full Name *</label>
                    <input type="text" id="full_name" name="full_name" class="form-control" required placeholder="E.g., Anura Silva">
                </div>

                <div class="form-group">
                    <label class="form-label" for="nic">NIC Number</label>
                    <input type="text" id="nic" name="nic" class="form-control" placeholder="E.g., 198500000000">
                </div>

                <div class="form-group">
                    <label class="form-label" for="email">Email Address *</label>
                    <input type="email" id="email" name="email" class="form-control" required placeholder="anura@gccms.gov.lk">
                </div>

                <div class="form-group">
                    <label class="form-label" for="mobile">Mobile Number *</label>
                    <input type="tel" id="mobile" name="mobile" class="form-control" required placeholder="077xxxxxxx">
                </div>

                <div class="form-group">
                    <label class="form-label" for="password">Password *</label>
                    <input type="password" id="password" name="password" class="form-control" required placeholder="Enter password for new account">
                </div>

                <button type="submit" name="register_officer" class="btn btn-primary" style="width: 100%; margin-top: 15px;">
                    <i class="fas fa-plus"></i> Create Officer Account
                </button>
            </form>
        </div>
    </div>
</div>

<?php require_once __DIR__ . '/../layout/admin_footer.php'; ?>
