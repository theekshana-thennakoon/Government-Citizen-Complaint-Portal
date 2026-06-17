<?php
/**
 * Government Citizen Complaint Management System (GCCMS) - Sri Lanka
 * MVC View: Complaint Submission Page
 */
require_once __DIR__ . '/../layout/header.php';
?>

<div class="container" style="max-width: 850px; margin: 30px auto;">
    
    <?php if (!empty($success)): ?>
        <div class="card" style="text-align: center; border: 2px solid var(--primary-light); padding: 40px;">
            <div style="font-size: 4rem; color: var(--primary-light); margin-bottom: 20px;">
                <i class="fas fa-check-circle"></i>
            </div>
            <h2>Complaint Submitted Successfully!</h2>
            <hr style="border: 0; border-top: 1px solid var(--panel-border); margin: 20px 0;">
            
            <p style="font-size: 1.1rem; margin-bottom: 15px;">Your Complaint Reference Number is:</p>
            <div style="font-size: 2.2rem; font-family: monospace; font-weight: 800; color: var(--primary-color); background: var(--table-header-bg); padding: 10px 20px; border-radius: 8px; display: inline-block; letter-spacing: 1px; margin-bottom: 25px;">
                <?php echo $complaint_no_created; ?>
            </div>

            <?php if (!empty($anonymous_pin_created)): ?>
                <div class="card" style="background: rgba(223, 169, 31, 0.1); border: 2px dashed var(--accent-color); padding: 20px; max-width: 500px; margin: 0 auto 25px;">
                    <h4 style="color: var(--text-primary); margin-bottom: 10px;"><i class="fas fa-exclamation-triangle"></i> Secure Tracking Pin</h4>
                    <p style="font-size: 0.9rem; margin-bottom: 15px;">Since you filed anonymously, you MUST save this PIN. It will not be shown again and is required to track updates or replies.</p>
                    <div style="font-size: 2rem; font-weight: 800; font-family: monospace; letter-spacing: 4px; color: var(--text-primary);">
                        <?php echo $anonymous_pin_created; ?>
                    </div>
                </div>
            <?php endif; ?>

            <p style="color: var(--text-secondary); margin-bottom: 30px;">
                We have logged your complaint and routed it to the relevant department. Updates will be simulated via SMS and Email notifications.
            </p>
            
            <div style="display: flex; gap: 15px; justify-content: center;">
                <a href="<?php echo BASE_URL; ?>?route=complaint/track&complaint_no=<?php echo $complaint_no_created; ?><?php echo !empty($anonymous_pin_created) ? '&pin='.$anonymous_pin_created : ''; ?>" class="btn btn-primary"><i class="fas fa-search"></i> Track Status Now</a>
                <a href="<?php echo BASE_URL; ?>" class="btn btn-secondary">Return Home</a>
            </div>
        </div>

    <?php else: ?>

        <div class="card">
            <div class="card-header" style="display: block; text-align: center;">
                <h2><?php echo __('submit_complaint'); ?></h2>
                <p style="font-size: 0.85rem; color: var(--text-secondary); margin-top: 5px;">Submit details to the National Citizen Complaint Registry</p>
            </div>

            <?php if (!isset($_SESSION['user_id'])): ?>
                <div class="alert alert-info" style="display: flex; align-items: center; justify-content: space-between; gap: 15px; flex-wrap: wrap;">
                    <div style="display: flex; align-items: center; gap: 10px;">
                        <i class="fas fa-info-circle" style="font-size: 1.5rem;"></i>
                        <div>
                            <strong>Anonymous Submission Active</strong>
                            <p style="font-size: 0.8rem; margin: 0;">You are not logged in. You can file this complaint anonymously, or login first to link it to your profile.</p>
                        </div>
                    </div>
                    <a href="<?php echo BASE_URL; ?>?route=auth/login" class="btn btn-secondary btn-sm"><i class="fas fa-sign-in-alt"></i> Login First</a>
                </div>
            <?php else: ?>
                <div style="display: flex; justify-content: space-between; align-items: center; background: var(--table-header-bg); padding: 10px 20px; border-radius: 8px; margin-bottom: 20px;">
                    <span style="font-size: 0.9rem;"><i class="fas fa-user-check"></i> Submitting as: <strong><?php echo sanitize($_SESSION['user_name']); ?></strong></span>
                    <a href="<?php echo BASE_URL; ?>?route=complaint/submit&anonymous=true" style="font-size: 0.85rem; font-weight: 600; color: #ff9f43;"><i class="fas fa-user-secret"></i> Switch to Anonymous Submission</a>
                </div>
            <?php endif; ?>

            <?php if (!empty($error)): ?>
                <div class="alert alert-danger"><i class="fas fa-exclamation-triangle"></i> <?php echo $error; ?></div>
            <?php endif; ?>

            <form action="<?php echo BASE_URL; ?>?route=complaint/submit<?php echo $is_anonymous_submission ? '&anonymous=true' : ''; ?>" method="POST" enctype="multipart/form-data">
                
                <!-- AI Suggestions box -->
                <div id="ai-suggestion-box" class="card" style="background: rgba(0, 95, 62, 0.04); border: 2px solid var(--primary-light); display: none; padding: 16px; margin-bottom: 20px; border-radius: 12px;">
                    <div style="display: flex; justify-content: space-between; align-items: center; margin-bottom: 10px;">
                        <h4 style="color: var(--primary-color); font-size: 1rem;"><i class="fas fa-robot"></i> GCCMS AI Smart Assistant</h4>
                        <button id="btn-apply-ai" class="btn btn-accent btn-sm"><i class="fas fa-magic"></i> Apply Suggestions</button>
                    </div>
                    <p style="font-size: 0.85rem; margin-bottom: 8px;">Based on your description, we recommend the following classifications:</p>
                    <div style="display: grid; grid-template-columns: 1fr 1fr 1fr; gap: 10px; font-size: 0.8rem;">
                        <div><strong>Category:</strong> <span id="suggested-category"></span></div>
                        <div><strong>Department:</strong> <span id="suggested-department"></span></div>
                        <div><strong>Priority:</strong> <span id="suggested-priority" class="badge"></span></div>
                    </div>
                </div>

                <div class="form-group">
                    <label class="form-label" for="title"><?php echo __('title'); ?> *</label>
                    <input type="text" id="title" name="title" class="form-control" placeholder="Short description of the issue (e.g., Water leaks in Kandy)" required value="<?php echo isset($_POST['title']) ? sanitize($_POST['title']) : ''; ?>">
                </div>

                <div class="form-group">
                    <label class="form-label" for="description"><?php echo __('description'); ?> *</label>
                    <textarea id="description" name="description" class="form-control" placeholder="Describe the issue. Type at least 15 characters to trigger AI categorization." required><?php echo isset($_POST['description']) ? sanitize($_POST['description']) : ''; ?></textarea>
                </div>

                <div class="form-row">
                    <div class="form-group">
                        <label class="form-label" for="category_id"><?php echo __('category'); ?> *</label>
                        <select id="category_id" name="category_id" class="form-control" required>
                            <option value="">-- Select Category --</option>
                            <?php foreach ($categories as $cat): ?>
                                <option value="<?php echo $cat['id']; ?>" <?php echo (isset($_POST['category_id']) && $_POST['category_id'] == $cat['id']) ? 'selected' : ''; ?>>
                                    <?php echo sanitize($cat['category_name']); ?>
                                </option>
                            <?php endforeach; ?>
                        </select>
                    </div>

                    <div class="form-group">
                        <label class="form-label" for="department_id">Target Department / Agency</label>
                        <select id="department_id" name="department_id" class="form-control">
                            <option value="">-- Auto-Route (Recommended) --</option>
                            <?php foreach ($departments as $dept): ?>
                                <option value="<?php echo $dept['id']; ?>" <?php echo (isset($_POST['department_id']) && $_POST['department_id'] == $dept['id']) ? 'selected' : ''; ?>>
                                    <?php echo sanitize($dept['department_name']); ?>
                                </option>
                            <?php endforeach; ?>
                        </select>
                    </div>

                    <div class="form-group">
                        <label class="form-label" for="priority">Priority Level</label>
                        <select id="priority" name="priority" class="form-control">
                            <option value="low">Low (Resolve in 30 Days)</option>
                            <option value="medium" selected>Medium (Resolve in 14 Days)</option>
                            <option value="high">High (Resolve in 7 Days)</option>
                            <option value="urgent">Urgent (Resolve in 3 Days)</option>
                        </select>
                    </div>
                </div>

                <div class="form-row">
                    <div class="form-group">
                        <label class="form-label" for="province">Province *</label>
                        <select id="province" name="province" class="form-control" required>
                            <option value="">-- Select Province --</option>
                            <?php foreach (PROVINCES_DISTRICTS as $p => $districts): ?>
                                <option value="<?php echo $p; ?>"><?php echo $p; ?></option>
                            <?php endforeach; ?>
                        </select>
                    </div>
                    <div class="form-group">
                        <label class="form-label" for="district"><?php echo __('district'); ?> *</label>
                        <select id="district" name="district" class="form-control" required>
                            <option value="">-- Select District --</option>
                        </select>
                    </div>
                    <div class="form-group">
                        <label class="form-label" for="ds_division"><?php echo __('ds_division'); ?> *</label>
                        <select id="ds_division" name="ds_division" class="form-control" required>
                            <option value="">-- Select Division --</option>
                        </select>
                    </div>
                </div>

                <div class="form-row" style="grid-template-columns: 1fr 1fr; gap: 30px;">
                    <div>
                        <div class="form-group">
                            <label class="form-label" for="location">Location / Specific Address</label>
                            <input type="text" id="location" name="location" class="form-control" placeholder="E.g., Near main school, Galle Road" value="<?php echo isset($_POST['location']) ? sanitize($_POST['location']) : ''; ?>">
                        </div>
                        
                        <div class="form-row">
                            <div class="form-group">
                                <label class="form-label" for="latitude">Latitude</label>
                                <input type="text" id="latitude" name="latitude" class="form-control" readonly placeholder="Click map to set">
                            </div>
                            <div class="form-group">
                                <label class="form-label" for="longitude">Longitude</label>
                                <input type="text" id="longitude" name="longitude" class="form-control" readonly placeholder="Click map to set">
                            </div>
                        </div>
                        
                        <span id="map-coords-display" style="font-size: 0.8rem; font-weight: 600; color: var(--primary-light);"></span>
                    </div>

                    <div>
                        <label class="form-label">GPS Coordinate Selector (Click to Pinpoint)</label>
                        <div class="map-simulator">
                            <div class="map-grid-bg"></div>
                            <span style="color: rgba(255,255,255,0.7); pointer-events: none; z-index: 1; font-weight: 600; font-size: 0.9rem;">
                                <i class="fas fa-map-marked-alt"></i> SRI LANKA MAP VIEW
                            </span>
                            <div class="map-status-overlay">Click location on grid</div>
                        </div>
                    </div>
                </div>

                <div class="form-group" style="margin-top: 20px;">
                    <label class="form-label">Evidence Upload (Images, PDFs, Videos, Max 10MB)</label>
                    <div class="file-upload-wrapper">
                        <i class="fas fa-cloud-upload-alt" style="font-size: 2.2rem; color: var(--primary-light); margin-bottom: 10px; display: block;"></i>
                        <span>Drag & Drop files or click to browse</span>
                        <input type="file" id="evidence" name="evidence[]" multiple>
                    </div>
                    <div id="file-list-preview" style="font-size: 0.8rem; margin-top: 10px; color: var(--text-secondary);"></div>
                </div>

                <?php if ($is_anonymous_submission): ?>
                    <div class="card" style="background: var(--table-header-bg); border: 1px solid var(--panel-border); margin-top: 25px;">
                        <h4 style="font-size: 0.95rem; margin-bottom: 10px;"><i class="fas fa-envelope-open-text"></i> Anonymous Contact info (For Notification alerts only)</h4>
                        <p style="font-size: 0.8rem; color: var(--text-secondary); margin-bottom: 12px;">This data will only be used to send your tracking codes. Your identity will remain hidden.</p>
                        <div class="form-row">
                            <div class="form-group">
                                <label class="form-label" for="anon_email">Email for Alerts</label>
                                <input type="email" id="anon_email" name="anon_email" class="form-control" placeholder="citizen@example.com">
                            </div>
                            <div class="form-group">
                                <label class="form-label" for="anon_mobile">Mobile Number for SMS</label>
                                <input type="tel" id="anon_mobile" name="anon_mobile" class="form-control" placeholder="0771234567">
                            </div>
                        </div>
                    </div>
                <?php endif; ?>

                <div style="margin-top: 30px; display: flex; justify-content: flex-end; gap: 15px;">
                    <a href="<?php echo BASE_URL; ?>" class="btn btn-secondary"><?php echo __('cancel'); ?></a>
                    <button type="submit" class="btn btn-primary"><i class="fas fa-paper-plane"></i> <?php echo __('submit'); ?></button>
                </div>
            </form>
        </div>

        <!-- Cascading dropdowns & AI suggestion bindings -->
        <script>
        $(document).ready(function() {
            // Cascades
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

            // AI categorization matching
            let textTimer;
            $('#description').on('keyup input', function () {
                clearTimeout(textTimer);
                const description = $(this).val();

                if (description.length < 15) {
                    $('#ai-suggestion-box').slideUp();
                    return;
                }

                textTimer = setTimeout(function () {
                    $.post(BASE_URL + '?route=ajax/suggest-category', { description: description }, function (response) {
                        if (response.success) {
                            $('#suggested-category').text(response.category_name);
                            $('#suggested-department').text(response.department_name);
                            $('#suggested-priority').text(response.priority);
                            
                            $('#btn-apply-ai')
                                .data('category-id', response.category_id)
                                .data('department-id', response.department_id)
                                .data('priority', response.priority);
                            
                            $('#ai-suggestion-box').slideDown();
                        }
                    }, 'json');
                }, 600);
            });

            $(document).on('click', '#btn-apply-ai', function (e) {
                e.preventDefault();
                const catId = $(this).data('category-id');
                const deptId = $(this).data('department-id');
                const priority = $(this).data('priority');

                if (catId) $('#category_id').val(catId).trigger('change');
                if (deptId) $('#department_id').val(deptId);
                if (priority) $('#priority').val(priority);

                const box = $('#ai-suggestion-box');
                box.html('<div class="alert alert-success" style="margin-bottom:0;"><i class="fas fa-check-circle"></i> AI Smart suggestions applied successfully!</div>');
                setTimeout(() => box.slideUp(), 1500);
            });

            // Show selected files in list
            $('#evidence').on('change', function() {
                const list = $('#file-list-preview');
                list.html('<strong>Selected Files:</strong> ');
                
                const files = this.files;
                if(files.length === 0) {
                    list.html('');
                    return;
                }
                
                const fileNames = [];
                for(let i=0; i<files.length; i++) {
                    fileNames.push(files[i].name + ' (' + (files[i].size / (1024*1024)).toFixed(2) + ' MB)');
                }
                list.append(fileNames.join(', '));
            });
        });
        </script>
    <?php endif; ?>
</div>

<?php require_once __DIR__ . '/../layout/footer.php'; ?>
