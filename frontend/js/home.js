const mediaList = document.querySelector('#media-list');
const statusMessage = document.querySelector('#status-message');
const filterForm = document.querySelector('#filter-form');

let collectionIds = new Set();
let latestRequest = 0;

// GET /v1/medias (public). Koleksi dan rating hanya diambil jika sudah login.
async function getMedias() {
  const filters = new URLSearchParams(new FormData(filterForm));
  const isFiltered = [...filters.values()].some(Boolean);
  const requestNumber = ++latestRequest;

  showMessage(statusMessage, 'Memuat konten...', 'plain');
  mediaList.setAttribute('aria-busy', 'true');
  mediaList.replaceChildren(...createSkeletons(4));

  try {
    const [medias, collection] = await Promise.all([
      apiFetch(`/v1/medias?${filters}`),
      isLoggedIn() ? apiFetch('/v1/my-collection') : { data: [] },
      isLoggedIn() ? loadMyRatings() : null,
    ]);

    // Filter sudah diganti lagi sebelum respons ini tiba
    if (requestNumber !== latestRequest) return;

    collectionIds = new Set(collection.data.map((media) => media.id));
    const shownMedias = filters.has('rating_saya')
      ? medias.data.filter((media) => myRatings.has(media.id))
      : medias.data;
    renderMedias(shownMedias, isFiltered);
  } catch (error) {
    if (requestNumber !== latestRequest) return;

    mediaList.replaceChildren();
    showMessage(statusMessage, `Gagal memuat konten. ${describeError(error)} `, 'error');
    statusMessage.append(createTextButton('Coba lagi', getMedias));
  }

  mediaList.removeAttribute('aria-busy');
}

// Tanpa filter, konten terbaru ditampilkan lebih besar dari yang lain
function renderMedias(medias, isFiltered) {
  mediaList.replaceChildren(...medias.map((media, index) => createMediaCard(media, index === 0 && !isFiltered)));

  if (medias.length) {
    showMessage(statusMessage, `${medias.length} konten`, 'plain');
  } else if (isFiltered) {
    showMessage(statusMessage, 'Tidak ada konten yang cocok. ');
    statusMessage.append(createTextButton('Hapus filter', () => {
      filterForm.reset();
      getMedias();
    }));
  } else {
    showMessage(statusMessage, 'Katalog masih kosong. Creator bisa menambahkan konten lewat Creator Studio.');
  }
}

function createTextButton(text, onClick) {
  const button = createElement('button', { type: 'button', className: 'button button-text', text });
  button.addEventListener('click', onClick);
  return button;
}

function createMediaCard(media, isLead) {
  const genre = media.genre?.split(',').map((item) => item.trim()).join(', ');
  const info = createElement('div', { className: 'media-info' });

  if (isLead) {
    info.append(createElement('p', { className: 'media-details', text: 'Baru ditambahkan' }));
  }
  info.append(
    createElement('h2', { text: media.judul }),
    createElement('p', { className: 'media-details', text: [media.tahun_rilis, genre].filter(Boolean).join(' · ') }),
  );
  if (media.deskripsi) {
    info.append(createElement('p', { className: 'media-description', text: media.deskripsi }));
  }
  if (media.creator) {
    info.append(createElement('p', { className: 'media-creator', text: `Oleh ${media.creator.nama}` }));
  }
  if (isLoggedIn()) {
    info.append(createRatingControl(media), createCollectionButton(media));
  } else if (isLead) {
    info.append(createElement('a', { className: 'button button-secondary', href: 'login.html', text: 'Login untuk menyimpan dan memberi rating' }));
  }

  return createElement('article', { className: isLead ? 'media-card media-card-lead' : 'media-card' }, createPoster(media), info);
}

function createCollectionButton(media) {
  const button = createElement('button', { type: 'button' });

  const render = () => {
    const saved = collectionIds.has(media.id);
    button.textContent = saved ? 'Tersimpan' : 'Simpan ke koleksi';
    button.setAttribute('aria-label', saved ? `Hapus ${media.judul} dari koleksi` : `Simpan ${media.judul} ke koleksi`);
    button.className = saved ? 'button button-saved' : 'button button-secondary';
  };

  button.addEventListener('click', async () => {
    const saved = collectionIds.has(media.id);

    setLoading(button, true, saved ? 'Menghapus...' : 'Menyimpan...');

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
filterForm.addEventListener('change', (event) => {
  if (['jenis', 'rating_saya'].includes(event.target.name)) getMedias();
});

document.querySelector('#my-rating-filter').hidden = !isLoggedIn();
getMedias();
