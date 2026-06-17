<?php
/**
 * Government Citizen Complaint Management System (GCCMS) - Sri Lanka
 * MVC View: Citizen Registration Page
 */
require_once __DIR__ . '/../layout/header.php';
?>

<div class="container" style="max-width: 700px; margin: 40px auto;">
    <div class="card">
        <div class="card-header" style="text-align: center; display: block;">
            <h2><?php echo __('register_title'); ?></h2>
            <p style="font-size: 0.85rem; color: var(--text-secondary); margin-top: 5px;">Create an account to submit and track government grievances</p>
        </div>

        <?php if (!empty($error)): ?>
            <div class="alert alert-danger"><i class="fas fa-exclamation-triangle"></i> <?php echo $error; ?></div>
        <?php endif; ?>

        <?php if (!empty($success)): ?>
            <div class="alert alert-success"><i class="fas fa-check-circle"></i> <?php echo $success; ?></div>
        <?php endif; ?>

        <form action="<?php echo BASE_URL; ?>?route=auth/register" method="POST">
            <div class="form-row">
                <div class="form-group">
                    <label class="form-label" for="full_name"><?php echo __('full_name'); ?> *</label>
                    <input type="text" id="full_name" name="full_name" class="form-control" placeholder="E.g., Kamal Perera" required value="<?php echo isset($_POST['full_name']) ? sanitize($_POST['full_name']) : ''; ?>">
                </div>
                <div class="form-group">
                    <label class="form-label" for="nic"><?php echo __('nic'); ?> *</label>
                    <input type="text" id="nic" name="nic" class="form-control" placeholder="E.g., 199012345678" required value="<?php echo isset($_POST['nic']) ? sanitize($_POST['nic']) : ''; ?>">
                </div>
            </div>

            <div class="form-row">
                <div class="form-group">
                    <label class="form-label" for="email"><?php echo __('email'); ?> *</label>
                    <input type="email" id="email" name="email" class="form-control" placeholder="E.g., kamal@gmail.com" required value="<?php echo isset($_POST['email']) ? sanitize($_POST['email']) : ''; ?>">
                </div>
                <div class="form-group">
                    <label class="form-label" for="mobile"><?php echo __('mobile'); ?> *</label>
                    <input type="tel" id="mobile" name="mobile" class="form-control" placeholder="E.g., 0771234567" required value="<?php echo isset($_POST['mobile']) ? sanitize($_POST['mobile']) : ''; ?>">
                </div>
            </div>

            <div class="form-group">
                <label class="form-label" for="address">Permanent Address</label>
                <textarea id="address" name="address" class="form-control" placeholder="Enter your full mailing address"><?php echo isset($_POST['address']) ? sanitize($_POST['address']) : ''; ?></textarea>
            </div>

            <div class="form-row">
                <div class="form-group">
                    <label class="form-label" for="province">Province</label>
                    <select id="province" name="province" class="form-control">
                        <option value="">-- Select Province --</option>
                        <?php foreach (PROVINCES_DISTRICTS as $p => $districts): ?>
                            <option value="<?php echo $p; ?>"><?php echo $p; ?></option>
                        <?php endforeach; ?>
                    </select>
                </div>
                <div class="form-group">
                    <label class="form-label" for="district"><?php echo __('district'); ?></label>
                    <select id="district" name="district" class="form-control">
                        <option value="">-- Select District --</option>
                    </select>
                </div>
                <div class="form-group">
                    <label class="form-label" for="ds_division"><?php echo __('ds_division'); ?></label>
                    <select id="ds_division" name="ds_division" class="form-control">
                        <option value="">-- Select Division --</option>
                    </select>
                </div>
            </div>

            <div class="form-row">
                <div class="form-group">
                    <label class="form-label" for="password"><?php echo __('password'); ?> *</label>
                    <input type="password" id="password" name="password" class="form-control" placeholder="Min. 6 characters" required>
                </div>
                <div class="form-group">
                    <label class="form-label" for="confirm_password">Confirm Password *</label>
                    <input type="password" id="confirm_password" name="confirm_password" class="form-control" placeholder="Re-enter password" required>
                </div>
            </div>

            <div style="margin-top: 30px; display: flex; justify-content: space-between; align-items: center;">
                <span style="font-size: 0.9rem; color: var(--text-secondary);">
                    <?php echo __('already_have_account'); ?> <a href="<?php echo BASE_URL; ?>?route=auth/login" style="font-weight: 600;"><?php echo __('login'); ?></a>
                </span>
                <button type="submit" class="btn btn-primary"><i class="fas fa-user-plus"></i> <?php echo __('register'); ?></button>
            </div>
        </form>
    </div>
</div>

<script>
$(document).ready(function () {
    // Connect dynamic dropdowns to AJAX controller route paths
    $('#province').on('change', function () {
        const province = $(this).val();
        const districtSelect = $('#district');
        const divisionSelect = $('#ds_division');

        districtSelect.html('<option value="">-- Select District --</option>');
        divisionSelect.html('<option value="">-- Select Division --</option>');

        if (!province) return;

        $.getJSON(BASE_URL + '?route=ajax/get-divisions', { type: 'districts', province: province }, function (data) {
            $.each(data, function (index, val) {
                districtSelect.append($('<option></option>').val(val).html(val));
            });
        });
    });

    $('#district').on('change', function () {
        const district = $(this).val();
        const divisionSelect = $('#ds_division');

        divisionSelect.html('<option value="">-- Select Division --</option>');

        if (!district) return;

        $.getJSON(BASE_URL + '?route=ajax/get-divisions', { type: 'divisions', district: district }, function (data) {
            $.each(data, function (index, val) {
                divisionSelect.append($('<option></option>').val(val).html(val));
            });
        });
    });
});
</script>

<?php require_once __DIR__ . '/../layout/footer.php'; ?>
