(() => {
  'use strict';

  const tiltResolutionThreshold = 1920;
  const updateCardMotion = () => {
    const estimatedPhysicalEdge = Math.max(window.screen.width, window.screen.height) * window.devicePixelRatio;
    document.documentElement.classList.toggle('resolution-tilt', estimatedPhysicalEdge > tiltResolutionThreshold);
  };
  updateCardMotion();
  window.addEventListener('resize', updateCardMotion, { passive: true });

  const view = () => document.querySelector('#main[data-kuaieat-view]');
  const navStatus = document.querySelector('[data-kuaieat-nav-status]');
  const dialog = document.querySelector('[data-kuaieat-editor]');
  const loginDialog = document.querySelector('[data-kuaieat-login]');
  const menuToggle = document.querySelector('[data-menu-toggle]');
  const siteMenu = document.querySelector('[data-site-menu]');
  const reducedMotion = matchMedia('(prefers-reduced-motion: reduce)');
  const positions = new Map();
  let navigation;
  let activeEntry = history.state?.kuaieat;
  let entryCount = 0;
  const nextEntry = () => Date.now() + '-' + ++entryCount;

  function setMenuOpen(open) {
    if (!menuToggle || !siteMenu) return;
    menuToggle.setAttribute('aria-expanded', String(open));
    menuToggle.setAttribute('aria-label', open ? '关闭菜单' : '打开菜单');
    siteMenu.classList.toggle('is-open', open);
  }

  menuToggle?.addEventListener('click', () => {
    setMenuOpen(menuToggle.getAttribute('aria-expanded') !== 'true');
  });

  siteMenu?.addEventListener('click', (event) => {
    if (event.target.closest('a')) setMenuOpen(false);
  });

  document.addEventListener('click', (event) => {
    if (menuToggle?.getAttribute('aria-expanded') === 'true' &&
        !siteMenu.contains(event.target) && !menuToggle.contains(event.target)) {
      setMenuOpen(false);
    }
  });

  document.addEventListener('keydown', (event) => {
    if (event.key === 'Escape' && menuToggle?.getAttribute('aria-expanded') === 'true') {
      setMenuOpen(false);
      menuToggle.focus();
    }
  });

  if (view()) {
    activeEntry = activeEntry || nextEntry();
    history.replaceState({ ...history.state, kuaieat: activeEntry }, '', location.href);
    history.scrollRestoration = 'manual';
  }

  async function visit(destination, options = {}) {
    const url = new URL(destination, location.href);
    const main = view();
    if (!main || url.origin !== location.origin) {
      location.assign(url.href);
      return;
    }

    positions.set(activeEntry, window.scrollY);
    const top = options.restore
      ? positions.get(history.state?.kuaieat) || 0
      : options.keepScroll ? window.scrollY : 0;

    navigation?.abort();
    const request = new AbortController();
    navigation = request;
    const timeout = setTimeout(() => request.abort(), 12000);
    main.setAttribute('aria-busy', 'true');
    navStatus.textContent = '正在加载…';

    try {
      const response = await fetch(url, {
        signal: request.signal,
        mode: 'same-origin',
        cache: options.replace ? 'no-cache' : 'default'
      });
      if (!response.ok || !response.headers.get('content-type')?.includes('text/html')) {
        throw new Error('Document unavailable');
      }

      const next = new DOMParser().parseFromString(await response.text(), 'text/html');
      if (navigation !== request || request.signal.aborted) return;

      const nextMain = next.querySelector('#main[data-kuaieat-view]');
      const topnav = next.querySelector('.topbar .topnav');
      const nextEditor = next.querySelector('[data-kuaieat-editor]');
      if (!nextMain || !topnav || Boolean(nextEditor) !== Boolean(dialog)) {
        throw new Error('Full document required');
      }

      // Embeds and interactive blocks need WordPress to load and run their page scripts.
      if (nextMain.querySelector('script, iframe, [data-wp-interactive]')) {
        throw new Error('Interactive content requires a full document');
      }

      const finalUrl = new URL(response.url);
      if (options.restore || options.replace) {
        activeEntry = history.state?.kuaieat || nextEntry();
        history.replaceState({ ...history.state, kuaieat: activeEntry }, '', finalUrl);
      } else {
        activeEntry = nextEntry();
        history.pushState({ kuaieat: activeEntry }, '', finalUrl);
      }

      document.title = next.title;
      document.body.className = next.body.className;
      if (dialog) dialog.dataset.nonce = nextEditor.dataset.nonce;
      document.querySelector('.topbar .topnav').replaceWith(topnav);
      const pageMetadata = 'link[rel="canonical"], meta[name="description"], meta[name="robots"], ' +
        'meta[property^="og:"], meta[property^="article:"], meta[name^="twitter:"], script[type="application/ld+json"]';
      document.head.querySelectorAll(pageMetadata).forEach((element) => element.remove());
      document.head.append(...next.head.querySelectorAll(pageMetadata));
      const adminMenu = document.querySelector('#wp-admin-bar-root-default');
      const editItem = next.querySelector('#wp-admin-bar-edit');
      if (adminMenu) {
        adminMenu.querySelector('#wp-admin-bar-edit')?.remove();
        if (editItem) adminMenu.append(editItem);
      }

      main.replaceWith(nextMain);
      if (!reducedMotion.matches) nextMain.classList.add('view-enter');
      const heading = nextMain.querySelector('h1') || nextMain;
      heading.tabIndex = -1;
      heading.focus({ preventScroll: true });
      window.scrollTo({ top, behavior: 'instant' });
    } catch {
      if (navigation !== request) return;
      if (options.restore) {
        location.reload();
      } else {
        location.assign(options.fallback || url.href);
      }
    } finally {
      clearTimeout(timeout);
      if (navigation === request) {
        navigation = null;
        main.removeAttribute('aria-busy');
        navStatus.textContent = '';
      }
    }
  }

  async function editorRequest(action, data, signal) {
    data.set('action', action);
    data.set('nonce', dialog.dataset.nonce);
    const response = await fetch(dialog.dataset.endpoint, { method: 'POST', body: data, signal });
    const result = await response.json().catch(() => null);
    if (!result?.success) {
      throw new Error(result?.data?.message || '请求失败，请重试。');
    }
    return result.data;
  }

  let editorTrigger;
  let editorRequestController;
  let editorAssets;
  let editorLoadAttempts = 0;

  function loadEditorAssets() {
    if (!editorAssets) {
      const stylesheet = document.createElement('link');
      stylesheet.rel = 'stylesheet';
      stylesheet.href = dialog.dataset.style;
      const attempt = editorLoadAttempts++;
      const moduleUrl = (source) => {
        const url = new URL(source);
        if (attempt) url.searchParams.set('retry', attempt);
        return url.href;
      };
      const ready = new Promise((resolve, reject) => {
        stylesheet.addEventListener('load', resolve, { once: true });
        stylesheet.addEventListener('error', reject, { once: true });
      });
      document.head.append(stylesheet);
      const assets = Promise.all([
        import(moduleUrl(dialog.dataset.script)),
        import(moduleUrl(dialog.dataset.photosScript)),
        ready
      ]);
      let timer;
      const deadline = new Promise((_, reject) => {
        timer = setTimeout(reject, 12000);
      });
      editorAssets = Promise.race([assets, deadline])
        .then(([editor]) => editor)
        .catch(() => {
          stylesheet.remove();
          editorAssets = null;
          throw new Error('编辑工具加载失败，请重试。');
        })
        .finally(() => clearTimeout(timer));
    }
    return editorAssets;
  }

  async function openEditor(trigger) {
    editorTrigger = trigger;
    const id = trigger.dataset.editRecord;
    const status = dialog.querySelector('[data-editor-status]');
    const fallback = dialog.querySelector('[data-editor-fallback]');
    const content = dialog.querySelector('[data-editor-content]');
    dialog.querySelector('[data-editor-title]').textContent = id ? '编辑记录' : '记一笔';
    fallback.hidden = true;
    fallback.querySelector('[data-wp-editor]').href = trigger.href;
    status.textContent = id ? '正在读取记录…' : '正在打开表单…';
    content.replaceChildren();
    content.setAttribute('aria-busy', 'true');
    if (!dialog.open) dialog.showModal();

    editorRequestController?.abort();
    const request = new AbortController();
    editorRequestController = request;
    const data = new FormData();
    if (id) data.set('id', id);
    const timeout = setTimeout(() => request.abort(), 12000);

    try {
      const [{ form }, editor] = await Promise.all([
        editorRequest('kuaieat_editor', data, request.signal),
        loadEditorAssets()
      ]);
      if (editorRequestController !== request || !dialog.open) return;
      content.innerHTML = form;
      editor.mountEditor(dialog, editorRequest, visit);
      status.textContent = '';
    } catch (error) {
      if (editorRequestController !== request || !dialog.open) return;
      content.replaceChildren();
      status.textContent = request.signal.aborted ? '加载超时，请重试。' : error.message;
      request.abort();
      fallback.hidden = false;
      fallback.querySelector('[data-editor-retry]').focus();
    } finally {
      clearTimeout(timeout);
      if (editorRequestController === request) content.removeAttribute('aria-busy');
    }
  }

  if (dialog) {
    dialog.addEventListener('click', (event) => {
      if (event.target.closest('[data-editor-retry]')) openEditor(editorTrigger);
      if (!dialog.dataset.saving && (event.target === dialog || event.target.closest('[data-editor-close]'))) {
        dialog.close();
      }
    });

    dialog.addEventListener('cancel', (event) => {
      if (dialog.dataset.saving) event.preventDefault();
    });

    dialog.addEventListener('close', () => {
      if (dialog.open) return;
      editorRequestController?.abort();
      editorRequestController = null;
      dialog.querySelector('[data-editor-content]').replaceChildren();
      if (editorTrigger?.isConnected) editorTrigger.focus({ preventScroll: true });
    });
  }

  loginDialog?.addEventListener('click', (event) => {
    if (event.target === loginDialog || event.target.closest('[data-login-close]')) {
      loginDialog.close();
    }
  });

  document.addEventListener('click', (event) => {
    if (event.defaultPrevented || event.button !== 0 || event.metaKey || event.ctrlKey || event.shiftKey || event.altKey) return;
    const link = event.target.closest('a[href]');
    if (!link || link.target || link.hasAttribute('download')) return;

    if (link.matches('[data-login-prompt-open]') && typeof loginDialog?.showModal === 'function') {
      event.preventDefault();
      loginDialog.showModal();
      return;
    }

    if (link.matches('[data-publish-open], [data-edit-record]') && typeof dialog?.showModal === 'function') {
      event.preventDefault();
      openEditor(link);
      return;
    }

    if (!view() || !link.matches('[data-kuaieat-link], .topnav a, .pager a, .single-nav a')) return;
    const url = new URL(link.href);
    if (url.origin !== location.origin || url.hash || url.href === location.href) return;
    event.preventDefault();
    visit(url);
  });

  document.addEventListener('submit', (event) => {
    const form = event.target;
    if (event.defaultPrevented || !view() || !form.matches('[data-kuaieat-search]')) return;
    event.preventDefault();
    const url = new URL(form.action);
    url.search = new URLSearchParams(new FormData(form)).toString();
    visit(url, { replace: url.href === location.href });
  });

  window.addEventListener('popstate', (event) => {
    if (event.state?.kuaieat && event.state.kuaieat !== activeEntry && view()) {
      if (dialog?.open && !dialog.dataset.saving) dialog.close();
      visit(location.href, { restore: true });
    }
  });
})();
