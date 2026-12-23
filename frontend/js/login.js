redirectIfLoggedIn();

const loginForm = document.querySelector('#login-form');
const loginMessage = document.querySelector('#login-message');

// Memakai request(), bukan apiFetch(): saat login belum ada token, dan 401
// di sini berarti email atau password salah, bukan sesi berakhir.
async function login(email, password) {
  const result = await request('/auth/login', {
    method: 'POST',
    body: JSON.stringify({ email, password }),
  });

  saveSession(result.data.access_token, result.data.user);
}

loginForm.addEventListener('submit', async (event) => {
  event.preventDefault();
  const button = loginForm.querySelector('button[type="submit"]');

  clearFieldErrors(loginForm);
  showMessage(loginMessage, '');
  setLoading(button, true, 'Memproses...');

  try {
    await login(loginForm.elements.email.value, loginForm.elements.password.value);
    window.location.href = 'index.html';
  } catch (error) {
    if (error.status === 422) {
      showFieldErrors(loginForm, error.body.errors);
    } else {
      showMessage(loginMessage, error.message, 'error');
    }
  } finally {
    setLoading(button, false);
  }
});

showFlash(loginMessage);
