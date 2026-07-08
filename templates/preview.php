<?php
$page_title = 'Preview Template';
require_once '../includes/config.php';
require_once '../includes/functions.php';
require_once '../includes/header.php';

$id = isset($_GET['id']) ? (int)$_GET['id'] : 0;
$template = getTemplate($id);
if (!$template) {
    echo '<div class="alert alert-danger">Template not found.</div>';
    require_once '../includes/footer.php';
    exit;
}

$sample_data = [
    'first_name' => 'John',
    'last_name' => 'Doe',
    'employee_code' => 'EMP-001',
    'joining_date' => 'January 15, 2026',
    'confirmation_date' => date('F d, Y'),
    'effective_date' => date('F d, Y', strtotime('+1 month')),
    'designation' => 'Software Engineer',
    'department' => 'Engineering',
    'salary_revision' => '$65,000 / year',
    'gross_salary' => '55000',
];
$rendered = replaceMergeTags($template['template_html'], $sample_data);
?>

<div class="card">
    <div class="card-header">
        <h2>👁 Preview: <?php echo htmlspecialchars($template['template_name']); ?></h2>
        <a href="edit.php?id=<?php echo $id; ?>" class="btn btn-sm btn-primary">✏️ Edit</a>
    </div>
    <div class="card-body">
        <div class="alert alert-info mb-16">
            <strong>Sample Preview</strong> — Merge tags replaced with sample data. Actual letters use real employee data.
        </div>
        <div class="letter-preview">
            <?php echo nl2br(htmlspecialchars($rendered)); ?>
        </div>
    </div>
</div>

<div class="no-print">
    <a href="list.php" class="btn btn-outline">← Back to Templates</a>
</div>

<?php require_once '../includes/footer.php'; ?>
