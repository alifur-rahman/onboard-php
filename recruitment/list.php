<?php
$page_title = 'Recruitment Pipeline';
$breadcrumb = '<a href="../dashboard.php">Home</a> / Recruitment / Pipeline';
require_once '../includes/config.php';
require_once '../includes/functions.php';
require_once '../includes/header.php';

$open_positions = $pdo->query("SELECT COUNT(*) as c FROM recruitment_jobs WHERE status IN ('Draft','Active')")->fetch()['c'];
$applications = $pdo->query("SELECT COUNT(*) as c FROM recruitment_candidates WHERE status='Applied'")->fetch()['c'];
$interviews = $pdo->query("SELECT COUNT(*) as c FROM recruitment_candidates WHERE status='Interview'")->fetch()['c'];
$offers = $pdo->query("SELECT COUNT(*) as c FROM recruitment_candidates WHERE status='Selected'")->fetch()['c'];

$jobs = $pdo->query("SELECT j.*, d.department_name FROM recruitment_jobs j LEFT JOIN departments d ON j.department_id = d.id ORDER BY j.created_at DESC");
?>

<div class="stats-grid">
    <div class="stat-card"><div class="stat-icon blue">📋</div><div class="stat-info"><h3><?php echo $open_positions; ?></h3><p>Open Positions</p></div></div>
    <div class="stat-card"><div class="stat-icon green">📥</div><div class="stat-info"><h3><?php echo $applications; ?></h3><p>Applications</p></div></div>
    <div class="stat-card"><div class="stat-icon yellow">🤝</div><div class="stat-info"><h3><?php echo $interviews; ?></h3><p>Interviews Scheduled</p></div></div>
    <div class="stat-card"><div class="stat-icon red">✅</div><div class="stat-info"><h3><?php echo $offers; ?></h3><p>Offers Sent</p></div></div>
</div>

<div style="display:grid;grid-template-columns:repeat(4,1fr);gap:16px;margin-bottom:24px">
    <?php
    $statuses = [
        'Applied' => ['📥 New Applications', '#e8f0fe'],
        'Interview' => ['🤝 Interview', '#fef7e0'],
        'Selected' => ['✅ Selected', '#e6f4ea'],
        'Rejected' => ['❌ Rejected', '#fce8e6']
    ];
    foreach ($statuses as $status => $info):
        $candidates = $pdo->query("SELECT c.*, j.job_title FROM recruitment_candidates c LEFT JOIN recruitment_jobs j ON c.job_id = j.id WHERE c.status='$status' ORDER BY c.applied_at DESC LIMIT 5");
    ?>
    <div style="background:#fff;border-radius:8px;box-shadow:var(--shadow);overflow:hidden">
        <div style="padding:12px 16px;background:<?php echo $info[1]; ?>;font-weight:600;font-size:13px"><?php echo $info[0]; ?> (<?php echo $candidates->rowCount(); ?>)</div>
        <div style="padding:12px">
            <?php while ($c = $candidates->fetch()): ?>
            <div style="padding:10px 12px;background:var(--gray-50);border-radius:6px;margin-bottom:8px;cursor:pointer">
                <div style="font-weight:500;font-size:13px"><?php echo $c['first_name'] . ' ' . $c['last_name']; ?></div>
                <div style="font-size:11px;color:var(--gray-500)"><?php echo $c['job_title'] ?? 'N/A'; ?> | <?php echo date('M d', strtotime($c['applied_at'])); ?></div>
            </div>
            <?php endwhile; ?>
        </div>
    </div>
    <?php endforeach; ?>
</div>

<div class="card">
    <div class="card-header">
        <h2>Open Positions</h2>
        <div class="btn-group">
            <button class="btn btn-primary btn-sm" onclick="openModal('createRequisitionModal')">+ New Requisition</button>
        </div>
    </div>
    <div class="card-body" style="padding:0">
        <div class="table-container">
            <table>
                <thead><tr><th>Position</th><th>Department</th><th>Headcount</th><th>Filled</th><th>Status</th><th>Priority</th><th>Action</th></tr></thead>
                <tbody>
                    <?php while ($job = $jobs->fetch()): ?>
                    <tr>
                        <td><strong><?php echo $job['job_title']; ?></strong></td>
                        <td><?php echo $job['department_name'] ?? 'Dept #' . $job['department_id']; ?></td>
                        <td><?php echo $job['vacancies']; ?></td>
                        <td><?php echo $job['filled']; ?></td>
                        <td><span class="badge badge-<?php echo $job['status'] == 'Active' ? 'in-progress' : 'pending'; ?>"><?php echo $job['status']; ?></span></td>
                        <td><span class="badge badge-<?php echo $job['priority'] == 'High' ? 'terminate' : ($job['priority'] == 'Medium' ? 'extend' : 'pending'); ?>"><?php echo $job['priority']; ?></span></td>
                        <td>
                            <button class="btn btn-sm btn-primary" onclick="openPositionDetail('<?php echo addslashes($job['job_title']); ?>','<?php echo addslashes($job['department_name'] ?? ''); ?>',<?php echo $job['vacancies']; ?>,<?php echo $job['filled']; ?>,'<?php echo $job['status']; ?>','<?php echo $job['priority']; ?>')">View</button>
                            <?php if ($job['filled'] < $job['vacancies'] && $job['status'] == 'Active'): ?>
                                <button class="btn btn-sm btn-success" onclick="alert('Create offer for best candidate.')">Offer</button>
                            <?php endif; ?>
                        </td>
                    </tr>
                    <?php endwhile; ?>
                </tbody>
            </table>
        </div>
    </div>
</div>

<!-- CREATE NEW JOB REQUISITION MODAL -->
<div class="modal-overlay" id="createRequisitionModal" onclick="if(event.target===this)closeModal('createRequisitionModal')">
    <div class="modal modal-requisition">
        <div class="modal-header">
            <h3>Create New Job Requisition</h3>
            <button class="modal-close" onclick="closeModal('createRequisitionModal')">&times;</button>
        </div>
        <div class="modal-body">
            <form id="requisitionForm">
                <!-- SECTION 1: Job Details -->
                <div class="requisition-section">
                    <div class="section-title">
                        <span class="section-step">1</span>
                        Job Details
                    </div>
                    <div class="form-row-2">
                        <div class="form-group">
                            <label>Job Title <span class="required">*</span></label>
                            <input type="text" class="form-control" name="job_title" placeholder="Enter job title" required>
                        </div>
                        <div class="form-group">
                            <label>Department <span class="required">*</span></label>
                            <div class="searchable-select" data-name="department_id">
                                <div class="ss-control" tabindex="0">
                                    <span class="ss-placeholder">Select department</span>
                                    <span class="ss-arrow">&#9660;</span>
                                </div>
                                <div class="ss-dropdown">
                                    <div class="ss-search">
                                        <input type="text" placeholder="Search departments...">
                                    </div>
                                    <div class="ss-options">
                                        <?php
                                        $depts = $pdo->query("SELECT id, department_name FROM departments WHERE status=1 ORDER BY department_name");
                                        while ($d = $depts->fetch()):
                                        ?>
                                        <div class="ss-option" data-value="<?php echo $d['id']; ?>"><?php echo $d['department_name']; ?></div>
                                        <?php endwhile; ?>
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>
                    <div class="form-row-2">
                        <div class="form-group">
                            <label>Location <span class="required">*</span></label>
                            <input type="text" class="form-control" name="location" placeholder="Enter location" required>
                        </div>
                        <div class="form-group">
                            <label>Employment Type <span class="required">*</span></label>
                            <select class="form-control" name="employment_type" required>
                                <option value="">Select type</option>
                                <option value="Full Time">Full Time</option>
                                <option value="Part Time">Part Time</option>
                                <option value="Contract">Contract</option>
                                <option value="Internship">Internship</option>
                                <option value="Temporary">Temporary</option>
                            </select>
                        </div>
                    </div>
                    <div class="form-row-2">
                        <div class="form-group">
                            <label>Minimum Education <span class="required">*</span></label>
                            <select class="form-control" name="min_education" required>
                                <option value="">Select education</option>
                                <option value="SSC">SSC</option>
                                <option value="HSC">HSC</option>
                                <option value="Diploma">Diploma</option>
                                <option value="Bachelor">Bachelor</option>
                                <option value="Master">Master</option>
                                <option value="PhD">PhD</option>
                            </select>
                        </div>
                        <div class="form-group">
                            <label>Number of Vacancies <span class="required">*</span></label>
                            <input type="number" class="form-control" name="vacancies" placeholder="Enter count" min="1" value="1" required>
                        </div>
                    </div>
                </div>

                <!-- SECTION 2: Qualifications -->
                <div class="requisition-section">
                    <div class="section-title">
                        <span class="section-step">2</span>
                        Qualifications
                    </div>
                    <div class="form-row-2">
                        <div class="form-group">
                            <label>Years of Experience <span class="required">*</span></label>
                            <input type="number" class="form-control" name="experience_required" placeholder="Enter years of experience" min="0" step="0.5" required>
                        </div>
                        <div class="form-group">
                            <label>Application Deadline <span class="required">*</span></label>
                            <div class="date-input-wrapper">
                                <input type="date" class="form-control" name="application_deadline" required>
                                <span class="date-icon">&#128197;</span>
                            </div>
                        </div>
                    </div>
                    <div class="form-group">
                        <label>Required Skills <span class="required">*</span></label>
                        <div class="tag-input-wrapper" id="skillsTagInput">
                            <div class="tags-container" style="display:inline-flex;flex-wrap:wrap;gap:6px;align-items:center"></div>
                            <input type="text" class="tag-input" placeholder="Type a skill and press Enter or comma">
                        </div>
                        <div style="font-size:11px;color:var(--gray-500);margin-top:4px">e.g., PHP, Laravel, MySQL, JavaScript, Vue.js</div>
                    </div>
                </div>

                <!-- SECTION 3: Additional Information -->
                <div class="requisition-section">
                    <div class="section-title">
                        <span class="section-step">3</span>
                        Additional Information
                    </div>
                    <div class="form-group">
                        <label>Job Description <span class="required">*</span></label>
                        <textarea class="form-control textarea-full-lg" name="job_description" placeholder="Provide a detailed description of the role" required></textarea>
                    </div>
                    <div class="form-group">
                        <label>Responsibilities <span class="required">*</span></label>
                        <textarea class="form-control textarea-full" name="responsibilities" placeholder="List the key responsibilities for this role" required></textarea>
                    </div>
                    <div class="form-group">
                        <label>Benefits</label>
                        <textarea class="form-control textarea-full" name="benefits" placeholder="Describe the benefits offered with this position"></textarea>
                    </div>
                    <div class="form-row-3">
                        <div class="form-group">
                            <label>Salary Range (Min)</label>
                            <input type="number" class="form-control" name="salary_min" placeholder="Min" min="0">
                        </div>
                        <div class="form-group">
                            <label>Salary Range (Max)</label>
                            <input type="number" class="form-control" name="salary_max" placeholder="Max" min="0">
                        </div>
                        <div class="form-group">
                            <label>Currency</label>
                            <select class="form-control" name="currency">
                                <option value="USD">USD ($)</option>
                                <option value="EUR">EUR (&euro;)</option>
                                <option value="GBP">GBP (&pound;)</option>
                                <option value="INR">INR (&#8377;)</option>
                                <option value="AED">AED (&#1583;.&#1573;)</option>
                            </select>
                        </div>
                    </div>
                    <div class="form-row-3" style="margin-top:16px">
                        <div class="form-group">
                            <label>Priority</label>
                            <select class="form-control" name="priority">
                                <option value="Low">Low</option>
                                <option value="Medium" selected>Medium</option>
                                <option value="High">High</option>
                            </select>
                        </div>
                        <div class="form-group">
                            <label>Status</label>
                            <select class="form-control" name="status">
                                <option value="Draft">Draft</option>
                                <option value="Active" selected>Active</option>
                                <option value="On Hold">On Hold</option>
                            </select>
                        </div>
                    </div>
                </div>
            </form>
        </div>
        <div class="modal-footer">
            <button type="button" class="btn btn-outline" onclick="closeModal('createRequisitionModal')">Cancel</button>
            <button type="button" class="btn btn-primary btn-lg" onclick="ajaxSubmitRequisition()">&#10003; Create Requisition</button>
        </div>
    </div>
</div>

<!-- POSITION DETAIL MODAL -->
<div class="modal-overlay" id="positionDetailModal" onclick="if(event.target===this)closeModal('positionDetailModal')">
    <div class="modal modal-lg">
        <div class="modal-header">
            <h3>Position Details</h3>
            <button class="modal-close" onclick="closeModal('positionDetailModal')">&times;</button>
        </div>
        <div class="modal-body">
            <div class="profile-card" style="margin-bottom:20px">
                <div class="profile-avatar" id="posAvatar" style="font-size:28px">SD</div>
                <div class="profile-details">
                    <div class="detail-item"><label>Position</label><span id="posTitle">-</span></div>
                    <div class="detail-item"><label>Department</label><span id="posDept">-</span></div>
                    <div class="detail-item"><label>Headcount</label><span id="posHeadcount">-</span></div>
                    <div class="detail-item"><label>Filled</label><span id="posFilled">-</span></div>
                    <div class="detail-item"><label>Vacancies</label><span id="posVacancies">-</span></div>
                    <div class="detail-item"><label>Status</label><span id="posStatus">-</span></div>
                    <div class="detail-item"><label>Priority</label><span id="posPriority">-</span></div>
                </div>
            </div>
            <div class="card">
                <div class="card-header"><h2>Requisition Timeline</h2></div>
                <div class="card-body">
                    <div class="timeline">
                        <div class="timeline-item">
                            <div class="tl-time">Created</div>
                            <div class="tl-title">Requisition Created</div>
                            <div class="tl-desc">Position approved by department head</div>
                        </div>
                        <div class="timeline-item">
                            <div class="tl-time">Active</div>
                            <div class="tl-title">Posted on Portals</div>
                            <div class="tl-desc">LinkedIn, Indeed, Company Career Page</div>
                        </div>
                        <div class="timeline-item">
                            <div class="tl-time">Hiring</div>
                            <div class="tl-title">Applications Received</div>
                            <div class="tl-desc">Candidates being reviewed</div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
        <div class="modal-footer">
            <button class="btn btn-outline" onclick="closeModal('positionDetailModal')">Close</button>
        </div>
    </div>
</div>

<style>
.modal-overlay.open .modal-requisition {
    max-height: 90vh;
}
.modal-overlay.open .modal-requisition .modal-body {
    overflow-y: auto;
    flex: 1;
    min-height: 0;
}
</style>

<script>
function openModal(id) {
    document.getElementById(id).classList.add('open');
}

function closeModal(id) {
    document.getElementById(id).classList.remove('open');
}

window.ajaxSubmitRequisition = function() {
    var form = document.getElementById('requisitionForm');
    if (!form) return;

    var requiredFields = form.querySelectorAll('[required]');
    var valid = true;
    requiredFields.forEach(function(f) {
        if (!f.value || f.value.trim() === '') {
            f.style.borderColor = 'var(--danger)';
            valid = false;
            f.addEventListener('input', function() { this.style.borderColor = ''; }, { once: true });
        }
    });

    var deptSelect = form.querySelector('.searchable-select');
    if (!deptSelect.dataset.value) {
        deptSelect.querySelector('.ss-control').style.borderColor = 'var(--danger)';
        valid = false;
    }

    if (!valid) {
        alert('Please fill in all required fields.');
        return;
    }

    var skills = [];
    form.querySelectorAll('#skillsTagInput .tag').forEach(function(t) {
        skills.push(t.textContent.replace(/×/g, '').trim());
    });

    var submitBtn = form.closest('.modal-requisition').querySelector('.btn-primary');
    submitBtn.disabled = true;
    submitBtn.innerHTML = 'Processing...';

    var data = new FormData(form);
    data.append('action', 'create_requisition');
    data.append('department_id', deptSelect.dataset.value);
    data.append('skills', JSON.stringify(skills));

    var xhr = new XMLHttpRequest();
    xhr.open('POST', 'ajax_handler.php', true);
    xhr.onreadystatechange = function() {
        if (xhr.readyState === 4) {
            submitBtn.disabled = false;
            submitBtn.innerHTML = '&#10003; Create Requisition';
            try {
                var res = JSON.parse(xhr.responseText);
                if (res.success) {
                    closeModal('createRequisitionModal');
                    window.location.reload();
                } else {
                    alert('Error: ' + (res.message || 'Unknown error'));
                }
            } catch(e) {
                alert('Server error occurred');
            }
        }
    };
    xhr.send(data);
};
</script>

<?php require_once '../includes/footer.php'; ?>