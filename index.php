<?php
// ============================================================
// Dashboard — index.php
// ============================================================
session_start();
require_once 'config/db.php';
require_once 'config/helpers.php';

// ---- Stats ----
$totalBooks    = $conn->query("SELECT COUNT(*) c FROM books")->fetch_assoc()['c'];
$totalMembers  = $conn->query("SELECT COUNT(*) c FROM members WHERE status='active'")->fetch_assoc()['c'];
$totalIssued   = $conn->query("SELECT COUNT(*) c FROM issue_records WHERE status='issued'")->fetch_assoc()['c'];
$totalOverdue  = $conn->query("SELECT COUNT(*) c FROM issue_records WHERE status='issued' AND due_date < CURDATE()")->fetch_assoc()['c'];
$pendingFines  = $conn->query("SELECT COALESCE(SUM(fine_amount),0) s FROM fines WHERE paid=0")->fetch_assoc()['s'];
$availableBooks= $conn->query("SELECT COALESCE(SUM(available_copies),0) s FROM books")->fetch_assoc()['s'];

// ---- Recent issues ----
$recentIssues = $conn->query("
    SELECT ir.id, b.title, m.name, m.member_id, ir.issue_date, ir.due_date,
           CASE WHEN ir.due_date < CURDATE() THEN 1 ELSE 0 END AS overdue
    FROM issue_records ir
    JOIN books   b ON b.id = ir.book_id
    JOIN members m ON m.id = ir.member_id
    WHERE ir.status = 'issued'
    ORDER BY ir.issue_date DESC
    LIMIT 8
");

// ---- Recent fines ----
$recentFines = $conn->query("
    SELECT f.fine_amount, f.days_overdue, f.paid, m.name, b.title
    FROM fines f
    JOIN issue_records ir ON ir.id = f.issue_id
    JOIN members m ON m.id = ir.member_id
    JOIN books   b ON b.id = ir.book_id
    ORDER BY f.created_at DESC
    LIMIT 5
");

renderHead('Dashboard');
renderSidebar('dashboard');
?>

<main class="main-content">
  <div class="page-header fade-in">
    <div class="page-title">
      <h1>Dashboard</h1>
      <p>Welcome back — <?= date('l, d F Y') ?></p>
    </div>
    <div class="page-actions">
      <a href="issue_book.php" class="btn btn-primary">📤 Issue Book</a>
      <a href="return_book.php" class="btn btn-success">📥 Return Book</a>
    </div>
  </div>

  <?php renderFlash(); ?>

  <!-- Stat Cards -->
  <div class="stats-grid">
    <div class="stat-card purple fade-in fade-in-1">
      <div class="stat-card-icon">📚</div>
      <div class="stat-card-value" data-target="<?= $totalBooks ?>">0</div>
      <div class="stat-card-label">Total Books</div>
    </div>
    <div class="stat-card green fade-in fade-in-2">
      <div class="stat-card-icon">👥</div>
      <div class="stat-card-value" data-target="<?= $totalMembers ?>">0</div>
      <div class="stat-card-label">Active Members</div>
    </div>
    <div class="stat-card orange fade-in fade-in-3">
      <div class="stat-card-icon">📤</div>
      <div class="stat-card-value" data-target="<?= $totalIssued ?>">0</div>
      <div class="stat-card-label">Books Issued</div>
    </div>
    <div class="stat-card red fade-in fade-in-4">
      <div class="stat-card-icon">⏰</div>
      <div class="stat-card-value" data-target="<?= $totalOverdue ?>">0</div>
      <div class="stat-card-label">Overdue Books</div>
    </div>
  </div>

  <!-- Summary Row -->
  <div class="stats-grid" style="grid-template-columns:1fr 1fr;max-width:500px;margin-bottom:32px;">
    <div class="stat-card purple">
      <div class="stat-card-icon">📖</div>
      <div class="stat-card-value" data-target="<?= $availableBooks ?>">0</div>
      <div class="stat-card-label">Available Copies</div>
    </div>
    <div class="stat-card red">
      <div class="stat-card-icon">💰</div>
      <div class="stat-card-value" style="font-size:26px;">₹<?= number_format($pendingFines, 2) ?></div>
      <div class="stat-card-label">Pending Fines</div>
    </div>
  </div>

  <!-- Dashboard Grid -->
  <div class="dashboard-grid">
    <!-- Recently Issued -->
    <div class="card fade-in">
      <div class="card-header">
        <h3>📤 Currently Issued Books</h3>
        <a href="reports.php" class="btn btn-outline btn-sm">View All</a>
      </div>
      <div class="table-responsive">
        <table>
          <thead>
            <tr>
              <th>Book</th>
              <th>Member</th>
              <th>Issued</th>
              <th>Due Date</th>
              <th>Status</th>
            </tr>
          </thead>
          <tbody>
            <?php if ($recentIssues->num_rows === 0): ?>
              <tr><td colspan="5" class="table-empty">No books currently issued.</td></tr>
            <?php else: ?>
              <?php while ($row = $recentIssues->fetch_assoc()): ?>
                <tr class="<?= $row['overdue'] ? 'overdue-row' : '' ?>">
                  <td><?= htmlspecialchars($row['title']) ?></td>
                  <td>
                    <div class="member-chip">
                      <div class="avatar"><?= initials($row['name']) ?></div>
                      <div>
                        <div style="font-weight:600;font-size:13px;"><?= htmlspecialchars($row['name']) ?></div>
                        <div style="font-size:11px;color:var(--text-muted);"><?= $row['member_id'] ?></div>
                      </div>
                    </div>
                  </td>
                  <td><?= date('d M Y', strtotime($row['issue_date'])) ?></td>
                  <td><?= date('d M Y', strtotime($row['due_date'])) ?></td>
                  <td>
                    <?php if ($row['overdue']): ?>
                      <span class="badge badge-danger">⏰ Overdue</span>
                    <?php else: ?>
                      <span class="badge badge-success">✅ On Time</span>
                    <?php endif; ?>
                  </td>
                </tr>
              <?php endwhile; ?>
            <?php endif; ?>
          </tbody>
        </table>
      </div>
    </div>

    <!-- Recent Fines -->
    <div class="card fade-in">
      <div class="card-header">
        <h3>💰 Recent Fines</h3>
        <a href="fines.php" class="btn btn-outline btn-sm">View All</a>
      </div>
      <div class="table-responsive">
        <table>
          <thead>
            <tr><th>Member</th><th>Fine</th><th>Status</th></tr>
          </thead>
          <tbody>
            <?php if ($recentFines->num_rows === 0): ?>
              <tr><td colspan="3" class="table-empty">No fines yet.</td></tr>
            <?php else: ?>
              <?php while ($f = $recentFines->fetch_assoc()): ?>
                <tr>
                  <td>
                    <div style="font-weight:600;"><?= htmlspecialchars($f['name']) ?></div>
                    <div style="font-size:11px;color:var(--text-muted);"><?= htmlspecialchars($f['title']) ?></div>
                  </td>
                  <td style="color:#fb923c;font-weight:700;">₹<?= number_format($f['fine_amount'],2) ?></td>
                  <td>
                    <?= $f['paid']
                        ? '<span class="badge badge-success">Paid</span>'
                        : '<span class="badge badge-danger">Unpaid</span>' ?>
                  </td>
                </tr>
              <?php endwhile; ?>
            <?php endif; ?>
          </tbody>
        </table>
      </div>
    </div>
  </div>
</main>

<?php renderFoot(); ?>
