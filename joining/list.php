<?php
$page_title = 'Joining List';
$breadcrumb = '<a href="../dashboard.php">Home</a> / Onboarding / Joining';
require_once '../includes/config.php';
require_once '../includes/functions.php';
require_once '../includes/header.php';

$joinings = $pdo->query("
    SELECT c.id as candidate_id, c.first_name, c.last_name, c.email, c.phone,
           o.offered_salary, o.joining_date, o.offer_status,
           j.job_title
    FROM recruitment_candidates c
    JOIN recruitment_offer o ON c.id = o.candidate_id
    LEFT JOIN recruitment_jobs j ON c.job_id = j.id
    WHERE c.status = 'Joined'
    ORDER BY o.joining_date DESC
");

$upcoming = $pdo->query("
    SELECT c.first_name, c.last_name, o.joining_date, j.job_title
    FROM recruitment_candidates c
    JOIN recruitment_offer o ON c.id = o.candidate_id
    LEFT JOIN recruitment_jobs j ON c.job_id = j.id
    WHERE o.offer_status = 'Accepted' AND c.status != 'Joined'
    ORDER BY o.joining_date ASC
");
?>

<div class="stats-grid">
    <div class="stat-card">
        <div class="stat-icon blue">📋</div>
        <div class="stat-info"><h3><?php echo $joinings->rowCount(); ?></h3><p>Total Joined</p></div>
    </div>
    <div class="stat-card">
        <div class="stat-icon green">🚪</div>
        <div class="stat-info"><h3><?php echo $upcoming->rowCount(); ?></h3><p>Upcoming Joining</p></div>
    </div>
</div>

<div class="card mb-24">
    <div class="card-header"><h2>Upcoming Joinings</h2></div>
    <div class="card-body" style="padding:0">
        <div class="table-container">
            <table>
                <thead><tr><th>Candidate</th><th>Position</th><th>Joining Date</th><th>Days Until Joining</th></tr></thead>
                <tbody>
                    <?php while ($row = $upcoming->fetch()):
                        $days = getDaysRemaining($row['joining_date']);
                    ?>
                    <tr>
                        <td><strong><?php echo $row['first_name'] . ' ' . $row['last_name']; ?></strong></td>
                        <td><?php echo $row['job_title'] ?? 'N/A'; ?></td>
                        <td><?php echo date('M d, Y', strtotime($row['joining_date'])); ?></td>
                        <td><span class="badge <?php echo $days <= 7 ? 'badge-terminate' : ($days <= 30 ? 'badge-extend' : 'badge-completed'); ?>"><?php echo $days; ?> days</span></td>
                    </tr>
                    <?php endwhile; ?>
                </tbody>
            </table>
        </div>
    </div>
</div>

<div class="card">
    <div class="card-header"><h2>Joined Employees</h2></div>
    <div class="card-body" style="padding:0">
        <div class="table-container">
            <table>
                <thead><tr><th>Employee</th><th>Position</th><th>Email</th><th>Phone</th><th>Joining Date</th></tr></thead>
                <tbody>
                    <?php while ($row = $joinings->fetch()): ?>
                    <tr>
                        <td><strong><?php echo $row['first_name'] . ' ' . $row['last_name']; ?></strong></td>
                        <td><?php echo $row['job_title'] ?? 'N/A'; ?></td>
                        <td><?php echo $row['email']; ?></td>
                        <td><?php echo $row['phone'] ?? '-'; ?></td>
                        <td><?php echo $row['joining_date'] ? date('M d, Y', strtotime($row['joining_date'])) : '-'; ?></td>
                    </tr>
                    <?php endwhile; ?>
                </tbody>
            </table>
        </div>
    </div>
</div>

<?php require_once '../includes/footer.php'; ?>
