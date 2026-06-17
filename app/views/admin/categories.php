<?php
/**
 * Government Citizen Complaint Management System (GCCMS) - Sri Lanka
 * MVC View: Admin Portal - Manage Complaint Categories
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
    
    <!-- Left Column: Category List -->
    <div>
        <div class="card">
            <div class="card-header">
                <h3>Complaint Categories & Routing</h3>
            </div>
            
            <div class="table-responsive">
                <table class="data-table" style="font-size: 0.85rem;">
                    <thead>
                        <tr>
                            <th>ID</th>
                            <th>Category Name</th>
                            <th>Description</th>
                            <th>Default Agency Routing</th>
                            <th>Total Complaints</th>
                            <th>Status</th>
                        </tr>
                    </thead>
                    <tbody>
                        <?php foreach ($categories as $c): ?>
                            <tr>
                                <td><strong><?php echo $c['id']; ?></strong></td>
                                <td><strong style="color: var(--primary-dark);"><?php echo sanitize($c['category_name']); ?></strong></td>
                                <td><span style="font-size:0.8rem; color: var(--text-secondary);"><?php echo sanitize($c['description']); ?></span></td>
                                <td><strong style="color: var(--primary-light);"><?php echo sanitize($c['department_name'] ?? 'Manual Allocation'); ?></strong></td>
                                <td style="text-align: center;"><strong><?php echo $c['complaint_count']; ?></strong></td>
                                <td>
                                    <span class="badge <?php echo $c['status'] === 'active' ? 'status-resolved' : 'status-closed'; ?>">
                                        <?php echo ucfirst($c['status']); ?>
                                    </span>
                                </td>
                            </tr>
                        <?php endforeach; ?>
                    </tbody>
                </table>
            </div>
        </div>
    </div>

    <!-- Right Column: Add Category -->
    <div>
        <div class="card">
            <div class="card-header">
                <h3>Create New Category</h3>
            </div>
            
            <form action="<?php echo BASE_URL; ?>?route=admin/categories" method="POST">
                <div class="form-group">
                    <label class="form-label" for="category_name">Category Name *</label>
                    <input type="text" id="category_name" name="category_name" class="form-control" required placeholder="E.g., Public Safety">
                </div>

                <div class="form-group">
                    <label class="form-label" for="description">Brief Description</label>
                    <textarea id="description" name="description" class="form-control" placeholder="E.g., Law enforcement etc."></textarea>
                </div>

                <div class="form-group">
                    <label class="form-label" for="default_department_id">Default Department Routing</label>
                    <select id="default_department_id" name="default_department_id" class="form-control">
                        <option value="">-- No Auto Routing --</option>
                        <?php foreach ($departments as $d): ?>
                            <option value="<?php echo $d['id']; ?>"><?php echo sanitize($d['department_name']); ?></option>
                        <?php endforeach; ?>
                    </select>
                </div>

                <button type="submit" name="create_category" class="btn btn-primary" style="width: 100%; margin-top: 15px;"><i class="fas fa-plus"></i> Add Category</button>
            </form>
        </div>
    </div>
</div>

<?php require_once __DIR__ . '/../layout/admin_footer.php'; ?>
