<?php
$page_title = 'Probation Appraisal List';
$breadcrumb = '<a href="../dashboard.php">Home</a> / Onboarding / Probation / List';
require_once '../includes/config.php';
require_once '../includes/functions.php';
require_once '../includes/header.php';

$status_filter = $_GET['status'] ?? '';
$dept_filter = $_GET['department'] ?? '';
$search = $_GET['search'] ?? '';

$where = [];
$params = [];

if ($status_filter) {
    $where[] = "p.review_status = ?";
    $params[] = $status_filter;
}
if ($dept_filter) {
    $where[] = "d.department_name = ?";
    $params[] = $dept_filter;
}
if ($search) {
    $where[] = "(e.first_name LIKE ? OR e.last_name LIKE ? OR e.employee_code LIKE ?)";
    $like = "%$search%";
    $params[] = $like; $params[] = $like; $params[] = $like;
}

$sql = "SELECT p.*, e.employee_code, e.first_name, e.last_name,
        d.department_name
        FROM onboarding_probation p
        JOIN employee_master e ON p.employee_id = e.id
        LEFT JOIN departments d ON e.department_id = d.id";

if ($where) {
    $sql .= " WHERE " . implode(" AND ", $where);
}
$sql .= " ORDER BY p.probation_end ASC";

$stmt = $pdo->prepare($sql);
$stmt->execute($params);
$appraisals = $stmt;

$total = $pdo->query("SELECT COUNT(*) as c FROM onboarding_probation")->fetch()['c'];
$completed = $pdo->query("SELECT COUNT(*) as c FROM onboarding_probation WHERE review_status='Completed'")->fetch()['c'];
$pending = $pdo->query("SELECT COUNT(*) as c FROM onboarding_probation WHERE review_status='Pending'")->fetch()['c'];
$in_progress = $pdo->query("SELECT COUNT(*) as c FROM onboarding_probation WHERE review_status='In Progress'")->fetch()['c'];
?>

<div class="stats-grid">
    <div class="stat-card">
        <div class="stat-icon blue">📝</div>
        <div class="stat-info"><h3><?php echo $total; ?></h3><p>Total Appraisals</p></div>
    </div>
    <div class="stat-card">
        <div class="stat-icon green">✅</div>
        <div class="stat-info"><h3><?php echo $completed; ?></h3><p>Completed</p></div>
    </div>
    <div class="stat-card">
        <div class="stat-icon yellow">⏳</div>
        <div class="stat-info"><h3><?php echo $pending; ?></h3><p>Pending</p></div>
    </div>
    <div class="stat-card">
        <div class="stat-icon red">🔄</div>
        <div class="stat-info"><h3><?php echo $in_progress; ?></h3><p>In Progress</p></div>
    </div>
</div>

<div class="card">
    <div class="card-header">
        <h2>All Appraisals</h2>
        <div class="filter-bar">
            <div class="search-box">
                <span class="search-icon">🔍</span>
                <input type="text" placeholder="Search employee..." value="<?php echo htmlspecialchars($search); ?>" onkeyup="filterProbation(this)">
            </div>
            <select class="form-control" onchange="applyProbationFilter()" id="statusFilter">
                <option value="">All Status</option>
                <option value="Pending" <?php echo $status_filter == 'Pending' ? 'selected' : ''; ?>>Pending</option>
                <option value="In Progress" <?php echo $status_filter == 'In Progress' ? 'selected' : ''; ?>>In Progress</option>
                <option value="Completed" <?php echo $status_filter == 'Completed' ? 'selected' : ''; ?>>Completed</option>
            </select>
            <select class="form-control" onchange="applyProbationFilter()" id="deptFilter">
                <option value="">All Departments</option>
                <option>Engineering</option>
                <option>Marketing</option>
                <option>Finance</option>
                <option>HR</option>
            </select>
            <a href="form.php" class="btn btn-primary">+ New Appraisal</a>
        </div>
    </div>
    <div class="card-body" style="padding:0">
        <div class="table-container">
            <table>
                <thead>
                    <tr>
                        <th>Employee</th>
                        <th>Department</th>
                        <th>Joining Date</th>
                        <th>Probation End</th>
                        <th>Review Status</th>
                        <th>Overall Score</th>
                        <th>Recommendation</th>
                        <th>Action</th>
                    </tr>
                </thead>
                <tbody id="probationTableBody">
                    <?php while ($row = $appraisals->fetch()): ?>
                    <tr>
                        <td><strong><?php echo $row['first_name'] . ' ' . $row['last_name']; ?></strong><br><span class="text-muted"><?php echo $row['employee_code']; ?></span></td>
                        <td><?php echo $row['department_name'] ?? '-'; ?></td>
                        <td><?php echo $row['joining_date'] ? date('M d, Y', strtotime($row['joining_date'])) : '-'; ?></td>
                        <td><?php echo $row['probation_end'] ? date('M d, Y', strtotime($row['probation_end'])) : '-'; ?></td>
                        <td><span class="badge <?php echo getBadgeClass($row['review_status']); ?>"><?php echo $row['review_status']; ?></span></td>
                        <td><?php echo $row['overall_score'] ?: '-'; ?></td>
                        <td><?php echo $row['recommendation'] ? '<span class="badge ' . getBadgeClass($row['recommendation']) . '">' . $row['recommendation'] . '</span>' : '-'; ?></td>
                        <td>
                            <div class="btn-group">
                                <?php if ($row['review_status'] == 'Pending' || $row['review_status'] == 'In Progress'): ?>
                                    <a href="form.php?id=<?php echo $row['id']; ?>" class="btn btn-sm btn-primary"><?php echo $row['review_status'] == 'In Progress' ? 'Continue' : 'Review'; ?></a>
                                <?php endif; ?>
                                <a href="view.php?id=<?php echo $row['id']; ?>" class="btn btn-sm btn-outline">View</a>
                                <?php if ($row['review_status'] == 'Completed' && $row['recommendation'] == 'Confirm'): ?>
                                    <a href="../confirmation/generate.php?employee_id=<?php echo $row['employee_id']; ?>&probation_id=<?php echo $row['id']; ?>" class="btn btn-sm btn-success">Confirm</a>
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

<script>
function filterProbation(input) {
    var query = input.value.toLowerCase();
    var rows = document.querySelectorAll('#probationTableBody tr');
    rows.forEach(function(row) {
        var found = false;
        row.querySelectorAll('td').forEach(function(cell) {
            if (cell.textContent.toLowerCase().includes(query)) found = true;
        });
        row.style.display = found ? '' : 'none';
    });
}

function applyProbationFilter() {
    var status = document.getElementById('statusFilter').value;
    var dept = document.getElementById('deptFilter').value;
    var url = 'list.php?';
    if (status) url += 'status=' + encodeURIComponent(status) + '&';
    if (dept) url += 'department=' + encodeURIComponent(dept);
    window.location.href = url;
}
</script>

<?php require_once '../includes/footer.php'; ?>
