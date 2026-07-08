<?php
$page_title = 'Probation Summary Report';
$breadcrumb = '<a href="../dashboard.php">Home</a> / Reports / Probation Summary';
require_once '../includes/config.php';
require_once '../includes/functions.php';
require_once '../includes/header.php';
?>

<div class="card">
    <div class="card-header">
        <h2>📊 Probation Summary Report</h2>
        <div class="filter-bar">
            <select class="form-control" onchange="window.location.href='probation_summary.php?type='+this.value">
                <option value="summary" <?php echo ($_GET['type'] ?? 'summary') == 'summary' ? 'selected' : ''; ?>>Summary</option>
                <option value="department" <?php echo ($_GET['type'] ?? '') == 'department' ? 'selected' : ''; ?>>Department Wise</option>
                <option value="status" <?php echo ($_GET['type'] ?? '') == 'status' ? 'selected' : ''; ?>>Status Wise</option>
            </select>
            <a href="probation_summary.php" class="btn btn-sm btn-outline">🔄 Refresh</a>
        </div>
    </div>
    <div class="card-body">
        <?php
        $type = $_GET['type'] ?? 'summary';
        if ($type == 'summary'):
            $total = $pdo->query("SELECT COUNT(*) as c FROM onboarding_probation")->fetch()['c'];
            $pending = $pdo->query("SELECT COUNT(*) as c FROM onboarding_probation WHERE review_status='Pending'")->fetch()['c'];
            $in_progress = $pdo->query("SELECT COUNT(*) as c FROM onboarding_probation WHERE review_status='In Progress'")->fetch()['c'];
            $completed = $pdo->query("SELECT COUNT(*) as c FROM onboarding_probation WHERE review_status='Completed'")->fetch()['c'];
            $avg_score = $pdo->query("SELECT AVG(overall_score) as avg FROM onboarding_probation WHERE overall_score IS NOT NULL")->fetch()['avg'];
            $extended = $pdo->query("SELECT COUNT(*) as c FROM onboarding_probation WHERE recommendation='Extend'")->fetch()['c'];
            $terminated = $pdo->query("SELECT COUNT(*) as c FROM onboarding_probation WHERE recommendation='Terminate'")->fetch()['c'];
            $confirmed = $pdo->query("SELECT COUNT(*) as c FROM onboarding_probation WHERE recommendation='Confirm'")->fetch()['c'];
        ?>
        <div style="display:grid;grid-template-columns:repeat(auto-fit,minmax(150px,1fr));gap:16px">
            <div style="padding:20px;background:#e8f0fe;border-radius:8px;text-align:center">
                <div style="font-size:32px;font-weight:700;color:var(--primary)"><?php echo $total; ?></div>
                <div style="font-size:13px;color:var(--gray-600)">Total Appraisals</div>
            </div>
            <div style="padding:20px;background:#fef7e0;border-radius:8px;text-align:center">
                <div style="font-size:32px;font-weight:700;color:#e37400"><?php echo $pending; ?></div>
                <div style="font-size:13px;color:var(--gray-600)">Pending</div>
            </div>
            <div style="padding:20px;background:#e8f0fe;border-radius:8px;text-align:center">
                <div style="font-size:32px;font-weight:700;color:var(--primary)"><?php echo $in_progress; ?></div>
                <div style="font-size:13px;color:var(--gray-600)">In Progress</div>
            </div>
            <div style="padding:20px;background:#e6f4ea;border-radius:8px;text-align:center">
                <div style="font-size:32px;font-weight:700;color:var(--success)"><?php echo $completed; ?></div>
                <div style="font-size:13px;color:var(--gray-600)">Completed</div>
            </div>
            <div style="padding:20px;background:#f3e8fd;border-radius:8px;text-align:center">
                <div style="font-size:32px;font-weight:700;color:#7c3aed"><?php echo $avg_score ? number_format($avg_score, 2) : '0'; ?></div>
                <div style="font-size:13px;color:var(--gray-600)">Avg Score</div>
            </div>
            <div style="padding:20px;background:#e6f4ea;border-radius:8px;text-align:center">
                <div style="font-size:32px;font-weight:700;color:var(--success)"><?php echo $confirmed; ?></div>
                <div style="font-size:13px;color:var(--gray-600)">Confirmed</div>
            </div>
            <div style="padding:20px;background:#fef7e0;border-radius:8px;text-align:center">
                <div style="font-size:32px;font-weight:700;color:#e37400"><?php echo $extended; ?></div>
                <div style="font-size:13px;color:var(--gray-600)">Extended</div>
            </div>
            <div style="padding:20px;background:#fce8e6;border-radius:8px;text-align:center">
                <div style="font-size:32px;font-weight:700;color:var(--danger)"><?php echo $terminated; ?></div>
                <div style="font-size:13px;color:var(--gray-600)">Terminated</div>
            </div>
        </div>
        <?php elseif ($type == 'department'):
            $depts = $pdo->query("
                SELECT COALESCE(d.department_name, 'N/A') as dept,
                    COUNT(*) as total,
                    AVG(p.overall_score) as avg_score,
                    SUM(CASE WHEN p.recommendation='Confirm' THEN 1 ELSE 0 END) as confirmed,
                    SUM(CASE WHEN p.recommendation='Extend' THEN 1 ELSE 0 END) as extended,
                    SUM(CASE WHEN p.recommendation='Terminate' THEN 1 ELSE 0 END) as terminated
                FROM onboarding_probation p
                JOIN employee_master e ON p.employee_id = e.id
                LEFT JOIN departments d ON e.department_id = d.id
                GROUP BY d.department_name
            ");
        ?>
        <table>
            <thead><tr><th>Department</th><th>Total</th><th>Avg Score</th><th>Confirmed</th><th>Extended</th><th>Terminated</th></tr></thead>
            <tbody>
                <?php while ($d = $depts->fetch()): ?>
                <tr>
                    <td><strong><?php echo $d['dept']; ?></strong></td>
                    <td><?php echo $d['total']; ?></td>
                    <td><?php echo $d['avg_score'] ? number_format($d['avg_score'], 2) : '-'; ?></td>
                    <td><?php echo $d['confirmed']; ?></td>
                    <td><?php echo $d['extended']; ?></td>
                    <td><?php echo $d['terminated']; ?></td>
                </tr>
                <?php endwhile; ?>
            </tbody>
        </table>
        <?php elseif ($type == 'status'): ?>
        <table>
            <thead><tr><th>Status</th><th>Count</th></tr></thead>
            <tbody>
                <?php
                foreach (['Pending','In Progress','Completed'] as $s):
                    $c = $pdo->query("SELECT COUNT(*) as cnt FROM onboarding_probation WHERE review_status='$s'")->fetch()['cnt'];
                ?>
                <tr><td><span class="badge <?php echo getBadgeClass($s); ?>"><?php echo $s; ?></span></td><td><?php echo $c; ?></td></tr>
                <?php endforeach; ?>
            </tbody>
        </table>
        <?php endif; ?>
    </div>
</div>

<?php require_once '../includes/footer.php'; ?>
