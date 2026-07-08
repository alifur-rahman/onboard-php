<?php
$page_title = 'Create Letter Template';
$breadcrumb = '<a href="../dashboard.php">Home</a> / Templates / <a href="list.php">List</a> / Create';
require_once '../includes/config.php';
require_once '../includes/functions.php';
require_once '../includes/header.php';
?>

<div class="card">
    <div class="card-header">
        <h2>📝 Create New Template</h2>
    </div>
    <div class="card-body">
        <form action="../actions/save_template.php" method="POST">
            <input type="hidden" name="action" value="create">

            <div class="form-row">
                <div class="form-group">
                    <label>Template Name <span class="required">*</span></label>
                    <input type="text" name="template_name" class="form-control" placeholder="e.g., Standard Confirmation Letter" required>
                </div>
                <div class="form-group">
                    <label>Module</label>
                    <select name="module" class="form-control">
                        <option value="confirmation">Confirmation</option>
                        <option value="offer">Offer Letter</option>
                        <option value="probation">Probation</option>
                    </select>
                </div>
                <div class="form-group">
                    <label>Status</label>
                    <select name="status" class="form-control">
                        <option value="Active">Active</option>
                        <option value="Inactive">Inactive</option>
                    </select>
                </div>
            </div>

            <div class="form-group">
                <label>Merge Tags</label>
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
            </div>

            <div class="form-group">
                <label>Template HTML <span class="required">*</span></label>
                <div style="display:flex;gap:8px;margin-bottom:8px">
                    <button type="button" class="btn btn-sm btn-primary" id="previewBtn">👁 Preview</button>
                    <button type="button" class="btn btn-sm btn-outline" id="editBtn" style="display:none">✏️ Edit</button>
                </div>
                <textarea name="template_html" class="template-editor" id="templateEditor" rows="15" required>Dear {{EMP_NAME}},

Sub: Confirmation of Employment

Congratulations!

Based on your performance during the probation period, we are pleased to confirm your employment with {{COMPANY}}.

Employee Code: {{EMP_CODE}}
Designation: {{DESIGNATION}}
Department: {{DEPARTMENT}}
Confirmation Date: {{CONFIRM_DATE}}
Effective Date: {{EFF_DATE}}

We appreciate your contributions.

Best Regards,
{{HR_NAME}}
{{COMPANY}}</textarea>
                <div id="previewArea" style="display:none;padding:24px;background:var(--gray-50);border-radius:6px;min-height:300px;line-height:1.8;font-size:14px"></div>
            </div>

            <div class="btn-group">
                <button type="submit" class="btn btn-primary btn-lg">💾 Save Template</button>
                <a href="list.php" class="btn btn-outline">Cancel</a>
            </div>
        </form>
    </div>
</div>

<?php require_once '../includes/footer.php'; ?>
