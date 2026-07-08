<?php
$page_title = 'Confirmation Summary Report';
$breadcrumb = '<a href="../dashboard.php">Home</a> / Reports / Confirmation Summary';
require_once '../includes/config.php';
require_once '../includes/functions.php';
require_once '../includes/header.php';

$this_month = $pdo->query("SELECT COUNT(*) as c FROM onboarding_confirmation WHERE MONTH(confirmation_date) = MONTH(CURDATE()) AND YEAR(confirmation_date) = YEAR(CURDATE())")->fetch()['c'];
$this_year = $pdo->query("SELECT COUNT(*) as c FROM onboarding_confirmation WHERE YEAR(confirmation_date) = YEAR(CURDATE())")->fetch()['c'];
$total_confirmed = $pdo->query("SELECT COUNT(*) as c FROM onboarding_confirmation")->fetch()['c'];
?>

<div class="card">
    <div class="card-header"><h2>📊 Confirmation Summary</h2></div>
    <div class="card-body">
        <div style="display:grid;grid-template-columns:repeat(auto-fit,minmax(150px,1fr));gap:16px">
            <div style="padding:20px;background:#e8f0fe;border-radius:8px;text-align:center">
                <div style="font-size:32px;font-weight:700;color:var(--primary)"><?php echo $total_confirmed; ?></div>
                <div style="font-size:13px;color:var(--gray-600)">Total Confirmed</div>
            </div>
            <div style="padding:20px;background:#e6f4ea;border-radius:8px;text-align:center">
                <div style="font-size:32px;font-weight:700;color:var(--success)"><?php echo $this_year; ?></div>
                <div style="font-size:13px;color:var(--gray-600)">This Year</div>
            </div>
            <div style="padding:20px;background:#fef7e0;border-radius:8px;text-align:center">
                <div style="font-size:32px;font-weight:700;color:#e37400"><?php echo $this_month; ?></div>
                <div style="font-size:13px;color:var(--gray-600)">This Month</div>
            </div>
        </div>
    </div>
</div>

<div class="card">
    <div class="card-header"><h2>Monthly Trend</h2></div>
    <div class="card-body">
        <table>
            <thead><tr><th>Month</th><th>Confirmations</th></tr></thead>
            <tbody>
                <?php
                $months = $pdo->query("
                    SELECT DATE_FORMAT(confirmation_date, '%Y-%m') as month, COUNT(*) as cnt
                    FROM onboarding_confirmation
                    WHERE confirmation_date IS NOT NULL
                    GROUP BY DATE_FORMAT(confirmation_date, '%Y-%m')
                    ORDER BY month DESC LIMIT 12
                ");
                while ($m = $months->fetch()): ?>
                <tr><td><?php echo $m['month']; ?></td><td><?php echo $m['cnt']; ?></td></tr>
                <?php endwhile; ?>
            </tbody>
        </table>
    </div>
</div>

<?php require_once '../includes/footer.php'; ?>
