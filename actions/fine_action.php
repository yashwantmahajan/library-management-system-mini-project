<?php
// ============================================================
// Fine Actions
// ============================================================
session_start();
require_once '../config/db.php';

$action = $_GET['action'] ?? '';

if ($action === 'pay') {
    $id = (int)($_GET['id'] ?? 0);
    $conn->query("UPDATE fines SET paid=1 WHERE id=$id");
    $_SESSION['success'] = 'Fine marked as paid.';
}

header('Location: ../fines.php');
exit;
?>
