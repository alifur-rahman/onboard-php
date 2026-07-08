<?php
require_once '../includes/config.php';
require_once '../includes/functions.php';

header('Content-Type: application/json');

$action = $_POST['action'] ?? '';

switch ($action) {

    case 'load_employee':
        $employee_id = (int)($_POST['employee_id'] ?? 0);
        if (!$employee_id) {
            jsonResponse(['success' => false, 'message' => 'Invalid employee ID']);
        }
        $stmt = $pdo->prepare("
            SELECT e.*, d.department_name, des.designation_name,
                   p.probation_end, p.overall_score, p.id as probation_id
            FROM employee_master e
            LEFT JOIN departments d ON e.department_id = d.id
            LEFT JOIN designations des ON e.designation_id = des.id
            LEFT JOIN onboarding_probation p ON p.employee_id = e.id AND p.review_status = 'Completed'
            WHERE e.id = ?
        ");
        $stmt->execute([$employee_id]);
        $emp = $stmt->fetch();

        if ($emp) {
            jsonResponse(['success' => true, 'data' => $emp]);
        }
        jsonResponse(['success' => false, 'message' => 'Employee not found']);
        break;

    case 'load_probation':
        $probation_id = (int)($_POST['probation_id'] ?? 0);
        $prob = getProbation($probation_id);
        if ($prob) {
            jsonResponse(['success' => true, 'data' => $prob]);
        }
        jsonResponse(['success' => false, 'message' => 'Probation record not found']);
        break;

    case 'load_categories':
        $categories = getCategories();
        $data = [];
        foreach ($categories as $cat) {
            $cat['questions'] = getQuestionsByCategory($cat['id']);
            $data[] = $cat;
        }
        jsonResponse(['success' => true, 'data' => $data]);
        break;

    case 'load_templates':
        $templates = getTemplates();
        jsonResponse(['success' => true, 'data' => $templates]);
        break;

    case 'load_template_content':
        $template_id = (int)($_POST['template_id'] ?? 0);
        $tpl = getTemplate($template_id);
        if ($tpl) {
            jsonResponse(['success' => true, 'data' => $tpl]);
        }
        jsonResponse(['success' => false, 'message' => 'Template not found']);
        break;

    case 'calculate_score':
        $probation_id = (int)($_POST['probation_id'] ?? 0);
        $score = calculateOverallScore($probation_id);
        jsonResponse(['success' => true, 'data' => ['score' => $score]]);
        break;

    case 'generate_letter_no':
        $no = generateLetterNo();
        jsonResponse(['success' => true, 'data' => ['letter_no' => $no]]);
        break;

    case 'load_probation_list':
        $status = sanitize($_POST['status'] ?? '');
        $department = sanitize($_POST['department'] ?? '');
        $where = [];
        $params = [];
        if ($status) { $where[] = "p.review_status = ?"; $params[] = $status; }
        $sql = "SELECT p.*, e.employee_code, e.first_name, e.last_name, d.department_name
                FROM onboarding_probation p
                JOIN employee_master e ON p.employee_id = e.id
                LEFT JOIN departments d ON e.department_id = d.id";
        if ($where) $sql .= " WHERE " . implode(" AND ", $where);
        $sql .= " ORDER BY p.probation_end ASC";
        $result = $pdo->prepare($sql);
        $result->execute($params);
        $data = [];
        while ($row = $result->fetch()) {
            $row['days_remaining'] = getDaysRemaining($row['probation_end']);
            $data[] = $row;
        }
        jsonResponse(['success' => true, 'data' => $data]);
        break;

    case 'load_confirmation_list':
        $status = sanitize($_POST['status'] ?? '');
        if ($status) {
            $stmt = $pdo->prepare("
                SELECT c.*, e.employee_code, e.first_name, e.last_name, d.department_name
                FROM onboarding_confirmation c
                JOIN employee_master e ON c.employee_id = e.id
                LEFT JOIN departments d ON e.department_id = d.id
                WHERE c.status = ?
                ORDER BY c.created_at DESC
            ");
            $stmt->execute([$status]);
        } else {
            $stmt = $pdo->query("
                SELECT c.*, e.employee_code, e.first_name, e.last_name, d.department_name
                FROM onboarding_confirmation c
                JOIN employee_master e ON c.employee_id = e.id
                LEFT JOIN departments d ON e.department_id = d.id
                ORDER BY c.created_at DESC
            ");
        }
        $data = [];
        while ($row = $stmt->fetch()) {
            $data[] = $row;
        }
        jsonResponse(['success' => true, 'data' => $data]);
        break;

    case 'load_confirmation_preview':
        $confirmation_id = (int)($_POST['confirmation_id'] ?? 0);
        $conf = getConfirmation($confirmation_id);
        if (!$conf) {
            jsonResponse(['success' => false, 'message' => 'Not found']);
        }
        $employee = getEmployee($conf['employee_id']);
        $data = array_merge($employee, $conf);
        $data['designation'] = $conf['designation'] ?? $employee['designation_name'] ?? '';
        $data['department'] = $conf['department'] ?? $employee['department_name'] ?? '';
        $content = replaceMergeTags($conf['letter_content'] ?? '', $data);
        $html = '<div class="letter-preview" style="box-shadow:none;padding:24px;border:1px solid var(--gray-200)">';
        $html .= '<div class="letter-header"><h2>CONFIRMATION OF EMPLOYMENT</h2><p>' . COMPANY_NAME . '</p></div>';
        $html .= '<div class="letter-no">Ref: ' . $conf['letter_no'] . '</div>';
        $html .= '<div class="letter-body">' . nl2br(htmlspecialchars($content)) . '</div>';
        $html .= '<div class="letter-footer"><div class="signature-area"><div class="sig-line"><strong>' . getCurrentUserName() . '</strong><br>HR Manager</div></div></div>';
        $html .= '</div>';
        jsonResponse(['success' => true, 'data' => $html]);
        break;

    case 'dashboard_stats':
        $stats = [
            'pending' => $pdo->query("SELECT COUNT(*) as c FROM onboarding_probation WHERE review_status='Pending'")->fetch()['c'],
            'completed' => $pdo->query("SELECT COUNT(*) as c FROM onboarding_probation WHERE review_status='Completed'")->fetch()['c'],
            'due_month' => $pdo->query("SELECT COUNT(*) as c FROM onboarding_probation WHERE MONTH(probation_end)=MONTH(CURDATE()) AND YEAR(probation_end)=YEAR(CURDATE())")->fetch()['c'],
            'pending_confirm' => $pdo->query("SELECT COUNT(*) as c FROM onboarding_probation WHERE review_status='Completed' AND recommendation='Confirm' AND NOT EXISTS (SELECT 1 FROM onboarding_confirmation WHERE probation_id=onboarding_probation.id)")->fetch()['c'],
        ];
        jsonResponse(['success' => true, 'data' => $stats]);
        break;

    case 'notification_count':
        $count = $pdo->query("SELECT COUNT(*) as c FROM onboarding_probation WHERE DATEDIFF(probation_end, CURDATE()) <= 30 AND DATEDIFF(probation_end, CURDATE()) >= 0")->fetch()['c'];
        jsonResponse(['success' => true, 'data' => ['count' => $count]]);
        break;

    case 'send_notification':
        $type = sanitize($_POST['type'] ?? '');
        $recipient_id = (int)($_POST['recipient_id'] ?? 0);
        $message = sanitize($_POST['message'] ?? '');
        jsonResponse(['success' => true, 'message' => 'Notification queued (integration pending).']);
        break;

    case 'update_employee_status':
        $employee_id = (int)($_POST['employee_id'] ?? 0);
        $new_status = sanitize($_POST['new_status'] ?? '');
        $reason = sanitize($_POST['reason'] ?? '');

        $emp = getEmployee($employee_id);
        $old_status = $emp['employment_status'];

        $stmt = $pdo->prepare("UPDATE employee_master SET employment_status = ? WHERE id = ?");
        $stmt->execute([$new_status, $employee_id]);
        addStatusHistory($employee_id, $old_status, $new_status, $reason);
        jsonResponse(['success' => true, 'message' => 'Status updated.']);
        break;

    default:
        jsonResponse(['success' => false, 'message' => 'Unknown action: ' . $action]);
        break;
}
