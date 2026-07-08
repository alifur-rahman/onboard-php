<?php
require_once '../includes/config.php';
require_once '../includes/functions.php';

$action = $_POST['action'] ?? 'save_draft';
$confirmation_id = (int)($_POST['confirmation_id'] ?? 0);
$employee_id = (int)($_POST['employee_id'] ?? 0);
$probation_id = (int)($_POST['probation_id'] ?? 0);

$letter_no = sanitize($_POST['letter_no'] ?? generateLetterNo());
$confirmation_date = sanitize($_POST['confirmation_date'] ?? date('Y-m-d'));
$effective_date = sanitize($_POST['effective_date'] ?? date('Y-m-d', strtotime('+1 month')));
$salary_revision = sanitize($_POST['salary_revision'] ?? '');
$designation = sanitize($_POST['designation'] ?? '');
$department = sanitize($_POST['department'] ?? '');
$letter_content = sanitize($_POST['letter_content'] ?? '');
$template_id = (int)($_POST['template_id'] ?? 0);
$user_id = getCurrentUserId();

if (!$employee_id) {
    header('Location: ../confirmation/generate.php');
    exit;
}

$employee = getEmployee($employee_id);
$data = array_merge($employee, [
    'confirmation_date' => $confirmation_date,
    'effective_date' => $effective_date,
    'salary_revision' => $salary_revision,
    'designation' => $designation ?: ($employee['designation_name'] ?? ''),
    'department' => $department ?: ($employee['department_name'] ?? ''),
    'letter_no' => $letter_no,
]);
$rendered_content = replaceMergeTags($letter_content, $data);

if ($confirmation_id) {
    $stmt = $pdo->prepare("UPDATE onboarding_confirmation SET letter_no = ?, confirmation_date = ?, effective_date = ?, salary_revision = ?, designation = ?, department = ?, letter_content = ?, letter_template_id = ? WHERE id = ?");
    $stmt->execute([$letter_no, $confirmation_date, $effective_date, $salary_revision, $designation, $department, $rendered_content, $template_id, $confirmation_id]);
} else {
    $stmt = $pdo->prepare("INSERT INTO onboarding_confirmation (employee_id, probation_id, letter_no, confirmation_date, effective_date, salary_revision, designation, department, letter_content, letter_template_id, status, generated_by) VALUES (?, ?, ?, ?, ?, ?, ?, ?, ?, ?, 'Draft', ?)");
    $stmt->execute([$employee_id, $probation_id, $letter_no, $confirmation_date, $effective_date, $salary_revision, $designation, $department, $rendered_content, $template_id, $user_id]);
    $confirmation_id = $pdo->lastInsertId();
}

if ($action == 'generate') {
    $stmt = $pdo->prepare("UPDATE onboarding_confirmation SET status = 'Generated', generated_by = ?, generated_at = NOW() WHERE id = ?");
    $stmt->execute([$user_id, $confirmation_id]);
    $stmt = $pdo->prepare("UPDATE employee_master SET employment_status = 'Confirmed' WHERE id = ?");
    $stmt->execute([$employee_id]);
    addStatusHistory($employee_id, 'Probation', 'Confirmed', 'Confirmation letter generated');
    addApprovalLog('confirmation', $confirmation_id, 'Generated', 'Confirmation letter generated');
    $_SESSION['success'] = 'Confirmation letter generated successfully! Employee status updated to Confirmed.';
} else {
    $_SESSION['success'] = 'Draft saved successfully.';
}

header('Location: ../confirmation/list.php');
exit;
