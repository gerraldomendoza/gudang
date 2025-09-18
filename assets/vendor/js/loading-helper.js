(function (w, $) {
  if (!$) { console.error('jQuery tidak ditemukan. Pastikan jQuery di-load.'); return; }

  const $global = $('#appSpinner');

  const AppLoading = {
    // ========== GLOBAL OVERLAY ==========
    show(text) {
      if (text) $global.find('.text-body').text(text);
      $global.removeClass('d-none').addClass('d-flex');
    },
    hide() {
      $global.removeClass('d-flex').addClass('d-none');
    },

    // ========== BLOCK ELEMENT (CARD/SECTION) ==========
    /**
     * Block suatu elemen dengan overlay spinner.
     * @param {string | HTMLElement | jQuery} target - selector/DOM/jQuery
    * @param {object} opts - {text ?: string, size ?: 'sm' | 'lg'}
    * @returns {string} id overlay (bisa dipakai untuk targeted unblock)
    */
    block(target, opts = {}) {
      const $t = $(target);
      if (!$t.length) return '';
      if ($t.css('position') === 'static') $t.addClass('spinner-blockable');

      const id = 'blk-' + Date.now() + '-' + Math.random().toString(36).slice(2, 7);
      const sizeClass = opts.size === 'lg' ? 'spinner-border' : (opts.size === 'sm' ? 'spinner-border spinner-border-sm' : 'spinner-border');
      const textHtml = opts.text ? `<div class="small text-body">${opts.text}</div>` : '';

      const $overlay = $(`
    <div class="spinner-overlay" data-block-id="${id}">
        <div class="${sizeClass} text-primary" role="status" aria-live="polite" aria-busy="true">
            <span class="visually-hidden">Loading...</span>
        </div>
        ${textHtml}
    </div>
    `);

      $t.append($overlay);
      return id;
    },

    /**
     * Unblock element.
     * @param {string | HTMLElement | jQuery} target
    * @param {string =} id - optional, kalau mau hapus overlay tertentu saja
    */
    unblock(target, id) {
      const $t = $(target);
      if (!$t.length) return;
      if (id) $t.find(`.spinner-overlay[data-block-id="${id}"]`).remove();
      else $t.find('.spinner-overlay').remove();
    },

    // ========== BUTTON LOADING ==========
    /**
     * Toggle spinner pada tombol Bootstrap.
     * @param {string | HTMLElement | jQuery} btn
    * @param {boolean} isLoading
    * @param {object} opts - {text ?: string, size ?: 'sm' | 'lg', keepWidth ?: boolean}
    */
    btn(btn, isLoading, opts = {}) {
      const $b = $(btn);
      if (!$b.length) return;

      if (isLoading) {
        if (!$b.data('orig-html')) $b.data('orig-html', $b.html());
        if (opts.keepWidth) $b.css('width', $b.outerWidth()); // cegah loncat layout
        const sizeClass = opts.size === 'lg' ? 'spinner-border' : (opts.size === 'sm' ? 'spinner-border spinner-border-sm' : 'spinner-border');
        const label = opts.text || 'Proses...';
        $b.prop('disabled', true).addClass('disabled')
          .html(`<span class="${sizeClass} me-2 align-middle" role="status" aria-hidden="true"></span><span>${label}</span>`);
      } else {
        const html = $b.data('orig-html');
        if (html) $b.html(html);
        $b.prop('disabled', false).removeClass('disabled').css('width', '');
      }
    },

    // ========== SUGAR: with() untuk otomatis block/unblock ==========
    /**
     * Jalankan async task dengan block overlay otomatis.
     * @param {string | HTMLElement | jQuery} target
    * @param {Promise | Function} promiseOrFn - promise atau function yg return promise
    * @param {object} opts - diteruskan ke block()
    */
    with(target, promiseOrFn, opts = {}) {
      const id = AppLoading.block(target, opts);
      const p = (typeof promiseOrFn === 'function') ? promiseOrFn() : promiseOrFn;
      return Promise.resolve(p)
        .catch((e) => { console.error(e); throw e; })
        .finally(() => AppLoading.unblock(target, id));
    },

    // Opsional: aktifkan auto global spinner untuk semua $.ajax
    enableGlobalAjaxHook() {
      $(document).ajaxStart(function () { AppLoading.show('Memuat...'); });
      $(document).ajaxStop(function () { AppLoading.hide(); });
    },
    disableGlobalAjaxHook() {
      $(document).off('ajaxStart').off('ajaxStop');
    }
  };

  // Expose
  w.Loading = AppLoading;

})(window, window.jQuery);
