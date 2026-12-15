(function () {
  'use strict';

  var modal = document.querySelector('[data-publish-modal]');

  if (!modal || typeof modal.showModal !== 'function') {
    return;
  }

  var form = modal.querySelector('form');
  var titleInput = form ? form.querySelector('input[name="title"]') : null;
  var submit = form ? form.querySelector('[data-publish-submit]') : null;
  var msg = form ? form.querySelector('[data-publish-msg]') : null;
  var recordIdInput = form ? form.querySelector('input[name="record_id"]') : null;
  var photosBox = modal.querySelector('[data-photos]');
  var eyebrow = modal.querySelector('[data-publish-eyebrow]');
  var heading = modal.querySelector('[data-publish-heading]');
  var deleteLink = modal.querySelector('[data-publish-delete]');
  var openTriggers = document.querySelectorAll('[data-publish-open]');
  var editTriggers = document.querySelectorAll('[data-edit-record]');
  var config = window.kuaieatPublish || {};
  var requestSeq = 0;

  var setMsg = function (text, isError) {
    if (!msg) {
      return;
    }
    msg.textContent = text || '';
    msg.classList.toggle('is-error', !!isError);
  };

  var setMode = function (isEdit) {
    if (eyebrow) {
      eyebrow.textContent = isEdit ? '改一下' : '记一笔';
    }
    if (heading) {
      heading.textContent = isEdit ? '改一下这条' : '吃了什么？';
    }
    if (submit) {
      submit.textContent = isEdit ? '保存' : '记下';
    }
    if (!isEdit && deleteLink) {
      deleteLink.hidden = true;
      deleteLink.setAttribute('href', '#');
    }
  };

  var resetForm = function () {
    if (form) {
      form.reset();
    }
    if (recordIdInput) {
      recordIdInput.value = '';
    }
    if (photosBox && photosBox.kuaieatPhotosReset) {
      photosBox.kuaieatPhotosReset();
    }
    setMode(false);
    setMsg('', false);
  };

  var openModal = function () {
    setMsg('', false);
    modal.showModal();
    if (titleInput) {
      titleInput.focus();
    }
  };

  var close = function () {
    if (modal.open) {
      modal.close();
    }
  };

  var fillForm = function (data) {
    if (!form) {
      return;
    }

    var field = function (name) {
      return form.querySelector('[name="' + name + '"]');
    };
    var value = function (name, next) {
      var el = field(name);
      if (el) {
        el.value = next;
      }
    };

    resetForm();
    if (recordIdInput) {
      recordIdInput.value = data.id || '';
    }
    if (titleInput) {
      titleInput.value = data.title || '';
    }
    value('place', data.place || '');
    value('place_extra', data.place_extra || '');
    value('category', data.category ? String(data.category) : '');
    value('tags', Array.isArray(data.tags) ? data.tags.join(' ') : '');
    value('content', data.content || '');

    Array.prototype.forEach.call(form.querySelectorAll('input[name="stamp"]'), function (radio) {
      radio.checked = radio.value === (data.stamp || '');
    });

    if (photosBox && photosBox.kuaieatPhotosSet) {
      photosBox.kuaieatPhotosSet(Array.isArray(data.photos) ? data.photos : []);
    }

    if (deleteLink) {
      if (data.deleteUrl) {
        deleteLink.setAttribute('href', data.deleteUrl);
        deleteLink.hidden = false;
      } else {
        deleteLink.setAttribute('href', '#');
        deleteLink.hidden = true;
      }
    }

    setMode(true);
  };

  Array.prototype.forEach.call(openTriggers, function (trigger) {
    trigger.addEventListener('click', function (event) {
      event.preventDefault();
      requestSeq += 1;
      resetForm();
      openModal();
    });
  });

  Array.prototype.forEach.call(editTriggers, function (trigger) {
    trigger.addEventListener('click', function (event) {
      if (!window.fetch || !window.FormData || !config.ajaxUrl) {
        return;
      }

      event.preventDefault();

      var id = trigger.getAttribute('data-edit-record');
      if (!id) {
        return;
      }

      var body = new FormData();
      body.append('action', 'kuaieat_get_record');
      body.append('nonce', config.nonce || '');
      body.append('id', id);

      var seq = ++requestSeq;

      fetch(config.ajaxUrl, {
        method: 'POST',
        body: body,
        credentials: 'same-origin',
        headers: { 'X-Requested-With': 'XMLHttpRequest' }
      })
        .then(function (response) {
          return response.json();
        })
        .then(function (payload) {
          if (seq !== requestSeq || modal.open) {
            return;
          }
          if (!payload || !payload.success || !payload.data) {
            throw new Error((payload && payload.data && payload.data.message) || '没拉到这条记录');
          }
          fillForm(payload.data);
          openModal();
        })
        .catch(function (error) {
          if (seq !== requestSeq) {
            return;
          }
          if (trigger.href) {
            window.location.href = trigger.href;
            return;
          }
          window.alert(error.message || '没拉到这条记录');
        });
    });
  });

  modal.addEventListener('click', function (event) {
    if (event.target === modal) {
      close();
    }
  });

  Array.prototype.forEach.call(modal.querySelectorAll('[data-publish-close]'), function (button) {
    button.addEventListener('click', close);
  });

  modal.addEventListener('close', function () {
    requestSeq += 1;
    resetForm();
  });

  if (!form) {
    return;
  }

  form.addEventListener('submit', function (event) {
    if (!window.fetch || !window.FormData) {
      return;
    }

    event.preventDefault();

    if (!titleInput.value.trim()) {
      setMsg('先写一句吃了什么', true);
      titleInput.focus();
      return;
    }

    submit.disabled = true;
    setMsg('', false);

    fetch(form.getAttribute('action'), {
      method: 'POST',
      body: new FormData(form),
      credentials: 'same-origin',
      headers: { 'X-Requested-With': 'XMLHttpRequest' }
    })
      .then(function (response) {
        return response.json();
      })
      .then(function (payload) {
        if (payload && payload.success && payload.data && payload.data.permalink) {
          window.location.href = payload.data.permalink;
          return;
        }
        throw new Error((payload && payload.data && payload.data.message) || '没记上，再试一次');
      })
      .catch(function (error) {
        submit.disabled = false;
        setMsg(error.message || '没记上，再试一次', true);
      });
  });
})();
