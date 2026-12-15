(function () {
  'use strict';

  var form = document.querySelector('[data-quick-add]');

  if (form) {
    var input = form.querySelector('input[name="title"]');
    var button = form.querySelector('button[type="submit"]');
    var msg = form.querySelector('[data-quick-add-msg]');

    var setMsg = function (text, isError) {
      if (!msg) {
        return;
      }
      msg.textContent = text || '';
      msg.classList.toggle('is-error', !!isError);
    };

    form.addEventListener('submit', function (event) {
      if (!window.fetch || !window.FormData) {
        return;
      }

      event.preventDefault();

      if (!input.value.trim()) {
        setMsg('先写一句吃了什么', true);
        input.focus();
        return;
      }

      button.disabled = true;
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
          if (payload && payload.success && payload.data && payload.data.editUrl) {
            window.location.href = payload.data.editUrl;
            return;
          }
          throw new Error((payload && payload.data && payload.data.message) || '没记上，再试一次');
        })
        .catch(function (error) {
          button.disabled = false;
          setMsg(error.message || '没记上，再试一次', true);
        });
    });
  }

  document.addEventListener('click', function (event) {
    var link = event.target.closest ? event.target.closest('[data-confirm]') : null;

    if (link && !window.confirm(link.getAttribute('data-confirm'))) {
      event.preventDefault();
    }
  });
})();
