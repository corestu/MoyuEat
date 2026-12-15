(function () {
  'use strict';

  var initBox = function (photosBox) {
    var input = photosBox.querySelector('[data-photos-input]');
    var list = photosBox.querySelector('[data-photos-list]');
    var urlInput = photosBox.querySelector('[data-photos-url]');
    var add = photosBox.querySelector('[data-photos-add]');
    var count = photosBox.querySelector('[data-photos-count]');
    var msg = photosBox.querySelector('[data-photos-msg]');

    if (photosBox.getAttribute('data-photos-ready') || !input || !list || !urlInput || !add) {
      return;
    }

    photosBox.setAttribute('data-photos-ready', '1');

    var max = parseInt(photosBox.getAttribute('data-max'), 10) || 9;
    var dragging = null;
    var overItem = null;

    var setMsg = function (text, isError) {
      if (!msg) {
        return;
      }
      msg.textContent = text || '';
      msg.classList.toggle('is-error', !!isError);
    };

    var getUrls = function () {
      return Array.prototype.map.call(list.querySelectorAll('li[data-url]'), function (li) {
        return li.getAttribute('data-url');
      }).filter(Boolean);
    };

    var sync = function () {
      var urls = getUrls();
      input.value = JSON.stringify(urls);
      add.disabled = urls.length >= max;
      if (count) {
        count.textContent = '已添加 ' + Math.min(urls.length, max) + ' / ' + max + ' 张 · 拖拽缩略图调整顺序';
      }
    };

    var makeItem = function (url, index) {
      var li = document.createElement('li');
      var img = document.createElement('img');
      var remove = document.createElement('button');

      li.setAttribute('data-url', url);
      li.setAttribute('draggable', 'true');
      img.src = url;
      img.alt = '';
      img.setAttribute('draggable', 'false');
      remove.type = 'button';
      remove.className = 'kuaieat-photos__remove';
      remove.setAttribute('aria-label', '移除第 ' + (index + 1) + ' 张');
      remove.textContent = '×';

      li.appendChild(img);
      li.appendChild(remove);

      return li;
    };

    var render = function (urls) {
      list.innerHTML = '';
      urls.slice(0, max).forEach(function (url, index) {
        list.appendChild(makeItem(url, index));
      });
      sync();
    };

    var addUrl = function () {
      var raw = urlInput.value.trim();

      if (!raw) {
        setMsg('先粘贴一个图片外链', true);
        urlInput.focus();
        return;
      }

      var normalized;
      try {
        var parsed = new URL(raw);
        if (parsed.protocol !== 'http:' && parsed.protocol !== 'https:') {
          throw new Error('protocol');
        }
        normalized = parsed.href;
      } catch (error) {
        setMsg('图片外链要以 http:// 或 https:// 开头', true);
        urlInput.focus();
        return;
      }

      var urls = getUrls();
      if (urls.indexOf(normalized) !== -1) {
        setMsg('这张图已经加过了', true);
        urlInput.focus();
        return;
      }
      if (urls.length >= max) {
        setMsg('最多 ' + max + ' 张', true);
        return;
      }

      urls.push(normalized);
      render(urls);
      urlInput.value = '';
      setMsg('', false);
      urlInput.focus();
    };

    list.addEventListener('click', function (event) {
      var button = event.target.closest ? event.target.closest('.kuaieat-photos__remove') : null;

      if (!button) {
        return;
      }

      var li = button.closest('li[data-url]');
      if (li) {
        li.parentNode.removeChild(li);
      }
      sync();
      setMsg('', false);
    });

    add.addEventListener('click', addUrl);

    urlInput.addEventListener('keydown', function (event) {
      if ('Enter' === event.key) {
        event.preventDefault();
        addUrl();
      }
    });

    list.addEventListener('dragstart', function (event) {
      var li = event.target.closest ? event.target.closest('li[data-url]') : null;

      if (!li) {
        return;
      }

      dragging = li;
      overItem = null;
      li.classList.add('is-dragging');

      if (event.dataTransfer) {
        event.dataTransfer.effectAllowed = 'move';
        event.dataTransfer.setData('text/plain', li.getAttribute('data-url') || '');
      }
    });

    list.addEventListener('dragover', function (event) {
      if (!dragging) {
        return;
      }
      event.preventDefault();
      if (event.dataTransfer) {
        event.dataTransfer.dropEffect = 'move';
      }

      var hover = event.target.closest ? event.target.closest('li[data-url]') : null;
      if (hover && hover !== dragging) {
        overItem = hover;
      }
    });

    list.addEventListener('drop', function (event) {
      if (!dragging) {
        return;
      }
      event.preventDefault();

      var target = overItem || (event.target.closest ? event.target.closest('li[data-url]') : null);
      if (target && target !== dragging) {
        var items = Array.prototype.slice.call(list.children);
        var from = items.indexOf(dragging);
        var to = items.indexOf(target);

        if (from < to) {
          list.insertBefore(dragging, target.nextSibling);
        } else {
          list.insertBefore(dragging, target);
        }
      }

      dragging.classList.remove('is-dragging');
      dragging = null;
      overItem = null;
      sync();
    });

    list.addEventListener('dragend', function () {
      if (dragging) {
        dragging.classList.remove('is-dragging');
        dragging = null;
      }
      overItem = null;
      sync();
    });

    photosBox.kuaieatPhotosReset = function () {
      render([]);
      setMsg('', false);
    };

    photosBox.kuaieatPhotosSet = function (urls) {
      render(Array.isArray(urls) ? urls : []);
      setMsg('', false);
    };

    render(getUrls());
  };

  Array.prototype.forEach.call(document.querySelectorAll('[data-photos]'), initBox);
})();
