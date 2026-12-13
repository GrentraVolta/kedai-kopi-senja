'use strict';

const formatRupiah = (value) => new Intl.NumberFormat('id-ID', {
  style: 'currency', currency: 'IDR', maximumFractionDigits: 0
}).format(Number(value) || 0);

// Navigasi mobile.
document.querySelector('[data-sidebar-toggle]')?.addEventListener('click', () => {
  document.querySelector('#sidebar')?.classList.toggle('open');
});

// Menutup notifikasi.
document.querySelectorAll('[data-dismiss-alert]').forEach((button) => {
  button.addEventListener('click', () => button.closest('.alert')?.remove());
});

// Konfirmasi untuk aksi yang mengubah atau menonaktifkan data.
document.querySelectorAll('form[data-confirm]').forEach((form) => {
  form.addEventListener('submit', (event) => {
    if (!window.confirm(form.dataset.confirm || 'Lanjutkan tindakan ini?')) {
      event.preventDefault();
    }
  });
});

// Pencarian ringan pada tabel yang sedang ditampilkan.
document.querySelectorAll('[data-table-search]').forEach((input) => {
  const table = document.querySelector(input.dataset.tableSearch);
  if (!table) return;
  input.addEventListener('input', () => {
    const keyword = input.value.trim().toLocaleLowerCase('id-ID');
    table.querySelectorAll('[data-search-row]').forEach((row) => {
      row.hidden = !row.textContent.toLocaleLowerCase('id-ID').includes(keyword);
    });
  });
});

// Preview gambar menu sebelum diunggah.
document.querySelectorAll('[data-image-preview]').forEach((input) => {
  input.addEventListener('change', () => {
    const file = input.files?.[0];
    const preview = document.querySelector(input.dataset.imagePreview);
    if (!file || !preview) return;
    if (!['image/jpeg', 'image/png', 'image/webp'].includes(file.type)) {
      window.alert('Gunakan gambar JPG, PNG, atau WEBP.');
      input.value = '';
      return;
    }
    if (file.size > 2 * 1024 * 1024) {
      window.alert('Ukuran gambar maksimal 2 MB.');
      input.value = '';
      return;
    }
    preview.src = URL.createObjectURL(file);
  });
});

// Keranjang multi-item pada halaman kasir.
(() => {
  const form = document.querySelector('#cashier-form');
  const container = document.querySelector('#cart-items');
  const template = document.querySelector('#cart-row-template');
  if (!form || !container || !template) return;

  let nextIndex = 1;
  const addButton = document.querySelector('[data-add-cart-item]');
  const grandTotal = document.querySelector('[data-grand-total]');
  const itemCount = document.querySelector('[data-item-count]');

  const updateRow = (row) => {
    const select = row.querySelector('[data-menu-select]');
    const quantityInput = row.querySelector('[data-quantity]');
    const subtotal = row.querySelector('[data-subtotal]');
    const stockLabel = row.querySelector('[data-stock-label]');
    const option = select?.selectedOptions?.[0];

    if (!option || !option.value) {
      if (subtotal) subtotal.textContent = formatRupiah(0);
      if (stockLabel) stockLabel.textContent = 'Pilih menu untuk melihat stok';
      quantityInput?.removeAttribute('max');
      return 0;
    }

    const price = Number(option.dataset.price) || 0;
    const stock = Number(option.dataset.stock) || 0;
    const quantity = Math.max(1, Number(quantityInput?.value) || 1);
    if (quantityInput) {
      quantityInput.max = String(stock);
      quantityInput.setCustomValidity(quantity > stock ? `Stok tersedia hanya ${stock}.` : '');
    }
    if (stockLabel) stockLabel.textContent = `Stok tersedia: ${stock}`;
    const lineTotal = price * quantity;
    if (subtotal) subtotal.textContent = formatRupiah(lineTotal);
    return lineTotal;
  };

  const updateCart = () => {
    let total = 0;
    let selectedItems = 0;
    container.querySelectorAll('[data-cart-row]').forEach((row) => {
      const select = row.querySelector('[data-menu-select]');
      total += updateRow(row);
      if (select?.value) selectedItems += 1;
    });
    if (grandTotal) grandTotal.textContent = formatRupiah(total);
    if (itemCount) itemCount.textContent = `${selectedItems} baris`;
  };

  const refreshRemoveButtons = () => {
    const rows = [...container.querySelectorAll('[data-cart-row]')];
    rows.forEach((row) => {
      const button = row.querySelector('[data-remove-row]');
      if (button) button.disabled = rows.length === 1;
    });
  };

  addButton?.addEventListener('click', () => {
    const fragment = template.content.cloneNode(true);
    const row = fragment.querySelector('[data-cart-row]');
    row.querySelectorAll('[name]').forEach((field) => {
      field.name = field.name.replaceAll('__INDEX__', String(nextIndex));
    });
    nextIndex += 1;
    container.appendChild(fragment);
    refreshRemoveButtons();
    updateCart();
  });

  container.addEventListener('change', (event) => {
    if (event.target.matches('[data-menu-select]')) {
      const row = event.target.closest('[data-cart-row]');
      const quantity = row?.querySelector('[data-quantity]');
      const stock = Number(event.target.selectedOptions[0]?.dataset.stock) || 0;
      if (quantity) {
        quantity.max = String(stock || 999);
        quantity.value = '1';
      }
    }
    updateCart();
  });

  container.addEventListener('input', updateCart);
  container.addEventListener('click', (event) => {
    const button = event.target.closest('[data-remove-row]');
    if (!button) return;
    const rows = container.querySelectorAll('[data-cart-row]');
    if (rows.length > 1) button.closest('[data-cart-row]')?.remove();
    refreshRemoveButtons();
    updateCart();
  });

  form.addEventListener('submit', (event) => {
    let valid = true;
    const selected = [...container.querySelectorAll('[data-menu-select]')].filter((select) => select.value);
    if (selected.length === 0) {
      valid = false;
      window.alert('Pilih minimal satu menu.');
    }
    container.querySelectorAll('[data-cart-row]').forEach((row) => {
      const select = row.querySelector('[data-menu-select]');
      const quantity = row.querySelector('[data-quantity]');
      if (!select?.value || !quantity?.checkValidity()) valid = false;
    });
    if (!valid) {
      event.preventDefault();
      form.reportValidity();
    } else if (!window.confirm('Simpan transaksi ini dan kurangi stok menu?')) {
      event.preventDefault();
    }
  });

  refreshRemoveButtons();
  updateCart();
})();

// Cetak struk memakai dialog print browser.
document.querySelector('[data-print-receipt]')?.addEventListener('click', () => window.print());
document.querySelector('[data-print-report]')?.addEventListener('click', () => window.print());

// Perhitungan uang tunai dan tampilan metode QRIS.
(() => {
  const method = document.querySelector('#payment-method');
  const cashFields = document.querySelector('#cash-fields');
  const cashInput = document.querySelector('#cash-received');
  const totalEl = document.querySelector('#grand-total');
  const changeEl = document.querySelector('#change-due');
  const refresh = () => {
    if (!method) return;
    const qris = method.value === 'qris';
    if (cashFields) cashFields.hidden = qris;
    if (cashInput) { cashInput.required = !qris; cashInput.disabled = qris; }
    const raw = (totalEl?.textContent || '').replace(/[^0-9]/g, '');
    const total = Number(raw) || 0;
    const received = Number(cashInput?.value) || 0;
    if (changeEl) changeEl.textContent = qris ? 'Pembayaran QRIS dikonfirmasi secara manual.' : `Kembalian: ${formatRupiah(Math.max(0, received - total))}`;
  };
  method?.addEventListener('change', refresh);
  cashInput?.addEventListener('input', refresh);
  document.querySelector('#cashier-form')?.addEventListener('input', refresh);
  refresh();
})();
