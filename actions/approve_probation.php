<?php
require_once '../includes/config.php';
require_once '../includes/functions.php';

$probation_id = (int)($_POST['probation_id'] ?? 0);
$action = sanitize($_POST['action'] ?? '');
$comment = sanitize($_POST['comment'] ?? '');

if (!$probation_id || !$action) {
    header('Location: ../probation/approve.php');
    exit;
}

$probation = getProbation($probation_id);
if (!$probation) {
    header('Location: ../probation/approve.php');
    exit;
}

$user_id = getCurrentUserId();

if ($action == 'Approved') {
    $stmt = $pdo->prepare("UPDATE onboarding_probation SET review_status = 'Completed', approved_by = ?, approved_date = NOW() WHERE id = ?");
    $stmt->execute([$user_id, $probation_id]);
    addApprovalLog('probation', $probation_id, 'Approved', $comment);

    addRecommendationHistory($probation['employee_id'], $probation['review_status'], 'Completed', $probation['recommendation'], $comment, $user_id);
    addStatusHistory($probation['employee_id'], 'Probation', $probation['recommendation'], 'Probation approved via appraisal');

    $_SESSION['success'] = 'Probation appraisal approved successfully.';
} else {
    $stmt = $pdo->prepare("UPDATE onboarding_probation SET review_status = 'Pending' WHERE id = ?");
    $stmt->execute([$probation_id]);
    addApprovalLog('probation', $probation_id, 'Rejected', $comment);
    $_SESSION['error'] = 'Probation appraisal rejected.';
}

header('Location: ../probation/approve.php');
exit;
