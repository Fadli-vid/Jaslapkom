/* ==========================================================================
   Jaslapkom Portal Admin & Staff — Lightweight Native JS (Zero jQuery)
   ========================================================================== */
(function () {
  // 1. Profile Popover
  var profileBtn = document.getElementById('uProfileBtn');
  var profilePop = document.getElementById('uProfilePopover');
  if (profileBtn && profilePop) {
    profileBtn.addEventListener('click', function (e) {
      e.stopPropagation();
      var open = profilePop.classList.toggle('is-open');
      profileBtn.setAttribute('aria-expanded', open ? 'true' : 'false');
    });
    document.addEventListener('click', function (e) {
      if (!profilePop.contains(e.target) && e.target !== profileBtn) {
        profilePop.classList.remove('is-open');
        profileBtn.setAttribute('aria-expanded', 'false');
      }
    });
  }

  // 2. Native Modal Open / Close
  function openModal(id) {
    var modal = document.getElementById(id);
    if (!modal) return;
    modal.classList.add('is-open');
    document.body.style.overflow = 'hidden';
  }

  function closeModal(modal) {
    if (!modal) return;
    modal.classList.remove('is-open');
    if (!document.querySelector('.p-modal-backdrop.is-open')) {
      document.body.style.overflow = '';
    }
  }

  document.addEventListener('click', function (e) {
    var opener = e.target.closest('[data-modal-open]');
    if (opener) {
      e.preventDefault();
      openModal(opener.getAttribute('data-modal-open'));
      return;
    }

    var closer = e.target.closest('[data-modal-close]');
    if (closer) {
      e.preventDefault();
      closeModal(closer.closest('.p-modal-backdrop'));
      return;
    }

    if (e.target.classList && e.target.classList.contains('p-modal-backdrop')) {
      closeModal(e.target);
    }
  });

  document.addEventListener('keydown', function (e) {
    if (e.key === 'Escape') {
      document.querySelectorAll('.p-modal-backdrop.is-open').forEach(closeModal);
    }
  });

  // 3. Instant Table Search (replaces jQuery DataTables)
  document.querySelectorAll('[data-table-search]').forEach(function (input) {
    var tableId = input.getAttribute('data-table-search');
    var table = document.getElementById(tableId);
    if (!table) return;
    var tbody = table.querySelector('tbody');
    if (!tbody) return;

    input.addEventListener('input', function () {
      var q = input.value.trim().toLowerCase();
      Array.prototype.forEach.call(tbody.rows, function (row) {
        var text = (row.textContent || '').toLowerCase();
        row.style.display = q === '' || text.indexOf(q) !== -1 ? '' : 'none';
      });
    });
  });

  // 4. Drag-and-Drop Reorder ([data-reorder-url])
  document.querySelectorAll('[data-reorder-url]').forEach(function (container) {
    var url = container.getAttribute('data-reorder-url');
    var csrf = container.getAttribute('data-csrf') || '';
    if (!url) return;

    var draggedEl = null;
    var statusTimer = null;

    var showStatus = function (text, isError) {
      var badge = document.getElementById('reorderStatusToast');
      if (!badge) {
        badge = document.createElement('div');
        badge.id = 'reorderStatusToast';
        badge.className = 'p-reorder-toast';
        document.body.appendChild(badge);
      }
      badge.textContent = text;
      badge.classList.toggle('is-error', !!isError);
      badge.classList.add('is-visible');
      clearTimeout(statusTimer);
      statusTimer = setTimeout(function () {
        badge.classList.remove('is-visible');
      }, 2200);
    };

    var refreshSlideBadges = function () {
      var items = container.querySelectorAll('[data-reorder-id]');
      items.forEach(function (item, idx) {
        var slideBadge = item.querySelector('[data-slide-badge]');
        if (slideBadge) {
          slideBadge.textContent = 'Slide #' + (idx + 1);
        }
      });
    };

    var persistOrder = function () {
      var ids = [];
      container.querySelectorAll('[data-reorder-id]').forEach(function (item) {
        var id = parseInt(item.getAttribute('data-reorder-id') || '0', 10);
        if (id > 0) ids.push(id);
      });
      if (!ids.length) return;

      var body = new FormData();
      body.append('_token', csrf);
      body.append('order', JSON.stringify(ids));

      fetch(url, {
        method: 'POST',
        body: body,
        credentials: 'same-origin',
        headers: { 'X-Requested-With': 'XMLHttpRequest' }
      })
        .then(function (res) {
          return res.json().catch(function () { return {}; }).then(function (data) {
            if (!res.ok || !data || !data.ok) {
              throw new Error((data && data.error) ? data.error : ('Gagal menyimpan urutan (HTTP ' + res.status + ')'));
            }
            return data;
          });
        })
        .then(function () {
          refreshSlideBadges();
          showStatus('Urutan tersimpan', false);
        })
        .catch(function (err) {
          showStatus((err && err.message) ? err.message : 'Gagal menyimpan urutan', true);
        });
    };

    container.addEventListener('dragstart', function (e) {
      var item = e.target.closest('[data-reorder-id]');
      if (!item || !container.contains(item)) return;
      draggedEl = item;
      item.classList.add('is-dragging');
      if (e.dataTransfer) {
        e.dataTransfer.effectAllowed = 'move';
        e.dataTransfer.setData('text/plain', item.getAttribute('data-reorder-id') || '');
      }
    });

    container.addEventListener('dragover', function (e) {
      if (!draggedEl) return;
      e.preventDefault();
      var target = e.target.closest('[data-reorder-id]');
      if (!target || target === draggedEl || !container.contains(target)) return;

      var rect = target.getBoundingClientRect();
      var after = (e.clientY - rect.top) > (rect.height / 2);
      if (after) {
        container.insertBefore(draggedEl, target.nextSibling);
      } else {
        container.insertBefore(draggedEl, target);
      }
    });

    container.addEventListener('dragend', function () {
      if (!draggedEl) return;
      draggedEl.classList.remove('is-dragging');
      draggedEl = null;
      persistOrder();
    });
  });

  window.PortalUI = { openModal: openModal, closeModal: closeModal };
})();
