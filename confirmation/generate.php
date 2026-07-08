<?php
$page_title = 'Generate Confirmation Letter';
$breadcrumb = '<a href="../dashboard.php">Home</a> / Onboarding / Confirmation / Generate Letter';
require_once '../includes/config.php';
require_once '../includes/functions.php';
require_once '../includes/header.php';

$employee_id = isset($_GET['employee_id']) ? (int)$_GET['employee_id'] : 0;
$probation_id = isset($_GET['probation_id']) ? (int)$_GET['probation_id'] : 0;
$conf_id = isset($_GET['id']) ? (int)$_GET['id'] : 0;

$employee = null;
$probation = null;
$confirmation = null;
$templates = getTemplates();

if ($conf_id) {
    $confirmation = getConfirmation($conf_id);
    $employee = getEmployee($confirmation['employee_id']);
    $probation = getProbation($confirmation['probation_id']);
} elseif ($employee_id) {
    $employee = getEmployee($employee_id);
    $probation = getProbationByEmployee($employee_id);
}
?>

<div class="alert alert-info mb-24">
    <div>
        <strong>🤖 Auto-Fill Enabled</strong> — All fields below are automatically populated from Employee Master, Probation Appraisal, and HR records.
        No manual typing required. Values can be adjusted if necessary.
    </div>
</div>

<form id="confirmationForm" action="../actions/generate_confirmation.php" method="POST">
    <input type="hidden" name="confirmation_id" value="<?php echo $conf_id; ?>">
    <input type="hidden" name="employee_id" value="<?php echo $employee['id'] ?? 0; ?>">
    <input type="hidden" name="probation_id" value="<?php echo $probation['id'] ?? 0; ?>">

    <div class="card mb-24">
        <div class="card-header">
            <h2>👤 Select Employee</h2>
        </div>
        <div class="card-body">
            <div class="form-row">
                <div class="form-group">
                    <label>Employee <span class="required">*</span></label>
                    <select class="form-control" name="employee_id" id="employeeSelect" onchange="loadEmployeeData(this.value)">
                        <option value="">-- Select Employee --</option>
                        <?php
                        $emps = $pdo->query("
                            SELECT e.id, e.employee_code, e.first_name, e.last_name, d.department_name, p.overall_score
                            FROM employee_master e
                            LEFT JOIN departments d ON e.department_id = d.id
                            LEFT JOIN onboarding_probation p ON p.employee_id = e.id AND p.review_status='Completed'
                            WHERE e.employment_status='Probation'
                            ORDER BY e.first_name
                        ");
                        while ($emp = $emps->fetch()):
                            $selected = ($employee && $employee['id'] == $emp['id']) ? 'selected' : '';
                        ?>
                        <option value="<?php echo $emp['id']; ?>" <?php echo $selected; ?>>
                            <?php echo $emp['first_name'] . ' ' . $emp['last_name']; ?> (<?php echo $emp['employee_code']; ?>) - <?php echo $emp['department_name'] ?? 'N/A'; ?> - Score: <?php echo $emp['overall_score'] ?? 'N/A'; ?>
                        </option>
                        <?php endwhile; ?>
                    </select>
                </div>
                <div class="form-group">
                    <label>Letter Template <span class="required">*</span></label>
                    <select class="form-control" name="template_id" id="templateSelect" onchange="loadTemplateContent(this.value)">
                        <option value="">-- Select Template --</option>
                        <?php foreach ($templates as $tpl): ?>
                        <option value="<?php echo $tpl['id']; ?>" data-content="<?php echo htmlspecialchars($tpl['template_html']); ?>"><?php echo $tpl['template_name']; ?></option>
                        <?php endforeach; ?>
                    </select>
                </div>
            </div>
        </div>
    </div>

    <div class="card mb-24">
        <div class="card-header">
            <h2>📋 Employee Details (Auto-Filled)</h2>
            <span class="badge badge-completed">Read from Master</span>
        </div>
        <div class="card-body">
            <div class="form-row-4">
                <div class="form-group">
                    <label>Employee Name</label>
                    <input type="text" class="form-control" id="displayName" value="<?php echo ($employee['first_name'] ?? '') . ' ' . ($employee['last_name'] ?? ''); ?>" readonly>
                </div>
                <div class="form-group">
                    <label>Employee Code</label>
                    <input type="text" class="form-control" id="displayCode" value="<?php echo $employee['employee_code'] ?? ''; ?>" readonly>
                </div>
                <div class="form-group">
                    <label>Joining Date</label>
                    <input type="text" class="form-control" id="displayJoin" value="<?php echo $employee['joining_date'] ? date('M d, Y', strtotime($employee['joining_date'])) : ''; ?>" readonly>
                </div>
                <div class="form-group">
                    <label>Department</label>
                    <input type="text" class="form-control" id="displayDept" value="<?php echo $employee['department_name'] ?? ''; ?>" readonly>
                </div>
                <div class="form-group">
                    <label>Designation</label>
                    <input type="text" class="form-control" id="displayDesig" value="<?php echo $employee['designation_name'] ?? ''; ?>" readonly>
                </div>
                <div class="form-group">
                    <label>Current Salary</label>
                    <input type="text" class="form-control" id="displaySalary" value="<?php echo $employee['gross_salary'] ? CURRENCY_SYMBOL . number_format($employee['gross_salary'], 2) . ' / year' : ''; ?>" readonly>
                </div>
                <div class="form-group">
                    <label>Probation End</label>
                    <input type="text" class="form-control" id="displayProbEnd" value="<?php echo $probation['probation_end'] ? date('M d, Y', strtotime($probation['probation_end'])) : ''; ?>" readonly>
                </div>
                <div class="form-group">
                    <label>Overall Score</label>
                    <input type="text" class="form-control" id="displayScore" value="<?php echo $probation['overall_score'] ? $probation['overall_score'] . ' / 5.0' : ''; ?>" readonly style="color:var(--success);font-weight:600">
                </div>
            </div>
        </div>
    </div>

    <div class="card mb-24">
        <div class="card-header">
            <h2>📅 Confirmation Details</h2>
        </div>
        <div class="card-body">
            <div class="form-row-4">
                <div class="form-group">
                    <label>Letter Number <span class="required">*</span></label>
                    <input type="text" class="form-control" name="letter_no" id="letterNo" value="<?php echo $confirmation['letter_no'] ?? generateLetterNo(); ?>" readonly style="font-family:monospace;font-weight:600">
                </div>
                <div class="form-group">
                    <label>Confirmation Date</label>
                    <input type="date" class="form-control" name="confirmation_date" value="<?php echo $confirmation['confirmation_date'] ?? date('Y-m-d'); ?>">
                </div>
                <div class="form-group">
                    <label>Effective Date</label>
                    <input type="date" class="form-control" name="effective_date" value="<?php echo $confirmation['effective_date'] ?? date('Y-m-d', strtotime('+1 month')); ?>">
                </div>
                <div class="form-group">
                    <label>Revised Salary</label>
                    <input type="text" class="form-control" name="salary_revision" value="<?php echo $confirmation['salary_revision'] ?? ($employee['gross_salary'] ? CURRENCY_SYMBOL . number_format($employee['gross_salary'] * 1.1, 2) . ' / year' : ''); ?>">
                </div>
            </div>
            <div class="form-row">
                <div class="form-group">
                    <label>Revised Designation (if changed)</label>
                    <input type="text" class="form-control" name="designation" value="<?php echo $confirmation['designation'] ?? $employee['designation_name'] ?? ''; ?>">
                </div>
                <div class="form-group">
                    <label>Revised Department (if changed)</label>
                    <input type="text" class="form-control" name="department" value="<?php echo $confirmation['department'] ?? $employee['department_name'] ?? ''; ?>">
                </div>
            </div>
        </div>
    </div>

    <div class="card mb-24">
        <div class="card-header">
            <h2>📝 Letter Template</h2>
            <div class="btn-group">
                <button type="button" class="btn btn-sm btn-primary" id="previewLetterBtn">👁 Preview</button>
                <button type="button" class="btn btn-sm btn-outline" id="editLetterBtn" style="display:none">✏️ Edit</button>
            </div>
        </div>
        <div class="card-body">
            <div class="merge-tags">
                <span class="merge-tag">{{EMP_NAME}}</span>
                <span class="merge-tag">{{EMP_CODE}}</span>
                <span class="merge-tag">{{JOIN_DATE}}</span>
                <span class="merge-tag">{{CONFIRM_DATE}}</span>
                <span class="merge-tag">{{EFF_DATE}}</span>
                <span class="merge-tag">{{DESIGNATION}}</span>
                <span class="merge-tag">{{DEPARTMENT}}</span>
                <span class="merge-tag">{{SALARY}}</span>
                <span class="merge-tag">{{COMPANY}}</span>
                <span class="merge-tag">{{HR_NAME}}</span>
            </div>
            <textarea class="template-editor" name="letter_content" id="templateEditor"><?php echo $confirmation['letter_content'] ?? "Date: {{CONFIRM_DATE}}\n\nDear {{EMP_NAME}},\n\nSub: Confirmation of Employment\n\nCongratulations!\n\nBased on your performance during the probation period, we are pleased to confirm your employment with {{COMPANY}}.\n\nYour confirmation details:\n\nEmployee Code: {{EMP_CODE}}\nDesignation: {{DESIGNATION}}\nDepartment: {{DEPARTMENT}}\nJoining Date: {{JOIN_DATE}}\nConfirmation Date: {{CONFIRM_DATE}}\nEffective Date: {{EFF_DATE}}\nRevised Salary: {{SALARY}}\n\nWe appreciate your contributions and look forward to your continued growth.\n\nBest Regards,\n\n{{HR_NAME}}\nHuman Resources Manager\n{{COMPANY}}"; ?></textarea>
            <div id="letterPreviewArea" style="display:none;padding:24px;background:var(--gray-50);border-radius:6px;min-height:300px;line-height:1.8;font-size:14px"></div>
        </div>
    </div>

    <div class="card mb-24">
        <div class="card-header"><h2>✅ Approval Workflow Status</h2></div>
        <div class="card-body">
            <div class="workflow-steps">
                <div class="workflow-step completed">
                    <div class="step-circle">✓</div>
                    <div class="step-info"><span class="step-label">HR</span><span class="step-date">Today</span></div>
                </div>
                <div class="workflow-connector completed"></div>
                <div class="workflow-step active">
                    <div class="step-circle">3</div>
                    <div class="step-info"><span class="step-label">Dept. Head</span><span class="step-user">Pending</span></div>
                </div>
                <div class="workflow-connector"></div>
                <div class="workflow-step">
                    <div class="step-circle">4</div>
                    <div class="step-info"><span class="step-label">CEO</span><span class="step-user">Pending</span></div>
                </div>
                <div class="workflow-connector"></div>
                <div class="workflow-step">
                    <div class="step-circle">5</div>
                    <div class="step-info"><span class="step-label">Generate</span><span class="step-user">Pending</span></div>
                </div>
                <div class="workflow-connector"></div>
                <div class="workflow-step">
                    <div class="step-circle">6</div>
                    <div class="step-info"><span class="step-label">Email</span><span class="step-user">Pending</span></div>
                </div>
            </div>
        </div>
    </div>

    <div class="card mb-24">
        <div class="card-header"><h2>🚀 Actions</h2></div>
        <div class="card-body">
            <div style="display:flex;flex-wrap:wrap;gap:12px">
                <button type="submit" name="action" value="generate" class="btn btn-primary btn-lg">⚡ Generate Letter</button>
                <button type="submit" name="action" value="save_draft" class="btn btn-outline btn-lg">💾 Save Draft</button>
            </div>
        </div>
    </div>

    <div class="card">
        <div class="card-header"><h2>🔄 Integration Summary</h2></div>
        <div class="card-body">
            <div style="display:grid;grid-template-columns:repeat(auto-fit,minmax(200px,1fr));gap:12px">
                <div style="padding:12px;border:1px solid var(--gray-200);border-radius:6px">
                    <div style="font-size:11px;color:var(--gray-500)">EMPLOYEE MASTER</div>
                    <div style="font-weight:500;color:var(--success)">✓ Status → Confirmed</div>
                </div>
                <div style="padding:12px;border:1px solid var(--gray-200);border-radius:6px">
                    <div style="font-size:11px;color:var(--gray-500)">PAYROLL</div>
                    <div style="font-weight:500;color:var(--success)">✓ Benefits Activated</div>
                </div>
                <div style="padding:12px;border:1px solid var(--gray-200);border-radius:6px">
                    <div style="font-size:11px;color:var(--gray-500)">ATTENDANCE</div>
                    <div style="font-weight:500;color:var(--success)">✓ Leave Policy Updated</div>
                </div>
                <div style="padding:12px;border:1px solid var(--gray-200);border-radius:6px">
                    <div style="font-size:11px;color:var(--gray-500)">NOTIFICATIONS</div>
                    <div style="font-weight:500;color:var(--success)">✓ All Parties Notified</div>
                </div>
                <div style="padding:12px;border:1px solid var(--gray-200);border-radius:6px">
                    <div style="font-size:11px;color:var(--gray-500)">AUDIT LOG</div>
                    <div style="font-weight:500;color:var(--success)">✓ Lifecycle Recorded</div>
                </div>
                <div style="padding:12px;border:1px solid var(--gray-200);border-radius:6px">
                    <div style="font-size:11px;color:var(--gray-500)">EMPLOYEE PORTAL</div>
                    <div style="font-weight:500;color:var(--success)">✓ Letter Published</div>
                </div>
            </div>
        </div>
    </div>

    <div style="display:flex;justify-content:space-between;align-items:center;margin-top:24px">
        <a href="list.php" class="btn btn-outline">← Back to List</a>
    </div>
</form>

<script>
document.addEventListener('DOMContentLoaded', function() {
    var letterNoField = document.getElementById('letterNo');
    if (letterNoField && !letterNoField.value) {
        generateLetterNumber(function(data) {
            letterNoField.value = data.letter_no;
        });
    }
});

function loadEmployeeData(employeeId) {
    if (!employeeId) return;
    var xhr = new XMLHttpRequest();
    xhr.open('POST', '../actions/ajax_handler.php', true);
    xhr.setRequestHeader('Content-Type', 'application/x-www-form-urlencoded');
    xhr.onreadystatechange = function() {
        if (xhr.readyState === 4 && xhr.status === 200) {
            try {
                var res = JSON.parse(xhr.responseText);
                if (res.success && res.data) {
                    var d = res.data;
                    document.getElementById('displayName').value = d.first_name + ' ' + d.last_name;
                    document.getElementById('displayCode').value = d.employee_code;
                    document.getElementById('displayJoin').value = d.joining_date ? new Date(d.joining_date).toLocaleDateString('en-US', {year:'numeric',month:'short',day:'numeric'}) : '';
                    document.getElementById('displayDept').value = d.department_name;
                    document.getElementById('displayDesig').value = d.designation_name;
                    document.getElementById('displaySalary').value = d.gross_salary ? '$' + parseFloat(d.gross_salary).toLocaleString('en-US', {minimumFractionDigits:2}) + ' / year' : '';
                    document.getElementById('displayProbEnd').value = d.probation_end ? new Date(d.probation_end).toLocaleDateString('en-US', {year:'numeric',month:'short',day:'numeric'}) : '';
                    document.getElementById('displayScore').value = d.overall_score ? d.overall_score + ' / 5.0' : '';
                }
            } catch(e) {}
        }
    };
    xhr.send('action=load_employee&employee_id=' + employeeId);
}

function loadTemplateContent(templateId) {
    if (!templateId) return;
    var xhr = new XMLHttpRequest();
    xhr.open('POST', '../actions/ajax_handler.php', true);
    xhr.setRequestHeader('Content-Type', 'application/x-www-form-urlencoded');
    xhr.onreadystatechange = function() {
        if (xhr.readyState === 4 && xhr.status === 200) {
            try {
                var res = JSON.parse(xhr.responseText);
                if (res.success && res.data) {
                    document.getElementById('templateEditor').value = res.data.template_html;
                    updateLetterPreview();
                }
            } catch(e) {}
        }
    };
    xhr.send('action=load_template_content&template_id=' + templateId);
}
</script>

<?php require_once '../includes/footer.php'; ?>
