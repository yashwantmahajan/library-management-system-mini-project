<?php
// ============================================================
// Books List — books.php
// ============================================================
session_start();
require_once 'config/db.php';
require_once 'config/helpers.php';

$books = $conn->query("SELECT * FROM books ORDER BY added_on DESC, id DESC");

renderHead('Books');
renderSidebar('books');
?>

<main class="main-content">
  <div class="page-header fade-in">
    <div class="page-title">
      <h1>Book Collection</h1>
      <p>Manage all books in the library</p>
    </div>
    <div class="page-actions">
      <a href="add_book.php" class="btn btn-primary">➕ Add New Book</a>
    </div>
  </div>

  <?php renderFlash(); ?>

  <div class="card fade-in">
    <div class="card-header">
      <h3>📚 All Books</h3>
      <div class="search-bar">
        <span>🔍</span>
        <input type="text" id="tableSearch" placeholder="Search books...">
      </div>
    </div>
    <div class="table-responsive">
      <table>
        <thead>
          <tr>
            <th>#</th>
            <th>Title / Author</th>
            <th>ISBN</th>
            <th>Category</th>
            <th>Total</th>
            <th>Available</th>
            <th>Added On</th>
            <th>Actions</th>
          </tr>
        </thead>
        <tbody>
          <?php if ($books->num_rows === 0): ?>
            <tr id="tableEmpty"><td colspan="8" class="table-empty">No books found. <a href="add_book.php" style="color:var(--accent)">Add one</a>.</td></tr>
          <?php else: ?>
            <?php $i = 1; while ($b = $books->fetch_assoc()): ?>
              <tr class="searchable">
                <td><?= $i++ ?></td>
                <td>
                  <div style="font-weight:600;color:var(--text-primary);"><?= htmlspecialchars($b['title']) ?></div>
                  <div style="font-size:12px;color:var(--text-muted);">by <?= htmlspecialchars($b['author']) ?></div>
                </td>
                <td><span style="font-family:monospace;font-size:12px;color:var(--text-muted);"><?= htmlspecialchars($b['isbn']) ?></span></td>
                <td><span class="badge badge-info"><?= htmlspecialchars($b['category']) ?></span></td>
                <td><?= $b['total_copies'] ?></td>
                <td>
                  <?php if ($b['available_copies'] > 0): ?>
                    <span class="badge badge-success"><?= $b['available_copies'] ?> Available</span>
                  <?php else: ?>
                    <span class="badge badge-danger">Out of Stock</span>
                  <?php endif; ?>
                </td>
                <td><?= date('d M Y', strtotime($b['added_on'])) ?></td>
                <td>
                  <div class="flex-gap">
                    <a href="add_book.php?id=<?= $b['id'] ?>" class="btn btn-outline btn-sm">✏️ Edit</a>
                    <button onclick="confirmDelete('actions/book_action.php?action=delete&id=<?= $b['id'] ?>','<?= addslashes($b['title']) ?>')" class="btn btn-danger btn-sm">🗑️</button>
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
