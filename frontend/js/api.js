// =====================================================================
// Komunikasi dengan API. Seluruh frontend hanya punya satu fetch(),
// yaitu di dalam request().
// =====================================================================

// Mengirim request, lalu mengubah respons gagal menjadi Error yang membawa
// status dan body supaya pemanggil bisa membedakan 401, 403, 422, dst.
async function request(endpoint, options = {}) {
  const headers = { Accept: 'application/json', ...options.headers };

  // FormData: Content-Type sengaja tidak diisi. Browser yang mengisinya
  // lengkap dengan boundary pemisah antar field.
  if (options.body && !(options.body instanceof FormData)) {
    headers['Content-Type'] = 'application/json';
  }

  let response;
  try {
    response = await fetch(`${API_BASE_URL}${endpoint}`, { ...options, headers });
  } catch {
    // fetch hanya gagal di sini jika server mati atau diblokir CORS
    const error = new Error('Tidak bisa terhubung ke server. Pastikan backend sudah berjalan.');
    error.status = 0;
    throw error;
  }

  if (response.status === 204) return null;

  const body = await response.json().catch(() => null);

  if (!response.ok) {
    const error = new Error(body?.message || 'Terjadi kesalahan pada server.');
    error.status = response.status;
    error.body = body;
    throw error;
  }

  return body;
}

// Dipakai untuk semua request selain login dan register:
// melampirkan token, dan menangani 401 di satu tempat.
async function apiFetch(endpoint, options = {}) {
  const token = localStorage.getItem('token');
  const headers = { ...options.headers };

  if (token) {
    headers.Authorization = `Bearer ${token}`;
  }

  try {
    return await request(endpoint, { ...options, headers });
  } catch (error) {
    if (error.status === 401) handleExpiredSession();
    throw error;
  }
}

// Token hilang, kedaluwarsa, atau sudah di-blacklist
function handleExpiredSession() {
  clearSession();
  setFlash('Sesi kamu telah berakhir, silakan login kembali.', 'error');
  window.location.href = 'login.html';
}

// Pesan yang ditampilkan ke pengguna untuk error selain validasi (422)
function describeError(error) {
  if (error.status === 401) return 'Sesi kamu telah berakhir, silakan login kembali.';
  if (error.status === 403) return `Akses ditolak. ${error.message}`;
  if (error.status === 413) return 'File terlalu besar untuk diunggah.';
  return error.message;
}
