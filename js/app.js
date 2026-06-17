/**
 * Government Citizen Complaint Management System (GCCMS) - Sri Lanka
 * Frontend Interactions & AJAX Library
 */

$(document).ready(function () {


    // 2. Dynamic Province -> District -> Division Loading
    $('#province').on('change', function () {
        const province = $(this).val();
        const districtSelect = $('#district');
        const divisionSelect = $('#ds_division');

        // Reset selects
        districtSelect.html('<option value="">-- Select District --</option>');
        divisionSelect.html('<option value="">-- Select Division --</option>');

        if (!province) return;

        // Fetch districts from AJAX endpoint
        $.getJSON(BASE_URL + 'ajax/get_divisions.php', { type: 'districts', province: province }, function (data) {
            $.each(data, function (index, val) {
                districtSelect.append($('<option></option>').val(val).html(val));
            });
        });
    });

    $('#district').on('change', function () {
        const district = $(this).val();
        const divisionSelect = $('#ds_division');

        // Reset select
        divisionSelect.html('<option value="">-- Select Division --</option>');

        if (!district) return;

        // Fetch divisions from AJAX endpoint
        $.getJSON(BASE_URL + 'ajax/get_divisions.php', { type: 'divisions', district: district }, function (data) {
            $.each(data, function (index, val) {
                divisionSelect.append($('<option></option>').val(val).html(val));
            });
        });
    });

    // 3. AI Categorization Mock Engine
    let textTimer;
    $('#description').on('keyup input', function () {
        clearTimeout(textTimer);
        const description = $(this).val();

        if (description.length < 15) {
            $('#ai-suggestion-box').slideUp();
            return;
        }

        // Debounce input to reduce AJAX hits
        textTimer = setTimeout(function () {
            $.post(BASE_URL + 'ajax/suggest_category.php', { description: description }, function (response) {
                if (response.success) {
                    $('#suggested-category').text(response.category_name);
                    $('#suggested-department').text(response.department_name);
                    $('#suggested-priority').text(response.priority);

                    // Attach data to apply button
                    $('#btn-apply-ai')
                        .data('category-id', response.category_id)
                        .data('department-id', response.department_id)
                        .data('priority', response.priority);

                    $('#ai-suggestion-box').slideDown();
                }
            }, 'json');
        }, 600);
    });

    // Handle application of AI suggestions
    $(document).on('click', '#btn-apply-ai', function (e) {
        e.preventDefault();
        const catId = $(this).data('category-id');
        const deptId = $(this).data('department-id');
        const priority = $(this).data('priority');

        if (catId) $('#category_id').val(catId).trigger('change');
        if (deptId) $('#department_id').val(deptId);
        if (priority) $('#priority').val(priority);

        // Flash message
        const box = $('#ai-suggestion-box');
        box.html('<div class="alert alert-success" style="margin-bottom: 0;"><i class="fas fa-check-circle"></i> AI Smart suggestions applied successfully!</div>');
        setTimeout(() => box.slideUp(), 2000);
    });

    // 4. GPS Map Simulator Selection
    $('.map-simulator').on('click', function (e) {
        const offset = $(this).offset();
        const relativeX = e.pageX - offset.left;
        const relativeY = e.pageY - offset.top;

        const mapWidth = $(this).width();
        const mapHeight = $(this).height();

        // Calculate simulated Sri Lankan coordinates
        // Sri Lanka bounding box roughly: Lat: 5.9 to 9.8, Lng: 79.6 to 81.9
        const percentX = relativeX / mapWidth;
        const percentY = relativeY / mapHeight;

        // Map X -> Longitude (79.6 to 81.9)
        const lng = (79.6 + percentX * (81.9 - 79.6)).toFixed(6);
        // Map Y -> Latitude (9.8 down to 5.9 since Y-axis goes down in screens)
        const lat = (9.8 - percentY * (9.8 - 5.9)).toFixed(6);

        // Update inputs
        $('#latitude').val(lat);
        $('#longitude').val(lng);
        $('#location').val(`Latitude: ${lat}, Longitude: ${lng}`);

        // Update crosshair placement
        let crosshair = $('.map-crosshair');
        if (crosshair.length === 0) {
            $(this).append('<div class="map-crosshair"></div>');
            crosshair = $('.map-crosshair');
        }

        crosshair.css({
            left: relativeX + 'px',
            top: relativeY + 'px'
        });

        $('#map-coords-display').text(`GPS Pin Set: Lat ${lat}, Lng ${lng}`);
    });

    // 5. Prevent Right-Click and DevTools key combinations (View Source, Ctrl+U, F12, Ctrl+Shift+I)
    $(document).on('contextmenu', function (e) {
        e.preventDefault();
        return false;
    });

    $(document).on('keydown', function (e) {
        // Prevent F12
        if (e.keyCode === 123) {
            e.preventDefault();
            return false;
        }

        // Prevent Ctrl+Shift+I (Inspect), Ctrl+Shift+C (Inspect Element), Ctrl+Shift+J (Console)
        // if (e.ctrlKey && e.shiftKey && (e.keyCode === 73 || e.keyCode === 67 || e.keyCode === 74)) {
        //     e.preventDefault();
        //     return false;
        // }

        // Prevent Ctrl+U (View Source) and Ctrl+S (Save Page)
        if (e.ctrlKey && (e.keyCode === 85 || e.keyCode === 83)) {
            e.preventDefault();
            return false;
        }
    });

    // 6. Mobile Responsive Menu Toggle
    $('#mobile-menu-toggle').on('click', function() {
        $('#nav-wrapper').toggleClass('active');
        const icon = $(this).find('i');
        if ($('#nav-wrapper').hasClass('active')) {
            icon.removeClass('fa-bars').addClass('fa-times');
        } else {
            icon.removeClass('fa-times').addClass('fa-bars');
        }
    });
});
