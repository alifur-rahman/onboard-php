<?php
$page_title = 'Preview Confirmation Letter';
require_once '../includes/config.php';
require_once '../includes/functions.php';

$id = isset($_GET['id']) ? (int)$_GET['id'] : 0;
if (!$id) { die('Invalid ID'); }

$conf = getConfirmation($id);
$employee = getEmployee($conf['employee_id']);
$template = getTemplate($conf['letter_template_id']);

$data = array_merge($employee, $conf);
$data['designation'] = $conf['designation'] ?? $employee['designation_name'] ?? '';
$data['department'] = $conf['department'] ?? $employee['department_name'] ?? '';
$content = replaceMergeTags($conf['letter_content'] ?? ($template['template_html'] ?? ''), $data);

require_once '../includes/header.php';
?>

<div class="letter-preview">
    <div class="letter-header">
        <h2>CONFIRMATION OF EMPLOYMENT</h2>
        <p><?php echo COMPANY_NAME; ?></p>
    </div>
    <div class="letter-no">Ref: <?php echo $conf['letter_no']; ?></div>
    <div class="letter-body">
        <?php echo nl2br(htmlspecialchars($content)); ?>
    </div>
    <div class="letter-footer">
        <div class="signature-area">
            <div class="sig-line">
                <strong><?php echo getCurrentUserName(); ?></strong><br>
                <span style="font-size:12px;color:var(--gray-500)">HR Manager<br><?php echo COMPANY_NAME; ?></span>
            </div>
        </div>
    </div>
</div>

<div style="text-align:center;margin-top:24px" class="no-print">
    <button class="btn btn-primary" onclick="window.print()">🖨️ Print</button>
    <a href="download.php?id=<?php echo $id; ?>" class="btn btn-success">📄 Download PDF</a>
    <a href="list.php" class="btn btn-outline">← Back</a>
</div>

<?php require_once '../includes/footer.php'; ?>
