<?php
$page_title = 'Print Probation Appraisal';
require_once '../includes/config.php';
require_once '../includes/functions.php';

$id = isset($_GET['id']) ? (int)$_GET['id'] : 0;
if (!$id) { die('Invalid ID'); }

$probation = getProbation($id);
$employee = getEmployee($probation['employee_id']);
$categories = getCategories();
$answers = getAnswers($id);
$score = calculateOverallScore($id);
?>
<!DOCTYPE html>
<html><head><title>Probation Appraisal - <?php echo $employee['first_name'] . ' ' . $employee['last_name']; ?></title>
<link rel="stylesheet" href="../assets/css/style.css">
<style>body{padding:40px;font-size:13px}.sidebar,.top-header,.btn,.no-print{display:none!important}.main-content{margin-left:0}.page-content{padding:0}.appraisal-section{break-inside:avoid}</style>
</head><body>
<h2 style="text-align:center;margin-bottom:24px">Probation Appraisal Report</h2>
<table style="width:100%;margin-bottom:24px">
    <tr><td><strong>Employee:</strong> <?php echo $employee['first_name'] . ' ' . $employee['last_name']; ?> (<?php echo $employee['employee_code']; ?>)</td>
        <td><strong>Department:</strong> <?php echo $employee['department_name'] ?? '-'; ?></td></tr>
    <tr><td><strong>Joining:</strong> <?php echo $employee['joining_date'] ? date('M d, Y', strtotime($employee['joining_date'])) : '-'; ?></td>
        <td><strong>Probation End:</strong> <?php echo $probation['probation_end'] ? date('M d, Y', strtotime($probation['probation_end'])) : '-'; ?></td></tr>
    <tr><td><strong>Score:</strong> <?php echo $score; ?> / 5</td>
        <td><strong>Recommendation:</strong> <?php echo $probation['recommendation'] ?? 'Pending'; ?></td></tr>
</table>

<?php foreach ($categories as $cat):
    $questions = getQuestionsByCategory($cat['id']);
?>
<div class="appraisal-section" style="margin-bottom:16px;border:1px solid #ddd;border-radius:4px;overflow:hidden">
    <div style="padding:8px 12px;background:#f5f5f5;font-weight:600"><?php echo $cat['category_name']; ?> (Weight: <?php echo $cat['weight']; ?>%)</div>
    <table style="width:100%">
        <thead><tr><th style="padding:6px 12px;text-align:left;font-size:11px">Question</th><th style="padding:6px 12px;text-align:center;font-size:11px">Rating</th><th style="padding:6px 12px;text-align:left;font-size:11px">Comments</th></tr></thead>
        <tbody>
            <?php foreach ($questions as $q):
                $ans = $answers[$q['id']] ?? null;
            ?>
            <tr><td style="padding:6px 12px"><?php echo $q['question']; ?></td>
                <td style="padding:6px 12px;text-align:center"><?php echo $ans ? $ans['rating'] : '-'; ?></td>
                <td style="padding:6px 12px"><?php echo htmlspecialchars($ans['comments'] ?? ''); ?></td></tr>
            <?php endforeach; ?>
        </tbody>
    </table>
</div>
<?php endforeach; ?>

<div style="margin-top:24px;padding:12px;border-top:1px solid #ddd">
    <strong>Remarks:</strong><br><?php echo nl2br(htmlspecialchars($probation['remarks'] ?? 'N/A')); ?>
</div>
<div style="margin-top:24px;text-align:right">
    <p>Generated on: <?php echo date('M d, Y H:i'); ?></p>
</div>
<script>window.print();</script>
</body></html>
