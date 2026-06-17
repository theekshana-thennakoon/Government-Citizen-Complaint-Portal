<?php
/**
 * Government Citizen Complaint Management System (GCCMS) - Sri Lanka
 * MVC View: Admin Portal - Manage Staff Users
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
    
    <!-- Left Column: Staff Users List -->
    <div>
        <div class="card">
            <div class="card-header">
                <h3>Registered Staff Accounts</h3>
            </div>
            
            <div class="table-responsive">
                <table class="data-table" style="font-size: 0.85rem;">
                    <thead>
                        <tr>
                            <th>NIC</th>
                            <th>Name</th>
                            <th>Email & Phone</th>
                            <th>Role</th>
                            <th>Department</th>
                            <th>Status</th>
                            <th>Action</th>
                        </tr>
                    </thead>
                    <tbody>
                        <?php foreach ($staff as $s): ?>
                            <tr>
                                <td style="font-family: monospace; font-weight: bold;"><?php echo $s['nic'] ?? 'N/A'; ?></td>
                                <td><strong style="color: var(--primary-dark);"><?php echo sanitize($s['full_name']); ?></strong></td>
                                <td>
                                    <span style="display:block;"><?php echo sanitize($s['email']); ?></span>
                                    <span style="font-size: 0.75rem; color: var(--text-secondary);"><?php echo sanitize($s['mobile']); ?></span>
                                </td>
                                <td>
                                    <span class="badge <?php 
                                        if($s['role'] === 'admin') echo 'priority-urgent';
                                        elseif($s['role'] === 'dept_head') echo 'priority-high';
                                        else echo 'priority-medium';
                                    ?>">
                                        <?php 
                                            if($s['role'] === 'admin') echo 'Admin';
                                            elseif($s['role'] === 'dept_head') echo 'Head';
                                            else echo 'Officer';
                                        ?>
                                    </span>
                                </td>
                                <td><?php echo sanitize($s['department_name'] ?? 'N/A'); ?></td>
                                <td>
                                    <span class="badge <?php echo $s['status'] === 'active' ? 'status-resolved' : 'status-closed'; ?>">
                                        <?php echo ucfirst($s['status']); ?>
                                    </span>
                                </td>
                                <td>
                                    <?php if ($s['id'] !== $_SESSION['user_id']): ?>
                                        <a href="<?php echo BASE_URL; ?>?route=admin/users&toggle_status=<?php echo $s['id']; ?>" class="btn btn-secondary btn-sm" style="padding: 4px 8px;">
                                            <i class="fas <?php echo $s['status'] === 'active' ? 'fa-toggle-on' : 'fa-toggle-off'; ?>"></i> Toggle
                                        </a>
                                    <?php else: ?>
                                        <span style="font-size: 0.75rem; color: var(--text-muted); font-style: italic;">Current Session</span>
                                    <?php endif; ?>
                                </td>
                            </tr>
                        <?php endforeach; ?>
                    </tbody>
                </table>
            </div>
        </div>
    </div>

    <!-- Right Column: Add Staff User -->
    <div>
        <div class="card">
            <div class="card-header">
                <h3>Add New Staff User</h3>
            </div>
            
            <form action="<?php echo BASE_URL; ?>?route=admin/users" method="POST">
                <div class="form-group">
                    <label class="form-label" for="full_name">Full Name *</label>
                    <input type="text" id="full_name" name="full_name" class="form-control" required placeholder="E.g., Dr. Ruwan Gamage">
                </div>

                <div class="form-group">
                    <label class="form-label" for="nic">NIC Number</label>
                    <input type="text" id="nic" name="nic" class="form-control" placeholder="E.g., 198000000000">
                </div>

                <div class="form-group">
                    <label class="form-label" for="email">Email Address *</label>
                    <input type="email" id="email" name="email" class="form-control" required placeholder="ruwan@gccms.gov.lk">
                </div>

                <div class="form-group">
                    <label class="form-label" for="mobile">Mobile Number *</label>
                    <input type="tel" id="mobile" name="mobile" class="form-control" required placeholder="077xxxxxxx">
                </div>

                <div class="form-group">
                    <label class="form-label" for="role-select">Access Role *</label>
                    <select id="role-select" name="role" class="form-control" required>
                        <option value="officer">Investigating Officer</option>
                        <option value="dept_head">Department Head</option>
                        <option value="admin">System Administrator</option>
                    </select>
                </div>

                <div class="form-group" id="dept-form-group">
                    <label class="form-label" for="department_id">Department / Agency</label>
                    <select id="department_id" name="department_id" class="form-control">
                        <option value="">-- Select Agency --</option>
                        <?php foreach ($departments as $d): ?>
                            <option value="<?php echo $d['id']; ?>"><?php echo sanitize($d['department_name']); ?></option>
                        <?php endforeach; ?>
                    </select>
                </div>

                <div class="form-group">
                    <label class="form-label" for="password">Password *</label>
                    <input type="password" id="password" name="password" class="form-control" required placeholder="Password">
                </div>

                <button type="submit" name="register_staff" class="btn btn-primary" style="width: 100%; margin-top: 15px;"><i class="fas fa-plus"></i> Create Account</button>
            </form>
        </div>
    </div>
</div>

<script>
$(document).ready(function() {
    $('#role-select').on('change', function() {
        const role = $(this).val();
        if(role === 'admin') {
            $('#dept-form-group').slideUp();
            $('#department_id').val('');
        } else {
            $('#dept-form-group').slideDown();
        }
    });
});
</script>

<?php require_once __DIR__ . '/../layout/admin_footer.php'; ?>
