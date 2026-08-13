(function () {
  'use strict';
  const fields = document.querySelectorAll('textarea.mention-enabled[data-mention-context][data-mention-id]');
  fields.forEach(function (field) {
    const host = field.parentElement;
    if (!host) return;
    host.style.position = 'relative';
    const menu = document.createElement('div');
    menu.className = 'list-group shadow-sm mention-menu d-none';
    menu.style.position = 'absolute';
    menu.style.left = '0';
    menu.style.right = '0';
    menu.style.top = (field.offsetTop + field.offsetHeight + 4) + 'px';
    menu.style.zIndex = '1080';
    menu.style.maxHeight = '240px';
    menu.style.overflowY = 'auto';
    host.appendChild(menu);
    let timer = null;
    let activeIndex = -1;
    let currentToken = null;

    function closeMenu() {
      menu.classList.add('d-none');
      menu.innerHTML = '';
      activeIndex = -1;
      currentToken = null;
    }

    function tokenAtCursor() {
      const cursor = field.selectionStart || 0;
      const before = field.value.slice(0, cursor);
      const match = before.match(/(^|\s)@([A-Za-z0-9._-]{0,50})$/);
      if (!match) return null;
      return { query: match[2], start: cursor - match[2].length - 1, end: cursor };
    }

    function choose(username) {
      if (!currentToken) return;
      const value = field.value;
      field.value = value.slice(0, currentToken.start) + '@' + username + ' ' + value.slice(currentToken.end);
      const cursor = currentToken.start + username.length + 2;
      field.focus();
      field.setSelectionRange(cursor, cursor);
      closeMenu();
    }

    function render(users) {
      menu.innerHTML = '';
      if (!Array.isArray(users) || users.length === 0) { closeMenu(); return; }
      users.forEach(function (user, index) {
        const button = document.createElement('button');
        button.type = 'button';
        button.className = 'list-group-item list-group-item-action py-2';
        button.innerHTML = '<strong>@' + escapeHtml(user.username) + '</strong><span class="d-block small text-muted">' + escapeHtml(user.name) + ' · ' + escapeHtml(user.context) + '</span>';
        button.addEventListener('mousedown', function (event) { event.preventDefault(); choose(user.username); });
        menu.appendChild(button);
      });
      menu.classList.remove('d-none');
      activeIndex = -1;
    }

    function escapeHtml(value) {
      const div = document.createElement('div');
      div.textContent = String(value || '');
      return div.innerHTML;
    }

    async function search() {
      currentToken = tokenAtCursor();
      if (!currentToken) { closeMenu(); return; }
      const basePath = window.argentBasePath || '';
      const url = basePath + 'mention_users_api.php?context=' + encodeURIComponent(field.dataset.mentionContext) + '&id=' + encodeURIComponent(field.dataset.mentionId) + '&q=' + encodeURIComponent(currentToken.query);
      try {
        const response = await fetch(url, { headers: { Accept: 'application/json' }, cache: 'no-store' });
        const data = await response.json();
        if (!response.ok || !data.ok) { closeMenu(); return; }
        render(data.users || []);
      } catch (error) { closeMenu(); }
    }

    field.addEventListener('input', function () { clearTimeout(timer); timer = setTimeout(search, 180); });
    field.addEventListener('click', function () { clearTimeout(timer); timer = setTimeout(search, 50); });
    field.addEventListener('keydown', function (event) {
      if (menu.classList.contains('d-none')) return;
      const items = Array.from(menu.querySelectorAll('button'));
      if (!items.length) return;
      if (event.key === 'ArrowDown' || event.key === 'ArrowUp') {
        event.preventDefault();
        activeIndex = event.key === 'ArrowDown' ? (activeIndex + 1) % items.length : (activeIndex - 1 + items.length) % items.length;
        items.forEach(function (item, index) { item.classList.toggle('active', index === activeIndex); });
      } else if ((event.key === 'Enter' || event.key === 'Tab') && activeIndex >= 0) {
        event.preventDefault();
        const username = items[activeIndex].querySelector('strong').textContent.replace(/^@/, '');
        choose(username);
      } else if (event.key === 'Escape') closeMenu();
    });
    field.addEventListener('blur', function () { setTimeout(closeMenu, 150); });
  });
})();
