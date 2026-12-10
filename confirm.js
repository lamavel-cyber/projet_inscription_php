(function () {
  var dlg = document.createElement('dialog');
  dlg.className = 'confirm';
  dlg.innerHTML = '<p id="cmsg"></p><div><button type="button" class="btn" data-r="non">Non</button> <button type="button" class="btn danger" data-r="oui">Oui</button></div>';
  document.body.appendChild(dlg);

  var msgs = { archiver: 'Archiver cet étudiant ?', restaurer: 'Restaurer cet étudiant ?', supprimer: 'Supprimer définitivement ?' };
  var pending = null;

  // Reprend les formulaires qui utilisaient la fenêtre native
  document.querySelectorAll('form[onsubmit*="confirm("]').forEach(function (f) {
    var m = f.getAttribute('onsubmit').match(/confirm\('([^']*)'\)/);
    f.dataset.msg = m ? m[1] : 'Confirmer ?';
    f.dataset.confirm = '1';
    f.removeAttribute('onsubmit');
  });

  document.addEventListener('submit', function (e) {
    var f = e.target;
    if (!f.dataset.confirm || f.dataset.ok) return;
    e.preventDefault();
    pending = { form: f, btn: e.submitter };
    dlg.querySelector('#cmsg').textContent = (e.submitter && msgs[e.submitter.value]) || f.dataset.msg;
    dlg.showModal();
  });

  dlg.addEventListener('click', function (e) {
    var r = e.target.dataset.r;
    if (!r) return;
    dlg.close();
    if (r === 'oui' && pending) { pending.form.dataset.ok = '1'; pending.form.requestSubmit(pending.btn); }
    pending = null;
  });
})();