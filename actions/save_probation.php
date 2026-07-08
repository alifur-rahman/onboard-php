<?php
require_once '../includes/config.php';
require_once '../includes/functions.php';

$action = $_POST['action'] ?? 'submit';
$probation_id = (int)($_POST['probation_id'] ?? 0);
$employee_id = (int)($_POST['employee_id'] ?? 0);

if ($action == 'update' || $action == 'submit') {
    $recommendation = sanitize($_POST['recommendation'] ?? '');
    $remarks = sanitize($_POST['remarks'] ?? '');
    $user_id = getCurrentUserId();

    if ($probation_id) {
        $stmt = $pdo->prepare("UPDATE onboarding_probation SET recommendation = ?, remarks = ?, review_status = 'Completed', overall_score = ? WHERE id = ?");
        $score = calculateOverallScore($probation_id);
        $stmt->execute([$recommendation, $remarks, $score, $probation_id]);

        addApprovalLog('probation', $probation_id, 'Submitted', 'Appraisal submitted');

        $prob = getProbation($probation_id);
        addRecommendationHistory($prob['employee_id'], 'Probation', $recommendation, $recommendation, $remarks, $user_id);
    } elseif ($employee_id) {
        $stmt = $pdo->prepare("INSERT INTO onboarding_probation (employee_id, joining_date, probation_month, probation_end, review_status, recommendation, remarks, created_by) VALUES (?, ?, 6, DATE_ADD(?, INTERVAL 6 MONTH), 'Completed', ?, ?, ?)");
        $emp = getEmployee($employee_id);
        $joining = $emp['joining_date'];
        $stmt->execute([$employee_id, $joining, $joining, $recommendation, $remarks, $user_id]);
        $probation_id = $pdo->lastInsertId();

        addApprovalLog('probation', $probation_id, 'Created', 'New appraisal created');
    }

    $ratings = [];
    foreach ($_POST as $key => $value) {
        if (strpos($key, 'rating_') === 0) {
            $question_id = (int)str_replace('rating_', '', $key);
            $rating = (int)$value;
            $comment_key = 'comment_' . $question_id;
            $comment = sanitize($_POST[$comment_key] ?? '');

            if ($probation_id && $question_id) {
                $existing = $pdo->prepare("SELECT id FROM onboarding_appraisal_answer WHERE probation_id = ? AND question_id = ?");
                $existing->execute([$probation_id, $question_id]);
                if ($existing->rowCount() > 0) {
                    $stmt = $pdo->prepare("UPDATE onboarding_appraisal_answer SET rating = ?, comments = ? WHERE probation_id = ? AND question_id = ?");
                    $stmt->execute([$rating, $comment, $probation_id, $question_id]);
                } else {
                    $stmt = $pdo->prepare("INSERT INTO onboarding_appraisal_answer (probation_id, question_id, rating, comments) VALUES (?, ?, ?, ?)");
                    $stmt->execute([$probation_id, $question_id, $rating, $comment]);
                }
            }
        }
    }

    $final_score = calculateOverallScore($probation_id);
    $stmt = $pdo->prepare("UPDATE onboarding_probation SET overall_score = ? WHERE id = ?");
    $stmt->execute([$final_score, $probation_id]);

    $_SESSION['success'] = 'Appraisal saved successfully!';
    header('Location: ../probation/view.php?id=' . $probation_id);
    exit;
}

header('Location: ../probation/list.php');
exit;
