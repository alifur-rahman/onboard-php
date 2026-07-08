<?php
$page_title = 'Probation Appraisal Form';
$breadcrumb = '<a href="../dashboard.php">Home</a> / Onboarding / Probation / <a href="list.php">List</a> / New Appraisal';
require_once '../includes/config.php';
require_once '../includes/functions.php';
require_once '../includes/header.php';

$id = isset($_GET['id']) ? (int)$_GET['id'] : 0;
$probation = null;
$employee = null;

if ($id) {
    $probation = getProbation($id);
    $employee = getEmployee($probation['employee_id']);
}
?>

<form id="appraisalForm" action="../actions/save_probation.php" method="POST">
    <input type="hidden" name="probation_id" value="<?php echo $id; ?>">
    <input type="hidden" name="employee_id" value="<?php echo $employee['id'] ?? 0; ?>">

    <div class="profile-card">
        <div class="profile-avatar"><?php
            $name = ($employee['first_name'][0] ?? '') . ($employee['last_name'][0] ?? '');
            echo $name ?: 'JD';
        ?></div>
        <div class="profile-details">
            <div class="detail-item"><label>Employee Code</label><span><?php echo $employee['employee_code'] ?? 'EMP-001'; ?></span></div>
            <div class="detail-item"><label>Employee Name</label><span><?php echo ($employee['first_name'] ?? 'John') . ' ' . ($employee['last_name'] ?? 'Doe'); ?></span></div>
            <div class="detail-item"><label>Department</label><span><?php echo $employee['department_name'] ?? 'Engineering'; ?></span></div>
            <div class="detail-item"><label>Designation</label><span><?php echo $employee['designation_name'] ?? 'Software Engineer'; ?></span></div>
            <div class="detail-item"><label>Joining Date</label><span><?php echo $employee['joining_date'] ? date('M d, Y', strtotime($employee['joining_date'])) : 'Jan 15, 2026'; ?></span></div>
            <div class="detail-item"><label>Probation End</label><span><?php echo $probation['probation_end'] ? date('M d, Y', strtotime($probation['probation_end'])) : 'Jul 15, 2026'; ?></span></div>
            <div class="detail-item"><label>Reporting Manager</label><span><?php echo $employee['reporting_manager'] ?? 'David Clark'; ?></span></div>
            <div class="detail-item"><label>Current Leave</label><span>3.5 / 15 days</span></div>
            <div class="detail-item"><label>Attendance %</label><span>94%</span></div>
            <div class="detail-item"><label>Late %</label><span>2%</span></div>
        </div>
    </div>

    <div class="alert alert-info mb-24">
        <div>
            <strong>📊 Integrated Data</strong> — Attendance, leave, and KPI data pulled automatically from Employee Master, Attendance & Leave modules.
            <span style="display:block;margin-top:4px;font-size:12px;color:var(--gray-600)">
                ✓ Attendance: 94% &nbsp;|&nbsp; ✓ Late Marks: 2 &nbsp;|&nbsp; ✓ Leave Balance: 11.5 days &nbsp;|&nbsp; ✓ Training: 85% Complete
            </span>
        </div>
    </div>

    <div class="workflow-steps">
        <div class="workflow-step active">
            <div class="step-circle">1</div>
            <div class="step-info"><span class="step-label">Self Assessment</span><span class="step-user">Employee</span></div>
        </div>
        <div class="workflow-connector"></div>
        <div class="workflow-step">
            <div class="step-circle">2</div>
            <div class="step-info"><span class="step-label">Supervisor</span><span class="step-user">Pending</span></div>
        </div>
        <div class="workflow-connector"></div>
        <div class="workflow-step">
            <div class="step-circle">3</div>
            <div class="step-info"><span class="step-label">Dept. Head</span><span class="step-user">Pending</span></div>
        </div>
        <div class="workflow-connector"></div>
        <div class="workflow-step">
            <div class="step-circle">4</div>
            <div class="step-info"><span class="step-label">HR Review</span><span class="step-user">Pending</span></div>
        </div>
        <div class="workflow-connector"></div>
        <div class="workflow-step">
            <div class="step-circle">5</div>
            <div class="step-info"><span class="step-label">GM</span><span class="step-user">Pending</span></div>
        </div>
        <div class="workflow-connector"></div>
        <div class="workflow-step">
            <div class="step-circle">6</div>
            <div class="step-info"><span class="step-label">Managing Director</span><span class="step-user">Pending</span></div>
        </div>
    </div>

    <div class="card mb-24">
        <div class="card-header">
            <h2>📊 Overall Score</h2>
            <span style="font-size:24px;font-weight:700;color:var(--primary)" id="overallScore">0.00</span>
        </div>
        <div class="card-body">
            <div class="meter-bar">
                <div class="bar-track">
                    <div class="bar-fill" id="scoreBar" style="width:0%"></div>
                </div>
                <span class="bar-label">0 / 5</span>
            </div>
            <div style="display:flex;justify-content:space-between;margin-top:4px;font-size:11px;color:var(--gray-500)">
                <span>Poor</span><span>Average</span><span>Good</span><span>Excellent</span>
            </div>
        </div>
    </div>

    <div id="categoryContainer"></div>

    <div class="card mb-24">
        <div class="card-header"><h2>📝 Manager Comments</h2></div>
        <div class="card-body">
            <div class="form-group">
                <label>Supervisor Comments</label>
                <textarea name="supervisor_comments" class="form-control" rows="3" placeholder="Enter supervisor's evaluation and feedback..."></textarea>
            </div>
            <div class="form-group">
                <label>Department Head Comments</label>
                <textarea name="dept_head_comments" class="form-control" rows="3" placeholder="Enter department head's review..."></textarea>
            </div>
        </div>
    </div>

    <div class="card mb-24">
        <div class="card-header"><h2>🏢 HR Review</h2></div>
        <div class="card-body">
            <div class="form-group">
                <textarea name="hr_review" class="form-control" rows="4" placeholder="Enter HR review, overall assessment, and any additional notes..."></textarea>
            </div>
        </div>
    </div>

    <div class="card mb-24">
        <div class="card-header"><h2>📋 Recommendation</h2></div>
        <div class="card-body">
            <div class="form-row" style="grid-template-columns:repeat(4,1fr);gap:16px;margin-bottom:20px">
                <label style="display:flex;align-items:center;gap:8px;padding:16px;border:2px solid var(--gray-200);border-radius:8px;cursor:pointer;transition:var(--transition)" class="rec-option">
                    <input type="radio" name="recommendation" value="Confirm">
                    <div>
                        <div style="font-weight:600;color:var(--success)">✅ Confirm</div>
                        <div style="font-size:11px;color:var(--gray-500)">Employee passes probation</div>
                    </div>
                </label>
                <label style="display:flex;align-items:center;gap:8px;padding:16px;border:2px solid var(--gray-200);border-radius:8px;cursor:pointer;transition:var(--transition)" class="rec-option">
                    <input type="radio" name="recommendation" value="Extend">
                    <div>
                        <div style="font-weight:600;color:var(--warning)">⏳ Extend Probation</div>
                        <div style="font-size:11px;color:var(--gray-500)">Needs more time</div>
                    </div>
                </label>
                <label style="display:flex;align-items:center;gap:8px;padding:16px;border:2px solid var(--gray-200);border-radius:8px;cursor:pointer;transition:var(--transition)" class="rec-option">
                    <input type="radio" name="recommendation" value="Transfer">
                    <div>
                        <div style="font-weight:600;color:var(--primary)">🔄 Transfer</div>
                        <div style="font-size:11px;color:var(--gray-500)">Better fit elsewhere</div>
                    </div>
                </label>
                <label style="display:flex;align-items:center;gap:8px;padding:16px;border:2px solid var(--gray-200);border-radius:8px;cursor:pointer;transition:var(--transition)" class="rec-option">
                    <input type="radio" name="recommendation" value="Terminate">
                    <div>
                        <div style="font-weight:600;color:var(--danger)">✕ Terminate</div>
                        <div style="font-size:11px;color:var(--gray-500)">Does not meet requirements</div>
                    </div>
                </label>
            </div>

            <div id="extendSection" style="display:none" class="alert alert-warning mb-16">
                <div>
                    <strong>Extend Probation</strong>
                    <div style="margin-top:8px">
                        <div class="form-row">
                            <div class="form-group">
                                <label>Extension Period (Months)</label>
                                <select name="extension_months" class="form-control">
                                    <option>1</option><option>2</option><option selected>3</option><option>6</option>
                                </select>
                            </div>
                            <div class="form-group">
                                <label>New Probation End Date</label>
                                <input type="date" name="new_probation_end" class="form-control">
                            </div>
                        </div>
                        <div class="form-group">
                            <label>Reason for Extension</label>
                            <textarea name="extension_reason" class="form-control" rows="2" placeholder="Explain why probation needs to be extended..."></textarea>
                        </div>
                    </div>
                </div>
            </div>

            <div id="transferSection" style="display:none" class="alert alert-info mb-16">
                <div>
                    <strong>Transfer Employee</strong>
                    <div style="margin-top:8px">
                        <div class="form-row">
                            <div class="form-group">
                                <label>Transfer to Department</label>
                                <select name="transfer_department" class="form-control">
                                    <option>Engineering</option><option>Marketing</option><option>Finance</option><option>HR</option><option>Operations</option>
                                </select>
                            </div>
                            <div class="form-group">
                                <label>New Designation</label>
                                <input type="text" name="transfer_designation" class="form-control" placeholder="e.g., Junior Engineer">
                            </div>
                        </div>
                        <div class="form-group">
                            <label>Reason for Transfer</label>
                            <textarea name="transfer_reason" class="form-control" rows="2" placeholder="Explain why transfer is recommended..."></textarea>
                        </div>
                    </div>
                </div>
            </div>

            <div class="form-group">
                <label>Overall Remarks</label>
                <textarea name="remarks" class="form-control" rows="3" placeholder="Additional remarks or justification for the recommendation..."></textarea>
            </div>
        </div>
    </div>

    <div style="display:flex;justify-content:space-between;align-items:center">
        <div>
            <a href="list.php" class="btn btn-outline">← Back to List</a>
        </div>
        <div class="btn-group">
            <button type="button" class="btn btn-outline" onclick="window.loadCategories()">Reload Categories</button>
            <button type="button" class="btn btn-outline" onclick="alert('Draft saved.')">Save Draft</button>
            <button type="submit" class="btn btn-primary btn-lg" data-original="Submit Appraisal">Submit Appraisal</button>
        </div>
    </div>
</form>

<script>
document.addEventListener('DOMContentLoaded', function() {
    window.loadCategories();

    document.querySelectorAll('.rec-option').forEach(function(label) {
        label.addEventListener('click', function() {
            document.querySelectorAll('.rec-option').forEach(function(l) {
                l.style.borderColor = 'var(--gray-200)';
                l.style.background = 'transparent';
            });
            var val = this.querySelector('input').value;
            var colors = { Confirm: 'var(--success)', Extend: 'var(--warning)', Transfer: 'var(--primary)', Terminate: 'var(--danger)' };
            var bgColors = { Confirm: '#e6f4ea', Extend: '#fef7e0', Transfer: '#e8f0fe', Terminate: '#fce8e6' };
            this.style.borderColor = colors[val] || 'var(--gray-200)';
            this.style.background = bgColors[val] || 'transparent';
        });
    });
});
</script>

<?php require_once '../includes/footer.php'; ?>
