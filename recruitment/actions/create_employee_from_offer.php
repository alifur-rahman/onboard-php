<?php
require_once '../../includes/config.php';
require_once '../../includes/functions.php';

$offer_id = (int)($_GET['offer_id'] ?? $_POST['offer_id'] ?? 0);

if (!$offer_id) {
    header('Location: ../offer_letter/list.php');
    exit;
}

$stmt = $pdo->prepare("
    SELECT o.*, c.id as candidate_id, c.first_name, c.last_name, c.email, c.phone,
           c.nid, c.blood_group, c.date_of_birth, c.gender,
           c.present_address, c.permanent_address, c.photo_path,
           c.job_id, j.job_title, j.department_id
    FROM recruitment_offer o
    JOIN recruitment_candidates c ON o.candidate_id = c.id
    LEFT JOIN recruitment_jobs j ON c.job_id = j.id
    WHERE o.id = ? AND o.offer_status = 'Accepted'
");
$stmt->execute([$offer_id]);
$offer = $stmt->fetch();

if (!$offer) {
    $_SESSION['error'] = 'Offer not found or not accepted yet.';
    header('Location: ../offer_letter/list.php');
    exit;
}

$emp_code = 'EMP-' . date('Y') . '-' . str_pad(
    ($pdo->query("SELECT COUNT(*) as c FROM employee_master WHERE YEAR(created_at) = YEAR(CURDATE())")->fetch()['c'] + 1), 6, '0', STR_PAD_LEFT
);

$stmt = $pdo->prepare("INSERT INTO employee_master (
    employee_code, candidate_id, first_name, last_name, email, phone,
    nid, blood_group, date_of_birth, gender,
    present_address, permanent_address, photo_path,
    department_id, designation_id, reporting_manager_id,
    joining_date, gross_salary, employment_status, employee_type, created_by
) VALUES (?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, 'Probation', 'Permanent', ?)");

$user_id = getCurrentUserId();
$joining = $offer['joining_date'];
$dept_id = $offer['department_id'];
$desig_id = $offer['designation_id'];
$salary = $offer['offered_salary'];
$reporting = $offer['reporting_manager_id'];
$candidate_id = $offer['candidate_id'];
$nid = $offer['nid'];
$blood = $offer['blood_group'];
$dob = $offer['date_of_birth'];
$gender = $offer['gender'];
$present = $offer['present_address'];
$permanent = $offer['permanent_address'];
$photo = $offer['photo_path'];

if ($stmt->execute([
    $emp_code, $candidate_id,
    $offer['first_name'], $offer['last_name'],
    $offer['email'], $offer['phone'],
    $nid, $blood, $dob, $gender,
    $present, $permanent, $photo,
    $dept_id, $desig_id, $reporting,
    $joining, $salary, $user_id
])) {
    $employee_id = $pdo->lastInsertId();

    $stmt3 = $pdo->prepare("UPDATE recruitment_candidates SET status = 'Joined' WHERE id = ?");
    $stmt3->execute([$candidate_id]);

    $probation_months = $offer['probation_months'] ?: PROBATION_DEFAULT_MONTHS;
    $stmt2 = $pdo->prepare("INSERT INTO onboarding_probation (employee_id, joining_date, probation_month, probation_end, created_by) VALUES (?, ?, ?, DATE_ADD(?, INTERVAL ? MONTH), ?)");
    $stmt2->execute([$employee_id, $joining, $probation_months, $joining, $probation_months, $user_id]);

    addStatusHistory($employee_id, NULL, 'Probation', 'Employee created from accepted offer #' . $offer_id);

    $_SESSION['success'] = "Employee created successfully! Code: $emp_code. Probation record auto-generated.";
} else {
    $_SESSION['error'] = 'Failed to create employee.';
}

header('Location: ../../employee_master/list.php');
exit;
