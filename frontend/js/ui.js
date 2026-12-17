// =====================================================================
// Pembantu tampilan yang dipakai di semua halaman
// =====================================================================

// Membuat elemen HTML. Teks selalu lewat textContent, bukan innerHTML,
// jadi judul berisi <script> tampil sebagai teks biasa (aman dari XSS).
function createElement(tag, { text, ...props } = {}, ...children) {
  const element = Object.assign(document.createElement(tag), props);
  if (text !== undefined) element.textContent = text;
  element.append(...children);
  return element;
}

function showMessage(element, text, type = 'info') {
  element.textContent = text;
  element.className = `message message-${type}`;
  element.hidden = !text;
}

// Pesan yang ditampilkan setelah pindah halaman, misalnya "sesi berakhir"
function setFlash(text, type) {
  sessionStorage.setItem('flash', JSON.stringify({ text, type }));
}

function showFlash(element) {
  const flash = sessionStorage.getItem('flash');
  if (!flash) return;

  sessionStorage.removeItem('flash');
  const { text, type } = JSON.parse(flash);
  showMessage(element, text, type);
}

// Menonaktifkan tombol selama request berjalan (mencegah submit ganda)
function setLoading(button, loading, loadingText) {
  if (loading) {
    button.dataset.label = button.textContent;
    button.textContent = loadingText;
  } else {
    button.textContent = button.dataset.label;
  }
  button.disabled = loading;
}

// Error 422 dari Laravel: { errors: { judul: ["..."], poster: ["..."] } }
// ditulis ke elemen #error-judul, #error-poster, dan seterusnya.
function showFieldErrors(form, errors) {
  Object.entries(errors).forEach(([field, messages]) => {
    const errorElement = form.querySelector(`#error-${field}`);
    if (!errorElement) return;
    errorElement.textContent = messages[0];
    form.elements[field]?.setAttribute('aria-invalid', 'true');
  });
  form.querySelector('[aria-invalid="true"]')?.focus();
}

function clearFieldErrors(form) {
  form.querySelectorAll('[id^="error-"]').forEach((element) => {
    element.textContent = '';
  });
  form.querySelectorAll('[aria-invalid]').forEach((input) => {
    input.removeAttribute('aria-invalid');
  });
}

// Kotak kaset: punggung berisi jenis, depannya poster dari poster_url API.
// Konten tanpa poster memakai judulnya sebagai sampul.
function createPoster(media) {
  const cover = createElement('div', { className: 'cover' });

  if (media.poster_url) {
    cover.append(createElement('img', {
      src: media.poster_url,
      alt: `Poster ${media.judul}`,
      loading: 'lazy',
    }));
  } else {
    cover.setAttribute('aria-hidden', 'true');
    cover.style.setProperty('--title-size', getTitleSize(media.judul));
    cover.append(createElement('span', { text: media.judul }));
  }

  return createElement('div', { className: `poster poster-${media.jenis}` },
    createElement('span', { className: 'spine', text: media.jenis }),
    cover,
  );
}

// Ukuran judul sampul dalam persen lebar sampul: sebesar mungkin selama
// kata terpanjang muat satu baris dan seluruh judul muat di sampul.
function getTitleSize(title) {
  const longestWord = Math.max(...title.split(/\s+/).map((word) => word.length));
  return Math.min(36, 210 / Math.min(longestWord, 16), 125 / Math.sqrt(title.length));
}

function createSkeletons(count) {
  return Array.from({ length: count }, () => createElement('div', { className: 'skeleton' }));
}

// Error di bawah field hilang begitu isinya diperbaiki
document.addEventListener('input', ({ target }) => {
  if (!target.hasAttribute('aria-invalid')) return;
  target.removeAttribute('aria-invalid');
  target.form.querySelector(`#error-${target.name}`).textContent = '';
});

// Tombol Tampilkan/Sembunyikan pada field password
document.querySelectorAll('[data-toggle-password]').forEach((button) => {
  button.addEventListener('click', () => {
    const input = document.getElementById(button.dataset.togglePassword);
    const visible = input.type === 'password';

    input.type = visible ? 'text' : 'password';
    button.textContent = visible ? 'Sembunyikan' : 'Tampilkan';
    button.setAttribute('aria-pressed', visible);
  });
});
