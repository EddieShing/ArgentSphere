
(function(){
  'use strict';
  document.querySelectorAll('[data-as-clickable-card]').forEach(function(card){
    const target = card.getAttribute('data-as-target');
    if (!target) return;
    card.style.cursor = 'pointer';
    card.addEventListener('click', function(e){
      if (e.target.closest('a, button, input, textarea, select, label')) return;
      window.location.href = target;
    });
  });
})();


(function(){
  'use strict';
  function moveModalsToBody(){
    document.querySelectorAll('.modal').forEach(function(modal){
      if (modal.parentElement !== document.body) {
        document.body.appendChild(modal);
      }
    });
  }
  if (document.readyState === 'loading') {
    document.addEventListener('DOMContentLoaded', moveModalsToBody, {once:true});
  } else {
    moveModalsToBody();
  }
  document.addEventListener('hidden.bs.modal', function(){
    if (!document.querySelector('.modal.show')) {
      document.querySelectorAll('.modal-backdrop').forEach(function(backdrop){
        backdrop.remove();
      });
      document.body.classList.remove('modal-open');
      document.body.style.removeProperty('overflow');
      document.body.style.removeProperty('padding-right');
    }
  });
})();

/* ArgentSphere v26: desktop sidebar memory and layout safety. */
(function () {
  'use strict';
  var desktopToggle = document.getElementById('asDesktopSidebarToggle');
  if (!desktopToggle) return;
  var storageKey = 'argentsphere.sidebar.collapsed';

  function isDesktop() {
    return window.matchMedia('(min-width: 992px)').matches;
  }

  function applyState(collapsed) {
    document.documentElement.classList.toggle('as-sidebar-collapsed', collapsed && isDesktop());
    desktopToggle.setAttribute('aria-expanded', collapsed ? 'false' : 'true');
    desktopToggle.setAttribute('aria-label', collapsed ? 'Show navigation' : 'Hide navigation');
    desktopToggle.title = collapsed ? 'Show navigation' : 'Hide navigation';
  }

  var saved = false;
  try { saved = localStorage.getItem(storageKey) === '1'; } catch (error) {}
  applyState(saved);

  desktopToggle.addEventListener('click', function () {
    if (!isDesktop()) return;
    var collapsed = !document.documentElement.classList.contains('as-sidebar-collapsed');
    applyState(collapsed);
    try { localStorage.setItem(storageKey, collapsed ? '1' : '0'); } catch (error) {}
  });

  window.addEventListener('resize', function () {
    var collapsed = false;
    try { collapsed = localStorage.getItem(storageKey) === '1'; } catch (error) {}
    applyState(collapsed);
  });
})();

/* ArgentSphere v27: Enter submits discussion forms; Alt+Enter inserts a line break. */
(function () {
  'use strict';

  function insertLineBreak(textarea) {
    var start = typeof textarea.selectionStart === 'number' ? textarea.selectionStart : textarea.value.length;
    var end = typeof textarea.selectionEnd === 'number' ? textarea.selectionEnd : start;
    if (typeof textarea.setRangeText === 'function') {
      textarea.setRangeText('\n', start, end, 'end');
    } else {
      textarea.value = textarea.value.slice(0, start) + '\n' + textarea.value.slice(end);
      textarea.selectionStart = textarea.selectionEnd = start + 1;
    }
    textarea.dispatchEvent(new Event('input', { bubbles: true }));
  }

  document.querySelectorAll('form[data-enter-submit]').forEach(function (form) {
    form.querySelectorAll('textarea[data-enter-submit-input]').forEach(function (textarea) {
      textarea.addEventListener('keydown', function (event) {
        if (event.key !== 'Enter' || event.isComposing || event.repeat) return;

        if (event.altKey) {
          event.preventDefault();
          insertLineBreak(textarea);
          return;
        }

        // Preserve optional keyboard-friendly line breaks while keeping plain Enter as Send/Post.
        if (event.shiftKey || event.ctrlKey || event.metaKey) return;

        event.preventDefault();
        var submitter = form.querySelector('button[type="submit"]:not([disabled]), input[type="submit"]:not([disabled]), button:not([type]):not([disabled])');
        if (typeof form.requestSubmit === 'function') {
          if (submitter) form.requestSubmit(submitter);
          else form.requestSubmit();
        } else if (submitter) {
          submitter.click();
        } else if (!form.reportValidity || form.reportValidity()) {
          form.submit();
        }
      });
    });
  });
})();
