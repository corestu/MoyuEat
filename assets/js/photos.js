(() => {
  'use strict';

  function initPhotos(box) {
    if (box.dataset.photosReady) return;

    box.dataset.photosReady = 'true';
    const input = box.querySelector('[data-photos-input]');
    const list = box.querySelector('[data-photos-list]');
    const urlInput = box.querySelector('[data-photos-url]');
    const add = box.querySelector('[data-photos-add]');
    const count = box.querySelector('[data-photos-count]');
    const message = box.querySelector('[data-photos-msg]');
    const max = Number(box.dataset.max) || 9;
    let dragging;

    const items = () => [...list.children];

    function sync() {
      const photos = items();
      input.value = JSON.stringify(photos.map((item) => item.dataset.url));
      add.disabled = photos.length >= max;
      count.textContent = photos.length + ' / ' + max + ' 张 · 第一张作封面';
      photos.forEach((item, index) => {
        const move = item.querySelector('[data-photo-move]');
        move.hidden = index === 0;
        move.setAttribute('aria-label', '将第 ' + (index + 1) + ' 张照片前移');
        item.querySelector('[data-photo-remove]').setAttribute('aria-label', '移除第 ' + (index + 1) + ' 张照片');
      });
    }

    function appendPhoto(url) {
      const item = document.createElement('li');
      item.dataset.url = url;
      item.draggable = true;
      const image = new Image();
      image.alt = '';
      image.loading = 'lazy';
      image.decoding = 'async';
      image.draggable = false;
      image.src = url;
      const move = document.createElement('button');
      move.type = 'button';
      move.className = 'kuaieat-photos__move';
      move.dataset.photoMove = '';
      move.textContent = '←';
      const remove = document.createElement('button');
      remove.type = 'button';
      remove.className = 'kuaieat-photos__remove';
      remove.dataset.photoRemove = '';
      remove.textContent = '×';
      item.append(image, move, remove);
      list.append(item);
    }

    function addUrl() {
      let url;
      try {
        url = new URL(urlInput.value.trim());
        if (url.protocol !== 'http:' && url.protocol !== 'https:') throw new Error();
      } catch {
        message.textContent = '请填写以 http:// 或 https:// 开头的图片链接。';
        message.classList.add('is-error');
        urlInput.focus();
        return false;
      }

      if (items().some((item) => item.dataset.url === url.href) || list.children.length >= max) {
        message.textContent = list.children.length >= max ? '最多添加 ' + max + ' 张。' : '这张照片已经添加了。';
        message.classList.add('is-error');
        urlInput.focus();
        return false;
      }

      appendPhoto(url.href);
      sync();
      urlInput.value = '';
      message.textContent = '';
      message.classList.remove('is-error');
      urlInput.focus();
      return true;
    }

    add.addEventListener('click', addUrl);
    urlInput.addEventListener('keydown', (event) => {
      if (event.key !== 'Enter') return;
      event.preventDefault();
      addUrl();
    });

    list.addEventListener('click', (event) => {
      const button = event.target.closest('button');
      if (!button) return;
      const item = button.closest('li');

      if (button.hasAttribute('data-photo-remove')) {
        const neighbor = item.nextElementSibling || item.previousElementSibling;
        item.remove();
        sync();
        (neighbor?.querySelector('[data-photo-remove]') || urlInput).focus();
      } else if (item.previousElementSibling) {
        list.insertBefore(item, item.previousElementSibling);
        sync();
        (button.hidden ? item.querySelector('[data-photo-remove]') : button).focus();
      }
      message.textContent = '';
    });

    list.addEventListener('dragstart', (event) => {
      dragging = event.target.closest('li');
      if (!dragging) return;
      dragging.classList.add('is-dragging');
      event.dataTransfer.setData('text/plain', dragging.dataset.url);
      event.dataTransfer.effectAllowed = 'move';
    });

    list.addEventListener('dragover', (event) => {
      if (dragging) event.preventDefault();
    });

    list.addEventListener('drop', (event) => {
      if (!dragging) return;
      event.preventDefault();
      const target = event.target.closest('li');
      if (target && target !== dragging) {
        const movingForward = items().indexOf(dragging) < items().indexOf(target);
        list.insertBefore(dragging, movingForward ? target.nextElementSibling : target);
        sync();
      }
    });

    list.addEventListener('dragend', () => {
      dragging?.classList.remove('is-dragging');
      dragging = null;
    });

    box.kuaieatAddPendingPhoto = () => !urlInput.value.trim() || addUrl();
    JSON.parse(input.value).slice(0, max).forEach(appendPhoto);
    sync();
  }

  window.kuaieatInitPhotos = initPhotos;
  document.querySelectorAll('[data-photos]').forEach(initPhotos);
})();
