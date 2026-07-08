<?php
$page_title = 'Confirmation Report';
$breadcrumb = '<a href="../dashboard.php">Home</a> / Reports / Confirmation Summary';
require_once '../includes/config.php';
require_once '../includes/functions.php';
require_once '../includes/header.php';

$report_type = $_GET['type'] ?? 'summary';

$result = $pdo->query("
    SELECT c.*, e.employee_code, e.first_name, e.last_name, d.department_name
    FROM onboarding_confirmation c
    JOIN employee_master e ON c.employee_id = e.id
    LEFT JOIN departments d ON e.department_id = d.id
    ORDER BY c.created_at DESC
");
?>

<div class="card mb-24">
    <div class="card-header">
        <h2>📊 Confirmation Report</h2>
        <div class="filter-bar">
            <select class="form-control" onchange="changeReportType(this.value)">
                <option value="summary" <?php echo $report_type == 'summary' ? 'selected' : ''; ?>>Summary</option>
                <option value="department" <?php echo $report_type == 'department' ? 'selected' : ''; ?>>Department Wise</option>
            </select>
        </div>
    </div>
    <div class="card-body" style="padding:0">
        <div class="table-container">
            <table>
                <thead>
                    <tr>
                        <th>Letter No.</th>
                        <th>Employee</th>
                        <th>Department</th>
                        <th>Confirmation Date</th>
                        <th>Effective Date</th>
                        <th>Status</th>
                        <th>Generated</th>
                    </tr>
                </thead>
                <tbody>
                    <?php while ($row = $result->fetch()): ?>
                    <tr>
                        <td><strong><?php echo $row['letter_no'] ?? '-'; ?></strong></td>
                        <td><?php echo $row['first_name'] . ' ' . $row['last_name']; ?></td>
                        <td><?php echo $row['department_name'] ?? '-'; ?></td>
                        <td><?php echo $row['confirmation_date'] ? date('M d, Y', strtotime($row['confirmation_date'])) : '-'; ?></td>
                        <td><?php echo $row['effective_date'] ? date('M d, Y', strtotime($row['effective_date'])) : '-'; ?></td>
                        <td><span class="badge <?php echo getBadgeClass($row['status']); ?>"><?php echo $row['status']; ?></span></td>
                        <td><?php echo $row['generated_at'] ? date('M d, Y', strtotime($row['generated_at'])) : '-'; ?></td>
                    </tr>
                    <?php endwhile; ?>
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
