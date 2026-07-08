<?php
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
?>
<!DOCTYPE html>
<html><head><title>Print Confirmation - <?php echo $conf['letter_no']; ?></title>
<link rel="stylesheet" href="../assets/css/style.css">
<style>body{padding:40px}.sidebar,.top-header,.btn,.no-print{display:none!important}.main-content{margin-left:0}.page-content{padding:0}.letter-preview{box-shadow:none;border:none;padding:0}</style>
</head><body>
<div class="letter-preview">
    <div class="letter-header">
        <h2>CONFIRMATION OF EMPLOYMENT</h2>
        <p><?php echo COMPANY_NAME; ?></p>
    </div>
    <div class="letter-no">Ref: <?php echo $conf['letter_no']; ?></div>
    <div class="letter-body"><?php echo nl2br(htmlspecialchars($content)); ?></div>
    <div class="letter-footer">
        <div class="signature-area">
            <div class="sig-line">
                <strong><?php echo getCurrentUserName(); ?></strong><br>
                <span style="font-size:12px;color:var(--gray-500)">HR Manager<br><?php echo COMPANY_NAME; ?></span>
            </div>
        </div>
    </div>
</div>
<script>window.print();</script>
</body></html>
