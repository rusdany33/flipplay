const studio = document.querySelector('#studio');
const guardMessage = document.querySelector('#guard-message');
const contentForm = document.querySelector('#content-form');
const contentList = document.querySelector('#content-list');
const formTitle = document.querySelector('#form-title');
const formMessage = document.querySelector('#form-message');
const listMessage = document.querySelector('#list-message');
const posterPreview = document.querySelector('#poster-preview');
const cancelEditButton = document.querySelector('#cancel-edit');

// null = menambah konten baru, berisi id = mengubah konten itu
let editingId = null;

// GET /v1/studio/contents: hanya konten milik creator yang login
async function getContents() {
  showMessage(listMessage, 'Memuat konten...');

  try {
    const { data } = await apiFetch('/v1/studio/contents');
    contentList.replaceChildren(...data.map(createContentRow));
    showMessage(listMessage, data.length ? '' : 'Belum ada konten. Tambahkan lewat form.');
  } catch (error) {
    showMessage(listMessage, `Gagal memuat konten. ${describeError(error)}`, 'error');
  }
}

function createContentRow(media) {
  const editButton = createElement('button', { type: 'button', className: 'button button-secondary', text: 'Ubah' });
  editButton.addEventListener('click', () => startEdit(media));

  const deleteButton = createElement('button', { type: 'button', className: 'button button-danger', text: 'Hapus' });
  deleteButton.addEventListener('click', () => deleteContent(media, deleteButton));

  const info = createElement('div', { className: 'content-info' },
    createElement('h3', { text: media.judul }),
    createElement('p', { className: 'media-details', text: [media.jenis, media.tahun_rilis].filter(Boolean).join(' · ') }),
  );

  if (media.poster_url) {
    info.append(createPosterLink(media));
  }

  return createElement('article', { className: 'content-row' },
    createPoster(media),
    info,
    createElement('div', { className: 'actions' }, editButton, deleteButton),
  );
}

// Membuktikan file bisa diakses lewat URL dari API
function createPosterLink(media) {
  return createElement('a', { href: media.poster_url, target: '_blank', rel: 'noopener', text: 'Buka file poster' });
}

// POST /v1/studio/contents, atau POST + _method=PATCH saat mengubah
async function submitContent(event) {
  event.preventDefault();
  const button = contentForm.querySelector('button[type="submit"]');
  const isEditing = editingId !== null;

  clearFieldErrors(contentForm);
  showMessage(formMessage, '');
  setLoading(button, true, 'Menyimpan...');
  cancelEditButton.disabled = true;

  try {
    const formData = new FormData(contentForm);
    let endpoint = '/v1/studio/contents';

    if (isEditing) {
      // PHP hanya membaca multipart/form-data pada method POST,
      // jadi PATCH dikirim lewat field _method (method spoofing).
      formData.append('_method', 'PATCH');
      endpoint += `/${editingId}`;
    }

    const result = await apiFetch(endpoint, { method: 'POST', body: formData });

    resetForm();
    showMessage(formMessage, `${result.message}. `, 'success');
    formMessage.append(createElement('a', { href: 'index.html', text: 'Lihat di katalog' }));
    getContents();
  } catch (error) {
    if (error.status === 422) {
      showFieldErrors(contentForm, error.body.errors);
    } else {
      showMessage(formMessage, `Gagal menyimpan. ${describeError(error)}`, 'error');
    }
  } finally {
    setLoading(button, false);
    cancelEditButton.disabled = false;
  }
}

function startEdit(media) {
  resetForm();
  editingId = media.id;

  ['judul', 'jenis', 'genre', 'tahun_rilis', 'deskripsi'].forEach((field) => {
    contentForm.elements[field].value = media[field] ?? '';
  });

  formTitle.textContent = 'Ubah konten';
  cancelEditButton.hidden = false;
  showPreview(media.poster_url);
  showMessage(formMessage, 'Kosongkan pilihan poster jika tidak ingin menggantinya.');
  contentForm.elements.judul.focus();
}

function resetForm() {
  editingId = null;
  contentForm.reset();
  clearFieldErrors(contentForm);
  showMessage(formMessage, '');
  showPreview(null);
  formTitle.textContent = 'Tambah konten';
  cancelEditButton.hidden = true;
}

function showPreview(url) {
  if (posterPreview.src.startsWith('blob:')) URL.revokeObjectURL(posterPreview.src);

  posterPreview.hidden = !url;
  if (url) posterPreview.src = url;
  else posterPreview.removeAttribute('src');
}

// DELETE /v1/studio/contents/{id}
async function deleteContent(media, button) {
  if (!confirm(`Hapus "${media.judul}"? Tindakan ini tidak bisa dibatalkan.`)) return;

  setLoading(button, true, 'Menghapus...');

  try {
    await apiFetch(`/v1/studio/contents/${media.id}`, { method: 'DELETE' });
    if (editingId === media.id) resetForm();
    getContents();
  } catch (error) {
    showMessage(listMessage, `Gagal menghapus. ${describeError(error)}`, 'error');
    setLoading(button, false);
  }
}

async function openStudio() {
  try {
    if (!(await requireCreator())) return;
  } catch (error) {
    showMessage(guardMessage, describeError(error), 'error');
    return;
  }

  renderNavigation();
  showMessage(guardMessage, '');
  studio.hidden = false;
  getContents();
}

contentForm.addEventListener('submit', submitContent);
cancelEditButton.addEventListener('click', resetForm);
contentForm.elements.poster.addEventListener('change', (event) => {
  const [file] = event.target.files;
  showPreview(file?.type.startsWith('image/') ? URL.createObjectURL(file) : null);
});

openStudio();
