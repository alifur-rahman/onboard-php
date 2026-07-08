<?php
$page_title = 'Letter Templates';
$breadcrumb = '<a href="../dashboard.php">Home</a> / Templates';
require_once '../includes/config.php';
require_once '../includes/functions.php';
require_once '../includes/header.php';

$templates = $pdo->query("SELECT * FROM letter_template ORDER BY created_at DESC");
?>

<div class="card">
    <div class="card-header">
        <h2>📋 Letter Templates</h2>
        <a href="create.php" class="btn btn-primary">+ New Template</a>
    </div>
    <div class="card-body" style="padding:0">
        <div class="table-container">
            <table>
                <thead>
                    <tr><th>Template Name</th><th>Module</th><th>Status</th><th>Created</th><th>Action</th></tr>
                </thead>
                <tbody>
                    <?php while ($tpl = $templates->fetch()): ?>
                    <tr>
                        <td><strong><?php echo htmlspecialchars($tpl['template_name']); ?></strong></td>
                        <td><?php echo $tpl['module']; ?></td>
                        <td><span class="badge <?php echo $tpl['status'] == 'Active' ? 'badge-completed' : 'badge-pending'; ?>"><?php echo $tpl['status']; ?></span></td>
                        <td><?php echo date('M d, Y', strtotime($tpl['created_at'])); ?></td>
                        <td>
                            <div class="btn-group">
                                <a href="edit.php?id=<?php echo $tpl['id']; ?>" class="btn btn-sm btn-primary">✏️ Edit</a>
                                <a href="preview.php?id=<?php echo $tpl['id']; ?>" class="btn btn-sm btn-outline">👁 Preview</a>
                                <a href="../actions/save_template.php?action=delete&id=<?php echo $tpl['id']; ?>" class="btn btn-sm btn-danger" onclick="return confirm('Delete this template?')">🗑️</a>
                            </div>
                        </td>
                    </tr>
                    <?php endwhile; ?>
                </tbody>
            </table>
        </div>
    </div>
</div>

<?php require_once '../includes/footer.php'; ?>
