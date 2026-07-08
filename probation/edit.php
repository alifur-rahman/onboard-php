<?php
$page_title = 'Edit Probation Appraisal';
$breadcrumb = '<a href="../dashboard.php">Home</a> / Onboarding / Probation / <a href="list.php">List</a> / Edit';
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
?>

<form id="appraisalForm" action="../actions/save_probation.php" method="POST">
    <input type="hidden" name="probation_id" value="<?php echo $id; ?>">
    <input type="hidden" name="employee_id" value="<?php echo $employee['id']; ?>">
    <input type="hidden" name="action" value="update">

    <div class="profile-card">
        <div class="profile-avatar"><?php echo ($employee['first_name'][0] ?? '') . ($employee['last_name'][0] ?? ''); ?></div>
        <div class="profile-details">
            <div class="detail-item"><label>Employee Code</label><span><?php echo $employee['employee_code']; ?></span></div>
            <div class="detail-item"><label>Employee Name</label><span><?php echo $employee['first_name'] . ' ' . $employee['last_name']; ?></span></div>
            <div class="detail-item"><label>Department</label><span><?php echo $employee['department_name']; ?></span></div>
            <div class="detail-item"><label>Designation</label><span><?php echo $employee['designation_name']; ?></span></div>
            <div class="detail-item"><label>Joining Date</label><span><?php echo date('M d, Y', strtotime($employee['joining_date'])); ?></span></div>
            <div class="detail-item"><label>Probation End</label><span><?php echo date('M d, Y', strtotime($probation['probation_end'])); ?></span></div>
        </div>
    </div>

    <div id="categoryContainer">
        <?php foreach ($categories as $cat):
            $questions = getQuestionsByCategory($cat['id']);
        ?>
        <div class="appraisal-section">
            <div class="section-header" style="background:#e8f0fe">
                <span><?php echo $cat['category_name']; ?></span>
                <span class="weight-badge">Weight: <?php echo $cat['weight']; ?>% | Avg: <span class="section-avg">-</span></span>
            </div>
            <div class="section-body">
                <table class="appraisal-table">
                    <thead><tr><th style="width:40%">Question</th><th style="width:35%">Rating (1-5)</th><th>Comments</th></tr></thead>
                    <tbody>
                        <?php foreach ($questions as $q):
                            $ans = $answers[$q['id']] ?? null;
                        ?>
                        <tr>
                            <td><?php echo $q['question']; ?></td>
                            <td>
                                <div class="rating-group rating-sm">
                                    <?php for ($r = 5; $r >= 1; $r--): ?>
                                    <input type="radio" name="rating_<?php echo $q['id']; ?>" id="q_<?php echo $q['id']; ?>_<?php echo $r; ?>" value="<?php echo $r; ?>" <?php echo ($ans && $ans['rating'] == $r) ? 'checked' : ''; ?>>
                                    <label for="q_<?php echo $q['id']; ?>_<?php echo $r; ?>"><?php echo $r; ?></label>
                                    <?php endfor; ?>
                                </div>
                            </td>
                            <td><input type="text" name="comment_<?php echo $q['id']; ?>" class="form-control" placeholder="Optional comments..." value="<?php echo htmlspecialchars($ans['comments'] ?? ''); ?>" style="min-width:120px"></td>
                        </tr>
                        <?php endforeach; ?>
                    </tbody>
                </table>
            </div>
        </div>
        <?php endforeach; ?>
    </div>

    <div class="card mb-24">
        <div class="card-header"><h2>📝 Manager Comments</h2></div>
        <div class="card-body">
            <div class="form-group">
                <textarea name="remarks" class="form-control" rows="3" placeholder="Additional remarks..."><?php echo htmlspecialchars($probation['remarks'] ?? ''); ?></textarea>
            </div>
        </div>
    </div>

    <div class="card mb-24">
        <div class="card-header"><h2>📋 Recommendation</h2></div>
        <div class="card-body">
            <div class="form-row" style="grid-template-columns:repeat(4,1fr);gap:16px;margin-bottom:20px">
                <?php
                $recs = ['Confirm' => ['✅ Confirm', 'var(--success)', '#e6f4ea'],
                         'Extend' => ['⏳ Extend Probation', 'var(--warning)', '#fef7e0'],
                         'Transfer' => ['🔄 Transfer', 'var(--primary)', '#e8f0fe'],
                         'Terminate' => ['✕ Terminate', 'var(--danger)', '#fce8e6']];
                foreach ($recs as $val => $info):
                ?>
                <label style="display:flex;align-items:center;gap:8px;padding:16px;border:2px solid <?php echo $probation['recommendation'] == $val ? $info[1] : 'var(--gray-200)'; ?>;border-radius:8px;cursor:pointer;transition:var(--transition);background:<?php echo $probation['recommendation'] == $val ? $info[2] : 'transparent'; ?>">
                    <input type="radio" name="recommendation" value="<?php echo $val; ?>" <?php echo $probation['recommendation'] == $val ? 'checked' : ''; ?>>
                    <div>
                        <div style="font-weight:600;color:<?php echo $info[1]; ?>"><?php echo $info[0]; ?></div>
                    </div>
                </label>
                <?php endforeach; ?>
            </div>
        </div>
    </div>

    <div style="display:flex;justify-content:space-between;align-items:center">
        <a href="view.php?id=<?php echo $id; ?>" class="btn btn-outline">← Cancel</a>
        <button type="submit" class="btn btn-primary btn-lg">💾 Update Appraisal</button>
    </div>
</form>

<?php require_once '../includes/footer.php'; ?>
