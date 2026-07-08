<?php
$page_title = 'Probation Report';
$breadcrumb = '<a href="../dashboard.php">Home</a> / Reports / Probation Summary';
require_once '../includes/config.php';
require_once '../includes/functions.php';
require_once '../includes/header.php';

$report_type = $_GET['type'] ?? 'department';
$department = $_GET['department'] ?? '';

$depts = $pdo->query("SELECT DISTINCT d.department_name FROM onboarding_probation p JOIN employee_master e ON p.employee_id = e.id LEFT JOIN departments d ON e.department_id = d.id WHERE d.department_name IS NOT NULL");
?>

<div class="card mb-24">
    <div class="card-header">
        <h2>📊 Probation Report</h2>
        <div class="filter-bar">
            <select class="form-control" onchange="changeReportType(this.value)">
                <option value="department" <?php echo $report_type == 'department' ? 'selected' : ''; ?>>Department Wise</option>
                <option value="status" <?php echo $report_type == 'status' ? 'selected' : ''; ?>>Status Wise</option>
                <option value="score" <?php echo $report_type == 'score' ? 'selected' : ''; ?>>Average Score</option>
                <option value="top" <?php echo $report_type == 'top' ? 'selected' : ''; ?>>Top Performers</option>
                <option value="extension" <?php echo $report_type == 'extension' ? 'selected' : ''; ?>>Extension List</option>
                <option value="termination" <?php echo $report_type == 'termination' ? 'selected' : ''; ?>>Termination List</option>
            </select>
        </div>
    </div>
    <div class="card-body" style="padding:0">
        <div class="table-container">
            <table>
                <thead>
                    <tr>
                        <?php if ($report_type == 'department'): ?>
                        <th>Department</th><th>Total</th><th>Pending</th><th>In Progress</th><th>Completed</th><th>Avg Score</th>
                        <?php elseif ($report_type == 'status'): ?>
                        <th>Status</th><th>Count</th>
                        <?php elseif ($report_type == 'score'): ?>
                        <th>Employee</th><th>Department</th><th>Score</th>
                        <?php elseif ($report_type == 'top'): ?>
                        <th>Employee</th><th>Department</th><th>Score</th><th>Recommendation</th>
                        <?php elseif ($report_type == 'extension'): ?>
                        <th>Employee</th><th>Department</th><th>Probation End</th><th>Days Overdue</th>
                        <?php elseif ($report_type == 'termination'): ?>
                        <th>Employee</th><th>Department</th><th>Score</th><th>Date</th>
                        <?php endif; ?>
                    </tr>
                </thead>
                <tbody>
                    <?php if ($report_type == 'department'):
                        $dept_data = $pdo->query("
                            SELECT COALESCE(d.department_name, 'N/A') as dept,
                                COUNT(*) as total,
                                SUM(CASE WHEN p.review_status='Pending' THEN 1 ELSE 0 END) as pending,
                                SUM(CASE WHEN p.review_status='In Progress' THEN 1 ELSE 0 END) as in_progress,
                                SUM(CASE WHEN p.review_status='Completed' THEN 1 ELSE 0 END) as completed,
                                AVG(p.overall_score) as avg_score
                            FROM onboarding_probation p
                            JOIN employee_master e ON p.employee_id = e.id
                            LEFT JOIN departments d ON e.department_id = d.id
                            GROUP BY d.department_name
                        ");
                        while ($r = $dept_data->fetch()): ?>
                        <tr>
                            <td><strong><?php echo $r['dept']; ?></strong></td>
                            <td><?php echo $r['total']; ?></td>
                            <td><?php echo $r['pending']; ?></td>
                            <td><?php echo $r['in_progress']; ?></td>
                            <td><?php echo $r['completed']; ?></td>
                            <td><?php echo $r['avg_score'] ? number_format($r['avg_score'], 2) : '-'; ?></td>
                        </tr>
                        <?php endwhile;
                    elseif ($report_type == 'status'):
                        $statuses = ['Pending', 'In Progress', 'Completed'];
                        foreach ($statuses as $s):
                            $cnt = $pdo->query("SELECT COUNT(*) as c FROM onboarding_probation WHERE review_status='$s'")->fetch()['c'];
                        ?>
                        <tr><td><span class="badge <?php echo getBadgeClass($s); ?>"><?php echo $s; ?></span></td><td><?php echo $cnt; ?></td></tr>
                        <?php endforeach;
                    elseif ($report_type == 'score'):
                        $scores = $pdo->query("
                            SELECT e.first_name, e.last_name, d.department_name, p.overall_score
                            FROM onboarding_probation p JOIN employee_master e ON p.employee_id = e.id
                            LEFT JOIN departments d ON e.department_id = d.id
                            WHERE p.overall_score IS NOT NULL ORDER BY p.overall_score DESC
                        ");
                        while ($r = $scores->fetch()): ?>
                        <tr><td><?php echo $r['first_name'] . ' ' . $r['last_name']; ?></td><td><?php echo $r['department_name'] ?? '-'; ?></td><td><strong><?php echo $r['overall_score']; ?></strong></td></tr>
                        <?php endwhile;
                    elseif ($report_type == 'top'):
                        $top = $pdo->query("
                            SELECT e.first_name, e.last_name, d.department_name, p.overall_score, p.recommendation
                            FROM onboarding_probation p JOIN employee_master e ON p.employee_id = e.id
                            LEFT JOIN departments d ON e.department_id = d.id
                            WHERE p.review_status='Completed' ORDER BY p.overall_score DESC LIMIT 10
                        ");
                        while ($r = $top->fetch()): ?>
                        <tr><td><?php echo $r['first_name'] . ' ' . $r['last_name']; ?></td><td><?php echo $r['department_name'] ?? '-'; ?></td><td><strong><?php echo $r['overall_score']; ?></strong></td><td><span class="badge <?php echo getBadgeClass($r['recommendation']); ?>"><?php echo $r['recommendation']; ?></span></td></tr>
                        <?php endwhile;
                    elseif ($report_type == 'extension'):
                        $ext = $pdo->query("
                            SELECT e.first_name, e.last_name, d.department_name, p.probation_end
                            FROM onboarding_probation p JOIN employee_master e ON p.employee_id = e.id
                            LEFT JOIN departments d ON e.department_id = d.id
                            WHERE p.recommendation='Extend' ORDER BY p.probation_end ASC
                        ");
                        while ($r = $ext->fetch()):
                            $days = getDaysRemaining($r['probation_end']);
                        ?>
                        <tr><td><?php echo $r['first_name'] . ' ' . $r['last_name']; ?></td><td><?php echo $r['department_name'] ?? '-'; ?></td><td><?php echo date('M d, Y', strtotime($r['probation_end'])); ?></td><td class="days-remaining"><?php echo $days; ?></td></tr>
                        <?php endwhile;
                    elseif ($report_type == 'termination'):
                        $term = $pdo->query("
                            SELECT e.first_name, e.last_name, d.department_name, p.overall_score, p.created_at
                            FROM onboarding_probation p JOIN employee_master e ON p.employee_id = e.id
                            LEFT JOIN departments d ON e.department_id = d.id
                            WHERE p.recommendation='Terminate' ORDER BY p.created_at DESC
                        ");
                        while ($r = $term->fetch()): ?>
                        <tr><td><?php echo $r['first_name'] . ' ' . $r['last_name']; ?></td><td><?php echo $r['department_name'] ?? '-'; ?></td><td><?php echo $r['overall_score']; ?></td><td><?php echo date('M d, Y', strtotime($r['created_at'])); ?></td></tr>
                        <?php endwhile; ?>
                    <?php endif; ?>
                </tbody>
            </table>
        </div>
    </div>
</div>

<script>
function changeReportType(type) {
    window.location.href = 'report.php?type=' + type;
}
</script>

<?php require_once '../includes/footer.php'; ?>
