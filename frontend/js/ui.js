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

// Poster dari poster_url API. Konten tanpa poster memakai judul sebagai gambar.
function createPoster(media) {
  const poster = createElement('div', { className: `poster poster-${media.jenis}` });

  if (media.poster_url) {
    poster.append(createElement('img', {
      src: media.poster_url,
      alt: `Poster ${media.judul}`,
      loading: 'lazy',
    }));
  } else {
    poster.setAttribute('aria-hidden', 'true');
    poster.append(createElement('span', { text: media.judul }));
  }

  return poster;
}

function createSkeletons(count) {
  return Array.from({ length: count }, () => createElement('div', { className: 'skeleton' }));
}
