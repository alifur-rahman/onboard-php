<?php
require_once 'config.php';

function sanitize($input) {
    return trim($input);
}

function getEmployee($id) {
    global $pdo;
    $sql = "SELECT e.*, d.department_name, des.designation_name,
            CONCAT(r.first_name, ' ', r.last_name) as reporting_manager
            FROM employee_master e
            LEFT JOIN departments d ON e.department_id = d.id
            LEFT JOIN designations des ON e.designation_id = des.id
            LEFT JOIN employee_master r ON e.reporting_manager_id = r.id
            WHERE e.id = ?";
    $stmt = $pdo->prepare($sql);
    $stmt->execute([$id]);
    return $stmt->fetch();
}

function getProbation($id) {
    global $pdo;
    $sql = "SELECT p.*, e.employee_code, e.first_name, e.last_name,
            e.department_id, e.designation_id, e.joining_date,
            e.photo_path, e.reporting_manager_id
            FROM onboarding_probation p
            JOIN employee_master e ON p.employee_id = e.id
            WHERE p.id = ?";
    $stmt = $pdo->prepare($sql);
    $stmt->execute([$id]);
    return $stmt->fetch();
}

function getProbationByEmployee($employee_id) {
    global $pdo;
    $sql = "SELECT * FROM onboarding_probation WHERE employee_id = ? ORDER BY id DESC LIMIT 1";
    $stmt = $pdo->prepare($sql);
    $stmt->execute([$employee_id]);
    return $stmt->fetch();
}

function getCategories() {
    global $pdo;
    $result = $pdo->query("SELECT * FROM onboarding_appraisal_category WHERE active = 1 ORDER BY sort_order");
    return $result->fetchAll();
}

function getQuestionsByCategory($category_id) {
    global $pdo;
    $stmt = $pdo->prepare("SELECT * FROM onboarding_appraisal_question WHERE category_id = ? AND active = 1 ORDER BY sort_order");
    $stmt->execute([$category_id]);
    return $stmt->fetchAll();
}

function getAnswers($probation_id) {
    global $pdo;
    $stmt = $pdo->prepare("SELECT * FROM onboarding_appraisal_answer WHERE probation_id = ?");
    $stmt->execute([$probation_id]);
    $answers = [];
    while ($row = $stmt->fetch()) {
        $answers[$row['question_id']] = $row;
    }
    return $answers;
}

function calculateOverallScore($probation_id) {
    $categories = getCategories();
    $answers = getAnswers($probation_id);
    $totalWeighted = 0;
    $totalWeight = 0;

    foreach ($categories as $cat) {
        $questions = getQuestionsByCategory($cat['id']);
        $sum = 0;
        $count = 0;
        foreach ($questions as $q) {
            if (isset($answers[$q['id']])) {
                $sum += $answers[$q['id']]['rating'];
                $count++;
            }
        }
        if ($count > 0) {
            $avg = $sum / $count;
            $weight = $cat['weight'] / 100;
            $totalWeighted += $avg * $weight;
            $totalWeight += $weight;
        }
    }

    return $totalWeight > 0 ? round($totalWeighted / $totalWeight, 2) : 0;
}

function getConfirmation($id) {
    global $pdo;
    $sql = "SELECT c.*, e.employee_code, e.first_name, e.last_name,
            e.department_id, e.designation_id, e.joining_date, e.gross_salary
            FROM onboarding_confirmation c
            JOIN employee_master e ON c.employee_id = e.id
            WHERE c.id = ?";
    $stmt = $pdo->prepare($sql);
    $stmt->execute([$id]);
    return $stmt->fetch();
}

function getLettersCount() {
    global $pdo;
    $year = date('Y');
    $stmt = $pdo->prepare("SELECT COUNT(*) as cnt FROM onboarding_confirmation WHERE letter_no LIKE ?");
    $stmt->execute(["CONF/{$year}/%"]);
    $row = $stmt->fetch();
    return $row['cnt'] ?? 0;
}

function generateLetterNo() {
    $year = date('Y');
    $count = getLettersCount() + 1;
    return 'CONF/' . $year . '/' . str_pad($count, 6, '0', STR_PAD_LEFT);
}

function getTemplates() {
    global $pdo;
    $result = $pdo->query("SELECT * FROM letter_template WHERE status = 'Active'");
    return $result->fetchAll();
}

function getTemplate($id) {
    global $pdo;
    $stmt = $pdo->prepare("SELECT * FROM letter_template WHERE id = ?");
    $stmt->execute([$id]);
    return $stmt->fetch();
}

function replaceMergeTags($template, $data) {
    $replacements = [
        '{{EMP_NAME}}' => $data['first_name'] . ' ' . $data['last_name'],
        '{{EMP_CODE}}' => $data['employee_code'] ?? '',
        '{{JOIN_DATE}}' => $data['joining_date'] ?? '',
        '{{CONFIRM_DATE}}' => $data['confirmation_date'] ?? '',
        '{{EFF_DATE}}' => $data['effective_date'] ?? '',
        '{{DESIGNATION}}' => $data['designation'] ?? '',
        '{{DEPARTMENT}}' => $data['department'] ?? '',
        '{{SALARY}}' => $data['salary_revision'] ?? $data['gross_salary'] ?? '',
        '{{COMPANY}}' => COMPANY_NAME,
        '{{HR_NAME}}' => getCurrentUserName(),
    ];
    return str_replace(array_keys($replacements), array_values($replacements), $template);
}

function addApprovalLog($module_type, $module_id, $action, $comment = '') {
    global $pdo;
    $ip = $_SERVER['REMOTE_ADDR'] ?? '0.0.0.0';
    $stmt = $pdo->prepare("INSERT INTO onboarding_approval_log (module_type, module_id, action, comment, user_id, user_ip) VALUES (?, ?, ?, ?, ?, ?)");
    $userId = getCurrentUserId();
    $stmt->execute([$module_type, $module_id, $action, $comment, $userId, $ip]);
    return true;
}

function addStatusHistory($employee_id, $old_status, $new_status, $reason = '') {
    global $pdo;
    $stmt = $pdo->prepare("INSERT INTO employee_status_history (employee_id, old_status, new_status, changed_by, change_reason) VALUES (?, ?, ?, ?, ?)");
    $userId = getCurrentUserId();
    $stmt->execute([$employee_id, $old_status, $new_status, $userId, $reason]);
    return true;
}

function addRecommendationHistory($employee_id, $old_status, $new_status, $recommendation, $remarks, $approved_by) {
    global $pdo;
    $stmt = $pdo->prepare("INSERT INTO onboarding_recommendation_history (employee_id, old_status, new_status, recommendation, remarks, approved_by, approved_date) VALUES (?, ?, ?, ?, ?, ?, NOW())");
    $stmt->execute([$employee_id, $old_status, $new_status, $recommendation, $remarks, $approved_by]);
    return true;
}

function jsonResponse($data, $status_code = 200) {
    http_response_code($status_code);
    header('Content-Type: application/json');
    echo json_encode($data);
    exit;
}

function getDaysRemaining($date) {
    $now = new DateTime();
    $target = new DateTime($date);
    $diff = $now->diff($target);
    return (int)$diff->format('%r%a');
}

function getStatusColor($days) {
    if ($days <= 0) return 'red';
    if ($days <= 15) return 'red';
    if ($days <= 30) return 'yellow';
    return 'green';
}

function getBadgeClass($status) {
    $map = [
        'Pending' => 'badge-pending',
        'In Progress' => 'badge-in-progress',
        'Completed' => 'badge-completed',
        'Confirm' => 'badge-confirm',
        'Extend' => 'badge-extend',
        'Terminate' => 'badge-terminate',
        'Transfer' => 'badge-transfer',
        'Draft' => 'badge-pending',
        'Generated' => 'badge-completed',
        'Sent' => 'badge-in-progress',
        'Acknowledged' => 'badge-completed',
        'Approved' => 'badge-completed',
        'Overdue' => 'badge-terminate',
    ];
    return $map[$status] ?? 'badge-pending';
}
