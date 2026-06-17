<?php
/**
 * Government Citizen Complaint Management System (GCCMS) - Sri Lanka
 * MVC View: Admin Portal - Manage Government Departments
 */
require_once __DIR__ . '/../layout/admin_header.php';
?>

<?php if (!empty($success)): ?>
    <div class="alert alert-success"><i class="fas fa-check-circle"></i> <?php echo $success; ?></div>
<?php endif; ?>
<?php if (!empty($error)): ?>
    <div class="alert alert-danger"><i class="fas fa-exclamation-triangle"></i> <?php echo $error; ?></div>
<?php endif; ?>

<div style="display: grid; grid-template-columns: 2fr 1fr; gap: 30px;">
    
    <!-- Left Column: Department List -->
    <div>
        <div class="card">
            <div class="card-header">
                <h3>Registered Public Authorities</h3>
            </div>
            
            <div class="table-responsive">
                <table class="data-table" style="font-size: 0.85rem;">
                    <thead>
                        <tr>
                            <th>ID</th>
                            <th>Department Name</th>
                            <th>Description</th>
                            <th>Staff Officers</th>
                            <th>Complaints Routed</th>
                            <th>Status</th>
                        </tr>
                    </thead>
                    <tbody>
                        <?php foreach ($depts as $d): ?>
                            <tr>
                                <td><strong><?php echo $d['id']; ?></strong></td>
                                <td><strong style="color: var(--primary-dark);"><?php echo sanitize($d['department_name']); ?></strong></td>
                                <td><span style="font-size:0.8rem; color: var(--text-secondary);"><?php echo sanitize($d['description']); ?></span></td>
                                <td style="text-align: center;"><strong><?php echo $d['officer_count']; ?></strong></td>
                                <td style="text-align: center;"><strong><?php echo $d['complaint_count']; ?></strong></td>
                                <td>
                                    <span class="badge <?php echo $d['status'] === 'active' ? 'status-resolved' : 'status-closed'; ?>">
                                        <?php echo ucfirst($d['status']); ?>
                                    </span>
                                </td>
                            </tr>
                        <?php endforeach; ?>
                    </tbody>
                </table>
            </div>
        </div>
    </div>

    <!-- Right Column: Add Department -->
    <div>
        <div class="card">
            <div class="card-header">
                <h3>Register New Department</h3>
            </div>
            
            <form action="<?php echo BASE_URL; ?>?route=admin/departments" method="POST">
                <div class="form-group">
                    <label class="form-label" for="department_name">Department / Authority Name *</label>
                    <input type="text" id="department_name" name="department_name" class="form-control" required placeholder="E.g., Ceylon Electricity Board">
                </div>

                <div class="form-group">
                    <label class="form-label" for="description">Brief Description</label>
                    <textarea id="description" name="description" class="form-control" placeholder="E.g., Power supply."></textarea>
                </div>

                <button type="submit" name="create_dept" class="btn btn-primary" style="width: 100%; margin-top: 15px;"><i class="fas fa-plus"></i> Add Department</button>
            </form>
        </div>
    </div>
</div>

<?php require_once __DIR__ . '/../layout/admin_footer.php'; ?>
