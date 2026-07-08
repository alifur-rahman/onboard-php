<?php
$page_title = 'Offer Letters';
$breadcrumb = '<a href="../../dashboard.php">Home</a> / Recruitment / Offer Letters';
require_once '../../includes/config.php';
require_once '../../includes/functions.php';
require_once '../../includes/header.php';

$offers = $pdo->query("
    SELECT o.*, c.first_name, c.last_name, c.email, c.expected_salary, j.job_title
    FROM recruitment_offer o
    JOIN recruitment_candidates c ON o.candidate_id = c.id
    LEFT JOIN recruitment_jobs j ON c.job_id = j.id
    ORDER BY o.created_at DESC
");
?>

<div class="card">
    <div class="card-header">
        <h2>Offer Letters</h2>
        <div class="filter-bar">
            <div class="search-box">
                <span class="search-icon">🔍</span>
                <input type="text" placeholder="Search...">
            </div>
            <select class="form-control">
                <option value="">All Status</option>
                <option>Pending</option>
                <option>Accepted</option>
                <option>Rejected</option>
                <option>Expired</option>
            </select>
        </div>
    </div>
    <div class="card-body" style="padding:0">
        <div class="table-container">
            <table>
                <thead>
                    <tr>
                        <th>Candidate</th>
                        <th>Position</th>
                        <th>Offered Salary</th>
                        <th>Joining Date</th>
                        <th>Status</th>
                        <th>Action</th>
                    </tr>
                </thead>
                <tbody>
                    <?php while ($row = $offers->fetch()): ?>
                    <tr>
                        <td><strong><?php echo $row['first_name'] . ' ' . $row['last_name']; ?></strong><br><span class="text-muted"><?php echo $row['email']; ?></span></td>
                        <td><?php echo $row['job_title'] ?? 'N/A'; ?></td>
                        <td><?php echo CURRENCY_SYMBOL . number_format($row['offered_salary'] ?? 0, 2); ?></td>
                        <td><?php echo $row['joining_date'] ? date('M d, Y', strtotime($row['joining_date'])) : '-'; ?></td>
                        <td><span class="badge <?php echo getBadgeClass($row['offer_status']); ?>"><?php echo $row['offer_status']; ?></span></td>
                        <td>
                            <div class="btn-group">
                                <?php if ($row['offer_status'] == 'Accepted'): ?>
                                    <a href="../actions/create_employee_from_offer.php?offer_id=<?php echo $row['id']; ?>" class="btn btn-sm btn-success" onclick="return confirm('Create employee record from this offer?')">👤 Create Employee</a>
                                <?php elseif ($row['offer_status'] == 'Pending'): ?>
                                    <button class="btn btn-sm btn-primary" onclick="alert('Send offer letter email')">📧 Send</button>
                                <?php endif; ?>
                            </div>
                        </td>
                    </tr>
                    <?php endwhile; ?>
                </tbody>
            </table>
        </div>
    </div>
</div>

<?php require_once '../../includes/footer.php'; ?>
