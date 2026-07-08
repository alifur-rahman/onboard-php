<?php
$page_title = 'Employee Lifecycle History';
$breadcrumb = '<a href="../dashboard.php">Home</a> / Reports / Employee Lifecycle';
require_once '../includes/config.php';
require_once '../includes/functions.php';
require_once '../includes/header.php';

$history = $pdo->query("
    SELECT h.*, e.first_name, e.last_name, e.employee_code
    FROM employee_status_history h
    JOIN employee_master e ON h.employee_id = e.id
    ORDER BY h.created_at DESC LIMIT 50
");

$rec_history = $pdo->query("
    SELECT r.*, e.first_name, e.last_name, e.employee_code
    FROM onboarding_recommendation_history r
    JOIN employee_master e ON r.employee_id = e.id
    ORDER BY r.created_at DESC LIMIT 50
");
?>

<div class="card mb-24">
    <div class="card-header"><h2>📋 Employee Status History</h2></div>
    <div class="card-body" style="padding:0">
        <div class="table-container">
            <table>
                <thead><tr><th>Employee</th><th>Old Status</th><th>New Status</th><th>Reason</th><th>Date</th></tr></thead>
                <tbody>
                    <?php while ($row = $history->fetch()): ?>
                    <tr>
                        <td><?php echo $row['first_name'] . ' ' . $row['last_name']; ?> (<?php echo $row['employee_code']; ?>)</td>
                        <td><span class="badge <?php echo getBadgeClass($row['old_status']); ?>"><?php echo $row['old_status'] ?: 'N/A'; ?></span></td>
                        <td><span class="badge <?php echo getBadgeClass($row['new_status']); ?>"><?php echo $row['new_status']; ?></span></td>
                        <td><?php echo htmlspecialchars($row['change_reason'] ?? '-'); ?></td>
                        <td><?php echo date('M d, Y H:i', strtotime($row['created_at'])); ?></td>
                    </tr>
                    <?php endwhile; ?>
                </tbody>
            </table>
        </div>
    </div>
</div>

<div class="card">
    <div class="card-header"><h2>📋 Recommendation History</h2></div>
    <div class="card-body" style="padding:0">
        <div class="table-container">
            <table>
                <thead><tr><th>Employee</th><th>Old Status</th><th>New Status</th><th>Recommendation</th><th>Approved By</th><th>Date</th></tr></thead>
                <tbody>
                    <?php while ($row = $rec_history->fetch()): ?>
                    <tr>
                        <td><?php echo $row['first_name'] . ' ' . $row['last_name']; ?> (<?php echo $row['employee_code']; ?>)</td>
                        <td><?php echo $row['old_status'] ?: 'N/A'; ?></td>
                        <td><?php echo $row['new_status'] ?: 'N/A'; ?></td>
                        <td><span class="badge <?php echo getBadgeClass($row['recommendation']); ?>"><?php echo $row['recommendation']; ?></span></td>
                        <td>User #<?php echo $row['approved_by']; ?></td>
                        <td><?php echo $row['approved_date'] ? date('M d, Y H:i', strtotime($row['approved_date'])) : date('M d, Y', strtotime($row['created_at'])); ?></td>
                    </tr>
                    <?php endwhile; ?>
                </tbody>
            </table>
        </div>
    </div>
</div>

<?php require_once '../includes/footer.php'; ?>
