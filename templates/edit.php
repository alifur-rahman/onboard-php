<?php
$page_title = 'Edit Letter Template';
$breadcrumb = '<a href="../dashboard.php">Home</a> / Templates / <a href="list.php">List</a> / Edit';
require_once '../includes/config.php';
require_once '../includes/functions.php';
require_once '../includes/header.php';

$id = isset($_GET['id']) ? (int)$_GET['id'] : 0;
$template = getTemplate($id);
if (!$template) {
    echo '<div class="alert alert-danger">Template not found.</div>';
    require_once '../includes/footer.php';
    exit;
}
?>

<div class="card">
    <div class="card-header">
        <h2>✏️ Edit Template</h2>
    </div>
    <div class="card-body">
        <form action="../actions/save_template.php" method="POST">
            <input type="hidden" name="action" value="update">
            <input type="hidden" name="id" value="<?php echo $id; ?>">

            <div class="form-row">
                <div class="form-group">
                    <label>Template Name <span class="required">*</span></label>
                    <input type="text" name="template_name" class="form-control" value="<?php echo htmlspecialchars($template['template_name']); ?>" required>
                </div>
                <div class="form-group">
                    <label>Module</label>
                    <select name="module" class="form-control">
                        <option value="confirmation" <?php echo $template['module'] == 'confirmation' ? 'selected' : ''; ?>>Confirmation</option>
                        <option value="offer" <?php echo $template['module'] == 'offer' ? 'selected' : ''; ?>>Offer Letter</option>
                        <option value="probation" <?php echo $template['module'] == 'probation' ? 'selected' : ''; ?>>Probation</option>
                    </select>
                </div>
                <div class="form-group">
                    <label>Status</label>
                    <select name="status" class="form-control">
                        <option value="Active" <?php echo $template['status'] == 'Active' ? 'selected' : ''; ?>>Active</option>
                        <option value="Inactive" <?php echo $template['status'] == 'Inactive' ? 'selected' : ''; ?>>Inactive</option>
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
                <textarea name="template_html" class="template-editor" rows="15" required><?php echo htmlspecialchars($template['template_html']); ?></textarea>
            </div>

            <div class="btn-group">
                <button type="submit" class="btn btn-primary btn-lg">💾 Update Template</button>
                <a href="list.php" class="btn btn-outline">Cancel</a>
            </div>
        </form>
    </div>
</div>

<?php require_once '../includes/footer.php'; ?>
