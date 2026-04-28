<?php
// ============================================================
// Members List — members.php
// ============================================================
session_start();
require_once 'config/db.php';
require_once 'config/helpers.php';

$members = $conn->query("SELECT m.*, (SELECT COUNT(*) FROM issue_records ir WHERE ir.member_id=m.id AND ir.status='issued') AS active_issues FROM members m ORDER BY joined_on DESC, id DESC");

renderHead('Members');
renderSidebar('members');
?>

<main class="main-content">
  <div class="page-header fade-in">
    <div class="page-title">
      <h1>Members</h1>
      <p>Manage library members</p>
    </div>
    <div class="page-actions">
      <a href="add_member.php" class="btn btn-primary">➕ Add Member</a>
    </div>
  </div>

  <?php renderFlash(); ?>

  <div class="card fade-in">
    <div class="card-header">
      <h3>👥 All Members</h3>
      <div class="search-bar">
        <span>🔍</span>
        <input type="text" id="tableSearch" placeholder="Search members...">
      </div>
    </div>
    <div class="table-responsive">
      <table>
        <thead>
          <tr>
            <th>#</th>
            <th>Member</th>
            <th>ID</th>
            <th>Contact</th>
            <th>Joined</th>
            <th>Active Issues</th>
            <th>Status</th>
            <th>Actions</th>
          </tr>
        </thead>
        <tbody>
          <?php if ($members->num_rows === 0): ?>
            <tr><td colspan="8" class="table-empty">No members yet. <a href="add_member.php" style="color:var(--accent)">Register one</a>.</td></tr>
          <?php else: ?>
            <?php $i = 1; while ($m = $members->fetch_assoc()): ?>
              <tr class="searchable">
                <td><?= $i++ ?></td>
                <td>
                  <div class="member-chip">
                    <div class="avatar"><?= initials($m['name']) ?></div>
                    <div>
                      <div style="font-weight:600;"><?= htmlspecialchars($m['name']) ?></div>
                      <div style="font-size:11px;color:var(--text-muted);"><?= htmlspecialchars($m['email']) ?></div>
                    </div>
                  </div>
                </td>
                <td><span class="badge badge-info"><?= $m['member_id'] ?></span></td>
                <td><?= htmlspecialchars($m['phone']) ?></td>
                <td><?= date('d M Y', strtotime($m['joined_on'])) ?></td>
                <td>
                  <?php if ($m['active_issues'] > 0): ?>
                    <span class="badge badge-warning"><?= $m['active_issues'] ?> Book(s)</span>
                  <?php else: ?>
                    <span class="badge badge-muted">None</span>
                  <?php endif; ?>
                </td>
                <td>
                  <?= $m['status'] === 'active'
                    ? '<span class="badge badge-success">● Active</span>'
                    : '<span class="badge badge-muted">○ Inactive</span>' ?>
                </td>
                <td>
                  <div class="flex-gap">
                    <a href="add_member.php?id=<?= $m['id'] ?>" class="btn btn-outline btn-sm">✏️ Edit</a>
                    <button onclick="confirmDelete('actions/member_action.php?action=delete&id=<?= $m['id'] ?>','<?= addslashes($m['name']) ?>')" class="btn btn-danger btn-sm">🗑️</button>
                  </div>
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

<?php renderDeleteModal(); renderFoot(); ?>
