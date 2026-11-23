(() => {
  // ---- Dialog tambah / ubah / hapus (halaman CRUD) ----
  const dlgForm = document.getElementById('dlg-form');
  const dlgDel = document.getElementById('dlg-del');

  document.querySelectorAll('[data-close]').forEach(b => b.addEventListener('click', () => b.closest('dialog').close()));
  document.querySelectorAll('dialog').forEach(d => d.addEventListener('click', e => { if (e.target === d) d.close(); }));

  if (dlgForm) {
    const form = dlgForm.querySelector('form');
    const open = (title, id, row) => {
      form.reset();
      dlgForm.querySelector('[data-dlg-title]').textContent = title;
      form.elements['__id'].value = id || '';
      if (row) Object.entries(row).forEach(([k, v]) => { if (form.elements[k] && k !== '__id') form.elements[k].value = v ?? ''; });
      dlgForm.showModal();
      const first = form.querySelector('input:not([type=hidden]), select');
      if (first) first.focus();
    };
    document.querySelectorAll('[data-add]').forEach(b => b.addEventListener('click', () => open(b.dataset.title)));
    document.querySelectorAll('[data-edit]').forEach(b => b.addEventListener('click', () => {
      open(b.dataset.title, b.dataset.id, JSON.parse(b.dataset.row));
    }));
  }

  if (dlgDel) {
    document.querySelectorAll('[data-del]').forEach(b => b.addEventListener('click', () => {
      dlgDel.querySelector('[name=id]').value = b.dataset.id;
      dlgDel.querySelector('[data-del-label]').textContent = b.dataset.label;
      dlgDel.showModal();
    }));
  }

  // ---- Form transaksi: baris menu dinamis + total otomatis ----
  const trx = document.getElementById('trx-form');
  if (trx) {
    const rows = document.getElementById('rows');
    const tpl = document.getElementById('row-tpl');
    const bayar = document.getElementById('bayar');
    const rp = n => 'Rp ' + Math.round(n).toLocaleString('id-ID');

    const recalc = () => {
      let total = 0;
      rows.querySelectorAll('.trx-row').forEach(r => {
        const opt = r.querySelector('select').selectedOptions[0];
        const sub = (parseFloat(opt?.dataset.harga) || 0) * (parseInt(r.querySelector('input').value, 10) || 0);
        r.querySelector('output').textContent = rp(sub);
        total += sub;
      });
      document.getElementById('t-total').textContent = rp(total);
      const kb = (parseFloat(bayar.value) || 0) - total;
      document.getElementById('t-kembali').textContent = rp(Math.max(kb, 0));
      bayar.setCustomValidity(bayar.value !== '' && kb < 0 ? 'Uang bayar kurang dari total.' : '');
    };
    const addRow = () => {
      const node = tpl.content.firstElementChild.cloneNode(true);
      node.querySelector('[data-rm]').addEventListener('click', () => {
        if (rows.children.length > 1) { node.remove(); recalc(); }
      });
      rows.appendChild(node);
    };
    document.getElementById('add-row').addEventListener('click', addRow);
    trx.addEventListener('input', recalc);
    addRow();
  }
})();
