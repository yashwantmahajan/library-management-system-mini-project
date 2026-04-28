<?php
// ============================================================
// Return Book — return_book.php
// ============================================================
session_start();
require_once 'config/db.php';
require_once 'config/helpers.php';

// Get currently issued books (not returned)
$issued = $conn->query("
    SELECT ir.id, ir.issue_date, ir.due_date, b.title, b.author, m.name, m.member_id,
           DATEDIFF(CURDATE(), ir.due_date) AS days_overdue
    FROM issue_records ir
    JOIN books   b ON b.id = ir.book_id
    JOIN members m ON m.id = ir.member_id
    WHERE ir.status = 'issued'
    ORDER BY ir.due_date ASC
");

// Pending fine to display
$issueId  = (int)($_GET['issue_id'] ?? 0);
$selected = null;
if ($issueId > 0) {
    $res      = $conn->query("SELECT ir.*, b.title, b.author, m.name, m.member_id FROM issue_records ir JOIN books b ON b.id=ir.book_id JOIN members m ON m.id=ir.member_id WHERE ir.id=$issueId AND ir.status='issued'");
    $selected = $res->fetch_assoc();
}

renderHead('Return Book');
renderSidebar('return');
?>

<main class="main-content">
  <div class="page-header fade-in">
    <div class="page-title">
      <h1>Return Book</h1>
      <p>Process a book return and calculate fines</p>
    </div>
  </div>

  <?php renderFlash(); ?>

  <div style="display:grid;grid-template-columns:1fr 1.4fr;gap:24px;align-items:start;">

    <!-- Return Form -->
    <div class="card fade-in">
      <div class="card-header">
        <h3>📥 Process Return</h3>
      </div>
      <div class="card-body">
        <form action="actions/issue_action.php" method="POST">
          <input type="hidden" name="action" value="return">

          <div class="form-group" style="margin-bottom:18px;">
            <label class="form-label" for="issue_id">Select Issued Record *</label>
            <select id="issue_id" name="issue_id" class="form-control" required
              onchange="this.form.action='return_book.php?issue_id='+this.value; this.form.submit();">
              <option value="">-- Choose Issue Record --</option>
              <?php
              // Reset pointer
              $issued->data_seek(0);
              while ($r = $issued->fetch_assoc()):
                $overdue = $r['days_overdue'] > 0 ? " ⏰ +{$r['days_overdue']}d" : '';
                $sel     = $issueId === $r['id'] ? 'selected' : '';
              ?>
                <option value="<?= $r['id'] ?>" <?= $sel ?>>
                  <?= htmlspecialchars($r['title']) ?> → <?= htmlspecialchars($r['name']) ?><?= $overdue ?>
                </option>
              <?php endwhile; ?>
            </select>
          </div>

          <?php if ($selected): ?>
            <!-- Book & member info -->
            <div style="background:rgba(255,255,255,0.04);border:1px solid var(--glass-border);border-radius:var(--radius-sm);padding:14px;margin-bottom:18px;font-size:13px;">
              <div style="margin-bottom:6px;"><strong>📚 Book:</strong> <?= htmlspecialchars($selected['title']) ?></div>
              <div style="margin-bottom:6px;"><strong>👤 Member:</strong> <?= htmlspecialchars($selected['name']) ?> (<?= $selected['member_id'] ?>)</div>
              <div style="margin-bottom:6px;"><strong>📅 Issued:</strong> <?= date('d M Y', strtotime($selected['issue_date'])) ?></div>
              <div><strong>⏳ Due:</strong>
                <?php if (strtotime($selected['due_date']) < time()): ?>
                  <span style="color:#ff4d6d;font-weight:700;"><?= date('d M Y', strtotime($selected['due_date'])) ?> (Overdue!)</span>
                <?php else: ?>
                  <?= date('d M Y', strtotime($selected['due_date'])) ?>
                <?php endif; ?>
              </div>
            </div>

            <div class="form-group" style="margin-bottom:18px;">
              <label class="form-label" for="return_date">Return Date *</label>
              <input type="date" id="return_date" name="return_date" class="form-control" required
                value="<?= date('Y-m-d') ?>"
                data-due="<?= $selected['due_date'] ?>">
              <span class="form-text" id="finePreview"></span>
            </div>

            <input type="hidden" name="issue_id" value="<?= $selected['id'] ?>">
            <div class="form-actions" style="padding-top:0;border:none;margin-top:4px;">
              <button type="submit" class="btn btn-success w-100">✅ Process Return</button>
            </div>
          <?php else: ?>
            <div class="alert alert-info">👆 Select an issued book record to process return.</div>
          <?php endif; ?>
        </form>
      </div>
    </div>

    <!-- All issued books -->
    <div class="card fade-in">
      <div class="card-header">
        <h3>📋 All Issued Books</h3>
      </div>
      <div class="table-responsive">
        <table>
          <thead>
            <tr>
              <th>Book</th>
              <th>Member</th>
              <th>Due Date</th>
              <th>Status</th>
              <th></th>
            </tr>
          </thead>
          <tbody>
            <?php $issued->data_seek(0); ?>
            <?php if ($issued->num_rows === 0): ?>
              <tr><td colspan="5" class="table-empty">No books currently issued.</td></tr>
            <?php else: ?>
              <?php while ($r = $issued->fetch_assoc()): ?>
                <?php $overdue = $r['days_overdue'] > 0; ?>
                <tr class="<?= $overdue ? 'overdue-row' : '' ?>">
                  <td>
                    <div style="font-weight:600;font-size:13px;"><?= htmlspecialchars($r['title']) ?></div>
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
                  <td>
                    <?php if ($overdue): ?>
                      <span style="color:#ff4d6d;font-size:12px;font-weight:600;">⏰ <?= date('d M Y', strtotime($r['due_date'])) ?><br><span style="font-size:10px;">(+<?= $r['days_overdue'] ?> days)</span></span>
                    <?php else: ?>
                      <span style="font-size:12px;color:var(--green);">✅ <?= date('d M Y', strtotime($r['due_date'])) ?></span>
                    <?php endif; ?>
                  </td>
                  <td>
                    <?= $overdue
                      ? '<span class="badge badge-danger">⏰ Overdue</span>'
                      : '<span class="badge badge-success">On Time</span>' ?>
                  </td>
                  <td>
                    <a href="return_book.php?issue_id=<?= $r['id'] ?>" class="btn btn-warning btn-sm">Return</a>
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
