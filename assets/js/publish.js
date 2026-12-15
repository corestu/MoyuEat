export function mountEditor(dialog, request, visit) {
  const form = dialog.querySelector('[data-publish-form]');
  const photos = form.querySelector('[data-photos]');
  const message = form.querySelector('[data-publish-msg]');
  const id = form.elements.id.value;

  window.kuaieatInitPhotos(photos);
  form.elements.title.focus();

  async function save(action, data, deleting = false) {
    if (dialog.dataset.saving) return;
    dialog.dataset.saving = 'true';
    const buttons = [...dialog.querySelectorAll('button:enabled')];
    buttons.forEach((button) => { button.disabled = true; });
    message.classList.remove('is-error');
    message.textContent = deleting ? '正在删除…' : '正在保存…';

    try {
      const origin = location.href;
      const result = await request(action, data);
      delete dialog.dataset.saving;
      dialog.close();

      if (location.href !== origin) return;
      if (deleting && document.body.classList.contains('single-kuaieat_record')) {
        visit(result.archive, { replace: true });
      } else if (deleting || id !== '0') {
        visit(origin, { replace: true, keepScroll: true, fallback: result.archive });
      } else {
        visit(result.permalink);
      }
    } catch (error) {
      message.classList.add('is-error');
      message.textContent = error.message;
    } finally {
      delete dialog.dataset.saving;
      buttons.forEach((button) => { button.disabled = false; });
    }
  }

  form.addEventListener('submit', (event) => {
    event.preventDefault();
    if (!form.elements.title.value.trim()) {
      message.classList.add('is-error');
      message.textContent = '请填写食物名称。';
      form.elements.title.focus();
      return;
    }
    if (photos.kuaieatAddPendingPhoto()) {
      save('kuaieat_publish', new FormData(form));
    }
  });

  form.querySelector('[data-publish-delete]')?.addEventListener('click', () => {
    if (!confirm('确定删掉这条记录？')) return;
    const data = new FormData();
    data.set('id', id);
    save('kuaieat_trash_record', data, true);
  });
}
