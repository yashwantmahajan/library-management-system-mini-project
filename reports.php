<?php
// ============================================================
// Reports — reports.php
// ============================================================
session_start();
require_once 'config/db.php';
require_once 'config/helpers.php';

$filter = $_GET['filter'] ?? 'all';  // all | issued | returned
$search = trim($_GET['search'] ?? '');

$where  = [];
if ($filter === 'issued')   $where[] = "ir.status='issued'";
if ($filter === 'returned') $where[] = "ir.status='returned'";
if ($search !== '') {
    $s = $conn->real_escape_string($search);
    $where[] = "(b.title LIKE '%$s%' OR m.name LIKE '%$s%' OR m.member_id LIKE '%$s%')";
}
$whereClause = $where ? 'WHERE ' . implode(' AND ', $where) : '';

$records = $conn->query("
    SELECT ir.id, ir.issue_date, ir.due_date, ir.return_date, ir.status,
           b.title, b.author, m.name, m.member_id,
           CASE WHEN ir.status='issued' AND ir.due_date < CURDATE() THEN 1 ELSE 0 END AS overdue,
           f.fine_amount, f.paid
    FROM issue_records ir
    JOIN books   b ON b.id = ir.book_id
    JOIN members m ON m.id = ir.member_id
    LEFT JOIN fines f ON f.issue_id = ir.id
    $whereClause
    ORDER BY ir.issue_date DESC
");

$totalRecords = $records->num_rows;

renderHead('Reports');
renderSidebar('reports');
?>

<main class="main-content">
  <div class="page-header fade-in">
    <div class="page-title">
      <h1>Issue History Report</h1>
      <p>Complete record of all book transactions</p>
    </div>
    <div class="page-actions">
      <span style="color:var(--text-muted);font-size:13px;align-self:center;"><?= $totalRecords ?> records</span>
    </div>
  </div>

  <?php renderFlash(); ?>

  <!-- Filter bar -->
  <div class="card fade-in" style="margin-bottom:24px;">
    <div class="card-body" style="padding:16px 24px;">
      <form method="GET" style="display:flex;gap:12px;flex-wrap:wrap;align-items:center;">
        <div class="search-bar" style="flex:1;min-width:200px;">
          <span>🔍</span>
          <input type="text" name="search" value="<?= htmlspecialchars($search) ?>" placeholder="Search book or member...">
        </div>
        <select name="filter" class="form-control" style="width:auto;" onchange="this.form.submit()">
          <option value="all"      <?= $filter==='all'      ? 'selected' : '' ?>>All Records</option>
          <option value="issued"   <?= $filter==='issued'   ? 'selected' : '' ?>>Currently Issued</option>
          <option value="returned" <?= $filter==='returned' ? 'selected' : '' ?>>Returned</option>
        </select>
        <button type="submit" class="btn btn-primary btn-sm">Apply</button>
        <a href="reports.php" class="btn btn-outline btn-sm">Clear</a>
      </form>
    </div>
  </div>

  <div class="card fade-in">
    <div class="card-header">
      <h3>📊 Transaction Records</h3>
    </div>
    <div class="table-responsive">
      <table>
        <thead>
          <tr>
            <th>#</th>
            <th>Book</th>
            <th>Member</th>
            <th>Issue Date</th>
            <th>Due Date</th>
            <th>Return Date</th>
            <th>Fine</th>
            <th>Status</th>
          </tr>
        </thead>
        <tbody>
          <?php if ($records->num_rows === 0): ?>
            <tr><td colspan="8" class="table-empty">No records found.</td></tr>
          <?php else: ?>
            <?php $i = 1; while ($r = $records->fetch_assoc()): ?>
              <tr class="<?= $r['overdue'] ? 'overdue-row' : '' ?>">
                <td><?= $i++ ?></td>
                <td>
                  <div style="font-weight:600;"><?= htmlspecialchars($r['title']) ?></div>
                  <div style="font-size:11px;color:var(--text-muted);">by <?= htmlspecialchars($r['author']) ?></div>
                </td>
                <td>
                  <div class="member-chip">
                    <div class="avatar" style="width:28px;height:28px;font-size:11px;"><?= initials($r['name']) ?></div>
                    <div>
                      <div style="font-size:12px;font-weight:600;"><?= htmlspecialchars($r['name']) ?></div>
                      <div style="font-size:10px;color:var(--text-muted);"><?= $r['member_id'] ?></div>
                    </div>
                  </div>
                </td>
                <td><?= date('d M Y', strtotime($r['issue_date'])) ?></td>
                <td>
                  <?php if ($r['overdue']): ?>
                    <span style="color:#ff4d6d;font-weight:600;"><?= date('d M Y', strtotime($r['due_date'])) ?></span>
                  <?php else: ?>
                    <?= date('d M Y', strtotime($r['due_date'])) ?>
                  <?php endif; ?>
                </td>
                <td><?= $r['return_date'] ? date('d M Y', strtotime($r['return_date'])) : '<span style="color:var(--text-muted)">—</span>' ?></td>
                <td>
                  <?php if ($r['fine_amount']): ?>
                    <span style="color:#fb923c;font-weight:700;">₹<?= number_format($r['fine_amount'],2) ?></span>
                    <?= $r['paid'] ? '<span class="badge badge-success" style="margin-left:4px;">Paid</span>' : '<span class="badge badge-danger" style="margin-left:4px;">Unpaid</span>' ?>
                  <?php else: ?>
                    <span style="color:var(--text-muted)">—</span>
                  <?php endif; ?>
                </td>
                <td>
                  <?php if ($r['status'] === 'returned'): ?>
                    <span class="badge badge-success">✅ Returned</span>
                  <?php elseif ($r['overdue']): ?>
                    <span class="badge badge-danger">⏰ Overdue</span>
                  <?php else: ?>
                    <span class="badge badge-info">📤 Issued</span>
                  <?php endif; ?>
                </td>
              </tr>
            <?php endwhile; ?>
          <?php endif; ?>
        </tbody>
      </table>
    </div>
    <div class="pagination">
      Total: <strong style="color:var(--text-primary);margin-left:4px;"><?= $totalRecords ?> record(s)</strong>
    </div>
  </div>
</main>

<?php renderFoot(); ?>
