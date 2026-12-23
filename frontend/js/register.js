redirectIfLoggedIn();

const registerForm = document.querySelector('#register-form');
const registerMessage = document.querySelector('#register-message');

// Role tidak dikirim, jadi backend memberi role bawaan: user.
registerForm.addEventListener('submit', async (event) => {
  event.preventDefault();
  const button = registerForm.querySelector('button[type="submit"]');

  clearFieldErrors(registerForm);
  showMessage(registerMessage, '');
  setLoading(button, true, 'Mendaftarkan...');

  try {
    await request('/auth/register', {
      method: 'POST',
      body: JSON.stringify(Object.fromEntries(new FormData(registerForm))),
    });

    setFlash('Akun berhasil dibuat. Silakan login.', 'success');
    window.location.href = 'login.html';
  } catch (error) {
    if (error.status === 422) {
      showFieldErrors(registerForm, error.body.errors);
    } else {
      showMessage(registerMessage, error.message, 'error');
    }
  } finally {
    setLoading(button, false);
  }
});
