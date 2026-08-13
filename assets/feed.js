(function () {
  'use strict';

  function updateCounter(textarea) {
    const counterId = textarea.dataset.feedCounter;
    if (!counterId) return;
    const counter = document.getElementById(counterId);
    if (!counter) return;
    const max = Number(textarea.getAttribute('maxlength') || 0);
    counter.textContent = textarea.value.length.toLocaleString() + (max ? ' / ' + max.toLocaleString() : '');
  }

  function resizeTextarea(textarea) {
    textarea.style.height = 'auto';
    textarea.style.height = Math.min(textarea.scrollHeight, 260) + 'px';
  }

  document.querySelectorAll('[data-feed-autogrow]').forEach(function (textarea) {
    function refresh() {
      resizeTextarea(textarea);
      updateCounter(textarea);
    }
    textarea.addEventListener('input', refresh);
    refresh();
  });

  const imageInput = document.querySelector('[data-feed-image-input]');
  const previewWrap = document.getElementById('feedImagePreviewWrap');
  const preview = document.getElementById('feedImagePreview');
  const removeImage = document.getElementById('feedImageRemove');
  let previewUrl = '';

  function clearImage() {
    if (previewUrl) URL.revokeObjectURL(previewUrl);
    previewUrl = '';
    if (imageInput) imageInput.value = '';
    if (preview) preview.removeAttribute('src');
    if (previewWrap) previewWrap.classList.add('d-none');
  }

  if (imageInput && previewWrap && preview) {
    imageInput.addEventListener('change', function () {
      const file = imageInput.files && imageInput.files[0];
      if (!file) return clearImage();
      if (!['image/jpeg', 'image/png', 'image/webp'].includes(file.type)) {
        window.alert('Choose a JPG, PNG, or WEBP image.');
        return clearImage();
      }
      if (file.size > 5 * 1024 * 1024) {
        window.alert('The image must be 5 MB or smaller.');
        return clearImage();
      }
      if (previewUrl) URL.revokeObjectURL(previewUrl);
      previewUrl = URL.createObjectURL(file);
      preview.src = previewUrl;
      previewWrap.classList.remove('d-none');
    });
  }
  if (removeImage) removeImage.addEventListener('click', clearImage);

  document.querySelectorAll('[data-feed-confirm]').forEach(function (form) {
    form.addEventListener('submit', function (event) {
      if (!window.confirm(form.dataset.feedConfirm || 'Continue?')) event.preventDefault();
    });
  });

  document.querySelectorAll('[data-feed-focus-comment]').forEach(function (button) {
    button.addEventListener('click', function () {
      const input = document.getElementById(button.dataset.feedFocusComment || '');
      if (input) input.focus({ preventScroll: false });
    });
  });

  document.querySelectorAll('[data-feed-audience-picker]').forEach(function (picker) {
    const valueInput = picker.querySelector('[data-feed-audience-value]');
    const selectedLabel = picker.querySelector('[data-feed-audience-label]');
    const selectedIcon = picker.querySelector('[data-feed-audience-icon]');
    const options = picker.querySelectorAll('[data-feed-audience-option]');

    options.forEach(function (option) {
      option.addEventListener('click', function () {
        const value = option.dataset.value || '';
        const label = option.dataset.label || option.textContent.trim();
        const icon = option.dataset.icon || 'bi-people-fill';

        if (valueInput) valueInput.value = value;
        if (selectedLabel) selectedLabel.textContent = label;
        if (selectedIcon) selectedIcon.className = 'bi ' + icon;
        options.forEach(function (item) {
          item.classList.toggle('active', item === option);
        });
      });
    });
  });

  document.querySelectorAll('[data-feed-form]').forEach(function (form) {
    form.addEventListener('submit', function (event) {
      if (form.dataset.feedSubmitting === 'true') {
        event.preventDefault();
        return;
      }
      const submit = form.querySelector('button[type="submit"]');
      if (!submit || submit.disabled) return;

      form.dataset.feedSubmitting = 'true';
      submit.disabled = true;
      submit.dataset.originalHtml = submit.innerHTML;
      submit.setAttribute('aria-busy', 'true');

      if (form.hasAttribute('data-feed-compact-submit')) {
        submit.setAttribute('aria-label', form.dataset.feedLoadingLabel || 'Sending…');
        submit.innerHTML = '<span class="spinner-border spinner-border-sm" aria-hidden="true"></span>';
        return;
      }

      const loadingLabel = form.dataset.feedLoadingLabel || 'Posting…';
      submit.innerHTML = '<span class="spinner-border spinner-border-sm" aria-hidden="true"></span> ' + loadingLabel;
    });
  });
})();
