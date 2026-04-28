<?php
// ============================================================
// Fines & Overdue — fines.php
// ============================================================
session_start();
require_once 'config/db.php';
require_once 'config/helpers.php';

// Summary stats
$totalFines   = $conn->query("SELECT COALESCE(SUM(fine_amount),0) s FROM fines")->fetch_assoc()['s'];
$pendingFines = $conn->query("SELECT COALESCE(SUM(fine_amount),0) s FROM fines WHERE paid=0")->fetch_assoc()['s'];
$collectedFines = $conn->query("SELECT COALESCE(SUM(fine_amount),0) s FROM fines WHERE paid=1")->fetch_assoc()['s'];
$overdueCount = $conn->query("SELECT COUNT(*) c FROM issue_records WHERE status='issued' AND due_date < CURDATE()")->fetch_assoc()['c'];

// Active overdue (not returned) — calculate real-time fine
$overdueBooks = $conn->query("
    SELECT ir.id, ir.due_date, b.title, m.name, m.member_id,
           DATEDIFF(CURDATE(), ir.due_date) AS days_overdue
    FROM issue_records ir
    JOIN books   b ON b.id = ir.book_id
    JOIN members m ON m.id = ir.member_id
    WHERE ir.status='issued' AND ir.due_date < CURDATE()
    ORDER BY days_overdue DESC
");

// Fine records (returned books with fines)
$fineRecords = $conn->query("
    SELECT f.id, f.days_overdue, f.fine_amount, f.paid, f.created_at,
           b.title, m.name, m.member_id, ir.issue_date, ir.return_date
    FROM fines f
    JOIN issue_records ir ON ir.id = f.issue_id
    JOIN books   b ON b.id = ir.book_id
    JOIN members m ON m.id = ir.member_id
    ORDER BY f.paid ASC, f.created_at DESC
");

renderHead('Fines & Overdue');
renderSidebar('fines');
?>

<main class="main-content">
  <div class="page-header fade-in">
    <div class="page-title">
      <h1>Fines & Overdue</h1>
      <p>Track overdue books and manage fines</p>
    </div>
  </div>

  <?php renderFlash(); ?>

  <!-- Stats Row -->
  <div class="stats-grid fade-in">
    <div class="stat-card red">
      <div class="stat-card-icon">⏰</div>
      <div class="stat-card-value" data-target="<?= $overdueCount ?>">0</div>
      <div class="stat-card-label">Overdue Books</div>
    </div>
    <div class="stat-card orange">
      <div class="stat-card-icon">💸</div>
      <div class="stat-card-value" style="font-size:26px;">₹<?= number_format($pendingFines,2) ?></div>
      <div class="stat-card-label">Pending Fines</div>
    </div>
    <div class="stat-card green">
      <div class="stat-card-icon">✅</div>
      <div class="stat-card-value" style="font-size:26px;">₹<?= number_format($collectedFines,2) ?></div>
      <div class="stat-card-label">Collected Fines</div>
    </div>
    <div class="stat-card purple">
      <div class="stat-card-icon">📊</div>
      <div class="stat-card-value" style="font-size:26px;">₹<?= number_format($totalFines,2) ?></div>
      <div class="stat-card-label">Total Fines Generated</div>
    </div>
  </div>

  <!-- Overdue Books (still issued) -->
  <div class="card fade-in mb-24">
    <div class="card-header">
      <h3>⏰ Currently Overdue Books</h3>
      <span class="badge badge-danger"><?= $overdueCount ?> Overdue</span>
    </div>
    <div class="table-responsive">
      <table>
        <thead>
          <tr>
            <th>Book Title</th>
            <th>Member</th>
            <th>Due Date</th>
            <th>Days Overdue</th>
            <th>Accruing Fine (₹5/day)</th>
            <th>Action</th>
          </tr>
        </thead>
        <tbody>
          <?php if ($overdueBooks->num_rows === 0): ?>
            <tr><td colspan="6" class="table-empty">🎉 No overdue books right now!</td></tr>
          <?php else: ?>
            <?php while ($o = $overdueBooks->fetch_assoc()): ?>
              <?php $accruing = $o['days_overdue'] * FINE_PER_DAY; ?>
              <tr class="overdue-row">
                <td><?= htmlspecialchars($o['title']) ?></td>
                <td>
                  <div class="member-chip">
                    <div class="avatar"><?= initials($o['name']) ?></div>
                    <div>
                      <div style="font-weight:600;"><?= htmlspecialchars($o['name']) ?></div>
                      <div style="font-size:11px;color:var(--text-muted);"><?= $o['member_id'] ?></div>
                    </div>
                  </div>
                </td>
                <td><?= date('d M Y', strtotime($o['due_date'])) ?></td>
                <td><span class="badge badge-danger">+<?= $o['days_overdue'] ?> days</span></td>
                <td style="color:#fb923c;font-weight:700;font-size:16px;">₹<?= number_format($accruing, 2) ?></td>
                <td>
                  <a href="return_book.php?issue_id=<?= $o['id'] ?>" class="btn btn-warning btn-sm">📥 Return Now</a>
                </td>
              </tr>
            <?php endwhile; ?>
          <?php endif; ?>
        </tbody>
      </table>
    </div>
  </div>

  <!-- Fine Records -->
  <div class="card fade-in">
    <div class="card-header">
      <h3>💰 Fine Records</h3>
      <div class="search-bar">
        <span>🔍</span>
        <input type="text" id="tableSearch" placeholder="Search fines...">
      </div>
    </div>
    <div class="table-responsive">
      <table>
        <thead>
          <tr>
            <th>#</th>
            <th>Book</th>
            <th>Member</th>
            <th>Return Date</th>
            <th>Days Overdue</th>
            <th>Fine Amount</th>
            <th>Status</th>
            <th>Action</th>
          </tr>
        </thead>
        <tbody>
          <?php if ($fineRecords->num_rows === 0): ?>
            <tr><td colspan="8" class="table-empty">No fine records yet.</td></tr>
          <?php else: ?>
            <?php $i = 1; while ($f = $fineRecords->fetch_assoc()): ?>
              <tr class="searchable <?= !$f['paid'] ? 'overdue-row' : '' ?>">
                <td><?= $i++ ?></td>
                <td><?= htmlspecialchars($f['title']) ?></td>
                <td>
                  <div style="font-weight:600;"><?= htmlspecialchars($f['name']) ?></div>
                  <div style="font-size:11px;color:var(--text-muted);"><?= $f['member_id'] ?></div>
                </td>
                <td><?= $f['return_date'] ? date('d M Y', strtotime($f['return_date'])) : '—' ?></td>
                <td><span class="badge badge-warning"><?= $f['days_overdue'] ?> days</span></td>
                <td style="color:#fb923c;font-weight:700;">₹<?= number_format($f['fine_amount'],2) ?></td>
                <td>
                  <?= $f['paid']
                      ? '<span class="badge badge-success">✅ Paid</span>'
                      : '<span class="badge badge-danger">❌ Unpaid</span>' ?>
                </td>
                <td>
                  <?php if (!$f['paid']): ?>
                    <a href="actions/fine_action.php?action=pay&id=<?= $f['id'] ?>" class="btn btn-success btn-sm"
                      onclick="return confirm('Mark this fine as paid?')">Mark Paid</a>
                  <?php else: ?>
                    <span style="color:var(--text-muted);font-size:12px;">Cleared</span>
                  <?php endif; ?>
                </td>
              </tr>
            <?php endwhile; ?>
          <?php endif; ?>
          <tr id="tableEmpty" style="display:none;"><td colspan="8" class="table-empty">No results found.</td></tr>
        </tbody>
      </table>
    </div>
  </div>
</main>

<?php renderFoot(); ?>
