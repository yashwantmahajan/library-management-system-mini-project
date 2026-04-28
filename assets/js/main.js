// ============================================================
// Library Management System — Main JavaScript
// ============================================================

document.addEventListener('DOMContentLoaded', function () {

  // ---- Live table search ----
  const searchInput = document.getElementById('tableSearch');
  if (searchInput) {
    searchInput.addEventListener('input', function () {
      const query = this.value.toLowerCase().trim();
      const rows  = document.querySelectorAll('tbody tr.searchable');
      let visible = 0;
      rows.forEach(row => {
        const text = row.textContent.toLowerCase();
        const show = text.includes(query);
        row.style.display = show ? '' : 'none';
        if (show) visible++;
      });
      const empty = document.getElementById('tableEmpty');
      if (empty) empty.style.display = visible === 0 ? '' : 'none';
    });
  }

  // ---- Auto-dismiss alerts ----
  const alerts = document.querySelectorAll('.alert[data-auto-dismiss]');
  alerts.forEach(alert => {
    setTimeout(() => {
      alert.style.transition = 'opacity 0.5s';
      alert.style.opacity    = '0';
      setTimeout(() => alert.remove(), 500);
    }, 3500);
  });

  // ---- Confirm modal ----
  window.confirmDelete = function (url, name) {
    const overlay = document.getElementById('deleteModal');
    const msgEl   = document.getElementById('deleteModalMsg');
    const confirmBtn = document.getElementById('deleteConfirmBtn');
    if (!overlay) return;
    if (msgEl) msgEl.textContent = `Are you sure you want to delete "${name}"? This action cannot be undone.`;
    confirmBtn.onclick = () => { window.location.href = url; };
    overlay.classList.add('active');
  };

  window.closeModal = function (id) {
    const overlay = document.getElementById(id || 'deleteModal');
    if (overlay) overlay.classList.remove('active');
  };

  // Close modal on overlay click
  document.querySelectorAll('.modal-overlay').forEach(overlay => {
    overlay.addEventListener('click', function (e) {
      if (e.target === this) this.classList.remove('active');
    });
  });

  // ---- Animate stat card numbers ----
  function animateCount(el) {
    const target  = parseInt(el.getAttribute('data-target')) || 0;
    const duration = 900;
    const step     = target / (duration / 16);
    let current   = 0;
    const timer = setInterval(() => {
      current += step;
      if (current >= target) { current = target; clearInterval(timer); }
      el.textContent = Math.floor(current).toLocaleString('en-IN');
    }, 16);
  }

  document.querySelectorAll('[data-target]').forEach(el => animateCount(el));

  // ---- Set issue due_date default (+14 days) ----
  const issueDateInput = document.getElementById('issue_date');
  const dueDateInput   = document.getElementById('due_date');
  if (issueDateInput && dueDateInput) {
    function updateDueDate() {
      const base = new Date(issueDateInput.value || new Date());
      base.setDate(base.getDate() + 14);
      dueDateInput.value = base.toISOString().split('T')[0];
    }
    if (!issueDateInput.value) {
      const today = new Date().toISOString().split('T')[0];
      issueDateInput.value = today;
    }
    updateDueDate();
    issueDateInput.addEventListener('change', updateDueDate);
  }

  // ---- Fine calculator preview ----
  const returnDateInput = document.getElementById('return_date');
  const finePreview     = document.getElementById('finePreview');
  if (returnDateInput && finePreview) {
    const dueDateVal = returnDateInput.getAttribute('data-due');
    returnDateInput.addEventListener('change', function () {
      if (!dueDateVal) return;
      const due    = new Date(dueDateVal);
      const ret    = new Date(this.value);
      const diff   = Math.floor((ret - due) / (1000 * 60 * 60 * 24));
      const fine   = diff > 0 ? diff * 5 : 0;
      finePreview.textContent = diff > 0
        ? `⚠️ Overdue by ${diff} day(s) — Fine: ₹${fine.toFixed(2)}`
        : `✅ Returned on time — No fine`;
      finePreview.className = `form-text ${diff > 0 ? 'text-danger' : 'text-success'}`;
    });
    if (returnDateInput.value) returnDateInput.dispatchEvent(new Event('change'));
  }

  // ---- Active nav link highlight ----
  const currentPage = window.location.pathname.split('/').pop() || 'index.php';
  document.querySelectorAll('.nav-link').forEach(link => {
    if (link.getAttribute('href') === currentPage) link.classList.add('active');
  });

});

// helper colours for form-text
document.head.insertAdjacentHTML('beforeend', `<style>
  .text-danger { color: #ff4d6d !important; }
  .text-success { color: #22d3a5 !important; }
</style>`);
