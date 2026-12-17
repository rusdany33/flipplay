const mediaList = document.querySelector('#media-list');
const statusMessage = document.querySelector('#status-message');
const filterForm = document.querySelector('#filter-form');

let collectionIds = new Set();

// GET /v1/medias (public). Koleksi hanya diambil jika sudah login.
async function getMedias() {
  const filters = new URLSearchParams(new FormData(filterForm));

  showMessage(statusMessage, 'Memuat konten...');
  mediaList.setAttribute('aria-busy', 'true');
  mediaList.replaceChildren(...createSkeletons(4));

  try {
    const [medias, collection] = await Promise.all([
      apiFetch(`/v1/medias?${filters}`),
      isLoggedIn() ? apiFetch('/v1/my-collection') : { data: [] },
    ]);

    collectionIds = new Set(collection.data.map((media) => media.id));
    mediaList.replaceChildren(...medias.data.map(createMediaCard));
    showMessage(statusMessage, medias.data.length ? '' : 'Tidak ada konten yang cocok. Coba kata kunci atau jenis lain.');
  } catch (error) {
    mediaList.replaceChildren();
    showMessage(statusMessage, `Gagal memuat konten. ${describeError(error)}`, 'error');
  } finally {
    mediaList.removeAttribute('aria-busy');
  }
}

function createMediaCard(media) {
  const details = [media.jenis, media.tahun_rilis, media.genre].filter(Boolean).join(' · ');

  const card = createElement('article', { className: 'media-card' },
    createPoster(media),
    createElement('h2', { text: media.judul }),
    createElement('p', { className: 'media-details', text: details }),
  );

  if (media.deskripsi) {
    card.append(createElement('p', { className: 'media-description', text: media.deskripsi }));
  }
  if (media.creator) {
    card.append(createElement('p', { className: 'media-creator', text: `Oleh ${media.creator.nama}` }));
  }
  if (isLoggedIn()) {
    card.append(createCollectionButton(media));
  }

  return card;
}

function createCollectionButton(media) {
  const button = createElement('button', { type: 'button' });

  const render = () => {
    const saved = collectionIds.has(media.id);
    button.textContent = saved ? 'Hapus dari koleksi' : 'Tambah ke koleksi';
    button.className = saved ? 'button button-secondary' : 'button';
  };

  button.addEventListener('click', async () => {
    const saved = collectionIds.has(media.id);

    showMessage(statusMessage, '');
    setLoading(button, true, saved ? 'Menghapus...' : 'Menambahkan...');

    try {
      // Aksi protected: tanpa token yang valid, backend membalas 401
      await apiFetch(`/v1/medias/${media.id}/collection`, { method: saved ? 'DELETE' : 'POST' });
      if (saved) collectionIds.delete(media.id);
      else collectionIds.add(media.id);
    } catch (error) {
      showMessage(statusMessage, describeError(error), 'error');
    } finally {
      setLoading(button, false);
      render();
    }
  });

  render();
  return button;
}

filterForm.addEventListener('submit', (event) => {
  event.preventDefault();
  getMedias();
});
filterForm.elements.jenis.addEventListener('change', getMedias);

getMedias();
