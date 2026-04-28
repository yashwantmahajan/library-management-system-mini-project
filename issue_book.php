<?php
// ============================================================
// Issue Book — issue_book.php
// ============================================================
session_start();
require_once 'config/db.php';
require_once 'config/helpers.php';

// Get available books
$books = $conn->query("SELECT id, title, author, isbn, available_copies FROM books WHERE available_copies > 0 ORDER BY title");
// Get active members
$members = $conn->query("SELECT id, member_id, name FROM members WHERE status='active' ORDER BY name");

// Recent issues (last 10)
$recentIssues = $conn->query("
    SELECT ir.id, b.title, m.name, m.member_id, ir.issue_date, ir.due_date
    FROM issue_records ir
    JOIN books   b ON b.id = ir.book_id
    JOIN members m ON m.id = ir.member_id
    WHERE ir.status='issued'
    ORDER BY ir.issue_date DESC
    LIMIT 10
");

renderHead('Issue Book');
renderSidebar('issue');
?>

<main class="main-content">
  <div class="page-header fade-in">
    <div class="page-title">
      <h1>Issue Book</h1>
      <p>Issue a book to a member</p>
    </div>
  </div>

  <?php renderFlash(); ?>

  <div style="display:grid;grid-template-columns:1fr 1.4fr;gap:24px;align-items:start;">

    <!-- Issue Form -->
    <div class="card fade-in">
      <div class="card-header">
        <h3>📤 Issue a Book</h3>
      </div>
      <div class="card-body">
        <form action="actions/issue_action.php" method="POST">
          <input type="hidden" name="action" value="issue">

          <div class="form-group" style="margin-bottom:18px;">
            <label class="form-label" for="book_id">Select Book *</label>
            <select id="book_id" name="book_id" class="form-control" required>
              <option value="">-- Choose Available Book --</option>
              <?php while ($b = $books->fetch_assoc()): ?>
                <option value="<?= $b['id'] ?>">
                  <?= htmlspecialchars($b['title']) ?> — <?= htmlspecialchars($b['author']) ?> (<?= $b['available_copies'] ?> left)
                </option>
              <?php endwhile; ?>
            </select>
          </div>

          <div class="form-group" style="margin-bottom:18px;">
            <label class="form-label" for="member_id">Select Member *</label>
            <select id="member_id" name="member_id" class="form-control" required>
              <option value="">-- Choose Member --</option>
              <?php while ($m = $members->fetch_assoc()): ?>
                <option value="<?= $m['id'] ?>"><?= $m['member_id'] ?> — <?= htmlspecialchars($m['name']) ?></option>
              <?php endwhile; ?>
            </select>
          </div>

          <div class="form-grid" style="margin-bottom:18px;">
            <div class="form-group">
              <label class="form-label" for="issue_date">Issue Date *</label>
              <input type="date" id="issue_date" name="issue_date" class="form-control" required
                value="<?= date('Y-m-d') ?>">
            </div>
            <div class="form-group">
              <label class="form-label" for="due_date">Due Date</label>
              <input type="date" id="due_date" name="due_date" class="form-control" required>
              <span class="form-text">Default: 14 days from issue date</span>
            </div>
          </div>

          <div class="form-actions" style="padding-top:0;border:none;margin-top:4px;">
            <button type="submit" class="btn btn-primary w-100">📤 Issue Book</button>
          </div>
        </form>
      </div>
    </div>

    <!-- Currently Issued -->
    <div class="card fade-in">
      <div class="card-header">
        <h3>📋 Currently Issued (Last 10)</h3>
      </div>
      <div class="table-responsive">
        <table>
          <thead>
            <tr>
              <th>Book</th>
              <th>Member</th>
              <th>Issue</th>
              <th>Due</th>
            </tr>
          </thead>
          <tbody>
            <?php if ($recentIssues->num_rows === 0): ?>
              <tr><td colspan="4" class="table-empty">No active issues.</td></tr>
            <?php else: ?>
              <?php while ($r = $recentIssues->fetch_assoc()): ?>
                <?php $overdue = strtotime($r['due_date']) < time(); ?>
                <tr class="<?= $overdue ? 'overdue-row' : '' ?>">
                  <td style="max-width:160px;overflow:hidden;text-overflow:ellipsis;white-space:nowrap;" title="<?= htmlspecialchars($r['title']) ?>">
                    <?= htmlspecialchars($r['title']) ?>
                  </td>
                  <td>
                    <div style="font-size:12px;font-weight:600;"><?= htmlspecialchars($r['name']) ?></div>
                    <div style="font-size:10px;color:var(--text-muted);"><?= $r['member_id'] ?></div>
                  </td>
                  <td style="font-size:12px;"><?= date('d M', strtotime($r['issue_date'])) ?></td>
                  <td style="font-size:12px;">
                    <?php if ($overdue): ?>
                      <span style="color:#ff4d6d;font-weight:600;">⏰ <?= date('d M', strtotime($r['due_date'])) ?></span>
                    <?php else: ?>
                      <?= date('d M', strtotime($r['due_date'])) ?>
                    <?php endif; ?>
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
