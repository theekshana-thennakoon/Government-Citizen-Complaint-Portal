<?php
/**
 * Government Citizen Complaint Management System (GCCMS) - Sri Lanka
 * MVC View: System Administrator Dashboard
 */
require_once __DIR__ . '/../layout/admin_header.php';
?>

<!-- Admin stats grid -->
<div class="stats-grid">
    <div class="stat-card" style="border-top: 4px solid var(--accent-color);">
        <h4>Total Complaints</h4>
        <p class="stat-num"><?php echo number_format($total); ?></p>
        <span style="font-size: 0.8rem; color: var(--text-secondary);">Registered in portal</span>
    </div>
    <div class="stat-card" style="border-top: 4px solid #ff9f43;">
        <h4>Unassigned / Pending</h4>
        <p class="stat-num"><?php echo number_format($pending); ?></p>
        <span style="font-size: 0.8rem; color: var(--text-secondary);">Awaiting initial review</span>
    </div>
    <div class="stat-card" style="border-top: 4px solid #3498db;">
        <h4>Active Investigations</h4>
        <p class="stat-num"><?php echo number_format($active); ?></p>
        <span style="font-size: 0.8rem; color: var(--text-secondary);">In progress by staff</span>
    </div>
    <div class="stat-card" style="border-top: 4px solid #2ecc71;">
        <h4>Resolved Cases</h4>
        <p class="stat-num"><?php echo number_format($resolved); ?></p>
        <span style="font-size: 0.8rem; color: var(--text-secondary);">Resolved or closed</span>
    </div>
</div>

<!-- Admin Charts Layout -->
<div style="display: grid; grid-template-columns: repeat(auto-fit, minmax(320px, 1fr)); gap: 24px; margin-bottom: 30px;">
    
    <!-- Chart: Department Load -->
    <div class="card">
        <h3 style="margin-bottom: 20px; font-size: 1.1rem;"><i class="fas fa-chart-bar"></i> Complaints by Agency</h3>
        <div style="position: relative; height: 250px;">
            <canvas id="deptChart"></canvas>
        </div>
    </div>
    
    <!-- Chart: District distribution -->
    <div class="card">
        <h3 style="margin-bottom: 20px; font-size: 1.1rem;"><i class="fas fa-chart-pie"></i> Complaints by District</h3>
        <div style="position: relative; height: 250px;">
            <canvas id="districtChart"></canvas>
        </div>
    </div>
    
    <!-- Chart: Monthly Trend -->
    <div class="card">
        <h3 style="margin-bottom: 20px; font-size: 1.1rem;"><i class="fas fa-chart-line"></i> Monthly Grievance Trend</h3>
        <div style="position: relative; height: 250px;">
            <canvas id="trendChart"></canvas>
        </div>
    </div>
</div>

<!-- Recent Complaints Table -->
<div class="card">
    <div class="card-header">
        <h3>Recent Submissions</h3>
        <a href="<?php echo BASE_URL; ?>?route=complaint/track" class="btn btn-secondary btn-sm"><i class="fas fa-search"></i> Track File</a>
    </div>

    <div class="table-responsive">
        <table class="data-table" style="font-size: 0.85rem;">
            <thead>
                <tr>
                    <th>Ref ID</th>
                    <th>Complaint Title</th>
                    <th>Sub. Location</th>
                    <th>Target Department</th>
                    <th>SLA State</th>
                    <th>Status</th>
                    <th>Action</th>
                </tr>
            </thead>
            <tbody>
                <?php foreach ($recent_complaints as $c): ?>
                    <tr>
                        <td style="font-family: monospace; font-weight: bold;"><?php echo $c['complaint_no']; ?></td>
                        <td>
                            <div>
                                <span style="font-weight: 600; display: block;"><?php echo sanitize($c['title']); ?></span>
                                <span style="font-size: 0.75rem; color: var(--text-secondary);"><?php echo sanitize($c['category_name']); ?></span>
                            </div>
                        </td>
                        <td>
                            <div>
                                <strong style="display:block;"><?php echo sanitize($c['district']); ?></strong>
                                <span style="color: var(--text-secondary);"><?php echo sanitize($c['ds_division']); ?></span>
                            </div>
                        </td>
                        <td><?php echo sanitize($c['department_name'] ?? 'Pending Assignment'); ?></td>
                        <td>
                            <?php if ($c['escalated']): ?>
                                <span class="escalation-badge"><i class="fas fa-exclamation-triangle"></i> Escalated</span>
                            <?php else: ?>
                                <span class="badge <?php echo get_priority_class($c['priority']); ?>"><?php echo ucfirst($c['priority']); ?></span>
                            <?php endif; ?>
                        </td>
                        <td>
                            <span class="badge <?php echo get_status_class($c['status']); ?>">
                                <?php echo get_status_text($c['status']); ?>
                            </span>
                        </td>
                        <td>
                            <a href="<?php echo BASE_URL; ?>?route=complaint/track&complaint_no=<?php echo $c['complaint_no']; ?>" class="btn btn-secondary btn-sm">
                                <i class="fas fa-eye"></i> View File
                            </a>
                        </td>
                    </tr>
                <?php endforeach; ?>
            </tbody>
        </table>
    </div>
</div>

<script>
document.addEventListener("DOMContentLoaded", function () {
    const chartOptions = {
        responsive: true,
        maintainAspectRatio: false,
        plugins: {
            legend: {
                labels: {
                    color: getComputedStyle(document.documentElement).getPropertyValue('--text-primary').trim()
                }
            }
        }
    };

    // 1. Department Chart
    const deptCtx = document.getElementById('deptChart').getContext('2d');
    new Chart(deptCtx, {
        type: 'bar',
        data: {
            labels: <?php echo json_encode($dept_labels); ?>,
            datasets: [{
                label: 'Complaints',
                data: <?php echo json_encode($dept_values); ?>,
                backgroundColor: 'rgba(0, 143, 93, 0.7)',
                borderColor: 'rgba(0, 95, 62, 1)',
                borderWidth: 1
            }]
        },
        options: {
            ...chartOptions,
            scales: {
                y: {
                    beginAtZero: true,
                    grid: { color: 'rgba(0, 95, 62, 0.05)' },
                    ticks: { color: getComputedStyle(document.documentElement).getPropertyValue('--text-secondary').trim() }
                },
                x: {
                    grid: { display: false },
                    ticks: { color: getComputedStyle(document.documentElement).getPropertyValue('--text-secondary').trim() }
                }
            }
        }
    });

    // 2. District Pie Chart
    const districtCtx = document.getElementById('districtChart').getContext('2d');
    new Chart(districtCtx, {
        type: 'doughnut',
        data: {
            labels: <?php echo json_encode($district_labels); ?>,
            datasets: [{
                data: <?php echo json_encode($district_values); ?>,
                backgroundColor: [
                    '#005f3e', // Emerald
                    '#dfa91f', // Gold
                    '#0984e3', // Blue
                    '#6c5ce7', // Indigo
                    '#e17055', // Orange
                    '#eb4d4b', // Red
                    '#2ecc71', // Green
                    '#747d8c'  // Slate
                ]
            }]
        },
        options: chartOptions
    });

    // 3. Monthly Trend Chart
    const trendCtx = document.getElementById('trendChart').getContext('2d');
    new Chart(trendCtx, {
        type: 'line',
        data: {
            labels: <?php echo json_encode($trend_labels); ?>,
            datasets: [{
                label: 'Complaints Submitted',
                data: <?php echo json_encode($trend_values); ?>,
                borderColor: '#dfa91f',
                backgroundColor: 'rgba(223, 169, 31, 0.1)',
                fill: true,
                tension: 0.3,
                borderWidth: 2
            }]
        },
        options: {
            ...chartOptions,
            scales: {
                y: {
                    beginAtZero: true,
                    grid: { color: 'rgba(0, 95, 62, 0.05)' },
                    ticks: { color: getComputedStyle(document.documentElement).getPropertyValue('--text-secondary').trim() }
                },
                x: {
                    grid: { display: false },
                    ticks: { color: getComputedStyle(document.documentElement).getPropertyValue('--text-secondary').trim() }
                }
            }
        }
    });
});
</script>

<?php require_once __DIR__ . '/../layout/admin_footer.php'; ?>
