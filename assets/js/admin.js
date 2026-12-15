(function () {
  'use strict';

  var box = document.querySelector('[data-photos]');

  if (!box || !window.wp || !window.wp.media) {
    return;
  }

  var input = box.querySelector('[data-photos-input]');
  var list = box.querySelector('[data-photos-list]');
  var add = box.querySelector('[data-photos-add]');
  var max = parseInt(box.getAttribute('data-max'), 10) || 9;
  var items = [];

  Array.prototype.forEach.call(list.querySelectorAll('[data-id]'), function (li) {
    items.push({
      id: parseInt(li.getAttribute('data-id'), 10),
      url: li.getAttribute('data-url') || ''
    });
  });

  var sync = function () {
    input.value = items.map(function (item) {
      return item.id;
    }).join(',');
    add.disabled = items.length >= max;
    add.textContent = items.length >= max ? '已选满 ' + max + ' 张' : '选图片（已选 ' + items.length + ' / ' + max + '）';
  };

  var render = function () {
    list.innerHTML = '';

    items.forEach(function (item, index) {
      var li = document.createElement('li');
      var img = document.createElement('img');
      var remove = document.createElement('button');

      li.setAttribute('data-id', item.id);
      li.setAttribute('data-url', item.url);
      img.src = item.url;
      img.alt = '';
      remove.type = 'button';
      remove.className = 'kuaieat-photos__remove';
      remove.setAttribute('aria-label', '移除第 ' + (index + 1) + ' 张');
      remove.textContent = '×';

      li.appendChild(img);
      li.appendChild(remove);
      list.appendChild(li);
    });

    sync();
  };

  list.addEventListener('click', function (event) {
    var button = event.target.closest ? event.target.closest('.kuaieat-photos__remove') : null;

    if (!button) {
      return;
    }

    var li = button.closest('[data-id]');
    var id = parseInt(li.getAttribute('data-id'), 10);
    items = items.filter(function (item) {
      return item.id !== id;
    });
    render();
  });

  add.addEventListener('click', function () {
    var frame = window.wp.media({
      title: '选图片',
      button: { text: '加进去' },
      multiple: 'add',
      library: { type: 'image' }
    });

    frame.on('select', function () {
      var selection = frame.state().get('selection');

      selection.each(function (attachment) {
        if (items.length >= max) {
          return;
        }

        var data = attachment.toJSON();
        var exists = items.some(function (item) {
          return item.id === data.id;
        });

        if (exists) {
          return;
        }

        items.push({
          id: data.id,
          url: data.sizes && data.sizes.thumbnail ? data.sizes.thumbnail.url : data.url
        });
      });

      render();
    });

    frame.open();
  });

  sync();
})();
