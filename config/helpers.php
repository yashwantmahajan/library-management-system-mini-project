<?php
// ============================================================
// Shared layout helpers
// ============================================================

function renderHead(string $title, string $extraCss = ''): void {
    echo <<<HTML
<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <meta name="description" content="Library Management System - Manage books, members, issues and fines">
  <title>{$title} — LibraryMS</title>
  <link rel="preconnect" href="https://fonts.googleapis.com">
  <link href="https://fonts.googleapis.com/css2?family=Inter:wght@300;400;500;600;700;800&display=swap" rel="stylesheet">
  <link rel="stylesheet" href="assets/css/style.css">
  {$extraCss}
</head>
<body>
HTML;
}

function renderSidebar(string $active = 'dashboard'): void {
    $pages = [
        'dashboard'  => ['href' => 'index.php',       'icon' => '🏠', 'label' => 'Dashboard'],
        'books'      => ['href' => 'books.php',        'icon' => '📚', 'label' => 'Books'],
        'members'    => ['href' => 'members.php',      'icon' => '👥', 'label' => 'Members'],
        'issue'      => ['href' => 'issue_book.php',   'icon' => '📤', 'label' => 'Issue Book'],
        'return'     => ['href' => 'return_book.php',  'icon' => '📥', 'label' => 'Return Book'],
        'fines'      => ['href' => 'fines.php',        'icon' => '💰', 'label' => 'Fines & Overdue'],
        'reports'    => ['href' => 'reports.php',      'icon' => '📊', 'label' => 'Reports'],
    ];

    echo '<aside class="sidebar">';
    echo '<div class="sidebar-brand">
            <div class="brand-icon">📖</div>
            <h2>Library MS</h2>
            <span>Management System</span>
          </div>';
    echo '<nav class="sidebar-nav">';
    echo '<div class="nav-section-label">Navigation</div>';

    foreach ($pages as $key => $page) {
        $cls = ($active === $key) ? ' active' : '';
        echo "<a href=\"{$page['href']}\" class=\"nav-link{$cls}\">
                <span class=\"nav-icon\">{$page['icon']}</span>
                {$page['label']}
              </a>";
    }

    echo '</nav>';
    echo '<div class="sidebar-footer">📖 Library MS v1.0</div>';
    echo '</aside>';
}

function renderDeleteModal(): void {
    echo <<<HTML
<div class="modal-overlay" id="deleteModal">
  <div class="modal">
    <h3>🗑️ Confirm Delete</h3>
    <p id="deleteModalMsg">Are you sure you want to delete this record?</p>
    <div class="modal-actions">
      <button class="btn btn-outline" onclick="closeModal('deleteModal')">Cancel</button>
      <a id="deleteConfirmBtn" href="#" class="btn btn-danger">Yes, Delete</a>
    </div>
  </div>
</div>
HTML;
}

function renderFlash(): void {
    if (!empty($_SESSION['success'])) {
        echo '<div class="alert alert-success" data-auto-dismiss>✅ ' . htmlspecialchars($_SESSION['success']) . '</div>';
        unset($_SESSION['success']);
    }
    if (!empty($_SESSION['error'])) {
        echo '<div class="alert alert-danger" data-auto-dismiss>⚠️ ' . htmlspecialchars($_SESSION['error']) . '</div>';
        unset($_SESSION['error']);
    }
}

function renderFoot(): void {
    echo <<<HTML
  <script src="assets/js/main.js"></script>
</body>
</html>
HTML;
}

function calcFine(string $dueDate, ?string $returnDate = null): int {
    $due  = new DateTime($dueDate);
    $ret  = $returnDate ? new DateTime($returnDate) : new DateTime();
    $diff = (int)$due->diff($ret)->days;
    return ($ret > $due) ? $diff : 0;
}

function initials(string $name): string {
    $parts = explode(' ', trim($name));
    return strtoupper(substr($parts[0], 0, 1) . (isset($parts[1]) ? substr($parts[1], 0, 1) : ''));
}
?>
