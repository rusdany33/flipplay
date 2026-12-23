// =====================================================================
// Sesi login di localStorage
// =====================================================================
function saveSession(token, user) {
  localStorage.setItem('token', token);
  localStorage.setItem('userRole', user.role);
  localStorage.setItem('userName', user.nama);
}

function clearSession() {
  localStorage.removeItem('token');
  localStorage.removeItem('userRole');
  localStorage.removeItem('userName');
}

function isLoggedIn() {
  return Boolean(localStorage.getItem('token'));
}

// Halaman Login dan Daftar hanya untuk tamu.
// Pengguna yang sudah login dikembalikan ke katalog.
function redirectIfLoggedIn() {
  if (isLoggedIn()) window.location.replace('index.html');
}

// =====================================================================
// Menu sesuai role. Ini hanya tampilan, pengamanan sebenarnya ada di
// middleware auth:api dan role:creator di backend.
// =====================================================================
function renderNavigation() {
  const loggedIn = isLoggedIn();
  const role = localStorage.getItem('userRole');

  document.querySelector('#creator-studio-menu').hidden = !(loggedIn && role === 'creator');
  document.querySelector('#guest-menu').hidden = loggedIn;
  document.querySelector('#user-menu').hidden = !loggedIn;

  if (loggedIn) {
    document.querySelector('#user-name').textContent = localStorage.getItem('userName');
    document.querySelector('#user-role').textContent = role;
  }
}

// =====================================================================
// Route guard Creator Studio. Role diambil dari /me, bukan localStorage,
// karena isi localStorage bisa diubah sendiri lewat DevTools.
// =====================================================================
async function requireCreator() {
  if (!isLoggedIn()) {
    setFlash('Silakan login sebagai creator untuk membuka Creator Studio.', 'error');
    window.location.replace('login.html');
    return false;
  }

  const { data: user } = await apiFetch('/me');
  saveSession(localStorage.getItem('token'), user);

  if (user.role !== 'creator') {
    setFlash('Creator Studio hanya untuk akun creator. Login dengan akun creator untuk membukanya.', 'error');
    window.location.replace('login.html');
    return false;
  }

  return true;
}

// =====================================================================
// Logout: token di-blacklist di server, lalu dihapus dari browser.
// finally memastikan token tetap terhapus walaupun request gagal.
// =====================================================================
async function logout(event) {
  const button = event.currentTarget;
  setLoading(button, true, 'Keluar...');

  try {
    await apiFetch('/auth/logout', { method: 'POST' });
  } catch {
    // Token yang sudah tidak valid tetap dianggap keluar
  } finally {
    clearSession();
    setFlash('Kamu sudah logout.', 'success');
    window.location.href = 'login.html';
  }
}

document.querySelector('#logout-button').addEventListener('click', logout);
renderNavigation();

// Tombol Back bisa menampilkan salinan halaman sebelum logout.
// Muat ulang supaya menu dan route guard diperiksa lagi.
window.addEventListener('pageshow', (event) => {
  if (event.persisted) window.location.reload();
});
