<?php
require_once '../includes/config.php';
require_once '../includes/functions.php';

$id = isset($_GET['id']) ? (int)$_GET['id'] : 0;
if (!$id) { die('Invalid ID'); }

$probation = getProbation($id);
$employee = getEmployee($probation['employee_id']);

header('Content-Type: text/html; charset=utf-8');
echo '<html><body>';
echo '<h1>Probation Appraisal</h1>';
echo '<p>In production, this will generate a PDF using DomPDF or TCPDF.</p>';
echo '<p>For now, use the <a href="print.php?id=' . $id . '">print view</a>.</p>';
echo '</body></html>';
