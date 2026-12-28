// =====================================================================
// Rating media milik pengguna yang login
// =====================================================================
const RATING_LABELS = {
  1: 'Sangat buruk',
  2: 'Buruk',
  3: 'Cukup',
  4: 'Baik',
  5: 'Sangat baik',
};

// Rating yang sudah diberikan: id media -> nilai
let myRatings = new Map();

// GET /v1/my-ratings
async function loadMyRatings() {
  const result = await apiFetch('/v1/my-ratings');
  myRatings = new Map(result.data.map((rating) => [rating.media_id, rating.nilai]));
}

// Belum ada rating: POST (tambah). Sudah ada: PUT (ubah).
async function saveRating(mediaId, nilai) {
  const result = await apiFetch(`/v1/medias/${mediaId}/rating`, {
    method: myRatings.has(mediaId) ? 'PUT' : 'POST',
    body: JSON.stringify({ nilai }),
  });
  myRatings.set(mediaId, result.data.nilai);
  return result.message;
}

async function deleteRating(mediaId) {
  const result = await apiFetch(`/v1/medias/${mediaId}/rating`, { method: 'DELETE' });
  myRatings.delete(mediaId);
  return result.message;
}

// Pilihan nilai dan tombol hapus yang tampil di setiap kartu media
function createRatingControl(media) {
  const id = `rating-${media.id}`;
  const select = createElement('select', { id },
    createElement('option', { value: '', text: 'Beri rating' }),
    ...Object.entries(RATING_LABELS).map(([nilai, label]) =>
      createElement('option', { value: nilai, text: `${nilai} - ${label}` })),
  );
  const deleteButton = createElement('button', { type: 'button', className: 'button button-text button-delete', text: 'Hapus' });
  const message = createElement('p', { className: 'hint' });

  deleteButton.setAttribute('aria-label', `Hapus rating ${media.judul}`);
  message.setAttribute('role', 'status');

  // Menyamakan tampilan dengan rating yang tersimpan
  const render = () => {
    const rated = myRatings.has(media.id);
    select.value = myRatings.get(media.id) ?? '';
    select.options[0].disabled = rated;
    deleteButton.hidden = !rated;
  };

  // Menjalankan aksi, menampilkan hasilnya, lalu memperbarui tampilan
  const run = async (action) => {
    select.disabled = true;
    deleteButton.disabled = true;
    message.className = 'hint';
    message.textContent = 'Memproses...';

    try {
      message.textContent = await action();
    } catch (error) {
      message.className = 'hint field-error';
      message.textContent = describeError(error);
    } finally {
      select.disabled = false;
      deleteButton.disabled = false;
      render();
      select.focus();
    }
  };

  select.addEventListener('change', () => run(() => saveRating(media.id, Number(select.value))));
  deleteButton.addEventListener('click', () => run(() => deleteRating(media.id)));

  render();
  return createElement('div', { className: 'rating' },
    createElement('label', { htmlFor: id, text: 'Rating kamu' }),
    createElement('div', { className: 'rating-row' }, select, deleteButton),
    message,
  );
}
