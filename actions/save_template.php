<?php
require_once '../includes/config.php';
require_once '../includes/functions.php';

$action = $_GET['action'] ?? $_POST['action'] ?? '';

if ($action == 'create' || $action == 'update') {
    $id = (int)($_POST['id'] ?? 0);
    $template_name = sanitize($_POST['template_name'] ?? '');
    $module = sanitize($_POST['module'] ?? 'confirmation');
    $template_html = $_POST['template_html'] ?? '';
    $status = sanitize($_POST['status'] ?? 'Active');

    if (!$template_name || !$template_html) {
        $_SESSION['error'] = 'Template name and content are required.';
        header('Location: ../templates/' . ($action == 'update' ? 'edit.php?id=' . $id : 'create.php'));
        exit;
    }

    if ($action == 'update' && $id) {
        $stmt = $pdo->prepare("UPDATE letter_template SET template_name = ?, module = ?, template_html = ?, status = ? WHERE id = ?");
        $stmt->execute([$template_name, $module, $template_html, $status, $id]);
        $_SESSION['success'] = 'Template updated successfully.';
    } else {
        $stmt = $pdo->prepare("INSERT INTO letter_template (template_name, module, template_html, status, created_by) VALUES (?, ?, ?, ?, ?)");
        $user_id = getCurrentUserId();
        $stmt->execute([$template_name, $module, $template_html, $status, $user_id]);
        $_SESSION['success'] = 'Template created successfully.';
    }
} elseif ($action == 'delete') {
    $id = (int)($_GET['id'] ?? 0);
    if ($id) {
        $stmt = $pdo->prepare("DELETE FROM letter_template WHERE id = ?");
        $stmt->execute([$id]);
        $_SESSION['success'] = 'Template deleted.';
    }
}

header('Location: ../templates/list.php');
exit;
