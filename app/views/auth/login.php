<?php
/**
 * Government Citizen Complaint Management System (GCCMS) - Sri Lanka
 * MVC View: Login Page
 */
require_once __DIR__ . '/../layout/header.php';
?>

<div class="container" style="max-width: 500px; margin: 60px auto;">
    <div class="card">
        <div class="card-header" style="text-align: center; display: block;">
            <h2><?php echo __('login_title'); ?></h2>
            <p style="font-size: 0.85rem; color: var(--text-secondary); margin-top: 5px;">Access citizen and administrative services</p>
        </div>

        <?php if (!empty($error)): ?>
            <div class="alert alert-danger"><i class="fas fa-exclamation-circle"></i> <?php echo $error; ?></div>
        <?php endif; ?>

        <?php if (!empty($success)): ?>
            <div class="alert alert-success"><i class="fas fa-check-circle"></i> <?php echo $success; ?></div>
        <?php endif; ?>

        <form action="<?php echo BASE_URL; ?>?route=auth/login" method="POST">
            <div class="form-group">
                <label class="form-label" for="email"><?php echo __('email'); ?></label>
                <input type="email" id="email" name="email" class="form-control" placeholder="E.g., citizen@gccms.gov.lk" required value="<?php echo isset($_POST['email']) ? sanitize($_POST['email']) : ''; ?>">
            </div>

            <div class="form-group">
                <label class="form-label" for="password"><?php echo __('password'); ?></label>
                <input type="password" id="password" name="password" class="form-control" placeholder="Enter password" required>
            </div>

            <button type="submit" class="btn btn-primary" style="width: 100%; margin-top: 15px;"><i class="fas fa-sign-in-alt"></i> <?php echo __('sign_in'); ?></button>
            
            <div style="margin-top: 20px; text-align: center; font-size: 0.9rem; color: var(--text-secondary);">
                <?php echo __('dont_have_account'); ?> <a href="<?php echo BASE_URL; ?>?route=auth/register" style="font-weight: 600;"><?php echo __('sign_up'); ?></a>
            </div>
        </form>
        
        <!-- Dev Help Box -->
        <details class="login-help-box">
            <summary><i class="fas fa-key"></i> Developer / Testing Accounts</summary>
            <p style="font-size: 0.8rem; color: var(--text-secondary); margin-top: 8px;">Use the credentials below to test different roles. The password for all accounts is <code>password123</code>.</p>
            <ul>
                <li>
                    <strong>System Administrator:</strong><br>
                    Email: <code>admin@gccms.gov.lk</code>
                </li>
                <li>
                    <strong>Department Head (Water Supply):</strong><br>
                    Email: <code>head@gccms.gov.lk</code>
                </li>
                <li>
                    <strong>Officer (Water Supply):</strong><br>
                    Email: <code>officer@gccms.gov.lk</code>
                </li>
                <li>
                    <strong>Registered Citizen:</strong><br>
                    Email: <code>citizen@gccms.gov.lk</code>
                </li>
            </ul>
        </details>
    </div>
</div>

<?php require_once __DIR__ . '/../layout/footer.php'; ?>
