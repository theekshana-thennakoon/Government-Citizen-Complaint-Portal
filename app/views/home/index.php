<?php
/**
 * Government Citizen Complaint Management System (GCCMS) - Sri Lanka
 * MVC View: Public Homepage
 */
require_once __DIR__ . '/../layout/header.php';
?>

<div class="container">
    <?php if (isset($escalated_count) && $escalated_count > 0): ?>
        <div class="alert alert-info" style="display: flex; align-items: center; gap: 10px;">
            <i class="fas fa-robot" style="font-size: 1.25rem;"></i>
            <span><strong><?php echo __('system_bg_task'); ?></strong> <?php echo __('sla_check_alert', $escalated_count); ?></span>
        </div>
    <?php endif; ?>

    <!-- Hero Section -->
    <section class="hero-section">
        <h2><?php echo __('hero_title'); ?></h2>
        <p><?php echo __('hero_desc'); ?></p>
        <div class="hero-actions">
            <a href="<?php echo BASE_URL; ?>?route=complaint/submit" class="btn btn-primary"><i class="fas fa-edit"></i> <?php echo __('submit_complaint'); ?></a>
            <a href="<?php echo BASE_URL; ?>?route=complaint/submit&anonymous=true" class="btn btn-accent"><i class="fas fa-user-secret"></i> <?php echo __('file_anonymous'); ?></a>
        </div>
    </section>

    <!-- Search Complaint Tracking Widget -->
    <section class="search-widget">
        <form action="<?php echo BASE_URL; ?>?route=complaint/track" method="POST">
            <div class="search-input-group">
                <input type="text" name="complaint_no" placeholder="<?php echo __('search_placeholder'); ?>" required>
                <button type="submit" class="btn btn-primary"><i class="fas fa-search"></i> <?php echo __('track'); ?></button>
            </div>
        </form>
    </section>


    <!-- How It Works Section -->
    <section class="card" style="margin-bottom: 50px;">
        <h3 style="text-align: center; margin-bottom: 30px;"><?php echo __('how_it_works'); ?></h3>
        <div class="steps-container">
            <div class="step-item">
                <div class="step-num">1</div>
                <h4><?php echo __('step_1_title'); ?></h4>
                <p style="font-size: 0.85rem; color: var(--text-secondary); margin-top: 8px;"><?php echo __('step_1_desc'); ?></p>
            </div>
            <div class="step-item">
                <div class="step-num">2</div>
                <h4><?php echo __('step_2_title'); ?></h4>
                <p style="font-size: 0.85rem; color: var(--text-secondary); margin-top: 8px;"><?php echo __('step_2_desc'); ?></p>
            </div>
            <div class="step-item">
                <div class="step-num">3</div>
                <h4><?php echo __('step_3_title'); ?></h4>
                <p style="font-size: 0.85rem; color: var(--text-secondary); margin-top: 8px;"><?php echo __('step_3_desc'); ?></p>
            </div>
            <div class="step-item">
                <div class="step-num">4</div>
                <h4><?php echo __('step_4_title'); ?></h4>
                <p style="font-size: 0.85rem; color: var(--text-secondary); margin-top: 8px;"><?php echo __('step_4_desc'); ?></p>
            </div>
        </div>
    </section>

    <!-- Grid: Announcements and Info -->
    <div style="display: grid; grid-template-columns: 2fr 1fr; gap: 30px; margin-bottom: 30px;">
        <div>
            <h3><?php echo __('announcements'); ?></h3>
            <hr style="border: 0; border-top: 1px solid var(--panel-border); margin: 15px 0;">
            
            <div class="card" style="padding: 16px; margin-bottom: 16px;">
                <h4 style="color: var(--primary-light);"><i class="fas fa-bullhorn"></i> Launch of GCCMS v2.0 Portal</h4>
                <p style="font-size: 0.75rem; color: var(--text-muted); margin-bottom: 8px;">Published: June 17, 2026</p>
                <p style="font-size: 0.9rem;">We have updated the portal with automated AI complaint classification. The system will now suggest matching categories and routing departments instantly as you write descriptions. GPS location pin placement is also active.</p>
            </div>
            
            <div class="card" style="padding: 16px; margin-bottom: 16px;">
                <h4 style="color: var(--primary-light);"><i class="fas fa-info-circle"></i> SMS Notification Integration</h4>
                <p style="font-size: 0.75rem; color: var(--text-muted); margin-bottom: 8px;">Published: June 15, 2026</p>
                <p style="font-size: 0.9rem;">Citizens will now receive real-time SMS status updates when a complaint is assigned, updated, or marked resolved. Ensure you submit a valid mobile number during submission.</p>
            </div>
        </div>

        <div>
            <h3><?php echo __('emergency_contacts'); ?></h3>
            <hr style="border: 0; border-top: 1px solid var(--panel-border); margin: 15px 0;">
            <div class="card" style="padding: 16px;">
                <ul style="list-style: none; display: flex; flex-direction: column; gap: 15px;">
                    <li>
                        <strong style="display: block; font-size: 0.95rem;"><?php echo __('national_police'); ?></strong>
                        <span style="font-size: 1.1rem; color: var(--primary-light); font-weight: bold;"><i class="fas fa-phone-alt"></i> 119</span>
                    </li>
                    <li>
                        <strong style="display: block; font-size: 0.95rem;"><?php echo __('disaster_management'); ?></strong>
                        <span style="font-size: 1.1rem; color: var(--primary-light); font-weight: bold;"><i class="fas fa-phone-alt"></i> 117</span>
                    </li>
                    <li>
                        <strong style="display: block; font-size: 0.95rem;"><?php echo __('gov_info'); ?></strong>
                        <span style="font-size: 1.1rem; color: var(--primary-light); font-weight: bold;"><i class="fas fa-phone-alt"></i> 1919</span>
                    </li>
                    <li>
                        <strong style="display: block; font-size: 0.95rem;"><?php echo __('ceb_breakdown'); ?></strong>
                        <span style="font-size: 1.1rem; color: var(--primary-light); font-weight: bold;"><i class="fas fa-phone-alt"></i> 1987</span>
                    </li>
                </ul>
            </div>
        </div>
    </div>
</div>

<?php require_once __DIR__ . '/../layout/footer.php'; ?>
