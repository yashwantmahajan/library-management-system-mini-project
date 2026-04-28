<?php
// ============================================================
// Add / Edit Member — add_member.php
// ============================================================
session_start();
require_once 'config/db.php';
require_once 'config/helpers.php';

$id     = (int)($_GET['id'] ?? 0);
$member = null;
$isEdit = false;

if ($id > 0) {
    $res    = $conn->query("SELECT * FROM members WHERE id=$id");
    $member = $res->fetch_assoc();
    $isEdit = (bool)$member;
}

// Auto-generate next member ID
$nextId = 'LIB001';
if (!$isEdit) {
    $last = $conn->query("SELECT member_id FROM members ORDER BY id DESC LIMIT 1")->fetch_assoc();
    if ($last) {
        $num    = (int)substr($last['member_id'], 3) + 1;
        $nextId = 'LIB' . str_pad($num, 3, '0', STR_PAD_LEFT);
    }
}

renderHead($isEdit ? 'Edit Member' : 'Add Member');
renderSidebar('members');
?>

<main class="main-content">
  <div class="page-header fade-in">
    <div class="page-title">
      <h1><?= $isEdit ? '✏️ Edit Member' : '➕ Register Member' ?></h1>
      <p><?= $isEdit ? 'Update member information' : 'Register a new library member' ?></p>
    </div>
    <a href="members.php" class="btn btn-outline">← Back to Members</a>
  </div>

  <?php renderFlash(); ?>

  <div class="card fade-in" style="max-width:800px;">
    <div class="card-header">
      <h3>👤 Member Details</h3>
    </div>
    <div class="card-body">
      <form action="actions/member_action.php" method="POST">
        <input type="hidden" name="action" value="save">
        <input type="hidden" name="id"     value="<?= $id ?>">

        <div class="form-grid">
          <div class="form-group">
            <label class="form-label" for="member_id">Member ID *</label>
            <input type="text" id="member_id" name="member_id" class="form-control" required
              placeholder="LIB001"
              value="<?= htmlspecialchars($member['member_id'] ?? $nextId) ?>">
            <span class="form-text">Auto-generated, you can edit it</span>
          </div>

          <div class="form-group">
            <label class="form-label" for="name">Full Name *</label>
            <input type="text" id="name" name="name" class="form-control" required
              placeholder="Member full name"
              value="<?= htmlspecialchars($member['name'] ?? '') ?>">
          </div>

          <div class="form-group">
            <label class="form-label" for="email">Email Address</label>
            <input type="email" id="email" name="email" class="form-control"
              placeholder="member@email.com"
              value="<?= htmlspecialchars($member['email'] ?? '') ?>">
          </div>

          <div class="form-group">
            <label class="form-label" for="phone">Phone Number</label>
            <input type="text" id="phone" name="phone" class="form-control"
              placeholder="10-digit phone"
              value="<?= htmlspecialchars($member['phone'] ?? '') ?>">
          </div>

          <div class="form-group">
            <label class="form-label" for="status">Status</label>
            <select id="status" name="status" class="form-control">
              <option value="active"   <?= ($member['status'] ?? 'active') === 'active'   ? 'selected' : '' ?>>Active</option>
              <option value="inactive" <?= ($member['status'] ?? '') === 'inactive' ? 'selected' : '' ?>>Inactive</option>
            </select>
          </div>

          <div class="form-group full-width">
            <label class="form-label" for="address">Address</label>
            <textarea id="address" name="address" class="form-control" rows="3"
              placeholder="Member address"><?= htmlspecialchars($member['address'] ?? '') ?></textarea>
          </div>
        </div>

        <div class="form-actions">
          <button type="submit" class="btn btn-primary">
            <?= $isEdit ? '💾 Update Member' : '➕ Register Member' ?>
          </button>
          <a href="members.php" class="btn btn-outline">Cancel</a>
        </div>
      </form>
    </div>
  </div>
</main>

<?php renderFoot(); ?>
