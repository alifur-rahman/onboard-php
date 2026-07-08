<?php
$page_title = 'Onboarding Dashboard';
$breadcrumb = '<a href="../dashboard.php">Home</a> / Onboarding / Dashboard';
require_once '../includes/config.php';
require_once '../includes/functions.php';
require_once '../includes/header.php';
?>

<div class="card mb-24">
    <div class="card-header">
        <h2>🔄 Employee Lifecycle Flow</h2>
        <span style="font-size:12px;color:var(--gray-500)">End-to-end from Recruitment to Confirmation</span>
    </div>
    <div class="card-body" style="padding:16px 24px">
        <div style="display:flex;align-items:center;gap:0;overflow-x:auto;padding:8px 0;justify-content:space-between">
            <a href="../recruitment/list.php" style="text-decoration:none;display:flex;flex-direction:column;align-items:center;gap:4px;flex-shrink:0;padding:8px 12px;border-radius:8px;transition:var(--transition);min-width:80px">
                <div style="width:40px;height:40px;border-radius:50%;background:#e8f0fe;display:flex;align-items:center;justify-content:center;font-size:18px;color:var(--primary)">🎯</div>
                <span style="font-size:11px;font-weight:500;color:var(--gray-700);text-align:center">Recruitment</span>
            </a>
            <div style="width:24px;height:2px;background:var(--gray-300);flex-shrink:0"></div>
            <a href="../recruitment/offer_letter/list.php" style="text-decoration:none;display:flex;flex-direction:column;align-items:center;gap:4px;flex-shrink:0;padding:8px 12px;border-radius:8px;transition:var(--transition);min-width:80px">
                <div style="width:40px;height:40px;border-radius:50%;background:#fef7e0;display:flex;align-items:center;justify-content:center;font-size:18px;color:#e37400">📄</div>
                <span style="font-size:11px;font-weight:500;color:var(--gray-700);text-align:center">Offer Letter</span>
            </a>
            <div style="width:24px;height:2px;background:var(--gray-300);flex-shrink:0"></div>
            <a href="../joining/list.php" style="text-decoration:none;display:flex;flex-direction:column;align-items:center;gap:4px;flex-shrink:0;padding:8px 12px;border-radius:8px;transition:var(--transition);min-width:80px">
                <div style="width:40px;height:40px;border-radius:50%;background:#e6f4ea;display:flex;align-items:center;justify-content:center;font-size:18px;color:var(--success)">🚪</div>
                <span style="font-size:11px;font-weight:500;color:var(--gray-700);text-align:center">Joining</span>
            </a>
            <div style="width:24px;height:2px;background:var(--gray-300);flex-shrink:0"></div>
            <a href="../employee_master/list.php" style="text-decoration:none;display:flex;flex-direction:column;align-items:center;gap:4px;flex-shrink:0;padding:8px 12px;border-radius:8px;transition:var(--transition);min-width:80px">
                <div style="width:40px;height:40px;border-radius:50%;background:#f3e8fd;display:flex;align-items:center;justify-content:center;font-size:18px;color:#7c3aed">👤</div>
                <span style="font-size:11px;font-weight:500;color:var(--gray-700);text-align:center">Employee Master</span>
            </a>
            <div style="width:24px;height:2px;background:var(--gray-300);flex-shrink:0"></div>
            <a href="../probation/list.php" style="text-decoration:none;display:flex;flex-direction:column;align-items:center;gap:4px;flex-shrink:0;padding:8px 12px;border-radius:8px;transition:var(--transition);min-width:80px">
                <div style="width:40px;height:40px;border-radius:50%;background:#fce8e6;display:flex;align-items:center;justify-content:center;font-size:18px;color:var(--danger)">📝</div>
                <span style="font-size:11px;font-weight:500;color:var(--gray-700);text-align:center">Probation</span>
            </a>
            <div style="width:24px;height:2px;background:var(--gray-300);flex-shrink:0"></div>
            <a href="../confirmation/list.php" style="text-decoration:none;display:flex;flex-direction:column;align-items:center;gap:4px;flex-shrink:0;padding:8px 12px;border-radius:8px;transition:var(--transition);min-width:80px">
                <div style="width:40px;height:40px;border-radius:50%;background:#e6f4ea;display:flex;align-items:center;justify-content:center;font-size:18px;color:var(--success)">🎉</div>
                <span style="font-size:11px;font-weight:500;color:var(--gray-700);text-align:center">Confirmation</span>
            </a>
        </div>
    </div>
</div>

<div class="stats-grid">
    <div class="stat-card">
        <div class="stat-icon blue">📝</div>
        <div class="stat-info">
            <h3 id="statPending">18</h3>
            <p>Pending Appraisal</p>
        </div>
    </div>
    <div class="stat-card">
        <div class="stat-icon green">✅</div>
        <div class="stat-info">
            <h3 id="statCompleted">42</h3>
            <p>Completed</p>
        </div>
    </div>
    <div class="stat-card">
        <div class="stat-icon yellow">⏳</div>
        <div class="stat-info">
            <h3 id="statDue">7</h3>
            <p>Due This Month</p>
        </div>
    </div>
    <div class="stat-card">
        <div class="stat-icon red">🎉</div>
        <div class="stat-info">
            <h3 id="statConfirm">5</h3>
            <p>Pending Confirmation</p>
        </div>
    </div>
</div>

<div style="display:grid;grid-template-columns:2fr 1fr;gap:24px;">

    <div class="card">
        <div class="card-header">
            <h2>Pending Appraisals</h2>
            <div class="filter-bar">
                <div class="search-box">
                    <span class="search-icon">🔍</span>
                    <input type="text" placeholder="Search employee..." onkeyup="filterDashboardTable(this)">
                </div>
                <select class="form-control" onchange="filterDashboardByDepartment(this.value)">
                    <option value="">All Departments</option>
                    <option>Engineering</option>
                    <option>Marketing</option>
                    <option>Finance</option>
                    <option>HR</option>
                </select>
            </div>
        </div>
        <div class="card-body" style="padding:0">
            <div class="table-container">
                <table id="dashboardTable">
                    <thead>
                        <tr>
                            <th>Employee</th>
                            <th>Department</th>
                            <th>Joining</th>
                            <th>Probation End</th>
                            <th>Days Left</th>
                            <th>Status</th>
                            <th>Action</th>
                        </tr>
                    </thead>
                    <tbody>
                        <?php
                        $dash_sql = "
                            SELECT p.id, p.review_status, p.probation_end, p.joining_date,
                                   e.id as emp_id, e.employee_code, e.first_name, e.last_name,
                                   d.department_name
                            FROM onboarding_probation p
                            JOIN employee_master e ON p.employee_id = e.id
                            LEFT JOIN departments d ON e.department_id = d.id
                            WHERE p.review_status != 'Completed'
                            ORDER BY p.probation_end ASC
                            LIMIT 10
                        ";
                        $dash_result = $pdo->query($dash_sql);
                        while ($row = $dash_result->fetch()):
                            $days = getDaysRemaining($row['probation_end']);
                        ?>
                        <tr>
                            <td><span class="status-dot <?php echo getStatusColor($days); ?>"></span> <?php echo $row['first_name'] . ' ' . $row['last_name']; ?></td>
                            <td><?php echo $row['department_name'] ?? '-'; ?></td>
                            <td><?php echo date('M d, Y', strtotime($row['joining_date'])); ?></td>
                            <td><?php echo date('M d, Y', strtotime($row['probation_end'])); ?></td>
                            <td class="days-remaining"><?php echo $days; ?></td>
                            <td><span class="badge badge-<?php echo strtolower(str_replace(' ', '-', $row['review_status'])); ?>"><?php echo $row['review_status']; ?></span></td>
                            <td><a href="../probation/form.php?id=<?php echo $row['id']; ?>" class="btn btn-sm btn-primary">Review</a></td>
                        </tr>
                        <?php endwhile; ?>
                    </tbody>
                </table>
            </div>
        </div>
    </div>

    <div>
        <div class="card">
            <div class="card-header">
                <h2>Upcoming Confirmations</h2>
            </div>
            <div class="card-body">
                <div style="display:flex;flex-direction:column;gap:12px;">
                    <?php
                    $upcoming_sql = "
                        SELECT p.id, p.probation_end, e.first_name, e.last_name, d.department_name
                        FROM onboarding_probation p
                        JOIN employee_master e ON p.employee_id = e.id
                        LEFT JOIN departments d ON e.department_id = d.id
                        WHERE p.review_status = 'Completed' AND p.recommendation = 'Confirm'
                        AND NOT EXISTS (SELECT 1 FROM onboarding_confirmation c WHERE c.probation_id = p.id)
                        ORDER BY p.probation_end ASC LIMIT 5
                    ";
                    $upcoming = $pdo->query($upcoming_sql);
                    while ($row = $upcoming->fetch()):
                        $days = getDaysRemaining($row['probation_end']);
                    ?>
                    <div style="display:flex;justify-content:space-between;align-items:center;padding-bottom:8px;border-bottom:1px solid var(--gray-100)">
                        <div>
                            <div style="font-weight:500"><?php echo $row['first_name'] . ' ' . $row['last_name']; ?></div>
                            <div style="font-size:12px;color:var(--gray-500)"><?php echo $row['department_name'] ?? '-'; ?></div>
                        </div>
                        <span class="badge badge-<?php echo $days <= 0 ? 'terminate' : ($days <= 15 ? 'extend' : 'pending'); ?>"><?php echo abs($days); ?> days</span>
                    </div>
                    <?php endwhile; ?>
                </div>
            </div>
            <div style="padding:12px 24px;border-top:1px solid var(--gray-200);text-align:center">
                <a href="../confirmation/list.php" style="color:var(--primary);text-decoration:none;font-size:13px">View All →</a>
            </div>
        </div>

        <div class="card">
            <div class="card-header">
                <h2>Recent Activity</h2>
            </div>
            <div class="card-body">
                <div class="timeline">
                    <div class="timeline-item">
                        <div class="tl-time">Today, 10:30 AM</div>
                        <div class="tl-title">Jane Smith - Completed</div>
                        <div class="tl-desc">Appraisal completed by Supervisor</div>
                    </div>
                    <div class="timeline-item">
                        <div class="tl-time">Yesterday, 4:15 PM</div>
                        <div class="tl-title">John Doe - Extended</div>
                        <div class="tl-desc">Probation extended by 3 months</div>
                    </div>
                    <div class="timeline-item">
                        <div class="tl-time">Jul 05, 2026</div>
                        <div class="tl-title">Mike Johnson - Confirmed</div>
                        <div class="tl-desc">Confirmation letter generated</div>
                    </div>
                    <div class="timeline-item">
                        <div class="tl-time">Jul 03, 2026</div>
                        <div class="tl-title">Sarah Wilson - Submitted</div>
                        <div class="tl-desc">Appraisal submitted for approval</div>
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>

<div class="card mt-24">
    <div class="card-header">
        <h2>Automatic Reminder Schedule</h2>
        <span class="badge badge-completed">Active</span>
    </div>
    <div class="card-body">
        <div style="display:grid;grid-template-columns:repeat(auto-fit,minmax(120px,1fr));gap:12px">
            <div style="text-align:center;padding:16px;background:#fef7e0;border-radius:8px">
                <div style="font-size:24px;font-weight:700;color:#e37400">90</div>
                <div style="font-size:12px;color:var(--gray-600)">Days Before</div>
                <div style="font-size:11px;color:#e37400;font-weight:500">Email</div>
            </div>
            <div style="text-align:center;padding:16px;background:#fef7e0;border-radius:8px">
                <div style="font-size:24px;font-weight:700;color:#e37400">60</div>
                <div style="font-size:12px;color:var(--gray-600)">Days Before</div>
                <div style="font-size:11px;color:#e37400;font-weight:500">Email</div>
            </div>
            <div style="text-align:center;padding:16px;background:#fef7e0;border-radius:8px">
                <div style="font-size:24px;font-weight:700;color:#e37400">30</div>
                <div style="font-size:12px;color:var(--gray-600)">Days Before</div>
                <div style="font-size:11px;color:#e37400;font-weight:500">Email + Dashboard</div>
            </div>
            <div style="text-align:center;padding:16px;background:#fce8e6;border-radius:8px">
                <div style="font-size:24px;font-weight:700;color:var(--danger)">15</div>
                <div style="font-size:12px;color:var(--gray-600)">Days Before</div>
                <div style="font-size:11px;color:var(--danger);font-weight:500">Email + Dashboard</div>
            </div>
            <div style="text-align:center;padding:16px;background:#fce8e6;border-radius:8px">
                <div style="font-size:24px;font-weight:700;color:var(--danger)">7</div>
                <div style="font-size:12px;color:var(--gray-600)">Days Before</div>
                <div style="font-size:11px;color:var(--danger);font-weight:500">Email + Dashboard</div>
            </div>
            <div style="text-align:center;padding:16px;background:#fce8e6;border-radius:8px">
                <div style="font-size:24px;font-weight:700;color:var(--danger)">1</div>
                <div style="font-size:12px;color:var(--gray-600)">Day Before</div>
                <div style="font-size:11px;color:var(--danger);font-weight:500">Email + Dashboard + WhatsApp</div>
            </div>
        </div>
    </div>
</div>

<script>
function filterDashboardTable(input) {
    var query = input.value.toLowerCase();
    var rows = document.querySelectorAll('#dashboardTable tbody tr');
    rows.forEach(function(row) {
        var found = false;
        row.querySelectorAll('td').forEach(function(cell) {
            if (cell.textContent.toLowerCase().includes(query)) found = true;
        });
        row.style.display = found ? '' : 'none';
    });
}

function filterDashboardByDepartment(dept) {
    var rows = document.querySelectorAll('#dashboardTable tbody tr');
    rows.forEach(function(row) {
        var cells = row.querySelectorAll('td');
        if (!dept || cells[1].textContent === dept) {
            row.style.display = '';
        } else {
            row.style.display = 'none';
        }
    });
}
</script>

<?php require_once '../includes/footer.php'; ?>
