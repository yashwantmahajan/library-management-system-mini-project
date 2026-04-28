<?php
// ============================================================
// Add / Edit Book — add_book.php
// ============================================================
session_start();
require_once 'config/db.php';
require_once 'config/helpers.php';

$id   = (int)($_GET['id'] ?? 0);
$book = null;
$isEdit = false;

if ($id > 0) {
    $res = $conn->query("SELECT * FROM books WHERE id=$id");
    $book = $res->fetch_assoc();
    $isEdit = (bool)$book;
}

renderHead($isEdit ? 'Edit Book' : 'Add Book');
renderSidebar('books');
?>

<main class="main-content">
  <div class="page-header fade-in">
    <div class="page-title">
      <h1><?= $isEdit ? '✏️ Edit Book' : '➕ Add New Book' ?></h1>
      <p><?= $isEdit ? 'Update book details' : 'Add a new book to the library collection' ?></p>
    </div>
    <a href="books.php" class="btn btn-outline">← Back to Books</a>
  </div>

  <?php renderFlash(); ?>

  <div class="card fade-in" style="max-width:800px;">
    <div class="card-header">
      <h3>📚 Book Details</h3>
    </div>
    <div class="card-body">
      <form action="actions/book_action.php" method="POST">
        <input type="hidden" name="action" value="save">
        <input type="hidden" name="id"     value="<?= $id ?>">

        <div class="form-grid">
          <div class="form-group">
            <label class="form-label" for="isbn">ISBN *</label>
            <input type="text" id="isbn" name="isbn" class="form-control" required
              placeholder="978-0-00-000000-0"
              value="<?= htmlspecialchars($book['isbn'] ?? '') ?>">
          </div>

          <div class="form-group">
            <label class="form-label" for="title">Book Title *</label>
            <input type="text" id="title" name="title" class="form-control" required
              placeholder="Enter book title"
              value="<?= htmlspecialchars($book['title'] ?? '') ?>">
          </div>

          <div class="form-group">
            <label class="form-label" for="author">Author *</label>
            <input type="text" id="author" name="author" class="form-control" required
              placeholder="Author name"
              value="<?= htmlspecialchars($book['author'] ?? '') ?>">
          </div>

          <div class="form-group">
            <label class="form-label" for="category">Category *</label>
            <select id="category" name="category" class="form-control" required>
              <option value="">-- Select Category --</option>
              <?php
              $cats = ['Fiction','Dystopian','Science Fiction','History','Self-Help','Technology','Biography','Children','Poetry','Reference','Other'];
              foreach ($cats as $cat):
                $sel = ($book['category'] ?? '') === $cat ? 'selected' : '';
              ?>
                <option value="<?= $cat ?>" <?= $sel ?>><?= $cat ?></option>
              <?php endforeach; ?>
            </select>
          </div>

          <div class="form-group">
            <label class="form-label" for="publisher">Publisher</label>
            <input type="text" id="publisher" name="publisher" class="form-control"
              placeholder="Publisher name"
              value="<?= htmlspecialchars($book['publisher'] ?? '') ?>">
          </div>

          <div class="form-group">
            <label class="form-label" for="total_copies">Total Copies *</label>
            <input type="number" id="total_copies" name="total_copies" class="form-control"
              min="1" required placeholder="1"
              value="<?= $book['total_copies'] ?? 1 ?>">
          </div>

          <?php if ($isEdit): ?>
          <div class="form-group">
            <label class="form-label" for="available_copies">Available Copies</label>
            <input type="number" id="available_copies" name="available_copies" class="form-control"
              min="0" max="<?= $book['total_copies'] ?>"
              value="<?= $book['available_copies'] ?? 1 ?>">
            <span class="form-text">Cannot exceed total copies</span>
          </div>
          <?php endif; ?>
        </div>

        <div class="form-actions">
          <button type="submit" class="btn btn-primary">
            <?= $isEdit ? '💾 Update Book' : '➕ Add Book' ?>
          </button>
          <a href="books.php" class="btn btn-outline">Cancel</a>
        </div>
      </form>
    </div>
  </div>
</main>

<?php renderFoot(); ?>
