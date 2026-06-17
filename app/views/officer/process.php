<?php
/**
 * Government Citizen Complaint Management System (GCCMS) - Sri Lanka
 * MVC View: Officer Portal - Process Complaint File
 */
require_once __DIR__ . '/../layout/admin_header.php';
?>

<div style="margin-bottom: 20px;">
    <a href="<?php echo BASE_URL; ?>?route=officer/dashboard" class="btn btn-secondary btn-sm"><i class="fas fa-arrow-left"></i> Back to Queue</a>
</div>

<?php if (!empty($forward_success)): ?>
    <div class="alert alert-success"><?php echo $forward_success; ?></div>
<?php endif; ?>
<?php if (!empty($forward_error)): ?>
    <div class="alert alert-danger"><?php echo $forward_error; ?></div>
<?php endif; ?>

<div style="display: grid; grid-template-columns: 2fr 1fr; gap: 30px;">
    
    <!-- Left Column: Details, Comments, Attachments -->
    <div>
        <div class="card">
            <div class="card-header" style="margin-bottom: 15px;">
                <div>
                    <h3 style="font-size: 1.3rem;"><?php echo sanitize($complaint['title']); ?></h3>
                    <span style="font-size: 0.8rem; color: var(--text-secondary);">Ref ID: <strong><?php echo $complaint['complaint_no']; ?></strong></span>
                </div>
                <div>
                    <span class="badge <?php echo get_status_class($complaint['status']); ?>" id="current-status-badge">
                        <?php echo get_status_text($complaint['status']); ?>
                    </span>
                </div>
            </div>

            <!-- Meta details grid -->
            <div style="display: grid; grid-template-columns: 1fr 1fr; gap: 15px; margin-bottom: 20px; font-size: 0.9rem; padding-bottom: 15px; border-bottom: 1px solid var(--panel-border);">
                <div>
                    <strong>Submitting Party:</strong> 
                    <?php if ($complaint['citizen_id']): ?>
                        <span style="display: block; font-size: 0.85rem; color: var(--text-secondary); margin-top: 4px;">
                            <i class="fas fa-user"></i> <?php echo sanitize($complaint['citizen_name']); ?><br>
                            <i class="fas fa-phone"></i> <?php echo sanitize($complaint['citizen_mobile']); ?><br>
                            <i class="fas fa-envelope"></i> <?php echo sanitize($complaint['citizen_email']); ?>
                        </span>
                    <?php else: ?>
                        <span style="display: block; font-size: 0.85rem; color: #ff9f43; font-weight: 600; margin-top: 4px;">
                            <i class="fas fa-user-secret"></i> Anonymous Submission
                        </span>
                    <?php endif; ?>
                </div>
                <div>
                    <strong>Routing Location:</strong>
                    <span style="display: block; font-size: 0.85rem; color: var(--text-secondary); margin-top: 4px;">
                        Province: <?php echo sanitize($complaint['province']); ?><br>
                        District: <?php echo sanitize($complaint['district']); ?><br>
                        Division: <?php echo sanitize($complaint['ds_division']); ?><br>
                        Address: <?php echo sanitize($complaint['location'] ?? 'Not specified'); ?>
                    </span>
                </div>
            </div>

            <h4 style="margin-bottom: 8px;">Description</h4>
            <p style="white-space: pre-wrap; font-size: 0.95rem; margin-bottom: 25px;"><?php echo sanitize($complaint['description']); ?></p>

            <!-- Evidence attachments -->
            <?php if (!empty($attachments)): ?>
                <h4 style="margin-bottom: 10px;"><i class="fas fa-paperclip"></i> Uploaded Evidence Files</h4>
                <div style="display: flex; flex-direction: column; gap: 8px; margin-bottom: 25px;">
                    <?php foreach ($attachments as $att): ?>
                        <a href="<?php echo UPLOAD_URL . $att['file_path']; ?>" target="_blank" style="display: flex; align-items: center; gap: 10px; background: var(--table-header-bg); padding: 8px 12px; border-radius: 6px; font-size: 0.85rem; border: 1px solid var(--panel-border);">
                            <i class="fas fa-file-download" style="color: var(--primary-light);"></i>
                            <span><?php echo sanitize($att['file_name']); ?></span>
                        </a>
                    <?php endforeach; ?>
                </div>
            <?php endif; ?>

            <!-- GPS Map Pin View -->
            <?php if ($complaint['latitude'] && $complaint['longitude']): ?>
                <h4 style="margin-bottom: 10px;"><i class="fas fa-map-marked-alt"></i> Geolocation Details</h4>
                <div class="card" style="padding: 10px; background: var(--table-header-bg); margin-bottom: 25px;">
                    <div class="map-simulator" style="height: 180px; pointer-events: none;">
                        <div class="map-grid-bg"></div>
                        <div class="map-crosshair" style="left: 50%; top: 50%;"></div>
                        <div class="map-status-overlay">GPS Coordinates Locked</div>
                    </div>
                    <p style="font-size: 0.8rem; font-family: monospace; text-align: center; margin-top: 8px;">
                        Latitude: <?php echo $complaint['latitude']; ?> | Longitude: <?php echo $complaint['longitude']; ?>
                    </p>
                </div>
            <?php endif; ?>

            <!-- Comments thread -->
            <h4 style="margin-bottom: 12px;"><i class="fas fa-comments"></i> Case Notes & Communications</h4>
            <div class="comments-thread" id="comments-box">
                <?php if (empty($comments)): ?>
                    <p style="font-size: 0.85rem; color: var(--text-secondary); italic;" id="no-comments-msg">No timeline notes logged yet.</p>
                <?php else: ?>
                    <?php foreach ($comments as $com): ?>
                        <div class="comment-bubble <?php 
                            if ($com['is_internal']) echo 'internal';
                            elseif ($com['role'] === 'citizen') echo 'citizen';
                            else echo 'official';
                        ?>">
                            <div class="comment-meta">
                                <strong>
                                    <?php echo sanitize($com['full_name']); ?> 
                                    (<?php echo $com['role'] === 'citizen' ? 'Citizen' : ucfirst($com['role']); ?>)
                                </strong>
                                <span><?php echo date('M d, Y h:i A', strtotime($com['created_at'])); ?></span>
                            </div>
                            <p style="font-size: 0.9rem; margin: 0; white-space: pre-wrap;"><?php echo sanitize($com['comment']); ?></p>
                            <?php if ($com['is_internal']): ?>
                                <span style="font-size: 0.65rem; color: #ff4d4d; font-weight: bold; display: block; margin-top: 4px;"><i class="fas fa-eye-slash"></i> Internal Note (Hidden from citizen)</span>
                            <?php endif; ?>
                        </div>
                    <?php endforeach; ?>
                <?php endif; ?>
            </div>

            <!-- Comment form -->
            <div style="border-top: 1px solid var(--panel-border); padding-top: 20px; margin-top: 20px;">
                <h4 style="font-size: 0.95rem; margin-bottom: 10px;">Add Case Note or reply</h4>
                <form id="comment-form">
                    <input type="hidden" name="complaint_id" value="<?php echo $complaint['id']; ?>">
                    
                    <div class="form-group">
                        <textarea id="comment-text" name="comment" class="form-control" placeholder="Write message here..." required style="min-height: 80px;"></textarea>
                    </div>

                    <div style="display: flex; justify-content: space-between; align-items: center;">
                        <label style="display: flex; align-items: center; gap: 8px; font-size: 0.85rem; cursor: pointer;">
                            <input type="checkbox" id="comment-internal" name="is_internal" value="1" checked> 
                            <span>Internal Staff Note only (Secret)</span>
                        </label>
                        <button type="submit" class="btn btn-secondary btn-sm"><i class="fas fa-comment-dots"></i> Add Note</button>
                    </div>
                </form>
            </div>
        </div>
    </div>

    <!-- Right Column: Status Operations, Forwarding -->
    <div>
        
        <!-- Status Panel -->
        <div class="card" style="border-top: 4px solid var(--primary-color);">
            <h3 style="font-size: 1.1rem; margin-bottom: 12px;">Case Action Panel</h3>
            <hr style="border: 0; border-top: 1px solid var(--panel-border); margin-bottom: 15px;">

            <form id="status-form">
                <input type="hidden" name="complaint_id" value="<?php echo $complaint['id']; ?>">
                
                <div class="form-group">
                    <label class="form-label" for="status-select">Set Status</label>
                    <select id="status-select" name="status" class="form-control" required>
                        <option value="investigating" <?php echo $complaint['status'] === 'investigating' ? 'selected' : ''; ?>>Under Investigation</option>
                        <option value="info_requested" <?php echo $complaint['status'] === 'info_requested' ? 'selected' : ''; ?>>Request More Info</option>
                        <option value="resolved" <?php echo $complaint['status'] === 'resolved' ? 'selected' : ''; ?>>Resolve Complaint</option>
                        <option value="rejected" <?php echo $complaint['status'] === 'rejected' ? 'selected' : ''; ?>>Reject Complaint</option>
                    </select>
                </div>

                <div class="form-group">
                    <label class="form-label" for="status-remarks">Action Remarks / Description *</label>
                    <textarea id="status-remarks" name="remarks" class="form-control" placeholder="Provide reason..." required style="min-height: 90px;"></textarea>
                </div>

                <button type="submit" class="btn btn-primary" style="width: 100%;"><i class="fas fa-check-circle"></i> Commit Status Update</button>
            </form>
        </div>

        <!-- Forwarding Panel -->
        <div class="card">
            <h3 style="font-size: 1.1rem; margin-bottom: 12px;">Forward Complaint</h3>
            <hr style="border: 0; border-top: 1px solid var(--panel-border); margin-bottom: 15px;">
            <p style="font-size: 0.8rem; color: var(--text-secondary); margin-bottom: 15px;">If this issue falls under another agency, forward it. It will release your active assignment.</p>
            
            <form action="<?php echo BASE_URL; ?>?route=officer/process/<?php echo $complaint['id']; ?>" method="POST">
                <div class="form-group">
                    <label class="form-label" for="target_dept_id">Select Target Department</label>
                    <select id="target_dept_id" name="target_dept_id" class="form-control" required>
                        <option value="">-- Choose Agency --</option>
                        <?php foreach ($all_departments as $d): ?>
                            <option value="<?php echo $d['id']; ?>"><?php echo sanitize($d['department_name']); ?></option>
                        <?php endforeach; ?>
                    </select>
                </div>
                <button type="submit" name="submit_forward" class="btn btn-secondary" style="width: 100%;"><i class="fas fa-share-square"></i> Forward & Release</button>
            </form>
        </div>

        <!-- Status History log -->
        <div class="card" style="padding: 16px;">
            <h4 style="font-size: 0.95rem; margin-bottom: 12px;">Timeline History Logs</h4>
            <div style="display: flex; flex-direction: column; gap: 12px; font-size: 0.8rem;" id="history-box">
                <?php foreach ($history as $h): ?>
                    <div style="border-bottom: 1px solid var(--panel-border); padding-bottom: 8px;">
                        <div style="display: flex; justify-content: space-between; font-weight: 600; margin-bottom: 2px;">
                            <span style="color: var(--primary-light);"><?php echo get_status_text($h['new_status']); ?></span>
                            <span style="color: var(--text-muted); font-size: 0.7rem;"><?php echo date('Y-m-d H:i', strtotime($h['changed_at'])); ?></span>
                        </div>
                        <p style="margin: 0; color: var(--text-secondary);"><?php echo sanitize($h['remarks']); ?></p>
                        <?php if ($h['full_name']): ?>
                            <span style="font-size: 0.7rem; color: var(--text-muted);">By: <?php echo sanitize($h['full_name']); ?></span>
                        <?php endif; ?>
                    </div>
                <?php endforeach; ?>
            </div>
        </div>
    </div>
</div>

<script>
$(document).ready(function() {
    // Post comment via AJAX controller route
    $('#comment-form').on('submit', function(e) {
        e.preventDefault();
        const comment = $('#comment-text').val();
        const internal = $('#comment-internal').is(':checked') ? '1' : '0';
        const compId = $('input[name="complaint_id"]').val();
        
        $.post(BASE_URL + '?route=ajax/add-comment', {
            complaint_id: compId,
            comment: comment,
            is_internal: internal
        }, function(response) {
            if(response.success) {
                location.reload();
            } else {
                alert('Failed to post comment: ' + response.error);
            }
        }, 'json');
    });

    // Update status via AJAX controller route
    $('#status-form').on('submit', function(e) {
        e.preventDefault();
        const status = $('#status-select').val();
        const remarks = $('#status-remarks').val();
        const compId = $('input[name="complaint_id"]').val();
        
        $.post(BASE_URL + '?route=ajax/update-status', {
            complaint_id: compId,
            status: status,
            remarks: remarks
        }, function(response) {
            if(response.success) {
                location.reload();
            } else {
                alert('Failed to update status: ' + response.error);
            }
        }, 'json');
    });
});
</script>

<?php require_once __DIR__ . '/../layout/admin_footer.php'; ?>
