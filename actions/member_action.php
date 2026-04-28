<?php
// ============================================================
// Member CRUD Actions
// ============================================================
session_start();
require_once '../config/db.php';

$action = $_POST['action'] ?? $_GET['action'] ?? '';

if ($action === 'save') {
    $id        = (int)($_POST['id'] ?? 0);
    $memberId  = strtoupper(trim($_POST['member_id'] ?? ''));
    $name      = trim($_POST['name']    ?? '');
    $email     = trim($_POST['email']   ?? '');
    $phone     = trim($_POST['phone']   ?? '');
    $address   = trim($_POST['address'] ?? '');
    $status    = in_array($_POST['status'] ?? '', ['active','inactive']) ? $_POST['status'] : 'active';

    if (!$memberId || !$name) {
        $_SESSION['error'] = 'Member ID and Name are required.';
        header('Location: ../add_member.php' . ($id ? "?id=$id" : ''));
        exit;
    }

    if ($id > 0) {
        $stmt = $conn->prepare("UPDATE members SET member_id=?,name=?,email=?,phone=?,address=?,status=? WHERE id=?");
        $stmt->bind_param('ssssssi', $memberId, $name, $email, $phone, $address, $status, $id);
        $stmt->execute();
        $_SESSION['success'] = 'Member updated successfully!';
    } else {
        $stmt = $conn->prepare("INSERT INTO members (member_id,name,email,phone,address,joined_on,status) VALUES (?,?,?,?,?,CURDATE(),?)");
        $stmt->bind_param('ssssss', $memberId, $name, $email, $phone, $address, $status);
        if (!$stmt->execute()) {
            $_SESSION['error'] = 'Member ID already exists or DB error.';
            header('Location: ../add_member.php');
            exit;
        }
        $_SESSION['success'] = 'Member registered successfully!';
    }
    header('Location: ../members.php');
    exit;
}

if ($action === 'delete') {
    $id = (int)($_GET['id'] ?? 0);
    $conn->query("DELETE FROM members WHERE id=$id");
    $_SESSION['success'] = 'Member deleted.';
    header('Location: ../members.php');
    exit;
}

header('Location: ../members.php');
exit;
?>
