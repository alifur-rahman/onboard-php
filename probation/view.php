<?php
$page_title = 'Probation Appraisal View';
$breadcrumb = '<a href="../dashboard.php">Home</a> / Onboarding / Probation / <a href="list.php">List</a> / View';
require_once '../includes/config.php';
require_once '../includes/functions.php';
require_once '../includes/header.php';

$id = isset($_GET['id']) ? (int)$_GET['id'] : 0;
if (!$id) {
    echo '<div class="alert alert-danger">Invalid appraisal ID.</div>';
    require_once '../includes/footer.php';
    exit;
}

$probation = getProbation($id);
$employee = getEmployee($probation['employee_id']);
$categories = getCategories();
$answers = getAnswers($id);
$score = calculateOverallScore($id);
?>

<div class="profile-card">
    <div class="profile-avatar"><?php echo ($employee['first_name'][0] ?? '') . ($employee['last_name'][0] ?? ''); ?></div>
    <div class="profile-details">
        <div class="detail-item"><label>Employee Code</label><span><?php echo $employee['employee_code'] ?? '-'; ?></span></div>
        <div class="detail-item"><label>Employee Name</label><span><?php echo ($employee['first_name'] ?? '') . ' ' . ($employee['last_name'] ?? ''); ?></span></div>
        <div class="detail-item"><label>Department</label><span><?php echo $employee['department_name'] ?? '-'; ?></span></div>
        <div class="detail-item"><label>Designation</label><span><?php echo $employee['designation_name'] ?? '-'; ?></span></div>
        <div class="detail-item"><label>Joining Date</label><span><?php echo $employee['joining_date'] ? date('M d, Y', strtotime($employee['joining_date'])) : '-'; ?></span></div>
        <div class="detail-item"><label>Probation End</label><span><?php echo $probation['probation_end'] ? date('M d, Y', strtotime($probation['probation_end'])) : '-'; ?></span></div>
        <div class="detail-item"><label>Review Status</label><span class="badge <?php echo getBadgeClass($probation['review_status']); ?>"><?php echo $probation['review_status']; ?></span></div>
        <div class="detail-item"><label>Overall Score</label><span style="font-weight:600;color:var(--primary)"><?php echo $score; ?> / 5</span></div>
    </div>
</div>

<?php foreach ($categories as $cat):
    $questions = getQuestionsByCategory($cat['id']);
    $catSum = 0; $catCount = 0;
    foreach ($questions as $q) {
        if (isset($answers[$q['id']])) {
            $catSum += $answers[$q['id']]['rating'];
            $catCount++;
        }
    }
    $catAvg = $catCount > 0 ? round($catSum / $catCount, 1) : 0;
?>
<div class="appraisal-section">
    <div class="section-header" style="background:#e8f0fe">
        <span><?php echo $cat['category_name']; ?></span>
        <span class="weight-badge">Weight: <?php echo $cat['weight']; ?>% | Avg: <?php echo $catAvg; ?> / 5</span>
    </div>
    <div class="section-body">
        <table class="appraisal-table">
            <thead>
                <tr><th style="width:40%">Question</th><th style="width:15%">Rating</th><th>Comments</th></tr>
            </thead>
            <tbody>
                <?php foreach ($questions as $q):
                    $ans = $answers[$q['id']] ?? null;
                ?>
                <tr>
                    <td><?php echo $q['question']; ?></td>
                    <td><span style="font-weight:600;font-size:16px;color:var(--primary)"><?php echo $ans ? $ans['rating'] : '-'; ?></span></td>
                    <td><?php echo $ans ? htmlspecialchars($ans['comments'] ?? '') : '-'; ?></td>
                </tr>
                <?php endforeach; ?>
            </tbody>
        </table>
    </div>
</div>
<?php endforeach; ?>

<div class="card mb-24">
    <div class="card-header"><h2>📝 Recommendation & Remarks</h2></div>
    <div class="card-body">
        <div class="form-row-3">
            <div class="form-group">
                <label>Recommendation</label>
                <div><?php echo $probation['recommendation'] ? '<span class="badge ' . getBadgeClass($probation['recommendation']) . '" style="font-size:14px;padding:6px 14px">' . $probation['recommendation'] . '</span>' : '<span class="text-muted">Not yet decided</span>'; ?></div>
            </div>
            <div class="form-group">
                <label>Approved By</label>
                <div><?php echo $probation['approved_by'] ? 'User #' . $probation['approved_by'] : '-'; ?></div>
            </div>
            <div class="form-group">
                <label>Approved Date</label>
                <div><?php echo $probation['approved_date'] ? date('M d, Y H:i', strtotime($probation['approved_date'])) : '-'; ?></div>
            </div>
        </div>
        <div class="form-group">
            <label>Remarks</label>
            <div style="padding:12px;background:var(--gray-50);border-radius:6px"><?php echo nl2br(htmlspecialchars($probation['remarks'] ?? 'No remarks provided.')); ?></div>
        </div>
    </div>
</div>

<div style="display:flex;justify-content:space-between;align-items:center">
    <a href="list.php" class="btn btn-outline">← Back to List</a>
    <div class="btn-group">
        <a href="edit.php?id=<?php echo $id; ?>" class="btn btn-primary">✏️ Edit</a>
        <a href="print.php?id=<?php echo $id; ?>" class="btn btn-outline" target="_blank">🖨️ Print</a>
        <a href="pdf.php?id=<?php echo $id; ?>" class="btn btn-outline">📄 PDF</a>
    </div>
</div>

<?php require_once '../includes/footer.php'; ?>
