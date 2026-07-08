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

$html = '<!DOCTYPE html><html><head><meta charset="utf-8"><title>Confirmation Letter - ' . $conf['letter_no'] . '</title>';
$html .= '<style>body{font-family:serif;padding:40px;line-height:1.8}.letter-header{text-align:center;margin-bottom:32px;border-bottom:2px solid #000}.signature-area{margin-top:48px}.sig-line{border-top:1px solid #000;padding-top:8px;width:250px}</style>';
$html .= '</head><body>';
$html .= '<div class="letter-header"><h1>CONFIRMATION OF EMPLOYMENT</h1><p>' . COMPANY_NAME . '</p></div>';
$html .= '<p style="text-align:right">Ref: ' . $conf['letter_no'] . '</p>';
$html .= '<div>' . nl2br(htmlspecialchars($content)) . '</div>';
$html .= '<div class="signature-area"><div class="sig-line"><strong>' . getCurrentUserName() . '</strong><br>HR Manager<br>' . COMPANY_NAME . '</div></div>';
$html .= '</body></html>';

header('Content-Type: text/html; charset=utf-8');
header('Content-Disposition: attachment; filename="confirmation_' . $conf['letter_no'] . '.html"');
echo $html;
