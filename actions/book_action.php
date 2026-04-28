<?php
// ============================================================
// Book CRUD Actions
// ============================================================
session_start();
require_once '../config/db.php';

$action = $_POST['action'] ?? $_GET['action'] ?? '';

// ---- ADD / EDIT ----
if ($action === 'save') {
    $id        = (int)($_POST['id'] ?? 0);
    $isbn      = trim($_POST['isbn']       ?? '');
    $title     = trim($_POST['title']      ?? '');
    $author    = trim($_POST['author']     ?? '');
    $category  = trim($_POST['category']  ?? '');
    $publisher = trim($_POST['publisher'] ?? '');
    $total     = max(1, (int)($_POST['total_copies'] ?? 1));
    $available = max(0, (int)($_POST['available_copies'] ?? $total));

    if (!$isbn || !$title || !$author || !$category) {
        $_SESSION['error'] = 'ISBN, Title, Author, and Category are required.';
        header('Location: ../add_book.php' . ($id ? "?id=$id" : ''));
        exit;
    }

    if ($id > 0) {
        $stmt = $conn->prepare("UPDATE books SET isbn=?,title=?,author=?,category=?,publisher=?,total_copies=?,available_copies=? WHERE id=?");
        $stmt->bind_param('sssssiii', $isbn, $title, $author, $category, $publisher, $total, $available, $id);
        $stmt->execute();
        $_SESSION['success'] = 'Book updated successfully!';
    } else {
        $stmt = $conn->prepare("INSERT INTO books (isbn,title,author,category,publisher,total_copies,available_copies,added_on) VALUES (?,?,?,?,?,?,?,CURDATE())");
        $stmt->bind_param('sssssii', $isbn, $title, $author, $category, $publisher, $total, $available);
        if (!$stmt->execute()) {
            $_SESSION['error'] = 'ISBN already exists or DB error: ' . $conn->error;
            header('Location: ../add_book.php');
            exit;
        }
        $_SESSION['success'] = 'Book added successfully!';
    }
    header('Location: ../books.php');
    exit;
}

// ---- DELETE ----
if ($action === 'delete') {
    $id = (int)($_GET['id'] ?? 0);
    $conn->query("DELETE FROM books WHERE id=$id");
    $_SESSION['success'] = 'Book deleted.';
    header('Location: ../books.php');
    exit;
}

header('Location: ../books.php');
exit;
?>
