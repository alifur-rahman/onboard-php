<?php
require_once '../includes/config.php';
require_once '../includes/functions.php';

$id = isset($_GET['id']) ? (int)$_GET['id'] : 0;
$conf = getConfirmation($id);
$employee = getEmployee($conf['employee_id']);

$page_title = 'Email Confirmation Letter';
$breadcrumb = '<a href="../dashboard.php">Home</a> / Onboarding / Confirmation / Email';
require_once '../includes/header.php';

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $to = sanitize($_POST['to']);
    $subject = sanitize($_POST['subject']);
    $message = sanitize($_POST['message']);

    $sent = mail($to, $subject, $message, "From: hr@" . strtolower(str_replace(' ', '', COMPANY_NAME)) . ".com");

    if ($sent) {
        echo '<div class="alert alert-success">✅ Email sent successfully to ' . htmlspecialchars($to) . '</div>';
    } else {
        echo '<div class="alert alert-danger">❌ Failed to send email. Check mail server configuration.</div>';
    }
}
?>

<div class="card">
    <div class="card-header"><h2>📧 Send Confirmation Letter via Email</h2></div>
    <div class="card-body">
        <form method="POST">
            <div class="form-group">
                <label>To</label>
                <input type="email" class="form-control" name="to" value="<?php echo $employee['email'] ?? ''; ?>" required>
            </div>
            <div class="form-group">
                <label>Subject</label>
                <input type="text" class="form-control" name="subject" value="Confirmation of Employment - <?php echo $employee['first_name'] ?? ''; ?>">
            </div>
            <div class="form-group">
                <label>Message</label>
                <textarea class="form-control" name="message" rows="8">Dear <?php echo $employee['first_name'] ?? ''; ?>,

Please find attached your Confirmation of Employment letter.

Congratulations on your confirmation!

Best Regards,
<?php echo getCurrentUserName(); ?>
HR Manager
<?php echo COMPANY_NAME; ?></textarea>
            </div>
            <button type="submit" class="btn btn-primary btn-lg">📧 Send Email</button>
            <a href="list.php" class="btn btn-outline">Cancel</a>
        </form>
    </div>
</div>

<?php require_once '../includes/footer.php'; ?>
