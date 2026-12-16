(function () {
  'use strict';

  document.addEventListener('click', function (ev) {
    var buka = ev.target.closest('[data-buka]');
    if (buka) {
      var dlg = document.getElementById(buka.dataset.buka);
      var form = dlg.querySelector('form');
      form.reset();
      var idEl = form.elements.namedItem('id');
      if (idEl) idEl.value = '';
      var judul = dlg.querySelector('.judul-modal');
      if (judul && buka.dataset.judul) judul.textContent = buka.dataset.judul;
      if (buka.dataset.isi) {
        var data = JSON.parse(buka.dataset.isi);
        Object.keys(data).forEach(function (kunci) {
          var el = form.elements.namedItem(kunci);
          if (el && 'value' in el) el.value = (data[kunci] === null ? '' : data[kunci]);
        });
      }
      dlg.showModal();
      return;
    }

    var tutup = ev.target.closest('[data-tutup]');
    if (tutup) { tutup.closest('dialog').close(); return; }
    if (ev.target.tagName === 'DIALOG') { ev.target.close(); return; }

    document.querySelectorAll('details.profil[open]').forEach(function (d) {
      if (!d.contains(ev.target)) d.removeAttribute('open');
    });
  });

  document.addEventListener('submit', function (ev) {
    var pesan = ev.target.dataset ? ev.target.dataset.konfirm : '';
    if (pesan && !window.confirm(pesan)) ev.preventDefault();
  });

  document.querySelectorAll('form[data-otomatis]').forEach(function (form) {
    form.querySelectorAll('select, input[type=date]').forEach(function (el) {
      el.addEventListener('change', function () { form.submit(); });
    });
  });
})();
