<?php
/**
 * Government Citizen Complaint Management System (GCCMS) - Sri Lanka
 * MVC View: Public Tracking & Citizen Interaction Page
 */
require_once __DIR__ . '/../layout/header.php';
?>

<div class="container" style="max-width: 900px; margin: 30px auto;">
    
    <?php if (!empty($error)): ?>
        <div class="alert alert-danger"><i class="fas fa-exclamation-circle"></i> <?php echo $error; ?></div>
    <?php endif; ?>

    <?php if (!empty($success)): ?>
        <div class="alert alert-success"><i class="fas fa-check-circle"></i> <?php echo $success; ?></div>
    <?php endif; ?>

    <!-- Identity Verification check -->
    <?php if ($verification_required): ?>
        <div class="card" style="max-width: 500px; margin: 50px auto; text-align: center;">
            <div style="font-size: 3rem; color: var(--accent-color); margin-bottom: 20px;">
                <i class="fas fa-lock"></i>
            </div>
            <h2>Verification Required</h2>
            <p style="font-size: 0.9rem; color: var(--text-secondary); margin-top: 8px;">
                <?php if ($verification_type === 'pin'): ?>
                    This is an anonymous complaint. Please enter the 6-digit access PIN sent to you during submission.
                <?php else: ?>
                    To protect citizen privacy, enter the NIC or Mobile Number of the citizen who submitted this complaint.
                <?php endif; ?>
            </p>

            <form action="<?php echo BASE_URL; ?>?route=complaint/track" method="POST" style="margin-top: 25px;">
                <input type="hidden" name="complaint_no" value="<?php echo $complaint_no; ?>">
                
                <div class="form-group">
                    <?php if ($verification_type === 'pin'): ?>
                        <input type="password" name="pin" class="form-control" placeholder="Enter 6-Digit PIN" required style="text-align: center; font-size: 1.2rem; letter-spacing: 5px;">
                    <?php else: ?>
                        <input type="text" name="verification_input" class="form-control" placeholder="Enter Submitter NIC or Mobile" required style="text-align: center; font-size: 1.05rem;">
                    <?php endif; ?>
                </div>

                <div style="display: flex; gap: 15px; margin-top: 25px;">
                    <a href="<?php echo BASE_URL; ?>?route=complaint/track" class="btn btn-secondary" style="flex: 1;">Back</a>
                    <button type="submit" class="btn btn-primary" style="flex: 2;">Verify Identity</button>
                </div>
            </form>
        </div>

    <!-- Simple Search box -->
    <?php elseif (!$complaint): ?>
        <div class="card" style="max-width: 600px; margin: 40px auto;">
            <div class="card-header" style="text-align: center; display: block;">
                <h2><?php echo __('track_complaint'); ?></h2>
                <p style="font-size: 0.85rem; color: var(--text-secondary); margin-top: 5px;">View timeline milestones, read notes, and rate the resolution</p>
            </div>

            <form action="<?php echo BASE_URL; ?>?route=complaint/track" method="GET">
                <input type="hidden" name="route" value="complaint/track">
                
                <div class="form-group">
                    <label class="form-label" for="complaint_no">Complaint Reference ID *</label>
                    <input type="text" id="complaint_no" name="complaint_no" class="form-control" placeholder="E.g., GCCMS-2026-0001" required value="<?php echo $complaint_no; ?>">
                </div>

                <div class="form-group">
                    <label class="form-label" for="pin">Access PIN (For Anonymous Submissions only)</label>
                    <input type="password" id="pin" name="pin" class="form-control" placeholder="6-Digit PIN" value="<?php echo $pin; ?>">
                </div>

                <button type="submit" class="btn btn-primary" style="width: 100%; margin-top: 15px;"><i class="fas fa-search"></i> <?php echo __('track'); ?></button>
            </form>
        </div>

    <!-- Tracking Detail Workspace -->
    <?php else: ?>
        
        <div style="display: flex; justify-content: space-between; align-items: center; margin-bottom: 20px;">
            <a href="<?php echo BASE_URL; ?>?route=complaint/track" class="btn btn-secondary btn-sm"><i class="fas fa-arrow-left"></i> Track Another</a>
            
            <?php if ($complaint['escalated']): ?>
                <span class="escalation-badge">
                    <i class="fas fa-exclamation-triangle"></i> Escalated Case
                </span>
            <?php endif; ?>
        </div>

        <div class="card">
            <div class="card-header">
                <div>
                    <h3 style="font-size: 1.4rem;"><?php echo sanitize($complaint['title']); ?></h3>
                    <span style="font-size: 0.85rem; color: var(--text-secondary);">Ref ID: <strong><?php echo $complaint['complaint_no']; ?></strong></span>
                </div>
                <div>
                    <span class="badge <?php echo get_status_class($complaint['status']); ?>">
                        <?php echo get_status_text($complaint['status']); ?>
                    </span>
                </div>
            </div>

            <!-- Metadata parameters -->
            <div style="display: grid; grid-template-columns: repeat(auto-fit, minmax(200px, 1fr)); gap: 20px; margin-bottom: 25px; padding-bottom: 20px; border-bottom: 1px solid var(--panel-border);">
                <div>
                    <strong style="display: block; font-size: 0.8rem; color: var(--text-muted);">CATEGORY</strong>
                    <span style="font-size: 0.95rem; font-weight: 500;"><?php echo sanitize($complaint['category_name']); ?></span>
                </div>
                <div>
                    <strong style="display: block; font-size: 0.8rem; color: var(--text-muted);">ASSIGNED DEPARTMENT</strong>
                    <span style="font-size: 0.95rem; font-weight: 500;"><?php echo sanitize($complaint['department_name'] ?? 'Pending Allocation'); ?></span>
                </div>
                <div>
                    <strong style="display: block; font-size: 0.8rem; color: var(--text-muted);">PRIORITY</strong>
                    <span class="badge <?php echo get_priority_class($complaint['priority']); ?>"><?php echo ucfirst($complaint['priority']); ?></span>
                </div>
                <div>
                    <strong style="display: block; font-size: 0.8rem; color: var(--text-muted);">SUBMITTED DATE</strong>
                    <span style="font-size: 0.95rem; font-weight: 500;"><?php echo date('M d, Y h:i A', strtotime($complaint['created_at'])); ?></span>
                </div>
            </div>

            <div style="display: grid; grid-template-columns: 2fr 1fr; gap: 30px;">
                <!-- Description, Comments and Replies -->
                <div>
                    <h4 style="margin-bottom: 10px;">Grievance Details</h4>
                    <p style="white-space: pre-wrap; font-size: 0.95rem; margin-bottom: 30px;"><?php echo sanitize($complaint['description']); ?></p>

                    <!-- Attached files -->
                    <?php if (!empty($attachments)): ?>
                        <h4 style="margin-bottom: 12px;"><i class="fas fa-paperclip"></i> Uploaded Evidence</h4>
                        <div style="display: flex; flex-direction: column; gap: 8px; margin-bottom: 30px;">
                            <?php foreach ($attachments as $att): ?>
                                <a href="<?php echo UPLOAD_URL . $att['file_path']; ?>" target="_blank" style="display: flex; align-items: center; gap: 10px; background: var(--table-header-bg); padding: 8px 12px; border-radius: 6px; font-size: 0.85rem; border: 1px solid var(--panel-border);">
                                    <i class="fas fa-file-download" style="color: var(--primary-light);"></i>
                                    <span><?php echo sanitize($att['file_name']); ?></span>
                                </a>
                            <?php endforeach; ?>
                        </div>
                    <?php endif; ?>

                    <!-- Public Comments Thread -->
                    <h4 style="margin-bottom: 15px;"><i class="fas fa-comments"></i> Communication Thread</h4>
                    <div class="comments-thread">
                        <?php if (empty($comments)): ?>
                            <p style="font-size: 0.85rem; color: var(--text-secondary); italic;">No public communication yet.</p>
                        <?php else: ?>
                            <?php foreach ($comments as $com): ?>
                                <div class="comment-bubble <?php echo $com['role'] === 'citizen' ? 'citizen' : 'official'; ?>">
                                    <div class="comment-meta">
                                        <strong><?php echo $com['role'] === 'citizen' ? 'Citizen (You)' : sanitize($com['full_name']); ?></strong>
                                        <span><?php echo date('M d, Y h:i A', strtotime($com['created_at'])); ?></span>
                                    </div>
                                    <p style="font-size: 0.9rem; margin: 0; white-space: pre-wrap;"><?php echo sanitize($com['comment']); ?></p>
                                </div>
                            <?php endforeach; ?>
                        <?php endif; ?>
                    </div>

                    <!-- Citizen comments input -->
                    <?php if ($complaint['status'] !== 'closed' && $complaint['status'] !== 'rejected'): ?>
                        <div class="card" style="background: var(--table-header-bg); border: 1px solid var(--panel-border); margin-top: 25px; padding: 16px;">
                            <?php if ($complaint['status'] === 'info_requested'): ?>
                                <div class="alert alert-danger" style="margin-bottom: 15px;">
                                    <i class="fas fa-exclamation-circle"></i> <strong>Information Requested:</strong> Government officers have requested additional details to proceed with your investigation. Please reply below.
                                </div>
                            <?php endif; ?>
                            
                            <h4 style="font-size: 1rem; margin-bottom: 12px;">Post a Response</h4>
                            <form action="<?php echo BASE_URL; ?>?route=complaint/track" method="POST" enctype="multipart/form-data">
                                <input type="hidden" name="complaint_id" value="<?php echo $complaint['id']; ?>">
                                <input type="hidden" name="pin" value="<?php echo $pin; ?>">
                                <input type="hidden" name="verification_input" value="<?php echo $verification_input; ?>">

                                <div class="form-group">
                                    <textarea name="reply_comment" class="form-control" placeholder="Write your response or upload files here..." required style="min-height: 80px;"></textarea>
                                </div>
                                <div class="form-group">
                                    <label class="form-label" style="font-size: 0.8rem;">Attach Additional Document (Optional)</label>
                                    <input type="file" name="evidence" class="form-control" style="font-size: 0.8rem; padding: 6px 12px;">
                                </div>
                                <button type="submit" name="submit_reply" class="btn btn-primary btn-sm"><i class="fas fa-reply"></i> Submit Reply</button>
                            </form>
                        </div>
                    <?php endif; ?>

                    <!-- Star Ratings satisfaction widget -->
                    <?php if ($complaint['status'] === 'resolved'): ?>
                        <div class="card" style="background: rgba(223, 169, 31, 0.08); border: 2px solid var(--accent-color); margin-top: 30px; padding: 20px;">
                            <h4 style="color: var(--text-primary); margin-bottom: 8px;"><i class="fas fa-star"></i> Rate Service Resolution</h4>
                            <p style="font-size: 0.85rem; color: var(--text-secondary); margin-bottom: 15px;">This complaint has been marked resolved. Please rate the speed and quality of response to close the file.</p>
                            
                            <form action="<?php echo BASE_URL; ?>?route=complaint/track" method="POST">
                                <input type="hidden" name="complaint_id" value="<?php echo $complaint['id']; ?>">
                                <input type="hidden" name="pin" value="<?php echo $pin; ?>">
                                <input type="hidden" name="verification_input" value="<?php echo $verification_input; ?>">
                                
                                <div class="rating-stars">
                                    <input type="radio" id="star5" name="rating" value="5" required><label for="star5" class="fas fa-star"></label>
                                    <input type="radio" id="star4" name="rating" value="4"><label for="star4" class="fas fa-star"></label>
                                    <input type="radio" id="star3" name="rating" value="3"><label for="star3" class="fas fa-star"></label>
                                    <input type="radio" id="star2" name="rating" value="2"><label for="star2" class="fas fa-star"></label>
                                    <input type="radio" id="star1" name="rating" value="1"><label for="star1" class="fas fa-star"></label>
                                </div>

                                <div class="form-group" style="margin-top: 15px;">
                                    <label class="form-label" for="feedback_text">Optional Feedback Comments</label>
                                    <textarea id="feedback_text" name="feedback_text" class="form-control" placeholder="Share your experience..." style="min-height: 70px;"></textarea>
                                </div>

                                <button type="submit" name="submit_feedback" class="btn btn-accent"><i class="fas fa-check-double"></i> Submit Rating & Close Case</button>
                            </form>
                        </div>
                    <?php endif; ?>
                </div>

                <!-- Right Column: Visual Timeline -->
                <div>
                    <h4 style="margin-bottom: 15px;">Resolution Timeline</h4>
                    <div class="timeline">
                        <?php foreach ($history as $index => $hist): ?>
                            <div class="timeline-item">
                                <div class="timeline-dot <?php echo $index === 0 ? 'active' : ''; ?>"></div>
                                <div class="timeline-content">
                                    <div class="timeline-time"><?php echo date('M d, Y h:i A', strtotime($hist['changed_at'])); ?></div>
                                    <div style="font-weight: 700; margin: 4px 0; font-size: 0.85rem; color: var(--primary-color);">
                                        <?php echo get_status_text($hist['new_status']); ?>
                                    </div>
                                    <?php if (!empty($hist['remarks'])): ?>
                                        <p style="font-size: 0.8rem; color: var(--text-secondary); margin: 0;"><?php echo sanitize($hist['remarks']); ?></p>
                                    <?php endif; ?>
                                    <?php if (!empty($hist['full_name'])): ?>
                                        <span style="font-size: 0.7rem; color: var(--text-muted); display: block; margin-top: 4px;">By: <?php echo sanitize($hist['full_name']); ?> (<?php echo ucfirst($hist['role']); ?>)</span>
                                    <?php endif; ?>
                                </div>
                            </div>
                        <?php endforeach; ?>
                    </div>
                    
                    <div class="card" style="padding: 16px; border-top: 3px solid var(--primary-light); margin-top: 20px;">
                        <h4 style="font-size: 0.95rem; margin-bottom: 12px; color: var(--primary-color); border-bottom: 1px solid var(--panel-border); padding-bottom: 6px;"><i class="fas fa-map-marker-alt"></i> Geographic & Location Info</h4>
                        <ul style="list-style: none; font-size: 0.85rem; display: flex; flex-direction: column; gap: 8px;">
                            <li><strong>Province:</strong> <?php echo sanitize($complaint['province']); ?></li>
                            <li><strong>District:</strong> <?php echo sanitize($complaint['district']); ?></li>
                            <li><strong>DS Division:</strong> <?php echo sanitize($complaint['ds_division']); ?></li>
                            <?php if (!empty($complaint['location'])): ?>
                                <li><strong>Address:</strong> <?php echo sanitize($complaint['location']); ?></li>
                            <?php endif; ?>
                            <?php if (!empty($complaint['latitude']) && !empty($complaint['longitude'])): ?>
                                <li><strong>GPS Coordinates:</strong> <?php echo $complaint['latitude']; ?>, <?php echo $complaint['longitude']; ?></li>
                                <li>
                                    <a href="https://maps.google.com/?q=<?php echo $complaint['latitude']; ?>,<?php echo $complaint['longitude']; ?>" target="_blank" class="btn btn-secondary btn-sm" style="font-size: 0.75rem; padding: 4px 8px; margin-top: 5px; width: 100%; display: inline-flex; align-items: center; justify-content: center; gap: 5px;">
                                        <i class="fas fa-external-link-alt"></i> View on Google Maps
                                    </a>
                                </li>
                            <?php endif; ?>
                        </ul>
                    </div>

                    <div class="card" style="padding: 16px; border-top: 3px solid var(--accent-color); margin-top: 20px;">
                        <h4 style="font-size: 0.95rem; margin-bottom: 12px; color: var(--text-primary); border-bottom: 1px solid var(--panel-border); padding-bottom: 6px;"><i class="fas fa-user-shield"></i> Submitter Details</h4>
                        <ul style="list-style: none; font-size: 0.85rem; display: flex; flex-direction: column; gap: 8px;">
                            <?php if (empty($complaint['citizen_id'])): ?>
                                <li><strong style="color: #ff9f43;"><i class="fas fa-user-secret"></i> Anonymous Submission</strong></li>
                                <li><em>Submitter contact identity is protected.</em></li>
                            <?php else: ?>
                                <li><strong>Citizen Name:</strong> <?php echo sanitize($complaint['citizen_name']); ?></li>
                                <li><strong>NIC Number:</strong> <?php echo sanitize($complaint['citizen_nic']); ?></li>
                                <li><strong>Mobile Phone:</strong> <?php echo sanitize($complaint['citizen_mobile']); ?></li>
                                <li><strong>Email Address:</strong> <?php echo sanitize($complaint['citizen_email']); ?></li>
                            <?php endif; ?>
                        </ul>
                    </div>

                    <div class="card" style="padding: 16px; border-top: 3px solid var(--text-secondary); margin-top: 20px;">
                        <h4 style="font-size: 0.95rem; margin-bottom: 12px; color: var(--text-secondary); border-bottom: 1px solid var(--panel-border); padding-bottom: 6px;"><i class="fas fa-info-circle"></i> Escalation & Audit Info</h4>
                        <ul style="list-style: none; font-size: 0.85rem; display: flex; flex-direction: column; gap: 8px;">
                            <li><strong>Escalated Status:</strong> <?php echo $complaint['escalated'] ? '<span class="badge priority-urgent" style="font-size: 0.7rem; padding: 2px 6px;">Escalated</span>' : '<span class="badge priority-low" style="font-size: 0.7rem; padding: 2px 6px;">Normal</span>'; ?></li>
                            <?php if ($complaint['escalated'] && !empty($complaint['escalated_at'])): ?>
                                <li><strong>Escalated Date:</strong> <?php echo date('M d, Y h:i A', strtotime($complaint['escalated_at'])); ?></li>
                            <?php endif; ?>
                            <li><strong>Last Updated:</strong> <?php echo date('M d, Y h:i A', strtotime($complaint['updated_at'])); ?></li>
                        </ul>
                    </div>
                </div>
            </div>
        </div>
    <?php endif; ?>
</div>

<?php require_once __DIR__ . '/../layout/footer.php'; ?>
