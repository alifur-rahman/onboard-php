<?php
require_once '../includes/config.php';
require_once '../includes/functions.php';

header('Content-Type: application/json');

$action = $_POST['action'] ?? '';

switch ($action) {

    case 'create_requisition':
        $job_title = sanitize($_POST['job_title'] ?? '');
        $department_id = (int)($_POST['department_id'] ?? 0);
        $location = sanitize($_POST['location'] ?? '');
        $employment_type = sanitize($_POST['employment_type'] ?? 'Full Time');
        $vacancies = (int)($_POST['vacancies'] ?? 1);
        $min_education = sanitize($_POST['min_education'] ?? '');
        $experience_required = (float)($_POST['experience_required'] ?? 0);
        $application_deadline = sanitize($_POST['application_deadline'] ?? '');
        $salary_min = $_POST['salary_min'] !== '' ? (float)$_POST['salary_min'] : null;
        $salary_max = $_POST['salary_max'] !== '' ? (float)$_POST['salary_max'] : null;
        $currency = sanitize($_POST['currency'] ?? 'USD');
        $job_description = $_POST['job_description'] ?? '';
        $responsibilities = $_POST['responsibilities'] ?? '';
        $benefits = $_POST['benefits'] ?? '';
        $required_skills = $_POST['skills'] ?? '';
        $status = sanitize($_POST['status'] ?? 'Draft');
        $priority = sanitize($_POST['priority'] ?? 'Medium');
        $user_id = getCurrentUserId();

        if (!$job_title || !$department_id) {
            jsonResponse(['success' => false, 'message' => 'Job title and department are required.']);
        }

        $stmt = $pdo->prepare("INSERT INTO recruitment_jobs (job_title, department_id, location, employment_type, vacancies, min_education, experience_required, application_deadline, salary_min, salary_max, currency, job_description, responsibilities, benefits, required_skills, status, priority, created_by) VALUES (?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?)");
        $stmt->execute([$job_title, $department_id, $location, $employment_type, $vacancies, $min_education, $experience_required, $application_deadline ?: null, $salary_min, $salary_max, $currency, $job_description, $responsibilities, $benefits, $required_skills, $status, $priority, $user_id]);

        jsonResponse(['success' => true, 'message' => 'Requisition created successfully.']);
        break;

    default:
        jsonResponse(['success' => false, 'message' => 'Unknown action: ' . $action]);
        break;
}
