<?php
$page_title = 'Pending Approvals';
$breadcrumb = '<a href="../dashboard.php">Home</a> / Onboarding / Probation / Pending Approval';
require_once '../includes/config.php';
require_once '../includes/functions.php';
require_once '../includes/header.php';

$result = $pdo->query("
    SELECT p.*, e.employee_code, e.first_name, e.last_name, d.department_name
    FROM onboarding_probation p
    JOIN employee_master e ON p.employee_id = e.id
    LEFT JOIN departments d ON e.department_id = d.id
    WHERE p.review_status IN ('Pending', 'In Progress')
    ORDER BY p.probation_end ASC
");
?>

<div class="stats-grid">
    <div class="stat-card">
        <div class="stat-icon blue">⏳</div>
        <div class="stat-info"><h3><?php echo $result->rowCount(); ?></h3><p>Pending Approval</p></div>
    </div>
    <div class="stat-card">
        <div class="stat-icon green">✅</div>
        <div class="stat-info"><h3><?php
            $approved_today = $pdo->query("SELECT COUNT(*) as c FROM onboarding_approval_log WHERE DATE(created_at) = CURDATE() AND module_type='probation'")->fetch()['c'];
            echo $approved_today;
        ?></h3><p>Approved Today</p></div>
    </div>
</div>

<div class="card">
    <div class="card-header">
        <h2>Pending Approvals</h2>
        <div class="filter-bar">
            <div class="search-box">
                <span class="search-icon">🔍</span>
                <input type="text" placeholder="Search employee...">
            </div>
        </div>
    </div>
    <div class="card-body" style="padding:0">
        <div class="table-container">
            <table>
                <thead>
                    <tr>
                        <th>Employee</th>
                        <th>Department</th>
                        <th>Probation End</th>
                        <th>Days Left</th>
                        <th>Status</th>
                        <th>Score</th>
                        <th>Action</th>
                    </tr>
                </thead>
                <tbody>
                    <?php while ($row = $result->fetch()):
                        $days = getDaysRemaining($row['probation_end']);
                    ?>
                    <tr>
                        <td><strong><?php echo $row['first_name'] . ' ' . $row['last_name']; ?></strong><br><span class="text-muted"><?php echo $row['employee_code']; ?></span></td>
                        <td><?php echo $row['department_name'] ?? '-'; ?></td>
                        <td><?php echo $row['probation_end'] ? date('M d, Y', strtotime($row['probation_end'])) : '-'; ?></td>
                        <td class="days-remaining"><?php echo $days; ?></td>
                        <td><span class="badge <?php echo getBadgeClass($row['review_status']); ?>"><?php echo $row['review_status']; ?></span></td>
                        <td><?php echo $row['overall_score'] ?: '-'; ?></td>
                        <td>
                            <div class="btn-group">
                                <a href="form.php?id=<?php echo $row['id']; ?>" class="btn btn-sm btn-primary">Review</a>
                                <button class="btn btn-sm btn-success" onclick="approveItem(<?php echo $row['id']; ?>, 'Approved')">✅ Approve</button>
                                <button class="btn btn-sm btn-danger" onclick="approveItem(<?php echo $row['id']; ?>, 'Rejected')">✕ Reject</button>
                            </div>
                        </td>
                    </tr>
                    <?php endwhile; ?>
                </tbody>
            </table>
        </div>
    </div>
</div>

<form id="approveForm" action="../actions/approve_probation.php" method="POST" style="display:none">
    <input type="hidden" name="probation_id" id="approveId">
    <input type="hidden" name="action" id="approveAction">
</form>

<script>
function approveItem(id, action) {
    if (action === 'Rejected' && !confirm('Are you sure you want to reject this appraisal?')) return;
    document.getElementById('approveId').value = id;
    document.getElementById('approveAction').value = action;
    document.getElementById('approveForm').submit();
}
</script>

<?php require_once '../includes/footer.php'; ?>
