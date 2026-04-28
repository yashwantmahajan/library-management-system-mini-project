<?php
// ============================================================
// Issue & Return Actions
// ============================================================
session_start();
require_once '../config/db.php';

$action = $_POST['action'] ?? '';

// ---- ISSUE A BOOK ----
if ($action === 'issue') {
    $bookId   = (int)($_POST['book_id']   ?? 0);
    $memberId = (int)($_POST['member_id'] ?? 0);
    $issueDate = $_POST['issue_date'] ?? date('Y-m-d');
    $dueDate   = $_POST['due_date']   ?? date('Y-m-d', strtotime("+14 days"));

    if (!$bookId || !$memberId) {
        $_SESSION['error'] = 'Please select a book and a member.';
        header('Location: ../issue_book.php');
        exit;
    }

    // Check availability
    $res = $conn->query("SELECT available_copies FROM books WHERE id=$bookId");
    $book = $res->fetch_assoc();
    if (!$book || $book['available_copies'] < 1) {
        $_SESSION['error'] = 'Selected book is not available.';
        header('Location: ../issue_book.php');
        exit;
    }

    // Check member is active
    $res2 = $conn->query("SELECT status FROM members WHERE id=$memberId");
    $member = $res2->fetch_assoc();
    if (!$member || $member['status'] !== 'active') {
        $_SESSION['error'] = 'Selected member is inactive.';
        header('Location: ../issue_book.php');
        exit;
    }

    // Check member does not already have this book issued
    $stmt = $conn->prepare("SELECT id FROM issue_records WHERE book_id=? AND member_id=? AND status='issued'");
    $stmt->bind_param('ii', $bookId, $memberId);
    $stmt->execute();
    if ($stmt->get_result()->num_rows > 0) {
        $_SESSION['error'] = 'This member already has this book issued.';
        header('Location: ../issue_book.php');
        exit;
    }

    // Insert issue record
    $stmt = $conn->prepare("INSERT INTO issue_records (book_id,member_id,issue_date,due_date,status) VALUES (?,?,?,?,'issued')");
    $stmt->bind_param('iiss', $bookId, $memberId, $issueDate, $dueDate);
    $stmt->execute();

    // Decrease available copies
    $conn->query("UPDATE books SET available_copies = available_copies - 1 WHERE id=$bookId");

    $_SESSION['success'] = 'Book issued successfully!';
    header('Location: ../issue_book.php');
    exit;
}

// ---- RETURN A BOOK ----
if ($action === 'return') {
    $issueId    = (int)($_POST['issue_id']    ?? 0);
    $returnDate = $_POST['return_date'] ?? date('Y-m-d');

    if (!$issueId) {
        $_SESSION['error'] = 'Invalid issue record.';
        header('Location: ../return_book.php');
        exit;
    }

    $res  = $conn->query("SELECT ir.*, b.id AS bid FROM issue_records ir JOIN books b ON b.id=ir.book_id WHERE ir.id=$issueId AND ir.status='issued'");
    $record = $res->fetch_assoc();

    if (!$record) {
        $_SESSION['error'] = 'Issue record not found or already returned.';
        header('Location: ../return_book.php');
        exit;
    }

    // Calculate fine
    $due     = new DateTime($record['due_date']);
    $ret     = new DateTime($returnDate);
    $overdue = ($ret > $due) ? (int)$due->diff($ret)->days : 0;
    $fine    = $overdue * FINE_PER_DAY;

    // Update issue record
    $stmt = $conn->prepare("UPDATE issue_records SET return_date=?,status='returned' WHERE id=?");
    $stmt->bind_param('si', $returnDate, $issueId);
    $stmt->execute();

    // Restore available copies
    $conn->query("UPDATE books SET available_copies = available_copies + 1 WHERE id={$record['bid']}");

    // Create fine record if overdue
    if ($overdue > 0) {
        $stmt = $conn->prepare("INSERT INTO fines (issue_id,days_overdue,fine_amount,paid) VALUES (?,?,?,0)");
        $stmt->bind_param('iid', $issueId, $overdue, $fine);
        $stmt->execute();
        $_SESSION['success'] = "Book returned. ⚠️ Fine generated: ₹{$fine} for {$overdue} overdue day(s).";
    } else {
        $_SESSION['success'] = 'Book returned successfully. No fine.';
    }

    header('Location: ../return_book.php');
    exit;
}

header('Location: ../index.php');
exit;
?>
