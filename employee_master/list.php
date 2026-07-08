<?php
$page_title = 'Employee Master';
$breadcrumb = '<a href="../dashboard.php">Home</a> / Onboarding / Employee Master';
require_once '../includes/config.php';
require_once '../includes/functions.php';
require_once '../includes/header.php';

$status_filter = $_GET['status'] ?? '';
$dept_filter = $_GET['department'] ?? '';

$params = [];
$where = [];
if ($status_filter) { $where[] = "e.employment_status = ?"; $params[] = $status_filter; }
if ($dept_filter) { $where[] = "d.department_name = ?"; $params[] = $dept_filter; }

$sql = "SELECT e.*, d.department_name, des.designation_name FROM employee_master e
        LEFT JOIN departments d ON e.department_id = d.id
        LEFT JOIN designations des ON e.designation_id = des.id";
if ($where) $sql .= " WHERE " . implode(" AND ", $where);
$sql .= " ORDER BY e.created_at DESC";
$stmt = $pdo->prepare($sql);
$stmt->execute($params);
$employees = $stmt;

$probation_count = $pdo->query("SELECT COUNT(*) as c FROM employee_master WHERE employment_status='Probation'")->fetch()['c'];
$confirmed_count = $pdo->query("SELECT COUNT(*) as c FROM employee_master WHERE employment_status='Confirmed'")->fetch()['c'];
$total = $pdo->query("SELECT COUNT(*) as c FROM employee_master")->fetch()['c'];
?>

<div class="stats-grid">
    <div class="stat-card"><div class="stat-icon blue">👤</div><div class="stat-info"><h3><?php echo $total; ?></h3><p>Total Employees</p></div></div>
    <div class="stat-card"><div class="stat-icon yellow">⏳</div><div class="stat-info"><h3><?php echo $probation_count; ?></h3><p>Probation</p></div></div>
    <div class="stat-card"><div class="stat-icon green">✅</div><div class="stat-info"><h3><?php echo $confirmed_count; ?></h3><p>Confirmed</p></div></div>
</div>

<div class="card">
    <div class="card-header">
        <h2>Employee Records</h2>
        <div class="filter-bar">
            <div class="search-box">
                <span class="search-icon">🔍</span>
                <input type="text" placeholder="Search..." onkeyup="filterEmpTable(this)">
            </div>
            <select class="form-control" onchange="applyEmpFilter()" id="empStatusFilter">
                <option value="">All Status</option>
                <option value="Probation" <?php echo $status_filter == 'Probation' ? 'selected' : ''; ?>>Probation</option>
                <option value="Confirmed" <?php echo $status_filter == 'Confirmed' ? 'selected' : ''; ?>>Confirmed</option>
                <option value="Extended" <?php echo $status_filter == 'Extended' ? 'selected' : ''; ?>>Extended</option>
                <option value="Terminated" <?php echo $status_filter == 'Terminated' ? 'selected' : ''; ?>>Terminated</option>
            </select>
        </div>
    </div>
    <div class="card-body" style="padding:0">
        <div class="table-container">
            <table id="empTable">
                <thead><tr><th>Code</th><th>Name</th><th>Department</th><th>Designation</th><th>Joining Date</th><th>Status</th><th>Action</th></tr></thead>
                <tbody>
                    <?php while ($emp = $employees->fetch()): ?>
                    <tr>
                        <td><strong><?php echo $emp['employee_code']; ?></strong></td>
                        <td><?php echo $emp['first_name'] . ' ' . $emp['last_name']; ?></td>
                        <td><?php echo $emp['department_name'] ?? '-'; ?></td>
                        <td><?php echo $emp['designation_name'] ?? '-'; ?></td>
                        <td><?php echo $emp['joining_date'] ? date('M d, Y', strtotime($emp['joining_date'])) : '-'; ?></td>
                        <td><span class="badge <?php echo getBadgeClass($emp['employment_status']); ?>"><?php echo $emp['employment_status']; ?></span></td>
                        <td>
                            <div class="btn-group">
                                <a href="../probation/list.php?search=<?php echo urlencode($emp['employee_code']); ?>" class="btn btn-sm btn-outline">Probation</a>
                                <?php if ($emp['employment_status'] == 'Probation'): ?>
                                    <a href="../probation/form.php?employee_id=<?php echo $emp['id']; ?>" class="btn btn-sm btn-primary">Appraise</a>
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
function filterEmpTable(input) {
    var q = input.value.toLowerCase();
    document.querySelectorAll('#empTable tbody tr').forEach(function(r) {
        var found = false;
        r.querySelectorAll('td').forEach(function(c) {
            if (c.textContent.toLowerCase().includes(q)) found = true;
        });
        r.style.display = found ? '' : 'none';
    });
}
function applyEmpFilter() {
    var s = document.getElementById('empStatusFilter').value;
    window.location.href = 'list.php?status=' + encodeURIComponent(s);
}
</script>

<?php require_once '../includes/footer.php'; ?>
